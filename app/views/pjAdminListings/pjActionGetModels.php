<select name="model_id" id="model_id" class="pj-form-field w150 required" data-msg-required="<?php __('cl_field_required', false, true);?>">
	<option value="">-- <?php __('lblChoose'); ?> --</option>
	<?php
	foreach ($tpl['model_arr'] as $v)
	{
		?><option value="<?php echo $v['id']; ?>"><?php echo pjSanitize::html($v['name']); ?></option><?php
	}
	?>
</select>