<?php
/**
 * App\Controllers\SettingController
 * Super Admin: system settings, holidays, departments, roles, audit logs, backup.
 */
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Csrf;
use App\Core\Session;

class SettingController extends BaseController
{
    public function index(): void
    {
        $this->requireRole(['super_admin']);
        $tab = query('tab', 'general');
        $settings = self::settingsMap();
        $holidays = db()->query('SELECT * FROM holidays ORDER BY date')->fetchAll();
        $departments = db()->query('SELECT d.*, u.name AS head_name FROM departments d LEFT JOIN users u ON u.id=d.head_id ORDER BY d.name')->fetchAll();
        $roles = db()->query('SELECT * FROM roles ORDER BY id')->fetchAll();
        $logs = db()->query('SELECT a.*, u.name FROM activity_logs a LEFT JOIN users u ON u.id=a.user_id ORDER BY a.created_at DESC LIMIT 200')->fetchAll();
        $this->view('admin/settings', compact('tab', 'settings', 'holidays', 'departments', 'roles', 'logs'));
    }

    public function save(): void
    {
        $this->requireRole(['super_admin']);
        Csrf::abortIfInvalid();
        foreach ($_POST as $key => $value) {
            if (in_array($key, ['_csrf'], true)) continue;
            set_setting($key, trim((string)$value));
        }
        $this->logAction('settings_updated');
        $this->flash('success', 'Settings saved.');
        redirect('setting');
    }

    public function addHoliday(): void
    {
        $this->requireRole(['super_admin']);
        Csrf::abortIfInvalid();
        db()->prepare('INSERT INTO holidays (name, date) VALUES (?,?)')
            ->execute([post('name'), post('date')]);
        $this->flash('success', 'Holiday added.');
        redirect('setting?tab=holidays');
    }

    public function deleteHoliday(int $id): void
    {
        $this->requireRole(['super_admin']);
        Csrf::abortIfInvalid();
        db()->prepare('DELETE FROM holidays WHERE id = ?')->execute([$id]);
        $this->flash('success', 'Holiday removed.');
        redirect('setting?tab=holidays');
    }

    public function addDepartment(): void
    {
        $this->requireRole(['super_admin']);
        Csrf::abortIfInvalid();
        db()->prepare('INSERT INTO departments (name) VALUES (?)')->execute([post('name')]);
        $this->flash('success', 'Department added.');
        redirect('setting?tab=departments');
    }

    /** Create a Boss or HR account (Super Admin). */
    public function addStaff(): void
    {
        $this->requireRole(['super_admin']);
        Csrf::abortIfInvalid();
        $role = post('role');
        if (!in_array($role, ['boss', 'hr'], true)) {
            $this->flash('danger', 'Invalid role.'); redirect('setting?tab=accounts');
        }
        $plain = post('password', random_token(8));
        $hash = password_hash($plain, PASSWORD_BCRYPT);
        $prefix = $role === 'boss' ? 'BOSS-' : 'HR-';
        $n = (int)db()->query("SELECT COUNT(*) FROM users WHERE role='$role'")->fetchColumn() + 1;
        $employeeId = $prefix . str_pad((string)$n, 3, '0', STR_PAD_LEFT);
        db()->prepare("INSERT INTO users (employee_id, name, email, password, role, designation, status)
                       VALUES (?,?,?,?,?,?,?)")->execute([
            $employeeId, post('name'), strtolower(post('email')), $hash, $role,
            $role === 'boss' ? 'Chief Executive Officer' : 'HR Manager', 'Active']);
        $this->logAction('staff_account_created', $role);
        $this->flash('success', "$role account created. ID: $employeeId • Temp password: <code>" . e($plain) . "</code>");
        redirect('setting?tab=accounts');
    }

    /** Backup DB → downloadable SQL snapshot. */
    public function backup(): void
    {
        $this->requireRole(['super_admin']);
        $file = $this->dumpDatabase();
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="hr-backup-' . date('Ymd-His') . '.sql"');
        readfile($file);
        exit;
    }

    private function dumpDatabase(): string
    {
        $dir = UPLOAD_PATH . '/backups';
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        $out = '-- HR PORTAL BACKUP ' . date('c') . "\n";
        $tables = db()->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN);
        foreach ($tables as $table) {
            $out .= "DROP TABLE IF EXISTS `$table`;\n";
            $create = db()->query("SHOW CREATE TABLE `$table`")->fetch(\PDO::FETCH_ASSOC);
            $out .= array_values($create)[1] . ";\n";
            $rows = db()->query("SELECT * FROM `$table`")->fetchAll(\PDO::FETCH_NUM);
            foreach ($rows as $row) {
                $vals = array_map(static function ($v) {
                    return $v === null ? 'NULL' : db()->quote((string)$v);
                }, $row);
                $out .= "INSERT INTO `$table` VALUES (" . implode(',', $vals) . ");\n";
            }
            $out .= "\n";
        }
        $file = $dir . '/backup-' . date('Ymd-His') . '.sql';
        file_put_contents($file, $out);
        return $file;
    }

    private static function settingsMap(): array
    {
        $rows = db()->query('SELECT `key`, `value` FROM settings')->fetchAll();
        $map = [];
        foreach ($rows as $r) {
            $map[$r['key']] = $r['value'];
        }
        return $map;
    }
}