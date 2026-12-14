<?php
/**
 * Option 2 · Peacock Royale home page.
 * Included from index.php when THEME === 'royal'. Uses the same sample data as Option 1.
 */
$pageTitle = 'Royal Indian weddings, planned in one place';
$activeNav = 'home';
require __DIR__ . '/header.php';

$orn      = ASSET_URL . '/images/ornaments/royal/';
$featured = array_slice(array_values(array_filter($vendors, fn($v) => $v['is_featured'])), 0, 4);

$journey = [
    ['Roka',      'रोका',      'fas fa-ring',               'wedding-venues',          'The families say yes. Fix the muhurat and book the venue.'],
    ['Haldi',     'हल्दी',     'fas fa-sun',                'decoration',              'Turmeric, marigolds and a morning full of laughter.'],
    ['Mehndi',    'मेहंदी',    'fas fa-hand-sparkles',      'mehndi-artists',          'Bridal henna, dholki and songs from the elders.'],
    ['Sangeet',   'संगीत',     'fas fa-music',              'dj-music',                'Family dances, a DJ and a stage that glows all night.'],
    ['Baraat',    'बारात',     'fas fa-horse',              'transport',               'The groom arrives with dhol, a ghodi and dancing friends.'],
    ['Pheras',    'फेरे',      'fas fa-fire',               'wedding-venues',          'Seven vows around the sacred fire under the mandap.'],
    ['Vidaai',    'विदाई',     'fas fa-hand-holding-heart', 'florists',                'Rice, flowers and blessings as the bride leaves home.'],
    ['Reception', 'रिसेप्शन',  'fas fa-glass-cheers',       'catering',                'A grand dinner to welcome the newlyweds.'],
];

$gallery = [
    ['wedding_ceremony.jpg', 'Riya & Karan',   'Pheras · Udaipur'],
    ['bride_portrait.jpg',   'Sneha',          'Bridal portrait · Ahmedabad'],
    ['haldi_ceremony.jpg',   'Ananya & Dev',   'Haldi · Jaipur'],
    ['sangeet_night.jpg',    'Meera & Arjun',  'Sangeet · Mumbai'],
    ['groom_portrait.jpg',   'Vikram',         'Groom portrait · Surat'],
    ['reception_party.jpg',  'Kavya & Rohan',  'Reception · Delhi'],
];

$attending = array_sum(array_map(fn($g) => $g['rsvp_status'] === 'attending' ? $g['party'] : 0, $guests));
$confirmed = count(array_filter($bookings, fn($b) => $b['status'] === 'confirmed'));
$weddingTs = strtotime($customer['wedding_date'] . ' 18:00:00');
?>

<!-- Hero: invitation card over a palace photo --------------------------->
<section class="r-hero">
    <div class="r-hero-bg" aria-hidden="true"><img src="<?= img('hero_couple.jpg') ?>" alt=""></div>
    <div class="r-petals" data-petals aria-hidden="true"></div>
    <img class="r-feather r-feather-l" src="<?= $orn ?>feather-left.svg" alt="" aria-hidden="true">
    <img class="r-feather r-feather-r" src="<?= $orn ?>feather-right.svg" alt="" aria-hidden="true">

    <div class="container">
        <div class="r-invite">
            <span class="r-corner tl" aria-hidden="true"></span><span class="r-corner tr" aria-hidden="true"></span>
            <span class="r-corner bl" aria-hidden="true"></span><span class="r-corner br" aria-hidden="true"></span>

            <span class="deva" lang="hi">॥ श्री गणेशाय नमः ॥</span>
            <span class="eyebrow">Where two families become one</span>
            <h1>Celebrate love <span class="r-nowrap">the <em>royal Indian</em> way</span></h1>
            <img class="r-divider" src="<?= $orn ?>divider-royal-light.svg" alt="" aria-hidden="true">
            <p class="lead">Palaces, mandaps, mehndi artists and shehnai players across <?= count($cities) ?> cities. Find them, book them, and plan every ritual from one dashboard.</p>
            <div class="r-hero-cta">
                <a class="btn btn-primary btn-lg" href="<?= url('plan.php') ?>"><i class="fas fa-heart"></i> Plan my wedding</a>
                <a class="btn btn-outline-gold btn-lg" href="<?= url('vendors.php') ?>">Explore vendors</a>
            </div>
        </div>
    </div>
</section>

<!-- Search card overlapping the hero ------------------------------------>
<div class="container r-search-wrap">
    <form class="r-search" action="<?= url('vendors.php') ?>" method="get" role="search">
        <div class="r-search-field">
            <label for="rsCategory"><i class="fas fa-concierge-bell"></i> Service</label>
            <select id="rsCategory" name="category">
                <option value="">All services</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= e($c['slug']) ?>"><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="r-search-field">
            <label for="rsCity"><i class="fas fa-map-marker-alt"></i> City</label>
            <select id="rsCity" name="city">
                <option value="">Any city</option>
                <?php foreach ($cities as $city): ?>
                    <option><?= e($city) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="r-search-field">
            <label for="rsDate"><i class="far fa-calendar-alt"></i> Wedding date</label>
            <input id="rsDate" type="date" name="date">
        </div>
        <div class="r-search-field">
            <label for="rsGuests"><i class="fas fa-users"></i> Guests</label>
            <select id="rsGuests" name="guests">
                <option value="">Any size</option>
                <option value="100">Up to 100</option>
                <option value="300">100 – 300</option>
                <option value="600">300 – 600</option>
                <option value="1000">600+</option>
            </select>
        </div>
        <button class="btn btn-primary btn-lg" type="submit"><i class="fas fa-search"></i> Search</button>
    </form>
