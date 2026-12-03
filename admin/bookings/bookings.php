<?php
require_once __DIR__ . '/../includes/auth_check.php';

$pageTitle = 'Monitor Bookings';
$pdo = getDB();

$statusFilter = $_GET['status'] ?? '';
$sql = "SELECT b.*, u.name AS customer_name, u.phone AS customer_phone,
               v.business_name AS vendor_name, s.title AS service_title
        FROM bookings b
        JOIN users u ON u.id = b.customer_id
        JOIN vendors v ON v.id = b.vendor_id
        JOIN services s ON s.id = b.service_id";
$params = [];
if (in_array($statusFilter, ['pending', 'confirmed', 'rejected', 'completed', 'cancelled'], true)) {
    $sql .= " WHERE b.status = ?";
    $params[] = $statusFilter;
}
$sql .= " ORDER BY b.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Booking Requests &amp; Statuses</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= ADMIN_URL ?>/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Bookings</li>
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
                    <h3 class="card-title">All Bookings</h3>
                    <div class="card-tools d-flex align-items-center">
                        <a href="<?= ADMIN_URL ?>/bookings/add.php" class="btn btn-sm btn-primary mr-2">
                            <i class="fas fa-plus mr-1"></i> Add Booking
                        </a>
                        <div class="btn-group btn-group-sm">
                            <a href="bookings.php" class="btn btn-<?= $statusFilter === '' ? 'primary' : 'outline-secondary' ?>">All</a>
                            <a href="bookings.php?status=pending" class="btn btn-<?= $statusFilter === 'pending' ? 'warning' : 'outline-secondary' ?>">Pending</a>
                            <a href="bookings.php?status=confirmed" class="btn btn-<?= $statusFilter === 'confirmed' ? 'success' : 'outline-secondary' ?>">Confirmed</a>
                            <a href="bookings.php?status=completed" class="btn btn-<?= $statusFilter === 'completed' ? 'info' : 'outline-secondary' ?>">Completed</a>
                            <a href="bookings.php?status=rejected" class="btn btn-<?= $statusFilter === 'rejected' ? 'danger' : 'outline-secondary' ?>">Rejected</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Code</th>
                                <th>Customer</th>
                                <th>Vendor &amp; Service</th>
                                <th>Event Date</th>
                                <th>Guests</th>
                                <th>Amount</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th width="130">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $b): ?>
                                <tr>
                                    <td><?= (int)$b['id'] ?></td>
                                    <td><strong><?= e($b['booking_code']) ?></strong></td>
                                    <td>
                                        <?= e($b['customer_name']) ?><br>
                                        <small class="text-muted"><?= e($b['customer_phone']) ?></small>
                                    </td>
                                    <td>
                                        <strong><?= e($b['vendor_name']) ?></strong><br>
                                        <small class="text-muted"><?= e($b['service_title']) ?></small>
                                    </td>
                                    <td><?= date('d M Y', strtotime($b['event_date'])) ?></td>
                                    <td><?= (int)$b['guest_count'] ?></td>
                                    <td><?= format_currency($b['total_amount']) ?></td>
                                    <td><?= status_badge($b['payment_status']) ?></td>
                                    <td><?= status_badge($b['status']) ?></td>
                                    <td>
                                        <a href="<?= ADMIN_URL ?>/bookings/edit.php?id=<?= (int)$b['id'] ?>" class="btn btn-xs btn-info" title="Edit Status">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= ADMIN_URL ?>/bookings/delete.php?id=<?= (int)$b['id'] ?>&csrf=<?= urlencode(csrf_token()) ?>"
                                           class="btn btn-xs btn-danger"
                                           onclick="return confirm('Delete this booking?');"
                                           title="Delete">
                                            <i class="fas fa-trash"></i>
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
