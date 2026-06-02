<?php

declare(strict_types=1);

// Bật hiển thị lỗi để debug
error_reporting(E_ALL);
ini_set('display_errors', '1');

define("ROOT_PATH", dirname(__DIR__));

// Load environment variables from .env if present.
$envPath = ROOT_PATH . '/.env';
if (file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        $parts = explode('=', $line, 2);
        if (count($parts) !== 2) {
            continue;
        }
        $key = trim($parts[0]);
        $value = trim($parts[1]);
        if ($key === '') {
            continue;
        }
        if ((str_starts_with($value, '"') && str_ends_with($value, '"')) || (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
            $value = substr($value, 1, -1);
        }
        $_ENV[$key] = $value;
        putenv($key . '=' . $value);
    }
}

// Load config
$config = require ROOT_PATH . '/config/config.php';

// Composer autoload
$autoload = ROOT_PATH . '/vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
}

// Định nghĩa BASE_URL
define('BASE_URL', '/thoi-vu-php');

spl_autoload_register(function (string $class_name) {
    $path = ROOT_PATH . "/src/" . str_replace("\\", "/", $class_name) . ".php";
    if (file_exists($path)) {
        require $path;
    }
});

require_once ROOT_PATH . "/src/Core/Router.php";

// Khởi động session
if (session_status() === PHP_SESSION_NONE) {
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

try {
    $app = new Core\App();
    $path = $_SERVER['REQUEST_URI'] ?? '/';
    $app->run($path);
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . "<br>";
    echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
    exit;
}
