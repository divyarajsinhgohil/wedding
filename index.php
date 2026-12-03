<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/migrate.php';
require_once __DIR__ . '/admin/includes/functions.php';

$pdo = getDB();
ensure_feature_request_tables($pdo);

$successRequestCode = '';
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $phone       = trim($_POST['phone'] ?? '');
    $weddingDate = trim($_POST['wedding_date'] ?? '');
    $city        = trim($_POST['city'] ?? '');
    $guestCount  = max(1, (int)($_POST['guest_count'] ?? 200));
    $minBudget   = max(0, (float)($_POST['min_budget'] ?? 0));
    $maxBudget   = max(0, (float)($_POST['max_budget'] ?? 0));
    $notes       = trim($_POST['notes'] ?? '');
    $selectedIds = $_POST['features'] ?? [];

    if ($name === '' || $email === '' || $phone === '' || $weddingDate === '' || $city === '') {
        $formError = 'Please fill in all required customer & wedding details.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $formError = 'Please enter a valid email address.';
    } elseif (empty($selectedIds) || !is_array($selectedIds)) {
        $formError = 'Please select at least one wedding feature you need.';
    } else {
        $cleanIds = array_values(array_unique(array_map('intval', $selectedIds)));
        $placeholders = implode(',', array_fill(0, count($cleanIds), '?'));
        $fStmt = $pdo->prepare("SELECT * FROM wedding_features WHERE id IN ($placeholders) AND is_active = 1");
        $fStmt->execute($cleanIds);
        $chosenFeatures = $fStmt->fetchAll();

        if (empty($chosenFeatures)) {
            $formError = 'Selected features could not be found.';
        } else {
            $pdo->beginTransaction();
            try {
                // Find or create customer user
                $uStmt = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
                $uStmt->execute([$email]);
                $customerId = (int)$uStmt->fetchColumn();

                if ($customerId === 0) {
                    $username = slugify(explode('@', $email)[0]) . '-' . rand(100, 999);
                    $passHash = password_hash('customer@123', PASSWORD_BCRYPT);
                    $insUser = $pdo->prepare("INSERT INTO users (name, username, email, password, phone, role, status) VALUES (?, ?, ?, ?, ?, 'customer', 'active')");
                    $insUser->execute([$name, $username, $email, $passHash, $phone]);
                    $customerId = (int)$pdo->lastInsertId();
                } else {
                    $pdo->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?")->execute([$name, $phone, $customerId]);
                }

                $totalPrice = 0.0;
                foreach ($chosenFeatures as $cf) {
                    $totalPrice += (float)$cf['base_price'];
                }

                $requestCode = 'REQ-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
                $insReq = $pdo->prepare("
                    INSERT INTO customer_requests (request_code, customer_id, wedding_date, city, guest_count, min_budget, max_budget, notes, total_price, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
                ");
                $insReq->execute([$requestCode, $customerId, $weddingDate, $city, $guestCount, $minBudget, $maxBudget, $notes, $totalPrice]);
                $requestId = (int)$pdo->lastInsertId();

                $insItem = $pdo->prepare("
                    INSERT INTO customer_request_items (request_id, feature_id, category_id, feature_name, customer_price, item_status)
                    VALUES (?, ?, ?, ?, ?, 'pending')
                ");
                foreach ($chosenFeatures as $cf) {
                    $insItem->execute([$requestId, $cf['id'], $cf['category_id'], $cf['name'], $cf['base_price']]);
                }

                $pdo->commit();
                $successRequestCode = $requestCode;
            } catch (Throwable $e) {
                $pdo->rollBack();
                $formError = 'Could not save your wedding plan: ' . $e->getMessage();
            }
        }
    }
}

$features = $pdo->query("
    SELECT wf.*, c.name AS category_name, c.icon AS category_icon
    FROM wedding_features wf
    LEFT JOIN categories c ON c.id = wf.category_id
    WHERE wf.is_active = 1
    ORDER BY wf.id ASC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> - Plan Your Dream Wedding</title>
    <link rel="stylesheet" href="<?= ADMINLTE_URL ?>/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= ADMINLTE_URL ?>/dist/css/adminlte.min.css">
    <style>
        body { background-color: #faf7f8; }
        .hero-banner {
            background: linear-gradient(135deg, #9b2c49 0%, #c84b6b 100%);
            color: #fff;
            padding: 3rem 0;
        }
        .feature-card {
            cursor: pointer;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            transition: all 0.2s ease;
            background: #fff;
        }
        .feature-card:hover { border-color: #c84b6b; transform: translateY(-2px); }
        .feature-card.selected {
            border-color: #c84b6b;
            background-color: #fff5f7;
            box-shadow: 0 4px 12px rgba(200, 75, 107, 0.15);
        }
        .sticky-summary { position: sticky; top: 20px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-white bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand font-weight-bold text-danger" href="<?= BASE_URL ?>/index.php">
            <i class="fas fa-heart mr-1"></i> <?= APP_NAME ?>
        </a>
        <div class="ml-auto">
            <a href="<?= BASE_URL ?>/book.php" class="btn btn-outline-success btn-sm mr-2">
                <i class="fas fa-calendar-check mr-1"></i> Book a Vendor
            </a>
            <a href="<?= BASE_URL ?>/vendor/login.php" class="btn btn-outline-primary btn-sm mr-2">
                <i class="fas fa-store mr-1"></i> Vendor Panel
            </a>
            <a href="<?= ADMIN_URL ?>/login.php" class="btn btn-outline-danger btn-sm">
                <i class="fas fa-user-shield mr-1"></i> Admin Panel
            </a>
        </div>
    </div>
</nav>

<section class="hero-banner text-center">
    <div class="container">
        <h1 class="display-4 font-weight-bold mb-2">Build Your Dream Wedding Package</h1>
        <p class="lead mb-0">Select all the wedding features you need, see instant pricing, and get matched with approved vendors.</p>
    </div>
</section>

<div class="container my-5">
    <?php if ($successRequestCode): ?>
        <?php $invoiceUrl = BASE_URL . '/invoice.php?code=' . urlencode($successRequestCode); ?>
        <div class="card border-success shadow-sm mb-4">
            <div class="card-body text-center p-4">
                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                <h3 class="font-weight-bold">Wedding Request Submitted!</h3>
                <p class="text-muted">Your Request Code is <strong class="text-dark"><?= e($successRequestCode) ?></strong>. Our admin team will assign approved vendors shortly.</p>
                <div class="mt-3">
                    <a href="<?= e($invoiceUrl) ?>" target="_blank" class="btn btn-danger mr-2">
                        <i class="fas fa-file-invoice mr-1"></i> View / Download Invoice
                    </a>
                    <button type="button" class="btn btn-outline-primary mr-2" onclick="copyShareLink('<?= e($successRequestCode) ?>')">
                        <i class="fas fa-share-alt mr-1"></i> Copy Share Link
                    </button>
                    <a href="https://wa.me/?text=<?= urlencode('Here is my WedEase Wedding Estimate Invoice (' . $successRequestCode . '): ' . (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $invoiceUrl) ?>" target="_blank" class="btn btn-success">
                        <i class="fab fa-whatsapp mr-1"></i> Share on WhatsApp
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($formError): ?>
        <div class="alert alert-danger"><?= e($formError) ?></div>
    <?php endif; ?>

    <form method="post" id="weddingPlanForm">
        <div class="row">
            <!-- Left: Wedding Features Checklist -->
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="font-weight-bold mb-0"><i class="fas fa-tasks text-danger mr-2"></i>1. Select Wedding Features</h4>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="selectAllBtn">Select All</button>
                </div>

                <div class="row">
                    <?php foreach ($features as $f): ?>
                        <div class="col-md-6 mb-3">
                            <label class="feature-card p-3 d-block h-100 mb-0" data-id="<?= (int)$f['id'] ?>">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox"
                                               class="custom-control-input feature-checkbox"
                                               id="feat_<?= (int)$f['id'] ?>"
                                               name="features[]"
                                               value="<?= (int)$f['id'] ?>"
                                               data-name="<?= e($f['name']) ?>"
                                               data-price="<?= (float)$f['base_price'] ?>">
                                        <span class="custom-control-label font-weight-bold text-dark">
                                            <i class="<?= e($f['category_icon'] ?? 'fas fa-heart') ?> text-danger mr-1"></i>
                                            <?= e($f['name']) ?>
                                        </span>
                                    </div>
                                </div>
                                <p class="text-muted small mt-2 mb-2"><?= e($f['description']) ?></p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge badge-light border"><?= e($f['category_name'] ?? 'Wedding') ?></span>
                                    <span class="font-weight-bold text-danger"><?= format_currency($f['base_price']) ?></span>
                                </div>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right: Summary & Customer Details -->
            <div class="col-lg-4">
                <div class="card shadow-sm sticky-summary border-0">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0"><i class="fas fa-calculator mr-2"></i>2. Your Wedding Summary</h5>
                    </div>
                    <div class="card-body">
                        <div id="selectedList" class="mb-3 small text-muted">
                            No features selected yet. Click any feature on the left.
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="h6 mb-0 font-weight-bold">Estimated Total:</span>
                            <span class="h4 mb-0 font-weight-bold text-danger" id="totalPriceDisplay">₹0.00</span>
                        </div>

                        <h6 class="font-weight-bold mt-4 mb-3"><i class="fas fa-user mr-1 text-danger"></i> Your Details</h6>
                        <div class="form-group">
                            <input type="text" name="name" class="form-control form-control-sm" placeholder="Couple / Customer Full Name *" required value="<?= e($_POST['name'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" class="form-control form-control-sm" placeholder="Email Address *" required value="<?= e($_POST['email'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <input type="text" name="phone" class="form-control form-control-sm" placeholder="Phone / WhatsApp Number *" required value="<?= e($_POST['phone'] ?? '') ?>">
                        </div>
                        <div class="form-row">
                            <div class="form-group col-6">
                                <label class="small text-muted mb-1">Wedding Date *</label>
                                <input type="date" name="wedding_date" class="form-control form-control-sm" required value="<?= e($_POST['wedding_date'] ?? '') ?>">
                            </div>
                            <div class="form-group col-6">
                                <label class="small text-muted mb-1">Guests</label>
                                <input type="number" name="guest_count" class="form-control form-control-sm" min="10" value="<?= e($_POST['guest_count'] ?? '250') ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <input type="text" name="city" list="citySuggestions" class="form-control form-control-sm" placeholder="Wedding Location / City (e.g. Udaipur, Surat) *" required value="<?= e($_POST['city'] ?? '') ?>">
                            <datalist id="citySuggestions">
                                <option value="Udaipur">
                                <option value="Jaipur">
                                <option value="Ahmedabad">
                                <option value="Surat">
                                <option value="Vadodara">
                                <option value="Mumbai">
                                <option value="Delhi">
                            </datalist>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-6">
                                <label class="small text-muted mb-1">Min Budget (₹)</label>
                                <input type="number" name="min_budget" class="form-control form-control-sm" min="0" step="1000" placeholder="e.g. 50000" value="<?= e($_POST['min_budget'] ?? '50000') ?>">
                            </div>
                            <div class="form-group col-6">
                                <label class="small text-muted mb-1">Max Budget (₹)</label>
                                <input type="number" name="max_budget" class="form-control form-control-sm" min="0" step="1000" placeholder="e.g. 500000" value="<?= e($_POST['max_budget'] ?? '300000') ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="Special requirements or theme notes..."><?= e($_POST['notes'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-danger btn-block font-weight-bold">
                            <i class="fas fa-paper-plane mr-1"></i> Submit Wedding Plan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="<?= ADMINLTE_URL ?>/plugins/jquery/jquery.min.js"></script>
<script src="<?= ADMINLTE_URL ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
function updateSummary() {
    let total = 0;
    let html = '';
    $('.feature-checkbox:checked').each(function () {
        const name = $(this).data('name');
        const price = parseFloat($(this).data('price')) || 0;
        total += price;
        html += `<div class="d-flex justify-content-between mb-1">
                    <span class="text-dark">${name}</span>
                    <strong class="text-danger">₹${price.toLocaleString('en-IN', {minimumFractionDigits: 2})}</strong>
                 </div>`;
        $(this).closest('.feature-card').addClass('selected');
    });
    $('.feature-checkbox:not(:checked)').each(function () {
        $(this).closest('.feature-card').removeClass('selected');
    });

    $('#selectedList').html(html || 'No features selected yet. Click any feature on the left.');
    $('#totalPriceDisplay').text('₹' + total.toLocaleString('en-IN', {minimumFractionDigits: 2}));
}

$(function () {
    $('.feature-checkbox').on('change', updateSummary);
    $('#selectAllBtn').on('click', function () {
        const allChecked = $('.feature-checkbox').length === $('.feature-checkbox:checked').length;
        $('.feature-checkbox').prop('checked', !allChecked);
        $(this).text(allChecked ? 'Select All' : 'Deselect All');
        updateSummary();
    });
});

function copyShareLink(code) {
    const url = window.location.origin + '<?= BASE_URL ?>/invoice.php?code=' + encodeURIComponent(code);
    navigator.clipboard.writeText(url).then(() => {
        alert('Invoice share link copied to clipboard:\n' + url);
    });
}
</script>
</body>
</html>
