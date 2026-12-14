<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= ADMIN_URL ?>/dashboard.php" class="brand-link text-center">
        <?php if ($sidebarLogo = site_logo_url()): ?>
            <img src="<?= e($sidebarLogo) ?>" alt="" class="brand-logo-img mr-2">
        <?php else: ?>
            <i class="fas fa-heart text-danger mr-2"></i>
        <?php endif; ?>
        <span class="brand-text font-weight-bold"><?= e(setting('site_name')) ?> Admin</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="image">
                <span class="img-circle elevation-2 bg-danger text-white d-inline-flex align-items-center justify-content-center" style="width:34px;height:34px;font-weight:bold;">
                    <?= strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)) ?>
                </span>
            </div>
            <div class="info">
                <a href="<?= ADMIN_URL ?>/dashboard.php" class="d-block"><?= e($_SESSION['admin_name'] ?? 'Administrator') ?></a>
                <small class="text-success"><i class="fas fa-circle fa-xs mr-1"></i> Online</small>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="<?= ADMIN_URL ?>/dashboard.php" class="nav-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">USER &amp; VENDOR MANAGEMENT</li>
                <li class="nav-item">
                    <a href="<?= ADMIN_URL ?>/customers/customers.php" class="nav-link <?= in_array($currentPage, ['customers.php', 'view.php'], true) ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Customers</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= ADMIN_URL ?>/requests/requests.php" class="nav-link <?= $currentPage === 'requests.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-clipboard-list"></i>
                        <p>Wedding Requests</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= ADMIN_URL ?>/vendors/vendors.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/vendors/') !== false ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-store"></i>
                        <p>
                            Vendors
                            <?php if (($pendingVendorsCount ?? 0) > 0): ?>
                                <span class="right badge badge-warning"><?= $pendingVendorsCount ?></span>
                            <?php endif; ?>
                        </p>
                    </a>
                </li>

                <li class="nav-header">CATALOG &amp; BOOKINGS</li>
                <li class="nav-item">
                    <a href="<?= ADMIN_URL ?>/category/category.php" class="nav-link <?= in_array($currentPage, ['category.php', 'add.php', 'edit.php'], true) && strpos($_SERVER['PHP_SELF'], '/category/') !== false ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-th-list"></i>
                        <p>Service Categories</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= ADMIN_URL ?>/features/features.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/features/') !== false ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tasks"></i>
                        <p>Wedding Features</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= ADMIN_URL ?>/services/services.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/services/') !== false ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-concierge-bell"></i>
                        <p>Service Listings</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= ADMIN_URL ?>/bookings/bookings.php" class="nav-link <?= in_array($currentPage, ['bookings.php', 'edit.php'], true) && strpos($_SERVER['PHP_SELF'], '/bookings/') !== false ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-calendar-check"></i>
                        <p>
                            Bookings
                            <?php if (($pendingBookingsCount ?? 0) > 0): ?>
                                <span class="right badge badge-info"><?= $pendingBookingsCount ?></span>
                            <?php endif; ?>
                        </p>
                    </a>
                </li>

                <li class="nav-header">MODERATION &amp; REPORTS</li>
                <li class="nav-item">
                    <a href="<?= ADMIN_URL ?>/reviews/reviews.php" class="nav-link <?= $currentPage === 'reviews.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-star"></i>
                        <p>Reviews</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= ADMIN_URL ?>/messages/messages.php" class="nav-link <?= in_array($currentPage, ['messages.php', 'reply.php'], true) ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-envelope"></i>
                        <p>
                            Contact Messages
                            <?php if (($unreadMessagesCount ?? 0) > 0): ?>
                                <span class="right badge badge-danger"><?= $unreadMessagesCount ?></span>
                            <?php endif; ?>
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= ADMIN_URL ?>/reports/reports.php" class="nav-link <?= $currentPage === 'reports.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <p>Summary Reports</p>
                    </a>
                </li>

                <li class="nav-header">SETTINGS</li>
                <li class="nav-item">
                    <a href="<?= ADMIN_URL ?>/settings/settings.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/settings/') !== false ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-address-card"></i>
                        <p>Website &amp; Contact</p>
                    </a>
                </li>

                <li class="nav-header">ACCOUNT</li>
                <li class="nav-item">
                    <a href="<?= ADMIN_URL ?>/logout.php" class="nav-link">
                        <i class="nav-icon fas fa-sign-out-alt text-danger"></i>
                        <p>Logout</p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
