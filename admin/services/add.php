<?php
require_once __DIR__ . '/../includes/auth_check.php';

$pageTitle = 'Add Service Listing';
$pdo = getDB();
$error = '';

$vendors    = $pdo->query("SELECT id, business_name, city FROM vendors ORDER BY business_name ASC")->fetchAll();
$categories = $pdo->query("SELECT id, name FROM categories WHERE status = 'active' ORDER BY name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token.';
    } else {
        $vendorId    = (int)($_POST['vendor_id'] ?? 0);
        $categoryId  = (int)($_POST['category_id'] ?? 0);
        $title       = trim($_POST['title'] ?? '');
        $price       = max(0, (float)($_POST['price'] ?? 0));
        $priceUnit   = trim($_POST['price_unit'] ?? 'per event') ?: 'per event';
        $city        = trim($_POST['city'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $status      = in_array($_POST['status'] ?? 'active', ['active', 'inactive', 'pending'], true) ? $_POST['status'] : 'active';
        $isFeatured  = isset($_POST['is_featured']) ? 1 : 0;

        if ($vendorId <= 0 || $categoryId <= 0 || $title === '' || $city === '') {
            $error = 'Vendor, Category, Title, and City are required.';
        } else {
            $slug = slugify($title) . '-' . rand(100, 999);
            $stmt = $pdo->prepare("
                INSERT INTO services (vendor_id, category_id, title, slug, description, price, price_unit, city, status, is_featured)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$vendorId, $categoryId, $title, $slug, $description, $price, $priceUnit, $city, $status, $isFeatured]);
            set_flash('success', 'Service listing "' . $title . '" added.');
            redirect(ADMIN_URL . '/services/services.php');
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
                <div class="col-sm-6"><h1>Add Service Listing</h1></div>
                <div class="col-sm-6 text-right">
                    <a href="<?= ADMIN_URL ?>/services/services.php" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Services
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-maroon-outline mx-auto" style="max-width: 780px;">
                <div class="card-header"><h3 class="card-title">New Vendor Service / Specialty</h3></div>
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= e($error) ?></div>
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Vendor *</label>
                                <select name="vendor_id" class="form-control" required>
                                    <option value="">-- Select Vendor --</option>
                                    <?php foreach ($vendors as $v): ?>
                                        <option value="<?= (int)$v['id'] ?>" <?= ((int)($_POST['vendor_id'] ?? 0) === (int)$v['id']) ? 'selected' : '' ?>>
                                            <?= e($v['business_name']) ?> (<?= e($v['city']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Category *</label>
                                <select name="category_id" class="form-control" required>
                                    <option value="">-- Select Category --</option>
                                    <?php foreach ($categories as $c): ?>
                                        <option value="<?= (int)$c['id'] ?>" <?= ((int)($_POST['category_id'] ?? 0) === (int)$c['id']) ? 'selected' : '' ?>>
                                            <?= e($c['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Service / Specialty Title *</label>
                            <input type="text" name="title" class="form-control" required placeholder="e.g. Neon DJ + Punjabi Dhol Sangeet Pack" value="<?= e($_POST['title'] ?? '') ?>">
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label>Price (₹) *</label>
                                <input type="number" step="0.01" min="0" name="price" class="form-control" required value="<?= e($_POST['price'] ?? '25000') ?>">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Price Unit</label>
                                <select name="price_unit" class="form-control">
                                    <option value="per event">Per Event</option>
                                    <option value="per plate">Per Plate</option>
                                    <option value="per day">Per Day</option>
                                    <option value="fixed">Fixed Package</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>City *</label>
                                <input type="text" name="city" class="form-control" required value="<?= e($_POST['city'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Details about equipment, team size, or inclusions..."><?= e($_POST['description'] ?? '') ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="active">Active</option>
                                    <option value="pending">Pending</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group d-flex align-items-end">
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input" id="is_featured" name="is_featured" value="1">
                                    <label class="custom-control-label" for="is_featured">Featured Service</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Service</button>
                        <a href="<?= ADMIN_URL ?>/services/services.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
