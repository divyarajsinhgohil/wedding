<?php
require_once __DIR__ . '/includes/config.php';

$id = (int)($_GET['id'] ?? 1);
$v  = $vendors[0];
foreach ($vendors as $row) {
    if ($row['id'] === $id) { $v = $row; break; }
}

$pageTitle = $v['business_name'];
$activeNav = 'vendors';
require __DIR__ . '/includes/header.php';

// --- Sample services (services table rows for this vendor) ---
$step = fn(float $p, float $m) => $p < 5000 ? round($p * $m / 50) * 50 : round($p * $m / 1000) * 1000;
$includesByCat = [
    'wedding-venues'          => [['Up to 300 guests', 'Bridal suite', 'Valet parking', 'Power backup'], ['Up to 500 guests', 'Two event spaces', 'Bridal + groom suites', 'In-house decor credit'], ['Up to 800 guests', 'Full property buyout', '12 guest rooms', 'Fireworks permit']],
    'photography-videography' => [['1 photographer', '400 edited photos', 'Online gallery'], ['2 photographers + 1 filmmaker', 'Teaser film', '40-page album'], ['Full team, 3 days', 'Drone coverage', 'Feature film + album']],
    'catering'                => [['28 dishes', 'Welcome drinks', 'Service staff'], ['35 dishes', 'Live chaat counter', 'Dessert bar'], ['45 dishes', '3 live counters', 'Mocktail bar']],
    'default'                 => [['Consultation call', 'Standard setup', 'Single event'], ['Everything in Essential', 'Two events', 'Priority date hold'], ['Everything in Signature', 'Full wedding weekend', 'Dedicated coordinator']],
];
$inc = $includesByCat[$v['category_slug']] ?? $includesByCat['default'];
$packages = [
    ['id' => 101, 'title' => 'Essential',         'description' => 'Everything you need for an intimate, well-run celebration.',        'price' => $v['starting_price'],            'includes' => $inc[0]],
    ['id' => 102, 'title' => 'Signature',         'description' => 'Our most booked package, balanced for 250–400 guests.',            'price' => $step($v['starting_price'], 1.6), 'includes' => $inc[1], 'popular' => true],
    ['id' => 103, 'title' => 'Grand Celebration', 'description' => 'For multi-day weddings where every function needs the full team.', 'price' => $step($v['starting_price'], 2.5), 'includes' => $inc[2]],
];

$gallery   = array_values(array_unique(array_merge([$v['image']], ['wedding_ceremony.jpg', 'reception_party.jpg', 'sangeet_night.jpg', 'haldi_ceremony.jpg', 'bride_portrait.jpg', 'groom_portrait.jpg', 'hero_couple.jpg'])));
$reviews = [
    ['name' => 'Riya Shah',     'date' => '12 Nov 2026', 'rating' => 5, 'event' => 'Wedding, 320 guests', 'text' => 'The team handled three functions over two days without a single delay. They walked us through every option before we paid anything and stayed within the quote.'],
    ['name' => 'Harsh Patel',   'date' => '28 Oct 2026', 'rating' => 5, 'event' => 'Reception, 250 guests', 'text' => 'Quick replies, clear pricing and a coordinator who knew exactly what our families wanted. Guests are still talking about the evening.'],
    ['name' => 'Neha Kulkarni', 'date' => '03 Oct 2026', 'rating' => 4, 'event' => 'Sangeet, 180 guests', 'text' => 'Beautiful setup and very professional staff. Parking got busy at peak time, but they added extra valets once we flagged it.'],
];
$dist = [5 => 82, 4 => 13, 3 => 3, 2 => 1, 1 => 1];
?>

