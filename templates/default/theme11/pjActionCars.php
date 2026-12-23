<?php
mt_srand();
$index = mt_rand(1, 9999);
?>
<div id="pjWrapper" class="t11">
	<div class="t11-wrap">
		<?php
		include_once dirname(__FILE__) . '/elements/header.php';
		include_once dirname(__FILE__) . '/elements/filter.php';
		$total = isset($tpl['paginator']['total']) ? (int) $tpl['paginator']['total'] : 0;
		?>
		<div class="t11-results-bar">
			<span><strong><?php echo $total; ?></strong> <?php __('front_t11_cars_found'); ?></span>
			<span class="t11-results-actions">
				<?php
				if (isset($_GET['listing_search']))
				{
					$clear_url = $_SERVER['PHP_SELF'] . '?controller=pjListings&amp;action=pjActionCars';
					if ($tpl['option_arr']['o_seo_url'] == 'Yes')
					{
						$clear_url = $tpl['option_arr']['o_listing_page'];
					}
					?><a href="<?php echo $clear_url; ?>" class="t11-clear"><?php __('front_t11_clear_filters'); ?></a><?php
				}
				include dirname(__FILE__) . '/elements/sortby.php';
				?>
			</span>
		</div>
		<?php
		if (!empty($tpl['arr']))
		{
			?>
			<div class="t11-grid">
				<?php
				foreach ($tpl['arr'] as $v)
				{
					$card_source = NULL;
					include dirname(__FILE__) . '/elements/card.php';
				}
				?>
			</div>
			<div class="t11-pager"><?php include dirname(dirname(__FILE__)) . '/elements/pagination.php'; ?></div>
			<?php
		} else {
			?>
			<div class="t11-empty">
				<div class="t11-empty-ic"><?php echo t11_icon('search'); ?></div>
				<h3><?php __('front_t11_no_results_title'); ?></h3>
				<p><?php __('front_t11_no_results_text'); ?></p>
			</div>
			<?php
		}
		?>
	</div>
</div>
<?php include dirname(dirname(__FILE__)) . '/elements/loadjs.php'; ?>
