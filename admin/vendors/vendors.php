<?php
require_once __DIR__ . '/../includes/auth_check.php';

$pageTitle = 'Manage Vendors';
$pdo = getDB();

$statusFilter = $_GET['status'] ?? '';
$sql = "SELECT v.*, u.name AS owner_name, u.email, u.phone, c.name AS category_name,
               (SELECT COUNT(*) FROM services s WHERE s.vendor_id = v.id) AS service_count
        FROM vendors v
        JOIN users u ON u.id = v.user_id
        LEFT JOIN categories c ON c.id = v.category_id";
$params = [];
if (in_array($statusFilter, ['pending', 'approved', 'rejected'], true)) {
    $sql .= " WHERE v.approval_status = ?";
    $params[] = $statusFilter;
}
$sql .= " ORDER BY v.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$vendors = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Vendor Accounts &amp; Approvals</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= ADMIN_URL ?>/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Vendors</li>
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
                    <h3 class="card-title">Registered Vendors</h3>
                    <div class="card-tools d-flex align-items-center">
                        <a href="<?= ADMIN_URL ?>/vendors/add.php" class="btn btn-sm btn-primary mr-2">
                            <i class="fas fa-plus mr-1"></i> Add Vendor
                        </a>
                        <div class="btn-group btn-group-sm">
                            <a href="vendors.php" class="btn btn-<?= $statusFilter === '' ? 'primary' : 'outline-secondary' ?>">All</a>
                            <a href="vendors.php?status=pending" class="btn btn-<?= $statusFilter === 'pending' ? 'warning' : 'outline-secondary' ?>">Pending</a>
                            <a href="vendors.php?status=approved" class="btn btn-<?= $statusFilter === 'approved' ? 'success' : 'outline-secondary' ?>">Approved</a>
                            <a href="vendors.php?status=rejected" class="btn btn-<?= $statusFilter === 'rejected' ? 'danger' : 'outline-secondary' ?>">Rejected</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Business Name</th>
                                <th>Category</th>
                                <th>City</th>
                                <th>Contact</th>
                                <th>Starting Price</th>
                                <th>Commission</th>
                                <th>Services</th>
                                <th>Featured</th>
                                <th>Approval</th>
                                <th width="180">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($vendors as $v): ?>
                                <tr>
                                    <td><?= (int)$v['id'] ?></td>
                                    <td>
                                        <strong><?= e($v['business_name']) ?></strong><br>
                                        <small class="text-muted"><?= e($v['experience_years']) ?> yrs exp</small>
                                    </td>
                                    <td><?= e($v['category_name'] ?? 'General') ?></td>
                                    <td><?= e($v['city']) ?></td>
                                    <td><small><?= e($v['email']) ?><br><?= e($v['phone'] ?: '—') ?></small></td>
                                    <td><?= format_currency($v['starting_price']) ?></td>
                                    <td><span class="badge badge-dark"><?= number_format((float)($v['commission_percent'] ?? 10), 1) ?>%</span></td>
                                    <td><span class="badge badge-info"><?= (int)$v['service_count'] ?></span></td>
                                    <td>
                                        <a href="<?= ADMIN_URL ?>/vendors/approve.php?id=<?= (int)$v['id'] ?>&action=featured&csrf=<?= urlencode(csrf_token()) ?>"
                                           class="btn btn-xs btn-<?= $v['is_featured'] ? 'warning' : 'outline-secondary' ?>">
                                            <i class="fas fa-star"></i> <?= $v['is_featured'] ? 'Yes' : 'No' ?>
                                        </a>
                                    </td>
                                    <td><?= status_badge($v['approval_status']) ?></td>
                                    <td>
                                        <a href="<?= ADMIN_URL ?>/vendors/edit.php?id=<?= (int)$v['id'] ?>" class="btn btn-xs btn-info" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <?php if ($v['approval_status'] !== 'approved'): ?>
                                            <a href="<?= ADMIN_URL ?>/vendors/approve.php?id=<?= (int)$v['id'] ?>&status=approved&csrf=<?= urlencode(csrf_token()) ?>"
                                               class="btn btn-xs btn-success" title="Approve">
                                                <i class="fas fa-check"></i> Approve
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($v['approval_status'] !== 'rejected'): ?>
                                            <a href="<?= ADMIN_URL ?>/vendors/approve.php?id=<?= (int)$v['id'] ?>&status=rejected&csrf=<?= urlencode(csrf_token()) ?>"
                                               class="btn btn-xs btn-warning" title="Reject">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        <?php endif; ?>
                                        <a href="<?= ADMIN_URL ?>/vendors/delete.php?id=<?= (int)$v['id'] ?>&csrf=<?= urlencode(csrf_token()) ?>"
                                           class="btn btn-xs btn-danger"
                                           onclick="return confirm('Delete this vendor and all their services?');"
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
