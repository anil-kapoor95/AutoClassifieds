<?php
mt_srand();
$index = mt_rand(1, 9999);
?>
<div id="pjWrapper" class="t11">
	<div class="t11-wrap">
		<?php
		include_once dirname(__FILE__) . '/elements/header.php';
		if (isset($tpl['arr']))
		{
			$a = $tpl['arr'];
			$back = !empty($_SERVER['HTTP_REFERER']) ? pjSanitize::html($_SERVER['HTTP_REFERER']) : $_SERVER['PHP_SELF'] . '?controller=pjListings&amp;action=pjActionCars' . (isset($_GET['iframe']) ? '&amp;iframe' : NULL);
			$price = NULL;
			if (!empty($a['listing_price']))
			{
				$price = pjUtil::formatCurrencySign($a['listing_price'], $tpl['option_arr']['o_currency'], ' ');
			}
			$car_type = __('car_types', true);
			$gallery = array_values($tpl['gallery_arr']);
			$gcount = count($gallery);
			$loc = array();
			if (!empty($a['address_city'])) { $loc[] = stripslashes($a['address_city']); }
			if (!empty($a['address_state'])) { $loc[] = stripslashes($a['address_state']); }
			if (!empty($a['country_title'])) { $loc[] = stripslashes($a['country_title']); }
			$reg = NULL;
			if (!empty($a['listing_year']))
			{
				$reg = (!empty($a['listing_month']) ? str_pad($a['listing_month'], 2, '0', STR_PAD_LEFT) . '/' : '') . $a['listing_year'];
			}
			?>
			<a href="<?php echo $back; ?>" class="t11-back"><?php echo t11_icon('back'); ?><span><?php __('front_button_back'); ?></span></a>

			<div class="t11-gallery t11-gallery-<?php echo max(1, min($gcount, 3)); ?>">
				<?php
				if ($gcount > 0)
				{
					foreach ($gallery as $k => $g)
					{
						$cls = $k > 2 ? ' t11-g-hidden' : '';
						?>
						<a href="<?php echo PJ_INSTALL_URL . $g['large_path']; ?>" class="pjYpFancybox t11-g<?php echo $cls; ?>" rel="pjYpGallery">
							<img src="<?php echo PJ_INSTALL_URL . ($k == 0 ? $g['large_path'] : $g['medium_path']); ?>" alt="">
							<?php
							if ($k == 2 && $gcount > 3)
							{
								?><span class="t11-more-photos">+<?php echo $gcount - 3; ?> <?php __('front_t11_more_photos'); ?></span><?php
							}
							?>
						</a>
						<?php
					}
				} else {
					?><div class="t11-g"><img src="<?php echo PJ_INSTALL_URL . PJ_IMG_PATH . 'frontend/842x582.jpg'; ?>" alt="" class="t11-img-default"></div><?php
				}
				?>
			</div>

			<div class="t11-layout">
				<div class="t11-main">
					<div class="t11-panel">
						<div class="t11-chips">
							<?php if ($a['is_featured'] == 'T') { ?><span class="t11-chip-hl"><?php echo t11_icon('star'); ?><?php __('front_t11_featured'); ?></span><?php } ?>
							<span><?php echo pjSanitize::html($car_type[$a['car_type']]); ?></span>
						</div>
						<h1 class="t11-h1"><?php echo pjSanitize::html(stripslashes($a['listing_title'])); ?></h1>
						<?php if (!empty($loc)) { ?><p class="t11-addr"><?php echo t11_icon('pin'); ?><span><?php echo pjSanitize::html(join(', ', $loc)); ?></span></p><?php } ?>
						<div class="t11-keyfacts">
							<?php if ($reg) { ?><div><small><?php __('front_label_first_registration'); ?></small><b><?php echo pjSanitize::html($reg); ?></b></div><?php } ?>
							<?php if (!empty($a['listing_mileage'])) { ?><div><small><?php __('front_label_mileage'); ?></small><b><?php echo pjUtil::showMileage($tpl['option_arr']['o_mileage_in'], $a['listing_mileage']); ?></b></div><?php } ?>
							<?php if (!empty($a['listing_power'])) { ?><div><small><?php __('front_label_power'); ?></small><b><?php echo pjUtil::showPower($tpl['option_arr']['o_power_in'], $a['listing_power']); ?></b></div><?php } ?>
							<div><small><?php __('front_label_refid'); ?></small><b><?php echo pjSanitize::html(stripslashes($a['listing_refid'])); ?></b></div>
						</div>
						<?php
						if (!empty($a['listing_description']))
						{
							?>
							<h3><?php __('front_label_description'); ?></h3>
							<div class="t11-desc"><?php echo nl2br(stripslashes($a['listing_description'])); ?></div>
							<?php
						}
						?>
					</div>

					<div class="t11-panel">
						<h3><?php __('front_t11_specs'); ?></h3>
						<dl class="t11-dl">
							<dt><?php __('front_label_type'); ?></dt><dd><?php echo pjSanitize::html($car_type[$a['car_type']]); ?></dd>
							<dt><?php __('front_label_make'); ?></dt><dd><?php echo pjSanitize::html(stripslashes($a['make'])); ?></dd>
							<dt><?php __('front_label_model'); ?></dt><dd><?php echo pjSanitize::html(stripslashes($a['model'])); ?></dd>
							<?php
							$feature_types = __('feature_types', true);
							foreach ($feature_types as $k => $label)
							{
								foreach ($tpl['feature_arr'] as $feature)
								{
									if ($feature['type'] == $k && isset($a['feature_' . $k . '_id']) && $a['feature_' . $k . '_id'] == $feature['id'])
									{
										?><dt><?php echo pjSanitize::html(stripslashes($label)); ?></dt><dd><?php echo pjSanitize::html(stripslashes($feature['name'])); ?></dd><?php
									}
								}
							}
							?>
						</dl>
					</div>

					<?php
					if (!empty($a['extras']))
					{
						?>
						<div class="t11-panel">
							<h3><?php __('front_label_extras'); ?></h3>
							<div class="t11-chips">
								<?php foreach (explode(", ", $a['extras']) as $extra) { ?><span><?php echo pjSanitize::html($extra); ?></span><?php } ?>
							</div>
						</div>
						<?php
					}
					?>
				</div>

				<aside class="t11-side">
					<div class="t11-panel">
						<?php if ($price) { ?><div class="t11-bigprice"><?php echo $price; ?></div><?php } ?>
						<p class="t11-compare-row">
							<a href="#" class="btn t11-btn-line pjAcAddCompare" data-id="<?php echo (int) $a['id']; ?>" style="display:<?php echo isset($_SESSION[$controller->compareList]) ? (!in_array($a['id'], $_SESSION[$controller->compareList]) ? 'inline-flex' : 'none') : 'inline-flex'; ?>"><?php echo t11_icon('plus'); ?><span><?php __('front_label_add_compare'); ?></span></a>
							<a href="#" class="btn t11-btn-line pjAcRemoveCompare" data-id="<?php echo (int) $a['id']; ?>" style="display:<?php echo isset($_SESSION[$controller->compareList]) ? (in_array($a['id'], $_SESSION[$controller->compareList]) ? 'inline-flex' : 'none') : 'none'; ?>"><?php echo t11_icon('minus'); ?><span><?php __('front_label_remove_compare'); ?></span></a>
						</p>
						<?php
						$personal_titles = __('personal_titles', true, false);
						$name_arr = array();
						if (!empty($a['contact_title']) && isset($personal_titles[$a['contact_title']])) { $name_arr[] = $personal_titles[$a['contact_title']]; }
						if (!empty($a['name'])) { $name_arr[] = stripslashes($a['name']); }
						$rows = array();
						if (!empty($a['contact_phone'])) { $rows[] = array(__('front_label_phone', true), pjSanitize::html(stripslashes($a['contact_phone']))); }
						if (!empty($a['contact_mobile'])) { $rows[] = array(__('front_label_mobile', true), pjSanitize::html(stripslashes($a['contact_mobile']))); }
						if (!empty($a['contact_fax'])) { $rows[] = array(__('front_label_fax', true), pjSanitize::html(stripslashes($a['contact_fax']))); }
						if (!empty($a['email'])) { $rows[] = array(__('front_label_email', true), preg_match('/^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,24}$/i', $a['email']) ? '<a href="mailto:' . pjSanitize::html($a['email']) . '">' . pjSanitize::html($a['email']) . '</a>' : pjSanitize::html($a['email'])); }
						if (!empty($a['contact_url'])) { $u = stripslashes($a['contact_url']); $rows[] = array(__('front_label_website', true), preg_match('#^https?://#i', $u) ? '<a href="' . pjSanitize::html($u) . '" target="_blank" rel="noopener">' . pjSanitize::html($u) . '</a>' : pjSanitize::html($u)); }
						$addr = array();
						foreach (array('address_content', 'address_postcode', 'address_city', 'address_state', 'country_title') as $f) { if (!empty($a[$f])) { $addr[] = stripslashes($a[$f]); } }
						if (!empty($addr)) { $rows[] = array(__('front_label_address', true), pjSanitize::html(join(', ', $addr))); }
						if (!empty($name_arr) || !empty($rows))
						{
							?>
							<h3><?php __('front_t11_dealer'); ?></h3>
							<?php if (!empty($name_arr)) { ?><div class="t11-dealer-name"><?php echo pjSanitize::html(join(' ', $name_arr)); ?></div><?php } ?>
							<dl class="t11-dl t11-dl-sm">
								<?php foreach ($rows as $r) { ?><dt><?php echo pjSanitize::html($r[0]); ?></dt><dd><?php echo $r[1]; ?></dd><?php } ?>
							</dl>
							<?php
						}
						?>
					</div>

					<div id="pjAcContactSection" class="t11-panel pjAcContactSection">
						<h3><?php __('front_label_contact_title'); ?></h3>
						<form id="frmAcContactDealer" name="frmAcContactDealer" action="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjListings&amp;action=pjActionContact<?php echo isset($_GET['iframe']) ? '&amp;iframe' : NULL; ?>" method="post" role="form">
							<input type="hidden" id="crl_install_folder" name="install_folder" value="<?php echo PJ_INSTALL_FOLDER; ?>" />
							<input type="hidden" name="listing_contact" value="1" />
							<input type="hidden" name="listing_id" value="<?php echo (int) $a['id']; ?>" />
							<?php
							if ($tpl['contact_message'] != null)
							{
								$status = __('contact_status', true);
								if ($tpl['contact_message'] == 9999)
								{
									?><div class="t11-alert t11-alert-ok"><?php echo $status[9999]; ?></div><?php
								} else {
									?><div class="t11-alert t11-alert-bad"><?php echo @$status[$tpl['contact_message']]; ?></div><?php
								}
							}
							?>
							<div class="t11-field">
								<label class="t11-lab"><?php __('front_label_name'); ?> *</label>
								<input type="text" name="contact_name" class="form-control required" data-msg-required="<?php __('front_field_required'); ?>">
								<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
							</div>
							<div class="t11-field">
								<label class="t11-lab"><?php __('front_label_email'); ?> *</label>
								<input type="text" name="contact_email" class="form-control required email" data-msg-required="<?php __('front_field_required'); ?>" data-msg-email="<?php __('front_email_invalid'); ?>">
								<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
							</div>
							<div class="t11-field">
								<label class="t11-lab"><?php __('front_label_your_question'); ?> *</label>
								<textarea name="contact_message" cols="30" rows="4" class="form-control required" data-msg-required="<?php __('front_field_required'); ?>"><?php echo pjSanitize::html($tpl['message']); ?></textarea>
								<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
							</div>
							<div class="t11-field">
								<label class="t11-lab"><?php __('front_label_captcha'); ?> *</label>
								<div class="t11-captcha">
									<input type="text" name="captcha" class="form-control required" maxlength="6" autocomplete="off" data-msg-required="<?php __('front_field_required'); ?>" data-msg-remote="<?php __('front_captcha_incorrect'); ?>">
									<img id="pjCrCaptchaImage" class="pjCrCaptchaImage crl-captcha" src="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFront&amp;action=pjActionCaptcha&amp;rand=<?php echo rand(1, 999999); ?>" alt="CAPTCHA" />
								</div>
								<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
							</div>
							<button type="submit" class="btn t11-block"><?php echo t11_icon('mail'); ?><span><?php __('front_button_send'); ?></span></button>
						</form>
					</div>
				</aside>
			</div>
			<?php
		} else {
			?>
			<div class="t11-empty">
				<div class="t11-empty-ic"><?php echo t11_icon('x'); ?></div>
				<h3><?php __('front_non_existing_car'); ?></h3>
				<?php
				$back2 = $_SERVER['PHP_SELF'] . '?controller=pjListings&amp;action=pjActionCars' . (isset($_GET['iframe']) ? '&amp;iframe' : NULL);
				?>
				<a href="<?php echo $back2; ?>" class="btn"><?php __('front_t11_back_to_results'); ?></a>
			</div>
			<?php
		}
		?>
	</div>
</div>
<?php include dirname(dirname(__FILE__)) . '/elements/loadjs.php'; ?>
