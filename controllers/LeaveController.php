<?php
/**
 * App\Controllers\LeaveController
 * Leave apply, list, approval workflow (Employee → HR → Boss if >3 days).
 */
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Csrf;
use App\Core\Session;
use App\Models\Leave;
use App\Models\Notification;
use App\Models\User;

class LeaveController extends BaseController
{
    public function index(): void
    {
        $this->requireAuth();
        if (Session::role() === 'employee') {
            $balance = Leave::balance(Session::userId());
            $myLeaves = Leave::forUser(Session::userId());
            $this->view('employee/leaves', compact('balance', 'myLeaves'));
        } else {
            $leaves = Leave::pending();
            $team = Leave::teamLeaves();
            $departments = db()->query('SELECT * FROM departments ORDER BY name')->fetchAll();
            $this->view('hr/leave_requests', compact('leaves', 'team', 'departments'));
        }
    }

    public function team(): void
    {
        $this->requireRole(['hr', 'boss', 'super_admin']);
        $team = Leave::teamLeaves(query('department_id'));
        $departments = db()->query('SELECT * FROM departments ORDER BY name')->fetchAll();
        $this->view('hr/leave_team', compact('team', 'departments'));
    }

    public function create(): void
    {
        $this->requireRole(['employee']);
        $balance = Leave::balance(Session::userId());
        $this->view('employee/leave_apply', compact('balance'));
    }

    public function store(): void
    {
        $this->requireRole(['employee']);
        Csrf::abortIfInvalid();
        $type = post('type');
        $from = post('from_date');
        $to = post('to_date');
        $reason = trim(post('reason'));

        if (!in_array($type, ['sick', 'annual', 'casual'], true)) {
            $this->flash('danger', 'Invalid leave type.'); redirect('leave/create');
        }
        if (!$from || !$to || strtotime($to) < strtotime($from)) {
            $this->flash('danger', 'Invalid date range.'); redirect('leave/create');
        }
        $days = Leave::calcDays($from, $to);
        if ($days <= 0) {
            $this->flash('warning', 'Selected dates contain no working days.'); redirect('leave/create');
        }
        if ($days > Leave::remaining(Session::userId(), $type)) {
            $this->flash('danger', 'Insufficient balance for ' . LEAVE_TYPES[$type] . " (need $days)."); redirect('leave/create');
        }
        $attachment = null;
        if ($type === 'sick' && !empty($_FILES['attachment']['size'])) {
            try {
                $attachment = store_upload($_FILES['attachment'], 'documents', ['pdf', 'jpg', 'jpeg', 'png'], 10);
            } catch (\RuntimeException $ex) {
                $this->flash('danger', $ex->getMessage()); redirect('leave/create');
            }
        }
        $id = Leave::create(Session::userId(), [
            'type' => $type, 'from_date' => $from, 'to_date' => $to, 'days' => $days, 'reason' => $reason,
        ], $attachment);

        $me = User::find(Session::userId());
        foreach (User::all(['role' => 'hr']) as $hr) {
            Notification::notify($hr['id'], 'New leave request', $me['name'] . " applied $days day(s) " . LEAVE_TYPES[$type]);
        }
        $this->logAction('leave_applied', "#$id");
        $this->flash('success', 'Leave request submitted (' . $days . ' working day(s)). Awaiting HR approval.');
        redirect('leave');
    }

    public function cancel(int $id): void
    {
        $this->requireRole(['employee']);
        Csrf::abortIfInvalid();
        $leave = Leave::find($id);
        if ($leave && (int)$leave['user_id'] === (int)Session::userId()
            && in_array($leave['status'], ['pending', 'hr_approved', 'boss_pending'], true)) {
            Leave::updateStatus($id, 'cancelled', Session::userId(), 'Withdrawn by employee', 'hr_note');
            $this->logAction('leave_cancelled', "#$id");
            $this->flash('success', 'Leave request withdrawn.');
        } else {
            $this->flash('danger', 'Unable to cancel this request.');
        }
        redirect('leave');
    }

    /** AJAX: working-day calculation for the leave form. */
    public function days(): void
    {
        $this->requireRole(['employee']);
        $this->json(['days' => Leave::calcDays(query('from', date('Y-m-d')), query('to', date('Y-m-d')))]);
    }

    public function decide(int $id, string $action): void
    {
        $this->requireRole(['hr', 'boss', 'super_admin']);
        Csrf::abortIfInvalid();
        $role = Session::role();
        $leave = Leave::find($id);
        if (!$leave) { $this->flash('danger', 'Leave not found.'); redirect('leave'); }

        $note = trim(post('note', ''));

        if ($action === 'approve') {
            $days = (int)$leave['days'];
            if ($role === 'boss' || $role === 'super_admin') {
                if ($days > LEAVE_BOSS_THRESHOLD || $leave['status'] === 'hr_approved') {
                    Leave::updateStatus($id, 'approved', Session::userId(), $note, 'boss_note');
                    Leave::applyApprovalBalance($id);
                    $this->notifyUser($leave, 'approved');
                    $this->logAction('leave_approved_boss', "#$id");
                } else {
                    $this->flash('warning', 'This leave (' . $days . 'd) is within the HR-only threshold.');
                }
            } elseif ($days > LEAVE_BOSS_THRESHOLD) {
                Leave::updateStatus($id, 'hr_approved', Session::userId(), $note);
                $this->notifyBoss($leave);
                $this->flash('success', 'Approved by HR → sent to Boss (>' . LEAVE_BOSS_THRESHOLD . ' days).');
            } else {
                Leave::updateStatus($id, 'approved', Session::userId(), $note);
                Leave::applyApprovalBalance($id);
                $this->notifyUser($leave, 'approved');
                $this->logAction('leave_approved_hr', "#$id");
                $this->flash('success', 'Leave approved.');
            }
        } elseif ($action === 'reject') {
            $noteCol = ($role === 'boss' || $role === 'super_admin') ? 'boss_note' : 'hr_note';
            Leave::updateStatus($id, 'rejected', Session::userId(), $note, $noteCol);
            $this->notifyUser($leave, 'rejected' . ($note ? ": $note" : ''));
            $this->logAction('leave_rejected', "#$id");
            $this->flash('success', 'Leave rejected.');
        }
        redirect('leave');
    }

    private function notifyUser(array $leave, string $result): void
    {
        $verb = strtok($result, ':');
        Notification::notify($leave['user_id'], 'Leave ' . $verb,
            'Your ' . LEAVE_TYPES[$leave['type']] . " leave ({$leave['days']} day/s) was $result.");
        $user = User::find($leave['user_id']);
        if ($user) {
            \App\Helpers\Mail::send($user['email'], 'Leave ' . $verb,
                '<p>Your ' . LEAVE_TYPES[$leave['type']] . " leave from {$leave['from_date']} to {$leave['to_date']} " .
                "was <b>$verb</b>.</p><p>$result</p>");
        }
    }

    private function notifyBoss(array $leave): void
    {
        foreach (User::all(['role' => 'boss']) as $boss) {
            Notification::notify($boss['id'], 'Boss approval required',
                $leave['name'] . " ('{$leave['employee_id']}') requested {$leave['days']} days " . LEAVE_TYPES[$leave['type']]);
        }
    }
}