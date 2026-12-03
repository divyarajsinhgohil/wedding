<?php
require_once __DIR__ . '/../includes/auth_check.php';

$pageTitle = 'Edit Vendor';
$pdo = getDB();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT v.*, u.name AS owner_name, u.email, u.phone
    FROM vendors v
    JOIN users u ON u.id = v.user_id
    WHERE v.id = ? LIMIT 1
");
$stmt->execute([$id]);
$vendor = $stmt->fetch();

if (!$vendor) {
    set_flash('danger', 'Vendor not found.');
    redirect(ADMIN_URL . '/vendors/vendors.php');
}

$categories = $pdo->query("SELECT id, name FROM categories WHERE status = 'active' ORDER BY name ASC")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token.';
    } else {
        $businessName   = trim($_POST['business_name'] ?? '');
        $ownerName      = trim($_POST['owner_name'] ?? '');
        $phone          = trim($_POST['phone'] ?? '');
        $categoryId     = (int)($_POST['category_id'] ?? 0) ?: null;
        $city           = trim($_POST['city'] ?? '');
        $address        = trim($_POST['address'] ?? '');
        $description    = trim($_POST['description'] ?? '');
        $experience     = max(0, (int)($_POST['experience_years'] ?? 1));
        $startingPrice  = max(0, (float)($_POST['starting_price'] ?? 0));
        $commissionPct  = max(0, min(100, (float)($_POST['commission_percent'] ?? 10)));
        $approvalStatus = in_array($_POST['approval_status'] ?? 'approved', ['pending', 'approved', 'rejected'], true) ? $_POST['approval_status'] : 'approved';
        $isFeatured     = isset($_POST['is_featured']) ? 1 : 0;

        if ($businessName === '' || $city === '') {
            $error = 'Business Name and City are required.';
        } else {
            $pdo->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?")
                ->execute([$ownerName ?: $businessName, $phone, $vendor['user_id']]);

            $pdo->prepare("
                UPDATE vendors
                SET business_name = ?, category_id = ?, city = ?, address = ?, description = ?,
                    experience_years = ?, starting_price = ?, commission_percent = ?, approval_status = ?, is_featured = ?
                WHERE id = ?
            ")->execute([$businessName, $categoryId, $city, $address, $description, $experience, $startingPrice, $commissionPct, $approvalStatus, $isFeatured, $id]);

            set_flash('success', 'Vendor updated successfully.');
            redirect(ADMIN_URL . '/vendors/vendors.php');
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
                <div class="col-sm-6"><h1>Edit Vendor</h1></div>
                <div class="col-sm-6 text-right">
                    <a href="<?= ADMIN_URL ?>/vendors/vendors.php" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Vendors
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-maroon-outline mx-auto" style="max-width: 820px;">
                <div class="card-header"><h3 class="card-title">Update Vendor #<?= (int)$vendor['id'] ?></h3></div>
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= e($error) ?></div>
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Business Name *</label>
                                <input type="text" name="business_name" class="form-control" required value="<?= e($_POST['business_name'] ?? $vendor['business_name']) ?>">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Owner Name</label>
                                <input type="text" name="owner_name" class="form-control" value="<?= e($_POST['owner_name'] ?? $vendor['owner_name']) ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Email</label>
                                <input type="email" class="form-control" value="<?= e($vendor['email']) ?>" disabled>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control" value="<?= e($_POST['phone'] ?? $vendor['phone']) ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label>Category</label>
                                <select name="category_id" class="form-control">
                                    <option value="">-- Select Category --</option>
                                    <?php $curCat = (int)($_POST['category_id'] ?? $vendor['category_id']); ?>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= (int)$cat['id'] ?>" <?= $curCat === (int)$cat['id'] ? 'selected' : '' ?>>
                                            <?= e($cat['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>City *</label>
                                <input type="text" name="city" class="form-control" required value="<?= e($_POST['city'] ?? $vendor['city']) ?>">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Starting Price (₹)</label>
                                <input type="number" step="0.01" min="0" name="starting_price" class="form-control" value="<?= e($_POST['starting_price'] ?? $vendor['starting_price']) ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label>Address</label>
                                <input type="text" name="address" class="form-control" value="<?= e($_POST['address'] ?? $vendor['address']) ?>">
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Commission (%)</label>
                                <input type="number" step="0.5" min="0" max="100" name="commission_percent" class="form-control" value="<?= e($_POST['commission_percent'] ?? ($vendor['commission_percent'] ?? 10)) ?>">
                            </div>
                            <div class="col-md-2 form-group">
                                <label>Exp (Yrs)</label>
                                <input type="number" min="0" name="experience_years" class="form-control" value="<?= e($_POST['experience_years'] ?? $vendor['experience_years']) ?>">
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Approval Status</label>
                                <?php $curSt = $_POST['approval_status'] ?? $vendor['approval_status']; ?>
                                <select name="approval_status" class="form-control">
                                    <option value="approved" <?= $curSt === 'approved' ? 'selected' : '' ?>>Approved</option>
                                    <option value="pending" <?= $curSt === 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="rejected" <?= $curSt === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Specialty &amp; Description</label>
                            <textarea name="description" class="form-control" rows="3"><?= e($_POST['description'] ?? $vendor['description']) ?></textarea>
                        </div>

                        <div class="custom-control custom-checkbox">
                            <?php $feat = $_SERVER['REQUEST_METHOD'] === 'POST' ? isset($_POST['is_featured']) : (bool)$vendor['is_featured']; ?>
                            <input type="checkbox" class="custom-control-input" id="is_featured" name="is_featured" value="1" <?= $feat ? 'checked' : '' ?>>
                            <label class="custom-control-label" for="is_featured">Mark as Featured Vendor</label>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Update Vendor</button>
                        <a href="<?= ADMIN_URL ?>/vendors/vendors.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
