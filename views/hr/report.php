<?php $title = 'Reports'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0"><?= e($title ?? 'Reports') ?></h4>
  <div class="d-flex gap-2">
    <a href="<?= url('report/export?type=' . $type . '&format=csv') ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-filetype-csv"></i> CSV</a>
    <a href="<?= url('report/export?type=' . $type . '&format=pdf') ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-filetype-pdf"></i> PDF</a>
  </div>
</div>

<div class="card mb-4">
  <div class="card-body">
    <form method="get" action="<?= url('report') ?>" class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label">Report type</label>
        <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
          <?php foreach (['employees', 'leaves', 'attendance', 'birthdays', 'payroll'] as $t): ?>
          <option value="<?= $t ?>" <?= $type === $t ? 'selected' : '' ?>><?= e(humanize($t)) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php if (in_array($type, ['attendance', 'payroll'], true)): ?>
      <div class="col-md-2"><label class="form-label">Month</label>
        <select name="month" class="form-select form-select-sm"><?php for ($m=1;$m<=12;$m++): ?><option value="<?=$m?>" <?= (int)(query('month', (string)date('n')))===$m?'selected':'' ?>><?=date('M',mktime(0,0,0,$m,1))?></option><?php endfor; ?></select></div>
      <div class="col-md-2"><label class="form-label">Year</label>
        <input type="number" name="year" class="form-control form-control-sm" value="<?= e(query('year', (string)date('Y'))) ?>"></div>
      <?php elseif ($type === 'birthdays'): ?>
      <div class="col-md-2"><label class="form-label">Month</label>
        <select name="month" class="form-select form-select-sm"><?php for ($m=1;$m<=12;$m++): ?><option value="<?=$m?>" <?= (int)(query('month', (string)date('n')))===$m?'selected':'' ?>><?=date('F',mktime(0,0,0,$m,1))?></option><?php endfor; ?></select></div>
      <?php endif; ?>
      <div class="col-md-2"><button class="btn btn-sm btn-primary">Generate</button></div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header fw-semibold"><?= e($title ?? 'Results') ?> <span class="badge bg-secondary ms-1"><?= count($rows) ?> rows</span></div>
  <div class="table-responsive"><table class="table data-table table-sm mb-0">
    <thead><tr><?php foreach ($headers as $h): ?><th><?= e($h) ?></th><?php endforeach; ?></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr><?php foreach (array_values($r) as $cell): ?><td><?= e($cell) ?></td><?php endforeach; ?></tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="<?= count($headers) ?>"><div class="empty-state"><i class="bi bi-file-earmark-bar-graph"></i>No data to display.</div></td></tr><?php endif; ?>
    </tbody></table></div>
</div>