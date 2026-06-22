<?php
/**
 * Global configuration & bootstrap settings.
 * Loaded first by includes/bootstrap.php on every page (fulfils the
 * "session_start() at the top of every page" requirement, since every
 * page requires bootstrap.php as its very first line).
 */

session_start();

error_reporting(E_ALL);
ini_set('display_errors', '1'); // set to '0' once the project is graded/deployed

// ---- Database credentials ----
define('DB_HOST', 'localhost');
define('DB_NAME', 'national_health_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// ---- App settings ----
// IMPORTANT: this must match the folder name you placed the project in
// under htdocs (XAMPP) / www (Laragon). Example: if the path is
// C:/xampp/htdocs/national-health-db, leave this as is.
define('BASE_URL', '/national-health-db');

define('APP_NAME', 'National Health Database System');
define('APP_NAME_AR', 'النظام القومي لقواعد البيانات الصحية');
