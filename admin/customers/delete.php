<?php
require_once __DIR__ . '/../includes/auth_check.php';

$id   = (int)($_GET['id'] ?? 0);
$csrf = $_GET['csrf'] ?? '';

if ($id > 0 && verify_csrf($csrf)) {
    $pdo = getDB();
    $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'customer'")->execute([$id]);
    set_flash('success', 'Customer account deleted.');
} else {
    set_flash('danger', 'Invalid delete request.');
}

redirect(ADMIN_URL . '/customers/customers.php');
