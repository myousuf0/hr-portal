<?php $title = 'My Attendance'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Attendance</h4>
  <form class="d-flex gap-2" method="get">
    <input type="month" name="date" class="form-control form-control-sm" value="<?= e($monthStart) ?>" onchange="this.form.submit()">
  </form>
</div>

<div class="row g-3 mb-4">
  <?php $labels = ['present' => 'Present', 'late' => 'Late', 'half_day' => 'Half Day', 'wfh' => 'WFH', 'leave' => 'Leave']; ?>
  <?php foreach ($labels as $k => $l): ?>
  <div class="col"><div class="stat-card justify-content-center text-center">
    <div><div class="fs-3 fw-bold"><?= $att[$k] ?? 0 ?></div><small class="text-muted"><?= $l ?></small></div>
  </div></div>
  <?php endforeach; ?>
</div>

<div class="card">
  <div class="card-header fw-semibold d-flex justify-content-between align-items-center">
    <span><i class="bi bi-calendar3 me-2 text-primary"></i>Daily Record — <?= e(date('F Y', strtotime($monthStart . '-01'))) ?></span>
    <button class="btn btn-sm btn-primary" id="checkinBtn"><i class="bi bi-box-arrow-in-right"></i> Check In Now</button>
  </div>
  <div class="table-responsive"><table class="table data-table align-middle mb-0">
    <thead><tr><th>Date</th><th>Status</th><th>Check In</th><th>Check Out</th><th>Remarks</th></tr></thead>
    <tbody>
    <?php
    // merge holiday labels
    $merged = [];
    foreach ($records as $r) { $merged[$r['date']] = $r; }
    foreach ($holidays as $hdate => $hname):
        if (!isset($merged[$hdate])): $merged[$hdate] = ['date'=>$hdate,'status'=>'holiday','check_in'=>null,'check_out'=>null,'remarks'=>$hname]; endif;
    endforeach;
    krsort($merged);
    foreach ($merged as $date => $r): ?>
      <tr>
        <td><?= e(fmt_date($date)) ?> <small class="text-muted">(<?= e(date('D', strtotime($date))) ?>)</small></td>
        <td><span class="badge <?= status_badge_class($r['status'] === 'holiday' ? 'Active' : $r['status']) ?>">
          <?= e($r['status'] === 'holiday' ? ('Holiday' . ($r['remarks'] ? ': ' . $r['remarks'] : '')) : ucfirst($r['status'])) ?></span></td>
        <td><?= e($r['check_in'] ? date('h:i A', strtotime($r['check_in'])) : '—') ?></td>
        <td><?= e($r['check_out'] ? date('h:i A', strtotime($r['check_out'])) : '—') ?></td>
        <td class="text-muted small"><?= e($r['remarks'] ?? '') ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$merged): ?><tr><td colspan="5"><div class="empty-state"><i class="bi bi-clock-history"></i>No attendance records for this month.</div></td></tr><?php endif; ?>
    </tbody></table></div>
</div>