<?php
/**
 * config/constants.php
 * Application-wide constants and helper configuration.
 */
declare(strict_types=1);

require_once __DIR__ . '/../helpers/Env.php';

define('BASE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', BASE_PATH . '/public');
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');
define('VIEWS_PATH', BASE_PATH . '/views');

define('APP_URL', Env::get('APP_URL', 'http://localhost/hr-portal/public'));
define('APP_NAME', Env::get('APP_NAME', 'HR Portal'));
define('APP_DEBUG', Env::bool('APP_DEBUG', false));

define('SESSION_NAME', Env::get('SESSION_NAME', 'HRSESSID'));
define('SESSION_LIFETIME', (int)Env::get('SESSION_LIFETIME', 7200));

define('DEFAULT_SICK', (int)Env::get('LEAVE_SICK', 10));
define('DEFAULT_ANNUAL', (int)Env::get('LEAVE_ANNUAL', 10));
define('DEFAULT_CASUAL', (int)Env::get('LEAVE_CASUAL', 10));
define('LEAVE_BOSS_THRESHOLD', (int)Env::get('LEAVE_MAX_WITHOUT_BOSS_APPROVAL', 3));

define('ENCRYPTION_KEY', Env::get('ENCRYPTION_KEY', ''));

const USER_ROLES = ['super_admin', 'boss', 'hr', 'employee'];
const LEAVE_TYPES = ['sick' => 'Sick Leave', 'annual' => 'Annual Leave', 'casual' => 'Casual Leave'];
const LEAVE_STATUS = ['pending', 'hr_approved', 'boss_pending', 'approved', 'rejected', 'cancelled'];
const EMPLOYEE_STATUS = ['Active', 'Probation', 'Resigned', 'Terminated'];