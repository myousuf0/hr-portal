<?php $title = 'Announcements'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Announcements</h4>
</div>

<?php if ($canPost): ?>
<div class="card mb-4">
  <div class="card-header fw-semibold"><i class="bi bi-megaphone me-2 text-primary"></i>Post New Announcement</div>
  <div class="card-body">
    <form method="post" action="<?= url('announcement/store') ?>" enctype="multipart/form-data">
      <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
      <div class="row g-3">
        <div class="col-md-8">
          <input type="text" class="form-control" name="title" placeholder="Title" required>
        </div>
        <div class="col-md-4">
          <select name="target_role" class="form-select">
            <?php foreach (['all', 'employee', 'hr', 'boss', 'super_admin'] as $r): ?>
            <option value="<?= $r ?>">Visible to: <?= e(ucwords(str_replace('_', ' ', $r))) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-9">
          <textarea name="body" class="form-control" rows="3" placeholder="Announcement body…" required></textarea>
        </div>
        <div class="col-md-3">
          <label class="form-label small text-muted">Attachment (optional)</label>
          <input type="file" name="attachment" class="form-control form-control-sm">
          <button class="btn btn-primary btn-sm w-100 mt-2"><i class="bi bi-send"></i> Publish</button>
        </div>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<div class="card">
  <div class="card-header fw-semibold"><i class="bi bi-journal-text me-2 text-primary"></i>Announcements Feed</div>
  <div class="card-body">
    <?php foreach ($announcements as $a): ?>
      <article class="border-bottom py-3">
        <div class="d-flex justify-content-between">
          <h6 class="mb-1"><?= e($a['title']) ?>
            <span class="badge bg-light text-dark ms-1"><?= e($a['target_role']) ?></span></h6>
          <small class="text-muted"><?= e(time_ago($a['created_at'])) ?> by <?= e($a['author_name']) ?></small>
        </div>
        <p class="mb-1 text-muted"><?= nl2br(e($a['body'])) ?></p>
        <?php if ($a['attachment']): ?><a href="<?= url('document/download') . '?f=' . urlencode($a['attachment']) ?>" class="small"><i class="bi bi-paperclip"></i> Attachment</a><?php endif; ?>
        <?php if ($canPost): ?>
        <form class="confirm-form d-inline float-end" method="post" action="<?= url('announcement/delete/' . $a['id']) ?>">
          <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
          <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
        </form>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>
    <?php if (!$announcements): ?><div class="empty-state"><i class="bi bi-megaphone"></i>No announcements yet.</div><?php endif; ?>
  </div>
</div>