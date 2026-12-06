<?php
// Shared security setup must run before any HTML is emitted.
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    if (!@session_start()) {
        http_response_code(503);
        exit('Sessions are temporarily unavailable.');
    }
}
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
if (PHP_SAPI !== 'cli') {
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store');
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' &&
        (!is_string($_POST['csrf_token'] ?? null) ||
         !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']))) {
        http_response_code(403);
        exit('Invalid form token. Reload the page and try again.');
    }
}
function escape_html($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function post_text($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
}
function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . escape_html($_SESSION['csrf_token']) . '">';
}
function redirect_to($page) {
    header('Location: ' . $page, true, 303);
    exit;
}
function require_user() {
    if (empty($_SESSION['name'])) redirect_to('login.php');
}
function login_user($name) {
    session_regenerate_id(true);
    $_SESSION = ['name' => $name, 'csrf_token' => bin2hex(random_bytes(32))];
}
function valid_password($password) {
    return is_string($password) && strlen($password) >= 12 && strlen($password) <= 72;
}
function db() {
    static $connection;
    if ($connection) return $connection;
    $user = getenv('BME_DB_USER');
    $password = getenv('BME_DB_PASSWORD');
    if ($user === false || $user === '' || $password === false) {
        throw new RuntimeException('Database environment is not configured');
    }
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $connection = new mysqli(getenv('BME_DB_HOST') ?: '127.0.0.1', $user, $password, getenv('BME_DB_NAME') ?: 'bms');
    $connection->set_charset('utf8mb4');
    return $connection;
}
function database_query($sql, $types = '', ...$values) {
    $statement = db()->prepare($sql);
    if ($types !== '') $statement->bind_param($types, ...$values);
    $statement->execute();
    return $statement;
}
