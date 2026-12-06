<?php
require_once __DIR__ . '/bootstrap.php';
if (!empty($_SESSION['name'])) redirect_to('main.php');
$err = $nameErr = $emailErr = $mobErr = $userErr = $passErr = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $name = post_text('sname'); $email = post_text('semail');
    $mobile = post_text('smob'); $username = post_text('suser');
    $password = $_POST['spass'] ?? null;
    if ($name === '' || strlen($name) > 50) $nameErr = 'Name is required (maximum 50 bytes).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 50) $emailErr = 'Invalid email.';
    if (!preg_match('/^[0-9]{10}$/D', $mobile)) $mobErr = 'Enter a 10-digit phone number.';
    if (!preg_match('/^[a-zA-Z0-9_]{5,20}$/D', $username)) $userErr = 'Use 5–20 letters, numbers or underscores.';
    if (!valid_password($password)) $passErr = 'Use a password of 12–72 bytes.';
    if ($nameErr === '' && $emailErr === '' && $mobErr === '' && $userErr === '' && $passErr === '') {
        try {
            $existing = database_query('SELECT user FROM details WHERE email = ? OR user = ? OR mob = ? LIMIT 1', 'sss', $email, $username, $mobile)->get_result()->fetch_assoc();
            if ($existing) $err = 'An account with these details already exists.';
            else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                database_query('INSERT INTO details (user,email,mob,name,pass) VALUES (?,?,?,?,?)', 'sssss', $username, $email, $mobile, $name, $hash);
                login_user($username);
                redirect_to('main.php');
            }
        } catch (Throwable $error) {
            http_response_code(503);
            $err = 'Registration is temporarily unavailable.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" type="text/css" href="styles.css">
<title>Sign Up</title>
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
line-height: 1.4em;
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
#signup {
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
	top:8px;
}

</style>
<div><?php include 'header.php'; ?></div>
</head>
<body>



<div id="signup">
<h1 style="position:relative;left:10px;"><strong>Welcome! Please fill the form.</strong></h1>
<form method="post" action="signup.php" >
<?php echo csrf_field(); ?>
<fieldset>
<p><strong>Name:</strong>
<input type="text" name="sname" placeholder="Enter your name" value="<?php if (isset($_POST['sname'])) echo escape_html(post_text('sname')); ?>" required></p>
<p><span class="error"><?php echo escape_html($nameErr);?></span></p>
<p><strong>Email:</strong>
<input type="text" name="semail" placeholder="example@bms.com" value="<?php if (isset($_POST['semail'])) echo escape_html(post_text('semail')); ?>" required></p>
<p><span class="error"><?php echo escape_html($emailErr);?></span></p>
<p><strong>Phone:</strong>
<input type="text" name="smob" placeholder="e.g. 9090909090" value="<?php if (isset($_POST['smob'])) echo escape_html(post_text('smob')); ?>" required></p>
<p><span class="error"><?php echo escape_html($mobErr);?></span></p>
<p><strong>Username:</strong>
<input type="text" name="suser" placeholder="Username" value="<?php if (isset($_POST['suser'])) echo escape_html(post_text('suser')); ?>" required></p>
<p><span class="error"><?php echo escape_html($userErr);?></span></p>
<p><strong>Password:</strong>
<input type="password" name="spass" placeholder="Password"  required></p>
<p><span class="error"><?php echo escape_html($passErr);?></span></p>
<p><span class="error"><?php echo escape_html($err);?></span></p>
<p><input type="submit" name="submit" value="sign up"></p>
</fieldset>
</form>
</div> <!-- end sign up-->

</body>

<footer>
<div class="pos"><?php include 'footer.php' ?></div>
</footer>
</html>
