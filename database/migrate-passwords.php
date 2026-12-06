<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/../code/bms/bootstrap.php';
db()->query('ALTER TABLE details MODIFY pass VARCHAR(255) NOT NULL');
foreach (['username_unique' => 'user', 'email_unique' => 'email'] as $index => $column) {
    // Identifiers are fixed constants, never request input.
    $exists = db()->query("SHOW INDEX FROM details WHERE Key_name = '$index'");
    if ($exists->num_rows === 0) db()->query("ALTER TABLE details ADD UNIQUE KEY `$index` (`$column`)");
}
$rows = database_query('SELECT user, pass FROM details')->get_result();
$count = 0;
while ($row = $rows->fetch_assoc()) {
    if (password_get_info($row['pass'])['algoName'] === 'unknown') {
        database_query('UPDATE details SET pass = ? WHERE user = ?', 'ss', '', $row['user']);
        $count++;
    }
}
echo "Invalidated $count legacy passwords. Reset affected accounts with reset-password.php.\n";
