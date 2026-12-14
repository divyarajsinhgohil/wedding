<?php
require_once __DIR__ . '/includes/config.php';

// Option 2 (Peacock Royale) has its own home page layout.
if (THEME === 'royal') {
    require __DIR__ . '/includes/home-royal.php';
    return;
}

$pageTitle = 'Plan your wedding in one place';
$activeNav = 'home';
require __DIR__ . '/includes/header.php';

$featured = array_values(array_filter($vendors, fn($v) => $v['is_featured']));
$featured = array_slice($featured, 0, 4);
$estimate = array_slice($features, 0, 4);
?>

<!-- Hero ---------------------------------------------------------------->
<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="deva" lang="hi">॥ शुभ विवाह ॥</span>
            <span class="eyebrow">Begin your forever</span>
            <h1>Your dream Indian wedding, <span class="gold-text">planned in one place</span></h1>
            <p class="lead">From haldi to vidaai, find trusted venues, decorators, photographers and caterers. Send booking requests, then track your budget, guests and rituals from one dashboard.</p>

            <form class="search-panel" action="<?= url('vendors.php') ?>" method="get" role="search">
                <div class="sp-field">
                    <label for="hsCategory">Service</label>
                    <select id="hsCategory" name="category">
                        <option value="">All services</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= e($c['slug']) ?>"><?= e($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="sp-field">
                    <label for="hsCity">City</label>
                    <select id="hsCity" name="city">
                        <option value="">Any city</option>
                        <?php foreach ($cities as $city): ?>
                            <option><?= e($city) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="sp-field">
                    <label for="hsDate">Wedding date</label>
                    <input id="hsDate" type="date" name="date">
                </div>
                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Search</button>
            </form>

            <div class="popular">
                <span>Popular:</span>
                <a class="chip" href="<?= url('vendors.php?category=wedding-venues&city=Udaipur') ?>">Venues in Udaipur</a>
                <a class="chip" href="<?= url('vendors.php?category=photography-videography&city=Ahmedabad') ?>">Photographers in Ahmedabad</a>
                <a class="chip" href="<?= url('vendors.php?category=mehndi-artists') ?>">Mehndi artists</a>
            </div>
        </div>

        <div class="hero-visual">
            <div class="arch-frame"><div class="arch"><img src="<?= img('hero_couple.jpg') ?>" alt="A bride and groom in traditional wedding attire at a palace garden"></div></div>
            <div class="float-card fc-1">
                <span class="fc-icon"><i class="fas fa-check"></i></span>
                <div><strong>Booking confirmed</strong><span>Lakeside Palace &middot; 14 Feb</span></div>
            </div>
            <div class="float-card fc-2">
                <div class="mini-row"><strong>Budget used</strong><span>63%</span></div>
                <span>₹11.4L of ₹18L planned</span>
                <div class="progress progress-thin mini-progress"><span style="width:63%"></span></div>
            </div>
        </div>
    </div>
</section>

<!-- Stats --------------------------------------------------------------->
<section class="stats-strip" aria-label="WedEase in numbers">
    <div class="container">
        <div class="stat"><b>1,350+</b><span>Verified vendors</span></div>
        <div class="stat"><b><?= count($categories) ?></b><span>Service categories</span></div>
        <div class="stat"><b><?= count($cities) ?></b><span>Wedding cities</span></div>
        <div class="stat"><b>4.8/5</b><span>Average couple rating</span></div>
    </div>
</section>

<!-- Categories ---------------------------------------------------------->
<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Browse by service</span>
            <h2>Everything your wedding needs</h2>
            <p>From the mandap to the last song of the night, every vendor is reviewed by our team before they appear here.</p>
        </div>
        <div class="cat-grid reveal">
            <?php foreach ($categories as $c): ?>
                <a class="cat-tile" href="<?= url('vendors.php?category=' . $c['slug']) ?>">
                    <span class="cat-icon"><i class="<?= e($c['icon']) ?>"></i></span>
                    <span><strong><?= e($c['name']) ?></strong><small><?= (int)$c['vendor_count'] ?> vendors</small></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Rituals ------------------------------------------------------------->
