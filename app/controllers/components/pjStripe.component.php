<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
/**
 * Stripe Checkout helper (no SDK needed, plain cURL).
 * Used for paying listing extension periods.
 */
class pjStripe
{
	const API_BASE = 'https://api.stripe.com/v1/';
	
	static protected $zeroDecimal = array('bif','clp','djf','gnf','jpy','kmf','krw','mga','pyg','rwf','ugx','vnd','vuv','xaf','xof','xpf');
	
	/**
	 * Stripe is shown only when the admin said "Yes" AND a secret key looks valid.
	 */
	static public function isEnabled($option_arr)
	{
		if (!isset($option_arr['o_allow_stripe']) || $option_arr['o_allow_stripe'] != 'Yes')
		{
			return false;
		}
		$sk = isset($option_arr['o_stripe_secret_key']) ? trim($option_arr['o_stripe_secret_key']) : '';
		$pk = isset($option_arr['o_stripe_api_key']) ? trim($option_arr['o_stripe_api_key']) : '';
		if (!preg_match('/^(sk|rk)_(test|live)_[A-Za-z0-9]{10,}$/', $sk, $a) || !preg_match('/^pk_(test|live)_[A-Za-z0-9]{10,}$/', $pk, $b))
		{
			return false;
		}
		return $a[2] === $b[1]; // public and secret key must be from the same mode
	}
	
	static public function isTestMode($option_arr)
	{
		return isset($option_arr['o_stripe_secret_key']) && strpos(trim($option_arr['o_stripe_secret_key']), '_test_') !== false;
	}
	
	static public function currency($option_arr)
	{
		$c = isset($option_arr['o_currency']) ? strtolower(trim($option_arr['o_currency'])) : '';
		return preg_match('/^[a-z]{3}$/', $c) === 1 ? $c : false;
	}
	
	/**
	 * Amount in the smallest currency unit (cents), integer.
	 */
	static public function toMinor($amount, $currency)
	{
		$currency = strtolower($currency);
		if (in_array($currency, self::$zeroDecimal, true))
		{
			return (int) round((float) $amount);
		}
		return (int) round(((float) $amount) * 100);
	}
	
	/**
	 * Call the Stripe API. Never throws; returns array(ok, http, data, error).
	 */
	static public function request($secret_key, $method, $path, $params = array())
	{
		$out = array('ok' => false, 'http' => 0, 'data' => array(), 'error' => '');
		if (!function_exists('curl_init'))
		{
			$out['error'] = 'cURL extension is not available';
			return $out;
		}
		$url = self::API_BASE . ltrim($path, '/');
		$ch = curl_init();
		$opts = array(
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_TIMEOUT => 25,
			CURLOPT_CONNECTTIMEOUT => 10,
			CURLOPT_USERPWD => trim($secret_key) . ':',
			CURLOPT_HTTPHEADER => array('Stripe-Version: 2023-10-16'),
			CURLOPT_SSL_VERIFYPEER => true,
			CURLOPT_SSL_VERIFYHOST => 2
		);
		if (strtoupper($method) === 'POST')
		{
			$opts[CURLOPT_POST] = true;
			$opts[CURLOPT_POSTFIELDS] = http_build_query($params);
		} elseif (!empty($params)) {
			$url .= '?' . http_build_query($params);
		}
		$opts[CURLOPT_URL] = $url;
		curl_setopt_array($ch, $opts);
		$body = curl_exec($ch);
		$out['http'] = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
		if ($body === false)
		{
			$out['error'] = 'Connection error: ' . curl_error($ch);
			curl_close($ch);
			return $out;
		}
		curl_close($ch);
		$data = json_decode($body, true);
		if (!is_array($data))
		{
			$out['error'] = 'Invalid response from Stripe (HTTP ' . $out['http'] . ')';
			return $out;
		}
		$out['data'] = $data;
		if ($out['http'] >= 200 && $out['http'] < 300 && !isset($data['error']))
		{
			$out['ok'] = true;
		} else {
			$out['error'] = isset($data['error']['message']) ? $data['error']['message'] : ('HTTP ' . $out['http']);
		}
		return $out;
	}
	
