<?php $title = 'My Sales & Commission'; $monthName = date('F Y', mktime(0, 0, 0, $month, 1, $year)); ?>

<?php if (!is_sales_user($user)): ?>
  <div class="card"><div class="empty-state py-4">
    <i class="bi bi-cash-coin"></i>
    <h5>This section is only for <strong>Sales</strong> staff</h5>
    <p class="text-muted">Your designation is "<?= e($user['designation'] ?? '—') ?>". Ask HR to set it to a Sales role if you sell.</p>
  </div></div>
<?php else: ?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0"><i class="bi bi-cash-coin me-2 text-success"></i>My Sales & Commission</h4>
  <span class="text-muted"><?= e($monthName) ?> · Commission rate: <strong><?= number_format($rate, 0) ?>%</strong></span>
</div>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header fw-semibold"><i class="bi bi-currency-dollar me-2 text-primary"></i>How much $ did you close this month?</div>
      <div class="card-body">
        <form method="post" action="<?= url('sales/store') ?>">
          <input type="hidden" name="_csrf" value="<?= \App\Core\Csrf::token() ?>">
          <input type="hidden" name="month" value="<?= $month ?>">
          <input type="hidden" name="year" value="<?= $year ?>">
          <div class="mb-3">
            <label class="form-label">Closed amount (USD)</label>
            <div class="input-group"><span class="input-group-text">$</span>
              <select name="amount" class="form-select" id="salesAmount">
                <option value="">Select how much you closed…</option>
                <?php foreach (\App\Controllers\SalesController::amountOptions() as $amt): ?>
                <option value="<?= $amt ?>" <?= $current && (int)$current['dollar_amount'] === (int)$amt ? 'selected' : '' ?>>
                  <?= $amt ? '$' . number_format($amt, 0) : '$0 — no sales' ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <small class="text-muted">Pick the nearest bracket, or enter an exact amount below.</small>
          </div>
          <div class="mb-3">
            <label class="form-label">Or enter exact amount ($)</label>
            <input type="number" name="exact_amount" id="exactAmount" class="form-control" min="0" step="0.01"
                   value="<?= $current ? number_format((float)$current['dollar_amount'], 2, '.', '') : '' ?>" placeholder="e.g. 2350.50">
          </div>
          <div class="alert alert-light small mb-3" id="commissionPreview">Commission preview: $0 at <?= number_format($rate, 0) ?>%</div>
          <button type="submit" class="btn btn-success"><i class="bi bi-check-lg"></i> Save My Sales</button>
          <?php if ($current): ?><span class="text-muted small ms-2">Saved: <strong>$<?= number_format((float)$current['dollar_amount'], 2) ?></strong></span><?php endif; ?>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header fw-semibold"><i class="bi bi-clipboard-data me-2 text-primary"></i><?= e($monthName) ?> Summary</div>
      <div class="card-body">
        <div class="row g-3 text-center">
          <div class="col-4"><div class="p-3 bg-light rounded">
            <div class="fw-bold fs-4 text-primary">$<?= $current ? number_format((float)$current['dollar_amount'], 0) : '0' ?></div>
            <small class="text-muted">Closed</small></div></div>
          <div class="col-4"><div class="p-3 bg-light rounded">
            <div class="fw-bold fs-4 text-success">$<?= $current ? number_format((float)$current['commission_earned'], 2) : '0.00' ?></div>
            <small class="text-muted">Commission (<?= number_format($rate, 0) ?>%)</small></div></div>
          <div class="col-4"><div class="p-3 bg-light rounded">
            <div class="fw-bold fs-4">$<?= number_format((float)($user['salary'] ?? 0), 0) ?></div>
            <small class="text-muted">Fixed Salary</small></div></div>
        </div>
        <div class="alert alert-info small mt-3 mb-0"><i class="bi bi-lightbulb"></i> Your total pay = fixed salary + commission on closed deals this month.</div>
      </div>
    </div>
  </div>
</div>

<div class="card mt-4">
  <div class="card-header fw-semibold"><i class="bi bi-clock-history me-2 text-primary"></i>Submission History</div>
  <div class="table-responsive"><table class="table data-table table-sm mb-0">
    <thead><tr><th>Month</th><th>Closed ($)</th><th>Rate</th><th>Commission</th><th>Submitted</th></tr></thead>
    <tbody>
    <?php foreach ($history as $h): ?>
      <tr>
        <td><?= e(date('F Y', mktime(0, 0, 0, $h['month'], 1, $h['year']))) ?></td>
        <td>$<?= number_format((float)$h['dollar_amount'], 2) ?></td>
        <td><?= number_format((float)$h['commission_rate'], 0) ?>%</td>
        <td class="text-success fw-semibold">$<?= number_format((float)$h['commission_earned'], 2) ?></td>
        <td class="text-muted"><?= e(time_ago($h['submitted_at'])) ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$history): ?><tr><td colspan="5"><div class="empty-state"><i class="bi bi-cash-coin"></i>No sales recorded yet. Use the form to submit this month.</div></td></tr><?php endif; ?>
    </tbody></table></div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function(){
    var rate = <?= $rate ?>;
    var sel = document.getElementById('salesAmount'), ex = document.getElementById('exactAmount'), prev = document.getElementById('commissionPreview');
    function preview(){ var amt = parseFloat(sel.value || ex.value || 0) || 0; prev.textContent = 'Commission preview: $' + (amt * rate / 100).toFixed(2) + ' at ' + rate + '%'; }
    if (sel) sel.addEventListener('change', function(){ ex.value = ''; preview(); });
    if (ex) ex.addEventListener('input', preview);
    preview();
  });
</script>
<?php endif; ?>