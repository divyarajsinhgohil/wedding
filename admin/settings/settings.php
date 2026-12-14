<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../../config/migrate.php';

$pageTitle = 'Website & Contact Settings';
$pdo = getDB();
ensure_site_settings_table($pdo);

const LOGO_MAX_BYTES = 2 * 1024 * 1024;
const LOGO_TYPES     = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp', 'image/gif' => 'gif'];

/**
 * Adds https:// when the scheme is missing and returns the URL,
 * or null when it is not a valid http(s) address.
 */
function normalize_url(string $url): ?string
{
    if (!preg_match('~^[a-z][a-z0-9+.-]*://~i', $url)) {
        $url = 'https://' . $url;
    }
    $scheme = strtolower((string)parse_url($url, PHP_URL_SCHEME));
    return filter_var($url, FILTER_VALIDATE_URL) !== false && in_array($scheme, ['http', 'https'], true) ? $url : null;
}

$saved  = site_settings(true);
$values = $saved;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Your session expired. Please submit the form again.';
    } else {
        // Plain text fields: key => [label, max length]
        $textFields = [
            'site_name'       => ['Website name', 100],
            'site_tagline'    => ['Tagline', 150],
            'contact_phone'   => ['Phone number', 30],
            'contact_email'   => ['Email', 120],
            'contact_hours'   => ['Working hours', 100],
            'contact_address' => ['Address', 500],
            'map_url'         => ['Google Maps link', 500],
        ];
        foreach (SOCIAL_NETWORKS as $key => [$label]) {
            $textFields[$key] = [$label . ' link', 255];
        }

        foreach ($textFields as $key => [$label, $max]) {
            $values[$key] = trim(str_replace("\r\n", "\n", (string)($_POST[$key] ?? '')));
            if (mb_strlen($values[$key]) > $max) {
                $errors[] = $label . ' must be ' . $max . ' characters or fewer.';
            }
        }

        if ($values['site_name'] === '') {
            $errors[] = 'Website name is required.';
        }
        if ($values['contact_phone'] !== '' && !preg_match('/^[0-9+\s().-]+$/', $values['contact_phone'])) {
            $errors[] = 'Phone number can contain only digits, spaces and + ( ) - .';
        }
        if ($values['contact_email'] !== '' && !filter_var($values['contact_email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }

        foreach (array_merge(['map_url' => ['Google Maps']], SOCIAL_NETWORKS) as $key => [$label]) {
            if ($values[$key] === '') {
                continue;
            }
            $url = normalize_url($values[$key]);
            if ($url === null) {
                $errors[] = $label . ' link is not a valid web address.';
            } else {
                $values[$key] = $url;
            }
        }

        $values['logo_show_name'] = empty($_POST['logo_show_name']) ? '0' : '1';

        $whatsappRaw = trim((string)($_POST['whatsapp_number'] ?? ''));
        $values['whatsapp_number'] = preg_replace('/\D/', '', $whatsappRaw);
        if ($whatsappRaw !== '' && !preg_match('/^\d{8,15}$/', $values['whatsapp_number'])) {
            $errors[] = 'WhatsApp number must be 8 to 15 digits, including the country code (e.g. 91 98765 43210).';
        }

        // Logo: a new upload replaces the old one; the checkbox removes it.
        $upload  = $_FILES['site_logo'] ?? null;
        $logoExt = null;
        if ($upload && $upload['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($upload['error'] === UPLOAD_ERR_INI_SIZE || $upload['error'] === UPLOAD_ERR_FORM_SIZE || $upload['size'] > LOGO_MAX_BYTES) {
                $errors[] = 'The logo must be 2 MB or smaller.';
            } elseif ($upload['error'] !== UPLOAD_ERR_OK) {
                $errors[] = 'The logo could not be uploaded. Please try again.';
            } else {
                $mime = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
                if (!isset(LOGO_TYPES[$mime]) || @getimagesize($upload['tmp_name']) === false) {
                    $errors[] = 'The logo must be a PNG, JPG, WEBP or GIF image.';
                } else {
                    $logoExt = LOGO_TYPES[$mime];
                }
            }
        } elseif (!empty($_POST['remove_logo'])) {
            $values['site_logo'] = '';
        }

        if (!$errors) {
            $logoDir = UPLOADS_PATH . DIRECTORY_SEPARATOR . SITE_LOGO_DIR;
            $newLogo = null;

            if ($logoExt !== null) {
                if (!is_dir($logoDir) && !mkdir($logoDir, 0755, true)) {
                    $errors[] = 'Could not create the uploads/' . SITE_LOGO_DIR . ' folder. Check folder permissions.';
                } else {
                    $newLogo = 'logo-' . bin2hex(random_bytes(6)) . '.' . $logoExt;
                    if (move_uploaded_file($upload['tmp_name'], $logoDir . DIRECTORY_SEPARATOR . $newLogo)) {
                        $values['site_logo'] = $newLogo;
                    } else {
                        $errors[] = 'The logo could not be saved. Please try again.';
                        $newLogo  = null;
                    }
                }
            }

            if (!$errors) {
                try {
                    $pdo->beginTransaction();
                    $stmt = $pdo->prepare(
                        'INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?)
                         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
                    );
                    foreach (array_keys(SITE_SETTING_DEFAULTS) as $key) {
                        $stmt->execute([$key, $values[$key]]);
                    }
                    $pdo->commit();
                } catch (Throwable $e) {
                    $pdo->rollBack();
                    if ($newLogo !== null) {
                        @unlink($logoDir . DIRECTORY_SEPARATOR . $newLogo);
                    }
                    $values['site_logo'] = $saved['site_logo'];
                    $errors[] = 'Settings could not be saved: ' . $e->getMessage();
                }
            }

            if (!$errors) {
                $oldLogo = $saved['site_logo'];
                if ($oldLogo !== '' && $oldLogo !== $values['site_logo']) {
                    $oldPath = $logoDir . DIRECTORY_SEPARATOR . basename($oldLogo);
                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                set_flash('success', 'Website and contact settings saved. The website now shows the new details.');
                redirect(ADMIN_URL . '/settings/settings.php');
            }
        }
    }
}

// The preview always shows the saved logo; after a failed save the remove box stays ticked.
$logoUrl    = $saved['site_logo'] !== '' ? UPLOADS_URL . '/' . SITE_LOGO_DIR . '/' . rawurlencode($saved['site_logo']) : '';
$removeLogo = $_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['remove_logo']);
$socialPlaceholders = [
    'facebook_url'  => 'https://facebook.com/yourpage',
    'instagram_url' => 'https://instagram.com/yourpage',
    'youtube_url'   => 'https://youtube.com/@yourchannel',
    'pinterest_url' => 'https://pinterest.com/yourpage',
    'twitter_url'   => 'https://x.com/yourhandle',
    'linkedin_url'  => 'https://linkedin.com/company/yourpage',
];

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Website &amp; Contact Settings</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= ADMIN_URL ?>/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Website &amp; Contact</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <?php include __DIR__ . '/../includes/flash.php'; ?>

            <?php if ($errors): ?>
                <div class="alert alert-danger">
                    <strong><i class="fas fa-exclamation-triangle mr-1"></i> Please fix the following:</strong>
                    <ul class="mb-0 mt-1 pl-3">
                        <?php foreach ($errors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                <div class="row">
                    <div class="col-lg-7">
                        <!-- Website identity -->
                        <div class="card card-maroon-outline">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-heart text-danger mr-1"></i> Website Identity</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label for="site_name">Website Name *</label>
                                        <input type="text" id="site_name" name="site_name" class="form-control" required maxlength="100" value="<?= e($values['site_name']) ?>">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label for="site_tagline">Tagline</label>
                                        <input type="text" id="site_tagline" name="site_tagline" class="form-control" maxlength="150" placeholder="e.g. Wedding Planner &amp; Event Management" value="<?= e($values['site_tagline']) ?>">
                                    </div>
                                </div>

                                <label class="d-block">Website Logo</label>
                                <div class="d-flex align-items-start">
                                    <div class="logo-preview mr-3" id="logoPreview">
                                        <?php if ($logoUrl): ?>
                                            <img src="<?= e($logoUrl) ?>" alt="Current logo">
                                        <?php else: ?>
                                            <span class="text-muted small text-center">No logo<br>uploaded</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-grow-1">
                                        <input type="file" name="site_logo" id="site_logo" class="form-control-file" accept="image/png,image/jpeg,image/webp,image/gif">
                                        <small class="form-text text-muted">
                                            PNG, JPG, WEBP or GIF, up to 2 MB. A square PNG with a transparent background looks best.
                                            Without a logo, the website shows its built-in ring emblem.
                                        </small>
                                        <div class="custom-control custom-checkbox mt-2">
                                            <input type="checkbox" class="custom-control-input" id="logo_show_name" name="logo_show_name" value="1" <?= $values['logo_show_name'] !== '0' ? 'checked' : '' ?>>
                                            <label class="custom-control-label" for="logo_show_name">Show the website name next to the logo</label>
                                            <small class="form-text text-muted mt-0">Untick this if your logo already contains the name. The logo is then shown larger, on its own.</small>
                                        </div>
                                        <?php if ($logoUrl): ?>
                                            <div class="custom-control custom-checkbox mt-2">
                                                <input type="checkbox" class="custom-control-input" id="remove_logo" name="remove_logo" value="1" <?= $removeLogo ? 'checked' : '' ?>>
                                                <label class="custom-control-label" for="remove_logo">Remove current logo</label>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact details -->
                        <div class="card card-maroon-outline">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-address-book text-danger mr-1"></i> Contact Details</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label for="contact_phone">Phone Number</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone-alt"></i></span></div>
                                            <input type="text" id="contact_phone" name="contact_phone" class="form-control" maxlength="30" placeholder="+91 79 4000 1200" value="<?= e($values['contact_phone']) ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label for="contact_email">Email</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="far fa-envelope"></i></span></div>
                                            <input type="email" id="contact_email" name="contact_email" class="form-control" maxlength="120" placeholder="hello@yourdomain.com" value="<?= e($values['contact_email']) ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="contact_hours">Working Hours</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="far fa-clock"></i></span></div>
                                        <input type="text" id="contact_hours" name="contact_hours" class="form-control" maxlength="100" placeholder="Mon–Sat, 10am–7pm" value="<?= e($values['contact_hours']) ?>">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="contact_address">Office Address</label>
                                    <textarea id="contact_address" name="contact_address" class="form-control" rows="3" maxlength="500" placeholder="Building, street, area&#10;City, State PIN"><?= e($values['contact_address']) ?></textarea>
                                    <small class="form-text text-muted">Each line shows on its own line on the website. Put the city on the last line.</small>
                                </div>
                                <div class="form-group mb-0">
                                    <label for="map_url">Google Maps Link</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span></div>
                                        <input type="text" id="map_url" name="map_url" class="form-control" maxlength="500" placeholder="https://maps.app.goo.gl/..." value="<?= e($values['map_url']) ?>">
                                    </div>
                                    <small class="form-text text-muted">Optional. In Google Maps, open your office, click <b>Share</b> and paste the link here.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <!-- Social media -->
                        <div class="card card-maroon-outline">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-share-alt text-danger mr-1"></i> Social Media</h3>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="whatsapp_number">WhatsApp Number</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text social-icon"><i class="fab fa-whatsapp"></i></span></div>
                                        <input type="text" id="whatsapp_number" name="whatsapp_number" class="form-control" maxlength="20" placeholder="91 98765 43210" value="<?= e($values['whatsapp_number']) ?>">
                                    </div>
                                    <small class="form-text text-muted">With country code, no leading 0.</small>
                                </div>
                                <?php foreach (SOCIAL_NETWORKS as $key => [$label, $icon]): ?>
                                    <div class="form-group">
                                        <label for="<?= $key ?>"><?= e($label) ?></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text social-icon"><i class="<?= e($icon) ?>"></i></span></div>
                                            <input type="text" id="<?= $key ?>" name="<?= $key ?>" class="form-control" maxlength="255" placeholder="<?= e($socialPlaceholders[$key]) ?>" value="<?= e($values[$key]) ?>">
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                <small class="text-muted"><i class="fas fa-info-circle mr-1"></i> Leave a field blank to hide that icon on the website.</small>
                            </div>
                        </div>

                        <!-- Where it shows -->
                        <div class="card card-outline card-info">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-eye mr-1"></i> Where These Details Show</h3>
                            </div>
                            <div class="card-body small">
                                <ul class="pl-3 mb-3">
                                    <li><b>Top bar:</b> phone, email and social icons</li>
                                    <li><b>Header &amp; footer:</b> logo, website name, tagline, address, phone, email and social icons</li>
                                    <li><b>Contact page:</b> address, phone, working hours, email and map link</li>
                                    <li><b>Admin panel:</b> logo and name in the sidebar</li>
                                </ul>
                                <a href="<?= BASE_URL ?>/frontend/contact.php" target="_blank" rel="noopener" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-external-link-alt mr-1"></i> Open Contact Page
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-right mb-4">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save mr-1"></i> Save Settings
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
<script>
// Show the chosen logo before saving.
$('#site_logo').on('change', function () {
    const file = this.files && this.files[0];
    if (!file) {
        return;
    }
    $('#logoPreview').empty().append($('<img>', { src: URL.createObjectURL(file), alt: 'New logo preview' }));
    $('#remove_logo').prop('checked', false);
});
</script>
