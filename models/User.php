<?php
/**
 * App\Models\User
 * Authentication + user queries.
 */
namespace App\Models;

use App\Core\Session;

class User
{
    public static function findByEmail(string $email): ?array
    {
        $s = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $s->execute([$email]);
        $u = $s->fetch();
        return $u ?: null;
    }

    public static function find(int $id): ?array
    {
        $s = db()->prepare('SELECT u.*, d.name AS department_name FROM users u
                            LEFT JOIN departments d ON d.id = u.department_id WHERE u.id = ?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public static function attempt(string $email, string $password): ?array
    {
        $user = self::findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            return null;
        }
        if (in_array($user['status'], ['Resigned', 'Terminated'], true)) {
            return null;
        }
        return $user;
    }

    public static function login(array $user, bool $remember = false): void
    {
        session_regenerate_id(true);
        unset($user['password'], $user['remember_token']);
        Session::set('user', $user);
        db()->prepare('UPDATE users SET last_login_at = NOW() WHERE id = ?')->execute([$user['id']]);

        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $hashed = hash('sha256', $token);
            db()->prepare('UPDATE users SET remember_token = ? WHERE id = ?')->execute([$hashed, $user['id']]);
            setcookie('hr_remember', $user['id'] . ':' . $token, time() + 2592000, '/',
                '', !empty($_SERVER['HTTPS']), true);
        }
    }

    public static function loginFromRememberCookie(): ?array
    {
        if (empty($_COOKIE['hr_remember'])) {
            return null;
        }
        [$id, $token] = array_pad(explode(':', $_COOKIE['hr_remember'], 2), 2, null);
        if (!$id || !$token) {
            return null;
        }
        $s = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $s->execute([(int)$id]);
        $user = $s->fetch();
        if (!$user || !hash_equals((string)$user['remember_token'], hash('sha256', $token))) {
            return null;
        }
        unset($user['password'], $user['remember_token']);
        return $user;
    }

    public static function all(array $filters = []): array
    {
        $sql = 'SELECT u.*, d.name AS department_name
                FROM users u LEFT JOIN departments d ON d.id = u.department_id WHERE 1=1';
        $args = [];
        if (!empty($filters['role']) && $filters['role'] !== 'all') {
            $sql .= ' AND u.role = ?'; $args[] = $filters['role'];
        }
        if (!empty($filters['department_id'])) {
            $sql .= ' AND u.department_id = ?'; $args[] = (int)$filters['department_id'];
        }
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $sql .= ' AND u.status = ?'; $args[] = $filters['status'];
        }
        if (!empty($filters['q'])) {
            $sql .= ' AND (u.name LIKE ? OR u.email LIKE ? OR u.employee_id LIKE ?)';
            $like = '%' . $filters['q'] . '%'; $args[] = $like; $args[] = $like; $args[] = $like;
        }
        $sql .= ' ORDER BY u.created_at DESC';
        $s = db()->prepare($sql);
        $s->execute($args);
        return $s->fetchAll();
    }

    public static function nextEmployeeNumber(): string
    {
        $year = date('Y');
        $prefix = "EMP-$year-";
        $s = db()->prepare('SELECT MAX(CAST(SUBSTRING(employee_id, LENGTH(?) + 1) AS UNSIGNED))
                            FROM users WHERE employee_id LIKE ?');
        $s->execute([$prefix, $prefix . '%']);
        $max = (int)$s->fetchColumn();
        return $prefix . str_pad((string)($max + 1), 3, '0', STR_PAD_LEFT);
    }

    public static function countByRole(string $role): int
    {
        $s = db()->prepare('SELECT COUNT(*) FROM users WHERE role = ?');
        $s->execute([$role]);
        return (int)$s->fetchColumn();
    }

    public static function totalActive(): int
    {
        return (int)db()->query("SELECT COUNT(*) FROM users WHERE status IN ('Active','Probation')")->fetchColumn();
    }
}