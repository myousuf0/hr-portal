<?php $title = 'Payslip'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Payslip — <?= e(date('F Y', mktime(0,0,0,$row['month'],1,$row['year']))) ?></h4>
  <a href="<?= url('payroll') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>
<div class="card mx-auto" style="max-width:640px">
  <div class="card-body">
    <div class="text-center mb-3">
      <h5><?= e(setting('company_name', 'HR Portal')) ?></h5>
      <small class="text-muted">Pay Slip · <?= e($row['month'] . '/' . $row['year']) ?></small>
    </div>
    <hr>
    <div class="row small mb-3">
      <div class="col-6"><strong>Employee:</strong> <?= e($row['name']) ?> (<?= e($row['employee_id']) ?>)</div>
      <div class="col-6 text-end"><strong>Department:</strong> <?= e($row['department_name'] ?? '—') ?></div>
      <div class="col-6 mt-2"><strong>Designation:</strong> <?= e($row['designation'] ?? '—') ?></div>
      <div class="col-6 mt-2 text-end"><strong>Status:</strong> <span class="badge bg-<?= $row['status'] === 'paid' ? 'success' : 'secondary' ?>"><?= e($row['status']) ?></span></div>
    </div>
    <table class="table table-bordered">
      <tr><th>Basic Salary</th><td class="text-end"><?= number_format((float)$row['basic'], 2) ?></td></tr>
      <tr><th>Allowances</th><td class="text-end"><?= number_format((float)$row['allowances'], 2) ?></td></tr>
      <tr><th>Deductions</th><td class="text-end text-danger">-<?= number_format((float)$row['deductions'], 2) ?></td></tr>
      <tr class="table-primary"><th>Net Salary</th><td class="text-end fw-bold fs-5"><?= number_format((float)$row['net_salary'], 2) ?></td></tr>
    </table>
    <div class="text-center small text-muted">Generated on <?= date('d M Y, h:i A', strtotime($row['generated_at'])) ?></div>
  </div>
</div>