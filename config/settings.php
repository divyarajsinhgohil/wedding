<?php
/**
 * Website identity and contact details, edited in Admin → Website & Contact.
 *
 * Values are stored in the `site_settings` table. Any key that has not been
 * saved yet (or a missing table) falls back to SITE_SETTING_DEFAULTS.
 */
require_once __DIR__ . '/db.php';

const SITE_SETTING_DEFAULTS = [
    'site_name'       => 'WedEase',
    'site_tagline'    => 'Wedding Planner & Event Management',
    'site_logo'       => '',
    'logo_show_name'  => '1', // '0' when the logo already contains the name
    'contact_phone'   => '+91 79 4000 1200',
    'contact_email'   => 'hello@wedease.in',
    'contact_hours'   => 'Mon–Sat, 10am–7pm',
    'contact_address' => "4th Floor, Shivalik Plaza, Ambawadi\nAhmedabad, Gujarat 380015",
    'map_url'         => '',
    'whatsapp_number' => '',
    'facebook_url'    => '',
    'instagram_url'   => '',
    'youtube_url'     => '',
    'pinterest_url'   => '',
    'twitter_url'     => '',
    'linkedin_url'    => '',
];

/** Social profile settings: key => [label, Font Awesome icon class]. */
const SOCIAL_NETWORKS = [
    'facebook_url'  => ['Facebook', 'fab fa-facebook-f'],
    'instagram_url' => ['Instagram', 'fab fa-instagram'],
    'youtube_url'   => ['YouTube', 'fab fa-youtube'],
    'pinterest_url' => ['Pinterest', 'fab fa-pinterest-p'],
    'twitter_url'   => ['X (Twitter)', 'fab fa-twitter'],
    'linkedin_url'  => ['LinkedIn', 'fab fa-linkedin-in'],
];

/** Folder under uploads/ that holds the uploaded logo. */
const SITE_LOGO_DIR = 'settings';

/** All settings, loaded once per request. Pass true to reload after saving. */
function site_settings(bool $refresh = false): array
{
    static $settings = null;
    if ($settings === null || $refresh) {
        $settings = SITE_SETTING_DEFAULTS;
        try {
            $rows = getDB()->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll(PDO::FETCH_KEY_PAIR);
            foreach ($rows as $key => $value) {
                if (array_key_exists($key, $settings)) {
                    $settings[$key] = (string)$value;
                }
            }
        } catch (PDOException $e) {
            // Table not created yet: keep the defaults until install.php or the settings page creates it.
        }
    }
    return $settings;
}

function setting(string $key): string
{
    return site_settings()[$key] ?? '';
}

/** Public URL of the uploaded logo, or '' when none is set. */
function site_logo_url(): string
{
    $file = setting('site_logo');
    return $file === '' ? '' : UPLOADS_URL . '/' . SITE_LOGO_DIR . '/' . rawurlencode($file);
}

/** tel: link for a phone number typed with spaces or dashes. */
function phone_href(string $phone): string
{
    return 'tel:' . preg_replace('/[^\d+]/', '', $phone);
}

/** Filled-in social profiles as [label, icon, url] rows, WhatsApp last. */
function social_links(): array
{
    $links = [];
    foreach (SOCIAL_NETWORKS as $key => [$label, $icon]) {
        $url = setting($key);
        if ($url !== '') {
            $links[] = [$label, $icon, $url];
        }
    }
    $whatsapp = setting('whatsapp_number');
    if ($whatsapp !== '') {
        $links[] = ['WhatsApp', 'fab fa-whatsapp', 'https://wa.me/' . $whatsapp];
    }
    return $links;
}
