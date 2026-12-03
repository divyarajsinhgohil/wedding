<?php
require_once __DIR__ . '/../includes/auth_check.php';

$pageTitle = 'Update Booking';
$pdo = getDB();
$id  = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT b.*, u.name AS customer_name, v.business_name AS vendor_name, s.title AS service_title
    FROM bookings b
    JOIN users u ON u.id = b.customer_id
    JOIN vendors v ON v.id = b.vendor_id
    JOIN services s ON s.id = b.service_id
    WHERE b.id = ? LIMIT 1
");
$stmt->execute([$id]);
$booking = $stmt->fetch();

if (!$booking) {
    set_flash('danger', 'Booking not found.');
    redirect(ADMIN_URL . '/bookings/bookings.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $status        = $_POST['status'] ?? 'pending';
    $paymentStatus = $_POST['payment_status'] ?? 'unpaid';
    if (
        in_array($status, ['pending', 'confirmed', 'rejected', 'completed', 'cancelled'], true) &&
        in_array($paymentStatus, ['unpaid', 'partial', 'paid'], true)
    ) {
        $pdo->prepare("UPDATE bookings SET status = ?, payment_status = ? WHERE id = ?")
            ->execute([$status, $paymentStatus, $id]);
        set_flash('success', 'Booking status updated.');
        redirect(ADMIN_URL . '/bookings/bookings.php');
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
                <div class="col-sm-6"><h1>Update Booking #<?= e($booking['booking_code']) ?></h1></div>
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
            <div class="card card-maroon-outline mx-auto" style="max-width: 650px;">
                <div class="card-header"><h3 class="card-title">Booking Details</h3></div>
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="card-body">
                        <p><strong>Customer:</strong> <?= e($booking['customer_name']) ?></p>
                        <p><strong>Vendor:</strong> <?= e($booking['vendor_name']) ?> (<?= e($booking['service_title']) ?>)</p>
                        <p><strong>Event Date:</strong> <?= date('d M Y', strtotime($booking['event_date'])) ?> &bull; <strong>Amount:</strong> <?= format_currency($booking['total_amount']) ?></p>
                        <p><strong>Notes:</strong> <?= e($booking['notes'] ?: 'None') ?></p>
                        <hr>
                        <div class="form-group">
                            <label>Booking Status</label>
                            <select name="status" class="form-control">
                                <?php foreach (['pending', 'confirmed', 'completed', 'rejected', 'cancelled'] as $st): ?>
                                    <option value="<?= $st ?>" <?= $booking['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Payment Status</label>
                            <select name="payment_status" class="form-control">
                                <?php foreach (['unpaid', 'partial', 'paid'] as $pst): ?>
                                    <option value="<?= $pst ?>" <?= $booking['payment_status'] === $pst ? 'selected' : '' ?>><?= ucfirst($pst) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Update Booking</button>
                        <a href="<?= ADMIN_URL ?>/bookings/bookings.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
