<?php
/**
 * bootstrap.php
 * Application bootstrap: env, constants, autoload, error handling, session, routing.
 */
declare(strict_types=1);

error_reporting(E_ALL);

require_once __DIR__ . '/helpers/Env.php';
Env::load(__DIR__ . '/.env');

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/autoload.php';
require_once __DIR__ . '/helpers/functions.php';

// Global error/exception handling.
if (APP_DEBUG) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
} else {
    ini_set('display_errors', '0');
    set_error_handler(static function (int $no, string $str, string $file, int $line): bool {
        error_log("[$no] $str in $file:$line");
        http_response_code(500);
        require VIEWS_PATH . '/errors/500.php';
        return true;
    });
    set_exception_handler(static function (\Throwable $e): void {
        error_log('EX: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
        http_response_code(500);
        require VIEWS_PATH . '/errors/500.php';
    });
}

// Secure session start.
App\Core\Session::start();

// Security headers.
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: https:; connect-src 'self'");
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

// Route the request.
$uri = $_SERVER['REQUEST_URI'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
App\Core\Router::dispatch($uri, $method);