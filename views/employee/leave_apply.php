<?php $title = 'Apply for Leave'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Apply for Leave</h4>
  <a href="<?= url('leave') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <form method="post" action="<?= url('leave/store') ?>" enctype="multipart/form-data" class="card">
      <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label">Leave Type *</label>
          <select name="type" class="form-select" id="leaveType">
            <?php foreach (LEAVE_TYPES as $k => $label): ?>
            <option value="<?= $k ?>"><?= $label ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">From Date *</label>
            <input type="date" name="from_date" id="fromDate" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">To Date *</label>
            <input type="date" name="to_date" id="toDate" class="form-control" required>
          </div>
        </div>
        <div class="alert alert-light small mt-2 mb-3" id="dayPreview">Working days: —</div>
        <div class="mb-3">
          <label class="form-label">Reason *</label>
          <textarea name="reason" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3" id="attachmentField">
          <label class="form-label">Medical certificate (required for sick leave)</label>
          <input type="file" name="attachment" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
        </div>
      </div>
      <div class="card-footer"><button class="btn btn-primary"><i class="bi bi-send"></i> Submit Request</button></div>
    </form>
  </div>

  <div class="col-lg-5">
    <div class="card">
      <div class="card-header fw-semibold">Your Balance</div>
      <div class="card-body">
        <?php foreach (['sick' => 'Sick', 'annual' => 'Annual', 'casual' => 'Casual'] as $k => $l): $b = $balance[$k]; ?>
        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
          <span><?= $l ?> Leave</span>
          <span class="badge bg-primary"><?= $b['total'] - $b['used'] ?> left</span>
        </div>
        <?php endforeach; ?>
        <div class="small text-muted mt-3">
          <i class="bi bi-info-circle"></i> Weekends and public holidays are excluded automatically.
          Leaves longer than <?= LEAVE_BOSS_THRESHOLD ?> days require additional approval by the Boss.
        </div>
      </div>
    </div>
  </div>
</div>

<script>
$(function(){
  $('#leaveType').on('change', function(){
    $('#attachmentField').toggle($(this).val()==='sick');
  }).trigger('change');

  function calcDays(){
    const from=$('#fromDate').val(), to=$('#toDate').val();
    if(!from || !to){ $('#dayPreview').text('Working days: —'); return; }
    $.get(<?= json_encode(url('leave/days')) ?>, {from:from,to:to}, function(r){ $('#dayPreview').text('Working days: '+r.days); });
  }
  $('#fromDate, #toDate').on('change', calcDays);
});
</script>