</div>

<!-- Welcome: three palace windows --------------------------------------->
<section class="section r-intro">
    <div class="container r-intro-grid">
        <div class="r-windows reveal">
            <figure class="r-window"><div class="r-arch"><img src="<?= img('bride_portrait.jpg') ?>" alt="Bride in a red lehenga and gold jewellery" loading="lazy"></div></figure>
            <figure class="r-window r-window-main"><div class="r-arch"><img src="<?= img('hero_couple.jpg') ?>" alt="Bride and groom at a palace garden" loading="lazy"></div></figure>
            <figure class="r-window"><div class="r-arch"><img src="<?= img('groom_portrait.jpg') ?>" alt="Groom in a sherwani and safa" loading="lazy"></div></figure>
            <span class="r-seal" aria-hidden="true"><b>4.8</b><small>Couple<br>rating</small></span>
        </div>

        <div class="r-intro-text reveal">
            <span class="eyebrow">Namaste &amp; swagat hai</span>
            <h2>Weddings planned the way families dream them</h2>
            <img class="r-divider left" src="<?= $orn ?>divider-royal.svg" alt="" aria-hidden="true">
            <p>An Indian wedding is many functions, two families and a few hundred guests. WedEase brings the vendors, the budget and the guest list together, so you spend the months before the wedding enjoying them.</p>
            <ul class="r-checks">
                <li><i class="fas fa-check"></i> Every vendor reviewed by our team before listing</li>
                <li><i class="fas fa-check"></i> Booking requests and replies in one place</li>
                <li><i class="fas fa-check"></i> Budget, guests and checklist shared with family</li>
            </ul>
            <div class="r-stats">
                <div><b>1,350+</b><span>Verified vendors</span></div>
                <div><b><?= count($categories) ?></b><span>Services</span></div>
                <div><b><?= count($cities) ?></b><span>Cities</span></div>
            </div>
            <a class="btn btn-primary" href="<?= url('about.php') ?>">Our story <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- Services as medallions ---------------------------------------------->
<section class="section section-alt">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Everything for the big day</span>
            <h2>Our wedding services</h2>
            <p>From the mandap to the last song of the night, pick a service to see vendors near you.</p>
        </div>
        <div class="r-medals reveal">
            <?php foreach ($categories as $c): ?>
                <a class="r-medal" href="<?= url('vendors.php?category=' . $c['slug']) ?>">
                    <span class="r-medal-ring"><i class="<?= e($c['icon']) ?>"></i></span>
                    <strong><?= e($c['name']) ?></strong>
                    <small><?= (int)$c['vendor_count'] ?> vendors &middot; from <?= inr($c['from']) ?></small>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Wedding journey ----------------------------------------------------->
<section class="section section-dark r-journey">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">From roka to reception</span>
            <h2>Your wedding journey</h2>
            <p>Eight rituals, one planner. Tap a ritual to meet the vendors who make it special.</p>
        </div>
        <ol class="r-timeline reveal">
            <?php foreach ($journey as $i => [$name, $deva, $icon, $cat, $text]): ?>
                <li>
                    <a class="r-step" href="<?= url('vendors.php?category=' . $cat) ?>">
                        <span class="r-step-icon"><i class="<?= $icon ?>"></i><b><?= $i + 1 ?></b></span>
                        <span class="deva" lang="hi"><?= $deva ?></span>
                        <h3><?= $name ?></h3>
                        <p><?= $text ?></p>
                    </a>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<!-- Featured vendors ---------------------------------------------------->
<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Handpicked for you</span>
            <h2>Featured wedding vendors</h2>
            <p>Top-rated by couples this season. Each one is verified and ready to receive your booking request.</p>
        </div>
        <div class="r-vgrid reveal">
            <?php foreach ($featured as $v): ?>
                <a class="r-vcard" href="<?= url('vendor_details.php?id=' . (int)$v['id']) ?>">
                    <img src="<?= img($v['image']) ?>" alt="" loading="lazy">
                    <span class="r-vbadge"><i class="fas fa-crown"></i> Featured</span>
                    <span class="r-vinfo">
                        <small><?= e($v['category']) ?> &middot; <?= e($v['city']) ?></small>
                        <strong><?= e($v['business_name']) ?></strong>
                        <span class="r-vmeta">
                            <span><i class="fas fa-star"></i> <?= number_format($v['rating'], 1) ?> <em>(<?= (int)$v['reviews'] ?>)</em></span>
                            <span>From <b><?= inr($v['starting_price']) ?></b></span>
                        </span>
                        <span class="r-vmore">View profile <i class="fas fa-arrow-right"></i></span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="r-center reveal">
            <a class="btn btn-outline" href="<?= url('vendors.php') ?>">See all vendors <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- Planner + countdown ------------------------------------------------->
