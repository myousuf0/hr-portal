<?php
/**
 * App\Controllers\AttendanceController
 * Check-in/out (employee), mark attendance (HR), monthly reports.
 */
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Csrf;
use App\Core\Session;
use App\Helpers\Exporter;
use App\Models\Attendance;

class AttendanceController extends BaseController
{
    public function index(): void
    {
        $this->requireAuth();
        $uid = Session::userId();
        $monthStart = query('date') ?: date('Y-m');
        $ts = strtotime($monthStart . '-01');
        $month = (int)date('n', $ts);
        $year = (int)date('Y', $ts);
        $summary = Attendance::monthlySummary($uid, $month, $year);
        $records = Attendance::month($uid, $month, $year);
        $today = Attendance::today($uid);
        $holidays = holidaysInMonth($year, $month);
        $this->view('employee/attendance', compact('summary', 'records', 'today', 'month', 'year', 'monthStart', 'holidays'));
    }

    public function checkin(): void
    {
        $this->requireAuth();
        Csrf::abortIfInvalid();
        Attendance::checkIn(Session::userId(), $_SERVER['REMOTE_ADDR'] ?? '');
        $this->logAction('attendance_checkin');
        $this->json(['ok' => true]);
    }

    public function checkout(): void
    {
        $this->requireAuth();
        Csrf::abortIfInvalid();
        Attendance::checkOut(Session::userId());
        $this->logAction('attendance_checkout');
        $this->json(['ok' => true]);
    }

    /** HR: mark attendance for any employee/date. */
    public function mark(): void
    {
        $this->requireRole(['hr', 'super_admin']);
        Csrf::abortIfInvalid();
        $userId = (int)post('user_id');
        $date = post('date');
        $status = post('status');
        $remarks = post('remarks', '');
        if ($userId && $date && in_array($status, ['present', 'late', 'half_day', 'wfh', 'absent', 'leave', 'holiday'], true)) {
            Attendance::markFor($userId, $date, $status, $remarks);
            $this->logAction('attendance_marked', "user#$userId $date $status");
            $this->flash('success', 'Attendance saved for ' . date('d M Y', strtotime($date)));
        } else {
            $this->flash('danger', 'Invalid attendance data.');
        }
        redirect('attendance/overview');
    }

    /** HR: monthly attendance overview. */
    public function overview(): void
    {
        $this->requireRole(['hr', 'super_admin', 'boss']);
        $date = query('date') ?: date('Y-m');
        $month = (int)date('n', strtotime($date . '-01'));
        $year = (int)date('Y', strtotime($date . '-01'));
        $rows = db()->prepare(
            "SELECT u.id, u.name, u.employee_id, u.department_id, d.name AS department_name,
             COALESCE(SUM(a.status='present'),0) AS present,
             COALESCE(SUM(a.status='late'),0) AS late,
             COALESCE(SUM(a.status='half_day'),0) AS half_day,
             COALESCE(SUM(a.status='wfh'),0) AS wfh,
             COALESCE(SUM(a.status='absent'),0) AS absent,
             COALESCE(SUM(a.status='leave'),0) AS leave_days
             FROM users u LEFT JOIN departments d ON d.id = u.department_id
             LEFT JOIN attendance a ON a.user_id = u.id AND MONTH(a.date)=? AND YEAR(a.date)=?
             WHERE u.role = 'employee'
             GROUP BY u.id ORDER BY u.name");
        $rows->execute([$month, $year]);
        $attendance = $rows->fetchAll();
        $employees = \App\Models\User::all(['role' => 'employee', 'q' => '', 'department_id' => '', 'status' => 'all']);
        $this->view('hr/attendance_overview', compact('attendance', 'employees', 'month', 'year', 'date'));
    }

    public function export(): void
    {
        $this->requireRole(['hr', 'super_admin', 'boss']);
        $date = query('date') ?: date('Y-m');
        $month = (int)date('n', strtotime($date . '-01'));
        $year = (int)date('Y', strtotime($date . '-01'));
        $rows = db()->prepare(
            "SELECT u.name, u.employee_id, d.name AS department_name,
             COALESCE(SUM(a.status='present'),0) AS present, COALESCE(SUM(a.status='late'),0) AS late,
             COALESCE(SUM(a.status='half_day'),0) AS half_day, COALESCE(SUM(a.status='wfh'),0) AS wfh,
             COALESCE(SUM(a.status='absent'),0) AS absent
             FROM users u LEFT JOIN departments d ON d.id = u.department_id
             LEFT JOIN attendance a ON a.user_id = u.id AND MONTH(a.date)=? AND YEAR(a.date)=?
             WHERE u.role='employee' GROUP BY u.id ORDER BY u.name");
        $rows->execute([$month, $year]);
        $data = array_map(fn($r) => ['Name'=>$r['name'],'Employee ID'=>$r['employee_id'],'Department'=>$r['department_name'],
            'Present'=>$r['present'],'Late'=>$r['late'],'Half Day'=>$r['half_day'],'WFH'=>$r['wfh'],'Absent'=>$r['absent']], $rows->fetchAll());
        Exporter::csv(['Name','Employee ID','Department','Present','Late','Half Day','WFH','Absent'], $data, "attendance-$year-$month.csv");
    }
}