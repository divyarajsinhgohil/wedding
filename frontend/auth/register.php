<?php
require_once __DIR__ . '/../includes/config.php';
$pageTitle = 'Create your account';
$bodyClass = 'auth-body';
require __DIR__ . '/../includes/head.php';

$isVendor = ($_GET['role'] ?? '') === 'vendor';
?>

<div class="auth-layout">
    <div class="auth-visual">
        <img src="<?= img('wedding_ceremony.jpg') ?>" alt="">
        <?= brand_logo() ?>
        <div class="auth-visual-content">
            <span class="deva" lang="hi">॥ शुभ विवाह ॥</span>
            <blockquote>Plan every function, guest and rupee in one place.</blockquote>
            <cite>Free for couples &middot; Free listings for approved vendors</cite>
        </div>
    </div>

    <main class="auth-panel">
        <div class="auth-box">
            <a href="<?= url('index.php') ?>" class="auth-back"><i class="fas fa-arrow-left"></i> Back to home</a>
            <h1>Create your account</h1>
            <p>Takes about a minute. You can add your wedding details later.</p>

            <div class="segmented" data-segmented="#regForm" role="group" aria-label="Account type">
                <button type="button" class="<?= $isVendor ? '' : 'active' ?>" data-value="customer" aria-pressed="<?= $isVendor ? 'false' : 'true' ?>"><i class="fas fa-heart"></i> I'm getting married</button>
                <button type="button" class="<?= $isVendor ? 'active' : '' ?>" data-value="vendor" aria-pressed="<?= $isVendor ? 'true' : 'false' ?>"><i class="fas fa-store"></i> I'm a vendor</button>
                <input type="hidden" name="role" value="<?= $isVendor ? 'vendor' : 'customer' ?>" form="regForm">
            </div>

            <form id="regForm" class="<?= $isVendor ? 'is-vendor' : '' ?>" method="post" action="#">
                <div class="field">
                    <label for="rName">Full name</label>
                    <div class="input-icon"><i class="far fa-user"></i><input id="rName" class="input" name="name" autocomplete="name" placeholder="Your full name" required></div>
                </div>
                <div class="form-row">
                    <div class="field">
                        <label for="rEmail">Email</label>
                        <input id="rEmail" class="input" type="email" name="email" autocomplete="email" placeholder="you@example.com" required>
                    </div>
                    <div class="field">
                        <label for="rPhone">Phone</label>
                        <input id="rPhone" class="input" type="tel" name="phone" autocomplete="tel" placeholder="+91" required>
                    </div>
                </div>

                <div class="vendor-only">
                    <div class="field">
                        <label for="rBusiness">Business name</label>
                        <div class="input-icon"><i class="fas fa-store"></i><input id="rBusiness" class="input" name="business_name" placeholder="As couples will see it"></div>
                    </div>
                    <div class="form-row">
                        <div class="field">
                            <label for="rCategory">Category</label>
                            <select id="rCategory" class="select" name="category_id">
                                <option value="">Choose…</option>
                                <?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="field">
                            <label for="rCity">City</label>
                            <select id="rCity" class="select" name="city">
                                <option value="">Choose…</option>
                                <?php foreach ($cities as $city): ?><option><?= e($city) ?></option><?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="field">
                    <label for="rPass">Password</label>
                    <div class="input-icon"><i class="fas fa-lock"></i><input id="rPass" class="input" type="password" name="password" autocomplete="new-password" placeholder="At least 8 characters" minlength="8" required data-pass-meter="#passMeter"><button type="button" class="toggle-pass" aria-label="Show password"><i class="far fa-eye"></i></button></div>
                    <div class="pass-meter" id="passMeter" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
                    <span class="hint">Use 8+ characters with a mix of letters, numbers and symbols.</span>
                </div>

                <label class="check mb-3 small"><input type="checkbox" required> I agree to the <a href="#">Terms</a> and <a href="#">Privacy Policy</a></label>

                <button class="btn btn-primary btn-block btn-lg" type="submit">
                    <span data-role-text data-customer="Create my account" data-vendor="Submit for approval"><?= $isVendor ? 'Submit for approval' : 'Create my account' ?></span>
                </button>
                <p class="vendor-only small text-muted text-center mt-2 mb-0"><i class="fas fa-info-circle"></i> Our team reviews new vendors within two working days.</p>
            </form>

            <p class="auth-foot">Already have an account? <a href="<?= url('auth/login.php') ?>">Log in</a></p>
        </div>
    </main>
</div>

<?php require __DIR__ . '/../includes/foot.php'; ?>
