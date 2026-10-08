<?php
/**
 * App\Controllers\DashboardController
 * Role-specific dashboards.
 */
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Session;
use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Birthday;
use App\Models\Leave;
use App\Models\Notification;
use App\Models\Payroll;
use App\Models\User;

class DashboardController extends BaseController
{
    public function index(): void
    {
        $this->requireAuth();
        $role = Session::role();
        $user = User::find(Session::userId());

        // Shared: today's birthdays + upcoming.
        $todayBirthdays = Birthday::today();

        if ($role === 'super_admin') {
            $this->renderSuperAdmin($user);
        } elseif ($role === 'boss') {
            $this->renderBoss($user);
        } elseif ($role === 'hr') {
            $this->renderHr($user);
        } else {
            $this->renderEmployee($user);
        }
    }

    private function renderSuperAdmin(array $user): void
    {
        $stats = [
            'super_admins' => User::countByRole('super_admin'),
            'bosses' => User::countByRole('boss'),
            'hr' => User::countByRole('hr'),
            'employees' => User::countByRole('employee'),
            'total' => User::totalActive(),
        ];
        $logs = db()->query('SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT 15')->fetchAll();
        $this->view('dashboard/super', compact('user', 'stats', 'logs'), 'layouts/main');
    }

    private function renderBoss(array $user): void
    {
        $totalEmployees = (int)User::countByRole('employee');
        $active = User::totalActive();
        $pendingLeaves = leavePendingCount();
        $todayBirthdays = Birthday::today();
        $upcoming = Birthday::upcoming(7);
        $monthAtt = db()->query(
            "SELECT COUNT(*) AS present,
             SUM(status='late') AS late FROM attendance WHERE MONTH(date)=MONTH(CURDATE()) AND YEAR(date)=YEAR(CURDATE())"
        )->fetch();
        $monthPay = db()->query(
            'SELECT SUM(net_salary) AS total, COUNT(*) AS paid FROM payroll
             WHERE MONTH(generated_at)=MONTH(CURDATE()) AND YEAR(generated_at)=YEAR(CURDATE()) AND status="paid"'
        )->fetch();
        // Leave trend (last 6 months)
        $trend = db()->query(
            "SELECT DATE_FORMAT(created_at,'%b') AS month, COUNT(*) AS total FROM leaves
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) GROUP BY DATE_FORMAT(created_at,'%Y-%m') ORDER BY 1"
        )->fetchAll();
        $announcements = Announcement::visibleFor($user['role']);
        $this->view('dashboard/boss', compact('user', 'totalEmployees', 'active', 'pendingLeaves',
            'todayBirthdays', 'upcoming', 'monthAtt', 'monthPay', 'trend', 'announcements'), 'layouts/main');
    }

    private function renderHr(array $user): void
    {
        $pendingLeaves = \App\Models\Leave::pending();
        $employeeCount = (int)User::countByRole('employee');
        $todayBirthdays = Birthday::today();
        $newJoiners = db()->query(
            "SELECT name, employee_id, designation, joining_date FROM users
             WHERE joining_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) AND role='employee' ORDER BY joining_date DESC"
        )->fetchAll();
        $announcements = Announcement::visibleFor('hr');
        $this->view('dashboard/hr', compact('user', 'pendingLeaves', 'employeeCount',
            'todayBirthdays', 'newJoiners', 'announcements'), 'layouts/main');
    }

    private function renderEmployee(array $user): void
    {
        $balance = Leave::balance($user['id']);
        $myLeaves = Leave::forUser($user['id'], 5);
        $att = Attendance::monthlySummary($user['id'], (int)date('n'), (int)date('Y'));
        $todayBirthdays = Birthday::today();
        $yearRemainingHR = $sumHR = 0;
        $payroll = Payroll::forUser($user['id']);
        $announcements = Announcement::visibleFor('employee');
        $this->view('dashboard/employee', compact('user', 'balance', 'myLeaves', 'att',
            'todayBirthdays', 'payroll', 'announcements'), 'layouts/main');
    }
}