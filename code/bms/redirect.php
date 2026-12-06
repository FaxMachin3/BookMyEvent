<?php require_once __DIR__ . '/bootstrap.php'; require_user(); ?>
<html>
<head>
<link rel="stylesheet" type="text/css" href="styles.css">
<title>Register</title>
<meta charset="utf-8" name="viewport" content="width=device-width, initial-scale=1">
<style type="text/css">
.pos{
	position:relative;
	top:178px;
}
</style>
<div><?php include 'header.php'; ?></div>
</head>
<body>

<?php
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') { http_response_code(405); header('Allow: POST'); }
elseif (post_text('pay') === 'paytm') include 'paytm.php';
elseif (post_text('pay') === 'pag') include 'pag.php';
else { http_response_code(400); echo 'Select a payment method.'; }
?>

</body>
<footer>
<div class="pos"><?php include 'footer.php' ?></div>
</footer>
</html>
