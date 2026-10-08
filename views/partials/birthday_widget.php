<?php
/** birthday_widget — "Upcoming birthdays next 7 days" sidebar card. */
$upcoming = $upcoming ?? \App\Models\Birthday::upcoming(7);
$today = $today ?? \App\Models\Birthday::today();
?>
<div class="card mb-4">
  <div class="card-header fw-semibold"><i class="bi bi-cake2 me-2 text-danger"></i>Birthdays</div>
  <div class="card-body py-2">
    <?php foreach ($today as $b): ?>
    <div class="d-flex align-items-center gap-2 py-1">
      <img class="avatar-thumb" src="<?= avatar_url($b) ?>" alt="">
      <div class="small"><strong><?= e($b['name']) ?></strong>
        <span class="badge bg-danger ms-1">Today</span><br>
        <span class="text-muted"><?= e($b['department_name'] ?? '') ?></span></div>
    </div>
    <?php endforeach; ?>
    <?php foreach (array_slice($upcoming, 0, 5) as $b): ?>
    <div class="d-flex align-items-center gap-2 py-1">
      <img class="avatar-thumb" src="<?= avatar_url($b) ?>" alt="">
      <div class="small"><strong><?= e($b['name']) ?></strong>
        <span class="text-muted ms-1"><?= e(date('d M', strtotime($b['dob']))) ?></span><br>
        <span class="text-muted"><?= e($b['department_name'] ?? '') ?></span></div>
    </div>
    <?php endforeach; ?>
    <?php if (empty($today) && empty($upcoming)): ?>
      <div class="empty-state py-3"><i class="bi bi-balloon-heart text-muted"></i>No birthdays coming up soon.</div>
    <?php endif; ?>
    <a href="<?= url('birthday/calendar') ?>" class="btn btn-sm btn-light w-100 mt-2">
      <i class="bi bi-calendar3"></i> Full calendar</a>
  </div>
</div>