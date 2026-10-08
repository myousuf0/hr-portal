<?php $title = 'Forgot Password'; ?>
<p class="text-muted small mb-4">Enter your registered email and we'll send you a password reset link.</p>
<form method="post" action="<?= url('forgot') ?>">
  <?= \App\Core\Csrf::field() ?>
  <div class="mb-3">
    <label class="form-label">Email address</label>
    <input type="email" class="form-control" name="email" required autofocus>
  </div>
  <button type="submit" class="btn btn-primary w-100">Send reset link</button>
  <a href="<?= url('login') ?>" class="btn btn-link w-100 mt-1">Back to login</a>
</form>