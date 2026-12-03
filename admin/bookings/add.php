<?php
require_once __DIR__ . '/../includes/auth_check.php';

$pageTitle = 'Add Booking';
$pdo = getDB();
$error = '';

$customers = $pdo->query("SELECT id, name, email, phone FROM users WHERE role = 'customer' ORDER BY name ASC")->fetchAll();
$services  = $pdo->query("
    SELECT s.id, s.title, s.price, s.price_unit, s.city, v.id AS vendor_id, v.business_name AS vendor_name
    FROM services s
    JOIN vendors v ON v.id = s.vendor_id
    WHERE s.status = 'active' AND v.approval_status = 'approved'
    ORDER BY v.business_name ASC, s.title ASC
")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token.';
    } else {
        $customerId    = (int)($_POST['customer_id'] ?? 0);
        $serviceId     = (int)($_POST['service_id'] ?? 0);
        $eventDate     = trim($_POST['event_date'] ?? '');
        $guestCount    = max(1, (int)($_POST['guest_count'] ?? 100));
        $totalAmount   = max(0, (float)($_POST['total_amount'] ?? 0));
        $status        = in_array($_POST['status'] ?? 'pending', ['pending', 'confirmed', 'rejected', 'completed', 'cancelled'], true) ? $_POST['status'] : 'pending';
        $paymentStatus = in_array($_POST['payment_status'] ?? 'unpaid', ['unpaid', 'partial', 'paid'], true) ? $_POST['payment_status'] : 'unpaid';
        $notes         = trim($_POST['notes'] ?? '');

        if ($customerId <= 0 || $serviceId <= 0 || $eventDate === '') {
            $error = 'Customer, Service, and Event Date are required.';
        } else {
            $sStmt = $pdo->prepare("SELECT vendor_id FROM services WHERE id = ? LIMIT 1");
            $sStmt->execute([$serviceId]);
            $vendorId = (int)$sStmt->fetchColumn();

            if ($vendorId <= 0) {
                $error = 'Selected service not found.';
            } else {
                $bookingCode = 'WED-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
                $ins = $pdo->prepare("
                    INSERT INTO bookings (booking_code, customer_id, vendor_id, service_id, event_date, guest_count, total_amount, notes, status, payment_status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $ins->execute([$bookingCode, $customerId, $vendorId, $serviceId, $eventDate, $guestCount, $totalAmount, $notes, $status, $paymentStatus]);
                set_flash('success', 'Booking ' . $bookingCode . ' created successfully.');
                redirect(ADMIN_URL . '/bookings/bookings.php');
            }
        }
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Add New Booking</h1></div>
                <div class="col-sm-6 text-right">
                    <a href="<?= ADMIN_URL ?>/bookings/bookings.php" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Bookings
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-maroon-outline mx-auto" style="max-width: 760px;">
                <div class="card-header"><h3 class="card-title">Create Customer Booking</h3></div>
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= e($error) ?></div>
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Customer *</label>
                                <select name="customer_id" class="form-control" required>
                                    <option value="">-- Select Customer --</option>
                                    <?php foreach ($customers as $c): ?>
                                        <option value="<?= (int)$c['id'] ?>" <?= ((int)($_POST['customer_id'] ?? 0) === (int)$c['id']) ? 'selected' : '' ?>>
                                            <?= e($c['name']) ?> (<?= e($c['phone'] ?: $c['email']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Vendor &amp; Service *</label>
                                <select name="service_id" id="serviceSelect" class="form-control" required>
                                    <option value="" data-price="0">-- Select Approved Service --</option>
                                    <?php foreach ($services as $s): ?>
                                        <option value="<?= (int)$s['id'] ?>" data-price="<?= (float)$s['price'] ?>" <?= ((int)($_POST['service_id'] ?? 0) === (int)$s['id']) ? 'selected' : '' ?>>
                                            <?= e($s['vendor_name']) ?> — <?= e($s['title']) ?> (₹<?= number_format((float)$s['price'], 0) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label>Event Date *</label>
                                <input type="date" name="event_date" class="form-control" required value="<?= e($_POST['event_date'] ?? '') ?>">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Guest Count</label>
                                <input type="number" name="guest_count" class="form-control" min="1" value="<?= e($_POST['guest_count'] ?? '250') ?>">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Total Amount (₹) *</label>
                                <input type="number" step="0.01" min="0" name="total_amount" id="totalAmountInput" class="form-control" required value="<?= e($_POST['total_amount'] ?? '0') ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Booking Status</label>
                                <select name="status" class="form-control">
                                    <option value="pending">Pending</option>
                                    <option value="confirmed" selected>Confirmed</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Payment Status</label>
                                <select name="payment_status" class="form-control">
                                    <option value="unpaid">Unpaid</option>
                                    <option value="partial">Partial</option>
                                    <option value="paid">Paid</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Notes</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Event venue, timing, or special notes..."><?= e($_POST['notes'] ?? '') ?></textarea>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Booking</button>
                        <a href="<?= ADMIN_URL ?>/bookings/bookings.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
<script>
$('#serviceSelect').on('change', function () {
    const price = $(this).find(':selected').data('price') || 0;
    $('#totalAmountInput').val(price);
});
</script>
