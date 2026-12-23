<?php
include_once dirname(__FILE__) . '/elements/icons.php';
$opt = $tpl['option_arr'];
$ifr = isset($_GET['iframe']) ? '&amp;iframe' : '';
$esc = function ($v) { return pjSanitize::html(stripslashes((string) $v)); };

// ---- lookup of feature names by id (fuel, gearbox, doors, seats, class, type, colors)
$feature_name = array();
foreach ((array) $tpl['feature_arr'] as $f)
{
	$feature_name[$f['id']] = stripslashes((string) $f['name']);
}
$feature_types = __('feature_types', true);
$arr = !empty($tpl['arr']) ? array_values($tpl['arr']) : array();
$n = count($arr);

// ---- build the comparison rows: each row = label + one raw value per vehicle (NULL/'' = missing)
$rows = array();
$add = function ($group, $key, $label, $vals, $disp = NULL, $opts = array()) use (&$rows) {
	$rows[] = array_merge(array('group' => $group, 'key' => $key, 'label' => $label, 'vals' => $vals, 'disp' => $disp, 'always' => false, 'best' => NULL, 'badge' => NULL, 'long' => false), $opts);
};
$col = function ($field) use ($arr) {
	$out = array();
	foreach ($arr as $v) { $out[] = isset($v[$field]) ? $v[$field] : NULL; }
	return $out;
};
$featcol = function ($type) use ($arr, $feature_name) {
	$out = array();
	foreach ($arr as $v)
	{
		$id = isset($v['feature_' . $type . '_id']) ? $v['feature_' . $type . '_id'] : NULL;
		$out[] = ($id && isset($feature_name[$id])) ? $feature_name[$id] : NULL;
	}
	return $out;
};

$prices = array(); $years = array(); $miles = array(); $powers = array(); $cond = array(); $reg = array(); $seller = array(); $desc = array();
foreach ($arr as $v)
{
	$prices[] = (isset($v['listing_price']) && (float) $v['listing_price'] > 0) ? (float) $v['listing_price'] : NULL;
	$years[]  = !empty($v['listing_year']) && (int) $v['listing_year'] > 0 ? (int) $v['listing_year'] : NULL;
	$miles[]  = (isset($v['listing_mileage']) && $v['listing_mileage'] !== '' && $v['listing_mileage'] !== NULL) ? (int) $v['listing_mileage'] : NULL;
	$powers[] = (!empty($v['listing_power'])) ? (int) $v['listing_power'] : NULL;
	$cond[]   = $v['car_type'] == 'new' ? 'new' : ($v['car_type'] == 'used' ? 'used' : NULL);
	$reg[]    = (!empty($v['listing_year']) && !empty($v['listing_month'])) ? str_pad((int) $v['listing_month'], 2, '0', STR_PAD_LEFT) . '/' . $v['listing_year'] : NULL;
	$seller[] = (isset($v['owner_show']) && $v['owner_show'] == 'T' && !empty($v['name'])) ? stripslashes($v['name']) : NULL;
	$d = trim(strip_tags(stripslashes((string) $v['listing_description'])));
	if (function_exists('mb_strlen') && mb_strlen($d, 'UTF-8') > 240) { $d = mb_substr($d, 0, 240, 'UTF-8') . '…'; }
	$desc[] = $d !== '' ? $d : NULL;
}
$disp_price = array(); $disp_miles = array(); $disp_power = array(); $disp_cond = array();
foreach ($arr as $i => $v)
{
	$disp_price[] = $prices[$i] !== NULL ? pjUtil::formatCurrencySign($v['listing_price'], $opt['o_currency'], ' ') : NULL;
	$disp_miles[] = $miles[$i] !== NULL ? pjUtil::showMileage($opt['o_mileage_in'], $miles[$i]) : NULL;
	$disp_power[] = $powers[$i] !== NULL ? pjUtil::showPower($opt['o_power_in'], $powers[$i]) : NULL;
	$disp_cond[]  = $cond[$i] == 'new' ? __('front_t11_cmp_new', true) : ($cond[$i] == 'used' ? __('front_t11_cmp_used', true) : NULL);
}