<?php
$rituals = [
    ['Haldi',     'हल्दी',    'haldi_ceremony.jpg',   'decoration',              'Marigold decor, turmeric rituals and a morning full of colour.'],
    ['Mehndi',    'मेहंदी',   'bride_portrait.jpg',   'mehndi-artists',          'Bridal henna artists, dhol and a team for every guest.'],
    ['Sangeet',   'संगीत',    'sangeet_night.jpg',    'dj-music',                'DJs, choreographers and a stage that lights up the night.'],
    ['Pheras',    'फेरे',     'wedding_ceremony.jpg', 'wedding-venues',          'Mandap, pandit ji arrangements and the venue for your vows.'],
    ['Reception', 'रिसेप्शन', 'reception_party.jpg',  'catering',                'Grand dinners, live counters and a celebration to remember.'],
];
?>
<section class="section section-alt">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">From haldi to vidaai</span>
            <h2>Every ritual, beautifully planned</h2>
            <p>Plan each function with the right people. Pick a ritual to see vendors who specialise in it.</p>
        </div>
        <div class="ritual-grid reveal">
            <?php foreach ($rituals as [$name, $deva, $image, $cat, $text]): ?>
                <a class="ritual" href="<?= url('vendors.php?category=' . $cat) ?>">
                    <div class="arch-frame"><div class="arch"><img src="<?= img($image) ?>" alt="<?= e($name) ?> celebration" loading="lazy"></div></div>
                    <span class="deva" lang="hi"><?= $deva ?></span>
                    <h3><?= e($name) ?></h3>
                    <p><?= e($text) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- How it works -------------------------------------------------------->
<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">How it works</span>
            <h2>From first search to the big day</h2>
        </div>
        <div class="steps reveal">
            <div class="step">
                <div class="step-num">1</div>
                <h3>Create your wedding profile</h3>
                <p>Add your date, city and estimated budget. We use it to suggest vendors and set up a starter checklist.</p>
            </div>
            <div class="step">
                <div class="step-num">2</div>
                <h3>Discover and shortlist</h3>
                <p>Filter by category, city, price and rating. Save favourites to your wishlist and compare them side by side.</p>
            </div>
            <div class="step">
                <div class="step-num">3</div>
                <h3>Send booking requests</h3>
                <p>Request a date in one form. Vendors accept or decline, and every status shows up in your dashboard.</p>
            </div>
            <div class="step">
                <div class="step-num">4</div>
                <h3>Plan everything else</h3>
                <p>Track spending against your budget, manage RSVPs and tick off tasks as the day gets closer.</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured vendors ---------------------------------------------------->
<section class="section section-alt">
    <div class="container">
        <div class="section-head-row reveal">
            <div class="section-head left">
                <span class="eyebrow">Featured vendors</span>
                <h2>Loved by couples this season</h2>
            </div>
            <a href="<?= url('vendors.php') ?>" class="btn btn-outline">View all vendors <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="grid grid-4 reveal">
            <?php foreach ($featured as $v) { include __DIR__ . '/includes/vendor_card.php'; } ?>
        </div>
    </div>
</section>

