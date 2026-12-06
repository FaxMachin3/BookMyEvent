<?php
require_once __DIR__ . '/../code/bms/bootstrap.php';
function check($condition, $message) {
    if (!$condition) throw new RuntimeException($message);
}
$password = 'A fresh password with spaces!';
$hash = password_hash($password, PASSWORD_DEFAULT);
check(password_verify($password, $hash), 'Hashed password must verify');
check(!password_verify('1234', '1234'), 'Legacy plaintext must not authenticate');
check(!password_verify('wrong-password', $hash), 'Wrong password must fail');
check(valid_password($password), 'Valid password rejected');
check(!valid_password('short'), 'Short password accepted');
check(!valid_password(str_repeat('x', 73)), 'Bcrypt truncation must be prevented');
check(escape_html('"><img src=x onerror=alert(1)>') === '&quot;&gt;&lt;img src=x onerror=alert(1)&gt;', 'Attribute/text escaping failed');
$_POST['name'] = ['unexpected'];
check(post_text('name') === '', 'Array input must be rejected');
check(strpos(csrf_field(), escape_html($_SESSION['csrf_token'])) !== false, 'Missing form token');
echo "Password, escaping and input security checks passed.\n";
