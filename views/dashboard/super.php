<?php $title = 'System Dashboard'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">System Administration</h4>
  <div class="d-flex gap-2">
    <a href="<?= url('setting?tab=accounts') ?>" class="btn btn-primary btn-sm"><i class="bi bi-person-plus"></i> Create Staff</a>
    <a href="<?= url('report') ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-graph-up"></i> Reports</a>
  </div>
</div>

<div class="row g-3 mb-3">
  <?php $cards = [['Total Users', $stats['total'], 'bi-people', 'primary'],
    ['Super Admins', $stats['super_admins'], 'bi-shield-lock', 'dark'],
    ['Bosses', $stats['bosses'], 'bi-briefcase', 'primary'],
    ['HR Staff', $stats['hr'], 'bi-person-badge', 'success'],
    ['Employees', $stats['employees'], 'bi-person-workspace', 'info']]; ?>
  <?php foreach ($cards as $c): ?>
  <div class="col-sm-6 col-lg"><div class="stat-card"><div class="stat-icon bg-<?= $c[3] ?> bg-opacity-10 text-<?= $c[3] ?>"><i class="bi <?= $c[2] ?>"></i></div>
    <div><div class="fs-3 fw-bold"><?= $c[1] ?></div><small class="text-muted"><?= $c[0] ?></small></div></div></div>
  <?php endforeach; ?>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header fw-semibold"><i class="bi bi-journal-text me-2 text-primary"></i>Recent Activity Logs</div>
      <div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>User</th><th>Action</th><th>Detail</th><th>IP</th><th>When</th></tr></thead>
      <tbody>
        <?php foreach ($logs as $log): ?>
        <tr><td><?= e($log['user_id'] ?? '—') ?></td><td><?= e(humanize($log['action'])) ?></td>
            <td class="text-muted"><?= e($log['detail'] ?? '') ?></td><td><?= e($log['ip'] ?? '') ?></td>
            <td><?= e(time_ago($log['created_at'])) ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$logs): ?><tr><td colspan="5" class="text-center text-muted py-4">No activity recorded yet.</td></tr><?php endif; ?>
      </tbody></table></div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card">
      <div class="card-header fw-semibold"><i class="bi bi-gear me-2 text-primary"></i>Quick Actions</div>
      <div class="card-body d-grid gap-2">
        <a href="<?= url('setting?tab=general') ?>" class="btn btn-outline-primary"><i class="bi bi-sliders"></i> System Settings</a>
        <a href="<?= url('setting?tab=holidays') ?>" class="btn btn-outline-primary"><i class="bi bi-calendar-event"></i> Manage Holidays</a>
        <a href="<?= url('setting?tab=departments') ?>" class="btn btn-outline-primary"><i class="bi bi-diagram-3"></i> Departments</a>
        <a href="<?= url('report') ?>" class="btn btn-outline-primary"><i class="bi bi-files"></i> Generate Reports</a>
        <a href="<?= url('setting/backup') ?>" class="btn btn-outline-danger"><i class="bi bi-download"></i> Backup Database</a>
      </div>
    </div>
  </div>
</div>