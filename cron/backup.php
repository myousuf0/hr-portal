<?php
/**
 * cron/backup.php
 * Scheduled database backup to uploads/backups. Keep last N backups.
 * Crontab: 0 2 * * 0 php /path/hr-portal/cron/backup.php
 */
declare(strict_types=1);

require dirname(__DIR__) . '/helpers/Env.php';
Env::load(dirname(__DIR__) . '/.env');
require dirname(__DIR__) . '/config/constants.php';
require dirname(__DIR__) . '/config/database.php';

$pdo = db();
$dir = UPLOAD_PATH . '/backups';
if (!is_dir($dir)) @mkdir($dir, 0775, true);

$out = "-- HR PORTAL BACKUP " . date('c') . "\n";
foreach ($pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) as $table) {
    $out .= "DROP TABLE IF EXISTS `$table`;\n";
    $create = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_ASSOC);
    $out .= array_values($create)[1] . ";\n";
    foreach ($pdo->query("SELECT * FROM `$table`")->fetchAll(PDO::FETCH_NUM) as $row) {
        $vals = array_map(static fn($v) => $v === null ? 'NULL' : $pdo->quote((string)$v), $row);
        $out .= "INSERT INTO `$table` VALUES (" . implode(',', $vals) . ");\n";
    }
    $out .= "\n";
}
$file = $dir . '/backup-' . date('Ymd-His') . '.sql';
file_put_contents($file, $out);
echo "Backup written: $file\n";

// Prune: keep newest 14.
$files = glob($dir . '/backup-*.sql') ?: [];
usort($files, fn($a, $b) => filemtime($b) <=> filemtime($a));
foreach (array_slice($files, 14) as $old) {
    @unlink($old);
}
echo "Pruned old backups. Total kept: " . min(14, count($files)) . "\n";