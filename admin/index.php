<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/includes/functions.php';

if (!empty($_SESSION['admin_id']) && ($_SESSION['admin_role'] ?? '') === 'admin') {
    redirect(ADMIN_URL . '/dashboard.php');
}
redirect(ADMIN_URL . '/login.php');
