<?php
/** Public site footer + scripts. */
global $categories;
?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-about">
                <?= brand_logo() ?>
                <p>One place to find trusted wedding vendors, send booking requests and keep your budget, guests and checklist on track.</p>
                <?php $fAddress = setting('contact_address'); $fPhone = setting('contact_phone'); $fEmail = setting('contact_email'); ?>
                <?php if ($fAddress !== '' || $fPhone !== '' || $fEmail !== ''): ?>
                    <ul class="footer-contact">
                        <?php if ($fAddress !== ''): ?>
                            <li><i class="fas fa-map-marker-alt"></i><span><?= nl2br(e($fAddress)) ?></span></li>
                        <?php endif; ?>
                        <?php if ($fPhone !== ''): ?>
                            <li><i class="fas fa-phone-alt"></i><a href="<?= e(phone_href($fPhone)) ?>"><?= e($fPhone) ?></a></li>
                        <?php endif; ?>
                        <?php if ($fEmail !== ''): ?>
                            <li><i class="far fa-envelope"></i><a href="mailto:<?= e($fEmail) ?>"><?= e($fEmail) ?></a></li>
                        <?php endif; ?>
                    </ul>
                <?php endif; ?>
                <?php if ($footerSocials = social_icons()): ?>
                    <div class="socials"><?= $footerSocials ?></div>
                <?php endif; ?>
            </div>
            <div>
                <h4>Explore</h4>
                <ul class="footer-links">
                    <li><a href="<?= url('services.php') ?>">All services</a></li>
                    <li><a href="<?= url('vendors.php') ?>">Find vendors</a></li>
                    <li><a href="<?= url('plan.php') ?>">Build a package</a></li>
                    <li><a href="<?= url('about.php') ?>">About us</a></li>
                    <li><a href="<?= url('contact.php') ?>">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4>Popular</h4>
                <ul class="footer-links">
                    <?php foreach (array_slice($categories, 0, 5) as $c): ?>
                        <li><a href="<?= url('vendors.php?category=' . $c['slug']) ?>"><?= e($c['name']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div>
                <h4>For you</h4>
                <ul class="footer-links">
                    <li><a href="<?= url('customer/dashboard.php') ?>">Couple dashboard</a></li>
                    <li><a href="<?= url('auth/register.php?role=vendor') ?>">List your business</a></li>
                    <li><a href="<?= BASE_URL ?>/vendor/login.php">Vendor login</a></li>
                    <li><a href="<?= url('contact.php#faq') ?>">Help &amp; FAQ</a></li>
                </ul>
            </div>
            <div class="footer-news">
                <h4>Planning notes</h4>
                <p class="small" style="color:#c7b0b8">Monthly checklists, budget tips and new vendors in your city.</p>
                <form class="newsletter" onsubmit="event.preventDefault(); this.querySelector('button').textContent='Subscribed';">
                    <label class="sr-only" for="newsEmail">Email address</label>
                    <input id="newsEmail" type="email" class="input" placeholder="Your email" required>
                    <button class="btn btn-gold btn-sm" type="submit">Join</button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> <?= e(setting('site_name')) ?><?= setting('site_tagline') !== '' ? ' &middot; ' . e(setting('site_tagline')) : '' ?></span>
            <span><a href="#">Privacy</a> &nbsp;&middot;&nbsp; <a href="#">Terms</a> &nbsp;&middot;&nbsp; <a href="#">Vendor policy</a></span>
        </div>
    </div>
</footer>

<?php require __DIR__ . '/foot.php'; ?>
