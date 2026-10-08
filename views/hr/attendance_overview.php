<?php $title = 'Attendance Overview'; ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <h4 class="mb-0">Attendance Overview</h4>
  <div class="d-flex gap-2">
    <form class="d-flex gap-2" method="get">
      <input type="month" name="date" class="form-control form-control-sm" value="<?= e($date) ?>" onchange="this.form.submit()">
      <a href="<?= url('attendance/export?date=' . urlencode($date)) ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-download"></i> CSV</a>
    </form>
  </div>
</div>

<div class="card mb-4">
  <div class="card-header fw-semibold"><i class="bi bi-pencil-square me-2 text-primary"></i>Mark Attendance</div>
  <div class="card-body">
    <form method="post" action="<?= url('attendance/mark') ?>" class="row g-2 align-items-end">
      <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
      <div class="col-md-4">
        <label class="form-label">Employee</label>
        <select name="user_id" class="form-select form-select-sm" required>
          <option value="">Select employee</option>
          <?php foreach ($employees as $u): ?>
          <option value="<?= $u['id'] ?>"><?= e($u['name']) ?> (<?= e($u['employee_id']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2"><label class="form-label">Date</label><input type="date" name="date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required></div>
      <div class="col-md-2"><label class="form-label">Status</label>
        <select name="status" class="form-select form-select-sm">
          <?php foreach (['present', 'late', 'half_day', 'wfh', 'absent', 'leave'] as $s): ?>
          <option><?= $s ?></option><?php endforeach; ?>
        </select></div>
      <div class="col-md-3"><label class="form-label">Remarks</label><input type="text" name="remarks" class="form-control form-control-sm"></div>
      <div class="col-md-1"><button class="btn btn-sm btn-primary w-100">Save</button></div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header fw-semibold"><i class="bi bi-person-lines-fill me-2 text-primary"></i>Monthly Summary — <?= e(date('F Y', mktime(0,0,0,$month,1,$year))) ?></div>
  <div class="table-responsive"><table class="table data-table align-middle mb-0">
    <thead><tr><th>Employee</th><th>Dept</th><th>Present</th><th>Late</th><th>Half</th><th>WFH</th><th>Absent</th><th>Leave</th></tr></thead>
    <tbody>
    <?php foreach ($attendance as $a): ?>
      <tr>
        <td><?= e($a['name']) ?><br><small class="text-muted"><?= e($a['employee_id']) ?></small></td>
        <td><?= e($a['department_name'] ?? '—') ?></td>
        <td class="text-success fw-bold"><?= $a['present'] ?></td>
        <td class="text-danger"><?= $a['late'] ?></td>
        <td><?= $a['half_day'] ?></td>
        <td><?= $a['wfh'] ?></td>
        <td class="text-danger"><?= $a['absent'] ?></td>
        <td><?= $a['leave_days'] ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody></table></div>
</div>