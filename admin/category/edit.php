<?php
require_once __DIR__ . '/../includes/auth_check.php';

$pageTitle = 'Edit Category';
$pdo = getDB();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$cat = $stmt->fetch();

if (!$cat) {
    set_flash('danger', 'Category not found.');
    redirect(ADMIN_URL . '/category/category.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token.';
    } else {
        $name        = trim($_POST['name'] ?? '');
        $icon        = trim($_POST['icon'] ?? 'fas fa-heart') ?: 'fas fa-heart';
        $description = trim($_POST['description'] ?? '');
        $status      = in_array($_POST['status'] ?? 'active', ['active', 'inactive'], true) ? $_POST['status'] : 'active';

        if ($name === '') {
            $error = 'Category name is required.';
        } else {
            $slug = slugify($name);
            $upd = $pdo->prepare("UPDATE categories SET name = ?, slug = ?, icon = ?, description = ?, status = ? WHERE id = ?");
            $upd->execute([$name, $slug, $icon, $description, $status, $id]);
            set_flash('success', 'Category updated successfully.');
            redirect(ADMIN_URL . '/category/category.php');
        }
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Edit Category</h1></div>
                <div class="col-sm-6 text-right">
                    <a href="<?= ADMIN_URL ?>/category/category.php" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Categories
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-maroon-outline mx-auto" style="max-width: 650px;">
                <div class="card-header"><h3 class="card-title">Update Category #<?= (int)$cat['id'] ?></h3></div>
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= e($error) ?></div>
                        <?php endif; ?>
                        <div class="form-group">
                            <label>Category Name *</label>
                            <input type="text" name="name" class="form-control" required value="<?= e($_POST['name'] ?? $cat['name']) ?>">
                        </div>
                        <div class="form-group">
                            <label>FontAwesome Icon Class</label>
                            <input type="text" name="icon" class="form-control" value="<?= e($_POST['icon'] ?? $cat['icon']) ?>">
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3"><?= e($_POST['description'] ?? $cat['description']) ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <?php $curStatus = $_POST['status'] ?? $cat['status']; ?>
                                <option value="active" <?= $curStatus === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $curStatus === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Update Category</button>
                        <a href="<?= ADMIN_URL ?>/category/category.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
