<?php
/** <head> + opening <body>. Expects $pageTitle, optional $bodyClass, $metaDescription. */
$pageTitle       = $pageTitle ?? setting('site_name');
$bodyClass       = trim(($bodyClass ?? '') . (THEME === 'royal' ? ' theme-royal' : '') . (logo_only() ? ' has-logo-mark' : ''));
$metaDescription = $metaDescription ?? 'WedEase helps couples discover trusted wedding vendors, send booking requests and plan budgets, guests and tasks in one place.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | <?= e(setting('site_name')) ?></title>
    <meta name="description" content="<?= e($metaDescription) ?>">
    <meta name="theme-color" content="<?= THEME === 'royal' ? '#0a3a47' : '#5c0f12' ?>">
    <script>document.documentElement.classList.add('js');</script>
    <link rel="icon" type="image/svg+xml" href="<?= ASSET_URL ?>/images/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php if (THEME === 'royal'): ?>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Parisienne&family=Yatra+One&family=Jost:wght@300;400;500;600&display=swap">
<?php else: ?>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Great+Vibes&family=Yatra+One&family=Poppins:wght@300;400;500;600&display=swap">
<?php endif; ?>
    <link rel="stylesheet" href="<?= ADMINLTE_URL ?>/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= ASSET_URL ?>/css/style.css">
<?php if (THEME === 'royal'): ?>
    <link rel="stylesheet" href="<?= ASSET_URL ?>/css/style-royal.css">
<?php endif; ?>
</head>
<body class="<?= e($bodyClass) ?>">
