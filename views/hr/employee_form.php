<?php
$title = $employee ? 'Edit Employee' : 'Onboard Employee';
$isEdit = (bool)$employee;
?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0"><?= $title ?></h4>
  <a href="<?= url('employee') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="post" action="<?= $isEdit ? url('employee/update/' . $employee['id']) : url('employee/store') ?>" class="card">
  <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Employee ID</label>
        <input type="text" class="form-control" name="employee_id" value="<?= e($isEdit ? $employee['employee_id'] : $employeeId) ?>" <?= $isEdit ? 'readonly' : '' ?>>
        <small class="text-muted">Auto-generated; you can change it when onboarding.</small>
      </div>
      <div class="col-md-6">
        <label class="form-label">Full Name *</label>
        <input type="text" class="form-control" name="name" value="<?= e($employee['name'] ?? '') ?>" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Email *</label>
        <input type="email" class="form-control" name="email" value="<?= e($employee['email'] ?? '') ?>" required>
      </div>
      <div class="col-md-6">
        <label class="form-label"><?= $isEdit ? 'Status' : 'Default password' ?></label>
        <?php if ($isEdit): ?>
          <select name="status" class="form-select">
            <?php foreach (['Active', 'Probation', 'Resigned', 'Terminated'] as $s): ?>
            <option <?= $employee['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
        <?php else: ?>
          <input type="text" class="form-control" name="password" value="" placeholder="Leave blank to auto-generate">
          <small class="text-muted">Generated &amp; shown once after creation.</small>
        <?php endif; ?>
      </div>
      <div class="col-md-4">
        <label class="form-label">Department</label>
        <select name="department_id" class="form-select">
          <option value="">—</option>
          <?php foreach ($departments as $d): ?>
          <option value="<?= $d['id'] ?>" <?= (int)($employee['department_id'] ?? 0) === (int)$d['id'] ? 'selected' : '' ?>><?= e($d['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Designation</label>
        <input type="text" class="form-control" name="designation" value="<?= e($employee['designation'] ?? '') ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Manager</label>
        <select name="manager_id" class="form-select">
          <option value="">—</option>
          <?php foreach ($managers as $m): ?>
          <option value="<?= $m['id'] ?>" <?= (int)($employee['manager_id'] ?? 0) === (int)$m['id'] ? 'selected' : '' ?>><?= e($m['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Joining Date</label>
        <input type="date" class="form-control" name="joining_date" value="<?= e($employee['joining_date'] ?? '') ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">Date of Birth</label>
        <input type="date" class="form-control" name="dob" value="<?= e($employee['dob'] ?? '') ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">Gender</label>
        <select name="gender" class="form-select">
          <option value="">—</option>
          <?php foreach (['male', 'female', 'other'] as $g): ?>
          <option <?= ($employee['gender'] ?? '') === $g ? 'selected' : '' ?>><?= $g ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Salary (<?= e(setting('currency', 'Rs')) ?>)</label>
        <input type="number" step="0.01" class="form-control" name="salary" value="<?= e($employee['salary'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input type="text" class="form-control" name="phone" value="<?= e($employee['phone'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Address</label>
        <input type="text" class="form-control" name="address" value="<?= e($employee['address'] ?? '') ?>">
      </div>
    </div>
  </div>
  <div class="card-footer text-end">
    <button class="btn btn-primary"><i class="bi bi-check-lg"></i> <?= $isEdit ? 'Update Employee' : 'Create & Generate Credentials' ?></button>
  </div>
</form>