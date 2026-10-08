<?php $title = 'Reset Password'; ?>
<form method="post" action="<?= url('reset') ?>">
  <?= \App\Core\Csrf::field() ?>
  <input type="hidden" name="token" value="<?= e($token ?? '') ?>">
  <input type="hidden" name="email" value="<?= e($email ?? '') ?>">
  <div class="mb-3">
    <label class="form-label">New password</label>
    <input type="password" class="form-control" name="password" required minlength="6">
  </div>
  <div class="mb-3">
    <label class="form-label">Confirm password</label>
    <input type="password" class="form-control" name="password_confirmation" required minlength="6">
  </div>
  <button type="submit" class="btn btn-primary w-100">Update password</button>
  <a href="<?= url('login') ?>" class="btn btn-link w-100 mt-1">Back to login</a>
</form>