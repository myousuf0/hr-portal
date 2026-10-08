<?php $title = 'Payroll'; ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <h4 class="mb-0">Payroll</h4>
  <form class="d-flex gap-2" method="get">
    <select name="month" class="form-select form-select-sm">
      <?php for ($m = 1; $m <= 12; $m++): ?>
      <option value="<?= $m ?>" <?= $month === $m ? 'selected' : '' ?>><?= date('M', mktime(0,0,0,$m,1)) ?></option>
      <?php endfor; ?>
    </select>
    <select name="year" class="form-select form-select-sm">
      <?php foreach (range(date('Y') - 1, date('Y') + 1) as $y): ?>
      <option <?= $year === $y ? 'selected' : '' ?>><?= $y ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-sm btn-outline-primary">Load</button>
  </form>
</div>

<div class="card mb-4">
  <div class="card-header fw-semibold"><i class="bi bi-plus-circle me-2 text-primary"></i>Generate Payroll</div>
  <div class="card-body">
    <form method="post" action="<?= url('payroll/generate') ?>" class="row g-2 align-items-end">
      <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
      <div class="col-md-4">
        <label class="form-label">Employee</label>
        <select name="user_id" class="form-select form-select-sm" required>
          <option value="">Select employee</option>
          <?php foreach ($employees as $e): ?>
          <option value="<?= $e['id'] ?>"><?= e($e['name']) ?> (<?= e($e['employee_id']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2"><label class="form-label">Month</label>
        <select name="month" class="form-select form-select-sm"><?php for ($m=1;$m<=12;$m++): ?><option value="<?=$m?>" <?= $month===$m?'selected':'' ?>><?=date('M',mktime(0,0,0,$m,1))?></option><?php endfor; ?></select></div>
      <div class="col-md-2"><label class="form-label">Year</label>
        <input type="number" name="year" class="form-control form-control-sm" value="<?= $year ?>" min="2000" max="2100"></div>
      <div class="col-md-2"><label class="form-label">Formula</label>
        <span class="form-text small d-block">70/25/5 split from salary</span></div>
      <div class="col-md-2"><button class="btn btn-sm btn-primary w-100">Generate</button></div>
    </form>
  </div>
</div>

<div class="card">
  <div class="table-responsive"><table class="table data-table align-middle mb-0">
    <thead><tr><th>Employee</th><th>Dept</th><th>Basic</th><th>Allowances</th><th>Deductions</th><th>Net</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($payroll as $p): ?>
      <tr>
        <td><?= e($p['name']) ?><br><small class="text-muted"><?= e($p['employee_id']) ?></small></td>
        <td><?= e($p['department_name'] ?? '—') ?></td>
        <td><?= number_format((float)$p['basic']) ?></td>
        <td><?= number_format((float)$p['allowances']) ?></td>
        <td class="text-danger">-<?= number_format((float)$p['deductions']) ?></td>
        <td><strong><?= number_format((float)$p['net_salary']) ?></strong></td>
        <td><span class="badge bg-<?= $p['status'] === 'paid' ? 'success' : 'secondary' ?>"><?= e($p['status']) ?></span></td>
        <td>
          <a class="btn btn-sm btn-light" href="<?= url('payroll/payslip/' . $p['id']) ?>"><i class="bi bi-eye"></i></a>
          <?php if ($p['status'] !== 'paid'): ?>
          <form class="d-inline" method="post" action="<?= url('payroll/markPaid/' . $p['id']) ?>">
            <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
            <button class="btn btn-sm btn-success">Paid</button>
          </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$payroll): ?><tr><td colspan="8"><div class="empty-state"><i class="bi bi-cash-stack"></i>No payroll records for the selected month. Generate one above.</div></td></tr><?php endif; ?>
    </tbody></table></div>
</div>