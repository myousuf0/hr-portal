<?php $title = 'Login'; ?>
<form method="post" action="<?= url('login') ?>" autocomplete="off">
  <?= \App\Core\Csrf::field() ?>
  <?php if (!empty($errors['email'])): ?>
    <div class="alert alert-danger py-2 small">Invalid email or password.</div>
  <?php endif; ?>
  <div class="mb-3">
    <label class="form-label">Email address</label>
    <div class="input-group">
      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
      <input type="email" class="form-control" name="email" value="<?= e($old ?? '') ?>" required autofocus>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <div class="input-group">
      <span class="input-group-text"><i class="bi bi-lock"></i></span>
      <input type="password" class="form-control" name="password" required>
    </div>
  </div>
  <div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" name="remember" id="remember">
    <label class="form-check-label" for="remember">Remember me</label>
  </div>
  <button type="submit" class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right"></i> Sign In</button>
  <div class="d-flex justify-content-between mt-3 small">
    <a href="<?= url('forgot') ?>">Forgot password?</a>
  </div>
</form>
<div class="mt-4 p-3 bg-light rounded small">
  <strong class="text-muted">Demo logins:</strong>
  <ul class="mb-0 mt-1 ps-3 text-muted">
    <li>superadmin@hrportal.com / Admin@123</li>
    <li>boss@hrportal.com / Boss@123</li>
    <li>hr@hrportal.com / Hr@123</li>
    <li>employee1@hrportal.com / Emp@123</li>
  </ul>
</div>