<?php
/** Vendor card. Expects $v (vendor row) and optional $showCompare. */
$detailUrl = url('vendor_details.php?id=' . (int)$v['id']);
?>
<article class="vendor-card">
    <div class="vc-media">
        <a href="<?= $detailUrl ?>" tabindex="-1" aria-hidden="true">
            <img src="<?= img($v['image']) ?>" alt="" loading="lazy">
        </a>
        <?php if (!empty($v['is_featured'])): ?>
            <span class="badge"><i class="fas fa-crown"></i> Featured</span>
        <?php endif; ?>
        <?php $isSaved = !empty($wishActive); ?>
        <button class="wish-btn<?= $isSaved ? ' active' : '' ?>" type="button" data-wish aria-pressed="<?= $isSaved ? 'true' : 'false' ?>" aria-label="Save <?= e($v['business_name']) ?> to wishlist">
            <i class="<?= $isSaved ? 'fas' : 'far' ?> fa-heart"></i>
        </button>
    </div>
    <div class="vc-body">
        <span class="vc-cat"><?= e($v['category']) ?></span>
        <h3><a href="<?= $detailUrl ?>"><?= e($v['business_name']) ?></a></h3>
        <div class="vc-meta">
            <span><i class="fas fa-map-marker-alt"></i><?= e($v['city']) ?></span>
            <span class="vc-rating"><i class="fas fa-star"></i><b><?= number_format($v['rating'], 1) ?></b> (<?= (int)$v['reviews'] ?>)</span>
        </div>
        <div class="vc-foot">
            <div class="vc-price">
                <small>Starting from</small>
                <b><?= inr($v['starting_price']) ?></b> <span><?= e($v['price_unit']) ?></span>
            </div>
            <?php if (!empty($showCompare)): ?>
                <label class="check vc-compare"><input type="checkbox" data-compare> Compare</label>
            <?php else: ?>
                <a href="<?= $detailUrl ?>" class="btn btn-light btn-sm">View</a>
            <?php endif; ?>
        </div>
    </div>
</article>
