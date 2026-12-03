<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../../config/migrate.php';

$pageTitle = 'Edit Wedding Feature';
$pdo = getDB();
ensure_feature_request_tables($pdo);

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM wedding_features WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$feature = $stmt->fetch();

if (!$feature) {
    set_flash('danger', 'Feature not found.');
    redirect(ADMIN_URL . '/features/features.php');
}

$categories = $pdo->query("SELECT id, name FROM categories WHERE status = 'active' ORDER BY name ASC")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token.';
    } else {
        $categoryId  = (int)($_POST['category_id'] ?? 0) ?: null;
        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $basePrice   = max(0, (float)($_POST['base_price'] ?? 0));
        $priceUnit   = trim($_POST['price_unit'] ?? 'per event') ?: 'per event';
        $isActive    = isset($_POST['is_active']) ? 1 : 0;

        if ($name === '') {
            $error = 'Feature name is required.';
        } else {
            $pdo->prepare("UPDATE wedding_features SET category_id = ?, name = ?, description = ?, base_price = ?, price_unit = ?, is_active = ? WHERE id = ?")
                ->execute([$categoryId, $name, $description, $basePrice, $priceUnit, $isActive, $id]);
            set_flash('success', 'Wedding feature updated.');
            redirect(ADMIN_URL . '/features/features.php');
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
                <div class="col-sm-6"><h1>Edit Wedding Feature</h1></div>
                <div class="col-sm-6 text-right">
                    <a href="<?= ADMIN_URL ?>/features/features.php" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Features
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-maroon-outline mx-auto" style="max-width: 680px;">
                <div class="card-header"><h3 class="card-title">Update Feature #<?= (int)$feature['id'] ?></h3></div>
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= e($error) ?></div>
                        <?php endif; ?>
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category_id" class="form-control">
                                <option value="">-- Select Category --</option>
                                <?php $curCat = (int)($_POST['category_id'] ?? $feature['category_id']); ?>
                                <?php foreach ($categories as $c): ?>
                                    <option value="<?= (int)$c['id'] ?>" <?= $curCat === (int)$c['id'] ? 'selected' : '' ?>>
                                        <?= e($c['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Feature Name *</label>
                            <input type="text" name="name" class="form-control" required value="<?= e($_POST['name'] ?? $feature['name']) ?>">
                        </div>
                        <div class="form-group">
                            <label>Short Description</label>
                            <input type="text" name="description" class="form-control" value="<?= e($_POST['description'] ?? $feature['description']) ?>">
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Base Price (₹) *</label>
                                <input type="number" step="0.01" min="0" name="base_price" class="form-control" required value="<?= e($_POST['base_price'] ?? $feature['base_price']) ?>">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Price Unit</label>
                                <input type="text" name="price_unit" class="form-control" value="<?= e($_POST['price_unit'] ?? $feature['price_unit']) ?>">
                            </div>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <?php $act = $_SERVER['REQUEST_METHOD'] === 'POST' ? isset($_POST['is_active']) : (bool)$feature['is_active']; ?>
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" <?= $act ? 'checked' : '' ?>>
                            <label class="custom-control-label" for="is_active">Active (Show on Customer Front-End)</label>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Update Feature</button>
                        <a href="<?= ADMIN_URL ?>/features/features.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
