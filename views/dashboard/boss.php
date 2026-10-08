<?php $title = 'Boss Dashboard'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Executive Overview</h4>
  <span class="text-muted"><?= date('l, d F Y') ?></span>
</div>

<
<div class="row g-3 mb-3">
  <div class="col-sm-6 col-lg-3"><div class="stat-card"><div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-people"></i></div>
    <div><div class="fs-3 fw-bold"><?= $totalEmployees ?></div><small class="text-muted">Total Employees</small></div></div></div>
  <div class="col-sm-6 col-lg-3"><div class="stat-card"><div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-person-check"></i></div>
    <div><div class="fs-3 fw-bold"><?= $active ?></div><small class="text-muted">Active Staff</small></div></div></div>
  <div class="col-sm-6 col-lg-3"><div class="stat-card"><div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-inbox"></i></div>
    <div><div class="fs-3 fw-bold"><?= $pendingLeaves ?></div><small class="text-muted">Pending Approvals</small></div></div></div>
  <div class="col-sm-6 col-lg-3"><div class="stat-card"><div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-cash-stack"></i></div>
    <div><div class="fs-3 fw-bold"><?= setting('currency', 'Rs') ?> <?= number_format((int)$monthPay['total']) ?></div><small class="text-muted">Paid This Month</small></div></div></div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card h-100">
      <div class="card-header fw-semibold"><i class="bi bi-graph-up me-2 text-primary"></i>Leave Trend (last 6 months)</div>
      <div class="card-body"><canvas id="leaveChart" height="120"></canvas></div>
    </div>
  </div>
  <div class="col-lg-4">
    <?= view_file_if('partials/birthday_widget', ['today' => $todayBirthdays]) ?>
    <div class="card">
      <div class="card-header fw-semibold"><i class="bi bi-clock-history me-2 text-primary"></i>Attendance This Month</div>
      <div class="card-body">
        <div class="d-flex justify-content-around text-center">
          <div><div class="fs-3 fw-bold text-success"><?= (int)$monthAtt['present'] ?></div><small class="text-muted">Present</small></div>
          <div><div class="fs-3 fw-bold text-warning"><?= (int)$monthAtt['late'] ?></div><small class="text-muted">Late</small></div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mt-0">
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header fw-semibold"><i class="bi bi-megaphone me-2 text-primary"></i>Company Announcements</div>
      <div class="card-body">
        <form method="post" action="<?= url('announcement/store') ?>" class="mb-3">
          <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
          <input type="text" name="title" class="form-control mb-2" placeholder="Announcement title" required>
          <textarea name="body" class="form-control mb-2" rows="2" placeholder="Write an announcement…" required></textarea>
          <button class="btn btn-primary btn-sm">Post announcement</button>
        </form>
        <?php foreach (array_slice($announcements, 0, 3) as $a): ?>
          <div class="border-bottom py-2"><strong><?= e($a['title']) ?></strong> <span class="badge badge-primary"><?= e($a['target_role']) ?></span>
            <p class="mb-0 small text-muted"><?= e(mb_strimwidth(strip_tags($a['body']), 0, 100, '…')) ?> · <?= e(time_ago($a['created_at'])) ?></p></div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card">
      <div class="card-header fw-semibold"><i class="bi bi-inbox me-2 text-primary"></i>Approval Queue</div>
      <div class="card-body">
        <?php $p = \App\Models\Leave::pending(); ?>
        <?php foreach (array_slice($p, 0, 5) as $l): ?>
          <a href="<?= url('leave') ?>" class="d-block text-decoration-none border-bottom py-2">
            <strong><?= e($l['name']) ?></strong> · <?= e(LEAVE_TYPES[$l['type']]) ?> (<?= $l['days'] ?>d)
            <span class="badge <?= status_badge_class($l['status']) ?> float-end"><?= e(humanize($l['status'])) ?></span></a>
        <?php endforeach; ?>
        <?php if (!$p): ?><div class="text-muted small">No pending approvals.</div><?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
$(function(){
  const trend = <?= json_encode(array_column((array)$trend, 'total')) ?>;
  const labels = <?= json_encode(array_column((array)$trend, 'month')) ?>;
  new Chart(document.getElementById('leaveChart'), {
    type:'line', data:{labels:labels, datasets:[{label:'Leave requests', data:trend,
      borderColor:'#1f4e8c', backgroundColor:'rgba(31,78,140,.12)', fill:true, tension:.35}]},
    options:{plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}}}
  });
});
</script>