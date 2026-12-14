<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Contact us';
$activeNav = 'contact';
require __DIR__ . '/includes/header.php';

$faqs = [
    ['Is WedEase free for couples?', 'Yes. Creating an account, searching vendors, sending booking requests and using the budget, guest and checklist tools are all free for couples.'],
    ['How are vendors verified?', 'Every vendor registration is reviewed by our admin team. We check business details and sample work before approving a profile. Only approved vendors appear in search.'],
    ['Do I pay when I send a booking request?', 'No. A request asks the vendor to confirm your date and price. You pay the vendor only after they accept, and the booking shows the payment status in your dashboard.'],
    ['Can I change or cancel a booking?', 'You can cancel a pending request at any time from My bookings. For confirmed bookings, the vendor\'s own cancellation policy applies; it is shown on their profile.'],
    ['I\'m a vendor. How do I join?', 'Choose "Vendor" on the sign-up page, add your business details and submit. Our team usually approves new vendors within two working days.'],
];
?>

<section class="page-hero">
    <div class="container">
        <ol class="breadcrumb">
            <li><a href="<?= url('index.php') ?>">Home</a></li>
            <li>Contact</li>
        </ol>
        <h1>We'd love to hear from you</h1>
        <p>Questions about a booking, a vendor or your plan? Send us a message and a planner will reply within one working day.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <?php
            // Managed in Admin → Website & Contact
            $siteName = setting('site_name');
            $address  = setting('contact_address');
            $phone    = setting('contact_phone');
            $hours    = setting('contact_hours');
            $email    = setting('contact_email');
            $mapUrl   = setting('map_url');
            $whatsapp = setting('whatsapp_number');
        ?>
        <div class="contact-info">
            <?php if ($address !== ''): ?>
                <div class="info-item">
                    <span class="cat-icon"><i class="fas fa-map-marker-alt"></i></span>
                    <div><strong>Visit us</strong><p><?= nl2br(e($address)) ?></p></div>
                </div>
            <?php endif; ?>
            <?php if ($phone !== '' || $hours !== ''): ?>
                <div class="info-item">
                    <span class="cat-icon"><i class="fas fa-phone-alt"></i></span>
                    <div>
                        <strong>Call us</strong>
                        <p>
                            <?php if ($phone !== ''): ?><a href="<?= e(phone_href($phone)) ?>"><?= e($phone) ?></a><br><?php endif; ?>
                            <?= e($hours) ?>
                        </p>
                    </div>
                </div>
            <?php endif; ?>
            <?php if ($email !== ''): ?>
                <div class="info-item">
                    <span class="cat-icon"><i class="far fa-envelope"></i></span>
                    <div><strong>Email</strong><p><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p></div>
                </div>
            <?php endif; ?>
            <?php if ($whatsapp !== ''): ?>
                <div class="info-item">
                    <span class="cat-icon"><i class="fab fa-whatsapp"></i></span>
                    <div><strong>WhatsApp</strong><p><a href="https://wa.me/<?= e($whatsapp) ?>" target="_blank" rel="noopener">Chat with a planner</a></p></div>
                </div>
            <?php endif; ?>
            <div class="map-box"<?= $mapUrl === '' ? ' role="img" aria-label="Map showing the ' . e($siteName) . ' office"' : '' ?>>
                <i class="fas fa-map-marker-alt pin"></i>
                <?php if ($mapUrl !== ''): ?>
                    <a class="map-label" href="<?= e($mapUrl) ?>" target="_blank" rel="noopener"><?= e($siteName) ?> &middot; Open in Google Maps <i class="fas fa-external-link-alt"></i></a>
                <?php else: ?>
                    <span class="map-label"><?= e($siteName) ?></span>
                <?php endif; ?>
            </div>
        </div>

        <div class="card card-pad">
            <h2 style="font-size:2.1rem">Send a message</h2>
            <p class="text-muted">Fields marked * are required.</p>

            <div class="alert alert-success mb-3" data-demo-msg hidden><i class="fas fa-check-circle"></i><div><b>Thank you!</b> Your message has been sent. We'll reply to your email within one working day.</div></div>

            <!-- Fields map to the contact_messages table -->
            <form method="post" action="#" data-demo>
                <div class="form-row">
                    <div class="field"><label for="cName">Full name *</label><input id="cName" class="input" name="name" required autocomplete="name"></div>
                    <div class="field"><label for="cEmail">Email *</label><input id="cEmail" class="input" type="email" name="email" required autocomplete="email"></div>
                </div>
                <div class="form-row">
                    <div class="field"><label for="cPhone">Phone</label><input id="cPhone" class="input" type="tel" name="phone" autocomplete="tel"></div>
                    <div class="field">
                        <label for="cSubject">Subject *</label>
                        <select id="cSubject" class="select" name="subject" required>
                            <option value="">Choose a topic</option>
                            <option>Help with a booking</option>
                            <option>Question about a vendor</option>
                            <option>Planning advice</option>
                            <option>Vendor partnership</option>
                            <option>Something else</option>
                        </select>
                    </div>
                </div>
                <div class="field"><label for="cMessage">Message *</label><textarea id="cMessage" class="textarea" name="message" rows="5" required placeholder="Tell us how we can help"></textarea></div>
                <div class="flex justify-between items-center wrap gap-2">
                    <label class="check small"><input type="checkbox" required> I agree to be contacted about this request</label>
                    <button class="btn btn-primary btn-lg" type="submit"><i class="fas fa-paper-plane"></i> Send message</button>
                </div>
            </form>
        </div>
    </div>
</section>

<section class="section section-alt" id="faq">
    <div class="container-narrow">
        <div class="section-head">
            <span class="eyebrow">FAQ</span>
            <h2>Common questions</h2>
        </div>
        <div class="faq">
            <?php foreach ($faqs as $i => [$q, $a]): ?>
                <details <?= $i === 0 ? 'open' : '' ?>>
                    <summary><?= e($q) ?></summary>
                    <p><?= e($a) ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
