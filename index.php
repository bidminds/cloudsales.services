<?php
$pageTitle = 'Cloudsales OÜ — Cloud IT Consulting from Estonia';
require_once __DIR__ . '/includes/config.php';
include __DIR__ . '/includes/header.php';
?>

<!-- ============================ HERO ============================ -->
<section class="hero">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    <div class="container">
        <div class="hero-inner">
            <span class="eyebrow reveal"><?= tr('hero_eyebrow') ?></span>
            <h1 class="reveal reveal-delay-1">
                <?= tr('hero_title') ?>
            </h1>
            <p class="subtitle reveal reveal-delay-2"><?= tr('hero_subtitle') ?></p>
            <div class="hero-ctas reveal reveal-delay-3">
                <a href="contact.php" class="btn btn-primary">
                    <?= tr('hero_cta_primary') ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
                <a href="services.php" class="btn btn-ghost"><?= tr('hero_cta_secondary') ?></a>
            </div>
        </div>
    </div>
</section>

<!-- ============================ SERVICES (scroll-snap) ============================ -->
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow reveal"><?= tr('services_eyebrow') ?></span>
            <h2 class="reveal reveal-delay-1"><?= tr('services_title') ?></h2>
            <p class="reveal reveal-delay-2"><?= tr('services_subtitle') ?></p>
        </div>

        <div class="snap-wrap reveal">
            <div class="snap-dots"></div>

            <div class="snap-section">
                <div class="snap-content">
                    <div class="snap-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2 2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                    </div>
                    <h3><?= tr('service_1_title') ?></h3>
                    <p><?= tr('service_1_desc') ?></p>
                </div>
            </div>

            <div class="snap-section">
                <div class="snap-content">
                    <div class="snap-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 3v18M3 9h18"/></svg>
                    </div>
                    <h3><?= tr('service_2_title') ?></h3>
                    <p><?= tr('service_2_desc') ?></p>
                </div>
            </div>

            <div class="snap-section">
                <div class="snap-content">
                    <div class="snap-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="6" cy="12" r="3"/><circle cx="18" cy="6" r="3"/><circle cx="18" cy="18" r="3"/><path d="M8.5 10.5 15.5 7M8.5 13.5 15.5 17"/></svg>
                    </div>
                    <h3><?= tr('service_3_title') ?></h3>
                    <p><?= tr('service_3_desc') ?></p>
                </div>
            </div>

            <div class="snap-section">
                <div class="snap-content">
                    <div class="snap-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3M8 11h6M11 8v6"/></svg>
                    </div>
                    <h3><?= tr('service_4_title') ?></h3>
                    <p><?= tr('service_4_desc') ?></p>
                </div>
            </div>

            <div class="snap-section">
                <div class="snap-content">
                    <div class="snap-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zM14 2v6h6M10 14l2 2 4-4"/></svg>
                    </div>
                    <h3><?= tr('service_5_title') ?></h3>
                    <p><?= tr('service_5_desc') ?></p>
                </div>
            </div>

            <div class="snap-section">
                <div class="snap-content">
                    <div class="snap-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18M7 14l3-3 4 4 5-6"/></svg>
                    </div>
                    <h3><?= tr('service_6_title') ?></h3>
                    <p><?= tr('service_6_desc') ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================ COUNTERS ============================ -->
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

<!-- ============================ TESTIMONIAL ============================ -->
<section class="section">
    <div class="container">
        <div class="testimonial reveal">
            <blockquote>"<?= tr('testimonial_text') ?>"</blockquote>
            <div class="testimonial-author">
                <span class="testimonial-avatar">—</span>
                <div>
                    <div class="testimonial-name"><?= tr('testimonial_name') ?></div>
                    <div class="testimonial-role"><?= tr('testimonial_role') ?></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================ CTA ============================ -->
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
