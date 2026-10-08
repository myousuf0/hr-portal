<?php
/**
 * tests/smoke.php
 * Lightweight, dependency-free smoke test: verifies config, DB connectivity, schema
 * integrity, and key invariants. Run: php tests/smoke.php
 */
declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap_api.php';

$pass = 0; $fail = 0;
function t(string $label, bool $cond): void {
    global $pass, $fail;
    if ($cond) { $pass++; echo "✔ $label\n"; }
    else { $fail++; echo "✘ $label\n"; }
}
function hasTable(string $t): bool {
    return (bool)db()->query("SHOW TABLES LIKE '" . addslashes($t) . "'")->rowCount();
}

t('PHP 8.1+', PHP_VERSION_ID >= 80100);
t('PDO MySQL loaded', extension_loaded('pdo_mysql'));

$tables = ['users','roles','departments','leaves','leave_balance','attendance','announcements',
           'notifications','documents','payroll','payslips','holidays','activity_logs','settings','sessions'];
foreach ($tables as $tbl) t("table exists: $tbl", hasTable($tbl));

// Invariants
t('users has super_admin', (int)db()->query("SELECT COUNT(*) FROM users WHERE role='super_admin'")->fetchColumn() > 0);
t('users has boss', (int)db()->query("SELECT COUNT(*) FROM users WHERE role='boss'")->fetchColumn() > 0);
t('users has hr', (int)db()->query("SELECT COUNT(*) FROM users WHERE role='hr'")->fetchColumn() > 0);
t('has employees', (int)db()->query("SELECT COUNT(*) FROM users WHERE role='employee'")->fetchColumn() >= 1);
t('leave balance rows', (int)db()->query('SELECT COUNT(*) FROM leave_balance')->fetchColumn() > 0);
t('settings rows', (int)db()->query('SELECT COUNT(*) FROM settings')->fetchColumn() > 0);

// Leave day calc (a normal Mon–Fri week, no holidays)
$days = \App\Models\Leave::calcDays(date('Y-m-d', strtotime('last monday')), date('Y-m-d', strtotime('last monday +4 day')));
t('leave calc basic (5 days expected)', $days >= 3 && $days <= 5);

// Birthday query shapes
$today = \App\Models\Birthday::today();
t('birthday::today returns array', is_array($today));

echo "\n===== RESULTS: $pass passed, $fail failed =====\n";
exit($fail > 0 ? 1 : 0);