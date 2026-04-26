<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a href="index.php" class="logo">
                <span class="logo-mark">
                    <svg viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="lg2" x1="0" y1="0" x2="32" y2="32">
                                <stop offset="0%" stop-color="#0EA5E9"/>
                                <stop offset="100%" stop-color="#6366F1"/>
                            </linearGradient>
                        </defs>
                        <path d="M24 20a6 6 0 0 0-1.2-11.88A9 9 0 0 0 6 12.5 5 5 0 0 0 7.5 22H24z" fill="url(#lg2)"/>
                    </svg>
                </span>
                <span class="logo-text">Cloudsales</span>
            </a>
            <p class="footer-tag"><?= tr('footer_tag') ?></p>
            <p class="footer-addr">
                <?= htmlspecialchars($company['address']) ?><br>
                Reg <?= htmlspecialchars($company['reg']) ?> &middot; VAT <?= htmlspecialchars($company['vat']) ?>
            </p>
        </div>

        <div class="footer-col">
            <h4><?= tr('footer_company') ?></h4>
            <ul>
                <li><a href="about.php"><?= tr('nav_about') ?></a></li>
                <li><a href="contact.php"><?= tr('nav_contact') ?></a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4><?= tr('footer_services') ?></h4>
            <ul>
                <li><a href="services.php"><?= tr('service_1_title') ?></a></li>
                <li><a href="services.php"><?= tr('service_4_title') ?></a></li>
                <li><a href="cloud.php"><?= tr('nav_cloud') ?></a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4><?= tr('footer_legal') ?></h4>
            <ul>
                <li><a href="privacy.php"><?= tr('footer_privacy') ?></a></li>
                <li><a href="terms.php"><?= tr('footer_terms') ?></a></li>
            </ul>
        </div>
    </div>

    <div class="container footer-bar">
        <span>&copy; <?= date('Y') ?> <?= htmlspecialchars($company['name']) ?>. <?= tr('footer_rights') ?></span>
        <span><?= tr('nav_contact') ?>: <a href="mailto:<?= $company['email'] ?>"><?= $company['email'] ?></a></span>
    </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