<!-- Planner showcase ---------------------------------------------------->
<section class="section">
    <div class="container showcase">
        <div class="reveal">
            <span class="eyebrow">Built-in planner</span>
            <h2>Your planning dashboard, ready from day one</h2>
            <p class="lead">Every account comes with the tools couples usually juggle across spreadsheets and chat groups.</p>
            <ul class="feature-list">
                <li><span class="fl-icon"><i class="fas fa-wallet"></i></span><div><strong>Budget planner</strong><p>Set an estimate for each category and log what you actually spend.</p></div></li>
                <li><span class="fl-icon"><i class="fas fa-users"></i></span><div><strong>Guest list and RSVPs</strong><p>Bride's side, groom's side, contact details and who has confirmed.</p></div></li>
                <li><span class="fl-icon"><i class="fas fa-tasks"></i></span><div><strong>Wedding checklist</strong><p>Tasks with due dates, grouped by how many months are left.</p></div></li>
                <li><span class="fl-icon"><i class="fas fa-calendar-check"></i></span><div><strong>Bookings and invoices</strong><p>Every request, its status and a downloadable invoice.</p></div></li>
            </ul>
            <a href="<?= url('auth/register.php') ?>" class="btn btn-primary btn-lg">Start planning free</a>
        </div>

        <div class="mock-window reveal" aria-hidden="true">
            <div class="mock-bar"><i></i><i></i><i></i><span>wedease.in/customer/dashboard</span></div>
            <div class="mock-body">
                <div class="mock-tile wide">
                    <h5>Aarav &amp; Diya &middot; 14 February 2027</h5>
                    <div class="mock-countdown">
                        <div><b>71</b><small>Days</small></div>
                        <div><b>08</b><small>Hours</small></div>
                        <div><b>42</b><small>Mins</small></div>
                        <div><b>15</b><small>Secs</small></div>
                    </div>
                </div>
                <div class="mock-tile">
                    <h5>Budget</h5>
                    <div class="mini-row"><span>Venue</span><b>96%</b></div>
                    <div class="progress progress-thin"><span style="width:96%"></span></div>
                    <div class="mini-row"><span>Catering</span><b>61%</b></div>
                    <div class="progress progress-thin gold"><span style="width:61%"></span></div>
                    <div class="mini-row"><span>Decor</span><b>36%</b></div>
                    <div class="progress progress-thin green"><span style="width:36%"></span></div>
                </div>
                <div class="mock-tile">
                    <h5>Checklist</h5>
                    <ul class="mini-check">
                        <li><i class="fas fa-check-circle"></i><span class="done">Book venue</span></li>
                        <li><i class="fas fa-check-circle"></i><span class="done">Book photographer</span></li>
                        <li><i class="far fa-circle"></i><span>Finalise caterer</span></li>
                        <li><i class="far fa-circle"></i><span>Send invitations</span></li>
                    </ul>
                </div>
                <div class="mock-tile wide">
                    <h5>RSVPs</h5>
                    <div class="mini-row"><span>212 attending &middot; 64 pending &middot; 24 declined</span><b>300 invited</b></div>
                    <div class="progress"><span style="width:71%; background:linear-gradient(90deg,var(--success) 0 70%, var(--gold) 70% 100%)"></span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Package builder CTA ------------------------------------------------->
<section class="section">
    <div class="container">
        <div class="cta-band reveal">
            <div>
                <span class="eyebrow">Instant estimate</span>
                <h2>Not sure where to start? Build a package.</h2>
                <p>Pick the services you need, add your date, city and guest count, and see an estimated total straight away. Our team then matches each service with approved vendors in your city.</p>
                <div class="cta-actions">
                    <a href="<?= url('plan.php') ?>" class="btn btn-gold btn-lg">Build my package</a>
                    <a href="<?= url('services.php') ?>" class="btn btn-on-dark btn-lg">Browse services</a>
                </div>
            </div>
            <div class="estimate-card">
                <div class="mini-row mb-1"><strong>Sample package</strong><span class="badge badge-gold">Estimate</span></div>
                <?php $sum = 0; foreach ($estimate as $f): $sum += $f['base_price']; ?>
                    <div class="est-row"><span><?= e($f['name']) ?></span><b><?= inr($f['base_price']) ?></b></div>
                <?php endforeach; ?>
                <div class="est-total"><span class="text-muted">Estimated total</span><b><?= inr($sum) ?></b></div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -------------------------------------------------------->
<section class="section section-alt">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Couples on WedEase</span>
            <h2>Planned here, celebrated everywhere</h2>
        </div>
        <div class="grid grid-3 reveal">
            <?php foreach ($testimonials as $t): ?>
                <figure class="testimonial" style="margin:0">
                    <div class="quote-mark">&ldquo;</div>
                    <blockquote><?= e($t['text']) ?></blockquote>
                    <figcaption class="who">
                        <img class="avatar" src="<?= img($t['image']) ?>" alt="">
                        <div><strong><?= e($t['name']) ?></strong><span>Married in <?= e($t['city']) ?></span></div>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Vendor CTA ---------------------------------------------------------->
<section class="section-sm section-dark">
    <div class="container vendor-cta">
        <span class="vendor-cta-icon"><i class="fas fa-store"></i></span>
        <div>
            <h2>Are you a wedding vendor?</h2>
            <p>List your services, show your portfolio and receive booking requests from couples planning in your city.</p>
            <div class="perks">
                <span><i class="fas fa-check"></i>Free business profile</span>
                <span><i class="fas fa-check"></i>Requests straight to your dashboard</span>
                <span><i class="fas fa-check"></i>Reviews from real couples</span>
            </div>
        </div>
        <a href="<?= url('auth/register.php?role=vendor') ?>" class="btn btn-gold btn-lg">List your business</a>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
