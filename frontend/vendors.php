<?php
require_once __DIR__ . '/includes/config.php';

$selectedCategory = $_GET['category'] ?? '';
$selectedCity     = $_GET['city'] ?? '';
$activeCat        = $selectedCategory ? category_by_slug($selectedCategory) : null;

$pageTitle = $activeCat ? $activeCat['name'] . ' vendors' : 'Find wedding vendors';
$activeNav = 'vendors';
require __DIR__ . '/includes/header.php';

// Design preview: filter the sample list the same way the SQL WHERE clause would.
$list = array_values(array_filter($vendors, function ($v) use ($selectedCategory, $selectedCity) {
    return (!$selectedCategory || $v['category_slug'] === $selectedCategory)
        && (!$selectedCity || strcasecmp($v['city'], $selectedCity) === 0);
}));
if (!$list) {
    $list = $vendors; // keep the design populated
}
$showCompare = true;
?>

<section class="page-hero">
    <div class="container">
        <ol class="breadcrumb">
            <li><a href="<?= url('index.php') ?>">Home</a></li>
            <li><a href="<?= url('vendors.php') ?>">Vendors</a></li>
            <?php if ($activeCat): ?><li><?= e($activeCat['name']) ?></li><?php endif; ?>
        </ol>
        <h1><?= $activeCat ? e($activeCat['name']) : 'Find your wedding vendors' ?><?= $selectedCity ? ' in ' . e($selectedCity) : '' ?></h1>
        <p><?= $activeCat ? e($activeCat['description']) . ' ' : '' ?>Every listing is approved by our team. Compare prices and reviews, then send a booking request in minutes.</p>
    </div>
</section>

<section class="section-sm">
    <div class="container listing">

        <!-- Filters -->
        <aside class="filters" aria-label="Filters">
            <form action="" method="get">
                <div class="filters-head">
                    <h3>Filters</h3>
                    <a href="<?= url('vendors.php') ?>">Clear all</a>
                </div>

                <div class="field">
                    <label class="sr-only" for="fSearch">Search vendors</label>
                    <div class="input-icon"><i class="fas fa-search"></i><input id="fSearch" class="input" type="search" name="q" placeholder="Search by name"></div>
                </div>

                <div class="filter-group">
                    <h4>Category</h4>
                    <?php foreach ($categories as $c): ?>
                        <label class="check">
                            <span><input type="checkbox" name="category[]" value="<?= e($c['slug']) ?>" <?= $selectedCategory === $c['slug'] ? 'checked' : '' ?>> <?= e($c['name']) ?></span>
                            <small><?= (int)$c['vendor_count'] ?></small>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div class="filter-group">
                    <h4>City</h4>
                    <label class="sr-only" for="fCity">City</label>
                    <select id="fCity" class="select" name="city">
                        <option value="">Any city</option>
                        <?php foreach ($cities as $city): ?>
                            <option <?= $selectedCity === $city ? 'selected' : '' ?>><?= e($city) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <h4>Max starting price</h4>
                    <label class="sr-only" for="fPrice">Maximum price</label>
                    <input id="fPrice" type="range" name="max_price" min="5000" max="300000" step="5000" value="300000" data-range-out="#priceOut">
                    <div class="range-values"><span>₹5,000</span><b id="priceOut">₹3,00,000+</b></div>
                </div>

                <div class="filter-group">
                    <h4>Rating</h4>
                    <div class="rating-options">
                        <label><input type="radio" name="rating" value="0" checked><span>Any</span></label>
                        <label><input type="radio" name="rating" value="4"><span><i class="fas fa-star"></i> 4.0+</span></label>
                        <label><input type="radio" name="rating" value="4.5"><span><i class="fas fa-star"></i> 4.5+</span></label>
                    </div>
                </div>

                <div class="filter-group">
                    <h4>More</h4>
                    <label class="check"><span><input type="checkbox" name="available"> Available on my date</span></label>
                    <label class="check"><span><input type="checkbox" name="featured"> Featured only</span></label>
                </div>

                <button class="btn btn-primary btn-block" type="submit">Apply filters</button>
                <button class="btn btn-ghost btn-block filter-toggle mt-1" type="button" data-filters-close>Close</button>
            </form>
        </aside>

        <!-- Results -->
        <div>
            <div class="toolbar">
                <div class="flex items-center gap-1">
                    <button class="btn btn-light btn-sm filter-toggle" type="button" data-filters-open><i class="fas fa-sliders-h"></i> Filters</button>
                    <span class="count">Showing <b><?= count($list) ?></b> of <b>1,350</b> vendors</span>
                </div>
                <div class="toolbar-right">
                    <label class="sr-only" for="sortBy">Sort by</label>
                    <select id="sortBy" class="select">
                        <option>Recommended</option>
                        <option>Highest rated</option>
                        <option>Price: low to high</option>
                        <option>Price: high to low</option>
                        <option>Most reviewed</option>
                    </select>
                </div>
            </div>

            <?php if ($activeCat || $selectedCity): ?>
                <div class="active-filters">
                    <?php if ($activeCat): ?><a class="chip" href="<?= url('vendors.php' . ($selectedCity ? '?city=' . urlencode($selectedCity) : '')) ?>"><?= e($activeCat['name']) ?> <i class="fas fa-times"></i></a><?php endif; ?>
                    <?php if ($selectedCity): ?><a class="chip" href="<?= url('vendors.php' . ($selectedCategory ? '?category=' . urlencode($selectedCategory) : '')) ?>"><?= e($selectedCity) ?> <i class="fas fa-times"></i></a><?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-3">
                <?php foreach ($list as $v) { include __DIR__ . '/includes/vendor_card.php'; } ?>
            </div>

            <nav aria-label="Pagination">
                <ul class="pagination">
                    <li><a href="#" aria-label="Previous page"><i class="fas fa-chevron-left"></i></a></li>
                    <li><span class="current" aria-current="page">1</span></li>
                    <li><a href="#">2</a></li>
                    <li><a href="#">3</a></li>
                    <li><span>…</span></li>
                    <li><a href="#">12</a></li>
                    <li><a href="#" aria-label="Next page"><i class="fas fa-chevron-right"></i></a></li>
                </ul>
            </nav>
        </div>
    </div>
</section>

<div class="compare-bar" id="compareBar" role="status">
    <span><b id="compareCount">0</b> vendors selected to compare</span>
    <a href="#" class="btn btn-gold btn-sm">Compare now</a>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
