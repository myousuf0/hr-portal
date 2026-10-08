<?php
/**
 * App\Controllers\PayrollController
 * Payroll generation (HR/Super Admin), employee payslip view.
 */
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Csrf;
use App\Core\Session;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\User;

class PayrollController extends BaseController
{
    public function index(): void
    {
        $this->requireAuth();
        if (Session::role() === 'employee') {
            $payroll = Payroll::forUser(Session::userId());
            $this->view('employee/payslips', compact('payroll'));
        } else {
            $month = (int)query('month', (string)date('n'));
            $year = (int)query('year', (string)date('Y'));
            $payroll = Payroll::all($month, $year);
            $employees = User::all(['role' => 'employee', 'q' => '', 'department_id' => '', 'status' => 'all']);
            $this->view('hr/payroll', compact('payroll', 'employees', 'month', 'year'));
        }
    }

    /** Generate payroll for a single employee/month. */
    public function generate(): void
    {
        $this->requireRole(['hr', 'super_admin']);
        Csrf::abortIfInvalid();
        $userId = (int)post('user_id');
        $month = (int)post('month', (string)date('n'));
        $year = (int)post('year', (string)date('Y'));
        $row = Payroll::generate($userId, $month, $year);
        // Build payslip PDF quickly if mPDF present
        if (class_exists('\Mpdf\Mpdf')) {
            $this->buildPayslipPdf($row);
        }
        $this->logAction('payroll_generated', "user#$userId $month/$year");
        $this->flash('success', 'Payroll generated for ' . $month . '/' . $year);
        redirect('payroll?month=' . $month . '&year=' . $year);
    }

    public function markPaid(int $id): void
    {
        $this->requireRole(['hr', 'super_admin']);
        Csrf::abortIfInvalid();
        Payroll::markPaid($id);
        $this->flash('success', 'Marked as paid.');
        redirect('payroll');
    }

    /** Employee payslip view. */
    public function payslip(int $id): void
    {
        $this->requireAuth();
        $s = db()->prepare('SELECT p.*, u.name, u.employee_id, u.designation, u.department_id, d.name AS department_name FROM payroll p
                            JOIN users u ON u.id=p.user_id LEFT JOIN departments d ON d.id=u.department_id WHERE p.id=?');
        $s->execute([$id]);
        $row = $s->fetch();
        if (!$row) { $this->flash('danger', 'Payslip not found.'); redirect('payroll'); }
        if (Session::role() === 'employee' && (int)$row['user_id'] !== (int)Session::userId()) {
            redirect('forbidden');
        }
        $this->view('employee/payslip', compact('row'));
    }

    private function buildPayslipPdf(array $row): void
    {
        try {
            $mpdf = new \Mpdf\Mpdf();
            $mpdf->WriteHTML($this->payslipHtml($row));
            $dir = UPLOAD_PATH . '/payslips';
            if (!is_dir($dir)) @mkdir($dir, 0775, true);
            $file = "payslip-" . $row['user_id'] . "-" . $row['year'] . "-" . str_pad((string)$row['month'], 2, '0', STR_PAD_LEFT) . ".pdf";
            $mpdf->Output($dir . '/' . $file, \Mpdf\Output\Destination::FILE);
            db()->prepare('DELETE FROM payslips WHERE payroll_id = ?')->execute([$row['id']]);
            db()->prepare('INSERT INTO payslips (payroll_id, file_path) VALUES (?,?)')->execute([$row['id'], $file]);
        } catch (\Throwable $e) {
            error_log('Payslip PDF: ' . $e->getMessage());
        }
    }

    private function payslipHtml(array $r): string
    {
        return '<h2>' . htmlspecialchars(setting('company_name', 'HR Portal')) . ' - Payslip</h2>'
            . '<p>Employee: ' . htmlspecialchars($r['name']) . ' (' . htmlspecialchars($r['employee_id']) . ')</p>'
            . '<p>Month: ' . $r['month'] . '/' . $r['year'] . ' • Department: ' . htmlspecialchars($r['department_name'] ?? '') . '</p>'
            . '<table border="1" cellpadding="6" style="border-collapse:collapse"><tr><td>Basic</td><td>' . $r['basic'] . '</td></tr>'
            . '<tr><td>Allowances</td><td>' . $r['allowances'] . '</td></tr>'
            . '<tr><td>Deductions</td><td>' . $r['deductions'] . '</td></tr>'
            . '<tr><td><b>Net Salary</b></td><td><b>' . $r['net_salary'] . '</b></td></tr></table>';
    }
}