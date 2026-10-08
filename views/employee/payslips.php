<?php $title = 'My Payslips'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Payslips</h4>
</div>
<div class="card">
  <div class="table-responsive"><table class="table data-table align-middle mb-0">
    <thead><tr><th>Month</th><th>Basic</th><th>Allowances</th><th>Deductions</th><th>Net Salary</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($payroll as $p): ?>
      <tr>
        <td><?= e(date('F Y', mktime(0,0,0,$p['month'],1,$p['year']))) ?></td>
        <td><?= number_format((float)$p['basic']) ?></td>
        <td><?= number_format((float)$p['allowances']) ?></td>
        <td class="text-danger">-<?= number_format((float)$p['deductions']) ?></td>
        <td><strong><?= number_format((float)$p['net_salary']) ?></strong></td>
        <td><span class="badge bg-<?= $p['status'] === 'paid' ? 'success' : 'secondary' ?>"><?= e($p['status']) ?></span></td>
        <td><a class="btn btn-sm btn-outline-primary" href="<?= url('payroll/payslip/' . $p['id']) ?>"><i class="bi bi-file-earmark-text"></i> View</a></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$payroll): ?><tr><td colspan="7"><div class="empty-state"><i class="bi bi-receipt"></i>No payslips available yet.</div></td></tr><?php endif; ?>
    </tbody></table></div>
</div>