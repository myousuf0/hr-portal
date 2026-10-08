<?php $title = 'My Dashboard'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0"><?= greeting() ?>, <?= e(explode(' ', $user['name'])[0]) ?> 👋</h4>
  <span class="text-muted"><?= date('l, d F Y') ?></span>
</div>

<
<div class="row g-3">
  <!-- Leave balance -->
  <div class="col-lg-8">
    <div class="card h-100">
      <div class="card-header fw-semibold"><i class="bi bi-calendar2-day me-2 text-primary"></i>Leave Balance <?= date('Y') ?></div>
      <div class="card-body">
        <div class="row g-3">
          <?php foreach (['sick' => 'Sick Leave', 'annual' => 'Annual Leave', 'casual' => 'Casual Leave'] as $k => $label): $b = $balance[$k]; ?>
          <div class="col-md-4 text-center">
            <div class="p-3 rounded-3 bg-light">
              <div class="fs-1 fw-bold text-primary"><?= $b['total'] - $b['used'] ?><small class="fs-6 text-muted"> / <?= $b['total'] ?></small></div>
              <div class="small text-muted"><?= $label ?> left</div>
              <div class="progress mt-2" style="height:6px">
                <div class="progress-bar" style="width:<?= $b['total'] ? (($b['total'] - $b['used']) * 100 / $b['total']) : 0 ?>%"></div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <a href="<?= url('leave/create') ?>" class="btn btn-primary mt-3"><i class="bi bi-plus-lg"></i> Apply for Leave</a>
      </div>
    </div>
  </div>

  <!-- Birthday widget -->
  <div class="col-lg-4">
    <?= view_file_if('partials/birthday_widget', ['today' => $todayBirthdays]) ?>
  </div>
</div>

<div class="row g-3 mt-0">
  <!-- Attendance summary -->
  <div class="col-lg-5">
    <div class="card h-100">
      <div class="card-header fw-semibold"><i class="bi bi-clock-history me-2 text-primary"></i>This Month's Attendance</div>
      <div class="card-body">
        <div class="row text-center g-2">
          <?php $labels = ['present' => 'Present', 'late' => 'Late', 'half_day' => 'Half Day', 'wfh' => 'WFH', 'leave' => 'Leave'];
          foreach ($labels as $k => $l): ?>
          <div class="col"><div class="p-2 rounded bg-light"><div class="fs-4 fw-bold"><?= $att[$k] ?? 0 ?></div><small class="text-muted"><?= $l ?></small></div></div>
          <?php endforeach; ?>
        </div>
        <a href="<?= url('attendance') ?>" class="btn btn-sm btn-outline-primary mt-3">View details</a>
      </div>
    </div>
  </div>
  <!-- Recent leaves -->
  <div class="col-lg-7">
    <div class="card h-100">
      <div class="card-header fw-semibold"><i class="bi bi-inbox me-2 text-primary"></i>Recent Leaves</div>
      <div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Type</th><th>Dates</th><th>Days</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($myLeaves as $l): ?>
          <tr><td><?= e(LEAVE_TYPES[$l['type']]) ?></td>
              <td><?= e(fmt_date($l['from_date'])) ?> → <?= e(fmt_date($l['to_date'])) ?></td>
              <td><?= $l['days'] ?></td>
              <td><span class="badge <?= status_badge_class($l['status']) ?>"><?= e(humanize($l['status'])) ?></span></td></tr>
        <?php endforeach; ?>
        <?php if (!$myLeaves): ?><tr><td colspan="4" class="text-center text-muted py-3">No leave requests yet.</td></tr><?php endif; ?>
        </tbody></table></div>
    </div>
  </div>
</div>

<div class="row g-3 mt-0">
  <!-- Payslips -->
  <div class="col-lg-5">
    <div class="card h-100">
      <div class="card-header fw-semibold"><i class="bi bi-cash-stack me-2 text-primary"></i>Latest Payslips</div>
      <div class="card-body">
        <?php if ($payroll): foreach (array_slice($payroll, 0, 4) as $p): ?>
          <a class="d-flex justify-content-between align-items-center border-bottom py-2 text-decoration-none"
             href="<?= url('payroll/payslip/' . $p['id']) ?>">
            <span><?= e($p['month']) . '/' . $p['year'] ?></span>
            <span class="text-muted"><?= e(setting('currency', 'Rs')) ?> <?= number_format($p['net_salary']) ?>
              <span class="badge bg-success"><?= e($p['status']) ?></span></span>
          </a>
        <?php endforeach; else: ?>
          <div class="empty-state"><i class="bi bi-receipt"></i>No payslips available.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <!-- Announcements -->
  <div class="col-lg-7">
    <div class="card h-100">
      <div class="card-header fw-semibold"><i class="bi bi-megaphone me-2 text-primary"></i>Announcements</div>
      <div class="card-body">
        <?php foreach (array_slice($announcements, 0, 4) as $a): ?>
          <div class="border-bottom py-2">
            <strong><?= e($a['title']) ?></strong>
            <span class="text-muted small float-end"><?= e(time_ago($a['created_at'])) ?></span>
            <p class="mb-0 small text-muted"><?= mb_strimwidth(strip_tags($a['body']), 0, 120, '…') ?></p>
          </div>
        <?php endforeach; ?>
        <?php if (!$announcements): ?><div class="empty-state"><i class="bi bi-megaphone"></i>No announcements yet.</div><?php endif; ?>
      </div>
    </div>
  </div>
</div>