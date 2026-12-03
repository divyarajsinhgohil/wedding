<?php
require_once __DIR__ . '/../includes/auth_check.php';

$pageTitle = 'Contact Messages';
$pdo = getDB();

$statusFilter = $_GET['status'] ?? '';
$sql = "SELECT * FROM contact_messages";
$params = [];
if (in_array($statusFilter, ['unread', 'read', 'replied'], true)) {
    $sql .= " WHERE status = ?";
    $params[] = $statusFilter;
}
$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$messages = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Contact Messages</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= ADMIN_URL ?>/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Messages</li>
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
                    <h3 class="card-title">Inquiries &amp; Support Messages</h3>
                    <div class="card-tools">
                        <div class="btn-group btn-group-sm">
                            <a href="messages.php" class="btn btn-<?= $statusFilter === '' ? 'primary' : 'outline-secondary' ?>">All</a>
                            <a href="messages.php?status=unread" class="btn btn-<?= $statusFilter === 'unread' ? 'warning' : 'outline-secondary' ?>">Unread</a>
                            <a href="messages.php?status=read" class="btn btn-<?= $statusFilter === 'read' ? 'info' : 'outline-secondary' ?>">Read</a>
                            <a href="messages.php?status=replied" class="btn btn-<?= $statusFilter === 'replied' ? 'success' : 'outline-secondary' ?>">Replied</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Sender</th>
                                <th>Subject &amp; Message</th>
                                <th>Status</th>
                                <th>Received</th>
                                <th width="130">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $m): ?>
                                <tr>
                                    <td><?= (int)$m['id'] ?></td>
                                    <td>
                                        <strong><?= e($m['name']) ?></strong><br>
                                        <small class="text-muted"><?= e($m['email']) ?><br><?= e($m['phone'] ?: '—') ?></small>
                                    </td>
                                    <td>
                                        <strong><?= e($m['subject']) ?></strong><br>
                                        <small><?= e($m['message']) ?></small>
                                    </td>
                                    <td><?= status_badge($m['status']) ?></td>
                                    <td><?= date('d M Y', strtotime($m['created_at'])) ?></td>
                                    <td>
                                        <a href="<?= ADMIN_URL ?>/messages/reply.php?id=<?= (int)$m['id'] ?>" class="btn btn-xs btn-info" title="View / Reply">
                                            <i class="fas fa-reply"></i>
                                        </a>
                                        <a href="<?= ADMIN_URL ?>/messages/delete.php?id=<?= (int)$m['id'] ?>&csrf=<?= urlencode(csrf_token()) ?>"
                                           class="btn btn-xs btn-danger"
                                           onclick="return confirm('Delete this message?');"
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
