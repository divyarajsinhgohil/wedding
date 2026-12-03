<?php
require_once __DIR__ . '/../includes/auth_check.php';

$id     = (int)($_GET['id'] ?? 0);
$action = $_GET['action'] ?? 'status';
$status = $_GET['status'] ?? '';
$csrf   = $_GET['csrf'] ?? '';

if ($id > 0 && verify_csrf($csrf)) {
    $pdo = getDB();
    if ($action === 'featured') {
        $pdo->prepare("UPDATE services SET is_featured = IF(is_featured = 1, 0, 1) WHERE id = ?")->execute([$id]);
        set_flash('success', 'Service featured status updated.');
    } elseif (in_array($status, ['active', 'inactive', 'pending'], true)) {
        $pdo->prepare("UPDATE services SET status = ? WHERE id = ?")->execute([$status, $id]);
        set_flash('success', 'Service status updated.');
    }
} else {
    set_flash('danger', 'Invalid service action.');
}

redirect(ADMIN_URL . '/services/services.php');
