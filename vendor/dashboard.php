<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/migrate.php';
require_once __DIR__ . '/../admin/includes/functions.php';

if (empty($_SESSION['vendor_id'])) {
    redirect(BASE_URL . '/vendor/login.php');
}

$pdo = getDB();
ensure_feature_request_tables($pdo);
$vendorId = (int)$_SESSION['vendor_id'];

// Handle Accept / Reject action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $itemId   = (int)($_POST['item_id'] ?? 0);
    $response = $_POST['vendor_response'] ?? '';
    if ($itemId > 0 && in_array($response, ['accepted', 'rejected'], true)) {
        $pdo->prepare("UPDATE customer_request_items SET vendor_response = ? WHERE id = ? AND assigned_vendor_id = ?")
            ->execute([$response, $itemId, $vendorId]);
        set_flash('success', 'Request item marked as ' . ucfirst($response) . '.');
    }
    redirect(BASE_URL . '/vendor/dashboard.php');
}

$vStmt = $pdo->prepare("
    SELECT v.*, c.name AS category_name
    FROM vendors v
    LEFT JOIN categories c ON c.id = v.category_id
    WHERE v.id = ? LIMIT 1
");
$vStmt->execute([$vendorId]);
$vendor = $vStmt->fetch();

$itemsStmt = $pdo->prepare("
    SELECT cri.*, cr.request_code, cr.wedding_date, cr.city AS wedding_city, cr.guest_count,
           u.name AS customer_name, u.phone AS customer_phone
    FROM customer_request_items cri
    JOIN customer_requests cr ON cr.id = cri.request_id
    JOIN users u ON u.id = cr.customer_id
    WHERE cri.assigned_vendor_id = ?
    ORDER BY cri.created_at DESC
");
$itemsStmt->execute([$vendorId]);
$assignedItems = $itemsStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vendor Dashboard | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= ADMINLTE_URL ?>/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= ADMINLTE_URL ?>/dist/css/adminlte.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand navbar-white navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand font-weight-bold text-primary" href="#">
            <i class="fas fa-store mr-1"></i> <?= e($vendor['business_name']) ?>
        </a>
        <div class="ml-auto d-flex align-items-center">
            <span class="badge badge-dark mr-3">Commission: <?= number_format((float)$vendor['commission_percent'], 1) ?>%</span>
            <span class="mr-3"><?= status_badge($vendor['approval_status']) ?></span>
            <a href="<?= BASE_URL ?>/vendor/logout.php" class="btn btn-sm btn-outline-danger">
                <i class="fas fa-sign-out-alt mr-1"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="container my-4">
    <?php include __DIR__ . '/../admin/includes/flash.php'; ?>

    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-tasks mr-1"></i> Assigned Wedding Requests (Accept or Reject)</h3>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>Request</th>
                        <th>Customer</th>
                        <th>Wedding Date &amp; City</th>
                        <th>Feature</th>
                        <th>Assigned Price</th>
                        <th>Commission</th>
                        <th>Your Net Payout</th>
                        <th>Your Response</th>
                        <th width="160">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($assignedItems)): ?>
                        <tr><td colspan="9" class="text-center text-muted py-4">No wedding requests assigned to you yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($assignedItems as $it): ?>
                            <?php
                                $price  = (float)($it['assigned_price'] ?? $it['customer_price']);
                                $comm   = (float)$it['commission_amount'];
                                $payout = $price - $comm;
                            ?>
                            <tr>
                                <td><strong><?= e($it['request_code']) ?></strong></td>
                                <td>
                                    <?= e($it['customer_name']) ?><br>
                                    <small class="text-muted"><?= e($it['customer_phone']) ?></small>
                                </td>
                                <td>
                                    <?= date('d M Y', strtotime($it['wedding_date'])) ?><br>
                                    <small class="text-muted"><?= e($it['wedding_city']) ?> (<?= (int)$it['guest_count'] ?> guests)</small>
                                </td>
                                <td><strong><?= e($it['feature_name']) ?></strong></td>
                                <td><?= format_currency($price) ?></td>
                                <td class="text-danger">-<?= format_currency($comm) ?> (<?= number_format((float)$it['commission_percent'], 1) ?>%)</td>
                                <td class="text-success font-weight-bold"><?= format_currency($payout) ?></td>
                                <td><?= status_badge($it['vendor_response'] ?? 'pending') ?></td>
                                <td>
                                    <form method="post" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="item_id" value="<?= (int)$it['id'] ?>">
                                        <button type="submit" name="vendor_response" value="accepted" class="btn btn-xs btn-success" <?= $it['vendor_response'] === 'accepted' ? 'disabled' : '' ?>>
                                            <i class="fas fa-check"></i> Accept
                                        </button>
                                        <button type="submit" name="vendor_response" value="rejected" class="btn btn-xs btn-danger" <?= $it['vendor_response'] === 'rejected' ? 'disabled' : '' ?>>
                                            <i class="fas fa-times"></i> Reject
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
