<?php
// Fetch quick counts for navbar badges
$pdo = getDB();
$pendingVendorsCount  = (int)$pdo->query("SELECT COUNT(*) FROM vendors WHERE approval_status = 'pending'")->fetchColumn();
$pendingBookingsCount = (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn();
$unreadMessagesCount  = (int)$pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'unread'")->fetchColumn();
$totalAlerts = $pendingVendorsCount + $pendingBookingsCount + $unreadMessagesCount;
?>
<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= ADMIN_URL ?>/dashboard.php" class="nav-link">Home</a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= BASE_URL ?>/index.php" target="_blank" class="nav-link">View Site</a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Notifications Dropdown Menu -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="far fa-bell"></i>
                <?php if ($totalAlerts > 0): ?>
                    <span class="badge badge-warning navbar-badge"><?= $totalAlerts ?></span>
                <?php endif; ?>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-item dropdown-header"><?= $totalAlerts ?> Pending Items</span>
                <div class="dropdown-divider"></div>
                <a href="<?= ADMIN_URL ?>/vendors/vendors.php?status=pending" class="dropdown-item">
                    <i class="fas fa-store mr-2 text-warning"></i> <?= $pendingVendorsCount ?> Vendor Approvals
                </a>
                <div class="dropdown-divider"></div>
                <a href="<?= ADMIN_URL ?>/bookings/bookings.php?status=pending" class="dropdown-item">
                    <i class="fas fa-calendar-check mr-2 text-info"></i> <?= $pendingBookingsCount ?> Pending Bookings
                </a>
                <div class="dropdown-divider"></div>
                <a href="<?= ADMIN_URL ?>/messages/messages.php?status=unread" class="dropdown-item">
                    <i class="fas fa-envelope mr-2 text-danger"></i> <?= $unreadMessagesCount ?> Unread Messages
                </a>
            </div>
        </li>

        <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                <i class="fas fa-user-circle fa-lg mr-1 text-secondary"></i>
                <span class="d-none d-md-inline"><?= e($_SESSION['admin_name'] ?? 'Admin') ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-right">
                <li class="dropdown-item-text text-muted small">
                    Signed in as <strong><?= e($_SESSION['admin_username'] ?? 'admin') ?></strong>
                </li>
                <div class="dropdown-divider"></div>
                <li>
                    <a href="<?= ADMIN_URL ?>/logout.php" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt mr-2"></i> Sign Out
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</nav>
<!-- /.navbar -->
