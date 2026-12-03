<?php
require_once __DIR__ . '/../includes/auth_check.php';

$id   = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$csrf = $_GET['csrf'] ?? $_POST['csrf_token'] ?? '';

if ($id > 0 && verify_csrf($csrf)) {
    $pdo = getDB();
    $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
    set_flash('success', 'Category deleted successfully.');
} else {
    set_flash('danger', 'Invalid delete request.');
}

redirect(ADMIN_URL . '/category/category.php');
