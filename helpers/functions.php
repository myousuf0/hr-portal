<?php
/**
 * helpers/functions.php
 * Global helper functions.
 */
declare(strict_types=1);

/** Escape for HTML output. */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/** Build an app URL. */
function url(string $path = ''): string
{
    return APP_URL . '/' . ltrim($path, '/');
}

/** Redirect and stop. */
function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

/** Generate a random secure token. */
function random_token(int $len = 32): string
{
    return bin2hex(random_bytes($len));
}

/** Humanize a snake/dash string → "Some Name". */
function humanize(string $s): string
{
    return ucwords(str_replace(['_', '-'], ' ', $s));
}

/** Read $_POST field with default. */
function post(string $key, $default = '')
{
    return $_POST[$key] ?? $default;
}

/** Read $_GET field with default. */
function query(string $key, $default = '')
{
    return $_GET[$key] ?? $default;
}

/** Format a date Y-m-d → d M Y. */
function fmt_date(?string $date, string $format = 'd M Y'): string
{
    if (!$date) {
        return '—';
    }
    $ts = strtotime($date);
    return $ts ? date($format, $ts) : '—';
}

/** Greeting based on time of day. */
function greeting(): string
{
    $h = (int)date('G');
    if ($h < 12) return 'Good morning';
    if ($h < 17) return 'Good afternoon';
    return 'Good evening';
}

/** Time ago string. */
function time_ago(?string $datetime): string
{
    if (!$datetime) return '—';
    $ts = strtotime($datetime);
    $diff = time() - $ts;
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff / 60) . ' min ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hr ago';
    return date('M j', $ts);
}

/** Role badge color. */
function role_badge_class(string $role): string
{
    return match ($role) {
        'super_admin' => 'bg-dark',
        'boss'        => 'bg-primary',
        'hr'          => 'bg-success',
        default       => 'bg-secondary',
    };
}

/** Leave status badge color. */
function status_badge_class(string $status): string
{
    return match ($status) {
        'approved', 'active', 'Active', 'present', 'Present', 'verified' => 'bg-success',
        'pending', 'Probation', 'half_day', 'Half Day', 'wfh', 'WFH', 'hr_approved' => 'bg-warning text-dark',
        'rejected', 'Terminated', 'Resigned', 'late', 'Late', 'absent', 'Absent' => 'bg-danger',
        'boss_pending', 'holiday', 'Holiday' => 'bg-info',
        'cancelled' => 'bg-secondary',
        default => 'bg-secondary',
    };
}

/** Initialize leave balance row for a user in a year. */
function ensure_leave_balance(int $userId, int $year = 0): void
{
    $year = $year ?: (int)date('Y');
    $pdo = db();
    $stmt = $pdo->prepare('SELECT id FROM leave_balance WHERE user_id = ? AND year = ?');
    $stmt->execute([$userId, $year]);
    if (!$stmt->fetchColumn()) {
        $pdo->prepare(
            'INSERT INTO leave_balance
             (user_id, year, sick_total, sick_used, annual_total, annual_used, casual_total, casual_used)
             VALUES (?, ?, ?, 0, ?, 0, ?, 0)'
        )->execute([$userId, $year, DEFAULT_SICK, DEFAULT_ANNUAL, DEFAULT_CASUAL]);
    }
}

/** Read-only settings fetch (cached). */
function setting(string $key, $default = null)
{
    return App\Core\Config::setting($key, $default);
}

/** Write a configurable setting. */
function set_setting(string $key, $value): void
{
    $pdo = db();
    $stmt = $pdo->prepare('INSERT INTO settings (`key`, `value`) VALUES (?, ?)
                           ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)');
    $stmt->execute([$key, $value]);
}

/** Role-based sidebar menu definition. */
function menu_for_role(string $role, ?array $user = null): array
{
    $all = [
        ['path' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'bi-speedometer2'],
        ['path' => 'employee', 'label' => 'Employees', 'icon' => 'bi-people'],
        ['path' => 'leave', 'label' => 'Leaves', 'icon' => 'bi-calendar2-minus'],
        ['path' => 'attendance', 'label' => 'Attendance', 'icon' => 'bi-clock-history'],
        ['path' => 'birthday/calendar', 'label' => 'Birthdays', 'icon' => 'bi-cake2'],
        ['path' => 'payroll', 'label' => 'Payroll', 'icon' => 'bi-cash-stack'],
        ['path' => 'document', 'label' => 'Documents', 'icon' => 'bi-folder2-open'],
        ['path' => 'announcement', 'label' => 'Announcements', 'icon' => 'bi-megaphone'],
        ['path' => 'report', 'label' => 'Reports', 'icon' => 'bi-graph-up'],
        ['path' => 'setting', 'label' => 'Settings', 'icon' => 'bi-gear'],
        ['path' => 'sales', 'label' => 'My Sales / Commission', 'icon' => 'bi-cash-coin'],
    ];
    $allowed = [
        'employee'    => [0, 2, 3, 4, 5, 6, 7],
        'hr'          => [0, 1, 2, 3, 4, 5, 6, 7, 8],
        'boss'        => [0, 1, 2, 3, 4, 5, 6, 7, 8],
        'super_admin' => [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
    ];
    $out = [];
    foreach (($allowed[$role] ?? [0]) as $i) {
        $out[] = $all[$i];
    }
    // Sales staff (and non-employee viewers) get the Sales item.
    if ($role === 'employee' && is_sales_user($user)) {
        $out[] = $all[10];
    }
    return $out;
}

/** First segment of the current request path (for active menu). */
function request_path(int $index = 1): string
{
    $p = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '', '/');
    $seg = array_values(array_filter(explode('/', $p)));
    // skip leading "public"
    while ($seg && strtolower($seg[0]) === 'public') {
        array_shift($seg);
    }
    return $seg[$index - 1] ?? '';
}

