<?php
/**
 * App\Core\BaseController
 * Common controller helpers: redirect, view, JSON, flash, validation, activity log.
 */
namespace App\Core;

use App\Models\User;

abstract class BaseController
{
    // ---------- Response helpers ----------
    protected function redirect(string $path): void
    {
        header('Location: ' . APP_URL . '/' . ltrim($path, '/'));
        exit;
    }

    protected function view(string $view, array $data = [], ?string $layout = null): void
    {
        $guest = !\App\Core\Session::userId() && in_array($view, ['auth/login', 'auth/forgot', 'auth/reset', 'errors/403', 'errors/500'], true);
        $layout = $layout ?: ($guest ? 'layouts/auth' : 'layouts/main');
        echo View::page($view, $data, $layout);
    }

    protected function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function flash(string $type, string $msg): void
    {
        Session::flash($type, $msg);
    }

    // ---------- Validation ----------
    /** Validate $_POST/$_GET fields with rules. Returns errors array (empty = valid). */
    protected function validate(array $data, array $rules): array
    {
        $errors = [];
        foreach ($rules as $field => $rule) {
            $value = trim((string)($data[$field] ?? ''));
            foreach (explode('|', (string)$rule) as $r) {
                if ($r === 'required' && $value === '') {
                    $errors[$field] = ucfirst($field) . ' is required.';
                }
                if (str_starts_with($r, 'email') && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field] = ucfirst($field) . ' must be a valid email.';
                }
                if (str_starts_with($r, 'min:') && mb_strlen($value) < (int)substr($r, 4)) {
                    $errors[$field] = ucfirst($field) . ' must be at least ' . substr($r, 4) . ' characters.';
                }
                if (str_starts_with($r, 'max:') && mb_strlen($value) > (int)substr($r, 4)) {
                    $errors[$field] = ucfirst($field) . ' must not exceed ' . substr($r, 4) . ' characters.';
                }
                if ($r === 'date' && $value !== '' && !strtotime($value)) {
                    $errors[$field] = ucfirst($field) . ' must be a valid date.';
                }
            }
        }
        return $errors;
    }

    // ---------- Auth guard ----------
    protected function requireAuth(): void
    {
        if (!Session::userId()) {
            $this->redirect('login');
        }
    }

    protected function requireRole(array $roles): void
    {
        $this->requireAuth();
        if (!in_array(Session::role(), $roles, true)) {
            $this->redirect('forbidden');
        }
    }

    // ---------- Logging ----------
    protected function logAction(string $action, ?string $detail = null): void
    {
        try {
            db()->prepare(
                'INSERT INTO activity_logs (user_id, action, detail, ip, created_at)
                 VALUES (?, ?, ?, ?, NOW())'
            )->execute([Session::userId(), $action, $detail, $_SERVER['REMOTE_ADDR'] ?? '']);
        } catch (\Throwable $e) {
            error_log('Activity log failed: ' . $e->getMessage());
        }
    }
}