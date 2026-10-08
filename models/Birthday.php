<?php
/**
 * App\Models\Birthday
 * Birthday queries.
 */
namespace App\Models;

class Birthday
{
    /** Birthdays today (any year). */
    public static function today(): array
    {
        return db()->query(
            "SELECT u.*, d.name AS department_name FROM users u
             LEFT JOIN departments d ON d.id = u.department_id
             WHERE MONTH(dob) = MONTH(CURDATE()) AND DAY(dob) = DAY(CURDATE())
               AND u.status IN ('Active','Probation')
             ORDER BY u.name"
        )->fetchAll();
    }

    /** Birthdays in the next $days days (excludes today). */
    public static function upcoming(int $days = 7): array
    {
        $s = db()->prepare(
            "SELECT u.*, d.name AS department_name FROM users u
             LEFT JOIN departments d ON d.id = u.department_id
             WHERE DOB BETWEEN CURDATE() + INTERVAL 1 DAY AND CURDATE() + INTERVAL ? DAY
               AND u.status IN ('Active','Probation')
             ORDER BY MONTH(dob), DAY(dob)"
        );
        $s->bindValue(1, $days, \PDO::PARAM_INT);
        $s->execute();
        return $s->fetchAll();
    }

    /** Birthdays in a specific month (for calendar). */
    public static function byMonth(int $month): array
    {
        $s = db()->prepare(
            "SELECT u.*, d.name AS department_name FROM users u
             LEFT JOIN departments d ON d.id = u.department_id
             WHERE MONTH(u.dob) = ? AND u.status IN ('Active','Probation')
             ORDER BY DAY(u.dob)"
        );
        $s->execute([$month]);
        return $s->fetchAll();
    }
}