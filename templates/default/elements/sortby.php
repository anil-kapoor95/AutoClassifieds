<span><?php __('front_label_order_by');?>:</span>

&nbsp;
&nbsp;

<div class="btn-group">
	<div class="btn-group" role="group">
		<button type="button" class="btn btn-default dropdown-toggle" data-pj-toggle="dropdown" aria-expanded="false"><?php __('front_label_price');?> <span class="caret"></span></button>

		<ul class="dropdown-menu" role="menu">
			<li><a href="#" class="pjCrlOrder" data-column="listing_price" data-direction="desc"><?php __('front_highest_to_lowest');?></a></li>
			<li><a href="#" class="pjCrlOrder" data-column="listing_price" data-direction="asc"><?php __('front_lowest_to_highest');?></a></li>
		</ul>
	</div>

	<div class="btn-group" role="group">
		<button type="button" class="btn btn-default dropdown-toggle" data-pj-toggle="dropdown" aria-expanded="false"><?php __('front_label_first_registration');?> <span class="caret"></span></button>

		<ul class="dropdown-menu" role="menu">
			<li><a href="#" class="pjCrlOrder" data-column="listing_year" data-direction="desc"><?php __('front_highest_to_lowest');?></a></li>
			<li><a href="#" class="pjCrlOrder" data-column="listing_year" data-direction="asc"><?php __('front_lowest_to_highest');?></a></li>
		</ul>
	</div>

	<div class="btn-group" role="group">
		<button type="button" class="btn btn-default dropdown-toggle" data-pj-toggle="dropdown" aria-expanded="false"><?php __('front_label_mileage');?> <span class="caret"></span></button>

		<ul class="dropdown-menu" role="menu">
			<li><a href="#" class="pjCrlOrder" data-column="listing_mileage" data-direction="desc"><?php __('front_highest_to_lowest');?></a></li>
			<li><a href="#" class="pjCrlOrder" data-column="listing_mileage" data-direction="asc"><?php __('front_lowest_to_highest');?></a></li>
		</ul>
	</div>
</div><!-- /.btn-group -->