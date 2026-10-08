<?php
/** @var array $content passed by layout render */
use App\Core\View;
$user = \App\Core\Session::user();
$role = \App\Core\Session::role();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? APP_NAME) ?> · <?= e(setting('company_name', APP_NAME)) ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css">
<link rel="stylesheet" href="<?= url('css/app.css') ?>">
</head>
<body class="app-body">
<!-- Vendor scripts load BEFORE content so inline page scripts (jQuery/Bootstrap/Chart) are available. -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<div class="app-shell">

  <!-- ===== SIDEBAR ===== -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <i class="bi bi-people-fill me-2"></i>
      <span class="brand-text"><?= e(setting('company_name', 'HR Portal')) ?></span>
    </div>
    <nav class="sidebar-nav">
      <?php
      $menu = menu_for_role($role, $user);
      $current = request_path(1);
      foreach ($menu as $item):
          $itemRoot = strtok($item['path'], '/');
          $active = ($item['path'] === $current || $itemRoot === $current);
      ?>
      <a class="nav-item <?= $active ? 'active' : '' ?>" href="<?= url($item['path']) ?>">
        <i class="bi <?= $item['icon'] ?> me-2"></i><span><?= e($item['label']) ?></span>
      </a>
      <?php endforeach; ?>
      <a class="nav-item" href="<?= url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i><span>Logout</span></a>
    </nav>
  </aside>

  <!-- ===== MAIN ===== -->
  <main class="main-area">
    <!-- Topbar -->
    <header class="topbar">
      <button class="btn btn-light d-lg-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
      <div class="topbar-search">
        <i class="bi bi-search"></i>
        <input id="globalSearch" class="form-control" placeholder="Search people…" autocomplete="off">
        <div id="searchResults" class="search-dropdown d-none"></div>
      </div>

      <?php if ($role === 'employee'): ?>
      <button class="btn btn-sm btn-outline-success ms-auto me-2" id="checkinBtn">
        <i class="bi bi-box-arrow-in-right"></i> Check In
      </button>
      <?php endif; ?>

      <div class="topbar-right">
        <!-- Notifications bell -->
        <div class="dropdown">
          <button class="btn btn-light position-relative" data-bs-toggle="dropdown" aria-label="Notifications">
            <i class="bi bi-bell"></i>
            <span class="badge bg-danger rounded-pill notif-badge d-none" id="notifBadge">0</span>
          </button>
          <div class="dropdown-menu dropdown-menu-end notif-menu" id="notifMenu">
            <h6 class="dropdown-header d-flex justify-content-between">
              Notifications
              <a href="#" id="markAllRead" class="small text-primary">Mark all read</a>
            </h6>
            <div id="notifList"><div class="dropdown-item text-muted">Loading…</div></div>
            <a class="dropdown-item text-center small text-primary" href="<?= url('notification') ?>">View all</a>
          </div>
        </div>

        <!-- Profile dropdown -->
        <div class="dropdown">
          <button class="btn d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-label="Account menu">
            <img class="avatar" src="<?= avatar_url($user) ?>" alt="avatar">
            <span class="d-none d-md-inline">
              <strong><?= e($user['name']) ?></strong><br>
              <small class="text-muted"><?= e(humanize($role)) ?></small>
            </span>
            <i class="bi bi-chevron-down"></i>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="<?= url('profile') ?>"><i class="bi bi-person"></i> My Profile</a></li>
            <li><a class="dropdown-item" href="<?= url('notification') ?>"><i class="bi bi-bell"></i> Notifications</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="<?= url('logout') ?>"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
          </ul>
        </div>
      </div>
    </header>

    <!-- Content -->
    <div class="content">
      <?= flash_toasts() ?>
      <?= $content ?? '' ?>
    </div>
  </main>
</div>

<!-- Birthday popup (today's) -->
<?= view_file_if('partials/birthday_popup', ['today' => \App\Models\Birthday::today()]) ?>

<?= $_js ?? '' ?>
<script>
  window._csrf = <?= json_encode(\App\Core\Csrf::token()) ?>;
  window._appUrl = <?= json_encode(APP_URL) ?>;
</script>
<script src="<?= url('js/app.js') ?>"></script>
</body>
</html>