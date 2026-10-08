<?php
/**
 * App\Models\Attendance
 */
namespace App\Models;

class Attendance
{
    public static function today(int $userId): ?array
    {
        $s = db()->prepare('SELECT * FROM attendance WHERE user_id = ? AND date = CURDATE()');
        $s->execute([$userId]);
        return $s->fetch() ?: null;
    }

    public static function checkIn(int $userId, string $ip): void
    {
        if (self::today($userId)) return;
        $start = setting('work_start', '09:00');
        $lateSeconds = (int)setting('lateness_threshold_minutes', 15) * 60;
        $status = 'present';
        if (time() > strtotime($start) + $lateSeconds) {
            $status = 'late';
        }
        db()->prepare('INSERT INTO attendance (user_id, date, check_in, status, ip_address) VALUES (?, CURDATE(), ?, ?, ?)')
            ->execute([$userId, date('H:i:s'), $status, $ip]);
    }

    public static function checkOut(int $userId): void
    {
        $today = self::today($userId);
        if ($today && !$today['check_out']) {
            db()->prepare('UPDATE attendance SET check_out = ? WHERE id = ?')
                ->execute([date('H:i:s'), $today['id']]);
        }
    }

    public static function month(int $userId, int $month, int $year): array
    {
        $s = db()->prepare('SELECT * FROM attendance WHERE user_id = ? AND MONTH(date) = ? AND YEAR(date) = ? ORDER BY date');
        $s->execute([$userId, $month, $year]);
        return $s->fetchAll();
    }

    public static function monthlySummary(int $userId, int $month, int $year): array
    {
        $rows = self::month($userId, $month, $year);
        return [
            'present' => count(array_filter($rows, fn($r) => $r['status'] === 'present')),
            'late'    => count(array_filter($rows, fn($r) => $r['status'] === 'late')),
            'half_day'=> count(array_filter($rows, fn($r) => $r['status'] === 'half_day')),
            'wfh'     => count(array_filter($rows, fn($r) => $r['status'] === 'wfh')),
            'leave'   => count(array_filter($rows, fn($r) => $r['status'] === 'leave')),
            'total'   => count($rows),
        ];
    }

    public static function markFor(int $userId, string $date, string $status, string $remarks = ''): void
    {
        // Upsert
        db()->prepare(
            'INSERT INTO attendance (user_id, date, status, remarks, marked_by)
             VALUES (?,?,?,?,?)
             ON DUPLICATE KEY UPDATE status = VALUES(status), remarks = VALUES(remarks), marked_by = VALUES(marked_by)'
        )->execute([$userId, $date, $status, $remarks, \App\Core\Session::userId()]);
    }
}