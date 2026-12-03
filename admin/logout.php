<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/includes/functions.php';

unset($_SESSION['admin_id'], $_SESSION['admin_name'], $_SESSION['admin_username'], $_SESSION['admin_role']);
set_flash('info', 'You have been signed out.');
redirect(ADMIN_URL . '/login.php');