$G_OV = 'front_t11_cmp_g_overview'; $G_EN = 'front_t11_cmp_g_engine'; $G_BO = 'front_t11_cmp_g_body'; $G_SE = 'front_t11_cmp_g_seller'; $G_MO = 'front_t11_cmp_g_more';
$add($G_OV, 'price',   __('front_label_price', true), $prices, $disp_price, array('always' => true, 'best' => 'min', 'badge' => 'front_t11_cmp_best_price', 'strong' => true, 'html' => true));
$add($G_OV, 'cond',    __('front_t11_cmp_condition', true), $cond, $disp_cond, array('always' => true));
$add($G_OV, 'make',    __('front_label_make', true), $col('make'), NULL, array('always' => true));
$add($G_OV, 'model',   __('front_label_model', true), $col('model'), NULL, array('always' => true));
$add($G_OV, 'year',    __('front_label_year', true), $years, NULL, array('always' => true, 'best' => 'max', 'badge' => 'front_t11_cmp_newest'));
$add($G_OV, 'reg',     __('front_label_first_registration', true), $reg);
$add($G_OV, 'mileage', __('front_label_mileage', true), $miles, $disp_miles, array('always' => true, 'best' => 'min', 'badge' => 'front_t11_cmp_low_mileage'));
$add($G_EN, 'power',   __('front_label_power', true), $powers, $disp_power, array('always' => true, 'best' => 'max', 'badge' => 'front_t11_cmp_most_power'));
$add($G_EN, 'fuel',    isset($feature_types['fuel']) ? stripslashes($feature_types['fuel']) : '', $featcol('fuel'), NULL, array('always' => true));
$add($G_EN, 'gearbox', isset($feature_types['gearbox']) ? stripslashes($feature_types['gearbox']) : '', $featcol('gearbox'), NULL, array('always' => true));
$add($G_EN, 'class',   isset($feature_types['class']) ? stripslashes($feature_types['class']) : '', $featcol('class'));
$add($G_BO, 'type',    isset($feature_types['type']) ? stripslashes($feature_types['type']) : '', $featcol('type'), NULL, array('always' => true));
$add($G_BO, 'doors',   isset($feature_types['doors']) ? stripslashes($feature_types['doors']) : '', $featcol('doors'));
$add($G_BO, 'seats',   isset($feature_types['seats']) ? stripslashes($feature_types['seats']) : '', $featcol('seats'));
$add($G_BO, 'colors',  isset($feature_types['colors']) ? stripslashes($feature_types['colors']) : '', $featcol('colors'));
$add($G_SE, 'seller',  __('front_t11_cmp_seller', true), $seller, NULL, array('always' => true));
$add($G_SE, 'refid',   __('front_label_refid', true), $col('listing_refid'));
$add($G_SE, 'views',   __('front_label_views', true), $col('views'));
$add($G_MO, 'extras',  __('front_label_extras', true), $col('extras'), NULL, array('long' => true));
$add($G_MO, 'desc',    __('front_label_description', true), $desc, NULL, array('long' => true));

