<?php
// Application Configuration Constants for WedEase - Wedding Planner

define('APP_NAME', 'WedEase');
define('APP_TAGLINE', 'Wedding Planner & Event Management');

// Base URLs (adjust if hosted in a different subfolder)
define('BASE_URL', '/wedding');
define('ADMIN_URL', BASE_URL . '/admin');
define('ADMINLTE_URL', ADMIN_URL . '/assets/adminlte');
define('UPLOADS_URL', BASE_URL . '/uploads');

// Filesystem Paths
define('ROOT_PATH', dirname(__DIR__));
define('UPLOADS_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'uploads');

// Database Configuration
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'wedease_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
