<?php
require_once __DIR__ . '/bootstrap.php';
require_user();
$err = $emailErr = $mobErr = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['submit'])) {
    $leader = post_text('tleader'); $team = post_text('tname');
    $email = post_text('temail'); $mobile = post_text('tmob');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 30) $emailErr = 'Invalid email (maximum 30 bytes).';
    if (!preg_match('/^[0-9]{10}$/D', $mobile)) $mobErr = 'Enter a 10-digit phone number.';
    if ($leader === '' || $team === '' || strlen($leader) > 30 || strlen($team) > 30) $err = 'Leader and team must contain 1–30 bytes.';
    if ($err === '' && $emailErr === '' && $mobErr === '') {
        try {
            $existing = database_query('SELECT email FROM bookdetails WHERE email = ? OR mob = ? LIMIT 1', 'ss', $email, $mobile)->get_result()->fetch_assoc();
            if ($existing) $err = 'You are already registered.';
            else {
                database_query('INSERT INTO bookdetails (tleader,tname,email,mob) VALUES (?,?,?,?)', 'ssss', $leader, $team, $email, $mobile);
                $_SESSION['tleader'] = $leader; $_SESSION['tname'] = $team;
                $_SESSION['temail'] = $email; $_SESSION['tmob'] = $mobile;
                redirect_to('pay.php');
            }
        } catch (Throwable $error) {
            http_response_code(503);
            $err = 'Booking is temporarily unavailable.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" type="text/css" href="styles.css">
<title>Register</title>
<meta charset="utf-8" name="viewport" content="width=device-width, initial-scale=1">
<style type="text/css">

.error {
	position: relative;
	border-radius:3px;
	color:#ff0000;	
}

body {
background-color: #f4f4f4;
color: #5a5656;
font-family: 'Open Sans', Arial, Helvetica, sans-serif;
font-size: 16px;
line-height: 1.5em;
}

a { text-decoration: none; }

h1 { font-size: 1em; }

h1, p {
margin-bottom: 10px;
}

strong {
font-weight: bold;
color: #F8F8FF;
}

.uppercase { text-transform: uppercase; }

/* ---------- SIGNUP ---------- */
#register {
margin: 50px auto;
width: 300px;
}

form fieldset input[type="text"], input[type="password"] {
background-color: #e5e5e5;
border: none;
border-radius: 3px;
-moz-border-radius: 3px;
-webkit-border-radius: 3px;
color: #5a5656;
font-family: 'Open Sans', Arial, Helvetica, sans-serif;
font-size: 14px;
height: 50px;
outline: none;
padding: 0px 10px;
width: 280px;
-webkit-appearance:none;
}

form fieldset input[type="submit"] {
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

form fieldset input[type="submit"]:hover {
background-color: #ccc;
color: #000;
}

form fieldset a {
color: #5a5656;
font-size: 10px;
}

form fieldset a:hover { text-decoration: underline; }

.pos{
	position:relative;
	top:88px;
}

</style>
<div><?php include 'header.php'; ?></div>
</head>
<body>



<div id="register">
<h1 style="position:relative;left:10px;"><strong>GAME ON!</strong></h1>
<form method="post" action="book2.php">
<?php echo csrf_field(); ?>
<fieldset>
<p><strong>Team Leader:</strong>
<input type="text" name="tleader" placeholder="Enter leader name" value="<?php if (isset($_POST['tleader'])) echo escape_html(post_text('tleader')); ?>" required></p>
<p><strong>Team Name:</strong>
<input type="text" name="tname" placeholder="Enter team name" value="<?php if (isset($_POST['tname'])) echo escape_html(post_text('tname')); ?>" required></p>
<p><strong>Email:</strong>
<input type="text" name="temail" placeholder="example@bms.com" value="<?php if (isset($_POST['temail'])) echo escape_html(post_text('temail')); ?>" required></p>
<p><span class="error"><?php echo escape_html($emailErr);?></span></p>
<p><strong>Mobile no.:</strong>
<input type="text" name="tmob" placeholder="e.g. 9090909090" value="<?php if (isset($_POST['tmob'])) echo escape_html(post_text('tmob')); ?>" required></p>
<p><span class="error"><?php echo escape_html($mobErr);?></span></p>
<p><span class="error"><?php echo escape_html($err);?></span></p>
<p><input type="submit" name="submit" value="Pay"></p>
</fieldset>
</form>
</div> <!-- end sign up-->

</body>
<footer>
<div class="pos"><?php include 'footer.php' ?></div>
</footer>
</html>
