<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Build your wedding package';
$activeNav = 'plan';
require __DIR__ . '/includes/header.php';

$catIcons = array_column($categories, 'icon', 'id');
?>

<section class="page-hero">
    <div class="container">
        <ol class="breadcrumb">
            <li><a href="<?= url('index.php') ?>">Home</a></li>
            <li>Plan my wedding</li>
        </ol>
        <h1>Build your wedding package</h1>
        <p>Choose the services you need and see an instant estimate. Submit the plan and our team assigns approved vendors in your city, usually within two working days.</p>
    </div>
</section>

<section class="section-sm">
    <!-- Field names match the existing index.php handler (features[], name, email, phone, wedding_date, guest_count, city, min_budget, max_budget, notes) -->
    <form class="container builder" method="post" action="#" data-builder data-demo>
        <div>
            <div class="builder-steps" aria-hidden="true">
                <span class="on"><b>1</b> Choose services</span>
                <span class="on"><b>2</b> Add your details</span>
                <span><b>3</b> Get matched</span>
            </div>

            <div class="flex justify-between items-center mb-2 wrap gap-1">
                <h2 class="mb-0" style="font-size:2rem">Which services do you need?</h2>
                <button class="btn btn-light btn-sm" type="button" data-select-all>Select all</button>
            </div>

            <div class="feature-grid">
                <?php foreach ($features as $i => $f): ?>
                    <label class="feature-opt">
                        <input type="checkbox" name="features[]" value="<?= (int)$f['id'] ?>" data-name="<?= e($f['name']) ?>" data-price="<?= (float)$f['base_price'] ?>" <?= in_array($i, [0, 2, 3], true) ? 'checked' : '' ?>>
                        <span class="fo-icon"><i class="<?= e($catIcons[$f['category_id']] ?? 'fas fa-heart') ?>"></i></span>
                        <span class="fo-body">
                            <strong><?= e($f['name']) ?></strong>
                            <p><?= e($f['description']) ?></p>
                            <span class="fo-price"><?= inr($f['base_price']) ?> <small><?= e($f['price_unit']) ?></small></span>
                        </span>
                        <span class="fo-check"><i class="fas fa-check"></i></span>
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="alert alert-gold mt-3"><i class="fas fa-info-circle"></i><div>Prices are starting estimates for about 250 guests. Your final quote depends on the vendors assigned, your date and guest count.</div></div>
        </div>

        <aside class="summary-card">
            <div class="summary-head">
                <h3>Your package</h3>
                <small id="summaryCount">0 services</small>
            </div>
            <div class="summary-body">
                <div class="alert alert-success mb-2" data-demo-msg hidden><i class="fas fa-check-circle"></i><div><b>Plan submitted.</b> Request code REQ-2026-A7C21. We've emailed you the estimate invoice.</div></div>

                <ul class="summary-list" id="summaryList"></ul>
                <div class="summary-empty" id="summaryEmpty">No services selected yet. Tick any service on the left.</div>
                <div class="summary-total"><span class="text-muted">Estimated total</span><b id="summaryTotal">₹0</b></div>

                <h4>Your details</h4>
                <div class="field"><label class="sr-only" for="pName">Full name</label><input id="pName" class="input" name="name" placeholder="Couple / customer name *" required></div>
                <div class="form-row">
                    <div class="field"><label class="sr-only" for="pEmail">Email</label><input id="pEmail" class="input" type="email" name="email" placeholder="Email *" required></div>
                    <div class="field"><label class="sr-only" for="pPhone">Phone</label><input id="pPhone" class="input" type="tel" name="phone" placeholder="Phone / WhatsApp *" required></div>
                </div>
                <div class="form-row">
                    <div class="field"><label for="pDate">Wedding date *</label><input id="pDate" class="input" type="date" name="wedding_date" required></div>
                    <div class="field"><label for="pGuests">Guests</label><input id="pGuests" class="input" type="number" min="10" name="guest_count" value="250"></div>
                </div>
                <div class="field">
                    <label class="sr-only" for="pCity">City</label>
                    <select id="pCity" class="select" name="city" required>
                        <option value="">Wedding city *</option>
                        <?php foreach ($cities as $city): ?><option><?= e($city) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row">
                    <div class="field"><label for="pMin">Min budget (₹)</label><input id="pMin" class="input" type="number" step="1000" name="min_budget" value="500000"></div>
                    <div class="field"><label for="pMax">Max budget (₹)</label><input id="pMax" class="input" type="number" step="1000" name="max_budget" value="1500000"></div>
                </div>
                <div class="field"><label class="sr-only" for="pNotes">Notes</label><textarea id="pNotes" class="textarea" name="notes" rows="2" style="min-height:70px" placeholder="Theme, functions or special requests"></textarea></div>
                <button class="btn btn-primary btn-block btn-lg" type="submit"><i class="fas fa-paper-plane"></i> Submit my plan</button>
                <p class="small text-muted text-center mt-2 mb-0">You'll get an estimate invoice you can share on WhatsApp.</p>
            </div>
        </aside>
    </form>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
