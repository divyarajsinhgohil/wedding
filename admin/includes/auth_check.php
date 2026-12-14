<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/settings.php';
require_once __DIR__ . '/functions.php';

if (empty($_SESSION['admin_id']) || ($_SESSION['admin_role'] ?? '') !== 'admin') {
    set_flash('warning', 'Please sign in as an administrator to access the admin panel.');
    redirect(ADMIN_URL . '/login.php');
}
