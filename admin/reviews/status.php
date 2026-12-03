<?php
require_once __DIR__ . '/../includes/auth_check.php';

$id     = (int)($_GET['id'] ?? 0);
$status = $_GET['status'] ?? '';
$csrf   = $_GET['csrf'] ?? '';

if ($id > 0 && in_array($status, ['pending', 'approved', 'rejected'], true) && verify_csrf($csrf)) {
    $pdo = getDB();
    $pdo->prepare("UPDATE reviews SET status = ? WHERE id = ?")->execute([$status, $id]);
    set_flash('success', 'Review status updated.');
} else {
    set_flash('danger', 'Invalid review action.');
}

redirect(ADMIN_URL . '/reviews/reviews.php');
