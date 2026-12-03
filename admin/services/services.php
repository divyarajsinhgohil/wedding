<?php
require_once __DIR__ . '/../includes/auth_check.php';

$pageTitle = 'Service Listings';
$pdo = getDB();

$statusFilter = $_GET['status'] ?? '';
$sql = "SELECT s.*, v.business_name AS vendor_name, c.name AS category_name
        FROM services s
        JOIN vendors v ON v.id = s.vendor_id
        JOIN categories c ON c.id = s.category_id";
$params = [];
if (in_array($statusFilter, ['active', 'inactive', 'pending'], true)) {
    $sql .= " WHERE s.status = ?";
    $params[] = $statusFilter;
}
$sql .= " ORDER BY s.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$services = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Service Listings</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= ADMIN_URL ?>/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Services</li>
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
                    <h3 class="card-title">All Vendor Services</h3>
                    <div class="card-tools d-flex align-items-center">
                        <a href="<?= ADMIN_URL ?>/services/add.php" class="btn btn-sm btn-primary mr-2">
                            <i class="fas fa-plus mr-1"></i> Add Service
                        </a>
                        <div class="btn-group btn-group-sm">
                            <a href="services.php" class="btn btn-<?= $statusFilter === '' ? 'primary' : 'outline-secondary' ?>">All</a>
                            <a href="services.php?status=active" class="btn btn-<?= $statusFilter === 'active' ? 'success' : 'outline-secondary' ?>">Active</a>
                            <a href="services.php?status=pending" class="btn btn-<?= $statusFilter === 'pending' ? 'warning' : 'outline-secondary' ?>">Pending</a>
                            <a href="services.php?status=inactive" class="btn btn-<?= $statusFilter === 'inactive' ? 'secondary' : 'outline-secondary' ?>">Inactive</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Service Title</th>
                                <th>Vendor</th>
                                <th>Category</th>
                                <th>City</th>
                                <th>Price</th>
                                <th>Featured</th>
                                <th>Status</th>
                                <th width="160">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($services as $s): ?>
                                <tr>
                                    <td><?= (int)$s['id'] ?></td>
                                    <td><strong><?= e($s['title']) ?></strong></td>
                                    <td><?= e($s['vendor_name']) ?></td>
                                    <td><?= e($s['category_name']) ?></td>
                                    <td><?= e($s['city']) ?></td>
                                    <td><?= format_currency($s['price']) ?> <small class="text-muted">/ <?= e($s['price_unit']) ?></small></td>
                                    <td>
                                        <a href="<?= ADMIN_URL ?>/services/status.php?id=<?= (int)$s['id'] ?>&action=featured&csrf=<?= urlencode(csrf_token()) ?>"
                                           class="btn btn-xs btn-<?= $s['is_featured'] ? 'warning' : 'outline-secondary' ?>">
                                            <i class="fas fa-star"></i> <?= $s['is_featured'] ? 'Yes' : 'No' ?>
                                        </a>
                                    </td>
                                    <td><?= status_badge($s['status']) ?></td>
                                    <td>
                                        <a href="<?= ADMIN_URL ?>/services/edit.php?id=<?= (int)$s['id'] ?>" class="btn btn-xs btn-info" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <?php if ($s['status'] !== 'active'): ?>
                                            <a href="<?= ADMIN_URL ?>/services/status.php?id=<?= (int)$s['id'] ?>&status=active&csrf=<?= urlencode(csrf_token()) ?>" class="btn btn-xs btn-success" title="Activate">
                                                <i class="fas fa-check"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($s['status'] !== 'inactive'): ?>
                                            <a href="<?= ADMIN_URL ?>/services/status.php?id=<?= (int)$s['id'] ?>&status=inactive&csrf=<?= urlencode(csrf_token()) ?>" class="btn btn-xs btn-secondary" title="Deactivate">
                                                <i class="fas fa-pause"></i>
                                            </a>
                                        <?php endif; ?>
                                        <a href="<?= ADMIN_URL ?>/services/delete.php?id=<?= (int)$s['id'] ?>&csrf=<?= urlencode(csrf_token()) ?>"
                                           class="btn btn-xs btn-danger"
                                           onclick="return confirm('Delete this service listing?');"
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
