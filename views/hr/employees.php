<?php $title = 'Employees'; ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <h4 class="mb-0">Employee Management</h4>
  <div class="d-flex gap-2">
    <a href="<?= url('employee/export') ?>" class="btn btn-outline-success btn-sm"><i class="bi bi-download"></i> Export CSV</a>
    <?php if (in_array(\App\Core\Session::role(), ['hr', 'super_admin'], true)): ?>
    <a href="<?= url('employee/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-person-plus"></i> Add Employee</a>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <div class="card-body pt-3">
    <form class="row g-2 mb-3" method="get" action="<?= url('employee') ?>">
      <div class="col-md-4"><input type="text" name="q" class="form-control form-control-sm" placeholder="Search name / email / ID" value="<?= e($filters['q']) ?>"></div>
      <div class="col-md-3">
        <select name="department_id" class="form-select form-select-sm">
          <option value="">All departments</option>
          <?php foreach ($departments as $d): ?>
          <option value="<?= $d['id'] ?>" <?= (string)$filters['department_id'] === (string)$d['id'] ? 'selected' : '' ?>><?= e($d['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <select name="status" class="form-select form-select-sm">
          <?php foreach (['all', 'Active', 'Probation', 'Resigned', 'Terminated'] as $s): ?>
          <option value="<?= $s ?>" <?= $filters['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2"><button class="btn btn-sm btn-primary w-100"><i class="bi bi-funnel"></i> Filter</button></div>
      <input type="hidden" name="role" value="employee">
    </form>

    <div class="table-responsive">
      <table class="table data-table align-middle">
        <thead><tr><th>Employee</th><th>Dept</th><th>Designation</th><th>Joining</th><th>DOB</th><th>Status</th><th>Salary</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($employees as $u): ?>
          <tr>
            <td>
              <div class="d-flex align-items-center gap-2">
                <img class="avatar-thumb" src="<?= avatar_url($u) ?>" alt="">
                <div><strong><?= e($u['name']) ?></strong><br><small class="text-muted"><?= e($u['employee_id']) ?></small></div>
              </div>
            </td>
            <td><?= e($u['department_name'] ?: '—') ?></td>
            <td><?= e($u['designation'] ?: '—') ?></td>
            <td><?= e(fmt_date($u['joining_date'])) ?></td>
            <td><?= e(fmt_date($u['dob'], 'd M')) ?></td>
            <td><span class="badge <?= status_badge_class($u['status']) ?>"><?= e($u['status']) ?></span></td>
            <td><?= $u['salary'] ? number_format((float)$u['salary']) : '—' ?></td>
            <td class="text-end">
              <a class="btn btn-sm btn-light" href="<?= url('employee/show/' . $u['id']) ?>" title="View"><i class="bi bi-eye"></i></a>
              <?php if (in_array(\App\Core\Session::role(), ['hr', 'super_admin'], true)): ?>
              <a class="btn btn-sm btn-light" href="<?= url('employee/edit/' . $u['id']) ?>" title="Edit"><i class="bi bi-pencil"></i></a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$employees): ?><tr><td colspan="8"><div class="empty-state"><i class="bi bi-people"></i>No employees found. <a href="<?= url('employee/create') ?>">Add your first employee.</a></div></td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>