<?php
/**
 * WedEase - One-Click Database & Seed Installer
 * Visit http://localhost/wedding/install.php in your browser after starting MySQL in XAMPP.
 */
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/migrate.php';

$messages = [];
$errors   = [];

try {
    $pdo = new PDO(
        sprintf('mysql:host=%s;port=%s;charset=%s', DB_HOST, DB_PORT, DB_CHARSET),
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $sqlFile = __DIR__ . '/database/wedease.sql';
    if (!file_exists($sqlFile)) {
        throw new RuntimeException('Schema file not found at database/wedease.sql');
    }

    // Run schema only if categories table doesn't exist yet
    $dbExists = $pdo->query("SHOW DATABASES LIKE " . $pdo->quote(DB_NAME))->fetchColumn();
    $tablesExist = false;
    if ($dbExists) {
        $pdo->exec("USE `" . DB_NAME . "`");
        $tablesExist = (bool)$pdo->query("SHOW TABLES LIKE 'users'")->fetchColumn();
    }

    if (!$tablesExist) {
        $sql = file_get_contents($sqlFile);
        $pdo->exec($sql);
        $messages[] = 'Database `wedease_db` and all tables + 12 categories created successfully.';
    } else {
        $pdo->exec("USE `" . DB_NAME . "`");
        $messages[] = 'Database `wedease_db` already exists.';
    }

    ensure_feature_request_tables($pdo);
    ensure_site_settings_table($pdo);

    // Seed or update Admin account (devanshiba / admin@123)
    $adminPass = password_hash('admin@123', PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = 'devanshiba' OR email = 'devanshiba@wedease.com'");
    $stmt->execute();
    if (!$stmt->fetch()) {
        $ins = $pdo->prepare("INSERT INTO users (name, username, email, password, phone, role, status) VALUES (?, ?, ?, ?, ?, 'admin', 'active')");
        $ins->execute(['Devanshiba', 'devanshiba', 'devanshiba@wedease.com', $adminPass, '9876543210']);
        $messages[] = 'Admin account created (Username: <b>devanshiba</b>, Password: <b>admin@123</b>).';
    } else {
        $upd = $pdo->prepare("UPDATE users SET password = ?, role = 'admin', status = 'active' WHERE username = 'devanshiba' OR email = 'devanshiba@wedease.com'");
        $upd->execute([$adminPass]);
        $messages[] = 'Admin account verified (Username: <b>devanshiba</b>, Password: <b>admin@123</b>).';
    }

    // Seed sample data if no customers exist yet
    $custCount = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
    if ($custCount === 0) {
        $demoPass = password_hash('demo@123', PASSWORD_BCRYPT);

        // Customers
        $customers = [
            ['Aarav & Priya Sharma', 'aarav_priya', 'aarav@example.com', '9898011122', 'active'],
            ['Rohan & Meera Patel', 'rohan_meera', 'rohan@example.com', '9898022233', 'active'],
            ['Kabir & Ananya Verma', 'kabir_ananya', 'kabir@example.com', '9898033344', 'inactive'],
        ];
        $cStmt = $pdo->prepare("INSERT INTO users (name, username, email, password, phone, role, status) VALUES (?, ?, ?, ?, ?, 'customer', ?)");
        $customerIds = [];
        foreach ($customers as $c) {
            $cStmt->execute([$c[0], $c[1], $c[2], $demoPass, $c[3], $c[4]]);
            $customerIds[] = (int)$pdo->lastInsertId();
        }

        // Vendor Users + Vendor Profiles
        $vendorsData = [
            ['Rajeshwari Palace', 'rajeshwari', 'rajeshwari@example.com', '9825011111', 1, 'Udaipur', 'Fateh Sagar Road, Udaipur', 'Royal heritage palace venue with lakeside lawns.', 12, 150000, 'approved', 1],
            ['DreamScape Decorators', 'dreamscape', 'dreamscape@example.com', '9825022222', 2, 'Jaipur', 'MI Road, Jaipur', 'Luxury floral mandap and theme wedding decor.', 8, 65000, 'approved', 1],
            ['PixelCraft Studios', 'pixelcraft', 'pixelcraft@example.com', '9825033333', 3, 'Ahmedabad', 'CG Road, Ahmedabad', 'Candid wedding photography and 4K cinema films.', 6, 45000, 'pending', 0],
            ['Royal Spice Caterers', 'royalspice', 'royalspice@example.com', '9825044444', 4, 'Surat', 'Vesu Main Road, Surat', 'Authentic Gujarati, Punjabi, and Continental wedding catering.', 15, 850, 'approved', 0],
            ['GlamAura Bridal Studio', 'glamaura', 'glamaura@example.com', '9825055555', 5, 'Vadodara', 'Alkapuri, Vadodara', 'HD & Airbrush bridal makeup artist.', 5, 22000, 'pending', 0],
        ];
        $vuStmt = $pdo->prepare("INSERT INTO users (name, username, email, password, phone, role, status) VALUES (?, ?, ?, ?, ?, 'vendor', 'active')");
        $vStmt  = $pdo->prepare("INSERT INTO vendors (user_id, business_name, category_id, city, address, description, experience_years, starting_price, approval_status, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $vendorIds = [];
        foreach ($vendorsData as $v) {
            $vuStmt->execute([$v[0], $v[1], $v[2], $demoPass, $v[3]]);
            $uid = (int)$pdo->lastInsertId();
            $vStmt->execute([$uid, $v[0], $v[4], $v[5], $v[6], $v[7], $v[8], $v[9], $v[10], $v[11]]);
            $vendorIds[] = (int)$pdo->lastInsertId();
        }

        // Services
        $servicesData = [
            [$vendorIds[0], 1, 'Grand Lakeside Lawn & Banquet', 'grand-lakeside-lawn', 'Capacity up to 800 guests with bridal suite.', 180000, 'per event', 'Udaipur', 'active', 1],
            [$vendorIds[1], 2, 'Royal Floral Mandap Package', 'royal-floral-mandap', 'Fresh marigold & rose mandap with stage lighting.', 75000, 'per event', 'Jaipur', 'active', 1],
            [$vendorIds[2], 3, 'Pre-Wedding + Wedding Candid Pack', 'pre-wedding-candid-pack', '2-day coverage with drone and photo album.', 55000, 'per event', 'Ahmedabad', 'pending', 0],
            [$vendorIds[3], 4, 'Royal Wedding Buffet (Veg)', 'royal-wedding-buffet', '35+ items including live chaat and dessert counters.', 950, 'per plate', 'Surat', 'active', 1],
            [$vendorIds[4], 5, 'HD Bridal Makeup & Hair', 'hd-bridal-makeup', 'Includes trial session and saree/lehenga draping.', 25000, 'per event', 'Vadodara', 'active', 0],
        ];
        $sStmt = $pdo->prepare("INSERT INTO services (vendor_id, category_id, title, slug, description, price, price_unit, city, status, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $serviceIds = [];
        foreach ($servicesData as $s) {
            $sStmt->execute($s);
            $serviceIds[] = (int)$pdo->lastInsertId();
        }

        // Bookings
        $bookingsData = [
            ['WED-2026-1001', $customerIds[0], $vendorIds[0], $serviceIds[0], '2026-12-18', 500, 180000, 'Evening ceremony with mandap setup.', 'confirmed', 'partial'],
            ['WED-2026-1002', $customerIds[0], $vendorIds[1], $serviceIds[1], '2026-12-18', 500, 75000, 'Pastel floral theme requested.', 'pending', 'unpaid'],
            ['WED-2026-1003', $customerIds[1], $vendorIds[3], $serviceIds[3], '2026-12-22', 350, 332500, 'Jain food counter required.', 'completed', 'paid'],
            ['WED-2026-1004', $customerIds[1], $vendorIds[2], $serviceIds[2], '2026-12-21', 300, 55000, 'Include drone shoot.', 'pending', 'unpaid'],
        ];
        $bStmt = $pdo->prepare("INSERT INTO bookings (booking_code, customer_id, vendor_id, service_id, event_date, guest_count, total_amount, notes, status, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($bookingsData as $b) {
            $bStmt->execute($b);
        }

        // Reviews
        $rStmt = $pdo->prepare("INSERT INTO reviews (customer_id, vendor_id, service_id, rating, comment, status) VALUES (?, ?, ?, ?, ?, ?)");
        $rStmt->execute([$customerIds[0], $vendorIds[0], $serviceIds[0], 5, 'Amazing palace venue and very supportive staff!', 'approved']);
        $rStmt->execute([$customerIds[1], $vendorIds[3], $serviceIds[3], 4, 'Delicious food, guests loved the live counters.', 'pending']);

        // Contact Messages
        $mStmt = $pdo->prepare("INSERT INTO contact_messages (name, email, phone, subject, message, status) VALUES (?, ?, ?, ?, ?, ?)");
        $mStmt->execute(['Neha Kapoor', 'neha@example.com', '9811122334', 'Destination Wedding Inquiry', 'Looking for venues in Udaipur for February 2027.', 'unread']);
        $mStmt->execute(['Siddharth Joshi', 'siddharth@example.com', '9822233445', 'Vendor Registration Query', 'How long does vendor approval take?', 'read']);

        $messages[] = 'Sample customers, vendors, services, bookings, reviews, and messages seeded.';
    }
} catch (Throwable $e) {
    $errors[] = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WedEase Setup</title>
    <link rel="stylesheet" href="admin/assets/adminlte/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="admin/assets/adminlte/plugins/fontawesome-free/css/all.min.css">
</head>
<body class="hold-transition login-page bg-light">
<div class="login-box" style="width: 480px;">
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <h3 class="mb-0"><b>WedEase</b> Database Setup</h3>
        </div>
        <div class="card-body">
            <?php foreach ($errors as $err): ?>
                <div class="alert alert-danger"><i class="fas fa-exclamation-triangle mr-1"></i> <?= htmlspecialchars($err) ?></div>
            <?php endforeach; ?>
            <?php foreach ($messages as $msg): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle mr-1"></i> <?= $msg ?></div>
            <?php endforeach; ?>

            <?php if (empty($errors)): ?>
                <p class="text-muted">Your WedEase database and AdminLTE 3 admin panel are ready.</p>
                <a href="admin/login.php" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt mr-1"></i> Go to Admin Login
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
