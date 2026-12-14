<?php
/** Public site header. Set $activeNav to one of the $navItems keys. */
require __DIR__ . '/head.php';

$activeNav = $activeNav ?? '';
$navItems = [
    'home'     => ['Home',            'index.php'],
    'services' => ['Services',        'services.php'],
    'vendors'  => ['Vendors',         'vendors.php'],
    'plan'     => ['Plan My Wedding', 'plan.php'],
    'about'    => ['About',           'about.php'],
    'contact'  => ['Contact',         'contact.php'],
];
$navLink = function (string $key) use ($navItems, $activeNav): string {
    [$label, $href] = $navItems[$key];
    $on = $activeNav === $key;
    return '<a href="' . url($href) . '" class="' . ($on ? 'active' : '') . '"' . ($on ? ' aria-current="page"' : '') . '>' . $label . '</a>';
};

// Phone + email from Admin → Website & Contact
$topbarContact = '';
if (($phone = setting('contact_phone')) !== '') {
    $topbarContact .= '<a class="hide-sm" href="' . e(phone_href($phone)) . '"><i class="fas fa-phone-alt"></i>' . e($phone) . '</a>';
}
if (($email = setting('contact_email')) !== '') {
    $topbarContact .= '<a class="hide-sm" href="mailto:' . e($email) . '"><i class="far fa-envelope"></i>' . e($email) . '</a>';
}
?>
<?php if (THEME === 'royal'): ?>
<!-- Option 2 · Peacock Royale: centred crest, split navigation -->
<div class="topbar">
    <div class="container">
        <div class="topbar-group">
            <span class="deva" lang="hi">॥ शुभ विवाह ॥</span>
            <?= $topbarContact ?>
        </div>
        <div class="topbar-group hide-sm">
            <a href="<?= BASE_URL ?>/vendor/login.php"><i class="fas fa-store"></i>For vendors</a>
            <a href="<?= url('auth/login.php') ?>"><i class="far fa-user"></i>Log in</a>
            <a href="<?= url('auth/register.php') ?>" class="topbar-cta">Get started free</a>
        </div>
    </div>
</div>

<header class="site-header royal-header" id="siteHeader">
    <div class="container">
        <nav class="main-nav nav-left" aria-label="Main">
            <?= $navLink('home') . $navLink('services') . $navLink('vendors') ?>
        </nav>
        <div class="brand-crest">
            <?= brand_logo() ?>
            <span class="brand-tag">Wedding planners &middot; Since 2026</span>
        </div>
        <nav class="main-nav nav-right" aria-label="More">
            <?= $navLink('plan') . $navLink('about') . $navLink('contact') ?>
        </nav>
        <button class="nav-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mobileNav" data-nav-toggle>
            <i class="fas fa-bars"></i>
        </button>
    </div>
</header>
<?php else: ?>
<div class="topbar">
    <div class="container">
        <div class="topbar-group">
            <span class="deva" lang="hi">॥ शुभ विवाह ॥</span>
            <?= $topbarContact ?>
        </div>
        <div class="topbar-group hide-sm">
            <a href="<?= BASE_URL ?>/vendor/login.php"><i class="fas fa-store"></i>Vendor login</a>
            <a href="<?= url('contact.php#faq') ?>"><i class="far fa-question-circle"></i>Help</a>
            <?= social_icons() ?>
        </div>
    </div>
</div>

<header class="site-header" id="siteHeader">
    <div class="container">
        <?= brand_logo() ?>

        <nav class="main-nav" aria-label="Main">
            <?php foreach (array_keys($navItems) as $key): ?>
                <?= $navLink($key) ?>
            <?php endforeach; ?>
        </nav>

        <div class="header-actions">
            <a href="<?= url('auth/login.php') ?>" class="btn btn-ghost btn-sm hide-md"><i class="far fa-user"></i> Log in</a>
            <a href="<?= url('auth/register.php') ?>" class="btn btn-primary btn-sm">Get started</a>
            <button class="nav-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mobileNav" data-nav-toggle>
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
</header>
<?php endif; ?>

<nav class="mobile-nav" id="mobileNav" aria-label="Mobile">
    <?php foreach ($navItems as $key => [$label, $href]): ?>
        <a href="<?= url($href) ?>" class="<?= $activeNav === $key ? 'active' : '' ?>"><?= $label ?> <i class="fas fa-chevron-right small text-muted"></i></a>
    <?php endforeach; ?>
    <a href="<?= url('auth/register.php') ?>" class="btn btn-primary btn-block">Create free account</a>
    <a href="<?= url('auth/login.php') ?>" class="btn btn-outline btn-block">Log in</a>
</nav>

<main id="main">
