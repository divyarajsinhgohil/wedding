<?php
require_once __DIR__ . '/../includes/config.php';
$pageTitle = 'Log in';
$bodyClass = 'auth-body';
require __DIR__ . '/../includes/head.php';
?>

<div class="auth-layout">
    <div class="auth-visual">
        <img src="<?= img('hero_couple.jpg') ?>" alt="">
        <?= brand_logo() ?>
        <div class="auth-visual-content">
            <span class="deva" lang="hi">॥ शुभ विवाह ॥</span>
            <blockquote>&ldquo;We booked our venue, photographer and caterer in one weekend, and never opened a spreadsheet.&rdquo;</blockquote>
            <cite>Riya &amp; Karan &middot; married in Udaipur</cite>
        </div>
    </div>

    <main class="auth-panel">
        <div class="auth-box">
            <a href="<?= url('index.php') ?>" class="auth-back"><i class="fas fa-arrow-left"></i> Back to home</a>
            <h1>Welcome back</h1>
            <p>Log in to continue planning, or to manage your bookings as a vendor.</p>

            <div class="segmented" data-segmented role="group" aria-label="Account type">
                <button type="button" class="active" data-value="customer" aria-pressed="true"><i class="fas fa-heart"></i> Couple</button>
                <button type="button" data-value="vendor" aria-pressed="false"><i class="fas fa-store"></i> Vendor</button>
                <input type="hidden" name="role" value="customer" form="loginForm">
            </div>

            <form id="loginForm" method="post" action="#">
                <div class="field">
                    <label for="lEmail">Email or username</label>
                    <div class="input-icon"><i class="far fa-envelope"></i><input id="lEmail" class="input" name="email" autocomplete="username" placeholder="you@example.com" required></div>
                </div>
                <div class="field">
                    <label for="lPass">Password</label>
                    <div class="input-icon"><i class="fas fa-lock"></i><input id="lPass" class="input" type="password" name="password" autocomplete="current-password" placeholder="Your password" required><button type="button" class="toggle-pass" aria-label="Show password"><i class="far fa-eye"></i></button></div>
                </div>
                <div class="auth-row">
                    <label class="check"><input type="checkbox" name="remember"> Remember me</label>
                    <a href="#">Forgot password?</a>
                </div>
                <button class="btn btn-primary btn-block btn-lg" type="submit">Log in</button>
            </form>

            <div class="divider">New to WedEase?</div>
            <a href="<?= url('auth/register.php') ?>" class="btn btn-light btn-block">Create a free account</a>

            <p class="auth-foot">Administrator? <a href="<?= ADMIN_URL ?>/login.php">Admin login</a></p>
        </div>
    </main>
</div>

<?php require __DIR__ . '/../includes/foot.php'; ?>
