<?php
/* ============ CORE CALORIE ADVISOR — Core Config ============ */
declare(strict_types=1);

/* Support reverse proxies like Railway (HTTP_X_FORWARDED_PROTO) + local XAMPP */
$forwardedProto = strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''));
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['SERVER_PORT'] ?? '') === '443')
    || ($forwardedProto === 'https');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => $isHttps,
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    session_start();
}

if (PHP_SAPI !== 'cli' && !headers_sent()) {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(self), microphone=(), geolocation=()');

    header("Content-Security-Policy: "
        . "default-src 'self'; "
        . "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdnjs.cloudflare.com https://cdn.jsdelivr.net https://cdn.tailwindcss.com https://www.gstatic.com; "
        . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net; "
        . "font-src 'self' data: https://fonts.gstatic.com; "
        . "img-src 'self' data: blob: https:; "
        . "media-src 'self' blob:; "
        . "connect-src 'self' blob: data: https://api.anthropic.com https://www.gstatic.com; "
        . "worker-src 'self' blob:; "
        . "object-src 'none'; "
        . "base-uri 'self'; "
        . "form-action 'self'; "
        . "frame-ancestors 'self'");

    if ($isHttps) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

/* ---- Load .env ---- */
$envFile = dirname(__DIR__) . '/.env';
if (is_readable($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) continue;
        [$k, $v] = array_pad(explode('=', $line, 2), 2, '');
        $v = trim($v, " \t\"'");
        if ($k !== '' && getenv($k) === false) { putenv("$k=$v"); $_ENV[$k] = $v; }
    }
}
function env(string $key, string $default = ''): string {
    $v = getenv($key);
    return ($v === false || $v === '') ? $default : $v;
}

define('APP_NAME', env('APP_NAME', 'Core Calorie Advisor'));

$envAppUrl = env('APP_URL', '');
if (!empty($_SERVER['HTTP_HOST']) && PHP_SAPI !== 'cli') {
    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $appPath = preg_replace('#/(portals|auth|pages|api|includes|config|member|trainer|doctor|patient|admin)$#i', '', $scriptDir);
    $baseUrl = $scheme . '://' . $host . rtrim($appPath, '/');
} else {
    $baseUrl = $envAppUrl !== '' ? $envAppUrl : 'http://localhost/Core calorie advisor';
}

define('BASE_URL', rtrim($baseUrl, '/'));
define('APP_ENV',  env('APP_ENV', 'production'));

if (APP_ENV === 'development') { error_reporting(E_ALL); ini_set('display_errors', '1'); }
else { error_reporting(0); ini_set('display_errors', '0'); }

require_once __DIR__ . '/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';