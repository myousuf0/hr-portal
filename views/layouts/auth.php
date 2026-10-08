<?php
use App\Core\View;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Login') ?> · <?= e(setting('company_name', APP_NAME)) ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="<?= url('css/app.css') ?>">
</head>
<body class="auth-body">
  <div class="auth-card card shadow-lg border-0">
    <div class="card-body p-5">
      <div class="text-center mb-4">
        <i class="bi bi-people-fill auth-logo"></i>
        <h3 class="mt-2 text-primary"><?= e(setting('company_name', 'HR Portal')) ?></h3>
        <p class="text-muted small">Human Resource Management System</p>
      </div>
      <?= flash_toasts() ?>
      <?= $content ?? '' ?>
    </div>
    <div class="card-footer text-center small text-muted py-3">
      © <?= date('Y') ?> <?= e(setting('company_name', 'HR Portal')) ?> · Secure Access
    </div>
  </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>