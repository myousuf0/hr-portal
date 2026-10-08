<?php
/**
 * App\Models\Notification
 * In-app notifications.
 */
namespace App\Models;

class Notification
{
    public static function notify(int $userId, string $title, string $message = '', string $link = ''): void
    {
        db()->prepare('INSERT INTO notifications (user_id, title, message, link) VALUES (?,?,?,?)')
            ->execute([$userId, $title, $message, $link]);
    }

    /** Notify every active user. */
    public static function notifyAll(string $title, string $message = '', string $link = ''): void
    {
        db()->prepare(
            "INSERT INTO notifications (user_id, title, message, link)
             SELECT id, ?, ?, ? FROM users WHERE status IN ('Active','Probation')"
        )->execute([$title, $message, $link]);
    }

    /** Notify users matching a role and/or department. */
    public static function notifyTargets(string $title, string $message, string $link, ?string $role = 'all', ?int $departmentId = null): void
    {
        $sql = "INSERT INTO notifications (user_id, title, message, link)
                SELECT id, ?, ?, ? FROM users WHERE status IN ('Active','Probation')";
        $args = [$title, $message, $link];
        if ($role && $role !== 'all') { $sql .= ' AND role = ?'; $args[] = $role; }
        if ($departmentId) { $sql .= ' AND department_id = ?'; $args[] = $departmentId; }
        db()->prepare($sql)->execute($args);
    }

    public static function forUser(int $userId, int $limit = 30): array
    {
        $s = db()->prepare('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?');
        $s->bindValue(1, $userId, \PDO::PARAM_INT);
        $s->bindValue(2, $limit, \PDO::PARAM_INT);
        $s->execute();
        return $s->fetchAll();
    }

    public static function unreadCount(int $userId): int
    {
        $s = db()->prepare('SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0');
        $s->execute([$userId]);
        return (int)$s->fetchColumn();
    }

    public static function markRead(int $id, int $userId): void
    {
        db()->prepare('UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?')
            ->execute([$id, $userId]);
    }

    public static function markAllRead(int $userId): void
    {
        db()->prepare('UPDATE notifications SET is_read = 1 WHERE user_id = ?')->execute([$userId]);
    }
}