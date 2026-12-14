<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Wedding services';
$activeNav = 'services';
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <ol class="breadcrumb">
            <li><a href="<?= url('index.php') ?>">Home</a></li>
            <li>Services</li>
        </ol>
        <h1>Wedding services</h1>
        <p>Twelve categories that cover a typical Indian wedding, from the venue to the cake. Pick one to see approved vendors, their packages and reviews.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid grid-2">
            <?php foreach ($categories as $c): ?>
                <a class="service-card reveal" href="<?= url('vendors.php?category=' . $c['slug']) ?>">
                    <div class="sc-media">
                        <?php if ($c['image']): ?>
                            <img src="<?= img($c['image']) ?>" alt="" loading="lazy">
                        <?php else: ?>
                            <i class="<?= e($c['icon']) ?>"></i>
                        <?php endif; ?>
                    </div>
                    <div class="sc-body">
                        <h3><?= e($c['name']) ?></h3>
                        <p><?= e($c['description']) ?></p>
                        <div class="sc-foot">
                            <span><span class="text-muted">From</span> <b><?= inr($c['from']) ?></b> <span class="text-muted"><?= e($c['unit'] ?? '') ?></span> &middot; <span class="text-muted"><?= (int)$c['vendor_count'] ?> vendors</span></span>
                            <span class="arrow"><i class="fas fa-arrow-right"></i></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-sm" style="padding-top:0">
    <div class="container">
        <div class="cta-band">
            <div>
                <span class="eyebrow">Need several services?</span>
                <h2>Build one package instead of twelve searches</h2>
                <p>Tick the services you need and get an instant estimate. Our team matches each one with approved vendors in your city.</p>
                <div class="cta-actions">
                    <a href="<?= url('plan.php') ?>" class="btn btn-gold btn-lg">Build my package</a>
                    <a href="<?= url('contact.php') ?>" class="btn btn-on-dark btn-lg">Talk to a planner</a>
                </div>
            </div>
            <div class="estimate-card">
                <div class="cat-icon mb-2"><i class="fas fa-headset"></i></div>
                <h3 class="mb-1">Prefer a call?</h3>
                <p class="text-muted small">Our planners help you split your budget across services before you contact any vendor.</p>
                <div class="est-row"><span>Phone</span><b><?= e(setting('contact_phone')) ?></b></div>
                <div class="est-row" style="border-bottom:0"><span>Hours</span><b><?= e(setting('contact_hours')) ?></b></div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