<section class="r-countdown">
    <div class="container r-countdown-grid">
        <div class="r-countdown-text reveal">
            <span class="eyebrow">Your planner, free forever</span>
            <h2>Every rupee, guest and ritual in one place</h2>
            <ul class="r-planner">
                <li><i class="fas fa-wallet"></i><span><b>Budget tracker</b>Estimated vs actual for every category</span></li>
                <li><i class="fas fa-users"></i><span><b>Guest list &amp; RSVP</b>Bride side, groom side and exact headcount</span></li>
                <li><i class="fas fa-tasks"></i><span><b>Ritual checklist</b>Tasks grouped by month and function</span></li>
                <li><i class="fas fa-calendar-check"></i><span><b>Bookings</b>Requests, confirmations and payments</span></li>
            </ul>
            <a class="btn btn-gold btn-lg" href="<?= url('auth/register.php') ?>">Start planning free</a>
        </div>

        <div class="r-count-card reveal" aria-label="Sample wedding countdown">
            <span class="deva" lang="hi">शुभ मुहूर्त</span>
            <strong class="r-count-names"><?= e($customer['plan_title']) ?></strong>
            <small><?= date('j F Y', $weddingTs) ?> &middot; <?= e($customer['venue_location']) ?></small>
            <div class="r-count" data-countdown="<?= date('c', $weddingTs) ?>">
                <div><b data-unit="d">000</b><span>Days</span></div>
                <div><b data-unit="h">00</b><span>Hours</span></div>
                <div><b data-unit="m">00</b><span>Minutes</span></div>
                <div><b data-unit="s">00</b><span>Seconds</span></div>
            </div>
            <div class="r-count-foot">
                <span><i class="fas fa-user-check"></i> <?= $attending ?> guests attending</span>
                <span><i class="fas fa-check-circle"></i> <?= $confirmed ?> vendors confirmed</span>
            </div>
        </div>
    </div>
</section>

<!-- Real weddings gallery ----------------------------------------------->
<section class="section section-alt">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Real weddings</span>
            <h2>Moments from our couples</h2>
            <p>Haldi mornings, sangeet nights and the pheras in between, planned with WedEase vendors.</p>
        </div>
        <div class="r-gallery reveal">
            <?php foreach ($gallery as $i => [$file, $who, $what]): ?>
                <figure class="r-g r-g<?= $i + 1 ?>">
                    <img src="<?= img($file) ?>" alt="<?= e($what) ?>" loading="lazy">
                    <figcaption><b><?= e($who) ?></b><span><?= e($what) ?></span></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Testimonials slider ------------------------------------------------->
<section class="section r-love">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Kind words</span>
            <h2>Love notes from our couples</h2>
        </div>
        <div class="r-slider reveal" data-slider>
            <div class="r-slides">
                <?php foreach ($testimonials as $i => $t): ?>
                    <figure class="r-slide<?= $i === 0 ? ' active' : '' ?>" data-slide aria-hidden="<?= $i === 0 ? 'false' : 'true' ?>">
                        <div class="r-slide-photo"><div class="r-arch"><img src="<?= img($t['image']) ?>" alt="" loading="lazy"></div></div>
                        <div class="r-slide-body">
                            <span class="r-quote" aria-hidden="true">&ldquo;</span>
                            <?= stars(5) ?>
                            <blockquote><?= e($t['text']) ?></blockquote>
                            <figcaption><b><?= e($t['name']) ?></b><span>Married in <?= e($t['city']) ?></span></figcaption>
                        </div>
                    </figure>
                <?php endforeach; ?>
            </div>
            <div class="r-slider-nav">
                <button type="button" class="r-arrow" data-slide-prev aria-label="Previous story"><i class="fas fa-chevron-left"></i></button>
                <div class="r-dots">
                    <?php foreach ($testimonials as $i => $t): ?>
                        <button type="button" class="<?= $i === 0 ? 'active' : '' ?>" data-slide-to="<?= $i ?>" aria-label="Story <?= $i + 1 ?>"></button>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="r-arrow" data-slide-next aria-label="Next story"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </div>
</section>

<!-- Two calls to action ------------------------------------------------->
<section class="section-sm r-duo-sec">
    <div class="container r-duo">
        <div class="r-duo-card r-duo-teal reveal">
            <span class="eyebrow">For couples</span>
            <h3>Build your wedding package</h3>
            <p>Tick the services you need and see an estimate in rupees before you call anyone.</p>
            <a class="btn btn-gold" href="<?= url('plan.php') ?>">Build my package <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="r-duo-card r-duo-rani reveal">
            <span class="eyebrow">For vendors</span>
            <h3>List your wedding business</h3>
            <p>Reach couples planning in your city. Listing is free once our team approves your profile.</p>
            <a class="btn btn-light" href="<?= url('auth/register.php?role=vendor') ?>">List my business <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
