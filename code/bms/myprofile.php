<?php
require_once __DIR__ . '/bootstrap.php';
require_user();
$name = $email = $user = $mob = '';
$msg = 'Sorry! You have no bookings';
try {
    $row = database_query('SELECT name,email,user,mob FROM details WHERE user = ? LIMIT 1', 's', $_SESSION['name'])->get_result()->fetch_assoc();
    if (!$row) { unset($_SESSION['name']); redirect_to('login.php'); }
    $name = $row['name']; $email = $row['email']; $user = $row['user']; $mob = $row['mob'];
    $booking = database_query('SELECT email FROM bookdetails WHERE email = ? LIMIT 1', 's', $email)->get_result()->fetch_assoc();
    if ($booking) $msg = 'CSGO';
} catch (Throwable $error) {
    http_response_code(503);
    $msg = 'Profile is temporarily unavailable.';
}
?>
<html>
<head>
<link rel="stylesheet" type="text/css" href="styles.css">
<title>Pay</title>
<meta charset="utf-8" name="viewport" content="width=device-width, initial-scale=1">
<style type="text/css">

.block{
	position: relative;
	top:40px;
	left:150px;
	padding:10px;
	border-radius:10px;
	background-color: #000;
	opacity:0.7;
	color:#fff;
	text-align: justify;	
}

.pos{
	position:relative;
	top:298px;
}

input[type="submit"] {
	position:relative;
	top:40px;
background-color: #333;
border: none;
border-radius: 3px;
-moz-border-radius: 3px;
-webkit-border-radius: 3px;
color: #f4f4f4;
cursor: pointer;
font-family: 'Open Sans', Arial, Helvetica, sans-serif;
height: 50px;
text-transform: uppercase;
width: 280px;
-webkit-appearance:none;
}

</style>
<div><?php include 'header.php'; ?></div>
</head>

<body>



<div class="block" style="width:1240px;height:380px">

<center><h1 style="color:#ff3232"><u>HELLO</u>, <i><?php echo escape_html($_SESSION['name']); ?></i></h1>

<div>
<p><b style="color:#ff3232">Your Details</b></p>
<p><u>Name</u>: <?php echo escape_html($name); ?></p>
<p><u>Mail ID</u>: <?php echo escape_html($email); ?></p>
<p><u>Username</u>: <?php echo escape_html($user); ?></p>
<p><u>Contact</u>: <?php echo escape_html($mob); ?></p>
</div>
<br>
<div>
<p><b style="color:#ff3232">Your Bookings</b></p>
<p><?php echo escape_html($msg); ?></p>
</div>

</center>

</div>

</body>
<footer>
<div class="pos"><?php include 'footer.php' ?></div>
</footer>
</html>
