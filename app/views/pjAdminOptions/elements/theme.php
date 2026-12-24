<div class="pj-loader"></div>
<fieldset class="fieldset white">
	<legend><?php __('lblInstallTheme'); ?></legend>
	<br/>
	<?php
	$theme_arr = __('option_themes', true);
	ksort($theme_arr);
	$selected_theme = $tpl['option_arr']['o_theme'];
	if(isset($_GET['theme']))
	{
		$selected_theme = 'theme' . $_GET['theme'];
	}
	foreach($theme_arr as $k => $v)
	{
		$is_used = false;
		if('theme' . $k == $selected_theme)
		{
			$is_used = true;
		}
		$img = PJ_IMG_PATH . 'backend/themes/theme' . $k . '.jpg';
		if(!is_file($img))
		{
			$img = PJ_IMG_PATH . 'backend/themes/theme.png';
		}
		?>
		<div class="theme-box-outer">
			<div class="theme-box">
				<div id="theme_image_<?php echo $k;?>" class="theme-image<?php echo $is_used ? ' active' : null;?>">
					<a target="_blank" href="preview.php?theme=<?php echo 'theme' . $k; ?>" class="pj_preview_install"><img src="<?php echo $img;?>"/></a>
					<span></span>
				</div>
				<label><?php echo pjSanitize::html($v);?></label>
				<?php
				if($is_used)
				{
					?><label class="inused"><?php __('lblCurrentlyInUse');?></label><?php
				}else{ 
					?>
					<input type="button" value="<?php __('btnUseThisTheme', false, true); ?>" class="pj-button pj-use-theme" data-theme="<?php echo $k;?>"/>
					<?php
				} 
				?>
			</div>
		</div>
		<?php
	} 
	?>
</fieldset>

