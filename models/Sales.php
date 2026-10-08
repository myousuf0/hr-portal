<?php
/**
 * App\Models\Sales
 * Monthly sales submissions + commission for Sales staff.
 * Commission = dollar_amount * commission_rate%.
 */
namespace App\Models;

class Sales
{
    /** Configured commission percentage (default 10%). */
    public static function rate(): float
    {
        return (float)setting('sales_commission_percent', 10);
    }

    /** Insert/update a salesperson's monthly closed amount. Returns saved row. */
    public static function submit(int $userId, int $month, int $year, float $amount): array
    {
        $rate = self::rate();
        $earned = round($amount * $rate / 100, 2);
        db()->prepare(
            'INSERT INTO sales (user_id, month, year, dollar_amount, commission_rate, commission_earned)
             VALUES (?,?,?,?,?,?)
             ON DUPLICATE KEY UPDATE dollar_amount=VALUES(dollar_amount), commission_rate=VALUES(commission_rate), commission_earned=VALUES(commission_earned)'
        )->execute([$userId, $month, $year, $amount, $rate, $earned]);

        $s = db()->prepare('SELECT * FROM sales WHERE user_id = ? AND month = ? AND year = ?');
        $s->execute([$userId, $month, $year]);
        return $s->fetch() ?: [];
    }

    /** Current month record for a user (or null). */
    public static function current(int $userId, ?int $month = null, ?int $year = null): ?array
    {
        $month = $month ?: (int)date('n');
        $year = $year ?: (int)date('Y');
        $s = db()->prepare('SELECT * FROM sales WHERE user_id = ? AND month = ? AND year = ?');
        $s->execute([$userId, $month, $year]);
        return $s->fetch() ?: null;
    }

    /** A user's full submission history. */
    public static function forUser(int $userId): array
    {
        $s = db()->prepare('SELECT * FROM sales WHERE user_id = ? ORDER BY year DESC, month DESC');
        $s->execute([$userId]);
        return $s->fetchAll();
    }

    /** All submissions for a month/year, joined with user info. */
    public static function all(?int $month = null, ?int $year = null): array
    {
        $month = $month ?: (int)date('n');
        $year = $year ?: (int)date('Y');
        $s = db()->prepare(
            'SELECT s.*, u.name, u.employee_id, u.designation, u.department_id, d.name AS department_name
             FROM sales s JOIN users u ON u.id = s.user_id
             LEFT JOIN departments d ON d.id = u.department_id
             WHERE s.month = ? AND s.year = ? ORDER BY s.dollar_amount DESC'
        );
        $s->execute([$month, $year]);
        return $s->fetchAll();
    }

    /** Monthly totals for dashboards. */
    public static function totals(?int $month = null, ?int $year = null): array
    {
        $month = $month ?: (int)date('n');
        $year = $year ?: (int)date('Y');
        $s = db()->prepare(
            'SELECT COALESCE(SUM(dollar_amount),0) AS closed,
                    COALESCE(SUM(commission_earned),0) AS commission,
                    COUNT(*) AS salespeople
             FROM sales WHERE month = ? AND year = ?'
        );
        $s->execute([$month, $year]);
        return $s->fetch() ?: ['closed' => 0, 'commission' => 0, 'salespeople' => 0];
    }
}