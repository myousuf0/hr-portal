<?php $title = 'My Profile'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">My Profile</h4>
  <span class="badge <?= role_badge_class($user['role']) ?>"><?= e(humanize($user['role'])) ?></span>
</div>

<div class="row g-3">
  <div class="col-lg-4">
    <div class="card text-center p-4">
      <img class="avatar mx-auto mb-3" style="width:110px;height:110px" src="<?= avatar_url($user) ?>" alt="">
      <h5><?= e($user['name']) ?></h5>
      <p class="text-muted small mb-3"><?= e($user['employee_id']) ?> · <?= e($user['designation'] ?: '—') ?> · <?= e($user['department_name'] ?: '—') ?></p>
      <form method="post" action="<?= url('profile/updateAvatar') ?>" enctype="multipart/form-data" class="text-start">
        <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
        <label class="form-label small text-muted">Update profile picture</label>
        <input type="file" name="profile_pic" class="form-control form-control-sm mb-2" accept=".jpg,.jpeg,.png,.webp">
        <button class="btn btn-sm btn-primary w-100">Upload Photo</button>
      </form>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="card mb-3">
      <div class="card-header fw-semibold">Update Contact Info</div>
      <div class="card-body">
        <form method="post" action="<?= url('profile/updateContact') ?>">
          <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Phone</label>
              <input type="text" class="form-control" name="phone" value="<?= e($user['phone'] ?? '') ?>"></div>
            <div class="col-md-6"><label class="form-label">Email (read-only)</label>
              <input type="text" class="form-control" value="<?= e($user['email']) ?>" disabled></div>
            <div class="col-12"><label class="form-label">Address</label>
              <input type="text" class="form-control" name="address" value="<?= e($user['address'] ?? '') ?>"></div>
          </div>
          <button class="btn btn-primary btn-sm mt-3"><i class="bi bi-save"></i> Save Changes</button>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-header fw-semibold">Change Password</div>
      <div class="card-body">
        <form method="post" action="<?= url('profile/changePassword') ?>">
          <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
          <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Current password</label>
              <input type="password" name="current_password" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">New password</label>
              <input type="password" name="new_password" class="form-control" minlength="8" required></div>
            <div class="col-md-4"><label class="form-label">Confirm new</label>
              <input type="password" name="confirm_password" class="form-control" required></div>
          </div>
          <button class="btn btn-primary btn-sm mt-3"><i class="bi bi-key"></i> Update Password</button>
        </form>
      </div>
    </div>
  </div>
</div>