<?php
/**
 * Theme 11 - one listing card. Expects $v (listing row), $card_source (NULL|'featured').
 */
$car_types = __('car_types', true);
$title = !empty($v['listing_title']) ? stripslashes($v['listing_title']) : trim(stripslashes($v['make'] . ' ' . $v['model']));
$image = PJ_INSTALL_URL . PJ_IMG_PATH . 'frontend/842x582.jpg';
$has_photo = false;
$img_key = isset($card_source) && $card_source == 'featured' ? 'medium_image' : 'image';
if (!empty($v[$img_key]) && is_file(PJ_INSTALL_PATH . $v[$img_key]))
{
	$image = PJ_INSTALL_URL . $v[$img_key];
	$has_photo = true;
}
$in_compare = isset($_SESSION[$controller->compareList]) && in_array($v['id'], $_SESSION[$controller->compareList]);
$price = NULL;
if (!empty($v['listing_price']))
{
	$price = pjUtil::formatCurrencySign($v['listing_price'], $tpl['option_arr']['o_currency'], ' ');
}
$src = isset($card_source) && $card_source == 'featured' ? 'source=featured' : NULL;
if ($tpl['option_arr']['o_seo_url'] == 'No')
{
	$url = $_SERVER['SCRIPT_NAME'] . '?controller=pjListings&amp;action=pjActionView&amp;id=' . (int) $v['id'] . ($src ? '&amp;' . $src : NULL) . (isset($_GET['iframe']) ? '&amp;iframe' : NULL);
} else {
	$path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
	$path = $path == '/' ? '' : $path;
	$url = $path . '/' . $controller->friendlyURL($v['listing_title']) . '-' . (int) $v['id'] . '.html' . ($src ? '?' . $src : NULL);
}
$year = NULL;
if (!empty($v['listing_year']))
{
	$year = (!empty($v['listing_month']) ? str_pad($v['listing_month'], 2, '0', STR_PAD_LEFT) . '/' : '') . $v['listing_year'];
}
# short plain-text description for the hover panel (CSS clamps it to 3 lines)
$hover_desc = '';
if (!empty($v['listing_description']))
{
	$hover_desc = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(stripslashes((string) $v['listing_description'])), ENT_QUOTES, 'UTF-8')));
	if (function_exists('mb_strlen') && mb_strlen($hover_desc, 'UTF-8') > 240)
	{
		$hover_desc = rtrim(mb_substr($hover_desc, 0, 240, 'UTF-8')) . '…';
	}
}
$loc = array();
if (!empty($v['address_city'])) { $loc[] = stripslashes($v['address_city']); }
if (!empty($v['address_state'])) { $loc[] = stripslashes($v['address_state']); }
?>
<article class="t11-card">
	<div class="t11-media">
		<?php
		?><img src="<?php echo $image; ?>" alt="<?php echo pjSanitize::html($title); ?>" loading="lazy" class="<?php echo $has_photo ? '' : 't11-img-default'; ?>">
		<?php
		if ($hover_desc !== '')
		{
			?><div class="t11-hoverdesc"><span><?php echo pjSanitize::html($hover_desc); ?></span></div><?php
		}
		?>
		<div class="t11-badges">
			<?php
			if (isset($v['is_featured']) && $v['is_featured'] == 'T')
			{
				?><span class="t11-tag t11-tag-feat"><?php echo t11_icon('star'); ?><?php __('front_t11_featured'); ?></span><?php
			}
			if (!empty($v['car_type']) && isset($car_types[$v['car_type']]))
			{
				?><span class="t11-tag"><?php echo pjSanitize::html($car_types[$v['car_type']]); ?></span><?php
			}
			?>
		</div>
		<?php
		if ($price)
		{
			?><div class="t11-price"><strong><?php echo $price; ?></strong></div><?php
		} else {
			?><div class="t11-price t11-na"><strong><?php __('front_t11_na'); ?></strong></div><?php
		}
		?>
	</div>
	<div class="t11-body">
		<h3 class="t11-title"><a href="<?php echo $url; ?>"><?php echo pjSanitize::html($title); ?></a></h3>
		<?php
		if (!empty($loc))
		{
			?><p class="t11-addr"><?php echo t11_icon('pin'); ?><span><?php echo pjSanitize::html(join(', ', $loc)); ?></span></p><?php
		}
		?>
		<ul class="t11-facts">
			<li<?php echo $year ? '' : ' class="t11-na"'; ?>><?php echo t11_icon('cal'); ?><b><?php echo $year ? pjSanitize::html($year) : __('front_t11_na', true); ?></b></li>
			<li<?php echo !empty($v['listing_mileage']) ? '' : ' class="t11-na"'; ?>><?php echo t11_icon('gauge'); ?><b><?php echo !empty($v['listing_mileage']) ? pjUtil::showMileage($tpl['option_arr']['o_mileage_in'], $v['listing_mileage']) : __('front_t11_na', true); ?></b></li>
			<li<?php echo !empty($v['listing_power']) ? '' : ' class="t11-na"'; ?>><?php echo t11_icon('bolt'); ?><b><?php echo !empty($v['listing_power']) ? pjUtil::showPower($tpl['option_arr']['o_power_in'], $v['listing_power']) : __('front_t11_na', true); ?></b></li>
		</ul>
		<div class="t11-foot">
			<span class="t11-type"><?php __('front_label_refid'); ?> <?php echo pjSanitize::html(stripslashes($v['listing_refid'])); ?></span>
			<button type="button" class="t11-cmpbtn<?php echo $in_compare ? ' on' : NULL; ?>" data-id="<?php echo (int) $v['id']; ?>" aria-pressed="<?php echo $in_compare ? 'true' : 'false'; ?>" data-add="<?php echo pjSanitize::html(__('front_label_add_compare', true)); ?>" data-remove="<?php echo pjSanitize::html(__('front_label_remove_compare', true)); ?>">
				<span class="t11-cmp-ic t11-cmp-plus"><?php echo t11_icon('plus'); ?></span><span class="t11-cmp-ic t11-cmp-check"><?php echo t11_icon('check'); ?></span>
				<span class="t11-cmp-txt"><?php echo pjSanitize::html($in_compare ? __('front_label_remove_compare', true) : __('front_label_add_compare', true)); ?></span>
			</button>
		</div>
	</div>
</article>
