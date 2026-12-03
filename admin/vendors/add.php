<?php
require_once __DIR__ . '/../includes/auth_check.php';

$pageTitle = 'Add Vendor';
$pdo = getDB();
$error = '';

$categories = $pdo->query("SELECT id, name FROM categories WHERE status = 'active' ORDER BY name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token.';
    } else {
        $businessName   = trim($_POST['business_name'] ?? '');
        $ownerName      = trim($_POST['owner_name'] ?? '');
        $email          = trim($_POST['email'] ?? '');
        $phone          = trim($_POST['phone'] ?? '');
        $password       = $_POST['password'] ?? 'vendor@123';
        $categoryId     = (int)($_POST['category_id'] ?? 0) ?: null;
        $city           = trim($_POST['city'] ?? '');
        $address        = trim($_POST['address'] ?? '');
        $description    = trim($_POST['description'] ?? '');
        $experience     = max(0, (int)($_POST['experience_years'] ?? 1));
        $startingPrice  = max(0, (float)($_POST['starting_price'] ?? 0));
        $commissionPct  = max(0, min(100, (float)($_POST['commission_percent'] ?? 10)));
        $approvalStatus = in_array($_POST['approval_status'] ?? 'approved', ['pending', 'approved', 'rejected'], true) ? $_POST['approval_status'] : 'approved';
        $isFeatured     = isset($_POST['is_featured']) ? 1 : 0;

        if ($businessName === '' || $email === '' || $city === '') {
            $error = 'Business Name, Email, and City are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            // Check duplicate email
            $chk = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $chk->execute([$email]);
            if ($chk->fetch()) {
                $error = 'A user with this email already exists.';
            } else {
                $pdo->beginTransaction();
                try {
                    $username = slugify($businessName) . '-' . rand(100, 999);
                    $hash = password_hash($password ?: 'vendor@123', PASSWORD_BCRYPT);
                    $uStmt = $pdo->prepare("INSERT INTO users (name, username, email, password, phone, role, status) VALUES (?, ?, ?, ?, ?, 'vendor', 'active')");
                    $uStmt->execute([$ownerName ?: $businessName, $username, $email, $hash, $phone]);
                    $userId = (int)$pdo->lastInsertId();

                    $vStmt = $pdo->prepare("
                        INSERT INTO vendors (user_id, business_name, category_id, city, address, description, experience_years, starting_price, commission_percent, approval_status, is_featured)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $vStmt->execute([$userId, $businessName, $categoryId, $city, $address, $description, $experience, $startingPrice, $commissionPct, $approvalStatus, $isFeatured]);

                    $pdo->commit();
                    set_flash('success', 'Vendor "' . $businessName . '" added successfully.');
                    redirect(ADMIN_URL . '/vendors/vendors.php');
                } catch (Throwable $e) {
                    $pdo->rollBack();
                    $error = 'Could not add vendor: ' . $e->getMessage();
                }
            }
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
                <div class="col-sm-6"><h1>Add New Vendor</h1></div>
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
                <div class="card-header"><h3 class="card-title">Vendor Business &amp; Specialty Details</h3></div>
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= e($error) ?></div>
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Business / Vendor Name *</label>
                                <input type="text" name="business_name" class="form-control" required placeholder="e.g. DJ Beats & Lights" value="<?= e($_POST['business_name'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Owner / Contact Person Name</label>
                                <input type="text" name="owner_name" class="form-control" placeholder="e.g. Rahul Mehta" value="<?= e($_POST['owner_name'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label>Email *</label>
                                <input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? '') ?>">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control" value="<?= e($_POST['phone'] ?? '') ?>">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Password <small class="text-muted">(default: vendor@123)</small></label>
                                <input type="text" name="password" class="form-control" value="<?= e($_POST['password'] ?? 'vendor@123') ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label>Category</label>
                                <select name="category_id" class="form-control">
                                    <option value="">-- Select Category --</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= (int)$cat['id'] ?>" <?= ((int)($_POST['category_id'] ?? 0) === (int)$cat['id']) ? 'selected' : '' ?>>
                                            <?= e($cat['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>City *</label>
                                <input type="text" name="city" class="form-control" required placeholder="e.g. Ahmedabad" value="<?= e($_POST['city'] ?? '') ?>">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Starting Price (₹)</label>
                                <input type="number" step="0.01" min="0" name="starting_price" class="form-control" value="<?= e($_POST['starting_price'] ?? '25000') ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label>Address</label>
                                <input type="text" name="address" class="form-control" value="<?= e($_POST['address'] ?? '') ?>">
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Commission (%)</label>
                                <input type="number" step="0.5" min="0" max="100" name="commission_percent" class="form-control" value="<?= e($_POST['commission_percent'] ?? '10') ?>">
                            </div>
                            <div class="col-md-2 form-group">
                                <label>Exp (Yrs)</label>
                                <input type="number" min="0" name="experience_years" class="form-control" value="<?= e($_POST['experience_years'] ?? '3') ?>">
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Approval Status</label>
                                <select name="approval_status" class="form-control">
                                    <option value="approved" selected>Approved</option>
                                    <option value="pending">Pending</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Specialty &amp; Services Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Describe vendor specialties (e.g. Bollywood DJ, Punjabi Dhol, Cold Pyro, Live Catering Counters)..."><?= e($_POST['description'] ?? '') ?></textarea>
                        </div>

                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="is_featured" name="is_featured" value="1" <?= isset($_POST['is_featured']) ? 'checked' : '' ?>>
                            <label class="custom-control-label" for="is_featured">Mark as Featured Vendor</label>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Vendor</button>
                        <a href="<?= ADMIN_URL ?>/vendors/vendors.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
