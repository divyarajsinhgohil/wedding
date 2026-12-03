<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../../config/migrate.php';

$pageTitle = 'Customer Wedding Requests';
$pdo = getDB();
ensure_feature_request_tables($pdo);

$requests = $pdo->query("
    SELECT cr.*, u.name AS customer_name, u.phone AS customer_phone, u.email AS customer_email,
           (SELECT COUNT(*) FROM customer_request_items cri WHERE cri.request_id = cr.id) AS item_count
    FROM customer_requests cr
    JOIN users u ON u.id = cr.customer_id
    ORDER BY cr.created_at DESC
")->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Customer Wedding Requests</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= ADMIN_URL ?>/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Wedding Requests</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <?php include __DIR__ . '/../includes/flash.php'; ?>

            <div class="card card-maroon-outline">
                <div class="card-header">
                    <h3 class="card-title">All Custom Wedding Feature Requests</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Request Code</th>
                                <th>Customer</th>
                                <th>Wedding Date &amp; City</th>
                                <th>Features Selected</th>
                                <th>Total Price</th>
                                <th>Status</th>
                                <th width="190">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($requests as $r): ?>
                                <tr>
                                    <td><?= (int)$r['id'] ?></td>
                                    <td><strong><?= e($r['request_code']) ?></strong></td>
                                    <td>
                                        <strong><?= e($r['customer_name']) ?></strong><br>
                                        <small class="text-muted"><?= e($r['customer_phone']) ?></small>
                                    </td>
                                    <td>
                                        <?= date('d M Y', strtotime($r['wedding_date'])) ?><br>
                                        <small class="text-muted"><?= e($r['city']) ?> (<?= (int)$r['guest_count'] ?> guests)</small>
                                    </td>
                                    <td><span class="badge badge-info"><?= (int)$r['item_count'] ?> Features</span></td>
                                    <td><strong><?= format_currency($r['total_price']) ?></strong></td>
                                    <td><?= status_badge($r['status']) ?></td>
                                    <td>
                                        <a href="<?= ADMIN_URL ?>/customers/view.php?id=<?= (int)$r['customer_id'] ?>" class="btn btn-xs btn-primary">
                                            <i class="fas fa-eye"></i> Show All &amp; Assign
                                        </a>
                                        <a href="<?= BASE_URL ?>/invoice.php?code=<?= urlencode($r['request_code']) ?>" target="_blank" class="btn btn-xs btn-danger" title="Invoice">
                                            <i class="fas fa-file-invoice"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
