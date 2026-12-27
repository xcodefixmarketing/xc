<?php
/**
 * Document head. Each page sets $page before including this file:
 * title, description, canonical, og_image, og_image_alt, css (page stylesheets), grid (true to load the Bootstrap grid), preload (optional markup).
 */
?>
<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
    <meta charset="UTF-8">
    <script>document.documentElement.className = "js"</script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page['title']) ?></title>
    <meta name="description" content="<?= e($page['description']) ?>">
    <link rel="canonical" href="<?= e($page['canonical']) ?>">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Xcodefix">
    <meta property="og:title" content="<?= e($page['title']) ?>">
    <meta property="og:description" content="<?= e($page['description']) ?>">
    <meta property="og:url" content="<?= e($page['canonical']) ?>">
    <meta property="og:image" content="<?= e($page['og_image']) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?= e($page['og_image_alt']) ?>">
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" type="image/png" href="<?= asset('images/logo/favicon.png') ?>">
    <link rel="apple-touch-icon" href="<?= asset('images/logo/apple-touch-icon.png') ?>">

    <link rel="preload" href="<?= ASSETS ?>font/unbounded-variable.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= ASSETS ?>font/onest-variable.woff2" as="font" type="font/woff2" crossorigin>
<?= $page['preload'] ?? '' ?>

    <!-- Libraries: Bootstrap 5.3.3 (reboot, and the grid only on pages that ask for it), AOS 2.3.4 -->
    <link rel="stylesheet" href="<?= asset('css/bootstrap-reboot.min.css') ?>">
<?php if (!empty($page['grid'])): ?>
    <link rel="stylesheet" href="<?= asset('css/bootstrap-grid.min.css') ?>">
<?php endif; ?>
    <link rel="stylesheet" href="<?= asset('css/aos.min.css') ?>" media="print" onload="this.media='all'">
    <!-- style.css is shared by all pages. Page stylesheets come next, responsive.css last. -->
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
<?php foreach ($page['css'] as $css): ?>
    <link rel="stylesheet" href="<?= asset('css/' . $css) ?>">
<?php endforeach; ?>
    <link rel="stylesheet" href="<?= asset('css/responsive.css') ?>">
    <noscript><style>[data-aos]{opacity:1!important;transform:none!important}</style></noscript>

    <!-- Structured data: add here after the content is final. -->
</head>
