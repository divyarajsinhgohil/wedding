<?php
require_once __DIR__ . '/includes/auth_check.php';

$pageTitle = 'Dashboard';
$pdo = getDB();

// Summary KPIs
$totalCustomers = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$totalVendors   = (int)$pdo->query("SELECT COUNT(*) FROM vendors")->fetchColumn();
$totalServices  = (int)$pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
$totalBookings  = (int)$pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$totalRevenue   = (float)$pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM bookings WHERE status IN ('confirmed','completed')")->fetchColumn();

// Bookings by status for Doughnut Chart
$bookingStatusRows = $pdo->query("SELECT status, COUNT(*) AS cnt FROM bookings GROUP BY status")->fetchAll();
$statusLabels = [];
$statusCounts = [];
foreach ($bookingStatusRows as $row) {
    $statusLabels[] = ucfirst($row['status']);
    $statusCounts[] = (int)$row['cnt'];
}

// Services by Category for Bar Chart
$catStats = $pdo->query("
    SELECT c.name, COUNT(s.id) AS service_count
    FROM categories c
    LEFT JOIN services s ON s.category_id = c.id
    GROUP BY c.id, c.name
    ORDER BY service_count DESC, c.name ASC
    LIMIT 8
")->fetchAll();
$catLabels = array_column($catStats, 'name');
$catCounts = array_map('intval', array_column($catStats, 'service_count'));

// Recent Bookings
$recentBookings = $pdo->query("
    SELECT b.*, u.name AS customer_name, v.business_name AS vendor_name, s.title AS service_title
    FROM bookings b
    JOIN users u ON u.id = b.customer_id
    JOIN vendors v ON v.id = b.vendor_id
    JOIN services s ON s.id = b.service_id
    ORDER BY b.created_at DESC
    LIMIT 6
")->fetchAll();

// Pending Vendors
$pendingVendors = $pdo->query("
    SELECT v.*, u.email, c.name AS category_name
    FROM vendors v
    JOIN users u ON u.id = v.user_id
    LEFT JOIN categories c ON c.id = v.category_id
    WHERE v.approval_status = 'pending'
    ORDER BY v.created_at DESC
    LIMIT 5
")->fetchAll();

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
include __DIR__ . '/includes/sidebar.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <?php include __DIR__ . '/includes/flash.php'; ?>

            <!-- Info boxes -->
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?= $totalCustomers ?></h3>
                            <p>Registered Customers</p>
                        </div>
                        <div class="icon"><i class="fas fa-users"></i></div>
                        <a href="<?= ADMIN_URL ?>/customers/customers.php" class="small-box-footer">Manage Customers <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?= $totalVendors ?></h3>
                            <p>Wedding Vendors (<?= $pendingVendorsCount ?> Pending)</p>
                        </div>
                        <div class="icon"><i class="fas fa-store"></i></div>
                        <a href="<?= ADMIN_URL ?>/vendors/vendors.php" class="small-box-footer">Manage Vendors <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><?= $totalServices ?></h3>
                            <p>Active &amp; Listed Services</p>
                        </div>
                        <div class="icon"><i class="fas fa-concierge-bell"></i></div>
                        <a href="<?= ADMIN_URL ?>/services/services.php" class="small-box-footer">View Services <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3><?= $totalBookings ?></h3>
                            <p>Total Bookings (<?= format_currency($totalRevenue) ?>)</p>
                        </div>
                        <div class="icon"><i class="fas fa-calendar-check"></i></div>
                        <a href="<?= ADMIN_URL ?>/bookings/bookings.php" class="small-box-footer">Monitor Bookings <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row">
                <div class="col-md-7">
                    <div class="card card-maroon-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i> Services by Category</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="categoryChart" style="min-height: 250px; height: 250px; max-height: 250px;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="card card-maroon-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-chart-pie mr-1"></i> Bookings by Status</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="bookingStatusChart" style="min-height: 250px; height: 250px; max-height: 250px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Row -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header border-transparent">
                            <h3 class="card-title">Recent Booking Requests</h3>
                            <div class="card-tools">
                                <a href="<?= ADMIN_URL ?>/bookings/bookings.php" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table m-0 table-hover">
                                    <thead>
                                        <tr>
                                            <th>Code</th>
                                            <th>Customer</th>
                                            <th>Vendor</th>
                                            <th>Event Date</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($recentBookings)): ?>
                                            <tr><td colspan="6" class="text-center text-muted py-4">No bookings found yet.</td></tr>
                                        <?php else: ?>
                                            <?php foreach ($recentBookings as $b): ?>
                                                <tr>
                                                    <td><strong><?= e($b['booking_code']) ?></strong></td>
                                                    <td><?= e($b['customer_name']) ?></td>
                                                    <td><?= e($b['vendor_name']) ?></td>
                                                    <td><?= e($b['event_date']) ?></td>
                                                    <td><?= format_currency($b['total_amount']) ?></td>
                                                    <td><?= status_badge($b['status']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Pending Vendor Approvals</h3>
                            <div class="card-tools">
                                <a href="<?= ADMIN_URL ?>/vendors/vendors.php?status=pending" class="btn btn-sm btn-outline-warning">Review</a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <ul class="products-list product-list-in-card pl-2 pr-2">
                                <?php if (empty($pendingVendors)): ?>
                                    <li class="item text-center text-muted py-4">All vendor registrations are reviewed!</li>
                                <?php else: ?>
                                    <?php foreach ($pendingVendors as $pv): ?>
                                        <li class="item">
                                            <div class="product-info ml-2">
                                                <a href="<?= ADMIN_URL ?>/vendors/vendors.php?status=pending" class="product-title">
                                                    <?= e($pv['business_name']) ?>
                                                    <span class="badge badge-warning float-right">Pending</span>
                                                </a>
                                                <span class="product-description">
                                                    <?= e($pv['category_name'] ?? 'General') ?> &bull; <?= e($pv['city']) ?>
                                                </span>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
<script>
$(function () {
    const catCtx = document.getElementById('categoryChart').getContext('2d');
    new Chart(catCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($catLabels) ?>,
            datasets: [{
                label: 'Services',
                backgroundColor: '#c84b6b',
                data: <?= json_encode($catCounts) ?>
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                yAxes: [{ ticks: { beginAtZero: true, stepSize: 1 } }]
            }
        }
    });

    const statusCtx = document.getElementById('bookingStatusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($statusLabels ?: ['No Data']) ?>,
            datasets: [{
                data: <?= json_encode($statusCounts ?: [1]) ?>,
                backgroundColor: ['#28a745', '#ffc107', '#007bff', '#dc3545', '#6c757d']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
});
</script>
