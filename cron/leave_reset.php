<?php
/**
 * cron/leave_reset.php
 * Resets leave_balance used-quotas on Jan 1 (configurable). Creates fresh rows for the new year.
 * Idempotent — safe to run on Jan 1 (and can be scheduled daily as a guard).
 * Crontab: 0 0 1 1 * php /path/hr-portal/cron/leave_reset.php
 */
declare(strict_types=1);

require dirname(__DIR__) . '/helpers/Env.php';
Env::load(dirname(__DIR__) . '/.env');
require dirname(__DIR__) . '/config/constants.php';
require dirname(__DIR__) . '/config/database.php';

$pdo = db();
$year = (int)date('Y');
$sick   = (int)setting('leave_sick', DEFAULT_SICK);
$annual = (int)setting('leave_annual', DEFAULT_ANNUAL);
$casual = (int)setting('leave_casual', DEFAULT_CASUAL);

// For every active user without a balance row for this year, create one.
$pdo->prepare(
    "INSERT IGNORE INTO leave_balance (user_id, year, sick_total, sick_used, annual_total, annual_used, casual_total, casual_used)
     SELECT id, ?, ?, 0, ?, 0, ?, 0 FROM users WHERE status IN ('Active','Probation')"
)->execute([$year, $sick, $annual, $casual]);

echo "[" . date('c') . "] Leave balances initialized for $year (Sick $sick / Annual $annual / Casual $casual).\n";