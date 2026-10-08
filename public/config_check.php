<?php
/**
 * public/config_check.php
 * Quick environment/requirements checker. Delete or protect in production.
 * Visit: {APP_URL}/config_check.php
 */
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>HR Portal — Config Check</title>
<style>body{font-family:Segoe UI,Arial;max-width:720px;margin:40px auto;padding:0 16px;color:#222}
.ok{color:#1d9e6a}.bad{color:#dc3545;font-weight:bold}.box{border:1px solid #ddd;border-radius:8px;padding:14px;margin:10px 0}
pre{background:#f4f6f9;padding:10px;border-radius:6px;overflow:auto}</style></head><body>
<h2>🔧 HR Portal — Config Check</h2>
<?php
function check(string $label, bool $ok, string $hint = ''): void {
    echo '<div class="box"><strong class="'.($ok?'ok':'bad').'">'.($ok?'✔':'✘').' '.htmlspecialchars($label).'</strong>'
        .($hint?' <span class="bad" style="font-weight:normal">'.htmlspecialchars($hint).'</span>':'').'</div>';
}
check('PHP >= 8.1', PHP_VERSION_ID >= 80100, 'PHP '.PHP_VERSION.' detected');
check('PDO MySQL', extension_loaded('pdo_mysql'));
check('JSON', extension_loaded('json'));
check('mbstring', extension_loaded('mbstring'));
check('fileinfo', extension_loaded('fileinfo'));
check('bcrypt (password_hash)', function_exists('password_hash'));

// Try to connect
try {
    require dirname(__DIR__).'/bootstrap_api.php';
    fetch_all_wrapper();
    db()->query('SELECT 1');
    check('Database connection', true);
    check('Tables exist', (db()->query("SHOW TABLES LIKE 'users'")->rowCount() > 0), 'Run database/hr_portal.sql then seed.php');
} catch (Throwable $e) {
    check('Database connection', false, 'Error: '.$e->getMessage());
}

function fetch_all_wrapper(): void {}

echo '<hr><pre>';
echo 'APP_URL   = '.APP_URL."\n";
echo 'APP_NAME  = '.APP_NAME."\n";
echo 'ENV       = '.Env::get('APP_ENV')."\n";
echo 'DB        = '.Env::get('DB_NAME').' @ '.Env::get('DB_HOST')."\n";
echo '</pre>';
?>
</body></html>