<?php
if ($selected_theme == 'theme11')
{
	$o = $tpl['option_arr'];
	$palettes = pjAdminOptions::getTheme11Defaults();
	$pal_names = array('coral' => __('lblT11PalCoral', true), 'navy' => __('lblT11PalNavy', true), 'ocean' => __('lblT11PalOcean', true), 'royal' => __('lblT11PalRoyal', true), 'emerald' => __('lblT11PalEmerald', true), 'estate' => __('lblT11PalEstate', true), 'graphite' => __('lblT11PalGraphite', true), 'plum' => __('lblT11PalPlum', true), 'teal' => __('lblT11PalTeal', true), 'terracotta' => __('lblT11PalTerracotta', true), 'indigo' => __('lblT11PalIndigo', true), 'slate' => __('lblT11PalSlate', true));
	$groups = array(
		0 => array('lblT11TabGeneral', array('header' => 'lblT11HintHeader', 'page' => 'lblT11HintPage', 'card' => 'lblT11HintCard')),
		1 => array('lblT11TabText', array('heading' => 'lblT11HintHeading', 'body' => 'lblT11HintBody', 'accent' => 'lblT11HintAccent')),
		2 => array('lblT11TabButtons', array('button' => 'lblT11HintButton', 'button_hover' => 'lblT11HintButtonHover')),
		3 => array('lblT11TabHighlights', array('active' => 'lblT11HintActive', 'inactive' => 'lblT11HintInactive'))
	);
	$col_labels = array('header' => 'lblT11ColHeader', 'page' => 'lblT11ColPage', 'card' => 'lblT11ColCard', 'heading' => 'lblT11ColHeading', 'body' => 'lblT11ColBody', 'accent' => 'lblT11ColAccent', 'button' => 'lblT11ColButton', 'button_hover' => 'lblT11ColButtonHover', 'active' => 'lblT11ColActive', 'inactive' => 'lblT11ColInactive');
	include_once PJ_INSTALL_PATH . 'templates/default/theme11/elements/icons.php';
	$show_logo = !isset($o['o_t11_show_logo']) || $o['o_t11_show_logo'] != 'No';
	$cur_logo = isset($o['o_t11_logo_icon']) && in_array($o['o_t11_logo_icon'], t11_logo_icons(), true) ? $o['o_t11_logo_icon'] : 'car';
	$enums = array(
		'font' => array('lbl' => 'lblT11Font', 'def' => 'system', 'opts' => array('system' => 'lblT11FontSystem', 'georgia' => 'lblT11FontGeorgia', 'trebuchet' => 'lblT11FontTrebuchet', 'verdana' => 'lblT11FontVerdana')),
		'btn_shape' => array('lbl' => 'lblT11ButtonShape', 'def' => 'rounded', 'opts' => array('square' => 'lblT11ShapeSquare', 'rounded' => 'lblT11ShapeRounded', 'pill' => 'lblT11ShapePill')),
		'card_corners' => array('lbl' => 'lblT11CardCorners', 'def' => 'soft', 'opts' => array('sharp' => 'lblT11CornersSharp', 'soft' => 'lblT11CornersSoft', 'round' => 'lblT11CornersRound')),
		'image_fit' => array('lbl' => 'lblT11ImageFit', 'def' => 'cover', 'opts' => array('cover' => 'lblT11FitCover', 'contain' => 'lblT11FitContain')),
		'border_width' => array('lbl' => 'lblT11BorderWidth', 'def' => '1.5', 'opts' => array('0' => '0 px', '1' => '1 px', '1.5' => '1.5 px', '2' => '2 px', '3' => '3 px', '4' => '4 px'))
	);
	$cur_pal = isset($o['o_t11_palette']) ? $o['o_t11_palette'] : 'coral';
	$w = function ($key, $fallback) {
		$v = __($key, true);
		return (is_string($v) && $v !== '' && $v !== $key) ? $v : $fallback;
	};
	$js_pal = array();
	foreach ($palettes as $id => $c) { $js_pal[] = array('id' => $id, 'name' => $pal_names[$id], 'c' => $c); }
	$js_txt = array('good' => __('lblT11ReadGood', true), 'low' => __('lblT11ReadLow', true), 'poor' => __('lblT11ReadPoor', true), 'title' => __('lblT11ReadTitle', true));
	$car_types = __('car_types', true);
	$type_used = is_array($car_types) && isset($car_types['used']) ? $car_types['used'] : 'Used car';
	$type_new = is_array($car_types) && isset($car_types['new']) ? $car_types['new'] : 'New car';
	?>
	<fieldset class="fieldset white" id="t11DesignPanel" style="margin-top: 16px;">
		<legend><?php __('lblT11Design'); ?></legend>
		<style type="text/css">
		#t11DesignPanel .t11a-grid{display:flex;gap:20px;align-items:flex-start;flex-wrap:wrap;padding:14px 4px 6px}
		#t11DesignPanel .t11a-main{flex:1 1 360px;min-width:0}
		#t11DesignPanel .t11a-side{flex:0 0 310px;max-width:100%;position:sticky;top:12px}
		#t11DesignPanel .t11a-lab{font-size:11.5px;text-transform:uppercase;letter-spacing:.06em;color:#7a8088;font-weight:bold;margin:0 0 8px}
		#t11DesignPanel .t11a-pres{display:grid;grid-template-columns:repeat(auto-fill,minmax(104px,1fr));gap:9px;margin-bottom:20px}
		#t11DesignPanel .t11-pal{border:2px solid #e2e5e7;border-radius:11px;padding:7px;background:#fff;cursor:pointer;text-align:left;font:inherit;display:block;width:100%;text-decoration:none;color:#2b3036}
		#t11DesignPanel .t11-pal:hover{border-color:#b9c4cc}
		#t11DesignPanel .t11-pal.active{border-color:#17375e;box-shadow:0 0 0 3px rgba(23,55,94,.12)}
		#t11DesignPanel .t11a-strip{display:flex;height:30px;border-radius:7px;overflow:hidden;border:1px solid rgba(0,0,0,.08)}
		#t11DesignPanel .t11a-strip i{flex:1;display:block}
		#t11DesignPanel .t11-pal b{display:block;font-size:12px;margin-top:6px}
		#t11DesignPanel .t11a-tabs{display:flex;gap:4px;border-bottom:2px solid #e3e6e8;margin:0 0 14px;flex-wrap:wrap}
		#t11DesignPanel .t11a-tabs button{border:0;background:none;padding:9px 14px;font:bold 13px Arial,sans-serif;color:#7a8088;cursor:pointer;border-bottom:3px solid transparent;margin-bottom:-2px}
		#t11DesignPanel .t11a-tabs button.on{color:#17375e;border-color:#17375e}
		#t11DesignPanel, #t11DesignPanel *{box-sizing:border-box}
		#t11DesignPanel .t11a-pres{grid-template-columns:repeat(auto-fill,minmax(120px,1fr))}
		#t11DesignPanel .t11a-tabs button:focus{outline:0}
		#t11DesignPanel .t11a-tabs button:focus-visible{outline:2px solid #17375e;outline-offset:-2px;border-radius:4px 4px 0 0}
		#t11DesignPanel .t11a-actions .pj-button{height:auto;min-height:36px;padding:8px 18px;border-radius:6px;font:bold 13px Arial,sans-serif;cursor:pointer;background:#fff;color:#17375e;border:1px solid #17375e;box-shadow:none;text-shadow:none}
		#t11DesignPanel .t11a-actions .pj-button:hover{background:#eef2f7}
		#t11DesignPanel .t11a-actions .t11-save{background:#17375e;color:#fff}
		#t11DesignPanel .t11a-actions .t11-save:hover{background:#0f2744}
		#t11DesignPanel .t11a-tiles{display:none;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px}
		#t11DesignPanel .t11a-tiles.on{display:grid}
		#t11DesignPanel .t11a-tile{border:1px solid #e3e6e8;border-radius:12px;padding:10px;background:#fff}
		#t11DesignPanel .t11a-big{display:block;height:64px;border-radius:9px;border:1px solid rgba(0,0,0,.12);position:relative;cursor:pointer;margin-bottom:9px;overflow:hidden}
		#t11DesignPanel .t11a-big input{position:absolute;left:-10px;top:-10px;width:calc(100% + 20px);height:calc(100% + 20px);opacity:0;cursor:pointer;margin:0;padding:0;border:0}
		#t11DesignPanel .t11a-big span{position:absolute;right:6px;bottom:5px;background:rgba(255,255,255,.9);border-radius:5px;font-size:10px;font-weight:bold;padding:1px 6px;color:#333;pointer-events:none}
		#t11DesignPanel .t11a-tn{font-size:12.5px;font-weight:bold;margin-bottom:5px;line-height:1.3;color:#2b3036}
		#t11DesignPanel .t11a-row{display:flex;gap:6px;align-items:center;flex-wrap:wrap}
		#t11DesignPanel .t11a-hex{flex:1 1 84px;min-width:0;width:auto !important;padding:7px 9px;border:1px solid #cfd4d8;border-radius:7px;font-family:Menlo,Consolas,monospace;font-size:13px;box-sizing:border-box;height:auto;line-height:1.3}
		#t11DesignPanel .t11a-hex.err{border-color:#d33;background:#fff5f5}
		#t11DesignPanel .t11a-bd{font-size:10.5px;font-weight:bold;border-radius:999px;padding:2px 8px;white-space:nowrap}
		#t11DesignPanel .t11a-bd.ok{background:#dff3e5;color:#1d6b38}
		#t11DesignPanel .t11a-bd.warn{background:#fff1d6;color:#8a5a00}
		#t11DesignPanel .t11a-bd.bad{background:#fde0de;color:#a3261d}
		#t11DesignPanel .t11a-hint{font-size:11.5px;color:#7a8088;margin-top:5px;line-height:1.4}
		#t11DesignPanel .t11a-opts{display:none;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px}
		#t11DesignPanel .t11a-opts.on{display:grid}
		#t11DesignPanel .t11a-opts label{display:block;font-size:12.5px;font-weight:bold;color:#2b3036}
		#t11DesignPanel .t11a-opts select{display:block;width:100%;margin-top:5px}
		#t11DesignPanel .t11a-opts .t11a-tilewrap{grid-column:1/-1}
		#t11DesignPanel .t11a-shps{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-top:6px;max-width:560px}
		#t11DesignPanel .t11a-shp{display:block;box-sizing:border-box;background:#fff;border:2px solid #e4e6e8;border-radius:10px;padding:12px;cursor:pointer;text-align:left;font:inherit;color:#555;font-weight:bold;font-size:13.5px;outline:0}
		#t11DesignPanel .t11a-shp:hover{border-color:#b9c3cf}
		#t11DesignPanel .t11a-shp:focus{box-shadow:0 0 0 3px rgba(26,47,75,.18)}
		#t11DesignPanel .t11a-shp.on{border-color:#1a2f4b;box-shadow:0 0 0 4px #e3e8ef}
		#t11DesignPanel .t11a-shp i{display:block;height:44px;margin-bottom:10px;background:#f4f3f2;border:3px solid #9aa1ab;box-sizing:border-box}
		#t11DesignPanel .t11a-opts .t11a-hidesel{display:none}
		#t11DesignPanel .t11a-logoblk{margin-top:18px;margin-bottom:6px}
		#t11DesignPanel .t11a-showlogo{display:flex;align-items:center;gap:8px;font-weight:bold;margin-bottom:12px;cursor:pointer}
		#t11DesignPanel .t11a-logoblk.off .t11a-dd,#t11DesignPanel .t11a-logoblk.off .t11a-lbl{opacity:.45;pointer-events:none}
		#t11Widget .nv .br.off{display:none}
		#t11DesignPanel .t11a-logoblk .t11a-lbl{display:block;margin-bottom:8px}
		#t11DesignPanel .t11a-dd{position:relative;display:inline-block}
		#t11DesignPanel .t11a-ddbtn{display:flex;align-items:center;gap:10px;min-width:220px;background:#fff;border:2px solid #e4e6e8;border-radius:10px;padding:8px 12px;cursor:pointer;font:inherit;color:#1a2f4b;font-weight:bold;outline:0;text-align:left}
		#t11DesignPanel .t11a-ddbtn:hover,#t11DesignPanel .t11a-ddbtn[aria-expanded=true]{border-color:#1a2f4b}
		#t11DesignPanel .t11a-ddname{flex:1}
		#t11DesignPanel .t11a-ddcar{color:#777;font-size:12px}
		#t11DesignPanel .t11a-svg{width:24px;height:24px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;flex:none}
		#t11DesignPanel .t11a-ddpanel{position:absolute;z-index:30;top:100%;left:0;margin-top:6px;width:380px;max-width:calc(100vw - 48px);background:#fff;border:1px solid #d5d8dc;border-radius:12px;box-shadow:0 12px 32px rgba(20,30,45,.2);padding:10px;box-sizing:border-box}
		#t11DesignPanel .t11a-ddpanel[hidden]{display:none}
		#t11DesignPanel .t11a-ddsearch{width:100%;box-sizing:border-box;margin-bottom:8px}
		#t11DesignPanel .t11a-ddgrid{display:grid;grid-template-columns:repeat(7,1fr);gap:6px;max-height:240px;overflow-y:auto;padding:2px}
		#t11DesignPanel .t11a-ico{display:flex;align-items:center;justify-content:center;height:44px;width:auto;padding:0;background:#fff;border:2px solid transparent;border-radius:8px;cursor:pointer;color:#444;outline:0}
		#t11DesignPanel .t11a-ico[hidden]{display:none}
		#t11DesignPanel .t11a-ico:hover{background:#f1f3f6}
		#t11DesignPanel .t11a-ico.on{border-color:#1a2f4b;color:#1a2f4b;background:#e3e8ef}
		#t11DesignPanel .t11a-ddnone{padding:14px;text-align:center;color:#777;font-size:13px}
		@media (max-width:600px){
			#t11DesignPanel .t11a-dd{display:block}
			#t11DesignPanel .t11a-ddbtn{width:100%;min-width:0;box-sizing:border-box}
			#t11DesignPanel .t11a-ddpanel{width:100%;max-width:none;left:0;right:0}
			#t11DesignPanel .t11a-ddgrid{grid-template-columns:repeat(5,1fr);max-height:220px}
		}
		#t11DesignPanel .t11a-actions{display:flex;gap:10px;align-items:center;margin-top:16px;flex-wrap:wrap}
		#t11DesignPanel .t11a-reset{background:#fff;color:#444;border:1px solid #c9cdd0;border-radius:4px;padding:6px 14px;font-size:13px;cursor:pointer}
		#t11DesignPanel .t11a-note{font-size:12px;color:#7a8088;margin-top:8px}
		#t11DesignPanel .t11a-lp{font-size:11px;color:#7a8088;margin:0 0 6px;display:flex;justify-content:space-between;align-items:center}
		#t11DesignPanel .t11a-lp span{background:#e8f4ea;color:#1d6b38;border-radius:999px;padding:1px 8px;font-weight:bold}
		#t11DesignPanel .t11w{--header:#2b2230;--page:#fff5f0;--card:#fff;--th:#2b2230;--tb:#6f6577;--ta:#d9472f;--btn:#e8563f;--btnh:#c9412c;--la:#ffb347;--li:#f6e3da;--rad:16px;--btnr:12px;--bw:1.5px;--fit:cover;background:var(--page);border-radius:16px;padding:12px;color:var(--tb);font-family:Arial,Helvetica,sans-serif;overflow:hidden}
		#t11DesignPanel .t11w *{box-sizing:border-box}
		#t11DesignPanel .t11w svg.i{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;display:block;flex:0 0 auto}
		#t11DesignPanel .t11w .nv{display:flex;align-items:center;gap:6px;background:var(--header);border-radius:var(--rad);padding:6px 8px;margin-bottom:10px}
		#t11DesignPanel .t11w .br{width:28px;height:28px;border-radius:var(--btnr);background:var(--la);color:var(--header);display:flex;align-items:center;justify-content:center}
		#t11DesignPanel .t11w .tb{font-size:11.5px;font-weight:bold;color:rgba(255,255,255,.72);padding:7px 8px}
		#t11DesignPanel .t11w .tb.on{color:#fff;box-shadow:inset 0 -3px 0 var(--la)}
		#t11DesignPanel .t11w .lg{margin-left:auto;font-size:11px;font-weight:bold;color:#fff;background:rgba(255,255,255,.14);border-radius:var(--btnr);padding:6px 10px}
		#t11DesignPanel .t11w .sr{background:var(--card);border-radius:var(--rad);padding:9px;margin-bottom:10px;box-shadow:0 1px 6px rgba(0,0,0,.08)}
		#t11DesignPanel .t11w .sg{display:inline-flex;background:var(--li);border-radius:var(--btnr);padding:3px;gap:3px;margin-bottom:8px}
		#t11DesignPanel .t11w .sg b{font-size:10.5px;color:var(--th);padding:5px 10px;border-radius:var(--btnr)}
		#t11DesignPanel .t11w .sg b.on{background:var(--header);color:#fff}
		#t11DesignPanel .t11w .fl{display:flex;gap:6px}
		#t11DesignPanel .t11w .fl .f{flex:1;border:var(--bw) solid var(--li);border-radius:var(--btnr);padding:7px 9px;font-size:11px;color:var(--tb);min-width:0;white-space:nowrap;overflow:hidden}
		#t11DesignPanel .t11w .pc{background:var(--card);border-radius:var(--rad);overflow:hidden;box-shadow:0 1px 6px rgba(0,0,0,.08)}
		#t11DesignPanel .t11w .im{position:relative;height:104px;background:var(--li)}
		#t11DesignPanel .t11w .im img{width:100%;height:100%;object-fit:var(--fit);display:block}
		#t11DesignPanel .t11w .im:after{content:"";position:absolute;left:0;right:0;bottom:0;height:60%;background:linear-gradient(to top,rgba(8,18,30,.72),rgba(8,18,30,0))}
		#t11DesignPanel .t11w .tg{position:absolute;left:8px;top:8px;z-index:2;background:var(--la);color:var(--header);font-size:9px;font-weight:bold;letter-spacing:.06em;text-transform:uppercase;border-radius:6px;padding:3px 7px}
		#t11DesignPanel .t11w .tg2{left:auto;right:8px;background:var(--card);color:var(--th)}
		#t11DesignPanel .t11w .pr{position:absolute;left:10px;bottom:7px;z-index:2;color:#fff;font-size:17px;font-weight:bold}
		#t11DesignPanel .t11w .bd2{padding:9px 11px 11px}
		#t11DesignPanel .t11w .tt{font-weight:bold;font-size:13px;color:var(--th)}
		#t11DesignPanel .t11w .ft{display:flex;gap:12px;font-size:11px;margin:5px 0 8px}
		#t11DesignPanel .t11w .ft b{color:var(--th)}
		#t11DesignPanel .t11w .ln{font-size:11px;font-weight:bold;color:var(--ta);margin-bottom:8px}
		#t11DesignPanel .t11w .cb{display:inline-block;background:var(--btn);color:#fff;border-radius:var(--btnr);padding:7px 12px;font-size:11px;font-weight:bold;border:var(--bw) solid var(--btn)}
		#t11DesignPanel .t11w .cb:hover{background:var(--btnh);border-color:var(--btnh)}
		</style>
		<form id="frmT11Design" action="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminOptions&amp;action=pjActionSaveTheme11" method="post">
			<input type="hidden" name="csrf_token" value="<?php echo pjAppController::getCsrfToken(); ?>" />
			<input type="hidden" name="t11_palette" id="t11_palette" value="<?php echo pjSanitize::html($cur_pal); ?>" />
			<div class="t11a-grid">
				<div class="t11a-main">
					<p class="t11a-lab"><?php __('lblT11QuickPalettes'); ?></p>
					<div class="t11a-pres">
						<?php foreach ($palettes as $id => $c) { ?>
							<a href="#" class="t11-pal<?php echo $cur_pal == $id ? ' active' : NULL; ?>" data-id="<?php echo $id; ?>">
								<span class="t11a-strip"><?php foreach (array('header', 'page', 'card', 'heading', 'button') as $kk) { ?><i style="background:<?php echo $c[$kk]; ?>"></i><?php } ?></span>
								<b><?php echo pjSanitize::html($pal_names[$id]); ?></b>
							</a>
						<?php } ?>
					</div>
					<div class="t11a-tabs">
						<?php foreach ($groups as $gi => $g) { ?><button type="button" data-t="<?php echo $gi; ?>" class="<?php echo $gi === 0 ? 'on' : NULL; ?>"><?php __($g[0]); ?></button><?php } ?>
						<button type="button" data-t="4"><?php __('lblT11TabStyle'); ?></button>
					</div>
					<?php foreach ($groups as $gi => $g) { ?>
						<div class="t11a-tiles<?php echo $gi === 0 ? ' on' : NULL; ?>" data-g="<?php echo $gi; ?>">
							<?php
							foreach ($g[1] as $k => $hint)
							{
								$val = isset($o['o_t11_' . $k]) && preg_match('/^#[0-9a-fA-F]{6}$/', $o['o_t11_' . $k]) ? $o['o_t11_' . $k] : $palettes['coral'][$k];
								?>
								<div class="t11a-tile">
									<div class="t11a-big" style="background:<?php echo $val; ?>">
										<input type="color" class="t11a-pick" data-key="<?php echo $k; ?>" value="<?php echo $val; ?>" />
										<span><?php __('lblT11ClickToChange'); ?></span>
									</div>
									<div class="t11a-tn"><?php __($col_labels[$k]); ?></div>
									<div class="t11a-row">
										<input type="text" name="t11_<?php echo $k; ?>" value="<?php echo $val; ?>" maxlength="7" class="pj-form-field t11a-hex" data-key="<?php echo $k; ?>" data-default="<?php echo $palettes['coral'][$k]; ?>" spellcheck="false" />
										<span class="t11a-bd" data-badge="<?php echo $k; ?>"></span>
									</div>
									<div class="t11a-hint"><?php __($hint); ?></div>
								</div>
								<?php
							}
							?>
						</div>
					<?php } ?>
					<div class="t11a-opts" data-g="4">
						<?php
						foreach ($enums as $k => $cfg)
						{
							$cur = isset($o['o_t11_' . $k]) ? $o['o_t11_' . $k] : $cfg['def'];
							?>
							<?php $tile_r = array('square' => '4px', 'rounded' => '14px', 'pill' => '999px', 'sharp' => '4px', 'soft' => '16px', 'round' => '28px'); ?>
							<?php $is_tile = in_array($k, array('btn_shape', 'card_corners')); ?>
							<label<?php echo $is_tile ? ' class="t11a-tilewrap"' : NULL; ?>><?php __($cfg['lbl']); ?>
								<select name="t11_<?php echo $k; ?>" class="pj-form-field t11-enum<?php echo $is_tile ? ' t11a-hidesel' : NULL; ?>" data-key="<?php echo $k; ?>" data-def="<?php echo $cfg['def']; ?>">
									<?php foreach ($cfg['opts'] as $val => $lab) { ?><option value="<?php echo $val; ?>"<?php echo (string) $cur === (string) $val ? ' selected="selected"' : NULL; ?>><?php echo pjSanitize::html(strpos($lab, 'lblT11') === 0 ? __($lab, true) : $lab); ?></option><?php } ?>
								</select>
								<?php if ($is_tile) { ?>
								<span class="t11a-shps" role="radiogroup">
									<?php foreach ($cfg['opts'] as $val => $lab) { ?>
									<button type="button" class="t11a-shp" role="radio" data-key="<?php echo $k; ?>" data-val="<?php echo $val; ?>"><i style="border-radius:<?php echo $tile_r[$val]; ?>"></i><?php echo pjSanitize::html(strpos($lab, 'lblT11') === 0 ? __($lab, true) : $lab); ?></button>
									<?php } ?>
								</span>
								<?php } ?>
							</label>
							<?php
						}
						?>
					</div>
					<div class="t11a-opts t11a-logoblk" data-g="4">
						<div class="t11a-tilewrap"><label class="t11a-showlogo"><input type="checkbox" name="t11_show_logo" id="t11_show_logo" value="1"<?php echo $show_logo ? ' checked="checked"' : NULL; ?> /> <?php __('lblT11ShowLogo'); ?></label>
							<span class="t11a-lbl"><?php __('lblT11LogoIcon'); ?></span>
							<input type="hidden" name="t11_logo_icon" id="t11_logo_icon" value="<?php echo pjSanitize::html($cur_logo); ?>" />
							<div class="t11a-dd" id="t11IconDd">
								<button type="button" class="t11a-ddbtn" aria-haspopup="true" aria-expanded="false"><span class="t11a-ddcur"><?php echo t11_logo_svg($cur_logo, 't11a-svg'); ?></span><span class="t11a-ddname"><?php echo pjSanitize::html($cur_logo); ?></span><span class="t11a-ddcar">&#9662;</span></button>
								<div class="t11a-ddpanel" hidden>
									<input type="text" class="pj-form-field t11a-ddsearch" placeholder="<?php echo pjSanitize::html(__('lblT11IconSearch', true)); ?>" autocomplete="off" />
									<div class="t11a-ddgrid">
										<?php foreach (t11_logo_icons() as $ik) { ?><button type="button" class="t11a-ico<?php echo $ik === $cur_logo ? ' on' : NULL; ?>" data-val="<?php echo $ik; ?>" title="<?php echo $ik; ?>"><?php echo t11_logo_svg($ik, 't11a-svg'); ?></button><?php } ?>
									</div>
									<div class="t11a-ddnone" hidden><?php __('lblT11IconNone'); ?></div>
								</div>
							</div>
						</div>
					</div>
					<div class="t11a-actions">
						<input type="button" class="pj-button t11-save" value="<?php __('btnT11Save', false, true); ?>" />
						<button type="button" class="t11a-reset t11-reset"><?php __('btnT11Reset'); ?></button>
						<span class="t11-msg" style="font-weight: bold;"></span>
					</div>
					<div class="t11a-note"><?php __('lblT11Note'); ?></div>
				</div>
				<div class="t11a-side">
					<div class="t11a-lp"><?php __('lblT11LivePreview'); ?> <span><?php __('lblT11LiveBadge'); ?></span></div>
					<div class="t11w" id="t11Widget">
						<div class="nv"><div class="br"><svg class="i" viewBox="0 0 24 24"><path d="M4 16v-3l2-5h12l2 5v3"/><path d="M4 16h16"/><circle cx="8" cy="17" r="1.5"/><circle cx="16" cy="17" r="1.5"/></svg></div><span class="tb on"><?php echo pjSanitize::html($w('front_menu_home', 'Home')); ?></span><span class="tb"><?php echo pjSanitize::html($w('front_menu_search', 'Search')); ?></span><span class="lg"><?php echo pjSanitize::html($w('front_menu_login', 'Login')); ?></span></div>
						<div class="sr"><div class="sg"><b class="on"><?php echo pjSanitize::html($w('front_t11_all', 'All')); ?></b><b><?php echo pjSanitize::html($w('front_label_used_cars', 'Used cars')); ?></b><b><?php echo pjSanitize::html($w('front_label_new_cars', 'New cars')); ?></b></div><div class="fl"><span class="f"><?php echo pjSanitize::html($w('front_label_make', 'Make')); ?></span><span class="f"><?php echo pjSanitize::html($w('front_label_model', 'Model')); ?></span></div></div>
						<div class="pc"><div class="im"><img src="<?php echo PJ_INSTALL_URL . PJ_IMG_PATH . 'frontend/842x582.jpg'; ?>" alt=""><span class="tg"><?php echo pjSanitize::html($w('front_t11_featured', 'Featured')); ?></span><span class="tg tg2"><?php echo pjSanitize::html($type_used); ?></span><span class="pr">&euro; 18,500</span></div><div class="bd2"><div class="tt"><?php __('lblT11Sample1'); ?></div><div class="ft"><span><b>01/2019</b></span><span><b>42,000 km</b></span><span><b>140 hp</b></span></div><div class="ln"><?php __('lblT11Sample2'); ?> &rarr;</div><span class="cb">+ <?php echo pjSanitize::html($w('front_label_add_compare', 'Add to compare list')); ?></span></div></div>
					</div>
				</div>
			</div>
		</form>
		<script type="text/javascript">
		(function () {
			var root = document.getElementById('t11DesignPanel');
			if (!root) { return; }
			var PALS = <?php echo json_encode($js_pal); ?>;
			var TXT = <?php echo json_encode($js_txt); ?>;
			var KEYS = ['header','page','card','heading','body','accent','button','button_hover','active','inactive'];
			var VARS = ['--header','--page','--card','--th','--tb','--ta','--btn','--btnh','--la','--li'];
			var FONTS = {system:'Inter,"Segoe UI",Arial,sans-serif',georgia:'Georgia,serif',trebuchet:'"Trebuchet MS",sans-serif',verdana:'Verdana,sans-serif'};
			var SHAPES = {square:'4px',rounded:'12px',pill:'999px'}, CORNERS = {sharp:'4px',soft:'16px',round:'26px'};
			var PAIRS = {0:[-1,0], 3:[3,1], 4:[4,2], 5:[5,2], 6:[-1,6], 8:[8,0]};
			var widget = document.getElementById('t11Widget');
			function $all(sel) { return Array.prototype.slice.call(root.querySelectorAll(sel)); }
			function hexI(i) { return root.querySelector('.t11a-hex[data-key="' + KEYS[i] + '"]'); }
			function pickI(i) { return root.querySelector('.t11a-pick[data-key="' + KEYS[i] + '"]'); }
			function enumI(k) { return root.querySelector('.t11-enum[data-key="' + k + '"]'); }
			function norm(v) {
				v = (v || '').replace(/^\s+|\s+$/g, '').toLowerCase();
				if (v.charAt(0) !== '#') { v = '#' + v; }
				if (/^#[0-9a-f]{3}$/.test(v)) { v = '#' + v.charAt(1) + v.charAt(1) + v.charAt(2) + v.charAt(2) + v.charAt(3) + v.charAt(3); }
				return /^#[0-9a-f]{6}$/.test(v) ? v : null;
			}
			function current() { return KEYS.map(function (k, i) { return norm(hexI(i).value) || '#000000'; }); }
			function lum(h) {
				var c = [1, 3, 5].map(function (n) { var v = parseInt(h.substr(n, 2), 16) / 255; return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4); });
				return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2];
			}
			function ratio(a, b) { var x = lum(a), y = lum(b); return (Math.max(x, y) + 0.05) / (Math.min(x, y) + 0.05); }
			function refresh() {
				var S = current();
				VARS.forEach(function (v, i) { widget.style.setProperty(v, S[i]); });
				widget.style.setProperty('--btnr', SHAPES[enumI('btn_shape').value] || '12px');
				widget.style.setProperty('--rad', CORNERS[enumI('card_corners').value] || '16px');
				widget.style.setProperty('--fit', enumI('image_fit').value);
				widget.style.setProperty('--bw', enumI('border_width').value + 'px');
				var ib = root.querySelector('.t11a-ico.on svg'), bs = document.querySelector('#t11Widget .br svg');
				if (ib && bs) { bs.innerHTML = ib.innerHTML; }
				$all('.t11a-big').forEach(function (b) { var p = b.querySelector('.t11a-pick'); b.style.background = S[KEYS.indexOf(p.getAttribute('data-key'))]; });
				Object.keys(PAIRS).forEach(function (i) {
					var p = PAIRS[i], fg = p[0] < 0 ? '#ffffff' : S[p[0]], r = ratio(fg, S[p[1]]);
					var cls = r >= 4.5 ? 'ok' : (r >= 3 ? 'warn' : 'bad'), lbl = r >= 4.5 ? TXT.good : (r >= 3 ? TXT.low : TXT.poor);
					var el = root.querySelector('[data-badge="' + KEYS[i] + '"]');
					if (el) { el.className = 't11a-bd ' + cls; el.textContent = r.toFixed(1) + ' \u00b7 ' + lbl; el.title = TXT.title; }
				});
				var key = S.join(','), hit = 'custom';
				PALS.forEach(function (p) { if (KEYS.map(function (k) { return p.c[k]; }).join(',') === key) { hit = p.id; } });
				$all('.t11-pal').forEach(function (b) { b.className = 't11-pal' + (b.getAttribute('data-id') === hit ? ' active' : ''); });
				document.getElementById('t11_palette').value = hit;
			}
			function setAll(c) {
				KEYS.forEach(function (k, i) { hexI(i).value = c[k]; hexI(i).className = hexI(i).className.replace(' err', ''); pickI(i).value = c[k]; });
				refresh();
			}
			$all('.t11-pal').forEach(function (b) {
				b.onclick = function (e) { e.preventDefault(); PALS.forEach(function (p) { if (p.id === b.getAttribute('data-id')) { setAll(p.c); } }); };
			});
			$all('.t11a-tabs button').forEach(function (b) {
				b.onclick = function () {
					var t = b.getAttribute('data-t');
					$all('.t11a-tabs button').forEach(function (x) { x.className = x === b ? 'on' : ''; });
					$all('.t11a-tiles, .t11a-opts').forEach(function (g) { g.className = g.className.replace(' on', '').replace(/\s+$/, '') + (g.getAttribute('data-g') === t ? ' on' : ''); });
				};
			});
			$all('.t11a-pick').forEach(function (p) {
				p.oninput = function () { var i = KEYS.indexOf(p.getAttribute('data-key')); hexI(i).value = p.value; hexI(i).className = hexI(i).className.replace(' err', ''); refresh(); };
			});
			$all('.t11a-hex').forEach(function (h) {
				h.oninput = function () {
					var v = norm(h.value), i = KEYS.indexOf(h.getAttribute('data-key'));
					if (v) { h.className = h.className.replace(' err', ''); pickI(i).value = v; refresh(); } else if (h.className.indexOf(' err') < 0) { h.className += ' err'; }
				};
				h.onblur = function () { var v = norm(h.value); if (v) { h.value = v; } };
			});
			function syncTiles() { $all('.t11a-shp').forEach(function (t) { var on = enumI(t.getAttribute('data-key')).value === t.getAttribute('data-val'); t.className = 't11a-shp' + (on ? ' on' : ''); t.setAttribute('aria-checked', on ? 'true' : 'false'); }); }
			$all('.t11-enum').forEach(function (s) { s.onchange = function () { syncTiles(); refresh(); }; });
			$all('.t11a-shp').forEach(function (t) { t.onclick = function (e) { e.preventDefault(); enumI(t.getAttribute('data-key')).value = t.getAttribute('data-val'); syncTiles(); refresh(); }; });
			syncTiles();
			(function () {
				var dd = document.getElementById('t11IconDd'), hid = document.getElementById('t11_logo_icon');
				if (!dd) { return; }
				var btn = dd.querySelector('.t11a-ddbtn'), panel = dd.querySelector('.t11a-ddpanel'), q = dd.querySelector('.t11a-ddsearch'), none = dd.querySelector('.t11a-ddnone');
				function filter() { var v = q.value.toLowerCase().replace(/^\s+|\s+$/g, ''), n = 0; $all('#t11IconDd .t11a-ico').forEach(function (b) { var m = !v || b.getAttribute('data-val').indexOf(v) > -1; b.hidden = !m; if (m) { n++; } }); none.hidden = n > 0; }
				function setOpen(o) { panel.hidden = !o; btn.setAttribute('aria-expanded', o ? 'true' : 'false'); if (o) { q.value = ''; filter(); q.focus(); var on = dd.querySelector('.t11a-ico.on'); if (on) { on.scrollIntoView({block: 'nearest'}); } } }
				window.t11SetLogo = function (val) {
					hid.value = val;
					$all('#t11IconDd .t11a-ico').forEach(function (b) { b.className = 't11a-ico' + (b.getAttribute('data-val') === val ? ' on' : ''); });
					var on = dd.querySelector('.t11a-ico.on svg');
					if (on) { dd.querySelector('.t11a-ddcur').innerHTML = on.outerHTML; }
					dd.querySelector('.t11a-ddname').textContent = val;
					refresh();
				};
				var sw = document.getElementById('t11_show_logo'), blk = dd.closest('.t11a-logoblk');
				function applyShow() { var on = sw.checked; if (on) { blk.classList.remove('off'); } else { blk.classList.add('off'); } btn.disabled = !on; if (!on) { setOpen(false); } var br = document.querySelector('#t11Widget .br'); if (br) { if (on) { br.classList.remove('off'); } else { br.classList.add('off'); } } }
				sw.onchange = applyShow; applyShow();
				btn.onclick = function () { setOpen(panel.hidden); };
				q.oninput = filter;
				$all('#t11IconDd .t11a-ico').forEach(function (b) { b.onclick = function () { window.t11SetLogo(b.getAttribute('data-val')); setOpen(false); btn.focus(); }; });
				document.addEventListener('click', function (e) { if (!dd.contains(e.target)) { setOpen(false); } });
				document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !panel.hidden) { setOpen(false); btn.focus(); } });
			})();
			root.querySelector('.t11-reset').onclick = function () {
				PALS.forEach(function (p) { if (p.id === 'coral') { setAll(p.c); } });
				$all('.t11-enum').forEach(function (s) { s.value = s.getAttribute('data-def'); });
				if (window.t11SetLogo) { window.t11SetLogo('car'); var sw2 = document.getElementById('t11_show_logo'); sw2.checked = true; sw2.onchange(); }
				syncTiles();
				refresh();
			};
			root.querySelector('.t11-save').onclick = function () {
				var msg = root.querySelector('.t11-msg'), bad = null;
				$all('.t11a-hex').forEach(function (h) { var v = norm(h.value); if (v) { h.value = v; } else if (!bad) { bad = h; } });
				if (bad) { bad.focus(); return; }
				var xhr = new XMLHttpRequest();
				xhr.open('POST', document.getElementById('frmT11Design').action, true);
				xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
				xhr.onload = function () {
					var res = null;
					try { res = JSON.parse(xhr.responseText); } catch (e) {}
					msg.style.color = res && res.status === 'OK' ? '#2a8a3e' : '#c0392b';
					msg.textContent = res && res.text ? res.text : 'Error';
				};
				xhr.onerror = function () { msg.style.color = '#c0392b'; msg.textContent = 'Error'; };
				xhr.send(new FormData(document.getElementById('frmT11Design')));
			};
			refresh();
		})();
		</script>
	</fieldset>
	<?php
}
?>
