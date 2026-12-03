<?php
require_once __DIR__ . '/../includes/auth_check.php';

$id   = (int)($_GET['id'] ?? 0);
$csrf = $_GET['csrf'] ?? '';

if ($id > 0 && verify_csrf($csrf)) {
    $pdo = getDB();
    $uStmt = $pdo->prepare("SELECT user_id FROM vendors WHERE id = ?");
    $uStmt->execute([$id]);
    $uid = (int)$uStmt->fetchColumn();
    if ($uid > 0) {
        $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'vendor'")->execute([$uid]);
        set_flash('success', 'Vendor account deleted.');
    }
} else {
    set_flash('danger', 'Invalid delete request.');
}

redirect(ADMIN_URL . '/vendors/vendors.php');
