<?php

define('ROOT_PATH', dirname(__DIR__));

$envFile = ROOT_PATH . '/.env';
$envVars = [];

if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $val] = explode('=', $line, 2);
        $envVars[trim($key)] = trim($val, " \t\n\r\0\x0B\"'");
    }
}

define('APP_ENV', $envVars['APP_ENV'] ?? (getenv('APP_ENV') ?: 'local'));
define('BASE_URL', rtrim($envVars['BASE_URL'] ?? (getenv('BASE_URL') ?: 'http://localhost/street-art-shop'), '/'));
define('LOG_FILE', ROOT_PATH . '/logs/system.log');

if (APP_ENV === 'production') {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
} else {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
               || (($_SERVER['SERVER_PORT'] ?? '') == 443);

    session_start([
        'cookie_httponly' => true,
        'cookie_secure'   => $isHttps,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
    ]);
}

define('DB_HOST', $envVars['DB_HOST'] ?? (getenv('DB_HOST') ?: 'localhost'));
define('DB_NAME', $envVars['DB_NAME'] ?? (getenv('DB_NAME') ?: 'street_art_shop'));
define('DB_USER', $envVars['DB_USER'] ?? (getenv('DB_USER') ?: 'root'));
define('DB_PASS', $envVars['DB_PASS'] ?? (getenv('DB_PASS') ?: ''));

define('LLM_API_KEY', $envVars['LLM_API_KEY'] ?? (getenv('LLM_API_KEY') ?: ''));