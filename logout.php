<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
staff_session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Use POST to sign out.');
}

if (!staff_valid_csrf_token($_POST['csrf_token'] ?? null)) {
    http_response_code(400);
    exit('The sign-out form expired. Return to the staff area and try again.');
}

$_SESSION = [];
$cookie = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires' => time() - 3600,
    'path' => $cookie['path'],
    'domain' => $cookie['domain'],
    'secure' => $cookie['secure'],
    'httponly' => $cookie['httponly'],
    'samesite' => $cookie['samesite'] ?? 'Lax',
]);
session_destroy();

header('Location: login.php?logged_out=1');
exit();