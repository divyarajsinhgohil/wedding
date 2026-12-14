<?php
require_once __DIR__ . '/../includes/config.php';
$pageTitle  = 'My bookings';
$activeSide = 'bookings';
require __DIR__ . '/includes/layout_top.php';

$counts = array_count_values(array_column($bookings, 'status'));
$requests = [
    ['request_code' => 'REQ-2026-A7C21', 'created' => '2026-11-28', 'city' => 'Udaipur', 'items' => 4, 'total_price' => 390000, 'status' => 'assigned'],
    ['request_code' => 'REQ-2026-3F90B', 'created' => '2026-10-14', 'city' => 'Udaipur', 'items' => 2, 'total_price' => 80000,  'status' => 'pending'],
];
?>

<div class="app-head">
    <div>
        <h1>My bookings</h1>
        <p>Every request you've sent and where it stands.</p>
    </div>
    <div class="app-head-actions">
        <a href="<?= url('plan.php') ?>" class="btn btn-light"><i class="fas fa-layer-group"></i> Build a package</a>
        <a href="<?= url('vendors.php') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Book a vendor</a>
    </div>
</div>

<section class="panel mb-3">
    <div class="panel-tools">
        <div class="pill-tabs" data-filter-tabs="#bookingList">
            <button type="button" class="active" data-filter="all">All <span><?= count($bookings) ?></span></button>
            <button type="button" data-filter="pending">Pending <span><?= $counts['pending'] ?? 0 ?></span></button>
            <button type="button" data-filter="confirmed">Confirmed <span><?= $counts['confirmed'] ?? 0 ?></span></button>
            <button type="button" data-filter="completed">Completed <span><?= $counts['completed'] ?? 0 ?></span></button>
            <button type="button" data-filter="rejected">Declined <span><?= $counts['rejected'] ?? 0 ?></span></button>
        </div>
    </div>
    <div id="bookingList">
        <?php foreach ($bookings as $b): ?>
            <article class="booking-item" data-status="<?= e($b['status']) ?>">
                <img src="<?= img($b['image']) ?>" alt="">
                <div>
                    <div class="bi-top"><span class="bi-code"><?= e($b['booking_code']) ?></span><?= status_pill($b['status']) ?></div>
                    <h4><?= e($b['vendor']) ?></h4>
                    <div class="bi-meta">
                        <span><i class="fas fa-tag"></i><?= e($b['service']) ?></span>
                        <span><i class="far fa-calendar"></i><?= date('j M Y', strtotime($b['event_date'])) ?></span>
                        <span><i class="fas fa-users"></i><?= (int)$b['guest_count'] ?> guests</span>
                    </div>
                </div>
                <div class="bi-right">
                    <div>
                        <b><?= inr($b['total_amount']) ?></b>
                        <?= status_pill($b['payment_status']) ?>
                    </div>
                    <div class="btns">
                        <?php if ($b['status'] === 'confirmed'): ?>
                            <a href="<?= BASE_URL ?>/invoice.php" class="btn btn-light btn-sm"><i class="far fa-file-alt"></i> Invoice</a>
                            <?php if ($b['payment_status'] !== 'paid'): ?><a href="#" class="btn btn-primary btn-sm">Pay balance</a><?php endif; ?>
                        <?php elseif ($b['status'] === 'pending'): ?>
                            <a href="https://wa.me/" target="_blank" rel="noopener" class="btn btn-light btn-sm"><i class="fab fa-whatsapp"></i> Follow up</a>
                            <button class="btn btn-ghost btn-sm" type="button">Cancel</button>
                        <?php elseif ($b['status'] === 'completed'): ?>
                            <a href="#" class="btn btn-primary btn-sm"><i class="far fa-star"></i> Write review</a>
                        <?php else: ?>
                            <a href="<?= url('vendors.php?category=' . urlencode(strtolower(str_replace([' & ', ' '], ['-', '-'], $b['category'])))) ?>" class="btn btn-light btn-sm">Find alternatives</a>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="panel">
    <div class="panel-head"><h3>Package requests</h3><a href="<?= url('plan.php') ?>">New package <i class="fas fa-arrow-right"></i></a></div>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Request</th><th>Submitted</th><th>City</th><th class="num">Services</th><th class="num">Estimate</th><th>Status</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($requests as $r): ?>
                    <tr>
                        <td class="fw-600"><?= e($r['request_code']) ?></td>
                        <td><?= date('j M Y', strtotime($r['created'])) ?></td>
                        <td><?= e($r['city']) ?></td>
                        <td class="num"><?= (int)$r['items'] ?></td>
                        <td class="num"><?= inr($r['total_price']) ?></td>
                        <td><?= status_pill($r['status']) ?></td>
                        <td><div class="row-actions"><a href="<?= BASE_URL ?>/invoice.php?code=<?= urlencode($r['request_code']) ?>" aria-label="Open invoice for <?= e($r['request_code']) ?>"><i class="far fa-file-alt"></i></a></div></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
