<?php
require_once __DIR__ . '/../includes/auth_check.php';

$pageTitle = 'Summary Reports';
$pdo = getDB();

$fromDate = $_GET['from'] ?? date('Y-m-01', strtotime('-6 months'));
$toDate   = $_GET['to'] ?? date('Y-m-d');

$bkSummaryStmt = $pdo->prepare("
    SELECT
        COUNT(*) AS total_bookings,
        SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) AS confirmed_count,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed_count,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_count,
        SUM(CASE WHEN status IN ('rejected','cancelled') THEN 1 ELSE 0 END) AS cancelled_count,
        COALESCE(SUM(CASE WHEN status IN ('confirmed','completed') THEN total_amount ELSE 0 END), 0) AS confirmed_revenue
    FROM bookings
    WHERE DATE(created_at) BETWEEN ? AND ?
");
$bkSummaryStmt->execute([$fromDate, $toDate]);
$summary = $bkSummaryStmt->fetch();

$topVendors = $pdo->query("
    SELECT v.business_name, v.city, c.name AS category_name,
           COUNT(b.id) AS total_bookings,
           COALESCE(SUM(CASE WHEN b.status IN ('confirmed','completed') THEN b.total_amount ELSE 0 END), 0) AS revenue
    FROM vendors v
    LEFT JOIN categories c ON c.id = v.category_id
    LEFT JOIN bookings b ON b.vendor_id = v.id
    GROUP BY v.id, v.business_name, v.city, c.name
    ORDER BY total_bookings DESC, revenue DESC
    LIMIT 10
")->fetchAll();

$catReport = $pdo->query("
    SELECT c.name,
           COUNT(DISTINCT s.id) AS services_count,
           COUNT(DISTINCT b.id) AS bookings_count,
           COALESCE(SUM(CASE WHEN b.status IN ('confirmed','completed') THEN b.total_amount ELSE 0 END), 0) AS revenue
    FROM categories c
    LEFT JOIN services s ON s.category_id = c.id
    LEFT JOIN bookings b ON b.service_id = s.id
    GROUP BY c.id, c.name
    ORDER BY bookings_count DESC, services_count DESC
")->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Summary Reports &amp; Platform Statistics</h1></div>
                <div class="col-sm-6 text-right">
                    <button onclick="window.print()" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-print mr-1"></i> Print Report
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-primary">
                <div class="card-body py-2">
                    <form method="get" class="form-inline">
                        <label class="mr-2">From:</label>
                        <input type="date" name="from" value="<?= e($fromDate) ?>" class="form-control form-control-sm mr-3">
                        <label class="mr-2">To:</label>
                        <input type="date" name="to" value="<?= e($toDate) ?>" class="form-control form-control-sm mr-3">
                        <button type="submit" class="btn btn-sm btn-primary mr-2">Apply Filter</button>
                        <a href="reports.php" class="btn btn-sm btn-outline-secondary">Reset</a>
                    </form>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="info-box">
                        <span class="info-box-icon bg-info"><i class="fas fa-calendar"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Bookings</span>
                            <span class="info-box-number"><?= (int)$summary['total_bookings'] ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="info-box">
                        <span class="info-box-icon bg-success"><i class="fas fa-check-circle"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Confirmed &amp; Completed</span>
                            <span class="info-box-number"><?= (int)$summary['confirmed_count'] + (int)$summary['completed_count'] ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="info-box">
                        <span class="info-box-icon bg-warning"><i class="fas fa-clock"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Pending</span>
                            <span class="info-box-number"><?= (int)$summary['pending_count'] ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="info-box">
                        <span class="info-box-icon bg-danger"><i class="fas fa-rupee-sign"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Confirmed Revenue</span>
                            <span class="info-box-number"><?= format_currency($summary['confirmed_revenue']) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="card card-maroon-outline">
                        <div class="card-header"><h3 class="card-title">Top Performing Vendors</h3></div>
                        <div class="card-body p-0">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Vendor</th>
                                        <th>Category</th>
                                        <th>Bookings</th>
                                        <th>Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($topVendors as $tv): ?>
                                        <tr>
                                            <td><strong><?= e($tv['business_name']) ?></strong> <small class="text-muted">(<?= e($tv['city']) ?>)</small></td>
                                            <td><?= e($tv['category_name'] ?? 'General') ?></td>
                                            <td><span class="badge badge-primary"><?= (int)$tv['total_bookings'] ?></span></td>
                                            <td><?= format_currency($tv['revenue']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card card-maroon-outline">
                        <div class="card-header"><h3 class="card-title">Category-wise Performance</h3></div>
                        <div class="card-body p-0">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th>Services</th>
                                        <th>Bookings</th>
                                        <th>Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($catReport as $cr): ?>
                                        <tr>
                                            <td><strong><?= e($cr['name']) ?></strong></td>
                                            <td><?= (int)$cr['services_count'] ?></td>
                                            <td><?= (int)$cr['bookings_count'] ?></td>
                                            <td><?= format_currency($cr['revenue']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
