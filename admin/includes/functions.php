<?php
// Shared helper functions for WedEase Admin Panel

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Escape HTML output safely.
 */
function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to a given URL and exit.
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Set a flash message in session.
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type, // success, danger, warning, info
        'message' => $message,
    ];
}

/**
 * Retrieve and clear flash message.
 */
function get_flash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Generate a URL-friendly slug.
 */
function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9-]+/', '-', $text);
    return trim((string)$text, '-') ?: 'item-' . time();
}

/**
 * Format currency in INR.
 */
function format_currency(float|int|string $amount): string
{
    return '₹' . number_format((float)$amount, 2);
}

/**
 * Render a Bootstrap/AdminLTE status badge.
 */
function status_badge(string $status): string
{
    $map = [
        'active'    => 'success',
        'approved'  => 'success',
        'accepted'  => 'success',
        'confirmed' => 'success',
        'completed' => 'primary',
        'paid'      => 'success',
        'replied'   => 'success',
        'pending'   => 'warning',
        'unread'    => 'warning',
        'partial'   => 'info',
        'read'      => 'info',
        'inactive'  => 'secondary',
        'rejected'  => 'danger',
        'blocked'   => 'danger',
        'cancelled' => 'danger',
        'unpaid'    => 'danger',
    ];
    $color = $map[strtolower($status)] ?? 'secondary';
    return '<span class="badge badge-' . $color . '">' . e(ucfirst($status)) . '</span>';
}

/**
 * Generate or verify CSRF token.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    return !empty($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
