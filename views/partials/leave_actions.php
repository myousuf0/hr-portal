<?php
/**
 * Partial: direct Approve / Reject buttons for a leave request.
 * Designed to work with ZERO JavaScript (plain form POSTs + native confirm).
 * Usage: render inside a loop with $leave = the leave row.
 */
$csrf = \App\Core\Csrf::token();
$escName = e($leave['name'] ?? '');
?>
<form method="post" action="<?= url('leave/decide/' . $leave['id'] . '/approve') ?>" class="d-inline">
  <input type="hidden" name="_csrf" value="<?= $csrf ?>">
  <button type="submit" class="btn btn-sm btn-success" title="Approve <?= $escName ?>'s leave">
    <i class="bi bi-check-lg"></i> Approve</button>
</form>
<form method="post" action="<?= url('leave/decide/' . $leave['id'] . '/reject') ?>" class="d-inline"
      onsubmit="return confirm('Reject this leave for <?= $escName ?>?' );">
  <input type="hidden" name="_csrf" value="<?= $csrf ?>">
  <button type="submit" class="btn btn-sm btn-danger" title="Reject <?= $escName ?>'s leave">
    <i class="bi bi-x-lg"></i> Reject</button>
</form>