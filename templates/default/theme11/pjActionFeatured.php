<?php
mt_srand();
$index = mt_rand(1, 9999);
include_once dirname(__FILE__) . '/elements/icons.php';
?>
<div id="pjWrapper" class="t11">
	<?php include dirname(__FILE__) . '/elements/colors.php'; ?>
	<div class="t11-wrap">
		<?php
		if (!empty($tpl['arr']))
		{
			?>
			<div class="t11-grid">
				<?php
				foreach ($tpl['arr'] as $v)
				{
					$card_source = 'featured';
					include dirname(__FILE__) . '/elements/card.php';
				}
				?>
			</div>
			<?php
		} else {
			?>
			<div class="t11-empty">
				<div class="t11-empty-ic"><?php echo t11_icon('search'); ?></div>
				<h3><?php __('front_label_not_found'); ?></h3>
			</div>
			<?php
		}
		?>
	</div>
</div>
<?php include dirname(dirname(__FILE__)) . '/elements/loadjs.php'; ?>
