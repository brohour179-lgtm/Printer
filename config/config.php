<?php
/**
 * Configuration File
 * Database and Application Settings
 */

function env_value($key, $default = null) {
    static $loaded = false;
    static $values = [];

    if (!$loaded) {
        $envPath = __DIR__ . '/../.env';
        if (is_file($envPath)) {
            foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
                    continue;
                }

                [$name, $value] = array_map('trim', explode('=', $line, 2));
                $values[$name] = trim($value, "\"'");
            }
        }
        $loaded = true;
    }

    $serverValue = getenv($key);
    if ($serverValue !== false && $serverValue !== '') {
        return $serverValue;
    }

    return $values[$key] ?? $default;
}

function env_bool($key, $default = false) {
    $value = env_value($key, $default ? 'true' : 'false');
    return filter_var($value, FILTER_VALIDATE_BOOLEAN);
}

// Database Configuration
define('DB_HOST', env_value('DB_HOST', 'localhost'));
define('DB_USER', env_value('DB_USER', 'root'));
define('DB_PASS', env_value('DB_PASS', ''));
define('DB_NAME', env_value('DB_NAME', 'mvc_project'));

// Application Settings
define('APP_NAME', env_value('APP_NAME', 'PHP MVC App'));
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
if (!preg_match('/^[A-Za-z0-9.-]+(?::[0-9]{1,5})?$/', $host)) {
    $host = 'localhost';
}
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
$basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
$appUrl = rtrim(env_value('APP_URL', ''), '/');
define('APP_URL', $appUrl !== '' ? $appUrl : $scheme . '://' . $host . ($basePath === '' ? '' : $basePath));
define('APP_DEBUG', env_bool('APP_DEBUG', false));
define('APP_KEY', env_value('APP_KEY', 'change-this-local-app-key'));
define('BRANCH_NAME', env_value('BRANCH_NAME', 'Main Branch'));

// Security Settings
define('SESSION_TIMEOUT', 3600); // 1 hour
define('PASSWORD_HASH_ALGO', PASSWORD_BCRYPT);
define('CSRF_TOKEN_NAME', '_csrf_token');
define('ALLOWED_UPLOAD_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'webp']);
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('LOGIN_CHALLENGE_AFTER_FAILURES', (int) env_value('LOGIN_CHALLENGE_AFTER_FAILURES', 3));
define('RATE_LIMIT_DRIVER', strtolower(env_value('RATE_LIMIT_DRIVER', 'file')));
define('REDIS_HOST', env_value('REDIS_HOST', '127.0.0.1'));
define('REDIS_PORT', (int) env_value('REDIS_PORT', 6379));
define('REDIS_PASSWORD', env_value('REDIS_PASSWORD', ''));
define('REDIS_DATABASE', (int) env_value('REDIS_DATABASE', 0));

// Timezone
date_default_timezone_set('UTC');

// Enable error reporting in development
$logDir = __DIR__ . '/../storage/logs';
if (!is_dir($logDir)) {
    mkdir($logDir, 0755, true);
}

if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('log_errors', 1);
    ini_set('error_log', $logDir . '/app.log');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', $logDir . '/app.log');
}
