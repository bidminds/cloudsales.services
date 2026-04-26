<?php
$pageTitle = 'Cloud Solutions — Cloudsales OÜ';
require_once __DIR__ . '/includes/config.php';
include __DIR__ . '/includes/header.php';

$plans = [
    [
        'key'      => 'starter',
        'name'     => tr('starter_name'),
        'desc'     => tr('tier_sme_desc'),
        'monthly'  => 490,
        'annual'   => 392,
        'features' => [
            ['feat_advisory_hours', '8 h', true],
            ['feat_assessment',     '',    true],
            ['feat_finops',         '',    false],
            ['feat_dedicated',      '',    false],
            ['feat_sla',            '',    false],
        ],
        'popular'  => false,
    ],
    [
        'key'      => 'professional',
        'name'     => tr('professional_name'),
        'desc'     => tr('tier_mid_desc'),
        'monthly'  => 1490,
        'annual'   => 1192,
        'features' => [
            ['feat_advisory_hours', '24 h', true],
            ['feat_assessment',     '',     true],
            ['feat_finops',         '',     true],
            ['feat_dedicated',      '',     true],
            ['feat_sla',            '',     false],
        ],
        'popular'  => true,
    ],
    [
        'key'      => 'enterprise',
        'name'     => tr('enterprise_name'),
        'desc'     => tr('tier_ent_desc'),
        'monthly'  => 3990,
        'annual'   => 3192,
        'features' => [
            ['feat_advisory_hours', '80 h', true],
            ['feat_assessment',     '',     true],
            ['feat_finops',         '',     true],
            ['feat_dedicated',      '',     true],
            ['feat_sla',            '',     true],
            ['feat_audit',          '',     true],
            ['feat_roadmap',        '',     true],
            ['feat_integration',    '',     true],
        ],
        'popular'  => false,
    ],
];
?>

<section class="hero" style="padding: 5rem 0 3rem;">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <div class="container">
        <div class="hero-inner">
            <span class="eyebrow reveal"><?= tr('nav_cloud') ?></span>
            <h1 class="reveal reveal-delay-1"><?= tr('cloud_title') ?></h1>
            <p class="subtitle reveal reveal-delay-2"><?= tr('cloud_lead') ?></p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid-3" style="margin-bottom: 5rem;">
            <div class="tier-card reveal">
                <span class="tier-badge"><?= tr('tier_sme') ?></span>
                <h3><?= tr('starter_name') ?></h3>
                <p class="muted"><?= tr('tier_sme_desc') ?></p>
            </div>
            <div class="tier-card reveal reveal-delay-1">
                <span class="tier-badge"><?= tr('tier_mid') ?></span>
                <h3><?= tr('professional_name') ?></h3>
                <p class="muted"><?= tr('tier_mid_desc') ?></p>
            </div>
            <div class="tier-card reveal reveal-delay-2">
                <span class="tier-badge"><?= tr('tier_enterprise') ?></span>
                <h3><?= tr('enterprise_name') ?></h3>
                <p class="muted"><?= tr('tier_ent_desc') ?></p>
            </div>
        </div>

        <div style="text-align: center;">
            <div class="billing-toggle reveal">
                <button type="button" data-billing="monthly" class="active"><?= tr('billing_monthly') ?></button>
                <button type="button" data-billing="annual">
                    <?= tr('billing_annual') ?>
                    <span class="save-badge"><?= tr('save_20') ?></span>
                </button>
            </div>
        </div>

        <div class="pricing-grid">
            <?php foreach ($plans as $i => $plan): ?>
            <div class="price-card <?= $plan['popular'] ? 'popular' : '' ?> reveal reveal-delay-<?= $i ?>">
                <?php if ($plan['popular']): ?>
                    <span class="popular-badge"><?= tr('most_popular') ?></span>
                <?php endif; ?>

                <div class="price-head">
                    <h3><?= htmlspecialchars($plan['name']) ?></h3>
                    <p><?= htmlspecialchars($plan['desc']) ?></p>
                </div>

                <div class="price-amount">
                    <span class="price-num">
                        <span data-price-mode="monthly">€<?= $plan['monthly'] ?></span>
                        <span data-price-mode="annual" style="display:none;">€<?= $plan['annual'] ?></span>
                    </span>
                    <span class="price-period"><?= tr('per_month') ?></span>
                </div>

                <ul class="price-features">
                    <?php foreach ($plan['features'] as $f): ?>
                        <li class="<?= $f[2] ? '' : 'disabled' ?>">
                            <?php if ($f[2]): ?>
                                <span class="check">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6 9 17l-5-5"/></svg>
                                </span>
                            <?php else: ?>
                                <span class="dash">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 12h14"/></svg>
                                </span>
                            <?php endif; ?>
                            <span><?= tr($f[0]) ?><?= $f[1] ? ' — <strong>' . $f[1] . '</strong>' : '' ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <a href="contact.php" class="btn <?= $plan['popular'] ? 'btn-primary' : 'btn-ghost' ?> btn-block">
                    <?= tr('cta_choose_plan') ?>
                </a>
            </div>
            <?php endforeach; ?>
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

<?php include __DIR__ . '/includes/footer.php'; ?>
