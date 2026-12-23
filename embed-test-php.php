<?php
// TEST FILE - PHP embed (exactly the code from Admin > Install > Listing page). Delete when done.
ob_start();
?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		{CRL_META}
		<style>body{margin:0;font-family:Arial,sans-serif;background:#eef0f3}.host-bar{background:#17375e;color:#fff;padding:10px 16px;font-size:14px}.host-wrap{max-width:1200px;margin:0 auto;padding:15px}</style>
	</head>
	<body>
		<div class="host-bar">HOST WEBSITE HEADER (PHP include embed test)</div>
		<div class="host-wrap">
			{CRL_LISTINGS}
		</div>
	</body>
</html>
<?php
include dirname(__FILE__) . '/app/views/pjLayouts/pjActionListings.php';
?>
