<?php
/**
 * helpers/autoload.php
 * Autoloader with an explicit namespace → folder map (case-safe across OSes).
 */
declare(strict_types=1);

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix)); // e.g. "Controllers\AuthController" or "Core\Session"
    $parts = explode('\\', $relative, 2);

    // Namespace root → disk folder (explicit, case-safe).
    $folder = match (strtolower($parts[0])) {
        'core'        => 'Core',
        'controllers' => 'controllers',
        'models'      => 'models',
        'helpers'     => 'helpers',
        'middleware'  => 'middleware',
        default       => 'controllers',
    };

    $file = BASE_PATH . '/' . $folder . '/' . ($parts[1] ?? $parts[0]) . '.php';
    if (is_file($file)) {
        require_once $file;
        return;
    }

    // Flat class fallback in helpers/ (e.g. Env).
    $flat = BASE_PATH . '/helpers/' . basename($class) . '.php';
    if (is_file($flat)) {
        require_once $flat;
    }
});