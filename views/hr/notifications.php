<?php $title = 'Notifications'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Notifications</h4>
  <button class="btn btn-sm btn-outline-primary" id="markAllReadPage"><i class="bi bi-check2-all"></i> Mark all read</button>
</div>
<div class="card">
  <div class="list-group list-group-flush">
    <?php foreach ($notifications as $n): ?>
      <div class="list-group-item d-flex gap-3 align-items-start <?= $n['is_read'] ? 'text-muted' : 'fw-semibold' ?>">
        <i class="bi <?= $n['is_read'] ? 'bi-envelope-open' : 'bi-envelope-fill text-primary' ?> mt-1"></i>
        <div class="flex-grow-1">
          <div><?= e($n['title']) ?></div>
          <div class="small <?= $n['is_read'] ? 'text-muted' : 'text-secondary' ?>"><?= e($n['message'] ?? '') ?></div>
          <small class="text-muted"><?= e(time_ago($n['created_at'])) ?></small>
        </div>
        <?php if (!$n['is_read']): ?>
          <a class="btn btn-sm btn-light" href="<?= url('notification/read/' . $n['id']) ?>">Read</a>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
    <?php if (!$notifications): ?><div class="empty-state py-4"><i class="bi bi-bell-slash"></i>No notifications yet.</div><?php endif; ?>
  </div>
</div>
<script>
  $('#markAllReadPage').on('click', function(){ $.post(<?= json_encode(url('notification/readAll')) ?>,
    {_csrf: window._csrf}, function(){ location.reload(); }); });
</script>