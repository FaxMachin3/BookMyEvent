<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/../code/bms/bootstrap.php';
$username = $argv[1] ?? '';
$password = rtrim(stream_get_contents(STDIN), "\r\n");
if ($username === '' || !valid_password($password)) {
    fwrite(STDERR, "Usage: php database/reset-password.php USERNAME < password-file (12–72 bytes)\n"); exit(1);
}
$statement = database_query('UPDATE details SET pass = ? WHERE user = ?', 'ss', password_hash($password, PASSWORD_DEFAULT), $username);
if ($statement->affected_rows !== 1) { fwrite(STDERR, "Account not found.\n"); exit(1); }
echo "Password reset. Remove the private password input file.\n";
