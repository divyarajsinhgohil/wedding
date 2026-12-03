<?php
require_once __DIR__ . '/../includes/auth_check.php';

$id     = (int)($_GET['id'] ?? 0);
$status = $_GET['status'] ?? '';
$csrf   = $_GET['csrf'] ?? '';

if ($id > 0 && in_array($status, ['active', 'inactive', 'blocked'], true) && verify_csrf($csrf)) {
    $pdo = getDB();
    $pdo->prepare("UPDATE users SET status = ? WHERE id = ? AND role = 'customer'")->execute([$status, $id]);
    set_flash('success', 'Customer status updated.');
} else {
    set_flash('danger', 'Invalid status update request.');
}

redirect(ADMIN_URL . '/customers/customers.php');
