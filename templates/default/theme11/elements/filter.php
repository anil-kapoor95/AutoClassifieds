<?php
/**
 * Theme 11 - search card (replaces the left filter sidebar).
 * Keeps every id / class / field name the script JS and the controller rely on.
 */
$action = $_SERVER['PHP_SELF'];
if ($tpl['option_arr']['o_seo_url'] == 'Yes')
{
	$path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
	$path = $path == '/' ? '' : $path;
	$action = $path . '/' . $tpl['option_arr']['o_seo_home_page'];
}
$type_filter_arr = array();
if (isset($_GET['car_type']))
{
	$type_filter_arr = explode(",", $_GET['car_type']);
}
$year_from = 1950;
$year_to = date('Y');
if (isset($_GET['year_from']) && (int) $_GET['year_from'] > 0 && isset($_GET['year_to']) && (int) $_GET['year_to'] > 0)
{
	$year_from = (int) $_GET['year_from'];
	$year_to = (int) $_GET['year_to'];
}
$mileage_from = pjUtil::showMileage($tpl['option_arr']['o_mileage_in'], 0);
$mileage_to = pjUtil::showMileage($tpl['option_arr']['o_mileage_in'], 500000);
if (isset($_GET['mileage_from']) && (int) $_GET['mileage_from'] >= 0 && isset($_GET['mileage_to']) && (int) $_GET['mileage_to'] > 0)
{
	$mileage_from = pjUtil::showMileage($tpl['option_arr']['o_mileage_in'], (int) $_GET['mileage_from']);
	$mileage_to = pjUtil::showMileage($tpl['option_arr']['o_mileage_in'], (int) $_GET['mileage_to']);
}
$price_from = pjUtil::formatCurrencySign(0, $tpl['option_arr']['o_currency']);
$price_to = pjUtil::formatCurrencySign(500000, $tpl['option_arr']['o_currency']);
if (isset($_GET['price_from']) && (int) $_GET['price_from'] >= 0 && isset($_GET['price_to']) && (int) $_GET['price_to'] > 0)
{
	$price_from = pjUtil::formatCurrencySign((int) $_GET['price_from'], $tpl['option_arr']['o_currency']);
	$price_to = pjUtil::formatCurrencySign((int) $_GET['price_to'], $tpl['option_arr']['o_currency']);
}
$more_open = false;
foreach (array('year_from', 'mileage_from', 'price_from', 'feature_colors_id') as $k)
{
	if (!empty($_GET[$k]) && (int) $_GET[$k] > 0 && !($k == 'year_from' && (int) $_GET[$k] <= 1950))
	{
		$more_open = true;
	}
}
$clear_url = $_SERVER['PHP_SELF'] . '?controller=pjListings&amp;action=pjActionCars';
if ($tpl['option_arr']['o_seo_url'] == 'Yes')
{
	$clear_url = $tpl['option_arr']['o_listing_page'];
}
?>
<form id="frmCRLFilterSort" name="frmCRLFilterSort" action="<?php echo $action; ?>" method="get" class="t11-search">
	<?php
	if ($tpl['option_arr']['o_seo_url'] == 'No')
	{
		?>
		<input type="hidden" name="controller" value="pjListings" />
		<input type="hidden" name="action" value="pjActionCars" />
		<?php if (isset($_GET['iframe'])) { ?><input type="hidden" name="iframe" value="" /><?php } ?>
		<?php
	}
	?>
	<input type="hidden" name="listing_search" value="1" />
	<input id="pjAcFilterCarType" type="hidden" name="car_type" value="<?php echo isset($_GET['car_type']) ? pjSanitize::html($_GET['car_type']) : NULL; ?>"/>
	<input type="hidden" id="pjAcFilterYearFrom" name="year_from" value="<?php echo isset($_GET['year_from']) ? pjSanitize::html($_GET['year_from']) : NULL; ?>"/>
	<input type="hidden" id="pjAcFilterYearTo" name="year_to" value="<?php echo isset($_GET['year_to']) ? pjSanitize::html($_GET['year_to']) : NULL; ?>"/>
	<input type="hidden" id="pjAcFilterMileageFrom" name="mileage_from" value="<?php echo isset($_GET['mileage_from']) ? pjSanitize::html($_GET['mileage_from']) : NULL; ?>"/>
	<input type="hidden" id="pjAcFilterMileageTo" name="mileage_to" value="<?php echo isset($_GET['mileage_to']) ? pjSanitize::html($_GET['mileage_to']) : NULL; ?>"/>
	<input type="hidden" id="pjAcFilterPriceFrom" name="price_from" value="<?php echo isset($_GET['price_from']) ? pjSanitize::html($_GET['price_from']) : NULL; ?>"/>
	<input type="hidden" id="pjAcFilterPriceTo" name="price_to" value="<?php echo isset($_GET['price_to']) ? pjSanitize::html($_GET['price_to']) : NULL; ?>"/>
	<input type="hidden" name="sortby" value="<?php echo isset($_GET['sortby']) ? pjSanitize::html($_GET['sortby']) : NULL; ?>"/>
	<input type="hidden" name="direction" value="<?php echo isset($_GET['direction']) ? pjSanitize::html($_GET['direction']) : NULL; ?>"/>

	<div class="t11-seg" role="group">
		<a href="#" class="t11-seg-btn pjAcFilterTypeAll<?php echo empty($type_filter_arr[0]) ? ' on' : NULL; ?>"><?php echo t11_icon('car'); ?><span><?php __('front_t11_all'); ?></span></a>
		<label class="t11-seg-btn<?php echo in_array('used', $type_filter_arr) ? ' on' : NULL; ?>" for="used_cars">
			<input type="checkbox" class="pjAcFilterType t11-single" id="used_cars"<?php echo in_array('used', $type_filter_arr) ? ' checked="checked"' : NULL; ?> value="used"/>
			<span><?php __('front_label_used_cars'); ?></span>
		</label>
		<label class="t11-seg-btn<?php echo in_array('new', $type_filter_arr) ? ' on' : NULL; ?>" for="new_cars">
			<input type="checkbox" class="pjAcFilterType t11-single" id="new_cars"<?php echo in_array('new', $type_filter_arr) ? ' checked="checked"' : NULL; ?> value="new"/>
			<span><?php __('front_label_new_cars'); ?></span>
		</label>
	</div>

	<div class="t11-search-row">
		<div class="t11-field">
			<label class="t11-lab"><?php __('front_label_make'); ?></label>
			<div class="t11-input-ic"><?php echo t11_icon('car'); ?>
				<select name="make_id" class="form-control pjAcSelectorFilter">
					<option value="">-- <?php __('front_label_select'); ?> --</option>
					<?php
					foreach ($tpl['make_arr'] as $v)
					{
						?><option value="<?php echo (int) $v['id']; ?>"<?php echo (isset($_GET['make_id']) && $_GET['make_id'] == $v['id']) ? ' selected="selected"' : NULL; ?>><?php echo stripslashes($v['name']); ?></option><?php
					}
					?>
				</select>
			</div>
		</div>
		<div class="t11-field">
			<label class="t11-lab"><?php __('front_label_model'); ?></label>
			<div class="t11-input-ic"><?php echo t11_icon('car'); ?>
				<select name="model_id" class="form-control pjAcSelectorFilter">
					<option value="">-- <?php __('front_label_select'); ?> --</option>
					<?php
					foreach ($tpl['model_arr'] as $v)
					{
						?><option value="<?php echo (int) $v['id']; ?>"<?php echo (isset($_GET['model_id']) && $_GET['model_id'] == $v['id']) ? ' selected="selected"' : NULL; ?>><?php echo stripslashes($v['name']); ?></option><?php
					}
					?>
				</select>
			</div>
		</div>
		<div class="t11-field">
			<label class="t11-lab"><?php __('front_label_fuel_type'); ?></label>
			<select name="feature_fuel_id" class="form-control pjAcSelectorFilter">
				<option value="">-- <?php __('front_label_select'); ?> --</option>
				<?php
				foreach ($tpl['fuel_arr'] as $v)
				{
					?><option value="<?php echo (int) $v['id']; ?>"<?php echo (isset($_GET['feature_fuel_id']) && $_GET['feature_fuel_id'] == $v['id']) ? ' selected="selected"' : NULL; ?>><?php echo stripslashes($v['name']); ?></option><?php
				}
				?>
			</select>
		</div>
	</div>

	<details class="t11-more"<?php echo $more_open ? ' open="open"' : NULL; ?>>
		<summary><?php echo t11_icon('filter'); ?><span><?php __('front_t11_more_filters'); ?></span></summary>
		<div class="t11-more-grid">
			<div class="t11-field">
				<label class="t11-lab"><?php __('front_label_first_registration'); ?></label>
				<div class="range clearfix"><div id="pjAcRegistrationSlider"></div><p><span id="pjAcRegistrationLabel"><?php echo $year_from . ' - ' . $year_to; ?></span></p></div>
			</div>
			<div class="t11-field">
				<label class="t11-lab"><?php __('front_label_mileage'); ?></label>
				<div class="range clearfix"><div id="pjAcMileageSlider"></div><p><span id="pjAcMileageLabel" data-mileage="<?php echo pjSanitize::html($tpl['option_arr']['o_mileage_in']); ?>"><?php echo $mileage_from . ' - ' . $mileage_to; ?></span></p></div>
			</div>
			<div class="t11-field">
				<label class="t11-lab"><?php __('front_label_price'); ?></label>
				<div class="range clearfix"><div id="pjAcPriceSlider"></div><p><span id="pjAcPriceLabel" data-currency="<?php echo pjSanitize::html($tpl['option_arr']['o_currency']); ?>"><?php echo $price_from . ' - ' . $price_to; ?></span></p></div>
			</div>
			<div class="t11-field">
				<label class="t11-lab"><?php __('front_label_color'); ?></label>
				<select name="feature_colors_id" class="form-control pjAcSelectorFilter">
					<option value="">-- <?php __('front_label_select'); ?> --</option>
					<?php
					foreach ($tpl['color_arr'] as $v)
					{
						?><option value="<?php echo (int) $v['id']; ?>"<?php echo (isset($_GET['feature_colors_id']) && $_GET['feature_colors_id'] == $v['id']) ? ' selected="selected"' : NULL; ?>><?php echo stripslashes($v['name']); ?></option><?php
					}
					?>
				</select>
			</div>
		</div>
	</details>
</form>
