<?php if (!empty($today) && \App\Core\Session::get('_birthday_hidden') !== date('Ymd')): ?>
<?php $years = (int)date('Y') - (int)substr($today[0]['dob'], 0, 4); ?>
<div class="birthday-banner d-flex align-items-center gap-3 p-4 my-3" id="birthdayBanner" role="region" aria-label="Birthday celebration">
  <span class="cake">🎂</span>
  <div class="flex-grow-1">
    <strong class="text-danger fs-5">Happy Birthday! 🎉</strong>
    <div class="text-muted">Today is the birthday of:
      <?php $names = []; foreach ($today as $b) { $names[] = e($b['name']) . ' <small class="text-muted">(' . e($b['department_name'] ?? '') . ')' . ($years > 0 ? ' — turns ' . $years : '') . '</small>'; } ?>
      <?= implode(', ', $names) ?>
    </div>
    <div class="mt-2 d-flex gap-2 flex-wrap">
      <?php foreach ($today as $b): ?>
        <?php if ((int)$b['id'] !== (int)\App\Core\Session::userId()): ?>
        <button class="btn btn-sm btn-outline-danger wish-btn" data-id="<?= (int)$b['id'] ?>">
          <i class="bi bi-cake2"></i> Wish <?= e(explode(' ', $b['name'])[0]) ?></button>
        <?php endif; ?>
      <?php endforeach; ?>
      <button class="btn btn-sm btn-light" id="dismissBirthday">Close</button>
    </div>
  </div>
</div>
<?php endif; ?>