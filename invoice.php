<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/migrate.php';
require_once __DIR__ . '/admin/includes/functions.php';

$pdo = getDB();
ensure_feature_request_tables($pdo);

$code = trim($_GET['code'] ?? '');
if ($code === '') {
    die('Invalid invoice code.');
}

$stmt = $pdo->prepare("
    SELECT cr.*, u.name AS customer_name, u.email AS customer_email, u.phone AS customer_phone
    FROM customer_requests cr
    JOIN users u ON u.id = cr.customer_id
    WHERE cr.request_code = ?
    LIMIT 1
");
$stmt->execute([$code]);
$request = $stmt->fetch();

if (!$request) {
    die('Invoice not found for code: ' . e($code));
}

$iStmt = $pdo->prepare("
    SELECT cri.*, c.name AS category_name, v.business_name AS vendor_name, v.city AS vendor_city
    FROM customer_request_items cri
    LEFT JOIN categories c ON c.id = cri.category_id
    LEFT JOIN vendors v ON v.id = cri.assigned_vendor_id
    WHERE cri.request_id = ?
    ORDER BY cri.id ASC
");
$iStmt->execute([$request['id']]);
$items = $iStmt->fetchAll();

$shareUrl = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . BASE_URL . '/invoice.php?code=' . urlencode($code);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice <?= e($request['request_code']) ?> | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= ADMINLTE_URL ?>/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= ADMINLTE_URL ?>/dist/css/adminlte.min.css">
    <style>
        body { background-color: #f4f6f9; }
        .invoice-container { max-width: 900px; margin: 30px auto; }
        @media print {
            body { background-color: #fff; }
            .no-print { display: none !important; }
            .invoice-container { margin: 0; max-width: 100%; }
            .invoice { border: none !important; box-shadow: none !important; }
        }
    </style>
</head>
<body>
<div class="container invoice-container">
    <!-- Action Bar -->
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <a href="<?= BASE_URL ?>/index.php" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Back to Home
        </a>
        <div>
            <button onclick="window.print()" class="btn btn-danger btn-sm mr-1">
                <i class="fas fa-download mr-1"></i> Download / Print PDF
            </button>
            <button onclick="copyShareUrl()" class="btn btn-primary btn-sm mr-1">
                <i class="fas fa-copy mr-1"></i> Copy Share Link
            </button>
            <a href="https://wa.me/?text=<?= urlencode('WedEase Wedding Invoice (' . $request['request_code'] . ') - Total: ' . format_currency($request['total_price']) . ' ' . $shareUrl) ?>" target="_blank" class="btn btn-success btn-sm">
                <i class="fab fa-whatsapp mr-1"></i> Share on WhatsApp
            </a>
        </div>
    </div>

    <!-- Main Invoice -->
    <div class="invoice p-4 mb-3 shadow-sm rounded">
        <div class="row">
            <div class="col-12">
                <h4>
                    <i class="fas fa-heart text-danger mr-1"></i> <?= APP_NAME ?> – Wedding Planner
                    <small class="float-right text-muted">Date: <?= date('d M Y', strtotime($request['created_at'])) ?></small>
                </h4>
            </div>
        </div>
        <hr>

        <div class="row invoice-info mb-4">
            <div class="col-sm-4 invoice-col">
                From
                <address>
                    <strong><?= APP_NAME ?> Platform</strong><br>
                    Wedding &amp; Event Management<br>
                    Email: devanshiba@wedease.com
                </address>
            </div>
            <div class="col-sm-4 invoice-col">
                Customer
                <address>
                    <strong><?= e($request['customer_name']) ?></strong><br>
                    Phone: <?= e($request['customer_phone']) ?><br>
                    Email: <?= e($request['customer_email']) ?>
                </address>
            </div>
            <div class="col-sm-4 invoice-col">
                <b>Invoice / Request #<?= e($request['request_code']) ?></b><br>
                <b>Wedding Date:</b> <?= date('d M Y', strtotime($request['wedding_date'])) ?><br>
                <b>City:</b> <?= e($request['city']) ?><br>
                <b>Guests:</b> <?= (int)$request['guest_count'] ?><br>
                <b>Status:</b> <?= status_badge($request['status']) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-12 table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Selected Wedding Feature</th>
                            <th>Category</th>
                            <th>Assigned Vendor</th>
                            <th>Status</th>
                            <th class="text-right">Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $grandTotal = 0; $idx = 1; ?>
                        <?php foreach ($items as $it): ?>
                            <?php
                                $effectivePrice = $it['assigned_price'] !== null ? (float)$it['assigned_price'] : (float)$it['customer_price'];
                                if ($it['item_status'] !== 'rejected') {
                                    $grandTotal += $effectivePrice;
                                }
                            ?>
                            <tr>
                                <td><?= $idx++ ?></td>
                                <td><strong><?= e($it['feature_name']) ?></strong></td>
                                <td><?= e($it['category_name'] ?? 'Wedding') ?></td>
                                <td>
                                    <?php if ($it['vendor_name']): ?>
                                        <span class="text-success font-weight-bold">
                                            <i class="fas fa-check-circle mr-1"></i><?= e($it['vendor_name']) ?>
                                        </span>
                                        <small class="text-muted">(<?= e($it['vendor_city']) ?>)</small>
                                    <?php else: ?>
                                        <span class="text-muted">Pending Assignment</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= status_badge($it['item_status']) ?></td>
                                <td class="text-right">
                                    <?php if ($it['item_status'] === 'rejected'): ?>
                                        <del class="text-muted"><?= format_currency($effectivePrice) ?></del>
                                    <?php else: ?>
                                        <strong><?= format_currency($effectivePrice) ?></strong>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-6">
                <?php if (!empty($request['notes'])): ?>
                    <p class="lead mb-1">Customer Notes:</p>
                    <p class="text-muted well well-sm shadow-none"><?= e($request['notes']) ?></p>
                <?php endif; ?>
            </div>
            <div class="col-6">
                <div class="table-responsive">
                    <table class="table">
                        <tr>
                            <th style="width:50%">Grand Total:</th>
                            <td class="text-right h4 font-weight-bold text-danger"><?= format_currency($grandTotal) ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyShareUrl() {
    navigator.clipboard.writeText('<?= e($shareUrl) ?>').then(() => {
        alert('Shareable invoice link copied to clipboard!');
    });
}
</script>
</body>
</html>
