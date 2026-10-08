<?php $title = 'System Settings'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">System Settings</h4>
</div>

<ul class="nav nav-pills mb-4">
  <?php $tabs = ['general' => 'General', 'leave' => 'Leave Policy', 'holidays' => 'Holidays', 'departments' => 'Departments', 'accounts' => 'Staff Accounts', 'audit' => 'Audit Logs', 'backup' => 'Backup']; ?>
  <?php foreach ($tabs as $k => $l): ?>
  <li class="nav-item"><a class="nav-link <?= $tab === $k ? 'active' : '' ?>" href="<?= url('setting?tab=' . $k) ?>"><?= e($l) ?></a></li>
  <?php endforeach; ?>
</ul>

<?php if ($tab === 'general' || $tab === 'leave'): ?>
<div class="card">
  <div class="card-body">
    <form method="post" action="<?= url('setting/save') ?>">
      <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Company Name</label>
          <input type="text" class="form-control" name="company_name" value="<?= e($settings['company_name'] ?? '') ?>"></div>
        <div class="col-md-6"><label class="form-label">Currency Symbol</label>
          <input type="text" class="form-control" name="currency" value="<?= e($settings['currency'] ?? 'Rs') ?>"></div>
        <div class="col-md-4"><label class="form-label">Working Days (comma separated)</label>
          <input type="text" class="form-control" name="working_days" value="<?= e($settings['working_days'] ?? '') ?>"></div>
        <div class="col-md-4"><label class="form-label">Work Start</label>
          <input type="time" class="form-control" name="work_start" value="<?= e($settings['work_start'] ?? '09:00') ?>"></div>
        <div class="col-md-4"><label class="form-label">Work End</label>
          <input type="time" class="form-control" name="work_end" value="<?= e($settings['work_end'] ?? '18:00') ?>"></div>
        <div class="col-md-4"><label class="form-label">Lateness threshold (minutes)</label>
          <input type="number" class="form-control" name="lateness_threshold_minutes" value="<?= e($settings['lateness_threshold_minutes'] ?? '15') ?>"></div>
        <div class="col-md-4"><label class="form-label">Sick Leave Quota</label>
          <input type="number" class="form-control" name="leave_sick" value="<?= e($settings['leave_sick'] ?? '10') ?>"></div>
        <div class="col-md-4"><label class="form-label">Annual Leave Quota</label>
          <input type="number" class="form-control" name="leave_annual" value="<?= e($settings['leave_annual'] ?? '10') ?>"></div>
        <div class="col-md-4"><label class="form-label">Casual Leave Quota</label>
          <input type="number" class="form-control" name="leave_casual" value="<?= e($settings['leave_casual'] ?? '10') ?>"></div>
        <div class="col-md-3"><label class="form-label">SMTP Host</label>
          <input type="text" class="form-control" name="smtp_host" value="<?= e($settings['smtp_host'] ?? '') ?>"></div>
        <div class="col-md-2"><label class="form-label">SMTP Port</label>
          <input type="number" class="form-control" name="smtp_port" value="<?= e($settings['smtp_port'] ?? '587') ?>"></div>
        <div class="col-md-3"><label class="form-label">SMTP User</label>
          <input type="text" class="form-control" name="smtp_user" value="<?= e($settings['smtp_user'] ?? '') ?>"></div>
        <div class="col-md-4"><label class="form-label">SMTP Password</label>
          <input type="password" class="form-control" name="smtp_pass" value="<?= e($settings['smtp_pass'] ?? '') ?>"></div>
      </div>
      <button class="btn btn-primary mt-3"><i class="bi bi-save"></i> Save Settings</button>
    </form>
  </div>
</div>

<?php elseif ($tab === 'holidays'): ?>
<div class="card">
  <div class="card-header">Add Holiday</div>
  <div class="card-body">
    <form method="post" action="<?= url('setting/addHoliday') ?>" class="row g-2">
      <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
      <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Holiday name" required></div>
      <div class="col-md-4"><input type="date" name="date" class="form-control" required></div>
      <div class="col-md-2"><button class="btn btn-primary w-100">Add</button></div>
    </form>
  </div>
</div>
<div class="card mt-3">
  <table class="table data-table table-sm mb-0">
    <thead><tr><th>Name</th><th>Date</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($holidays as $h): ?>
      <tr><td><?= e($h['name']) ?></td><td><?= e(fmt_date($h['date'])) ?></td>
        <td><form class="confirm-form d-inline" method="post" action="<?= url('setting/deleteHoliday/' . $h['id']) ?>">
          <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
          <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr>
    <?php endforeach; ?>
    </tbody></table>
</div>
<?php elseif ($tab === 'departments'): ?>
<div class="card">
  <div class="card-header">Add Department</div>
  <div class="card-body">
    <form method="post" action="<?= url('setting/addDepartment') ?>" class="row g-2">
      <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
      <div class="col-md-8"><input type="text" name="name" class="form-control" placeholder="Department name" required></div>
      <div class="col-md-4"><button class="btn btn-primary w-100">Add</button></div>
    </form>
  </div>
</div>
<div class="card mt-3">
  <table class="table table-sm mb-0"><thead><tr><th>Department</th><th>Head</th></tr></thead>
  <tbody><?php foreach ($departments as $d): ?><tr><td><?= e($d['name']) ?></td><td><?= e($d['head_name'] ?: '—') ?></td></tr><?php endforeach; ?></tbody></table>
</div>

<?php elseif ($tab === 'accounts'): ?>
<div class="card">
  <div class="card-header">Create Boss / HR Account</div>
  <div class="card-body">
    <form method="post" action="<?= url('setting/addStaff') ?>" class="row g-2">
      <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
      <div class="col-md-2"><select name="role" class="form-select"><option value="boss">Boss</option><option value="hr">HR</option></select></div>
      <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Full name" required></div>
      <div class="col-md-3"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
      <div class="col-md-2"><input type="text" name="password" class="form-control" placeholder="Password (optional)"></div>
      <div class="col-md-2"><button class="btn btn-primary w-100">Create</button></div>
    </form>
  </div>
</div>

<?php elseif ($tab === 'audit'): ?>
<div class="card">
  <div class="table-responsive"><table class="table data-table table-sm mb-0">
    <thead><tr><th>#</th><th>User</th><th>Action</th><th>Detail</th><th>IP</th><th>When</th></tr></thead>
    <tbody>
    <?php foreach ($logs as $log): ?>
      <tr><td><?= $log['id'] ?></td><td><?= e($log['name'] ?: ('#' . $log['user_id'])) ?></td>
          <td><?= e(humanize($log['action'])) ?></td><td class="text-muted"><?= e($log['detail'] ?? '') ?></td>
          <td><?= e($log['ip'] ?? '') ?></td><td><?= e($log['created_at']) ?></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
</div>

<?php else: ?>
<div class="card">
  <div class="card-header">Database Backup</div>
  <div class="card-body">
    <p class="text-muted small">Download a full SQL snapshot of all tables (structure + data).</p>
    <a href="<?= url('setting/backup') ?>" class="btn btn-danger"><i class="bi bi-download"></i> Download Backup (.sql)</a>
    <hr>
    <h6>Restore</h6>
    <ol class="small text-muted">
      <li>Open phpMyAdmin → import the downloaded .sql file.</li>
      <li>Or from CLI: <code>mysql -u root -p hr_portal &lt; backup.sql</code></li>
      <li>Scheduled backups: add a cron job for <code>php cron/backup.php</code></li>
    </ol>
  </div>
</div>
<?php endif; ?>