<?php
/**
 * Theme 11 - saved design (Admin > Preview & Install > Theme 11 design).
 * Prints the CSS variables that theme11.css reads. Only validated values are printed.
 */
if (!function_exists('t11_design_style'))
{
	function t11_design_style($option_arr)
	{
		$colours = array(
			'o_t11_header'       => '--t11-header',
			'o_t11_page'         => '--t11-page',
			'o_t11_card'         => '--t11-card',
			'o_t11_heading'      => '--t11-heading',
			'o_t11_body'         => '--t11-body',
			'o_t11_accent'       => '--t11-accent',
			'o_t11_button'       => '--t11-button',
			'o_t11_button_hover' => '--t11-button-hover',
			'o_t11_active'       => '--t11-active',
			'o_t11_inactive'     => '--t11-inactive'
		);
		$fonts = array(
			'system'    => '"Inter","Segoe UI",-apple-system,BlinkMacSystemFont,Roboto,"Helvetica Neue",Arial,sans-serif',
			'georgia'   => 'Georgia,"Times New Roman",serif',
			'trebuchet' => '"Trebuchet MS",Helvetica,sans-serif',
			'verdana'   => 'Verdana,Geneva,sans-serif'
		);
		$shapes  = array('square' => '4px', 'rounded' => '12px', 'pill' => '999px');
		$corners = array('sharp' => '4px', 'soft' => '16px', 'round' => '26px');
		$fits    = array('cover' => 'cover', 'contain' => 'contain');
		$widths  = array('0' => '0px', '1' => '1px', '1.5' => '1.5px', '2' => '2px', '3' => '3px', '4' => '4px');
		$css = array();
		foreach ($colours as $key => $var)
		{
			if (isset($option_arr[$key]) && is_string($option_arr[$key]) && preg_match('/^#[0-9a-fA-F]{6}$/', $option_arr[$key]))
			{
				$css[] = $var . ':' . $option_arr[$key];
			}
		}
		if (isset($option_arr['o_t11_font'], $fonts[$option_arr['o_t11_font']]))
		{
			$css[] = '--t11-font:' . $fonts[$option_arr['o_t11_font']];
		}
		if (isset($option_arr['o_t11_btn_shape'], $shapes[$option_arr['o_t11_btn_shape']]))
		{
			$css[] = '--t11-btn-radius:' . $shapes[$option_arr['o_t11_btn_shape']];
		}
		if (isset($option_arr['o_t11_card_corners'], $corners[$option_arr['o_t11_card_corners']]))
		{
			$css[] = '--t11-radius:' . $corners[$option_arr['o_t11_card_corners']];
		}
		if (isset($option_arr['o_t11_image_fit'], $fits[$option_arr['o_t11_image_fit']]))
		{
			$css[] = '--t11-fit:' . $fits[$option_arr['o_t11_image_fit']];
		}
		if (isset($option_arr['o_t11_border_width'], $widths[$option_arr['o_t11_border_width']]))
		{
			$css[] = '--t11-bw:' . $widths[$option_arr['o_t11_border_width']];
		}
		return count($css) > 0 ? '<style type="text/css">#pjWrapper.t11{' . implode(';', $css) . '}</style>' : '';
	}
}
if (isset($tpl['option_arr']))
{
	echo t11_design_style($tpl['option_arr']);
}
