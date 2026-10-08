<?php $title = 'HR Dashboard'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">HR Dashboard</h4>
  <div class="d-flex gap-2">
    <a href="<?= url('employee/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-person-plus"></i> Onboard Employee</a>
    <a href="<?= url('report') ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-file-earmark-bar-graph"></i> Reports</a>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-sm-4"><div class="stat-card"><div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-people"></i></div>
    <div><div class="fs-3 fw-bold"><?= $employeeCount ?></div><small class="text-muted">Employees</small></div></div></div>
  <div class="col-sm-4"><div class="stat-card"><div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-inbox"></i></div>
    <div><div class="fs-3 fw-bold"><?= count($pendingLeaves) ?></div><small class="text-muted">Pending Leaves</small></div></div></div>
  <div class="col-sm-4"><div class="stat-card"><div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-cake2"></i></div>
    <div><div class="fs-3 fw-bold"><?= count($todayBirthdays) ?></div><small class="text-muted">Birthdays Today</small></div></div></div>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="card h-100">
      <div class="card-header fw-semibold"><i class="bi bi-inbox me-2 text-primary"></i>Pending Leave Requests</div>
      <div class="table-responsive"><table class="table data-table table-sm mb-0">
        <thead><tr><th>Employee</th><th>Type</th><th>Days</th><th>Dates</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($pendingLeaves as $l): ?>
          <tr>
            <td><?= e($l['name']) ?><br><small class="text-muted"><?= e($l['employee_id']) ?></small></td>
            <td><?= e(LEAVE_TYPES[$l['type']]) ?></td><td><?= $l['days'] ?></td>
            <td><?= e(fmt_date($l['from_date'])) ?></td>
            <td><span class="badge <?= status_badge_class($l['status']) ?>" title="<?= e(leave_status_label($l['status'])) ?>"><?= e(leave_status_label($l['status'])) ?></span></td>
            <td class="text-end text-nowrap">
              <?= view_file_if('partials/leave_actions', ['leave' => $l]) ?>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$pendingLeaves): ?><tr><td colspan="6" class="text-center text-muted py-4">All caught up! No pending requests.</td></tr><?php endif; ?>
        </tbody></table></div>
      <div class="card-footer"><a href="<?= url('leave') ?>" class="btn btn-link btn-sm">Manage all leaves</a></div>
    </div>
  </div>
  <div class="col-lg-5">
    <?= view_file_if('partials/birthday_widget', ['today' => $todayBirthdays]) ?>
    <div class="card">
      <div class="card-header fw-semibold"><i class="bi bi-person-plus me-2 text-primary"></i>New Joiners (30 days)</div>
      <div class="card-body py-2">
        <?php foreach ($newJoiners as $j): ?>
          <div class="d-flex justify-content-between py-1 border-bottom small">
            <span><strong><?= e($j['name']) ?></strong><br><span class="text-muted"><?= e($j['designation']) ?></span></span>
            <span class="text-muted"><?= e(fmt_date($j['joining_date'])) ?></span>
          </div>
        <?php endforeach; ?>
        <?php if (!$newJoiners): ?><div class="text-muted small py-2">No new joiners this month.</div><?php endif; ?>
      </div>
    </div>
  </div>
</div>