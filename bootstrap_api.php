<?php
/**
 * bootstrap_api.php
 * Slim bootstrap for the API entry point (env, DB, autoload — no HTML routing).
 */
declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/helpers/Env.php';
Env::load(__DIR__ . '/.env');
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/autoload.php';
require_once __DIR__ . '/helpers/functions.php';

App\Core\Session::start();