/** Avatar URL from profile_pic or a placeholder initials service. */
function avatar_url(?array $user): string
{
    if (!empty($user['profile_pic'])) {
        return url('uploads/profiles/' . basename($user['profile_pic']));
    }
    $name = urlencode($user['name'] ?? 'U');
    return "https://ui-avatars.com/api/?name=$name&background=1f4e8c&color=fff&size=80";
}

/** Render one-time flash toasts. */
function flash_toasts(): string
{
    $flashes = \App\Core\Session::flushFlashes();
    $icons = ['success' => 'bi-check-circle-fill text-success', 'danger' => 'bi-x-circle-fill text-danger',
              'warning' => 'bi-exclamation-triangle-fill text-warning', 'info' => 'bi-info-circle-fill text-info'];
    $html = '<div class="toast-container position-fixed top-0 end-0 p-3">';
    foreach ($flashes as $type => $msgs) {
        foreach ($msgs as $msg) {
            $icon = $icons[$type] ?? $icons['info'];
            $html .= '<div class="toast show align-items-center border-0 shadow" role="alert">
                <div class="d-flex"><div class="toast-body"><i class="bi ' . $icon . ' me-2"></i>' . $msg . '</div>
                <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button></div></div>';
        }
    }
    return $html . '</div>';
}

/** Include a view file if it exists (used for optional partials). */
function view_file_if(string $path, array $data = []): string
{
    $file = VIEWS_PATH . '/' . $path . '.php';
    if (!is_file($file)) {
        return '';
    }
    return \App\Core\View::render($path, $data);
}

/** Count pending/awaiting leaves. */
function leavePendingCount(): int
{
    $s = db()->query("SELECT COUNT(*) FROM leaves WHERE status IN ('pending','hr_approved','boss_pending')");
    return (int)$s->fetchColumn();
}

/** Human-friendly leave status label. */
function leave_status_label(string $status): string
{
    return match ($status) {
        'pending'        => 'Pending',
        'hr_approved'    => 'HR Approved · Awaiting Boss',
        'boss_pending'   => 'Awaiting Boss',
        'approved'       => 'Approved',
        'rejected'       => 'Rejected',
        'cancelled'      => 'Cancelled',
        default          => ucwords(str_replace('_', ' ', $status)),
    };
}

/** Array of holidays in a given month (date => name). Global helper. */
function holidaysInMonth(int $year, int $month): array
{
    $from = sprintf('%04d-%02d-01', $year, $month);
    $to = date('Y-m-t', strtotime($from));
    $s = db()->prepare('SELECT date, name FROM holidays WHERE date BETWEEN ? AND ?');
    $s->execute([$from, $to]);
    $map = [];
    foreach ($s->fetchAll() as $h) {
        $map[$h['date']] = $h['name'];
    }
    return $map;
}

/** True when the user's designation is a Sales role (fixed salary + commission). */
function is_sales_user(?array $user): bool
{
    return $user ? str_contains(strtolower((string)($user['designation'] ?? '')), 'sales') : false;
}

/** Clean a filename so it is safe to store. */
function safe_filename(string $name): string
{
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $base = preg_replace('/[^A-Za-z0-9_-]/', '-', pathinfo($name, PATHINFO_FILENAME));
    return $base . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
}

/** Validate & store an uploaded file. Returns path or null. */
function store_upload(?array $file, string $subdir, array $allowedExt, int $maxMB = 10): ?string
{
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    if ($file['size'] > $maxMB * 1024 * 1024) {
        throw new \RuntimeException("File exceeds {$maxMB}MB.");
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        throw new \RuntimeException('File type not allowed: .' . $ext);
    }
    $dir = UPLOAD_PATH . '/' . trim($subdir, '/');
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    $rel = trim($subdir, '/') . '/' . safe_filename($file['name']);
    $dest = UPLOAD_PATH . '/' . $rel;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new \RuntimeException('Could not store the uploaded file.');
    }
    return $rel;
}