<?php
$pageTitle = 'Services — Cloudsales OÜ';
require_once __DIR__ . '/includes/config.php';
include __DIR__ . '/includes/header.php';
?>

<section class="hero" style="padding: 5rem 0 3rem;">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <div class="container">
        <div class="hero-inner">
            <span class="eyebrow reveal"><?= tr('nav_services') ?></span>
            <h1 class="reveal reveal-delay-1"><?= tr('services_page_title') ?></h1>
            <p class="subtitle reveal reveal-delay-2"><?= tr('services_page_lead') ?></p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid-3">
            <?php
            $services = [
                ['service_1_title', 'service_1_desc', '<path d="M12 2 2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>'],
                ['service_2_title', 'service_2_desc', '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 3v18M3 9h18"/>'],
                ['service_3_title', 'service_3_desc', '<circle cx="6" cy="12" r="3"/><circle cx="18" cy="6" r="3"/><circle cx="18" cy="18" r="3"/><path d="M8.5 10.5 15.5 7M8.5 13.5 15.5 17"/>'],
                ['service_4_title', 'service_4_desc', '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3M8 11h6M11 8v6"/>'],
                ['service_5_title', 'service_5_desc', '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zM14 2v6h6M10 14l2 2 4-4"/>'],
                ['service_6_title', 'service_6_desc', '<path d="M3 3v18h18M7 14l3-3 4 4 5-6"/>'],
            ];
            foreach ($services as $i => $s): ?>
            <div class="feature-card reveal reveal-delay-<?= min($i, 4) ?>">
                <div class="feat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><?= $s[2] ?></svg>
                </div>
                <h3><?= tr($s[0]) ?></h3>
                <p><?= tr($s[1]) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow reveal">FAQ</span>
            <h2 class="reveal reveal-delay-1"><?= tr('faq_title') ?></h2>
        </div>

        <div class="faq reveal">
            <?php for ($i = 1; $i <= 8; $i++): ?>
            <div class="faq-item">
                <button class="faq-q" type="button">
                    <span><?= tr('faq_q' . $i) ?></span>
                    <span class="faq-icon">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                </button>
                <div class="faq-a"><p><?= tr('faq_a' . $i) ?></p></div>
            </div>
            <?php endfor; ?>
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
