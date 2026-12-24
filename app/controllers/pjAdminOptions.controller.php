<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjAdminOptions extends pjAdmin
{
	public function pjActionDeletePeriod()
	{
		$this->setAjax(true);
	
		if ($this->isXHR())
		{
			$response = array('code' => 100);
			if (isset($_POST['id']) && (int) $_POST['id'] > 0)
			{
				$response['code'] = 101;
				if (pjPeriodModel::factory()->setAttributes(array('id' => $_POST['id']))->erase()->getAffectedRows() == 1)
				{
					$response['code'] = 200;
				}
			}
			pjAppController::jsonResponse($response);
		}
		exit;
	}
		
	public function pjActionIndex()
	{
		$this->checkLogin();

		if ($this->isAdmin() || $this->isEditor())
		{
			$arr = pjOptionModel::factory()
				->where('t1.foreign_id', $this->getForeignId())
				->orderBy('t1.order ASC')
				->findAll()
				->getData();
			
			$this->set('arr', $arr);
			$this->appendJs('pjAdminOptions.js');
		} else {
			$this->set('status', 2);
		}
	}
	
	public function pjActionUpdate()
	{
		$this->checkLogin();

		if ($this->isAdmin())
		{
			if (isset($_POST['options_update']))
			{
				if (isset($_POST['next_action']) && $_POST['next_action'] === 'pjActionEmailSettings')
				{
					// trim every text value of the Email Settings form (spaces-only counts as empty)
					foreach (array('value-string-o_smtp_host', 'value-int-o_smtp_port', 'value-string-o_smtp_user', 'value-string-o_email_address', 'value-string-o_from_name') as $f)
					{
						if (isset($_POST[$f])) { $_POST[$f] = trim($_POST[$f]); }
					}
					if (isset($_POST['value-string-o_smtp_host']))
					{
						$_POST['value-string-o_smtp_host'] = str_ireplace(array('ssl://', 'tls://'), array('', ''), $_POST['value-string-o_smtp_host']);
					}
					$method = isset($_POST['value-enum-o_send_email']) ? $_POST['value-enum-o_send_email'] : '';
					$is_smtp = (substr($method, -6) === '::smtp');
					$bad_from = !empty($_POST['value-string-o_email_address']) && !filter_var($_POST['value-string-o_email_address'], FILTER_VALIDATE_EMAIL);
					if ($bad_from || ($is_smtp && (empty($_POST['value-string-o_smtp_host']) || empty($_POST['value-int-o_smtp_port']) || (int) $_POST['value-int-o_smtp_port'] <= 0)))
					{
						pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminOptions&action=pjActionEmailSettings&err=AO07");
					}
				}
				
				$OptionModel = new pjOptionModel();
			
				foreach ($_POST as $key => $value)
				{
					if (preg_match('/value-(string|text|int|float|enum|bool|color)-(.*)/', $key) === 1)
					{
						list(, $type, $k) = explode("-", $key);
						if (!empty($k))
						{
							$OptionModel
								->reset()
								->where('foreign_id', $this->getForeignId())
								->where('`key`', $k)
								->limit(1)
								->modifyAll(array('value' => $value));
						}
					}
				}
				if (isset($_POST['price']) && count($_POST['price']) > 0 && isset($_POST['days']) && count($_POST['days']) > 0)
				{
					$pjPeriodModel = pjPeriodModel::factory();
					foreach ($_POST['price'] as $key => $value)
					{
						if (strpos($key, 'new_') === 0)
						{
							$pjPeriodModel->reset()->setAttributes(array('days' => $_POST['days'][$key], 'price' => $_POST['price'][$key]))->insert();
						} else {
							$pjPeriodModel->reset()->setAttributes(array('id' => $key))->modify(array('days' => $_POST['days'][$key], 'price' => $_POST['price'][$key]));
						}
					}
				}
				
				$err = NULL;
				
				if(isset($_POST['email_create']))
				{
					$data = array();
					$data['user_id'] = $this->getUserId();
					$id = pjNotificationModel::factory()->setAttributes($data)->insert()->getInsertId();
					if ($id !== false && (int) $id > 0)
					{
						if (isset($_POST['i18n']))
						{
							pjMultiLangModel::factory()->saveMultiLang($_POST['i18n'], $id, 'pjNotification');
						}
					}
					$err = 'AO04';
				}
				if(isset($_POST['email_update']))
				{
					if (isset($_POST['i18n']))
					{
						pjMultiLangModel::factory()->updateMultiLang($_POST['i18n'], $_POST['id'], 'pjNotification');
					}
					$err = 'AO05';
				}
				if(isset($_POST['seo_update']))
				{
					if (isset($_POST['i18n']))
					{
						pjMultiLangModel::factory()->updateMultiLang($_POST['i18n'], 1, 'pjOption', 'data');
					}
				}
				if (isset($_POST['next_action']))
				{
					switch ($_POST['next_action'])
					{
						case 'pjActionIndex':
							$err = 'AO01';
							break;
						case 'pjActionSubmissions':
							$err = 'AO02';
							break;
						case 'pjActionInstall':
							$err = 'AO03';
							if(isset($_POST['seo_update']))
							{
								$err = 'AO03&tab_id=' . $_POST['tab_id'] . '&seo_tab_id=' . $_POST['seo_tab_id'];
							}
							break;
						case 'pjActionEmailSettings':
							$err = 'AO06';
							break;
						case 'pjActionEmails':
							break;
					}
				}
				pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminOptions&action=" . @$_POST['next_action'] . "&err=$err");
			}
		} else {
			$this->set('status', 2);
		}
	}
	
	public function pjActionSubmissions()
	{
		$this->checkLogin();
		
		if ($this->isAdmin())
		{
			$OptionModel = new pjOptionModel();
			$this->set('arr', $OptionModel->where('t1.foreign_id', $this->getForeignId())->orderBy('t1.order ASC')->findAll()->getData());
			$this->set('o_arr', $OptionModel->getPairs($this->getForeignId()));
			$this->set('period_arr', pjPeriodModel::factory()->orderBy('t1.days ASC')->findAll()->getData());
			
			$this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
			$this->appendJs('pjAdminOptions.js');
		} else {
			$this->set('status', 2);
		}
	}
	
	/**
	 * Email Settings tab: mail transport (PHP mail() / SMTP), SMTP security + authentication,
	 * sender address / name, "Test connection" and "Send test email".
	 */
	public function pjActionEmailSettings()
	{
		$this->checkLogin();
		
		if ($this->isAdmin())
		{
			$this->appendJs('pjAdminOptions.js');
		} else {
			$this->set('status', 2);
		}
	}
	
	/**
	 * AJAX: test the SMTP connection with the values currently typed in the form (nothing is saved).
	 */
	public function pjActionAjaxSmtp()
	{
		$this->setAjax(true);
		
		if (!$this->isXHR())
		{
			pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Invalid request.'));
		}
		if (!(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST'))
		{
			pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => 'Invalid request method.'));
		}
		if (!$this->isLoged() || !$this->isAdmin())
		{
			pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Forbidden.'));
		}
		
		$host   = isset($_POST['smtp_host'])   ? trim($_POST['smtp_host'])   : '';
		$port   = isset($_POST['smtp_port'])   ? trim($_POST['smtp_port'])   : '';
		$user   = isset($_POST['smtp_user'])   ? trim($_POST['smtp_user'])   : '';
		$pass   = isset($_POST['smtp_pass'])   ? (string) $_POST['smtp_pass'] : '';
		$secure = isset($_POST['smtp_secure']) ? trim($_POST['smtp_secure']) : '';
		$auth   = isset($_POST['smtp_auth'])   ? trim($_POST['smtp_auth'])   : 'LOGIN';
		
		if ($host === '' || $port === '')
		{
			pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => __('emailMsgEnterHostPort', true)));
		}
		
		$message = '';
		$result  = false;
		try {
			$mail = new pjPHPMailer(true);
			$mail->isSMTP();
			$mail->Timeout = 10;
			$mail->Host = str_ireplace(array('ssl://', 'tls://'), array('', ''), $host);
			$mail->Port = (int) $port;
			if (in_array($secure, array('ssl', 'tls')))
			{
				$mail->SMTPSecure = $secure;
			}
			if ($user !== '')
			{
				$mail->SMTPAuth = true;
				$mail->AuthType = in_array($auth, array('CRAM-MD5', 'LOGIN', 'PLAIN')) ? $auth : 'LOGIN';
				$mail->Username = $user;
				$mail->Password = $pass;
			}
			$result = $mail->smtpConnect();
			if (!$result)
			{
				$message = trim((string) $mail->ErrorInfo);
				if ($message === '')
				{
					$smtp_err = $mail->getSMTPInstance()->getError();
					$message = !empty($smtp_err['error']) ? trim($smtp_err['error'] . (!empty($smtp_err['detail']) ? ' ' . $smtp_err['detail'] : '')) : '';
					if ($message === '')
					{
						$message = $mail->Host . ':' . $mail->Port;
					}
				}
			}
			$mail->smtpClose();
		} catch (Exception $e) {
			$result  = false;
			$message = $e->getMessage();
		}
		
		if ($result)
		{
			pjAppController::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => __('emailMsgConnOk', true)));
		}
		pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 104, 'text' => __('emailMsgConnFail', true) . ($message !== '' ? ' (' . pjSanitize::html($message) . ')' : '')));
	}
	
	/**
	 * AJAX: send a test email with the values currently typed in the form (nothing is saved).
	 */
	public function pjActionAjaxSend()
	{
		$this->setAjax(true);
		
		if (!$this->isXHR())
		{
			pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => 'Invalid request.'));
		}
		if (!(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST'))
		{
			pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => 'Invalid request method.'));
		}
		if (!$this->isLoged() || !$this->isAdmin())
		{
			pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => 'Forbidden.'));
		}
		
		$email = isset($_POST['email']) ? trim($_POST['email']) : '';
		if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))
		{
			pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => __('emailMsgEnterValidEmail', true)));
		}
		
		$post_opt = array(
			'o_send_email'  => (isset($_POST['send_email']) && $_POST['send_email'] === 'smtp') ? 'smtp' : 'mail',
			'o_smtp_host'   => isset($_POST['smtp_host'])   ? trim($_POST['smtp_host'])   : '',
			'o_smtp_port'   => isset($_POST['smtp_port'])   ? trim($_POST['smtp_port'])   : '',
			'o_smtp_user'   => isset($_POST['smtp_user'])   ? trim($_POST['smtp_user'])   : '',
			'o_smtp_pass'   => isset($_POST['smtp_pass'])   ? (string) $_POST['smtp_pass'] : '',
			'o_smtp_secure' => isset($_POST['smtp_secure']) ? trim($_POST['smtp_secure']) : '',
			'o_smtp_auth'   => isset($_POST['smtp_auth'])   ? trim($_POST['smtp_auth'])   : 'LOGIN'
		);
		$from_name  = isset($_POST['from_name']) ? trim($_POST['from_name']) : '';
		$from_email = (isset($_POST['from_email']) && trim($_POST['from_email']) !== '' && filter_var(trim($_POST['from_email']), FILTER_VALIDATE_EMAIL))
			? trim($_POST['from_email'])
			: $this->getAdminEmail();
		if (empty($from_email))
		{
			$from_email = $email;
		}
		
		$pjEmail = new pjEmail();
		pjAppController::applyEmailTransport($pjEmail, $post_opt);
		$pjEmail->setContentType('text/html');
		
		$ok = $pjEmail
			->setFrom($from_email, $from_name)
			->setTo($email)
			->setSubject(__('emailTestSubject', true))
			->send(__('emailTestBody', true));
		
		if ($ok)
		{
			pjAppController::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => str_replace('{EMAIL}', pjSanitize::html($email), __('emailMsgSentOk', true)) . ' ' . __('emailMsgCheckInbox', true)));
		}
		
		$detail = trim(strip_tags((string) $pjEmail->getErrorMessage()));
		pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 104, 'text' => __('emailMsgSendFail', true) . ($detail !== '' ? ' (' . pjSanitize::html($detail) . ')' : '')));
	}
	
	public function pjActionEmails()
	{
		$this->checkLogin();
		
		if ($this->isAdmin() || $this->isEditor())
		{
			$user_id = $this->getUserId();
			$arr = array();
			
			$notify_arr = pjNotificationModel::factory()->where('t1.user_id', $user_id)->findAll()->getData();
			if(count($notify_arr) > 0)
			{
				$arr = $notify_arr[0];
				$arr['i18n'] = pjMultiLangModel::factory()->getMultiLang($arr['id'], 'pjNotification');
			}
			
			$locale_arr = pjLocaleModel::factory()->select('t1.*, t2.file')
				->join('pjLocaleLanguage', 't2.iso=t1.language_iso', 'left')
				->where('t2.file IS NOT NULL')
				->orderBy('t1.sort ASC')->findAll()->getData();
			
			$lp_arr = array();
			foreach ($locale_arr as $item)
			{
				$lp_arr[$item['id']."_"] = $item['file']; 
			}
			$this->set('lp_arr', $locale_arr);
			$this->set('locale_str', pjAppController::jsonEncode($lp_arr));
			
			$this->set('arr', $arr);
			
			$this->appendJs('jquery.multilang.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
			$this->appendJs('jquery.tipsy.js', PJ_THIRD_PARTY_PATH . 'tipsy/');
			$this->appendCss('jquery.tipsy.css', PJ_THIRD_PARTY_PATH . 'tipsy/');
			$this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
			$this->appendJs('pjAdminOptions.js');
		} else {
			$this->set('status', 2);
		}
	}
	
	public function pjActionInstall()
	{
		$this->checkLogin();
		
		if ($this->isAdmin())
		{
			$this->set('o_arr', $this->models['Option']
				->where('t1.foreign_id', $this->getForeignId())
				->orderBy('t1.key ASC')
				->findAll()
				->getData()
			);
			
			$this->set('option_pair', pjOptionModel::factory()->getPairs($this->getForeignId()));
			
			$locale_arr = pjLocaleModel::factory()->select('t1.*, t2.file')
				->join('pjLocaleLanguage', 't2.iso=t1.language_iso', 'left')
				->where('t2.file IS NOT NULL')
				->orderBy('t1.sort ASC')->findAll()->getData();
			
			$lp_arr = array();
			foreach ($locale_arr as $item)
			{
				$lp_arr[$item['id']."_"] = $item['file'];
			}
			$this->set('lp_arr', $locale_arr);
			$this->set('locale_str', pjAppController::jsonEncode($lp_arr));
			
			$arr = array();
			$arr['id'] = 1;
			$arr['i18n'] = pjMultiLangModel::factory()->getMultiLang(1, 'pjOption');
			$this->set('arr', $arr);
			
			$this->appendJs('jquery.multilang.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
			$this->appendJs('jquery.tipsy.js', PJ_THIRD_PARTY_PATH . 'tipsy/');
			$this->appendCss('jquery.tipsy.css', PJ_THIRD_PARTY_PATH . 'tipsy/');
			$this->appendJs('pjAdminOptions.js');
		} else {
			$this->set('status', 2);
		}
	}
	
	public function pjActionPreview()
	{
		$this->checkLogin();
		
		if ($this->isAdmin())
		{
			$this->appendJs('pjAdminOptions.js');
		} else {
			$this->set('status', 2);
		}
	}
	
	public function pjActionUpdateTheme()
	{
		$this->setAjax(true);
	
		if ($this->isXHR() && $this->isLoged() && $this->isAdmin())
		{
			$theme = isset($_GET['theme']) ? (int) $_GET['theme'] : 0;
			if ($theme >= 1 && $theme <= 11)
			{
				$list = array();
				for ($i = 1; $i <= 11; $i++)
				{
					$list[] = 'theme' . $i;
				}
				pjOptionModel::factory()
					->where('foreign_id', $this->getForeignId())
					->where('`key`', 'o_theme')
					->limit(1)
					->modifyAll(array('value' => join('|', $list) . '::theme' . $theme));
			}
			$this->set('option_arr', pjOptionModel::factory()->getPairs($this->getForeignId()));
		}
	}
	
	public static function getTheme11Defaults()
	{
		return array(
			'coral' => array('header' => '#2b2230', 'page' => '#fff5f0', 'card' => '#ffffff', 'heading' => '#2b2230', 'body' => '#6f6577', 'accent' => '#d9472f', 'button' => '#e8563f', 'button_hover' => '#c9412c', 'active' => '#ffb347', 'inactive' => '#f6e3da'),
			'navy' => array('header' => '#12304d', 'page' => '#f2f4f7', 'card' => '#ffffff', 'heading' => '#0f2a43', 'body' => '#5a6a7a', 'accent' => '#a06a10', 'button' => '#1b4a73', 'button_hover' => '#12365a', 'active' => '#d9a441', 'inactive' => '#dbe3ec'),
			'ocean' => array('header' => '#0a4f5c', 'page' => '#eef8f9', 'card' => '#ffffff', 'heading' => '#10343c', 'body' => '#587077', 'accent' => '#0b7285', 'button' => '#0b7285', 'button_hover' => '#095a69', 'active' => '#38d9a9', 'inactive' => '#d3eaed'),
			'royal' => array('header' => '#2d1f5e', 'page' => '#f5f2ff', 'card' => '#ffffff', 'heading' => '#241a45', 'body' => '#6a6486', 'accent' => '#5f3dc4', 'button' => '#5f3dc4', 'button_hover' => '#4a2fa0', 'active' => '#fcc419', 'inactive' => '#e3dcf7'),
			'emerald' => array('header' => '#14532d', 'page' => '#f2faf4', 'card' => '#ffffff', 'heading' => '#17301d', 'body' => '#5d7263', 'accent' => '#2b8a3e', 'button' => '#2b8a3e', 'button_hover' => '#206b30', 'active' => '#fab005', 'inactive' => '#d8ecdc'),
			'estate' => array('header' => '#22493b', 'page' => '#f2f4ef', 'card' => '#ffffff', 'heading' => '#1a2f2a', 'body' => '#5d6f67', 'accent' => '#2f6b52', 'button' => '#366955', 'button_hover' => '#2a5443', 'active' => '#d9a441', 'inactive' => '#dfe8e1'),
			'graphite' => array('header' => '#0c0f14', 'page' => '#12161b', 'card' => '#1b2129', 'heading' => '#f2f4f8', 'body' => '#9aa6b5', 'accent' => '#7aa5dc', 'button' => '#4e80bf', 'button_hover' => '#3d6aa3', 'active' => '#7aa5dc', 'inactive' => '#272f3a'),
			'plum' => array('header' => '#36204a', 'page' => '#f5f1f6', 'card' => '#ffffff', 'heading' => '#2a183e', 'body' => '#6b5f78', 'accent' => '#b76e79', 'button' => '#643c86', 'button_hover' => '#4e2d6b', 'active' => '#e8b4a0', 'inactive' => '#e8dcee'),
			'teal' => array('header' => '#234e5a', 'page' => '#f0f5f5', 'card' => '#ffffff', 'heading' => '#19353f', 'body' => '#5a7078', 'accent' => '#1f7a8c', 'button' => '#30697a', 'button_hover' => '#245563', 'active' => '#e9b44c', 'inactive' => '#d6e6e8'),
			'terracotta' => array('header' => '#713323', 'page' => '#f6f1eb', 'card' => '#fffdf9', 'heading' => '#371c14', 'body' => '#7a6a60', 'accent' => '#90402a', 'button' => '#90402a', 'button_hover' => '#70301f', 'active' => '#e2a65b', 'inactive' => '#ecdccd'),
			'indigo' => array('header' => '#242675', 'page' => '#f0f1f9', 'card' => '#ffffff', 'heading' => '#1a1c4c', 'body' => '#5f6288', 'accent' => '#3036a9', 'button' => '#3036a9', 'button_hover' => '#232888', 'active' => '#f5c542', 'inactive' => '#dcdef2'),
			'slate' => array('header' => '#313a44', 'page' => '#f3f3f1', 'card' => '#ffffff', 'heading' => '#242b32', 'body' => '#666d74', 'accent' => '#a85923', 'button' => '#a85923', 'button_hover' => '#874519', 'active' => '#e8a54b', 'inactive' => '#e2e4e2')
		);
	}
	
	public function pjActionSaveTheme11()
	{
		$this->setAjax(true);
		
		if ($this->isXHR() && $this->isLoged() && $this->isAdmin() && strtoupper(@$_SERVER['REQUEST_METHOD']) === 'POST')
		{
			$pjOptionModel = pjOptionModel::factory();
			$rows = $pjOptionModel->where('foreign_id', $this->getForeignId())->where('t1.key LIKE', 'o_t11_%')->findAll()->getData();
			$current = array();
			foreach ($rows as $row)
			{
				$current[$row['key']] = $row;
			}
			$updates = array();
			$colours = array('header', 'page', 'card', 'heading', 'body', 'accent', 'button', 'button_hover', 'active', 'inactive');
			foreach ($colours as $c)
			{
				if (isset($_POST['t11_' . $c]) && is_string($_POST['t11_' . $c]) && preg_match('/^#[0-9a-fA-F]{6}$/', $_POST['t11_' . $c]) && isset($current['o_t11_' . $c]))
				{
					$updates['o_t11_' . $c] = strtolower($_POST['t11_' . $c]);
				}
			}
			foreach (array('palette', 'font', 'btn_shape', 'card_corners', 'image_fit', 'border_width') as $e)
			{
				if (isset($_POST['t11_' . $e]) && is_string($_POST['t11_' . $e]) && isset($current['o_t11_' . $e]))
				{
					list($list, ) = explode('::', $current['o_t11_' . $e]['value']);
					if (in_array($_POST['t11_' . $e], explode('|', $list), true))
					{
						$updates['o_t11_' . $e] = $list . '::' . $_POST['t11_' . $e];
					}
				}
			}
			if (isset($current['o_t11_show_logo']))
			{
				$updates['o_t11_show_logo'] = 'Yes|No::' . (!empty($_POST['t11_show_logo']) ? 'Yes' : 'No');
			}
			if (isset($_POST['t11_logo_icon']) && is_string($_POST['t11_logo_icon']) && isset($current['o_t11_logo_icon']))
			{
				if (!function_exists('t11_logo_icons')) { include_once PJ_INSTALL_PATH . 'templates/default/theme11/elements/icons.php'; }
				if (in_array($_POST['t11_logo_icon'], t11_logo_icons(), true))
				{
					$updates['o_t11_logo_icon'] = $_POST['t11_logo_icon'];
				}
			}
			foreach ($updates as $key => $value)
			{
				pjOptionModel::factory()
					->where('foreign_id', $this->getForeignId())
					->where('`key`', $key)
					->limit(1)
					->modifyAll(array('value' => $value));
			}
			pjAppController::jsonResponse(array('status' => 'OK', 'text' => __('lblT11Saved', true)));
		}
		pjAppController::jsonResponse(array('status' => 'ERR', 'text' => __('lblT11SaveError', true)));
	}
}
?>