<?php
declare(strict_types=1);

require_once __DIR__ . '/../api/bootstrap.php';

function staff_session_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('onlineshop_staff');

    $scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/staff/login.php');
    $appPath = dirname(dirname($scriptPath));
    $cookiePath = ($appPath === '/' ? '' : rtrim($appPath, '/')) . '/';
    $secureCookie = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $cookiePath,
        'secure' => $secureCookie,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function staff_escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function staff_csrf_token(): string
{
    staff_session_start();
    if (!isset($_SESSION['staff_csrf_token'])) {
        $_SESSION['staff_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['staff_csrf_token'];
}

function staff_valid_csrf_token(mixed $token): bool
{
    staff_session_start();
    return is_string($token)
        && isset($_SESSION['staff_csrf_token'])
        && hash_equals($_SESSION['staff_csrf_token'], $token);
}

function staff_account_exists(): bool
{
    return (bool) database()->query('SELECT EXISTS (SELECT 1 FROM staff_users)')->fetchColumn();
}

function staff_is_logged_in(): bool
{
    staff_session_start();
    return isset($_SESSION['staff_id'], $_SESSION['staff_username'])
        && is_int($_SESSION['staff_id'])
        && is_string($_SESSION['staff_username']);
}

function staff_require_login(): void
{
    if (!staff_is_logged_in()) {
        header('Location: login.php');
        exit();
    }
}