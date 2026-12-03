<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/admin/includes/functions.php';

$pdo = getDB();
$successBookingCode = '';
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = trim($_POST['name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $serviceId  = (int)($_POST['service_id'] ?? 0);
    $eventDate  = trim($_POST['event_date'] ?? '');
    $guestCount = max(1, (int)($_POST['guest_count'] ?? 200));
    $notes      = trim($_POST['notes'] ?? '');

    if ($name === '' || $email === '' || $phone === '' || $serviceId <= 0 || $eventDate === '') {
        $formError = 'Please fill in all required fields and select a vendor service.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $formError = 'Please enter a valid email address.';
    } else {
        $sStmt = $pdo->prepare("
            SELECT s.id, s.vendor_id, s.price, s.price_unit
            FROM services s
            JOIN vendors v ON v.id = s.vendor_id
            WHERE s.id = ? AND s.status = 'active' AND v.approval_status = 'approved'
            LIMIT 1
        ");
        $sStmt->execute([$serviceId]);
        $service = $sStmt->fetch();

        if (!$service) {
            $formError = 'Selected service is unavailable.';
        } else {
            // Find or create customer user
            $uStmt = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $uStmt->execute([$email]);
            $customerId = (int)$uStmt->fetchColumn();

            if ($customerId === 0) {
                $username = slugify(explode('@', $email)[0]) . '-' . rand(100, 999);
                $passHash = password_hash('customer@123', PASSWORD_BCRYPT);
                $insUser = $pdo->prepare("INSERT INTO users (name, username, email, password, phone, role, status) VALUES (?, ?, ?, ?, ?, 'customer', 'active')");
                $insUser->execute([$name, $username, $email, $passHash, $phone]);
                $customerId = (int)$pdo->lastInsertId();
            }

            $totalAmount = ($service['price_unit'] === 'per plate')
                ? (float)$service['price'] * $guestCount
                : (float)$service['price'];

            $bookingCode = 'WED-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
            $ins = $pdo->prepare("
                INSERT INTO bookings (booking_code, customer_id, vendor_id, service_id, event_date, guest_count, total_amount, notes, status, payment_status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'unpaid')
            ");
            $ins->execute([$bookingCode, $customerId, $service['vendor_id'], $service['id'], $eventDate, $guestCount, $totalAmount, $notes]);
            $successBookingCode = $bookingCode;
        }
    }
}

$services = $pdo->query("
    SELECT s.*, v.business_name AS vendor_name, v.city AS vendor_city, c.name AS category_name
    FROM services s
    JOIN vendors v ON v.id = s.vendor_id
    JOIN categories c ON c.id = s.category_id
    WHERE s.status = 'active' AND v.approval_status = 'approved'
    ORDER BY s.is_featured DESC, s.id DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Vendor Service | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= ADMINLTE_URL ?>/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= ADMINLTE_URL ?>/dist/css/adminlte.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-white bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand font-weight-bold text-danger" href="<?= BASE_URL ?>/index.php">
            <i class="fas fa-heart mr-1"></i> <?= APP_NAME ?>
        </a>
        <div class="ml-auto">
            <a href="<?= BASE_URL ?>/index.php" class="btn btn-outline-secondary btn-sm mr-2">
                <i class="fas fa-tasks mr-1"></i> Custom Wedding Plan
            </a>
            <a href="<?= ADMIN_URL ?>/login.php" class="btn btn-outline-danger btn-sm">
                <i class="fas fa-user-shield mr-1"></i> Admin Panel
            </a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="card card-outline card-danger shadow-sm mx-auto" style="max-width: 780px;">
        <div class="card-header">
            <h3 class="card-title font-weight-bold"><i class="fas fa-calendar-check text-danger mr-2"></i>Book a Vendor Service</h3>
        </div>
        <div class="card-body">
            <?php if ($successBookingCode): ?>
                <div class="alert alert-success">
                    <h5 class="font-weight-bold mb-1"><i class="fas fa-check-circle mr-1"></i> Booking Request Submitted!</h5>
                    Your Booking Code is <strong><?= e($successBookingCode) ?></strong>. Our team &amp; vendor will confirm shortly.
                </div>
            <?php endif; ?>

            <?php if ($formError): ?>
                <div class="alert alert-danger"><?= e($formError) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label>Select Vendor Service *</label>
                    <select name="service_id" class="form-control" required>
                        <option value="">-- Choose an Approved Vendor Service --</option>
                        <?php foreach ($services as $s): ?>
                            <option value="<?= (int)$s['id'] ?>" <?= ((int)($_POST['service_id'] ?? 0) === (int)$s['id']) ? 'selected' : '' ?>>
                                <?= e($s['vendor_name']) ?> (<?= e($s['category_name']) ?> - <?= e($s['vendor_city']) ?>) — <?= e($s['title']) ?> [₹<?= number_format((float)$s['price'], 0) ?> / <?= e($s['price_unit']) ?>]
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" class="form-control" required value="<?= e($_POST['name'] ?? '') ?>">
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Email *</label>
                        <input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? '') ?>">
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Phone *</label>
                        <input type="text" name="phone" class="form-control" required value="<?= e($_POST['phone'] ?? '') ?>">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Event Date *</label>
                        <input type="date" name="event_date" class="form-control" required value="<?= e($_POST['event_date'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Guest Count</label>
                        <input type="number" name="guest_count" class="form-control" min="1" value="<?= e($_POST['guest_count'] ?? '250') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Special Notes</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Any preferences or timing details..."><?= e($_POST['notes'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn btn-danger btn-block font-weight-bold">
                    <i class="fas fa-calendar-plus mr-1"></i> Submit Booking
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
