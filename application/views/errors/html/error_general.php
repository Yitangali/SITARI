<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Error</title>
	<style type="text/css">
		body { background-color: #f4f6f9; margin: 0; padding: 40px; font: 14px/1.5 Arial, sans-serif; color: #222; }
		.container { max-width: 700px; margin: 0 auto; background: #fff; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,.1); padding: 30px; }
		h1 { color: #990000; margin-top: 0; }
		p { margin: 0 0 10px; }
	</style>
</head>
<body>
	<div class="container">
		<h1><?php echo isset($heading) ? $heading : 'Error'; ?></h1>
		<?php echo isset($message) ? $message : ''; ?>
	</div>
</body>
</html>
