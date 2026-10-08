<?php $title = 'Leave Requests'; $role = \App\Core\Session::role(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Leave Management</h4>
  <a href="<?= url('leave/team') ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-calendar-week"></i> Team Calendar</a>
</div>

<div class="card">
  <div class="card-header fw-semibold">
    <i class="bi bi-inbox me-2 text-primary"></i>Requests Awaiting Decision
    <?php if ($role === 'hr'): ?><span class="text-muted small ms-2">(Leaves &gt; <?= LEAVE_BOSS_THRESHOLD ?>d go to Boss after HR approval)</span><?php endif; ?>
  </div>
  <div class="table-responsive"><table class="table data-table align-middle mb-0">
    <thead><tr><th>Employee</th><th>Type</th><th>Dates</th><th>Days</th><th>Reason</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($leaves as $l): ?>
      <tr>
        <td><?= e($l['name']) ?><br><small class="text-muted"><?= e($l['employee_id']) ?></small></td>
        <td><?= e(LEAVE_TYPES[$l['type']]) ?></td>
        <td><?= e(fmt_date($l['from_date'])) ?> → <?= e(fmt_date($l['to_date'])) ?></td>
        <td><?= $l['days'] ?></td>
        <td class="text-muted small"><?= e(mb_strimwidth($l['reason'] ?? '', 0, 50, '…')) ?>
          <?php if ($l['attachment']): ?><a href="<?= url('document/download') . '?f=' . urlencode($l['attachment']) ?>"><i class="bi bi-paperclip"></i></a><?php endif; ?></td>
        <td><span class="badge <?= status_badge_class($l['status']) ?>" title="<?= e(leave_status_label($l['status'])) ?>"><?= e(leave_status_label($l['status'])) ?></span></td>
        <td class="text-nowrap">
          <?= view_file_if('partials/leave_actions', ['leave' => $l]) ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$leaves): ?><tr><td colspan="7"><div class="empty-state"><i class="bi bi-inbox"></i>No pending leave requests.</div></td></tr><?php endif; ?>
    </tbody></table></div>
</div>

<div class="card mt-4">
  <div class="card-header fw-semibold"><i class="bi bi-list-ul me-2 text-primary"></i>All Team Leaves</div>
  <div class="table-responsive"><table class="table table-sm data-table mb-0">
    <thead><tr><th>Employee</th><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($team as $l): ?>
      <tr><td><?= e($l['name']) ?></td><td><?= e(LEAVE_TYPES[$l['type']]) ?></td>
          <td><?= e(fmt_date($l['from_date'])) ?></td><td><?= e(fmt_date($l['to_date'])) ?></td>
          <td><?= $l['days'] ?></td>
          <td><span class="badge <?= status_badge_class($l['status']) ?>"><?= e(humanize($l['status'])) ?></span></td></tr>
    <?php endforeach; ?>
    <?php if (!$team): ?><tr><td colspan="6" class="text-center text-muted py-3">No team leaves.</td></tr><?php endif; ?>
    </tbody></table></div>
</div>