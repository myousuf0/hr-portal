<?php
/**
 * App\Controllers\ReportController
 * Reports: employees, leaves, attendance, birthdays, payroll. Export CSV/PDF.
 */
namespace App\Controllers;

use App\Core\BaseController;
use App\Helpers\Exporter;
use App\Models\Birthday;
use App\Models\Payroll;
use App\Models\User;

class ReportController extends BaseController
{
    private const ALLOWED = ['employees', 'leaves', 'attendance', 'birthdays', 'payroll'];

    public function index(): void
    {
        $this->requireRole(['hr', 'boss', 'super_admin']);
        $type = query('type', 'employees');
        if (!in_array($type, self::ALLOWED, true)) {
            $type = 'employees';
        }
        $data = $this->fetchData($type);
        $params = $data['params'] ?? [];
        $this->view('hr/report', ['type' => $type, 'title' => $data['title'], 'headers' => $data['headers'], 'rows' => $data['rows'], 'params' => $params]);
    }

    public function export(): void
    {
        $this->requireRole(['hr', 'boss', 'super_admin']);
        $type = query('type', 'employees');
        if (!in_array($type, self::ALLOWED, true)) {
            redirect('report');
        }
        $format = query('format', 'csv');
        $data = $this->fetchData($type);
        if ($format === 'pdf') {
            Exporter::pdf($data['title'], $data['headers'], $data['rows'], $type . '-' . date('Ymd') . '.pdf');
        }
        Exporter::csv($data['headers'], $data['rows'], $type . '-' . date('Ymd') . '.csv');
    }

    private function fetchData(string $type): array
    {
        return match ($type) {
            'employees' => $this->employeeReport(),
            'leaves'    => $this->leaveReport(),
            'attendance'=> $this->attendanceReport(),
            'birthdays' => $this->birthdayReport(),
            'payroll'   => $this->payrollReport(),
            default     => $this->employeeReport(),
        };
    }

    private function employeeReport(): array
    {
        $employees = User::all(['q' => '', 'role' => 'employee', 'department_id' => '', 'status' => 'all']);
        $rows = array_map(static fn($e) => [
            'Employee ID' => $e['employee_id'], 'Name' => $e['name'], 'Email' => $e['email'],
            'Department' => $e['department_name'], 'Designation' => $e['designation'],
            'Joining' => $e['joining_date'], 'Status' => $e['status'], 'Salary' => $e['salary'],
        ], $employees);
        return ['title' => 'Employee Report', 'headers' => ['Employee ID', 'Name', 'Email', 'Department', 'Designation', 'Joining', 'Status', 'Salary'], 'rows' => $rows];
    }

    private function leaveReport(): array
    {
        $status = query('status', 'approved');
        $rows = db()->query($sql = "SELECT u.name, u.employee_id, d.name AS department_name, l.type, l.from_date, l.to_date, l.days, l.status
                FROM leaves l JOIN users u ON u.id=l.user_id LEFT JOIN departments d ON d.id=u.department_id WHERE 1=1")->fetchAll();
        return ['title' => 'Leave Report', 'headers' => ['Name', 'Employee ID', 'Department', 'Type', 'From', 'To', 'Days', 'Status'], 'rows' => $rows];
    }

    private function attendanceReport(): array
    {
        $month = query('month', (string)date('n'));
        $year = query('year', (string)date('Y'));
        $rows = db()->prepare(
            "SELECT u.name, u.employee_id, d.name AS department_name,
             COALESCE(SUM(a.status='present'),0) present, COALESCE(SUM(a.status='late'),0) late,
             COALESCE(SUM(a.status='wfh'),0) wfh, COALESCE(SUM(a.status='absent'),0) absent
             FROM users u LEFT JOIN departments d ON d.id=u.department_id
             LEFT JOIN attendance a ON a.user_id=u.id AND MONTH(a.date)=? AND YEAR(a.date)=?
             WHERE u.role='employee' GROUP BY u.id ORDER BY u.name"
        );
        $rows->execute([$month, $year]);
        $data = $rows->fetchAll();
        return ['title' => "Attendance Report ($month/$year)", 'headers' => ['Name', 'Employee ID', 'Department', 'Present', 'Late', 'WFH', 'Absent'], 'rows' => $data];
    }

    private function birthdayReport(): array
    {
        $month = (int)query('month', (string)date('n'));
        $people = Birthday::byMonth($month);
        $rows = array_map(static fn($p) => [
            'Name' => $p['name'], 'Department' => $p['department_name'], 'Designation' => $p['designation'],
            'DOB' => date('d M', strtotime($p['dob'])), 'In ' . (int)date('Y') . ' turns' => (int)date('Y') - (int)substr($p['dob'], 0, 4),
        ], $people);
        return ['title' => "Birthday Report - Month $month", 'headers' => ['Name', 'Department', 'Designation', 'DOB', 'Age this year'], 'rows' => $rows];
    }

    private function payrollReport(): array
    {
        $month = (int)query('month', (string)date('n'));
        $year = (int)query('year', (string)date('Y'));
        $rows = Payroll::all($month, $year);
        $data = array_map(static fn($r) => [
            'Name' => $r['name'], 'Employee ID' => $r['employee_id'], 'Department' => $r['department_name'],
            'Basic' => $r['basic'], 'Allowances' => $r['allowances'], 'Deductions' => $r['deductions'],
            'Net' => $r['net_salary'], 'Status' => $r['status'],
        ], $rows);
        return ['title' => "Payroll Report ($month/$year)", 'headers' => ['Name', 'Employee ID', 'Department', 'Basic', 'Allowances', 'Deductions', 'Net', 'Status'], 'rows' => $data];
    }
}