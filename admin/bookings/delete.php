<?php
require_once __DIR__ . '/../includes/auth_check.php';

$id   = (int)($_GET['id'] ?? 0);
$csrf = $_GET['csrf'] ?? '';

if ($id > 0 && verify_csrf($csrf)) {
    $pdo = getDB();
    $pdo->prepare("DELETE FROM bookings WHERE id = ?")->execute([$id]);
    set_flash('success', 'Booking record deleted.');
} else {
    set_flash('danger', 'Invalid delete request.');
}

redirect(ADMIN_URL . '/bookings/bookings.php');
