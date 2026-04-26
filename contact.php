<?php
$pageTitle = 'Contact — Cloudsales OÜ';
require_once __DIR__ . '/includes/config.php';

$submitted = false;
$mailError = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = trim($_POST['name']    ?? '');
    $email     = trim($_POST['email']   ?? '');
    $companyIn = trim($_POST['company'] ?? '');
    $size      = trim($_POST['size']    ?? '');
    $stack     = trim($_POST['stack']   ?? '');
    $goals     = trim($_POST['goals']   ?? '');

    if ($name === '')      $errors['name']    = tr('form_required');
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = tr('form_required');
    if ($companyIn === '') $errors['company'] = tr('form_required');
    if ($goals === '')     $errors['goals']   = tr('form_required');

    if (empty($errors)) {
        $to      = $company['email'];
        $subject = 'New cloud assessment request — ' . $companyIn;

        $bodyLines = [
            'Name:    ' . $name,
            'Email:   ' . $email,
            'Company: ' . $companyIn,
            'Size:    ' . $size,
            '',
            'Current stack:',
            $stack !== '' ? $stack : '(not provided)',
            '',
            'Primary goals:',
            $goals,
        ];
        $body = implode("\r\n", $bodyLines);

        $fromAddress = 'no-reply@' . ($_SERVER['SERVER_NAME'] ?? 'cloudsales.services');
        $headers  = 'From: Cloudsales website <' . $fromAddress . ">\r\n";
        $headers .= 'Reply-To: ' . $name . ' <' . $email . ">\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();

        if (@mail($to, $subject, $body, $headers)) {
            $submitted = true;
        } else {
            $mailError = true;
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="hero" style="padding: 5rem 0 3rem;">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <div class="container">
        <div class="hero-inner">
            <span class="eyebrow reveal"><?= tr('nav_contact') ?></span>
            <h1 class="reveal reveal-delay-1"><?= tr('contact_title') ?></h1>
            <p class="subtitle reveal reveal-delay-2"><?= tr('contact_lead') ?></p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-form reveal">
                <?php if ($submitted): ?>
                    <div class="form-success">
                        ✓ <?= tr('form_success') ?>
                    </div>
                <?php elseif ($mailError): ?>
                    <div class="form-success" style="background:#fde2e2;color:#8a1c1c;">
                        ✗ <?= tr('form_mail_error') ?>
                    </div>
                <?php endif; ?>

                <form method="POST" id="contactForm" action="contact.php">
                    <div class="form-row">
                        <div class="form-field">
                            <label for="name"><?= tr('form_name') ?></label>
                            <input type="text" id="name" name="name" required value="<?= $submitted ? '' : htmlspecialchars($_POST['name'] ?? '') ?>">
                        </div>
                        <div class="form-field">
                            <label for="email"><?= tr('form_email') ?></label>
                            <input type="email" id="email" name="email" required value="<?= $submitted ? '' : htmlspecialchars($_POST['email'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-field">
                            <label for="company"><?= tr('form_company') ?></label>
                            <input type="text" id="company" name="company" required value="<?= $submitted ? '' : htmlspecialchars($_POST['company'] ?? '') ?>">
                        </div>
                        <div class="form-field">
                            <label for="size"><?= tr('form_size') ?></label>
                            <select id="size" name="size">
                                <option value="1-10"><?= tr('form_size_1') ?></option>
                                <option value="11-50"><?= tr('form_size_2') ?></option>
                                <option value="51-250"><?= tr('form_size_3') ?></option>
                                <option value="250+"><?= tr('form_size_4') ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="stack"><?= tr('form_stack') ?></label>
                        <textarea id="stack" name="stack" placeholder="<?= tr('form_stack_ph') ?>"><?= $submitted ? '' : htmlspecialchars($_POST['stack'] ?? '') ?></textarea>
                    </div>

                    <div class="form-field">
                        <label for="goals"><?= tr('form_goals') ?></label>
                        <textarea id="goals" name="goals" placeholder="<?= tr('form_goals_ph') ?>" required><?= $submitted ? '' : htmlspecialchars($_POST['goals'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        <?= tr('form_submit') ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </button>
                </form>
            </div>

            <aside class="contact-side reveal reveal-delay-1">
                <h3><?= tr('contact_info_title') ?></h3>

                <div class="side-block">
                    <h4><?= tr('contact_office') ?></h4>
                    <p><?= htmlspecialchars($company['address']) ?></p>
                </div>

                <div class="side-block">
                    <h4>Email</h4>
                    <p><a href="mailto:<?= $company['email'] ?>"><?= $company['email'] ?></a></p>
                </div>

                <div class="side-block">
                    <h4>Phone</h4>
                    <p><a href="tel:<?= str_replace(' ', '', $company['phone']) ?>"><?= $company['phone'] ?></a></p>
                </div>

                <div class="side-block">
                    <h4><?= tr('contact_legal') ?></h4>
                    <p style="font-size: .9rem; color: var(--text-muted);">
                        <?= htmlspecialchars($company['name']) ?><br>
                        Reg <?= htmlspecialchars($company['reg']) ?><br>
                        VAT <?= htmlspecialchars($company['vat']) ?>
                    </p>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