<section class="section-sm" style="padding-bottom:0">
    <div class="container">
        <ol class="breadcrumb">
            <li><a href="<?= url('index.php') ?>">Home</a></li>
            <li><a href="<?= url('vendors.php') ?>">Vendors</a></li>
            <li><a href="<?= url('vendors.php?category=' . $v['category_slug']) ?>"><?= e($v['category']) ?></a></li>
            <li><?= e($v['business_name']) ?></li>
        </ol>

        <div class="vd-head">
            <div>
                <div class="flex gap-1 wrap mb-1">
                    <span class="badge badge-maroon"><?= e($v['category']) ?></span>
                    <span class="badge badge-success"><i class="fas fa-check-circle"></i> Verified vendor</span>
                    <?php if ($v['is_featured']): ?><span class="badge badge-gold"><i class="fas fa-crown"></i> Featured</span><?php endif; ?>
                </div>
                <h1><?= e($v['business_name']) ?></h1>
                <div class="vd-meta">
                    <span><i class="fas fa-map-marker-alt"></i><?= e($v['city']) ?>, India</span>
                    <span><i class="fas fa-star"></i><b><?= number_format($v['rating'], 1) ?></b> &middot; <?= (int)$v['reviews'] ?> reviews</span>
                    <span><i class="fas fa-briefcase"></i><?= (int)$v['experience_years'] ?> years in business</span>
                    <span><i class="fas fa-bolt"></i>Usually replies within 4 hours</span>
                </div>
            </div>
            <div class="vd-actions">
                <button class="btn btn-light" type="button"><i class="fas fa-share-alt"></i> Share</button>
                <button class="btn btn-light" type="button" data-wish aria-pressed="false"><i class="far fa-heart"></i> <span data-wish-label>Save</span></button>
            </div>
        </div>

        <div class="gallery">
            <?php foreach (array_slice($gallery, 0, 5) as $i => $g): ?>
                <a href="#portfolio">
                    <img src="<?= img($g) ?>" alt="<?= e($v['business_name']) ?> photo <?= $i + 1 ?>" <?= $i ? 'loading="lazy"' : '' ?>>
                    <?php if ($i === 4): ?><span class="more"><i class="fas fa-images"></i>&nbsp; View all <?= count($gallery) + 18 ?> photos</span><?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-sm" style="padding-top:0">
    <div class="container vd-layout">
        <div>
            <nav class="tabs" data-tabs aria-label="Vendor sections">
                <a href="#about" class="active">About</a>
                <a href="#packages">Packages <span class="count"><?= count($packages) ?></span></a>
                <a href="#portfolio">Portfolio</a>
                <a href="#reviews">Reviews <span class="count"><?= (int)$v['reviews'] ?></span></a>
                <a href="#availability">Availability</a>
            </nav>

            <div class="vd-section" id="about">
                <h2>About <?= e($v['business_name']) ?></h2>
                <p><?= e($v['business_name']) ?> has been part of weddings in <?= e($v['city']) ?> for <?= (int)$v['experience_years'] ?> years. <?= e($v['tagline']) ?>, with a team that plans each function with your family rather than handing over a fixed template.</p>
                <p>Share your date and guest count in a booking request and you'll get a confirmed quote, usually the same day. Packages can be combined or adjusted, and every price below includes taxes.</p>
                <ul class="highlights">
                    <li><i class="fas fa-check"></i> Transparent pricing, no hidden charges</li>
                    <li><i class="fas fa-check"></i> Dedicated planner from booking to the day</li>
                    <li><i class="fas fa-check"></i> Works with your chosen decorators and caterers</li>
                    <li><i class="fas fa-check"></i> Free date hold for 72 hours after a request</li>
                    <li><i class="fas fa-check"></i> 25% advance to confirm a booking</li>
                    <li><i class="fas fa-check"></i> Flexible rescheduling up to 60 days before</li>
                </ul>
            </div>

            <div class="vd-section" id="packages">
                <h2>Packages and pricing</h2>
                <?php foreach ($packages as $p): ?>
                    <div class="package <?= !empty($p['popular']) ? 'popular-pick' : '' ?>">
                        <div>
                            <h3><?= e($p['title']) ?> <?php if (!empty($p['popular'])): ?><span class="badge badge-maroon">Most booked</span><?php endif; ?></h3>
                            <p><?= e($p['description']) ?></p>
                            <ul>
                                <?php foreach ($p['includes'] as $item): ?><li><i class="fas fa-check"></i><?= e($item) ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="price">
                            <b><?= inr($p['price']) ?></b>
                            <small><?= e($v['price_unit']) ?></small>
                            <button class="btn <?= !empty($p['popular']) ? 'btn-primary' : 'btn-outline' ?> btn-sm" type="button" data-pick-package="<?= (int)$p['id'] ?>">Select</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="vd-section" id="portfolio">
                <h2>Portfolio</h2>
                <div class="portfolio">
                    <?php foreach (array_slice($gallery, 0, 6) as $i => $g): ?>
                        <a href="#"><img src="<?= img($g) ?>" alt="Portfolio image <?= $i + 1 ?>" loading="lazy"></a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="vd-section" id="reviews">
                <div class="flex justify-between items-center wrap gap-2 mb-2">
                    <h2 class="mb-0">Reviews</h2>
                    <a href="<?= url('customer/bookings.php') ?>" class="btn btn-outline btn-sm"><i class="far fa-edit"></i> Write a review</a>
                </div>
                <div class="rating-summary">
                    <div class="rating-big">
                        <b><?= number_format($v['rating'], 1) ?></b>
                        <?= stars($v['rating']) ?>
                        <small><?= (int)$v['reviews'] ?> verified reviews</small>
                    </div>
                    <div class="rating-bars">
                        <?php foreach ($dist as $star => $pct): ?>
                            <div class="rating-bar"><span><?= $star ?> <i class="fas fa-star" style="color:var(--gold)"></i></span><div class="progress gold"><span style="width:<?= $pct ?>%"></span></div><span><?= $pct ?>%</span></div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php foreach ($reviews as $r): ?>
                    <article class="review">
                        <div class="review-head">
                            <span class="avatar avatar-initials"><?= initials($r['name']) ?></span>
                            <div class="who"><strong><?= e($r['name']) ?></strong><span><?= e($r['event']) ?></span></div>
                            <div class="text-right"><?= stars($r['rating']) ?><br><time><?= e($r['date']) ?></time></div>
                        </div>
                        <p><?= e($r['text']) ?></p>
                    </article>
                <?php endforeach; ?>
                <a href="#" class="btn btn-light mt-3">Show all <?= (int)$v['reviews'] ?> reviews</a>
            </div>

            <div class="vd-section" id="availability">
                <h2>Availability</h2>
                <p class="text-muted">Dates are updated by the vendor. Pick an open date in the booking form to request it.</p>
                <div class="calendar">
                    <div class="cal-head">
                        <button class="btn btn-ghost btn-icon btn-sm" type="button" aria-label="Previous month"><i class="fas fa-chevron-left"></i></button>
                        <strong>February 2027</strong>
                        <button class="btn btn-ghost btn-icon btn-sm" type="button" aria-label="Next month"><i class="fas fa-chevron-right"></i></button>
                    </div>
                    <div class="cal-grid">
                        <?php foreach (['Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su'] as $d): ?><span class="dow"><?= $d ?></span><?php endforeach; ?>
                        <?php
                        $booked = [6, 7, 13, 20, 21];
                        $few    = [12, 27, 28];
                        for ($d = 1; $d <= 28; $d++):
                            $cls = in_array($d, $booked, true) ? 'booked' : (in_array($d, $few, true) ? 'few' : '');
                            if ($d === 14) { $cls = 'selected'; }
                        ?>
                            <span class="day <?= $cls ?>"><?= $d ?></span>
                        <?php endfor; ?>
                    </div>
                    <div class="cal-legend">
                        <span><i style="background:var(--maroon)"></i>Your date</span>
                        <span><i style="background:var(--warning-tint);border:1px solid var(--warning)"></i>Limited</span>
                        <span><i style="background:var(--danger-tint);border:1px solid var(--danger)"></i>Booked</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking sidebar -->
        <aside>
            <div class="booking-card">
                <div class="bc-price"><b><?= inr($v['starting_price']) ?></b><span><?= e($v['price_unit']) ?> onwards</span></div>
                <div class="bc-note"><i class="fas fa-calendar-check"></i> 14 Feb 2027 is available</div>

                <div class="alert alert-success mb-2" data-demo-msg hidden><i class="fas fa-check-circle"></i><div><b>Request sent.</b> Booking code WED-2026-8C41. You'll find it under My bookings.</div></div>

                <form data-booking-form data-demo method="post" action="#">
                    <div class="field">
                        <label for="bService">Package</label>
                        <select id="bService" name="service_id" class="select">
                            <?php foreach ($packages as $p): ?>
                                <option value="<?= (int)$p['id'] ?>" data-price="<?= (float)$p['price'] ?>" data-unit="<?= e($v['price_unit']) ?>" <?= !empty($p['popular']) ? 'selected' : '' ?>><?= e($p['title']) ?> – <?= inr($p['price']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-row">
                        <div class="field">
                            <label for="bDate">Event date</label>
                            <input id="bDate" name="event_date" type="date" class="input" value="2027-02-14" required>
                        </div>
                        <div class="field">
                            <label for="bGuests">Guests</label>
                            <input id="bGuests" name="guest_count" type="number" min="1" class="input" value="300">
                        </div>
                    </div>
                    <div class="field">
                        <label for="bNotes">Message <span class="text-muted">(optional)</span></label>
                        <textarea id="bNotes" name="notes" class="textarea" rows="3" style="min-height:84px" placeholder="Functions, timings or anything the vendor should know"></textarea>
                    </div>
                    <div class="bc-total"><span>Estimated total</span><b id="bookingTotal">—</b></div>
                    <button class="btn btn-primary btn-block btn-lg" type="submit">Send booking request</button>
                </form>
                <div class="bc-or">or</div>
                <a class="btn btn-whatsapp btn-block" href="https://wa.me/?text=<?= rawurlencode('Hi, I found ' . $v['business_name'] . ' on WedEase and would like to ask about 14 Feb 2027.') ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Ask on WhatsApp</a>
                <div class="bc-secure"><i class="fas fa-shield-alt"></i> No payment needed to send a request</div>
            </div>

            <div class="vendor-host">
                <span class="avatar avatar-initials"><?= initials($v['business_name']) ?></span>
                <div>
                    <strong><?= e($v['business_name']) ?></strong>
                    <p>Member since <?= date('Y') - min(5, $v['experience_years']) ?> &middot; 98% response rate</p>
                </div>
            </div>
        </aside>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-head-row">
            <div class="section-head left">
                <span class="eyebrow">You may also like</span>
                <h2>Similar vendors</h2>
            </div>
            <a href="<?= url('vendors.php') ?>" class="btn btn-outline">See more <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="grid grid-4">
            <?php foreach (array_slice(array_filter($vendors, fn($x) => $x['id'] !== $v['id']), 0, 4) as $v2) { $v = $v2; include __DIR__ . '/includes/vendor_card.php'; } ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
