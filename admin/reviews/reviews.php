<?php
require_once __DIR__ . '/../includes/auth_check.php';

$pageTitle = 'Manage Reviews';
$pdo = getDB();

$statusFilter = $_GET['status'] ?? '';
$sql = "SELECT r.*, u.name AS customer_name, v.business_name AS vendor_name, s.title AS service_title
        FROM reviews r
        JOIN users u ON u.id = r.customer_id
        JOIN vendors v ON v.id = r.vendor_id
        LEFT JOIN services s ON s.id = r.service_id";
$params = [];
if (in_array($statusFilter, ['pending', 'approved', 'rejected'], true)) {
    $sql .= " WHERE r.status = ?";
    $params[] = $statusFilter;
}
$sql .= " ORDER BY r.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reviews = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Customer Reviews Moderation</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= ADMIN_URL ?>/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Reviews</li>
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
                    <h3 class="card-title">All Reviews</h3>
                    <div class="card-tools">
                        <div class="btn-group btn-group-sm">
                            <a href="reviews.php" class="btn btn-<?= $statusFilter === '' ? 'primary' : 'outline-secondary' ?>">All</a>
                            <a href="reviews.php?status=pending" class="btn btn-<?= $statusFilter === 'pending' ? 'warning' : 'outline-secondary' ?>">Pending</a>
                            <a href="reviews.php?status=approved" class="btn btn-<?= $statusFilter === 'approved' ? 'success' : 'outline-secondary' ?>">Approved</a>
                            <a href="reviews.php?status=rejected" class="btn btn-<?= $statusFilter === 'rejected' ? 'danger' : 'outline-secondary' ?>">Rejected</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Customer</th>
                                <th>Vendor / Service</th>
                                <th>Rating</th>
                                <th>Comment</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th width="160">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reviews as $r): ?>
                                <tr>
                                    <td><?= (int)$r['id'] ?></td>
                                    <td><?= e($r['customer_name']) ?></td>
                                    <td>
                                        <strong><?= e($r['vendor_name']) ?></strong><br>
                                        <small class="text-muted"><?= e($r['service_title'] ?? 'General') ?></small>
                                    </td>
                                    <td class="text-warning">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="<?= $i <= (int)$r['rating'] ? 'fas' : 'far' ?> fa-star"></i>
                                        <?php endfor; ?>
                                    </td>
                                    <td><?= e($r['comment']) ?></td>
                                    <td><?= status_badge($r['status']) ?></td>
                                    <td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
                                    <td>
                                        <?php if ($r['status'] !== 'approved'): ?>
                                            <a href="<?= ADMIN_URL ?>/reviews/status.php?id=<?= (int)$r['id'] ?>&status=approved&csrf=<?= urlencode(csrf_token()) ?>" class="btn btn-xs btn-success" title="Approve">
                                                <i class="fas fa-check"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($r['status'] !== 'rejected'): ?>
                                            <a href="<?= ADMIN_URL ?>/reviews/status.php?id=<?= (int)$r['id'] ?>&status=rejected&csrf=<?= urlencode(csrf_token()) ?>" class="btn btn-xs btn-warning" title="Reject">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        <?php endif; ?>
                                        <a href="<?= ADMIN_URL ?>/reviews/delete.php?id=<?= (int)$r['id'] ?>&csrf=<?= urlencode(csrf_token()) ?>"
                                           class="btn btn-xs btn-danger"
                                           onclick="return confirm('Delete this review?');"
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
