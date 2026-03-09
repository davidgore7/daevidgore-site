<?php
$_active = $active_nav ?? '';
?><!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($page_title ?? '@daevidgore') ?></title>
<style>html{background:#111010;color-scheme:dark}html[data-theme="light"]{background:#eaeaea;color-scheme:light}</style>

<?php if (!empty($page_description)): ?>
<meta name="description" content="<?= htmlspecialchars($page_description) ?>">
<?php endif; ?>
<meta name="author" content="David Gore — @daevidgore">
<?php if (!empty($page_canonical)): ?>
<link rel="canonical" href="<?= htmlspecialchars($page_canonical) ?>">
<?php endif; ?>

<?php if (!empty($page_og)): ?>
<meta property="og:type"        content="<?= htmlspecialchars($page_og['type'] ?? 'website') ?>">
<?php if (!empty($page_og['url'])): ?><meta property="og:url"   content="<?= htmlspecialchars($page_og['url']) ?>"><?php endif; ?>
<?php if (!empty($page_og['title'])): ?><meta property="og:title" content="<?= htmlspecialchars($page_og['title']) ?>"><?php endif; ?>
<?php if (!empty($page_og['description'])): ?><meta property="og:description" content="<?= htmlspecialchars($page_og['description']) ?>"><?php endif; ?>
<?php if (!empty($page_og['image'])): ?><meta property="og:image" content="<?= htmlspecialchars($page_og['image']) ?>"><?php endif; ?>
<?php endif; ?>

<link rel="icon"             type="image/png" href="/assets/img/logo-sm.png">
<link rel="apple-touch-icon"                  href="/assets/img/logo-sm.png">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:wght@300;400;500;600&family=Be+Vietnam+Pro:wght@500;600;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="/assets/css/base.css">

<?= $extra_head ?? '' ?>

<script async src="https://www.googletagmanager.com/gtag/js?id=G-NN4MHHTCDN"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', 'G-NN4MHHTCDN');
</script>

<script>
(function(){
    var s = localStorage.getItem('tattoo-theme');
    var sys = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    document.documentElement.setAttribute('data-theme', s || sys);
})();
</script>
</head>
<body>

<header class="app-header">
    <a href="/" class="app-logo" aria-label="Inicio — @daevidgore">
        <img src="/assets/img/logo.png" alt="@daevidgore" class="app-logo-img">
    </a>

    <nav class="app-header-nav" aria-label="Navegación principal">
        <a href="/"          class="header-nav-link<?= $_active === 'links'     ? ' header-nav-link--active' : '' ?>" <?= $_active === 'links'     ? 'aria-current="page"' : '' ?>>Links</a>
        <a href="/portfolio" class="header-nav-link<?= $_active === 'portfolio' ? ' header-nav-link--active' : '' ?>" <?= $_active === 'portfolio' ? 'aria-current="page"' : '' ?>>Portfolio</a>
    </nav>

    <div class="app-header-actions">
        <button id="theme-toggle" class="theme-toggle" aria-label="Cambiar tema claro/oscuro">
            <svg class="icon-sun" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <circle cx="10" cy="10" r="3.5" stroke="currentColor" stroke-width="1.5"/>
                <path d="M10 2v2M10 16v2M2 10h2M16 10h2M4.22 4.22l1.42 1.42M14.36 14.36l1.42 1.42M14.36 5.64l-1.42 1.42M5.64 14.36l-1.42 1.42" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <svg class="icon-moon" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M17.5 11.5A7.5 7.5 0 018.5 2.5a7.5 7.5 0 100 15 7.5 7.5 0 009-6z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
        </button>
    </div>
</header>
