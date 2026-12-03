<?php
require_once __DIR__ . '/../includes/auth_check.php';

$pageTitle = 'Reply to Message';
$pdo = getDB();
$id  = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$msg = $stmt->fetch();

if (!$msg) {
    set_flash('danger', 'Message not found.');
    redirect(ADMIN_URL . '/messages/messages.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $reply  = trim($_POST['admin_reply'] ?? '');
    $status = in_array($_POST['status'] ?? 'replied', ['unread', 'read', 'replied'], true) ? $_POST['status'] : 'replied';
    $pdo->prepare("UPDATE contact_messages SET admin_reply = ?, status = ? WHERE id = ?")->execute([$reply, $status, $id]);
    set_flash('success', 'Message updated.');
    redirect(ADMIN_URL . '/messages/messages.php');
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Message #<?= (int)$msg['id'] ?></h1></div>
                <div class="col-sm-6 text-right">
                    <a href="<?= ADMIN_URL ?>/messages/messages.php" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Messages
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-maroon-outline mx-auto" style="max-width: 650px;">
                <div class="card-header"><h3 class="card-title"><?= e($msg['subject']) ?></h3></div>
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="card-body">
                        <p><strong>From:</strong> <?= e($msg['name']) ?> (<?= e($msg['email']) ?>)</p>
                        <div class="p-3 bg-light rounded mb-3"><?= e($msg['message']) ?></div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="unread" <?= $msg['status'] === 'unread' ? 'selected' : '' ?>>Unread</option>
                                <option value="read" <?= $msg['status'] === 'read' ? 'selected' : '' ?>>Read</option>
                                <option value="replied" <?= ($msg['status'] === 'replied' || $msg['status'] === 'unread') ? 'selected' : '' ?>>Replied</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Admin Reply / Notes</label>
                            <textarea name="admin_reply" class="form-control" rows="4"><?= e($msg['admin_reply'] ?? '') ?></textarea>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Reply</button>
                        <a href="<?= ADMIN_URL ?>/messages/messages.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