// ---- analyse rows: missing, difference, best
foreach ($rows as $ri => $r)
{
	$norm = array();
	$present = 0;
	foreach ($r['vals'] as $x)
	{
		$m = ($x === NULL || trim((string) $x) === '');
		$norm[] = $m ? '' : strtolower(trim((string) $x));
		if (!$m) { $present++; }
	}
	$rows[$ri]['present'] = $present;
	$rows[$ri]['diff'] = ($n > 1 && count(array_unique($norm)) > 1);
	$rows[$ri]['hide'] = (!$r['always'] && $present == 0);
	$rows[$ri]['bestidx'] = array();
	if ($n > 1 && $r['best'] && $present > 1)
	{
		$nums = array();
		foreach ($r['vals'] as $i => $x) { if ($x !== NULL && $x !== '') { $nums[$i] = (float) $x; } }
		if (count(array_unique($nums)) > 1)
		{
			$target = $r['best'] == 'min' ? min($nums) : max($nums);
			foreach ($nums as $i => $x) { if ($x == $target) { $rows[$ri]['bestidx'][] = $i; } }
		}
	}
}
$na = __('front_t11_cmp_na', true);
?>
<div id="pjWrapper" class="t11">
	<div class="t11-wrap t11-plain">
		<?php include_once dirname(__FILE__) . '/elements/header.php';?>
		<?php $u_cars = $u_home; ?>

		<?php if ($n > 0) { ?>
		<div class="t11-cmp-head">
			<div class="t11-cmp-headtxt">
				<h1 class="t11-h1"><?php __('front_t11_cmp_title'); ?></h1>
				<p class="t11-cmp-count"><strong id="t11CmpCount"><?php echo $n; ?></strong> <span><?php __('front_t11_cmp_count'); ?></span></p>
			</div>
			<div class="t11-cmp-actions">
				<label class="t11-switch" for="t11DiffOnly">
					<input type="checkbox" id="t11DiffOnly"<?php echo $n < 2 ? ' disabled="disabled"' : NULL; ?> />
					<span class="t11-switch-ui" aria-hidden="true"></span>
					<span class="t11-switch-txt"><?php __('front_t11_cmp_diff_only'); ?></span>
				</label>
				<a href="<?php echo $u_cars; ?>" class="btn t11-btn-line t11-cmp-addlnk"><?php echo t11_icon('plus'); ?><?php __('front_t11_cmp_add_more'); ?></a>
				<a class="btn t11-btn-ghost t11-clear" href="<?php echo $_SERVER['PHP_SELF'] .'?controller=pjListings&amp;action=pjActionClearCompare'. $ifr;?>"><?php echo t11_icon('x'); ?><?php __('front_clear_compare_list'); ?></a>
			</div>
		</div>
		<p class="t11-cmp-legend"><span class="t11-legend-dot"></span><?php __('front_t11_cmp_legend'); ?></p>

		<div class="t11-cmp-scroll">
			<table class="t11-cmp-grid" id="t11CmpGrid" data-cols="<?php echo $n; ?>" style="--cols:<?php echo $n; ?>">
				<thead>
					<tr class="t11-cmp-vrow">
						<th class="t11-cmp-corner" scope="col"><span class="sr-only"><?php __('front_t11_cmp_title'); ?></span></th>
						<?php
						foreach ($arr as $i => $v)
						{
							$title = $esc($v['listing_title']);
							if ($opt['o_seo_url'] == 'No')
							{
								$detail_url = $_SERVER['SCRIPT_NAME'] . '?controller=pjListings&amp;action=pjActionView&amp;id=' . $v['id'] . $ifr;
							} else {
								$path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
								$path = $path == '/' ? '' : $path;
								$detail_url = $path .'/'. $controller->friendlyURL($v['listing_title']) . "-". $v['id'] . ".html";
							}
							$cimg = (!empty($v['medium_image']) && is_file(PJ_INSTALL_PATH . $v['medium_image'])) ? PJ_INSTALL_URL . $v['medium_image'] : PJ_INSTALL_URL . PJ_IMG_PATH . 'frontend/842x582.jpg';
							?>
							<th class="t11-cmp-veh" scope="col" data-id="<?php echo (int) $v['id']; ?>">
								<div class="t11-vcard">
									<a href="<?php echo $detail_url; ?>" class="t11-cmp-img"><img src="<?php echo $cimg; ?>" alt="<?php echo $title; ?>"></a>
									<div class="t11-vcard-body">
										<a href="<?php echo $detail_url; ?>" class="t11-vtitle"><?php echo $title; ?></a>
										<div class="t11-vprice"><?php echo $disp_price[$i] !== NULL ? $disp_price[$i] : '<span class="t11-na">' . $esc($na) . '</span>'; ?></div>
										<div class="t11-vbtns">
											<a href="<?php echo $detail_url; ?>" class="btn t11-btn t11-vbtn"><?php __('front_t11_cmp_view'); ?></a>
											<button type="button" class="t11-cmp-remove" data-id="<?php echo (int) $v['id']; ?>"><?php echo t11_icon('x'); ?><span><?php __('front_label_remove_compare'); ?></span></button>
										</div>
									</div>
								</div>
							</th>
							<?php
						}
						?>
						<th class="t11-cmp-addcol" scope="col">
							<a href="<?php echo $u_cars; ?>" class="t11-addtile"><span class="t11-addtile-ic"><?php echo t11_icon('plus'); ?></span><span><?php __('front_t11_cmp_add_more'); ?></span></a>
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$last_group = NULL;
					foreach ($rows as $r)
					{
						if ($r['hide']) { continue; }
						if ($r['group'] !== $last_group)
						{
							$last_group = $r['group'];
							?><tr class="t11-cmp-group" data-group="<?php echo $esc($r['group']); ?>"><th colspan="<?php echo $n + 2; ?>" scope="colgroup"><span><?php __($r['group']); ?></span></th></tr><?php
						}
						?>
						<tr class="t11-cmp-row<?php echo $r['diff'] ? ' is-diff' : NULL; ?><?php echo $r['long'] ? ' is-long' : NULL; ?>" data-group="<?php echo $esc($r['group']); ?>" data-key="<?php echo $esc($r['key']); ?>"<?php echo $r['always'] ? ' data-always="1"' : NULL; ?>>
							<th scope="row" class="t11-cmp-label"><?php echo $esc($r['label']); ?></th>
							<?php
							foreach ($r['vals'] as $i => $x)
							{
								$missing = ($x === NULL || trim((string) $x) === '');
								$shown = $missing ? NULL : ($r['disp'] !== NULL ? $r['disp'][$i] : $x);
								$isbest = in_array($i, $r['bestidx'], true);
								?><td class="t11-cmp-cell<?php echo $missing ? ' is-na' : NULL; ?><?php echo $isbest ? ' is-best' : NULL; ?>" data-id="<?php echo (int) $arr[$i]['id']; ?>" data-v="<?php echo $missing ? '' : $esc(strtolower(trim((string) $x))); ?>"<?php echo !empty($r['best']) ? ' data-n="' . ($missing ? '' : $esc((string) (float) $x)) . '" data-best="' . $r['best'] . '"' : NULL; ?>>
									<?php if ($missing) { ?>
										<span class="t11-na"><?php echo $esc($na); ?></span>
									<?php } else { ?>
										<span class="t11-val<?php echo !empty($r['strong']) ? ' t11-val-strong' : NULL; ?>"><?php echo !empty($r['html']) ? $shown : $esc($shown); ?></span>
										<?php if (!empty($r['badge'])) { ?><em class="t11-best-badge"><?php echo t11_icon('check'); ?><?php __($r['badge']); ?></em><?php } ?>
									<?php } ?>
								</td><?php
							}
							?>
							<td class="t11-cmp-fill"></td>
						</tr>
						<?php
					}
					?>
				</tbody>
			</table>
		</div>
		<?php } ?>

		<div class="t11-empty" id="t11CmpEmpty"<?php echo $n > 0 ? ' style="display:none"' : NULL; ?>>
			<div class="t11-empty-ic"><?php echo t11_icon('scale'); ?></div>
			<h3><?php __('front_t11_compare_empty_title'); ?></h3>
			<p><?php __('front_t11_compare_empty_text'); ?></p>
			<p><a href="<?php echo $u_cars; ?>" class="btn t11-btn"><?php echo t11_icon('search'); ?><?php __('front_t11_cmp_browse'); ?></a></p>
		</div>
	</div>
</div>

<?php include dirname(dirname(__FILE__)) . '/elements/loadjs.php';?>
