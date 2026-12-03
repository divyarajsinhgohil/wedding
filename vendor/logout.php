<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../admin/includes/functions.php';

unset($_SESSION['vendor_user_id'], $_SESSION['vendor_id'], $_SESSION['vendor_name']);
redirect(BASE_URL . '/vendor/login.php');
