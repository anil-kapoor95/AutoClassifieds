<?php
// TEST FILE - PHP embed of the Featured listings (code from Admin > Install > Featured). Delete when done.
ob_start();
?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<style>body{margin:0;font-family:Arial,sans-serif;background:#eef0f3}.host-bar{background:#17375e;color:#fff;padding:10px 16px;font-size:14px}.host-wrap{max-width:1200px;margin:0 auto;padding:15px}</style>
	</head>
	<body>
		<div class="host-bar">HOST WEBSITE HEADER (Featured PHP embed test)</div>
		<div class="host-wrap">
			{CRL_FEATURED}
		</div>
	</body>
</html>
<?php
include dirname(__FILE__) . '/app/views/pjLayouts/pjActionFeatured.php';
?>
