<?php
/**
 * App\Models\Announcement
 */
namespace App\Models;

class Announcement
{
    public static function create(array $data, ?string $attachment = null): int
    {
        db()->prepare(
            'INSERT INTO announcements (title, body, posted_by, target_role, department_id, attachment)
             VALUES (?,?,?,?,?,?)'
        )->execute([
            $data['title'], $data['body'], \App\Core\Session::userId(),
            $data['target_role'] ?? 'all', $data['department_id'] ?: null, $attachment,
        ]);
        return (int)db()->lastInsertId();
    }

    public static function visibleFor(?string $role = null, ?int $departmentId = null): array
    {
        $sql = "SELECT a.*, u.name AS author_name FROM announcements a
                JOIN users u ON u.id = a.posted_by WHERE 1=1";
        $args = [];
        if ($role && $role !== 'all') {
            $sql .= ' AND (a.target_role = ? OR a.target_role = "all")'; $args[] = $role;
        }
        $sql .= ' ORDER BY a.created_at DESC LIMIT 50';
        $s = db()->prepare($sql);
        $s->execute($args);
        return $s->fetchAll();
    }

    public static function all(): array
    {
        return db()->query('SELECT a.*, u.name AS author_name FROM announcements a
                            JOIN users u ON u.id = a.posted_by ORDER BY a.created_at DESC')
            ->fetchAll();
    }

    public static function delete(int $id): void
    {
        db()->prepare('DELETE FROM announcements WHERE id = ?')->execute([$id]);
    }
}