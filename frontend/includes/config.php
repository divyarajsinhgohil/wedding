<?php
/**
 * WedEase front-end design kit – shared bootstrap.
 *
 * Every page sets $pageTitle / $activeNav (and optionally $bodyClass)
 * before including header.php. FRONT_URL is the public URL of this folder;
 * when these pages move to the project root, change it to BASE_URL.
 */
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/settings.php'; // site name, logo, contact details (Admin → Website & Contact)

if (!defined('FRONT_URL')) {
    define('FRONT_URL', BASE_URL . '/frontend');
}
define('ASSET_URL', FRONT_URL . '/assets');

/*
 * Design option. "classic" = Option 1 (sindoor red & gold),
 * "royal" = Option 2 (Peacock Royale: peacock teal, rani pink & gold).
 * Preview either one with ?theme=classic or ?theme=royal; the choice is kept in a cookie.
 * Once you pick one, hard-code it here and remove the switcher from foot.php.
 */
const THEMES = ['classic' => 'Classic Red', 'royal' => 'Peacock Royale'];
$theme = $_GET['theme'] ?? '';
if (isset(THEMES[$theme])) {
    if (!headers_sent()) {
        setcookie('wedease_theme', $theme, ['expires' => time() + 60 * 60 * 24 * 30, 'path' => FRONT_URL . '/', 'samesite' => 'Lax']);
    }
} else {
    $theme = $_COOKIE['wedease_theme'] ?? '';
    $theme = isset(THEMES[$theme]) ? $theme : 'classic';
}
define('THEME', $theme);
unset($theme);

/** Current page URL with ?theme= set, keeping the rest of the query string. */
function theme_url(string $theme): string
{
    $query = array_merge($_GET, ['theme' => $theme]);
    return strtok($_SERVER['REQUEST_URI'] ?? '', '?') . '?' . http_build_query($query);
}

require_once __DIR__ . '/data.php';

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

/** ₹1,50,000 style Indian number format (no decimals). */
function inr(float|int $amount): string
{
    $n = (string)round($amount);
    $neg = str_starts_with($n, '-');
    $n = ltrim($n, '-');
    if (strlen($n) > 3) {
        $last3 = substr($n, -3);
        $rest  = substr($n, 0, -3);
        $rest  = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
        $n     = $rest . ',' . $last3;
    }
    return ($neg ? '-' : '') . '₹' . $n;
}

function img(string $file): string
{
    return ASSET_URL . '/images/' . $file;
}

function url(string $path = ''): string
{
    return FRONT_URL . '/' . ltrim($path, '/');
}

function stars(float $rating): string
{
    $html = '<span class="stars" aria-label="' . $rating . ' out of 5">';
    for ($i = 1; $i <= 5; $i++) {
        if ($rating >= $i) {
            $html .= '<i class="fas fa-star"></i>';
        } elseif ($rating >= $i - 0.5) {
            $html .= '<i class="fas fa-star-half-alt"></i>';
        } else {
            $html .= '<i class="far fa-star"></i>';
        }
    }
    return $html . '</span>';
}

/**
 * Brand lockup: the logo uploaded in Admin → Website & Contact (or the
 * two interlinked rings when none is set) + the website name.
 */
function brand_logo(string $href = ''): string
{
    $href     = $href ?: url('index.php');
    $name     = setting('site_name');
    $logo     = site_logo_url();
    $showName = !logo_only();
    $mark     = $logo !== ''
        ? '<img class="brand-logo" src="' . e($logo) . '" alt="">'
        : '<svg class="brand-mark" viewBox="0 0 40 40" aria-hidden="true">'
            . '<circle cx="15" cy="23" r="10" fill="none" stroke="#C29A4A" stroke-width="2.4"/>'
            . '<circle cx="25" cy="23" r="10" fill="none" stroke="currentColor" stroke-width="2.4"/>'
            . '<path d="M20 3.5l3.2 3.6L20 10.7l-3.2-3.6z" fill="#C29A4A"/></svg>';
    return '<a href="' . e($href) . '" class="brand' . ($showName ? '' : ' brand-logo-only') . '" aria-label="' . e($name) . ' home">' . $mark
        . ($showName ? '<span class="brand-name">' . brand_wordmark($name) . '</span>' : '') . '</a>';
}

/** True when an uploaded logo is shown on its own, without the name text beside it. */
function logo_only(): bool
{
    return site_logo_url() !== '' && setting('logo_show_name') === '0';
}

/** Accent the second half of the name: "WedEase" → Wed<em>Ease</em>, "Shubh Vivah" → Shubh <em>Vivah</em>. */
function brand_wordmark(string $name): string
{
    if (preg_match('/^(\p{Lu}\p{Ll}+)(\p{Lu}\S*)$/u', $name, $m)) {
        return e($m[1]) . '<em>' . e($m[2]) . '</em>';
    }
    if (preg_match('/^(\S+) (\S+)$/u', $name, $m)) {
        return e($m[1]) . ' <em>' . e($m[2]) . '</em>';
    }
    return e($name);
}

/** Social icon links for the header top bar and footer. */
function social_icons(): string
{
    $html = '';
    foreach (social_links() as [$label, $icon, $href]) {
        $html .= '<a href="' . e($href) . '" target="_blank" rel="noopener" aria-label="' . e($label) . '"><i class="' . e($icon) . '"></i></a>';
    }
    return $html;
}

function initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name));
    $out = '';
    foreach (array_slice($parts, 0, 2) as $p) {
        $out .= mb_strtoupper(mb_substr($p, 0, 1));
    }
    return $out;
}

/** Status pill for bookings, payments, RSVPs and requests. */
function status_pill(string $status): string
{
    $map = [
        'confirmed' => 'success', 'attending' => 'success', 'paid' => 'success', 'approved' => 'success', 'assigned' => 'success',
        'pending'   => 'warning',
        'partial'   => 'gold',
        'completed' => 'info',
        'rejected'  => 'danger', 'declined' => 'danger', 'cancelled' => 'danger',
        'unpaid'    => '',
    ];
    $cls = $map[$status] ?? '';
    return '<span class="badge dot' . ($cls ? ' badge-' . $cls : '') . '">' . e(ucfirst($status)) . '</span>';
}

function category_by_slug(string $slug): ?array
{
    global $categories;
    foreach ($categories as $c) {
        if ($c['slug'] === $slug) {
            return $c;
        }
    }
    return null;
}
