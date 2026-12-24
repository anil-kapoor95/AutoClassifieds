<?php
include_once dirname(__FILE__) . '/icons.php';
include dirname(__FILE__) . '/colors.php';
if (!isset($_GET['source']))
{
	$ifr = isset($_GET['iframe']) ? '&amp;iframe' : '';
	$show_compare_menu = !empty($_SESSION[$controller->compareList]);
	$compare_cnt = $show_compare_menu ? count($_SESSION[$controller->compareList]) : 0;
	if ($tpl['option_arr']['o_seo_url'] == 'No')
	{
		$u_home     = $_SERVER['PHP_SELF'] . '?controller=pjListings&amp;action=pjActionCars' . $ifr;
		$u_login    = $_SERVER['PHP_SELF'] . '?controller=pjListings&amp;action=pjActionLogin' . $ifr;
		$u_register = $_SERVER['PHP_SELF'] . '?controller=pjListings&amp;action=pjActionRegister' . $ifr;
		$u_search   = $_SERVER['PHP_SELF'] . '?controller=pjListings&amp;action=pjActionSearch' . $ifr;
		$u_compare  = $_SERVER['PHP_SELF'] . '?controller=pjListings&amp;action=pjActionCompare' . $ifr;
	} else {
		$path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
		$path = $path == '/' ? '' : $path;
		$u_home     = $path . '/' . $tpl['option_arr']['o_seo_home_page'];
		$u_login    = $path . '/' . $tpl['option_arr']['o_seo_login_page'];
		$u_register = $path . '/' . $tpl['option_arr']['o_seo_register_page'];
		$u_search   = $path . '/' . $tpl['option_arr']['o_seo_search_page'];
		$u_compare  = $path . '/' . $tpl['option_arr']['o_seo_compare_page'];
	}
	$brand_icon = isset($tpl['option_arr']['o_t11_logo_icon']) && in_array($tpl['option_arr']['o_t11_logo_icon'], t11_logo_icons(), true) ? $tpl['option_arr']['o_t11_logo_icon'] : 'car';
	$act = isset($_GET['action']) ? $_GET['action'] : '';
	?>
	<nav class="t11-nav" role="navigation">
		<?php if (!isset($tpl['option_arr']['o_t11_show_logo']) || $tpl['option_arr']['o_t11_show_logo'] != 'No') { ?>
		<a class="t11-brand" href="<?php echo $u_home; ?>"><?php echo t11_logo_svg($brand_icon, 't11-i t11-i-brand'); ?></a>
		<?php } ?>

		<ul class="t11-tabs">
			<li<?php echo in_array($act, array('pjActionCars', 'pjActionView')) ? ' class="active"' : NULL; ?>><a href="<?php echo $u_home; ?>"><?php echo t11_icon('home'); ?><span><?php __('front_menu_home'); ?></span></a></li>
			<li<?php echo $act == 'pjActionSearch' ? ' class="active"' : NULL; ?>><a href="<?php echo $u_search; ?>"><?php echo t11_icon('search'); ?><span><?php __('front_menu_search'); ?></span></a></li>
			<li id="pjAcCompareMenu"<?php echo $act == 'pjActionCompare' ? ' class="active"' : NULL; ?> style="display:<?php echo $show_compare_menu ? 'list-item' : 'none'; ?>;"><a href="<?php echo $u_compare; ?>"><?php echo t11_icon('scale'); ?><span><?php __('front_menu_compare'); ?></span> <span id="pjAcCompareBadge" class="t11-badge"><?php echo $compare_cnt; ?></span></a></li>
		</ul>
		<div class="t11-nav-right">
			<?php
			if ($tpl['option_arr']['o_allow_adding_car'] == 'Yes')
			{
				?>
				<a class="t11-chip<?php echo $act == 'pjActionLogin' ? ' active' : NULL; ?>" href="<?php echo $u_login; ?>"><?php echo t11_icon('user'); ?><span><?php __('front_menu_login'); ?></span></a>
				<a class="t11-chip<?php echo $act == 'pjActionRegister' ? ' active' : NULL; ?>" href="<?php echo $u_register; ?>"><span><?php __('front_menu_register'); ?></span></a>
				<?php
			}
			if (isset($tpl['locale_arr']) && count($tpl['locale_arr']) > 1)
			{
				# flag of a language: custom uploaded flag first, otherwise the framework flag set (same logic as the Property script)
				$t11_flag = function ($locale)
				{
					if (!empty($locale['flag']) && is_file(PJ_INSTALL_PATH . $locale['flag']))
					{
						return PJ_INSTALL_FOLDER . $locale['flag'];
					}
					if (!empty($locale['file']) && is_file(PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $locale['file']))
					{
						return PJ_INSTALL_FOLDER . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $locale['file'];
					}
					return '';
				};
				$selected_title = '';
				$selected_flag = '';
				foreach ($tpl['locale_arr'] as $locale)
				{
					if ($controller->getLocaleId() == $locale['id'])
					{
						$selected_title = pjSanitize::html($locale['title']);
						$selected_flag = $t11_flag($locale);
					}
				}
				?>
				<div class="dropdown t11-lang">
					<a class="t11-chip dropdown-toggle" aria-expanded="false" role="button" data-pj-toggle="dropdown" href="#"><?php echo $selected_flag != '' ? '<img class="t11-flag" src="' . $selected_flag . '" alt="">' : t11_icon('globe'); ?><span><?php echo $selected_title; ?></span> <span class="caret"></span></a>
					<ul class="dropdown-menu dropdown-menu-right" role="menu">
						<?php
						foreach ($tpl['locale_arr'] as $locale)
						{
							$flag = $t11_flag($locale);
							?>
							<li role="presentation"<?php echo $controller->getLocaleId() == $locale['id'] ? ' class="active"' : NULL; ?>><a role="menuitem" href="<?php echo $_SERVER['SCRIPT_NAME']; ?>?controller=pjFront&amp;action=pjActionSetLocale&amp;locale=<?php echo (int) $locale['id']; ?><?php echo $ifr; ?>"><?php echo $flag != '' ? '<img class="t11-flag" src="' . $flag . '" alt="">' : ''; ?><span><?php echo pjSanitize::html($locale['title']); ?></span></a></li>
							<?php
						}
						?>
					</ul>
				</div>
				<?php
			}
			?>
		</div>
	</nav>
	<?php
}
