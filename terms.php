<?php
$pageTitle = 'Terms of Service — Cloudsales OÜ';
require_once __DIR__ . '/includes/config.php';
include __DIR__ . '/includes/header.php';
?>

<section class="section" style="padding-top: 5rem;">
    <div class="container">
        <article class="legal reveal">
            <h1><?= tr('terms_title') ?></h1>
            <span class="legal-updated"><?= tr('terms_updated') ?></span>

            <p class="legal-intro"><?= tr('terms_intro') ?></p>

            <h2><?= tr('terms_s1_title') ?></h2>
            <p><?= tr('terms_s1_body') ?></p>

            <h2><?= tr('terms_s2_title') ?></h2>
            <p><?= tr('terms_s2_body') ?></p>

            <h2><?= tr('terms_s3_title') ?></h2>
            <p><?= tr('terms_s3_body') ?></p>

            <h2><?= tr('terms_s4_title') ?></h2>
            <p><?= tr('terms_s4_body') ?></p>

            <h2><?= tr('terms_s5_title') ?></h2>
            <p><?= tr('terms_s5_body') ?></p>
        </article>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