	/**
	 * Create a hosted Checkout Session for one listing extension.
	 * Price always comes from the database, never from the browser.
	 */
	static public function createCheckout($option_arr, $listing_arr, $period_arr, $title, $success_url, $cancel_url, $email = null)
	{
		$currency = self::currency($option_arr);
		if ($currency === false)
		{
			return array('ok' => false, 'http' => 0, 'data' => array(), 'error' => 'Invalid currency code: ' . @$option_arr['o_currency']);
		}
		$params = array(
			'mode' => 'payment',
			'success_url' => $success_url,
			'cancel_url' => $cancel_url,
			'client_reference_id' => $listing_arr['id'] . '-' . $period_arr['id'],
			'line_items' => array(array(
				'quantity' => 1,
				'price_data' => array(
					'currency' => $currency,
					'unit_amount' => self::toMinor($period_arr['price'], $currency),
					'product_data' => array('name' => mb_substr($title, 0, 250))
				)
			)),
			'metadata' => array('listing_id' => (int) $listing_arr['id'], 'period_id' => (int) $period_arr['id']),
			'payment_intent_data' => array('metadata' => array('listing_id' => (int) $listing_arr['id'], 'period_id' => (int) $period_arr['id']))
		);
		if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL))
		{
			$params['customer_email'] = $email;
		}
		return self::request($option_arr['o_stripe_secret_key'], 'POST', 'checkout/sessions', $params);
	}
	
	/**
	 * Decide what to do with a Checkout Session. Pure function (unit-testable).
	 * Returns array(status, listing_id, period_id, txn_id, amount)
	 * status: paid | pending | unpaid | invalid | mismatch
	 */
	static public function evaluate($session, $period_arr, $currency)
	{
		$r = array('status' => 'invalid', 'listing_id' => 0, 'period_id' => 0, 'txn_id' => '', 'amount' => 0);
		if (!is_array($session) || empty($session['id']))
		{
			return $r;
		}
		$r['listing_id'] = isset($session['metadata']['listing_id']) ? (int) $session['metadata']['listing_id'] : 0;
		$r['period_id'] = isset($session['metadata']['period_id']) ? (int) $session['metadata']['period_id'] : 0;
		if ($r['listing_id'] <= 0 || $r['period_id'] <= 0)
		{
			return $r;
		}
		$r['txn_id'] = !empty($session['payment_intent']) && is_string($session['payment_intent']) ? $session['payment_intent'] : $session['id'];
		$ps = isset($session['payment_status']) ? $session['payment_status'] : '';
		if ($ps === 'unpaid')
		{
			$r['status'] = (isset($session['status']) && $session['status'] === 'expired') ? 'unpaid' : 'pending';
			return $r;
		}
		if ($ps !== 'paid' && $ps !== 'no_payment_required')
		{
			$r['status'] = 'unpaid';
			return $r;
		}
		if (empty($period_arr) || (int) $period_arr['id'] !== $r['period_id'])
		{
			$r['status'] = 'mismatch';
			return $r;
		}
		$expected = self::toMinor($period_arr['price'], $currency);
		$got = isset($session['amount_total']) ? (int) $session['amount_total'] : -1;
		$cur = isset($session['currency']) ? strtolower($session['currency']) : '';
		if ($got !== $expected || $cur !== strtolower($currency))
		{
			$r['status'] = 'mismatch';
			return $r;
		}
		$r['amount'] = (float) $period_arr['price'];
		$r['status'] = 'paid';
		return $r;
	}
	
	/**
	 * Record a verified payment and extend the listing. Idempotent per txn_id.
	 * Returns: ok | duplicate | pending | unpaid | invalid | mismatch | nolisting
	 */
	static public function fulfill($session, $option_arr, $log = null)
	{
		$currency = self::currency($option_arr);
		$period_arr = array();
		$pid = isset($session['metadata']['period_id']) ? (int) $session['metadata']['period_id'] : 0;
		if ($pid > 0)
		{
			$period_arr = pjPeriodModel::factory()->find($pid)->getData();
		}
		$ev = self::evaluate($session, $period_arr, $currency === false ? '' : $currency);
		if ($ev['status'] !== 'paid')
		{
			if ($log) call_user_func($log, 'Stripe fulfill: ' . $ev['status'] . ' (session ' . @$session['id'] . ')');
			return $ev['status'];
		}
		$pjPaymentModel = pjPaymentModel::factory();
		$pjListingModel = pjListingModel::factory();
		
		try {
			self::getLock($ev['txn_id']);
			$exists = pjPaymentModel::factory()->where('t1.txn_id', $ev['txn_id'])->findCount()->getData();
			if ($exists > 0)
			{
				return 'duplicate';
			}
			$listing_arr = $pjListingModel->reset()->find($ev['listing_id'])->getData();
			if (empty($listing_arr))
			{
				if ($log) call_user_func($log, 'Stripe fulfill: listing not found #' . $ev['listing_id']);
				return 'nolisting';
			}
			$last = pjPaymentModel::factory()->where('t1.listing_id', $listing_arr['id'])->orderBy('t1.date_to DESC')->limit(1)->findAll()->getData();
			$date_from = date('Y-m-d');
			if (count($last) === 1 && !empty($last[0]['date_to']) && $last[0]['date_to'] > $date_from)
			{
				$date_from = $last[0]['date_to'];
			}
			$days = (int) $period_arr['days'];
			list($y, $m, $d) = explode('-', $date_from);
			$date_to = date('Y-m-d', mktime(0, 0, 0, $m, $d + $days, $y));
			$my_id = (int) pjPaymentModel::factory()->setAttributes(array(
				'listing_id' => $listing_arr['id'],
				'txn_id' => $ev['txn_id'],
				'date_from' => $date_from,
				'date_to' => $date_to,
				'price' => $ev['amount']
			))->insert()->getInsertId();
			// Race guard (two requests confirming the same payment at once): the oldest row wins
			$first = pjPaymentModel::factory()->where('t1.txn_id', $ev['txn_id'])->orderBy('t1.id ASC')->limit(1)->findAll()->getData();
			if (count($first) === 1 && $my_id > 0 && (int) $first[0]['id'] !== $my_id)
			{
				pjPaymentModel::factory()->where('t1.id', $my_id)->eraseAll();
				return 'duplicate';
			}
			
			$current = time();
			if (!empty($listing_arr['expire']) && $listing_arr['expire'] != '0000-00-00' && strtotime($listing_arr['expire']) > $current)
			{
				$current = strtotime($listing_arr['expire']);
			}
			$pjListingModel->reset()->set('id', $listing_arr['id'])->modify(array(
				'last_extend' => 'paid',
				'expire' => date('Y-m-d', $current + $days * 86400)
			));
			if ($log) call_user_func($log, 'Stripe payment confirmed: ' . $ev['txn_id'] . ' listing #' . $listing_arr['id']);
			return 'ok';
		} catch (Throwable $e) {
			if ($log) call_user_func($log, 'Stripe fulfill error: ' . $e->getMessage());
			return 'invalid';
		} finally {
			self::releaseLock($ev['txn_id']);
		}
	}
	
	static public function getLock($txn_id)
	{
		try {
			pjPaymentModel::factory()->query("SELECT GET_LOCK('stripe_" . md5($txn_id) . "', 10)");
		} catch (Throwable $e) {
			// lock is best effort; the txn_id check below still prevents duplicates in the normal case
		}
	}
	
	static public function releaseLock($txn_id)
	{
		try {
			pjPaymentModel::factory()->query("SELECT RELEASE_LOCK('stripe_" . md5($txn_id) . "')");
		} catch (Throwable $e) {
		}
	}
}
?>
