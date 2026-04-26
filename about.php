<?php
$pageTitle = 'About — Cloudsales OÜ';
require_once __DIR__ . '/includes/config.php';
include __DIR__ . '/includes/header.php';
?>

<section class="hero" style="padding: 5rem 0 3rem;">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <div class="container">
        <div class="hero-inner">
            <span class="eyebrow reveal"><?= tr('nav_about') ?></span>
            <h1 class="reveal reveal-delay-1"><?= tr('about_title') ?></h1>
            <p class="subtitle reveal reveal-delay-2"><?= tr('about_lead') ?></p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="about-grid">
            <div class="reveal">
                <h2 class="about-title"><?= tr('mission_title') ?></h2>
                <p class="about-lead"><?= tr('mission_body') ?></p>

                <h2 class="about-title" style="margin-top: 2rem;"><?= tr('team_title') ?></h2>
                <p class="about-lead"><?= tr('team_body') ?></p>
            </div>

            <div class="about-visual reveal reveal-delay-1">
                <div class="about-card-chip chip-1">
                    <span class="chip-dot"></span> AWS · Azure · GCP
                </div>
                <div class="about-card-chip chip-2">
                    <span class="chip-dot"></span> Tallinn, EE 🇪🇪
                </div>
                <div class="about-card-chip chip-3">
                    <span class="chip-dot"></span> Since 2026
                </div>
            </div>
        </div>

        <div class="story-grid">
            <div class="story-card reveal">
                <div class="story-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/><circle cx="12" cy="12" r="10"/></svg>
                </div>
                <h3><?= tr('hq_title') ?></h3>
                <p><?= tr('hq_body') ?></p>
            </div>
            <div class="story-card reveal reveal-delay-1">
                <div class="story-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-6 8-13a8 8 0 0 0-16 0c0 7 8 13 8 13z"/><circle cx="12" cy="9" r="3"/></svg>
                </div>
                <h3><?= tr('founding_title') ?></h3>
                <p><?= tr('founding_body') ?></p>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="counter-grid">
            <div class="counter reveal">
                <div class="counter-num"><span data-count="5" data-suffix="+">0</span></div>
                <div class="counter-label"><?= tr('metric_clients') ?></div>
            </div>
            <div class="counter reveal reveal-delay-1">
                <div class="counter-num"><?= tr('metric_expertise_value') ?></div>
                <div class="counter-label"><?= tr('metric_expertise') ?></div>
            </div>
            <div class="counter reveal reveal-delay-2">
                <div class="counter-num"><span data-count="5" data-suffix="">0</span></div>
                <div class="counter-label"><?= tr('metric_experts') ?></div>
            </div>
            <div class="counter reveal reveal-delay-3">
                <div class="counter-num"><span data-count="2026">0</span></div>
                <div class="counter-label"><?= tr('metric_founded') ?></div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cta-band reveal">
            <h2><?= tr('cta_title') ?></h2>
            <p><?= tr('cta_subtitle') ?></p>
            <a href="contact.php" class="btn btn-ghost"><?= tr('cta_button') ?></a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
