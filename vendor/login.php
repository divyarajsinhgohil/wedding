<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/migrate.php';
require_once __DIR__ . '/../admin/includes/functions.php';

$pdo = getDB();
ensure_feature_request_tables($pdo);

if (!empty($_SESSION['vendor_id'])) {
    redirect(BASE_URL . '/vendor/dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password   = $_POST['password'] ?? '';

    if ($identifier === '' || $password === '') {
        $error = 'Please enter your email/username and password.';
    } else {
        $stmt = $pdo->prepare("
            SELECT u.*, v.id AS vendor_profile_id, v.business_name, v.approval_status
            FROM users u
            JOIN vendors v ON v.user_id = u.id
            WHERE (u.email = ? OR u.username = ?) AND u.role = 'vendor'
            LIMIT 1
        ");
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['vendor_user_id'] = (int)$user['id'];
            $_SESSION['vendor_id']      = (int)$user['vendor_profile_id'];
            $_SESSION['vendor_name']    = $user['business_name'];
            redirect(BASE_URL . '/vendor/dashboard.php');
        } else {
            $error = 'Invalid vendor credentials.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vendor Login | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= ADMINLTE_URL ?>/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= ADMINLTE_URL ?>/dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page" style="background: linear-gradient(135deg, #eef4ff 0%, #f4f6f9 100%);">
<div class="login-box">
    <div class="card card-outline card-primary shadow">
        <div class="card-header text-center">
            <a href="<?= BASE_URL ?>/index.php" class="h1"><i class="fas fa-store text-primary mr-1"></i><b>Wed</b>Ease</a>
            <p class="text-muted mb-0 small">Vendor Portal</p>
        </div>
        <div class="card-body">
            <p class="login-box-msg">Sign in to accept or reject wedding requests</p>
            <?php if ($error): ?>
                <div class="alert alert-danger py-2"><?= e($error) ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="input-group mb-3">
                    <input type="text" name="identifier" class="form-control" placeholder="Vendor Email or Username" required autofocus>
                    <div class="input-group-append"><div class="input-group-text"><span class="fas fa-envelope"></span></div></div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-sign-in-alt mr-1"></i> Sign In</button>
            </form>
            <p class="mt-3 mb-0 text-center small">
                <a href="<?= BASE_URL ?>/index.php">Back to Home</a>
            </p>
        </div>
    </div>
</div>
</body>
</html>
