<?php
$pageTitle = 'Privacy Policy — Cloudsales OÜ';
require_once __DIR__ . '/includes/config.php';
include __DIR__ . '/includes/header.php';
?>

<section class="section" style="padding-top: 5rem;">
    <div class="container">
        <article class="legal reveal">
            <h1><?= tr('privacy_title') ?></h1>
            <span class="legal-updated"><?= tr('privacy_updated') ?></span>

            <p class="legal-intro"><?= tr('privacy_intro') ?></p>

            <h2><?= tr('privacy_s1_title') ?></h2>
            <p><?= tr('privacy_s1_body') ?></p>

            <h2><?= tr('privacy_s2_title') ?></h2>
            <p><?= tr('privacy_s2_body') ?></p>

            <h2><?= tr('privacy_s3_title') ?></h2>
            <p><?= tr('privacy_s3_body') ?></p>

            <h2><?= tr('privacy_s4_title') ?></h2>
            <p><?= tr('privacy_s4_body') ?></p>

            <h2><?= tr('privacy_s5_title') ?></h2>
            <p><?= tr('privacy_s5_body') ?></p>
        </article>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
