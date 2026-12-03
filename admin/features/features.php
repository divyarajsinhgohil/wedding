<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../../config/migrate.php';

$pageTitle = 'Front-End Wedding Features';
$pdo = getDB();
ensure_feature_request_tables($pdo);

$features = $pdo->query("
    SELECT wf.*, c.name AS category_name
    FROM wedding_features wf
    LEFT JOIN categories c ON c.id = wf.category_id
    ORDER BY wf.id DESC
")->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Wedding Package Features (Front-End)</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= ADMIN_URL ?>/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Wedding Features</li>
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
                    <h3 class="card-title">Features Shown to Customers on Home Page</h3>
                    <div class="card-tools">
                        <a href="<?= ADMIN_URL ?>/features/add.php" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus mr-1"></i> Add New Feature
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Feature Name</th>
                                <th>Category</th>
                                <th>Base Price</th>
                                <th>Unit</th>
                                <th>Status</th>
                                <th width="130">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($features as $f): ?>
                                <tr>
                                    <td><?= (int)$f['id'] ?></td>
                                    <td>
                                        <strong><?= e($f['name']) ?></strong><br>
                                        <small class="text-muted"><?= e($f['description']) ?></small>
                                    </td>
                                    <td><?= e($f['category_name'] ?? 'General') ?></td>
                                    <td><strong><?= format_currency($f['base_price']) ?></strong></td>
                                    <td><?= e($f['price_unit']) ?></td>
                                    <td><?= status_badge($f['is_active'] ? 'active' : 'inactive') ?></td>
                                    <td>
                                        <a href="<?= ADMIN_URL ?>/features/edit.php?id=<?= (int)$f['id'] ?>" class="btn btn-xs btn-info" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= ADMIN_URL ?>/features/delete.php?id=<?= (int)$f['id'] ?>&csrf=<?= urlencode(csrf_token()) ?>"
                                           class="btn btn-xs btn-danger"
                                           onclick="return confirm('Delete this wedding feature?');"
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
