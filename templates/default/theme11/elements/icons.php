<?php
/**
 * Theme 11 - inline SVG icons (no external files, no hardcoded text).
 */
if (!function_exists('t11_icon_library'))
{
	// curated Lucide icon set (ISC licence, see LICENSE-lucide.txt) the admin can pick the header badge icon from
	function t11_icon_library()
	{
		static $lib = NULL;
		if ($lib === NULL)
		{
			$lib = include dirname(__FILE__) . '/icon_library.php';
		}
		return $lib;
	}
	function t11_logo_icons()
	{
		return array_keys(t11_icon_library());
	}
	function t11_logo_svg($name, $class = 't11-i')
	{
		$lib = t11_icon_library();
		$p = isset($lib[$name]) ? $lib[$name] : $lib['car'];
		return '<svg class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $p . '</svg>';
	}
}
if (!function_exists('t11_icon'))
{
	function t11_icon($name, $class = 't11-i')
	{
		$paths = array(
			'car'    => '<path d="M5 17h14M3 13l2-6h14l2 6v4H3zM7 17v2M17 17v2"/><circle cx="7.5" cy="13.5" r=".6"/><circle cx="16.5" cy="13.5" r=".6"/>',
			'home'   => '<path d="M3 11l9-8 9 8M5 10v10h14V10"/>',
			'user'   => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/>',
			'search' => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-5-5"/>',
			'scale'  => '<path d="M12 3v18M5 7h14M5 7l-3 7a3 3 0 006 0zM19 7l-3 7a3 3 0 006 0z"/>',
			'pin'    => '<path d="M12 21s7-6 7-11a7 7 0 10-14 0c0 5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
			'cal'    => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
			'gauge'  => '<path d="M4 18a9 9 0 1116 0"/><path d="M12 18l4-6"/>',
			'bolt'   => '<path d="M13 2L4 14h7l-1 8 9-12h-7z"/>',
			'filter' => '<path d="M3 5h18l-7 8v6l-4 2v-8z"/>',
			'phone'  => '<path d="M5 3h4l2 5-2.5 1.5a11 11 0 006 6L16 13l5 2v4a2 2 0 01-2 2A16 16 0 013 5a2 2 0 012-2z"/>',
			'mail'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
			'back'   => '<path d="M15 5l-7 7 7 7"/>',
			'x'      => '<path d="M6 6l12 12M18 6L6 18"/>',
			'plus'   => '<path d="M12 5v14M5 12h14"/>',
			'check'  => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
			'minus'  => '<path d="M5 12h14"/>',
			'star'   => '<path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z"/>',
			'sort'   => '<path d="M7 4v16M4 17l3 3 3-3M17 20V4M14 7l3-3 3 3"/>',
			'globe'  => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>'
		);
		$p = isset($paths[$name]) ? $paths[$name] : '';
		return '<svg class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $p . '</svg>';
	}
}
