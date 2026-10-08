<?php $title = 'Leave Calendar'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Team Leave Calendar</h4>
  <form class="d-flex gap-2" method="get">
    <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
      <option value="">All departments</option>
      <?php foreach ($departments as $d): ?>
      <option value="<?= $d['id'] ?>" <?= (string)query('department_id') === (string)$d['id'] ? 'selected' : '' ?>><?= e($d['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </form>
</div>

<div class="card"><div class="card-body"><div id="leaveCalendar"></div></div></div>

<script>
$(function(){
  const events = <?= json_encode(array_map(fn($l) => [
    'title' => $l['name'] . ' (' . LEAVE_TYPES[$l['type']] . ')',
    'start' => $l['from_date'], 'end' => date('Y-m-d', strtotime($l['to_date'] . ' +1 day')),
    'color' => ['sick'=>'#dc3545','annual'=>'#1f4e8c','casual'=>'#1d9e6a'][$l['type']]
  ], $team)) ?>;
  new FullCalendar.Calendar(document.getElementById('leaveCalendar'), {
    initialView:'dayGridMonth', height:'auto', events:events, headerToolbar:{
      left:'prev,next today', center:'title', right:'dayGridMonth,listWeek'}
  }).render();
});
</script>