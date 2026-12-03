<?php
require_once __DIR__ . '/../includes/auth_check.php';

$id     = (int)($_GET['id'] ?? 0);
$action = $_GET['action'] ?? 'approval';
$status = $_GET['status'] ?? '';
$csrf   = $_GET['csrf'] ?? '';

if ($id > 0 && verify_csrf($csrf)) {
    $pdo = getDB();
    if ($action === 'featured') {
        $pdo->prepare("UPDATE vendors SET is_featured = IF(is_featured = 1, 0, 1) WHERE id = ?")->execute([$id]);
        set_flash('success', 'Vendor featured status updated.');
    } elseif (in_array($status, ['approved', 'rejected', 'pending'], true)) {
        $pdo->prepare("UPDATE vendors SET approval_status = ? WHERE id = ?")->execute([$status, $id]);
        set_flash('success', 'Vendor approval status updated to ' . ucfirst($status) . '.');
    }
} else {
    set_flash('danger', 'Invalid vendor action.');
}

redirect(ADMIN_URL . '/vendors/vendors.php');
