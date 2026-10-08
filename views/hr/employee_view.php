<?php $title = 'Employee Profile'; $role = \App\Core\Session::role(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0"><?= e($employee['name']) ?></h4>
  <div>
    <a href="<?= url('employee') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
    <?php if (in_array($role, ['hr', 'super_admin'], true)): ?>
      <a href="<?= url('employee/edit/' . $employee['id']) ?>" class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i> Edit</a>
    <?php endif; ?>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-4">
    <div class="card text-center p-4">
      <img class="avatar mx-auto mb-3" style="width:90px;height:90px" src="<?= avatar_url($employee) ?>" alt="">
      <h5><?= e($employee['name']) ?></h5>
      <span class="badge <?= role_badge_class('employee') ?> mx-auto"><?= e($employee['employee_id']) ?></span>
      <p class="text-muted small mt-2 mb-0"><?= e($employee['designation'] ?: '—') ?> · <?= e($employee['department_name'] ?: '—') ?></p>
      <span class="badge <?= status_badge_class($employee['status']) ?> mx-auto mt-2"><?= e($employee['status']) ?></span>
    </div>

    <div class="card mt-3">
      <div class="card-header fw-semibold">Contact</div>
      <div class="card-body small">
        <p class="mb-1"><i class="bi bi-envelope me-2"></i><?= e($employee['email']) ?></p>
        <p class="mb-1"><i class="bi bi-telephone me-2"></i><?= e($employee['phone'] ?: '—') ?></p>
        <p class="mb-0"><i class="bi bi-geo-alt me-2"></i><?= e($employee['address'] ?: '—') ?></p>
      </div>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="card mb-3">
      <div class="card-header fw-semibold">Employment Details</div>
      <div class="card-body">
        <div class="row g-2 small">
          <div class="col-sm-6"><strong>Joining date:</strong> <?= e(fmt_date($employee['joining_date'])) ?></div>
          <div class="col-sm-6"><strong>Date of birth:</strong> <?= e(fmt_date($employee['dob'])) ?></div>
          <div class="col-sm-6"><strong>Manager:</strong> <?= e(\App\Models\User::find((int)$employee['manager_id'])['name'] ?? '—') ?></div>
          <div class="col-sm-6"><strong>Salary:</strong> <?= e(setting('currency', 'Rs')) ?> <?= $employee['salary'] ? number_format((float)$employee['salary']) : '—' ?></div>
        </div>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-header fw-semibold">Leave Balance <?= date('Y') ?></div>
      <div class="card-body">
        <div class="row text-center g-2">
          <?php foreach (['sick' => 'Sick', 'annual' => 'Annual', 'casual' => 'Casual'] as $k => $l): ?>
          <div class="col-4"><div class="p-2 bg-light rounded"><div class="fs-4 fw-bold text-primary"><?= $balance[$k]['total'] - $balance[$k]['used'] ?> / <?= $balance[$k]['total'] ?></div><small class="text-muted"><?= $l ?></small></div></div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header fw-semibold d-flex justify-content-between align-items-center">
        <span>Documents</span>
        <?php if (in_array($role, ['hr', 'super_admin'], true)): ?>
        <form method="post" action="<?= url('employee/uploadDoc/' . $employee['id']) ?>" enctype="multipart/form-data" class="d-flex gap-2">
          <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
          <select name="type" class="form-select form-select-sm w-auto">
            <?php foreach (['CNIC', 'Degree', 'Contract', 'Resume', 'Other'] as $t): ?>
            <option><?= $t ?></option><?php endforeach; ?>
          </select>
          <input type="file" name="file" class="form-control form-control-sm" required>
          <button class="btn btn-sm btn-primary" type="submit">Upload</button>
        </form>
        <?php endif; ?>
      </div>
      <div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Type</th><th>File</th><th>Verified</th><th>Date</th></tr></thead>
        <tbody>
        <?php foreach ($documents as $doc): ?>
          <tr><td><?= e($doc['type']) ?></td>
              <td><a href="<?= url('document/download') . '?f=' . urlencode($doc['file_path']) ?>"><i class="bi bi-paperclip"></i> <?= e($doc['file_name']) ?></a></td>
              <td><?= $doc['verified'] ? '<span class="badge bg-success">Verified</span>' : '<span class="badge bg-warning text-dark">Pending</span>' ?></td>
              <td><?= e(fmt_date($doc['uploaded_at'], 'd M Y')) ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$documents): ?><tr><td colspan="4" class="text-center text-muted py-3">No documents uploaded.</td></tr><?php endif; ?>
        </tbody></table></div>
    </div>

    <?php if (in_array($role, ['hr', 'super_admin'], true) && $employee['status'] !== 'Terminated' && $employee['role'] === 'employee'): ?>
    <div class="card border-danger mt-3">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div><strong class="text-danger">Offboard employee</strong><br><small class="text-muted">Deactivate this employee's account.</small></div>
        <form class="confirm-form d-flex gap-2" method="post" action="<?= url('employee/offboard/' . $employee['id']) ?>">
          <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
          <select name="status" class="form-select form-select-sm w-auto">
            <option>Resigned</option><option>Terminated</option>
          </select>
          <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-person-x"></i> Offboard</button>
        </form>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>