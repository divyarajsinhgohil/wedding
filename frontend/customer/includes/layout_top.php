<?php
/**
 * Customer panel shell: sidebar + top bar. Set $pageTitle and $activeSide first.
 * In the real app, put the session/auth check for role = 'customer' here.
 */
$bodyClass  = 'app-body';
$activeSide = $activeSide ?? '';
require __DIR__ . '/../../includes/head.php';

$pendingBookings = count(array_filter($bookings, fn($b) => $b['status'] === 'pending'));
$sideNav = [
    'Planning' => [
        'dashboard' => ['Dashboard',  'fas fa-th-large',        'customer/dashboard.php'],
        'wedding'   => ['My wedding', 'fas fa-ring',            'customer/wedding.php'],
        'budget'    => ['Budget',     'fas fa-wallet',          'customer/budget.php'],
        'guests'    => ['Guests',     'fas fa-users',           'customer/guests.php'],
        'checklist' => ['Checklist',  'fas fa-tasks',           'customer/checklist.php'],
    ],
    'Vendors' => [
        'bookings'  => ['Bookings',     'fas fa-calendar-check', 'customer/bookings.php', $pendingBookings],
        'wishlist'  => ['Wishlist',     'far fa-heart',          'customer/wishlist.php', 4],
        'find'      => ['Find vendors', 'fas fa-search',         'vendors.php'],
    ],
];
?>
<div class="app">
    <aside class="app-sidebar" aria-label="Customer menu">
        <?= brand_logo() ?>

        <div class="plan-switch">
            <img src="<?= img('hero_couple.jpg') ?>" alt="">
            <div>
                <strong><?= e($customer['plan_title']) ?></strong>
                <small><?= date('j M Y', strtotime($customer['wedding_date'])) ?></small>
            </div>
            <i class="fas fa-chevron-down" aria-hidden="true"></i>
        </div>

        <?php foreach ($sideNav as $label => $items): ?>
            <div class="side-label"><?= $label ?></div>
            <ul class="side-nav">
                <?php foreach ($items as $key => $item): ?>
                    <li>
                        <a href="<?= url($item[2]) ?>" class="<?= $activeSide === $key ? 'active' : '' ?>"<?= $activeSide === $key ? ' aria-current="page"' : '' ?>>
                            <i class="<?= $item[1] ?>"></i> <?= $item[0] ?>
                            <?php if (!empty($item[3])): ?><span class="pill"><?= (int)$item[3] ?></span><?php endif; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endforeach; ?>
        <div class="side-label">Account</div>
        <ul class="side-nav">
            <li><a href="<?= url('auth/login.php') ?>"><i class="fas fa-sign-out-alt"></i> Log out</a></li>
        </ul>

        <div class="side-help mt-3">
            <strong>Need a hand?</strong>
            <p>A WedEase planner can review your budget and suggest vendors.</p>
            <a href="<?= url('contact.php') ?>" class="btn btn-gold btn-sm btn-block">Talk to a planner</a>
        </div>
    </aside>

    <div class="app-main">
        <header class="app-topbar">
            <button class="icon-btn side-toggle" type="button" data-sidebar-toggle aria-label="Open menu"><i class="fas fa-bars"></i></button>
            <form class="search" action="<?= url('vendors.php') ?>" role="search">
                <label class="sr-only" for="topSearch">Search vendors</label>
                <div class="input-icon"><i class="fas fa-search"></i><input id="topSearch" class="input" name="q" placeholder="Search vendors, services…"></div>
            </form>
            <div class="topbar-right">
                <button class="icon-btn" type="button" aria-label="Notifications (3 new)"><i class="far fa-bell"></i><span class="dot"></span></button>
                <a href="<?= url('customer/wedding.php') ?>" class="user-chip">
                    <span class="avatar avatar-initials"><?= initials($customer['name']) ?></span>
                    <span><?= e($customer['name']) ?></span>
                </a>
            </div>
        </header>

        <div class="app-content">
