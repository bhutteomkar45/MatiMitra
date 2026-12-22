<?php
/**
 * MatiMitra Contact & Support Page (Session-based demo form)
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

$errors = [];
$form = ['name' => '', 'email' => '', 'phone' => '', 'subject' => 'Product Inquiry', 'message' => ''];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!verify_csrf()) {
        $errors['csrf'] = 'Security token expired. Please try again.';
    } else {
        foreach ($form as $k => $v) {
            $form[$k] = trim((string) ($_POST[$k] ?? $v));
        }
        if (mb_strlen($form['name']) < 2) $errors['name'] = 'Enter your name.';
        if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
        if (mb_strlen($form['message']) < 10) $errors['message'] = 'Please enter at least 10 characters in your message.';

        if (empty($errors)) {
            $_SESSION['contact_messages'][] = [
                'id' => 'MSG-' . random_int(1000, 9999),
                'date' => date('Y-m-d H:i'),
                'name' => $form['name'],
                'email' => $form['email'],
                'phone' => $form['phone'],
                'subject' => $form['subject'],
                'message' => $form['message'],
            ];
            set_flash('success', 'Thank you! Your message has been recorded in this demo session (no external email was sent).');
            redirect_to(base_url('contact.php'));
        }
    }
}

$pageTitle = 'Contact Us';
require __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="<?= e(base_url('index.php')) ?>" class="text-mm-primary text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="mm-surface-card p-4 h-100">
                <div class="mm-section-eyebrow">Support Desk</div>
                <h1 class="h3 fw-bold text-mm-deep mb-3">Contact MatiMitra</h1>
                <p class="small text-muted mb-4">Have a question about catalog items, bulk FPO procurement, or order workflows? Reach out via this session-demo support form.</p>

                <div class="d-grid gap-3 small">
                    <div class="d-flex gap-3">
                        <span class="mm-trust-icon" style="width:42px;height:42px;font-size:1.1rem;"><i class="bi bi-envelope"></i></span>
                        <div><div class="fw-bold text-mm-deep">Email (Demo)</div><div class="text-muted"><?= e(SITE_EMAIL) ?></div></div>
                    </div>
                    <div class="d-flex gap-3">
                        <span class="mm-trust-icon" style="width:42px;height:42px;font-size:1.1rem;"><i class="bi bi-telephone"></i></span>
                        <div><div class="fw-bold text-mm-deep">Kisan Support Line (Demo)</div><div class="text-muted"><?= e(SITE_PHONE) ?></div></div>
                    </div>
                    <div class="d-flex gap-3">
                        <span class="mm-trust-icon" style="width:42px;height:42px;font-size:1.1rem;"><i class="bi bi-geo-alt"></i></span>
                        <div><div class="fw-bold text-mm-deep">Marketplace Office (Illustrative)</div><div class="text-muted">Agri Park Road, Pune, Maharashtra 411001</div></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="mm-surface-card p-4">
                <h2 class="h5 fw-bold text-mm-deep mb-3">Send a Message</h2>
                <form method="post" action="<?= e(base_url('contact.php')) ?>" novalidate>
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="c_name" class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" id="c_name" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= e($form['name']) ?>" required>
                            <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label for="c_email" class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" id="c_email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= e($form['email']) ?>" required>
                            <?php if (isset($errors['email'])): ?><div class="invalid-feedback"><?= e($errors['email']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label for="c_phone" class="form-label small fw-semibold">Phone (Optional)</label>
                            <input type="tel" id="c_phone" name="phone" class="form-control" value="<?= e($form['phone']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="c_subject" class="form-label small fw-semibold">Topic</label>
                            <select id="c_subject" name="subject" class="form-select">
                                <?php foreach (['Product Inquiry', 'Bulk / Cooperative Order', 'Order Assistance', 'Seller Partnership', 'General Feedback'] as $sub): ?>
                                    <option value="<?= e($sub) ?>" <?= $form['subject'] === $sub ? 'selected' : '' ?>><?= e($sub) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="c_message" class="form-label small fw-semibold">Message <span class="text-danger">*</span></label>
                            <textarea id="c_message" name="message" rows="4" class="form-control <?= isset($errors['message']) ? 'is-invalid' : '' ?>" required><?= e($form['message']) ?></textarea>
                            <?php if (isset($errors['message'])): ?><div class="invalid-feedback"><?= e($errors['message']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-mm-primary px-4 fw-semibold">Send Message</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
