<?php
/**
 * App\Models\Document
 */
namespace App\Models;

class Document
{
    public static function create(int $userId, string $type, string $path, string $fileName): int
    {
        db()->prepare('INSERT INTO documents (user_id, type, file_path, file_name) VALUES (?,?,?,?)')
            ->execute([$userId, $type, $path, $fileName]);
        return (int)db()->lastInsertId();
    }

    public static function forUser(int $userId): array
    {
        $s = db()->prepare('SELECT * FROM documents WHERE user_id = ? ORDER BY uploaded_at DESC');
        $s->execute([$userId]);
        return $s->fetchAll();
    }

    public static function all(): array
    {
        return db()->query('SELECT d.*, u.name, u.employee_id FROM documents d
                            JOIN users u ON u.id = d.user_id ORDER BY d.uploaded_at DESC')
            ->fetchAll();
    }

    public static function delete(int $id): void
    {
        db()->prepare('DELETE FROM documents WHERE id = ?')->execute([$id]);
    }

    public static function verify(int $id): void
    {
        db()->prepare('UPDATE documents SET verified = 1, verified_by = ? WHERE id = ?')
            ->execute([\App\Core\Session::userId(), $id]);
    }
}