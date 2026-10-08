<?php
/**
 * App\Core\Csrf
 * CSRF token generation + validation.
 */
namespace App\Core;

class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /** Renders a hidden input for forms. */
    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . self::token() . '">';
    }

    public static function validate(?string $token = null): bool
    {
        $token = $token ?? ($_POST['_csrf'] ?? '');
        return hash_equals($_SESSION['csrf_token'] ?? '', (string)$token);
    }

    public static function abortIfInvalid(): void
    {
        if (!self::validate()) {
            http_response_code(419);
            die('CSRF token mismatch. Please go back and try again.');
        }
    }
}