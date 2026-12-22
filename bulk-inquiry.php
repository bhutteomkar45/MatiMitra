<?php
/**
 * MatiMitra Bulk / FPO / Cooperative Product Inquiry Page
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/data/catalog.php';

$products = get_products();
$prefillSlug = trim((string) ($_GET['product'] ?? ''));
$prefillProduct = $prefillSlug !== '' ? get_product_by_slug($prefillSlug) : null;

$errors = [];
$form = [
    'name' => '',
    'organization' => '',
    'phone' => '',
    'email' => '',
    'product_name' => $prefillProduct ? $prefillProduct['name'] : '',
    'quantity' => '',
    'city' => '',
    'state' => 'Maharashtra',
    'timeline' => 'Within 15 days',
    'notes' => '',
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!verify_csrf()) {
        $errors['csrf'] = 'Security token expired. Please try again.';
    } else {
        foreach ($form as $k => $v) {
            $form[$k] = trim((string) ($_POST[$k] ?? $v));
        }
        if (mb_strlen($form['name']) < 2) {
            $errors['name'] = 'Please enter a contact person name.';
        }
        $cleanPhone = (string) preg_replace('/\D+/', '', $form['phone']);
        if (!preg_match('/^[6-9]\d{9}$/', $cleanPhone)) {
            $errors['phone'] = 'Enter a valid 10-digit Indian mobile number.';
        } else {
            $form['phone'] = $cleanPhone;
        }
        if ($form['email'] !== '' && !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address or leave it blank.';
        }
        if ($form['product_name'] === '') {
            $errors['product_name'] = 'Select or specify the required agricultural product(s).';
        }
        if ($form['quantity'] === '') {
            $errors['quantity'] = 'Specify approximate required quantity (e.g., 50 sacks / 200 litres).';
        }
        if ($form['city'] === '') {
            $errors['city'] = 'Enter your delivery town/city.';
        }
        if (!in_array($form['state'], indian_states(), true)) {
            $errors['state'] = 'Select a valid state.';
        }

        if (empty($errors)) {
            $inqId = 'BLK-' . date('Ymd') . '-' . random_int(100, 999);
            array_unshift($_SESSION['bulk_inquiries'], [
                'id' => $inqId,
                'date' => date('Y-m-d'),
                'name' => $form['name'],
                'organization' => $form['organization'],
                'phone' => $form['phone'],
                'email' => $form['email'],
                'product_name' => $form['product_name'],
                'quantity' => $form['quantity'],
                'city' => $form['city'],
                'state' => $form['state'],
                'timeline' => $form['timeline'],
                'notes' => $form['notes'],
                'status' => 'New',
            ]);
            set_flash('success', 'Bulk inquiry ' . $inqId . ' recorded in your demo session! It also appears in the Admin Panel → Bulk Inquiries view.');
            redirect_to(base_url('bulk-inquiry.php'));
        }
    }
}

$history = $_SESSION['bulk_inquiries'] ?? [];
$pageTitle = 'Bulk & Cooperative Product Inquiry';
require __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="<?= e(base_url('index.php')) ?>" class="text-mm-primary text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Bulk Product Inquiry</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="mm-promo-banner mb-4" style="min-height: 220px;">
                <img src="<?= e(asset_url('images/banners/promo-bulk.jpg')) ?>" alt="Wholesale agri warehouse" class="mm-promo-banner-img">
                <div class="mm-promo-overlay-green"></div>
                <div class="mm-promo-content">
                    <span class="badge bg-warning text-dark fw-bold rounded-pill mb-2">FPO · Dealers · Estates</span>
                    <h1 class="h3 fw-bold mb-2">Bulk Agricultural Procurement</h1>
                    <p class="small text-white-50 mb-0">Request seasonal volume estimates for fertilizers, organic compost sacks, hybrid seeds, and sprayers.</p>
                </div>
            </div>

            <div class="mm-surface-card p-4 small d-grid gap-3">
                <div class="d-flex gap-3">
                    <span class="mm-trust-icon" style="width:40px;height:40px;font-size:1.1rem;"><i class="bi bi-building-check"></i></span>
                    <div><strong class="text-mm-deep d-block">Cooperative &amp; FPO Ready</strong><span class="text-muted">Submit organisation name, approximate tonnage/packs, and delivery window.</span></div>
                </div>
                <div class="d-flex gap-3">
                    <span class="mm-trust-icon" style="width:40px;height:40px;font-size:1.1rem;"><i class="bi bi-truck"></i></span>
                    <div><strong class="text-mm-deep d-block">Regional Hub Coordination</strong><span class="text-muted">Share town and state so suppliers can plan freight (illustrative workflow).</span></div>
                </div>
                <div class="d-flex gap-3">
                    <span class="mm-trust-icon" style="width:40px;height:40px;font-size:1.1rem;"><i class="bi bi-info-circle"></i></span>
                    <div><strong class="text-mm-deep d-block">Session Demo Storage</strong><span class="text-muted">Submitted inquiries are saved inside your PHP session and visible in the mock Admin Panel.</span></div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="mm-surface-card p-4">
                <h2 class="h5 fw-bold text-mm-deep mb-3">Request a Bulk Estimate</h2>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger small border-0">Please check the highlighted fields below and resubmit.</div>
                <?php endif; ?>

                <form method="post" action="<?= e(base_url('bulk-inquiry.php')) ?>" novalidate>
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="inq_name" class="form-label small fw-semibold">Contact Name <span class="text-danger">*</span></label>
                            <input type="text" id="inq_name" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= e($form['name']) ?>" required>
                            <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label for="inq_org" class="form-label small fw-semibold">Farm / FPO / Dealer Name</label>
                            <input type="text" id="inq_org" name="organization" class="form-control" value="<?= e($form['organization']) ?>" placeholder="Optional">
                        </div>
                        <div class="col-md-6">
                            <label for="inq_phone" class="form-label small fw-semibold">Mobile Number <span class="text-danger">*</span></label>
                            <input type="tel" id="inq_phone" name="phone" maxlength="10" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" value="<?= e($form['phone']) ?>" required placeholder="98XXXXXXXX">
                            <?php if (isset($errors['phone'])): ?><div class="invalid-feedback"><?= e($errors['phone']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label for="inq_email" class="form-label small fw-semibold">Email (Optional)</label>
                            <input type="email" id="inq_email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= e($form['email']) ?>">
                            <?php if (isset($errors['email'])): ?><div class="invalid-feedback"><?= e($errors['email']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-7">
                            <label for="inq_product" class="form-label small fw-semibold">Product of Interest <span class="text-danger">*</span></label>
                            <input list="catalogProductList" id="inq_product" name="product_name" class="form-control <?= isset($errors['product_name']) ? 'is-invalid' : '' ?>" value="<?= e($form['product_name']) ?>" placeholder="Choose or type product name" required>
                            <datalist id="catalogProductList">
                                <?php foreach ($products as $p): ?>
                                    <option value="<?= e($p['name']) ?>"></option>
                                <?php endforeach; ?>
                            </datalist>
                            <?php if (isset($errors['product_name'])): ?><div class="invalid-feedback"><?= e($errors['product_name']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-5">
                            <label for="inq_qty" class="form-label small fw-semibold">Estimated Quantity <span class="text-danger">*</span></label>
                            <input type="text" id="inq_qty" name="quantity" class="form-control <?= isset($errors['quantity']) ? 'is-invalid' : '' ?>" value="<?= e($form['quantity']) ?>" placeholder="e.g. 50 sacks (25 kg)" required>
                            <?php if (isset($errors['quantity'])): ?><div class="invalid-feedback"><?= e($errors['quantity']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label for="inq_city" class="form-label small fw-semibold">City / Town <span class="text-danger">*</span></label>
                            <input type="text" id="inq_city" name="city" class="form-control <?= isset($errors['city']) ? 'is-invalid' : '' ?>" value="<?= e($form['city']) ?>" required>
                            <?php if (isset($errors['city'])): ?><div class="invalid-feedback"><?= e($errors['city']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label for="inq_state" class="form-label small fw-semibold">State <span class="text-danger">*</span></label>
                            <select id="inq_state" name="state" class="form-select <?= isset($errors['state']) ? 'is-invalid' : '' ?>">
                                <?php foreach (indian_states() as $st): ?>
                                    <option value="<?= e($st) ?>" <?= $form['state'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="inq_timeline" class="form-label small fw-semibold">Delivery Timeline</label>
                            <select id="inq_timeline" name="timeline" class="form-select">
                                <?php foreach (['Immediate', 'Within 15 days', 'Next Month', 'Seasonal Planning'] as $tl): ?>
                                    <option value="<?= e($tl) ?>" <?= $form['timeline'] === $tl ? 'selected' : '' ?>><?= e($tl) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="inq_notes" class="form-label small fw-semibold">Additional Requirements</label>
                            <textarea id="inq_notes" name="notes" rows="3" class="form-control" placeholder="Preferred pack sizes, multiple SKUs, or GST billing notes (demo only)"><?= e($form['notes']) ?></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-mm-primary px-4 fw-semibold">
                                <i class="bi bi-send-check me-1"></i>Submit Bulk Inquiry
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <?php if (!empty($history)): ?>
                <div class="mm-surface-card p-4 mt-4">
                    <h3 class="h6 fw-bold text-mm-deep mb-3">Your Submitted Inquiries (Current Session)</h3>
                    <div class="table-responsive">
                        <table class="table table-sm small align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($history as $row): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= e($row['id']) ?></td>
                                        <td><?= e($row['product_name']) ?></td>
                                        <td><?= e($row['quantity']) ?></td>
                                        <td><?= e($row['city'] . ', ' . $row['state']) ?></td>
                                        <td><span class="badge bg-info-subtle text-info-emphasis border border-info-subtle"><?= e($row['status']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
