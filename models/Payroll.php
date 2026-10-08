<?php
/**
 * App\Models\Payroll
 */
namespace App\Models;

class Payroll
{
    public static function generate(int $userId, int $month, int $year): array
    {
        $user = User::find($userId);
        $salary = (float)($user['salary'] ?? 0);
        $basic = round($salary * 0.7, 2);
        $allowances = round($salary * 0.25, 2);
        $deductions = round($salary * 0.05, 2);
        $net = round($basic + $allowances - $deductions, 2);

        // Upsert
        db()->prepare(
            'INSERT INTO payroll (user_id, month, year, basic, allowances, deductions, net_salary)
             VALUES (?,?,?,?,?,?,?)
             ON DUPLICATE KEY UPDATE basic=VALUES(basic), allowances=VALUES(allowances),
             deductions=VALUES(deductions), net_salary=VALUES(net_salary)'
        )->execute([$userId, $month, $year, $basic, $allowances, $deductions, $net]);

        $s = db()->prepare('SELECT * FROM payroll WHERE user_id = ? AND month = ? AND year = ?');
        $s->execute([$userId, $month, $year]);
        return $s->fetch() ?: [];
    }

    public static function markPaid(int $id): void
    {
        db()->prepare("UPDATE payroll SET status = 'paid' WHERE id = ?")->execute([$id]);
    }

    public static function forUser(int $userId): array
    {
        $s = db()->prepare('SELECT * FROM payroll WHERE user_id = ? ORDER BY year DESC, month DESC');
        $s->execute([$userId]);
        return $s->fetchAll();
    }

    public static function all(?int $month = null, ?int $year = null): array
    {
        $sql = 'SELECT p.*, u.name, u.employee_id, u.department_id, d.name AS department_name
                FROM payroll p JOIN users u ON u.id = p.user_id
                LEFT JOIN departments d ON d.id = u.department_id WHERE 1=1';
        $args = [];
        if ($month) { $sql .= ' AND p.month = ?'; $args[] = (int)$month; }
        if ($year)  { $sql .= ' AND p.year = ?';  $args[] = (int)$year; }
        $sql .= ' ORDER BY p.year DESC, p.month DESC';
        $s = db()->prepare($sql);
        $s->execute($args);
        return $s->fetchAll();
    }

    public static function monthlyTotals(): array
    {
        return db()->query(
            'SELECT p.month, p.year, SUM(p.net_salary) AS total FROM payroll p GROUP BY p.year, p.month
             ORDER BY p.year DESC, p.month DESC LIMIT 12'
        )->fetchAll();
    }
}