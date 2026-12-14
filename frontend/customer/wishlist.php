<?php
require_once __DIR__ . '/../includes/config.php';
$pageTitle  = 'Wishlist';
$activeSide = 'wishlist';
require __DIR__ . '/includes/layout_top.php';

$saved = array_values(array_filter($vendors, fn($v) => in_array($v['id'], [2, 4, 5, 6], true)));
$showCompare = true;
$wishActive  = true;
?>

<div class="app-head">
    <div>
        <h1>Saved vendors</h1>
        <p><?= count($saved) ?> vendors on your shortlist. Tick two or more to compare.</p>
    </div>
    <div class="app-head-actions">
        <a href="<?= url('vendors.php') ?>" class="btn btn-light"><i class="fas fa-search"></i> Find more</a>
        <a href="#" class="btn btn-primary"><i class="fas fa-columns"></i> Compare selected</a>
    </div>
</div>

<div class="grid grid-3">
    <?php foreach ($saved as $v) { include __DIR__ . '/../includes/vendor_card.php'; } ?>
</div>

<div class="compare-bar" id="compareBar" role="status">
    <span><b id="compareCount">0</b> vendors selected to compare</span>
    <a href="#" class="btn btn-gold btn-sm">Compare now</a>
</div>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
