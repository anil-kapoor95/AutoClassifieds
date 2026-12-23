<div class="dropdown t11-sort">
	<button type="button" class="btn t11-sort-btn dropdown-toggle" data-pj-toggle="dropdown" aria-expanded="false"><?php echo t11_icon('sort'); ?><span><?php __('front_t11_sort_by'); ?></span> <span class="caret"></span></button>
	<ul class="dropdown-menu dropdown-menu-right" role="menu">
		<?php
		$sorts = array(
			array('listing_price', __('front_label_price', true)),
			array('listing_year', __('front_label_first_registration', true)),
			array('listing_mileage', __('front_label_mileage', true))
		);
		foreach ($sorts as $s)
		{
			?>
			<li><a href="#" class="pjCrlOrder" data-column="<?php echo $s[0]; ?>" data-direction="desc"><?php echo pjSanitize::html($s[1]); ?> &middot; <?php __('front_highest_to_lowest'); ?></a></li>
			<li><a href="#" class="pjCrlOrder" data-column="<?php echo $s[0]; ?>" data-direction="asc"><?php echo pjSanitize::html($s[1]); ?> &middot; <?php __('front_lowest_to_highest'); ?></a></li>
			<?php
		}
		?>
	</ul>
</div>
