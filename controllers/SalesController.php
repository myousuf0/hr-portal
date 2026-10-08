<?php
/**
 * App\Controllers\SalesController
 * Sales/commission: sales employees submit monthly closed $ (dropdown choices),
 * Boss & HR view the summary.
 */
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Csrf;
use App\Core\Session;
use App\Models\Sales;
use App\Models\User;

class SalesController extends BaseController
{
    public function index(): void
    {
        $this->requireAuth();
        if (Session::role() === 'employee') {
            $user = User::find(Session::userId());
            $month = (int)query('month', (string)date('n'));
            $year = (int)query('year', (string)date('Y'));
            $current = Sales::current($user['id'], $month, $year);
            $history = Sales::forUser($user['id']);
            $rate = Sales::rate();
            $this->view('employee/sales', compact('user', 'current', 'history', 'month', 'year', 'rate'));
        } else {
            $month = (int)query('month', (string)date('n'));
            $year = (int)query('year', (string)date('Y'));
            $rows = Sales::all($month, $year);
            $totals = Sales::totals($month, $year);
            $this->view('hr/sales_summary', compact('rows', 'totals', 'month', 'year'));
        }
    }

    public function store(): void
    {
        $this->requireRole(['employee']);
        Csrf::abortIfInvalid();
        $user = User::find(Session::userId());
        if (!is_sales_user($user)) {
            $this->flash('danger', 'Only Sales staff can submit sales figures.');
            redirect('sales');
        }
        $month = (int)post('month', (string)date('n'));
        $year = (int)post('year', (string)date('Y'));
        $amount = max(0.0, (float)post('amount', '0'));
        $row = Sales::submit($user['id'], $month, $year, $amount);
        $this->logAction('sales_submitted', sprintf("user#%d %02d/%d $%.2f", $user['id'], $month, $year, $amount));
        $this->flash('success', 'Sales of $' . number_format($row['dollar_amount'], 2)
            . ' recorded for ' . $month . '/' . $year
            . ' — commission ('. $row['commission_rate'] . '%): $' . number_format($row['commission_earned'], 2) . '.');
        redirect('sales?month=' . $month . '&year=' . $year);
    }

    /** Dropdown amount options shared by the view. */
    public static function amountOptions(): array
    {
        return [0, 500, 1000, 1500, 2000, 2500, 3000, 4000, 5000, 7500, 10000, 15000, 20000];
    }
}