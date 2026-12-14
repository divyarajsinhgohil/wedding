<?php
require_once __DIR__ . '/../includes/config.php';
$pageTitle  = 'My wedding';
$activeSide = 'wedding';
require __DIR__ . '/includes/layout_top.php';
$functions = ['Haldi' => true, 'Mehndi' => true, 'Sangeet' => true, 'Wedding' => true, 'Reception' => false];
?>

<div class="app-head">
    <div>
        <h1>My wedding</h1>
        <p>These details power your countdown, budget and vendor suggestions.</p>
    </div>
</div>

<div class="alert alert-success mb-3" data-demo-msg hidden><i class="fas fa-check-circle"></i><div><b>Saved.</b> Your wedding profile is up to date.</div></div>

<div class="dash-grid">
    <!-- wedding_plans table -->
    <form class="panel" method="post" action="#" data-demo>
        <div class="panel-head"><h3>Wedding profile</h3></div>
        <div class="panel-body">
            <div class="field"><label for="wTitle">Plan name</label><input id="wTitle" class="input" name="title" value="<?= e($customer['plan_title']) ?>"></div>
            <div class="form-row">
                <div class="field"><label for="wBride">Bride's name</label><input id="wBride" class="input" name="bride_name" value="<?= e($customer['bride_name']) ?>"></div>
                <div class="field"><label for="wGroom">Groom's name</label><input id="wGroom" class="input" name="groom_name" value="<?= e($customer['groom_name']) ?>"></div>
            </div>
            <div class="form-row">
                <div class="field"><label for="wDate">Wedding date</label><input id="wDate" class="input" type="date" name="wedding_date" value="<?= e($customer['wedding_date']) ?>"></div>
                <div class="field"><label for="wGuests">Expected guests</label><input id="wGuests" class="input" type="number" min="1" value="300"></div>
            </div>
            <div class="field"><label for="wVenue">Venue / location</label><div class="input-icon"><i class="fas fa-map-marker-alt"></i><input id="wVenue" class="input" name="venue_location" value="<?= e($customer['venue_location']) ?>"></div></div>
            <div class="field"><label for="wBudget">Estimated budget (₹)</label><input id="wBudget" class="input" type="number" min="0" step="10000" name="estimated_budget" value="<?= (int)$customer['estimated_budget'] ?>"></div>
            <div class="field">
                <span class="label">Functions</span>
                <div class="flex gap-2 wrap">
                    <?php foreach ($functions as $fn => $on): ?>
                        <label class="check"><input type="checkbox" name="functions[]" value="<?= e($fn) ?>" <?= $on ? 'checked' : '' ?>> <?= e($fn) ?></label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="flex justify-between items-center wrap gap-2 mt-3">
                <span class="small text-muted">Last updated 2 days ago</span>
                <button class="btn btn-primary" type="submit">Save changes</button>
            </div>
        </div>
    </form>

    <div class="grid" style="align-content:start">
        <section class="panel" style="overflow:hidden">
            <img src="<?= img('hero_couple.jpg') ?>" alt="" style="width:100%; aspect-ratio:16/10; object-fit:cover">
            <div class="panel-body text-center">
                <span class="eyebrow">Save the date</span>
                <h3 style="font-size:2rem" class="mb-1"><?= e($customer['bride_name']) ?> <span class="text-maroon">&amp;</span> <?= e($customer['groom_name']) ?></h3>
                <p class="text-muted mb-2"><?= date('l, j F Y', strtotime($customer['wedding_date'])) ?><br><?= e($customer['venue_location']) ?></p>
                <a href="#" class="btn btn-outline btn-sm"><i class="fas fa-qrcode"></i> Create invitation page</a>
            </div>
        </section>
        <section class="panel">
            <div class="panel-head"><h3>Account</h3></div>
            <div class="panel-body">
                <div class="cell-user mb-2"><span class="avatar avatar-initials"><?= initials($customer['name']) ?></span><div><strong><?= e($customer['name']) ?></strong><small><?= e($customer['email']) ?> &middot; <?= e($customer['phone']) ?></small></div></div>
                <div class="flex gap-1 wrap"><a href="#" class="btn btn-light btn-sm">Edit profile</a><a href="#" class="btn btn-light btn-sm">Change password</a></div>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
