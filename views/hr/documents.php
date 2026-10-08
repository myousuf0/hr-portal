<?php $title = 'Documents'; $isEmployee = ($role === 'employee'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Document Management</h4>
  <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#uploadBox"><i class="bi bi-cloud-arrow-up"></i> Upload Document</button>
</div>

<div class="collapse mb-4 <?= $isEmployee ? 'show' : '' ?>" id="uploadBox">
  <div class="card">
    <div class="card-body">
      <form method="post" action="<?= url('document/upload') ?>" enctype="multipart/form-data" class="row g-2 align-items-end">
        <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
        <div class="col-md-3">
          <label class="form-label">Type</label>
          <select name="type" class="form-select form-select-sm">
            <?php foreach (['CNIC', 'Degree', 'Contract', 'Resume', 'Medical Certificate', 'Other'] as $t): ?>
            <option><?= $t ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-7"><label class="form-label">File (pdf/jpg/png/doc/xlsx, max 10MB)</label>
          <input type="file" name="file" class="form-control form-control-sm" required></div>
        <div class="col-md-2"><button class="btn btn-sm btn-primary w-100">Upload</button></div>
      </form>
    </div>
  </div>
</div>

<div class="card">
  <div class="table-responsive"><table class="table data-table align-middle mb-0">
    <thead><tr><th>Employee</th><th>Type</th><th>File</th><th>Verified</th><th>Uploaded</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($documents as $d): ?>
      <tr>
        <td><?= $isEmployee ? e(\App\Core\Session::user()['name']) : (e($d['name']) . '<br><small class="text-muted">' . e($d['employee_id']) . '</small>') ?></td>
        <td><?= e($d['type']) ?></td>
        <td><a href="<?= url('document/download') . '?f=' . urlencode($d['file_path']) ?>"><i class="bi bi-paperclip"></i> <?= e($d['file_name']) ?></a></td>
        <td>
          <?php if ($d['verified']): ?><span class="badge bg-success">Verified</span>
          <?php elseif (!$isEmployee): ?>
            <form class="d-inline" method="post" action="<?= url('document/verify/' . $d['id']) ?>">
              <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
              <button class="btn btn-sm btn-outline-warning">Verify</button>
            </form>
          <?php else: ?><span class="badge bg-warning text-dark">Pending</span><?php endif; ?>
        </td>
        <td><?= e(time_ago($d['uploaded_at'])) ?></td>
        <td class="text-end">
          <?php if (!$isEmployee || (int)$d['user_id'] === (int)\App\Core\Session::userId()): ?>
          <form class="confirm-form d-inline" method="post" action="<?= url('document/delete/' . $d['id']) ?>">
            <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
          </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$documents): ?><tr><td colspan="6"><div class="empty-state"><i class="bi bi-folder2-open"></i>No documents uploaded yet.</div></td></tr><?php endif; ?>
    </tbody></table></div>
</div>