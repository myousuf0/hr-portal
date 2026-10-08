<?php $title = 'My Leaves'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">My Leaves</h4>
  <a href="<?= url('leave/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Apply for Leave</a>
</div>

<div class="row g-3 mb-4">
  <?php foreach (['sick' => 'Sick Leave', 'annual' => 'Annual Leave', 'casual' => 'Casual Leave'] as $k => $label): $b = $balance[$k]; ?>
  <div class="col-md-4">
    <div class="stat-card">
      <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-calendar2-check"></i></div>
      <div><div class="fs-3 fw-bold"><?= $b['total'] - $b['used'] ?> <small class="fs-6 text-muted">/ <?= $b['total'] ?></small></div>
      <small class="text-muted"><?= $label ?> remaining</small></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="card">
  <div class="card-header fw-semibold"><i class="bi bi-clock-history me-2 text-primary"></i>Leave History</div>
  <div class="table-responsive"><table class="table data-table align-middle mb-0">
    <thead><tr><th>Type</th><th>Dates</th><th>Days</th><th>Reason</th><th>Applied</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($myLeaves as $l): ?>
      <tr>
        <td><?= e(LEAVE_TYPES[$l['type']]) ?></td>
        <td><?= e(fmt_date($l['from_date'])) ?> → <?= e(fmt_date($l['to_date'])) ?></td>
        <td><?= $l['days'] ?></td>
        <td class="text-muted small"><?= e(mb_strimwidth($l['reason'] ?? '', 0, 40, '…')) ?></td>
        <td><?= e(time_ago($l['created_at'])) ?></td>
        <td><span class="badge <?= status_badge_class($l['status']) ?>"><?= e(humanize($l['status'])) ?></span></td>
        <td>
          <?php if (in_array($l['status'], ['pending', 'hr_approved', 'boss_pending'], true)): ?>
          <form class="confirm-form d-inline" method="post" action="<?= url('leave/cancel/' . $l['id']) ?>">
            <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
            <button class="btn btn-sm btn-outline-danger" title="Withdraw"><i class="bi bi-x-circle"></i></button>
          </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$myLeaves): ?><tr><td colspan="7"><div class="empty-state"><i class="bi bi-calendar2-minus"></i>No leave requests yet. <a href="<?= url('leave/create') ?>">Apply now.</a></div></td></tr><?php endif; ?>
    </tbody></table></div>
</div>