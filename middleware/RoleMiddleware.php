<?php
/**
 * App\Middleware\RoleMiddleware
 * Declarative RBAC helper. Controllers use App\Core\BaseController guards directly,
 * this class centralizes the permission checks for reuse and testing.
 */
namespace App\Middleware;

use App\Core\Session;

class RoleMiddleware
{
    /** Permission map: role => allowed menu/path segments. */
    public const PERMISSIONS = [
        'super_admin' => ['*'],
        'boss'        => ['dashboard', 'employee', 'leave', 'attendance', 'birthday', 'payroll', 'document', 'announcement', 'report', 'notification', 'profile'],
        'hr'          => ['dashboard', 'employee', 'leave', 'attendance', 'birthday', 'payroll', 'document', 'announcement', 'report', 'notification', 'profile'],
        'employee'    => ['dashboard', 'leave', 'attendance', 'birthday', 'payroll', 'document', 'announcement', 'notification', 'profile'],
    ];

    /**
     * Check whether the current user may access a path.
     * Returns true when allowed, false when denied.
     */
    public static function allows(?string $role, string $path): bool
    {
        $has = self::PERMISSIONS[$role] ?? [];
        if (in_array('*', $has, true)) {
            return true;
        }
        $first = strtolower(strtok(ltrim($path, '/'), '/'));
        return in_array($first, $has, true);
    }

    /** Abort with 403 if the current session lacks access. */
    public static function denyUnless(string $path): void
    {
        if (!self::allows(Session::role(), $path)) {
            http_response_code(403);
            header('Location: ' . (defined('APP_URL') ? APP_URL : '') . '/forbidden');
            exit;
        }
    }
}