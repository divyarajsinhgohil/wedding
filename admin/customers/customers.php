<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../../config/migrate.php';

$pageTitle = 'Manage Customers';
$pdo = getDB();
ensure_feature_request_tables($pdo);

$statusFilter = $_GET['status'] ?? '';
$sql = "SELECT u.*,
               (SELECT COUNT(*) FROM bookings b WHERE b.customer_id = u.id) AS booking_count,
               (SELECT COUNT(*) FROM customer_requests cr WHERE cr.customer_id = u.id) AS request_count
        FROM users u WHERE u.role = 'customer'";
$params = [];
if (in_array($statusFilter, ['active', 'inactive', 'blocked'], true)) {
    $sql .= " AND u.status = ?";
    $params[] = $statusFilter;
}
$sql .= " ORDER BY u.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$customers = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Customer Accounts</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= ADMIN_URL ?>/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Customers</li>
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
                    <h3 class="card-title">Registered Customers</h3>
                    <div class="card-tools">
                        <div class="btn-group btn-group-sm">
                            <a href="customers.php" class="btn btn-<?= $statusFilter === '' ? 'primary' : 'outline-secondary' ?>">All</a>
                            <a href="customers.php?status=active" class="btn btn-<?= $statusFilter === 'active' ? 'success' : 'outline-secondary' ?>">Active</a>
                            <a href="customers.php?status=inactive" class="btn btn-<?= $statusFilter === 'inactive' ? 'secondary' : 'outline-secondary' ?>">Inactive</a>
                            <a href="customers.php?status=blocked" class="btn btn-<?= $statusFilter === 'blocked' ? 'danger' : 'outline-secondary' ?>">Blocked</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Requests / Bookings</th>
                                <th>Status</th>
                                <th>Joined</th>
                                <th width="220">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($customers as $c): ?>
                                <tr>
                                    <td><?= (int)$c['id'] ?></td>
                                    <td><strong><?= e($c['name']) ?></strong></td>
                                    <td><?= e($c['email']) ?></td>
                                    <td><?= e($c['phone'] ?: '—') ?></td>
                                    <td>
                                        <span class="badge badge-primary"><?= (int)$c['request_count'] ?> Req</span>
                                        <span class="badge badge-info"><?= (int)$c['booking_count'] ?> Bk</span>
                                    </td>
                                    <td><?= status_badge($c['status']) ?></td>
                                    <td><?= date('d M Y', strtotime($c['created_at'])) ?></td>
                                    <td>
                                        <a href="<?= ADMIN_URL ?>/customers/view.php?id=<?= (int)$c['id'] ?>" class="btn btn-xs btn-primary" title="Show All Selected Features">
                                            <i class="fas fa-eye"></i> Show All
                                        </a>
                                        <?php if ($c['status'] !== 'active'): ?>
                                            <a href="<?= ADMIN_URL ?>/customers/status.php?id=<?= (int)$c['id'] ?>&status=active&csrf=<?= urlencode(csrf_token()) ?>" class="btn btn-xs btn-success" title="Activate">
                                                <i class="fas fa-check"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($c['status'] !== 'blocked'): ?>
                                            <a href="<?= ADMIN_URL ?>/customers/status.php?id=<?= (int)$c['id'] ?>&status=blocked&csrf=<?= urlencode(csrf_token()) ?>" class="btn btn-xs btn-warning" title="Block">
                                                <i class="fas fa-ban"></i>
                                            </a>
                                        <?php endif; ?>
                                        <a href="<?= ADMIN_URL ?>/customers/delete.php?id=<?= (int)$c['id'] ?>&csrf=<?= urlencode(csrf_token()) ?>"
                                           class="btn btn-xs btn-danger"
                                           onclick="return confirm('Delete this customer account?');"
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
