<?php
require_once __DIR__ . '/bootstrap.php';
if (!empty($_SESSION['name'])) redirect_to('main.php');
$err = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $username = post_text('luser');
    $password = $_POST['lpass'] ?? null;
    try {
        $row = database_query('SELECT user, pass FROM details WHERE user = ? LIMIT 1', 's', $username)->get_result()->fetch_assoc();
        // Legacy plain-text passwords are never accepted. See the CLI migration/reset instructions.
        if ($row && is_string($password) && password_verify($password, $row['pass'])) {
            if (password_needs_rehash($row['pass'], PASSWORD_DEFAULT)) {
                database_query('UPDATE details SET pass = ? WHERE user = ?', 'ss', password_hash($password, PASSWORD_DEFAULT), $username);
            }
            login_user($row['user']);
            redirect_to('main.php');
        }
        $err = 'Check your username or password. Legacy accounts require a password reset.';
    } catch (Throwable $error) {
        http_response_code(503);
        $err = 'Login is temporarily unavailable.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>

<link rel="stylesheet" type="text/css" href="styles.css">
<title>Login</title>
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

/* ---------- LOGIN ---------- */
#login {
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
padding-left:5px;
}

form fieldset a:hover { text-decoration: underline; }

size{
padding-left: 95px;
font-size: 10px;
}

.pos{
	position:relative;
	top:232px;
}


</style>
<div><?php include 'header.php'; ?></div>
</head>
<body>



<div id="login">
<h1 style="position:relative;left:10px;"><strong>Welcome! Please login.</strong></h1>
<form method="post" action="login.php" >
<?php echo csrf_field(); ?>
<fieldset>
<p><strong>Username:</strong>
<input type="text" name="luser" placeholder="Username" value="<?php if (isset($_POST['luser'])) echo escape_html(post_text('luser')); ?>" required></p>
<p><strong>Password:</strong>
<input type="password" name="lpass" placeholder="Password"  required></p>
<p style="color:#F8F8FF;"><a href="#" style="color:#F8F8FF;">Forgot Password?</a> <size><input type="checkbox" checked="checked" name="remember">Remember me</size></p>	
<p><span class="error"><?php echo escape_html($err);?></span></p>
<p><input type="submit" name="submit" value="login"></p>
</fieldset>
</form>
</div> <!-- end login -->

</body>

<footer>
<div class="pos"><?php include 'footer.php' ?></div>
</footer>
</html>
