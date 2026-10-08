<?php
/**
 * App\Models\Leave
 * Leave requests + balance + day calculation.
 */
namespace App\Models;

class Leave
{
    /** Count working days between two dates (excludes weekends + holidays). */
    public static function calcDays(string $from, string $to): int
    {
        $workingDays = array_filter(array_map('trim', explode(',', setting('working_days', 'Mon,Tue,Wed,Thu,Fri'))));
        $days = 0;
        $current = strtotime($from);
        $end = strtotime($to);
        $holidays = [];
        foreach (db()->query('SELECT date FROM holidays')->fetchAll() as $h) {
            $holidays[$h['date']] = true;
        }
        for (; $current <= $end; $current = strtotime('+1 day', $current)) {
            $day = date('D', $current);
            $date = date('Y-m-d', $current);
            if (!in_array($day, $workingDays, true) || isset($holidays[$date])) {
                continue;
            }
            $days++;
        }
        return $days;
    }

    /** Get balance for a user/year, auto-init if missing. */
    public static function balance(int $userId, int $year = 0): array
    {
        $year = $year ?: (int)date('Y');
        ensure_leave_balance($userId, $year);
        $s = db()->prepare('SELECT * FROM leave_balance WHERE user_id = ? AND year = ?');
        $s->execute([$userId, $year]);
        $b = $s->fetch() ?: [];
        return [
            'year' => $year,
            'sick'   => ['total' => (int)($b['sick_total'] ?? DEFAULT_SICK),   'used' => (int)($b['sick_used'] ?? 0)],
            'annual' => ['total' => (int)($b['annual_total'] ?? DEFAULT_ANNUAL), 'used' => (int)($b['annual_used'] ?? 0)],
            'casual' => ['total' => (int)($b['casual_total'] ?? DEFAULT_CASUAL), 'used' => (int)($b['casual_used'] ?? 0)],
        ];
    }

    /** Remaining days for a given leave type. */
    public static function remaining(int $userId, string $type, int $year = 0): int
    {
        $b = self::balance($userId, $year);
        return $b[$type]['total'] - $b[$type]['used'];
    }

    public static function create(int $userId, array $data, ?string $attachmentPath = null): int
    {
        db()->prepare(
            'INSERT INTO leaves (user_id, type, from_date, to_date, days, reason, attachment, status)
             VALUES (?,?,?,?,?,?,?,?)'
        )->execute([
            $userId, $data['type'], $data['from_date'], $data['to_date'], (float)$data['days'],
            $data['reason'] ?? null, $attachmentPath, 'pending',
        ]);
        return (int)db()->lastInsertId();
    }

    public static function find(int $id): ?array
    {
        $s = db()->prepare('SELECT l.*, u.name, u.employee_id, u.department_id FROM leaves l
                            JOIN users u ON u.id = l.user_id WHERE l.id = ?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public static function pending(): array
    {
        return db()->query(
            "SELECT l.*, u.name, u.employee_id, d.name AS department_name
             FROM leaves l JOIN users u ON u.id = l.user_id
             LEFT JOIN departments d ON d.id = u.department_id
             WHERE l.status IN ('pending','hr_approved','boss_pending')
             ORDER BY l.created_at DESC"
        )->fetchAll();
    }

    public static function forUser(int $userId, int $limit = 50): array
    {
        $s = db()->prepare('SELECT * FROM leaves WHERE user_id = ? ORDER BY created_at DESC LIMIT ?');
        $s->bindValue(1, $userId, \PDO::PARAM_INT);
        $s->bindValue(2, $limit, \PDO::PARAM_INT);
        $s->execute();
        return $s->fetchAll();
    }

    public static function teamLeaves(?string $departmentId = null): array
    {
        $sql = "SELECT l.*, u.name, u.employee_id, d.name AS department_name
                FROM leaves l JOIN users u ON u.id = l.user_id
                LEFT JOIN departments d ON d.id = u.department_id WHERE 1=1";
        $args = [];
        if ($departmentId) {
            $sql .= ' AND u.department_id = ?'; $args[] = (int)$departmentId;
        }
        $sql .= ' ORDER BY l.from_date DESC LIMIT 100';
        $s = db()->prepare($sql);
        $s->execute($args);
        return $s->fetchAll();
    }

    /** Update leave used counters when a request reaches approved. */
    public static function applyApprovalBalance(int $leaveId): void
    {
        $l = self::find($leaveId);
        if (!$l) return;
        $col = $l['type'] . '_used';
        db()->prepare("UPDATE leave_balance SET $col = $col + ? WHERE user_id = ? AND year = ?")
            ->execute([(int)$l['days'], $l['user_id'], (int)date('Y', strtotime($l['from_date']))]);
    }

    public static function revertBalance(int $leaveId): void
    {
        $l = self::find($leaveId);
        if (!$l) return;
        $col = $l['type'] . '_used';
        db()->prepare("UPDATE leave_balance SET $col = GREATEST(0, $col - ?) WHERE user_id = ? AND year = ?")
            ->execute([(int)$l['days'], $l['user_id'], (int)date('Y', strtotime($l['from_date']))]);
    }

    public static function updateStatus(int $id, string $status, ?int $approvedBy, ?string $note, string $noteCol = 'hr_note'): void
    {
        db()->prepare("UPDATE leaves SET status = ?, approved_by = ?, $noteCol = ?, reviewed_at = NOW() WHERE id = ?")
            ->execute([$status, $approvedBy, $note, $id]);
    }
}