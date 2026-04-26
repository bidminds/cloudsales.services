<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($currentLang) ?>" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Cloudsales OÜ — Estonian cloud IT consulting. Advisory, SaaS, integration, infrastructure review.">
<title><?= htmlspecialchars($pageTitle ?? 'Cloudsales OÜ — Cloud IT Consulting') ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<script>
    (function() {
        try {
            var saved = localStorage.getItem('cs-theme');
            if (saved === 'dark' || saved === 'light') {
                document.documentElement.setAttribute('data-theme', saved);
            }
        } catch (e) {}
    })();
</script>
</head>
<body>

<header class="site-header" id="siteHeader">
    <div class="container header-inner">
        <a href="index.php" class="logo">
            <span class="logo-mark">
                <svg viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="lg1" x1="0" y1="0" x2="32" y2="32">
                            <stop offset="0%" stop-color="#0EA5E9"/>
                            <stop offset="100%" stop-color="#6366F1"/>
                        </linearGradient>
                    </defs>
                    <path d="M24 20a6 6 0 0 0-1.2-11.88A9 9 0 0 0 6 12.5 5 5 0 0 0 7.5 22H24z" fill="url(#lg1)"/>
                </svg>
            </span>
            <span class="logo-text">Cloudsales</span>
        </a>

        <nav class="nav-main" aria-label="Main">
            <a href="index.php" class="<?= isActive('index') ?>"><?= tr('nav_home') ?></a>
            <a href="services.php" class="<?= isActive('services') ?>"><?= tr('nav_services') ?></a>
            <a href="cloud.php" class="<?= isActive('cloud') ?>"><?= tr('nav_cloud') ?></a>
            <a href="about.php" class="<?= isActive('about') ?>"><?= tr('nav_about') ?></a>
            <a href="contact.php" class="<?= isActive('contact') ?>"><?= tr('nav_contact') ?></a>
        </nav>

        <div class="nav-tools">
            <div class="lang-switch">
                <a href="lang-switch.php?lang=en" class="<?= $currentLang === 'en' ? 'active' : '' ?>">EN</a>
                <span>·</span>
                <a href="lang-switch.php?lang=et" class="<?= $currentLang === 'et' ? 'active' : '' ?>">ET</a>
            </div>

            <button id="themeToggle" class="theme-toggle" aria-label="Toggle theme">
                <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
                <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            </button>

            <a href="contact.php" class="btn btn-primary btn-sm nav-cta"><?= tr('nav_get_started') ?></a>

            <button id="navBurger" class="nav-burger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>
