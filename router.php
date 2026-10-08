<?php
/**
 * router.php — PHP built-in dev server router.
 * Usage: php -S 127.0.0.1:8000 -t public router.php
 * Serves real static files from public/, routes everything else to the front controller.
 */
declare(strict_types=1);

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';

// Serve real static assets directly (.php files execute through the built-in server).
if (preg_match('/\.(css|js|png|jpe?g|gif|ico|svg|webp|woff2?|ttf|map|pdf|sql|txt|php)$/i', $uri)) {
    return false;
}

// Everything else → application front controller.
require __DIR__ . '/public/index.php';
return true;