<?php
require_once __DIR__ . '/../includes/auth_check.php';

$pageTitle = 'Service Categories';
$pdo = getDB();

$categories = $pdo->query("
    SELECT c.*, (SELECT COUNT(*) FROM services s WHERE s.category_id = c.id) AS service_count
    FROM categories c
    ORDER BY c.id DESC
")->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Wedding Service Categories</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= ADMIN_URL ?>/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Categories</li>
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
                    <h3 class="card-title">All Categories</h3>
                    <div class="card-tools">
                        <a href="<?= ADMIN_URL ?>/category/add.php" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus mr-1"></i> Add Category
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Icon</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Services</th>
                                <th>Status</th>
                                <th width="130">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $cat): ?>
                                <tr>
                                    <td><?= (int)$cat['id'] ?></td>
                                    <td class="text-center"><i class="<?= e($cat['icon']) ?> fa-lg text-danger"></i></td>
                                    <td>
                                        <strong><?= e($cat['name']) ?></strong><br>
                                        <small class="text-muted"><?= e($cat['slug']) ?></small>
                                    </td>
                                    <td><?= e($cat['description'] ?: '—') ?></td>
                                    <td><span class="badge badge-info"><?= (int)$cat['service_count'] ?></span></td>
                                    <td><?= status_badge($cat['status']) ?></td>
                                    <td>
                                        <a href="<?= ADMIN_URL ?>/category/edit.php?id=<?= (int)$cat['id'] ?>" class="btn btn-xs btn-info" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= ADMIN_URL ?>/category/delete.php?id=<?= (int)$cat['id'] ?>&csrf=<?= urlencode(csrf_token()) ?>"
                                           class="btn btn-xs btn-danger"
                                           onclick="return confirm('Delete this category?');"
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
