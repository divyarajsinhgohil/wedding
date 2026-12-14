<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'About us';
$activeNav = 'about';
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <ol class="breadcrumb">
            <li><a href="<?= url('index.php') ?>">Home</a></li>
            <li>About</li>
        </ol>
        <h1>Wedding planning without the chaos</h1>
        <p>WedEase brings couples, trusted vendors and the everyday planning work into one place.</p>
    </div>
</section>

<section class="section">
    <div class="container split">
        <div class="img-stack reveal">
            <div class="arch-frame"><div class="arch"><img src="<?= img('wedding_ceremony.jpg') ?>" alt="A couple during the wedding pheras under a decorated mandap"></div></div>
            <img class="img-small" src="<?= img('haldi_ceremony.jpg') ?>" alt="Family celebrating a haldi ceremony" loading="lazy">
        </div>
        <div class="reveal">
            <span class="eyebrow">Why we exist</span>
            <h2>One wedding, a hundred moving parts</h2>
            <p class="lead">Most couples plan across chat groups, spreadsheets and dozens of phone calls. Vendor prices are hard to compare, guest lists live in three places and nobody is sure what has been paid.</p>
            <p>WedEase puts it together. Couples discover approved vendors, send booking requests and track every rupee, guest and task from one dashboard. Vendors get a clear profile, real requests and reviews from the couples they served. Our team checks every vendor before they appear on the site and steps in when a booking needs help.</p>
            <div class="flex gap-1 wrap mt-3">
                <a href="<?= url('auth/register.php') ?>" class="btn btn-primary">Start planning</a>
                <a href="<?= url('vendors.php') ?>" class="btn btn-outline">Browse vendors</a>
            </div>
        </div>
    </div>
</section>

<section class="stats-strip" aria-label="WedEase in numbers">
    <div class="container">
        <div class="stat"><b>8,400+</b><span>Weddings planned</span></div>
        <div class="stat"><b>1,350+</b><span>Approved vendors</span></div>
        <div class="stat"><b><?= count($cities) ?></b><span>Cities covered</span></div>
        <div class="stat"><b>4 hrs</b><span>Median vendor reply</span></div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">What we stand for</span>
            <h2>The promises behind every booking</h2>
        </div>
        <div class="grid grid-4 reveal">
            <div class="value-card">
                <span class="cat-icon"><i class="fas fa-user-check"></i></span>
                <h3>Approved vendors only</h3>
                <p>Every business is reviewed by our admin team before it can list services or receive requests.</p>
            </div>
            <div class="value-card">
                <span class="cat-icon"><i class="fas fa-tags"></i></span>
                <h3>Clear pricing</h3>
                <p>Packages show what's included and a starting price, so you can compare before you call.</p>
            </div>
            <div class="value-card">
                <span class="cat-icon"><i class="fas fa-star"></i></span>
                <h3>Honest reviews</h3>
                <p>Only couples with a booking can review a vendor, and every review is moderated.</p>
            </div>
            <div class="value-card">
                <span class="cat-icon"><i class="fas fa-lock"></i></span>
                <h3>Your data, protected</h3>
                <p>Guest lists and budgets stay private to your account. We never share contact details.</p>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Who it's for</span>
            <h2>Made for couples and the people who serve them</h2>
        </div>
        <div class="grid grid-2 reveal">
            <div class="role-card dark">
                <span class="eyebrow">Couples &amp; families</span>
                <h3>Plan, book and track in one place</h3>
                <ul>
                    <li><i class="fas fa-check"></i>Search vendors by category, city, price and rating</li>
                    <li><i class="fas fa-check"></i>Save favourites and compare them side by side</li>
                    <li><i class="fas fa-check"></i>Budget planner, guest list with RSVPs and checklist</li>
                    <li><i class="fas fa-check"></i>Booking history with downloadable invoices</li>
                </ul>
                <a href="<?= url('auth/register.php') ?>" class="btn btn-gold">Create a couple account</a>
            </div>
            <div class="role-card">
                <span class="eyebrow">Wedding vendors</span>
                <h3>Reach couples who are ready to book</h3>
                <ul>
                    <li><i class="fas fa-check"></i>Business profile with services, photos and prices</li>
                    <li><i class="fas fa-check"></i>Manage available dates in one calendar</li>
                    <li><i class="fas fa-check"></i>Accept or decline booking requests in a click</li>
                    <li><i class="fas fa-check"></i>Collect reviews that help the next couple decide</li>
                </ul>
                <a href="<?= url('auth/register.php?role=vendor') ?>" class="btn btn-primary">List your business</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cta-band reveal">
            <div>
                <span class="eyebrow">Have a question?</span>
                <h2>Talk to a WedEase planner</h2>
                <p>Not sure how to split your budget or which city suits your guest list? We're happy to help, free of charge.</p>
                <div class="cta-actions">
                    <a href="<?= url('contact.php') ?>" class="btn btn-gold btn-lg">Contact us</a>
                    <a href="<?= url('plan.php') ?>" class="btn btn-on-dark btn-lg">Get an estimate</a>
                </div>
            </div>
            <div class="estimate-card">
                <div class="who mb-2"><img class="avatar" src="<?= img('bride_portrait.jpg') ?>" alt=""><div><strong>Planner desk</strong><span>Replies within one working day</span></div></div>
                <?php $officeLines = preg_split('/\R/', trim(setting('contact_address'))); ?>
                <div class="est-row"><span>Email</span><b><?= e(setting('contact_email')) ?></b></div>
                <div class="est-row"><span>Phone</span><b><?= e(setting('contact_phone')) ?></b></div>
                <div class="est-row" style="border-bottom:0"><span>Office</span><b><?= e(end($officeLines)) ?></b></div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
