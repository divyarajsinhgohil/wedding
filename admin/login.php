<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/includes/functions.php';

if (!empty($_SESSION['admin_id']) && ($_SESSION['admin_role'] ?? '') === 'admin') {
    redirect(ADMIN_URL . '/dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password   = $_POST['password'] ?? '';

    if ($identifier === '' || $password === '') {
        $error = 'Please enter both username/email and password.';
    } else {
        $pdo  = getDB();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE (username = ? OR email = ?) AND role = 'admin' LIMIT 1");
        $stmt->execute([$identifier, $identifier]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            if ($admin['status'] !== 'active') {
                $error = 'This administrator account is currently inactive.';
            } else {
                session_regenerate_id(true);
                $_SESSION['admin_id']       = (int)$admin['id'];
                $_SESSION['admin_name']     = $admin['name'];
                $_SESSION['admin_username'] = $admin['username'] ?: $admin['email'];
                $_SESSION['admin_role']     = 'admin';
                set_flash('success', 'Welcome back, ' . $admin['name'] . '!');
                redirect(ADMIN_URL . '/dashboard.php');
            }
        } else {
            $error = 'Invalid administrator credentials.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="<?= ADMINLTE_URL ?>/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= ADMINLTE_URL ?>/dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page" style="background: linear-gradient(135deg, #fdf2f4 0%, #f4f6f9 100%);">
<div class="login-box">
    <div class="card card-outline card-danger shadow">
        <div class="card-header text-center">
            <a href="<?= BASE_URL ?>/index.php" class="h1">
                <i class="fas fa-heart text-danger mr-1"></i><b>Wed</b>Ease
            </a>
            <p class="text-muted mb-0 small">Administrator Portal</p>
        </div>
        <div class="card-body">
            <p class="login-box-msg">Sign in to manage the wedding platform</p>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2"><?= e($error) ?></div>
            <?php endif; ?>
            <?php include __DIR__ . '/includes/flash.php'; ?>

            <form method="post" action="">
                <div class="input-group mb-3">
                    <input type="text" name="identifier" class="form-control" placeholder="Username or Email" value="<?= e($_POST['identifier'] ?? '') ?>" required autofocus>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-user"></span></div>
                    </div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-lock"></span></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-danger btn-block">
                            <i class="fas fa-sign-in-alt mr-1"></i> Sign In
                        </button>
                    </div>
                </div>
            </form>

            <p class="mt-3 mb-0 text-center small text-muted">
                Need to initialize DB? <a href="<?= BASE_URL ?>/install.php">Run Setup</a>
            </p>
        </div>
    </div>
</div>
<script src="<?= ADMINLTE_URL ?>/plugins/jquery/jquery.min.js"></script>
<script src="<?= ADMINLTE_URL ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= ADMINLTE_URL ?>/dist/js/adminlte.min.js"></script>
</body>
</html>
