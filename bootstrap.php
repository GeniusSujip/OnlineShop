<?php
declare(strict_types=1);

ini_set('serialize_precision', '-1');

function json_response(int $status, array $payload): never
{
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function database(): PDO
{
    static $connection = null;
    if ($connection instanceof PDO) {
        return $connection;
    }

    $isLocalRequest = in_array(
        $_SERVER['REMOTE_ADDR'] ?? '',
        ['127.0.0.1', '::1'],
        true
    );
    $localConfigPath = __DIR__ . '/config.local.php';
    $localConfig = [];
    if (!$isLocalRequest && is_file($localConfigPath)) {
        $loadedConfig = require $localConfigPath;
        if (!is_array($loadedConfig)) {
            throw new RuntimeException('The local database config must return an array.');
        }
        $localConfig = $loadedConfig;
    }

    $host = getenv('SHOP_DB_HOST') ?: ($isLocalRequest ? '127.0.0.1' : ($localConfig['host'] ?? '127.0.0.1'));
    $name = getenv('SHOP_DB_NAME') ?: ($isLocalRequest ? 'onlineshop' : ($localConfig['name'] ?? 'onlineshop'));
    $user = getenv('SHOP_DB_USER') ?: ($isLocalRequest ? 'root' : ($localConfig['user'] ?? 'root'));
    $password = getenv('SHOP_DB_PASSWORD') ?: ($isLocalRequest ? '' : ($localConfig['password'] ?? ''));
    $dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";

    $connection = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $connection;
}
