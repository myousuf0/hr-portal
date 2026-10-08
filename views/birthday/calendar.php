<?php $title = 'Birthday Calendar'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Birthday Calendar</h4>
  <form class="d-flex gap-2" method="get">
    <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
      <?php for ($m = 1; $m <= 12; $m++): ?>
      <option value="<?= $m ?>" <?= $month === $m ? 'selected' : '' ?>><?= date('F', mktime(0, 0, 0, $m, 1)) ?></option>
      <?php endfor; ?>
    </select>
  </form>
</div>

<div class="row g-3">
  <?php foreach ($people as $p): ?>
    <div class="col-sm-6 col-lg-4">
      <div class="card"><div class="card-body d-flex gap-3 align-items-center">
        <img class="avatar-thumb" style="width:56px;height:56px" src="<?= avatar_url($p) ?>" alt="">
        <div class="flex-grow-1">
          <div><strong><?= e($p['name']) ?></strong>
            <span class="text-muted ms-1"><?= e(date('d M', strtotime($p['dob']))) ?></span></div>
          <div class="small text-muted"><?= e($p['department_name'] ?: '—') ?> · <?= e($p['designation'] ?: '') ?></div>
          <div class="small">Turns <strong><?= (int)date('Y') - (int)substr($p['dob'], 0, 4) ?></strong> this year</div>
        </div>
        <?php if ((int)$p['id'] !== (int)\App\Core\Session::userId()): ?>
        <button class="btn btn-sm btn-outline-danger wish-btn" data-id="<?= (int)$p['id'] ?>"><i class="bi bi-cake2"></i> Wish</button>
        <?php endif; ?>
      </div></div>
    </div>
  <?php endforeach; ?>
  <?php if (!$people): ?><div class="col-12"><div class="empty-state"><i class="bi bi-balloon"></i>No birthdays in this month.</div></div><?php endif; ?>
</div>