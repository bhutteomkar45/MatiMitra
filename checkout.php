<?php
/**
 * MatiMitra Session-Based Checkout Page
 * NOTE: No real payment gateway or SQL database is connected.
 *       Orders are validated server-side and saved in $_SESSION['orders'].
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/cart_helpers.php';

$summary = cart_summary();
if (empty($summary['items'])) {
    set_flash('info', 'Add at least one product to your cart before proceeding to checkout.');
    redirect_to(base_url('cart.php'));
}

$errors = [];
$form = [
    'full_name' => '',
    'phone' => '',
    'email' => '',
    'farm_name' => '',
    'address_line' => '',
    'landmark' => '',
    'city' => '',
    'district' => '',
    'state' => 'Maharashtra',
    'pincode' => '',
    'notes' => '',
    'payment_method' => 'cod_demo',
];

$paymentOptions = [
    'cod_demo' => ['label' => 'Cash on Delivery (Demo Simulation)', 'desc' => 'Illustrative COD preview — no actual dispatch or cash collection.'],
    'upi_demo' => ['label' => 'UPI / Online Payment (Simulated)', 'desc' => 'Simulates UPI order confirmation locally — no real bank transaction.'],
    'bank_demo' => ['label' => 'Cooperative / Bank Transfer (Simulated)', 'desc' => 'Mock payment option for FPO/dealer workflow evaluation.'],
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!verify_csrf()) {
        $errors['csrf'] = 'Security token expired. Please submit the form again.';
    } else {
        foreach ($form as $key => $default) {
            $form[$key] = trim((string) ($_POST[$key] ?? $default));
        }

        if (mb_strlen($form['full_name']) < 2) {
            $errors['full_name'] = 'Please enter the recipient full name.';
        }
        $cleanPhone = (string) preg_replace('/\D+/', '', $form['phone']);
        if (!preg_match('/^[6-9]\d{9}$/', $cleanPhone)) {
            $errors['phone'] = 'Enter a valid 10-digit Indian mobile number starting with 6–9.';
        } else {
            $form['phone'] = $cleanPhone;
        }
        if ($form['email'] !== '' && !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address or leave it blank.';
        }
        if (mb_strlen($form['address_line']) < 6) {
            $errors['address_line'] = 'Please enter a complete street / village / house address.';
        }
        if (mb_strlen($form['city']) < 2) {
            $errors['city'] = 'Please enter your village, town, or city.';
        }
        if (mb_strlen($form['district']) < 2) {
            $errors['district'] = 'Please enter your district.';
        }
        if (!in_array($form['state'], indian_states(), true)) {
            $errors['state'] = 'Please select a valid Indian state or UT.';
        }
        if (!preg_match('/^[1-9]\d{5}$/', $form['pincode'])) {
            $errors['pincode'] = 'Enter a valid 6-digit PIN code.';
        }
        if (!isset($paymentOptions[$form['payment_method']])) {
            $errors['payment_method'] = 'Please choose a valid demo payment option.';
        }

        if (empty($errors)) {
            // Recompute authoritative totals right before placing session order
            $finalSummary = cart_summary();
            if (empty($finalSummary['items'])) {
                set_flash('warning', 'Your cart became empty. Please add items again.');
                redirect_to(base_url('cart.php'));
            }

            try {
                $rand = strtoupper(bin2hex(random_bytes(2)));
            } catch (Throwable) {
                $rand = (string) random_int(1000, 9999);
            }
            $orderId = 'MM-' . date('Ymd') . '-' . $rand;

            $orderRecord = [
                'id' => $orderId,
                'created_at' => date('Y-m-d H:i'),
                'status' => 'Confirmed (Session)',
                'payment_method' => $form['payment_method'],
                'payment_label' => $paymentOptions[$form['payment_method']]['label'],
                'customer' => [
                    'full_name' => $form['full_name'],
                    'phone' => $form['phone'],
                    'email' => $form['email'],
                    'farm_name' => $form['farm_name'],
                ],
                'address' => [
                    'address_line' => $form['address_line'],
                    'landmark' => $form['landmark'],
                    'city' => $form['city'],
                    'district' => $form['district'],
                    'state' => $form['state'],
                    'pincode' => $form['pincode'],
                    'notes' => $form['notes'],
                ],
                'items' => $finalSummary['items'],
                'totals' => [
                    'total_qty' => $finalSummary['total_qty'],
                    'mrp_total' => $finalSummary['mrp_total'],
                    'subtotal' => $finalSummary['subtotal'],
                    'mrp_savings' => $finalSummary['mrp_savings'],
                    'coupon_code' => $finalSummary['coupon_code'],
                    'coupon_discount' => $finalSummary['coupon_discount'],
                    'shipping_fee' => $finalSummary['shipping_fee'],
                    'grand_total' => $finalSummary['grand_total'],
                ],
            ];

            array_unshift($_SESSION['orders'], $orderRecord);
            cart_clear();

            redirect_to(base_url('order-success.php?id=' . urlencode($orderId)));
        }
    }
}

$pageTitle = 'Checkout';
require __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
    <div class="mm-checkout-steps mb-4">
        <div class="mm-step done"><span class="mm-step-num"><i class="bi bi-check"></i></span><a href="<?= e(base_url('cart.php')) ?>" class="text-decoration-none text-mm-deep">Cart</a></div>
        <div class="mm-step-line"></div>
        <div class="mm-step active"><span class="mm-step-num">2</span>Checkout</div>
        <div class="mm-step-line"></div>
        <div class="mm-step"><span class="mm-step-num">3</span>Confirmation</div>
    </div>

    <div class="alert alert-warning border-0 shadow-sm d-flex gap-2 align-items-start mb-4 small">
        <i class="bi bi-info-circle-fill fs-5 text-warning"></i>
        <div>
            <strong>Session Demo Checkout:</strong> This form validates your details and stores the order in your active PHP session only. No real payment gateway, external charge, or persistent SQL database is connected.
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger border-0 shadow-sm small">
            <strong>Please review the highlighted fields below:</strong>
            <ul class="mb-0 mt-1">
                <?php foreach ($errors as $msg): ?>
                    <li><?= e($msg) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e(base_url('checkout.php')) ?>" novalidate>
        <?= csrf_field() ?>
        <div class="row g-4">
            <!-- Customer & Address Form -->
            <div class="col-lg-8">
                <!-- Step A: Customer Details -->
                <div class="mm-surface-card p-4 mb-4">
                    <h1 class="h5 fw-bold text-mm-deep mb-3"><i class="bi bi-person-vcard me-2 text-mm-primary"></i>1. Customer Details</h1>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="full_name" class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" id="full_name" name="full_name" class="form-control <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>" value="<?= e($form['full_name']) ?>" required placeholder="e.g. Rajesh Patil">
                            <?php if (isset($errors['full_name'])): ?><div class="invalid-feedback"><?= e($errors['full_name']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label small fw-semibold">Mobile Number (10-digit) <span class="text-danger">*</span></label>
                            <input type="tel" id="phone" name="phone" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" value="<?= e($form['phone']) ?>" required maxlength="10" placeholder="98XXXXXXXX">
                            <?php if (isset($errors['phone'])): ?><div class="invalid-feedback"><?= e($errors['phone']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label small fw-semibold">Email Address <span class="text-muted fw-normal">(Optional)</span></label>
                            <input type="email" id="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= e($form['email']) ?>" placeholder="name@example.com">
                            <?php if (isset($errors['email'])): ?><div class="invalid-feedback"><?= e($errors['email']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label for="farm_name" class="form-label small fw-semibold">Farm / FPO / Business Name <span class="text-muted fw-normal">(Optional)</span></label>
                            <input type="text" id="farm_name" name="farm_name" class="form-control" value="<?= e($form['farm_name']) ?>" placeholder="e.g. Green Acre Farms">
                        </div>
                    </div>
                </div>

                <!-- Step B: Delivery Address -->
                <div class="mm-surface-card p-4 mb-4">
                    <h2 class="h5 fw-bold text-mm-deep mb-3"><i class="bi bi-geo-alt me-2 text-mm-primary"></i>2. Delivery Address</h2>
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="address_line" class="form-label small fw-semibold">Address Line (House / Plot / Road) <span class="text-danger">*</span></label>
                            <input type="text" id="address_line" name="address_line" class="form-control <?= isset($errors['address_line']) ? 'is-invalid' : '' ?>" value="<?= e($form['address_line']) ?>" required placeholder="Plot No., Street, Gram Panchayat">
                            <?php if (isset($errors['address_line'])): ?><div class="invalid-feedback"><?= e($errors['address_line']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label for="landmark" class="form-label small fw-semibold">Landmark <span class="text-muted fw-normal">(Optional)</span></label>
                            <input type="text" id="landmark" name="landmark" class="form-control" value="<?= e($form['landmark']) ?>" placeholder="Near Cooperative Society / Temple">
                        </div>
                        <div class="col-md-6">
                            <label for="city" class="form-label small fw-semibold">Village / Town / City <span class="text-danger">*</span></label>
                            <input type="text" id="city" name="city" class="form-control <?= isset($errors['city']) ? 'is-invalid' : '' ?>" value="<?= e($form['city']) ?>" required>
                            <?php if (isset($errors['city'])): ?><div class="invalid-feedback"><?= e($errors['city']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label for="district" class="form-label small fw-semibold">District <span class="text-danger">*</span></label>
                            <input type="text" id="district" name="district" class="form-control <?= isset($errors['district']) ? 'is-invalid' : '' ?>" value="<?= e($form['district']) ?>" required>
                            <?php if (isset($errors['district'])): ?><div class="invalid-feedback"><?= e($errors['district']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label for="state" class="form-label small fw-semibold">State / UT <span class="text-danger">*</span></label>
                            <select id="state" name="state" class="form-select <?= isset($errors['state']) ? 'is-invalid' : '' ?>" required>
                                <?php foreach (indian_states() as $st): ?>
                                    <option value="<?= e($st) ?>" <?= $form['state'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['state'])): ?><div class="invalid-feedback"><?= e($errors['state']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label for="pincode" class="form-label small fw-semibold">PIN Code (6-digit) <span class="text-danger">*</span></label>
                            <input type="text" id="pincode" name="pincode" class="form-control <?= isset($errors['pincode']) ? 'is-invalid' : '' ?>" value="<?= e($form['pincode']) ?>" required maxlength="6" placeholder="411001">
                            <?php if (isset($errors['pincode'])): ?><div class="invalid-feedback"><?= e($errors['pincode']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-12">
                            <label for="notes" class="form-label small fw-semibold">Delivery Instructions <span class="text-muted fw-normal">(Optional)</span></label>
                            <textarea id="notes" name="notes" rows="2" class="form-control" placeholder="Preferred call timing or unloading notes"><?= e($form['notes']) ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Step C: Simulated Payment Method -->
                <div class="mm-surface-card p-4">
                    <h2 class="h5 fw-bold text-mm-deep mb-3"><i class="bi bi-wallet2 me-2 text-mm-primary"></i>3. Payment Option (Simulated Demo)</h2>
                    <div class="d-grid gap-2">
                        <?php foreach ($paymentOptions as $key => $opt): ?>
                            <label class="border rounded-3 p-3 d-flex align-items-start gap-3 cursor-pointer <?= $form['payment_method'] === $key ? 'border-success bg-mm-mint-soft' : '' ?>">
                                <input class="form-check-input mt-1" type="radio" name="payment_method" value="<?= e($key) ?>" <?= $form['payment_method'] === $key ? 'checked' : '' ?>>
                                <div>
                                    <div class="fw-bold small text-mm-deep"><?= e($opt['label']) ?></div>
                                    <div class="small text-muted"><?= e($opt['desc']) ?></div>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Order Summary Sidebar -->
            <div class="col-lg-4">
                <div class="mm-surface-card p-4 sticky-top" style="top: 145px;">
                    <h2 class="h5 fw-bold text-mm-deep mb-3">Order Summary</h2>
                    <div class="d-grid gap-3 mb-3" style="max-height: 300px; overflow-y: auto;">
                        <?php foreach ($summary['items'] as $item): ?>
                            <div class="d-flex gap-2 align-items-center small">
                                <img src="<?= e($item['image']) ?>" alt="" width="44" height="44" class="rounded border bg-light p-1" style="object-fit:contain;">
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-semibold text-truncate"><?= e($item['name']) ?></div>
                                    <div class="text-muted"><?= e($item['variant_label']) ?> &times; <?= (int) $item['qty'] ?></div>
                                </div>
                                <div class="fw-bold text-mm-deep text-nowrap"><?= e(format_inr($item['line_total'])) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <hr>
                    <dl class="row small mb-0 gy-2">
                        <dt class="col-7 text-muted fw-normal">Total Quantity</dt>
                        <dd class="col-5 text-end fw-semibold mb-0"><?= (int) $summary['total_qty'] ?> units</dd>
                        <dt class="col-7 text-muted fw-normal">Subtotal</dt>
                        <dd class="col-5 text-end fw-semibold mb-0"><?= e(format_inr($summary['subtotal'])) ?></dd>
                        <?php if ($summary['coupon_discount'] > 0): ?>
                            <dt class="col-7 text-success fw-normal">Coupon (<?= e($summary['coupon_code']) ?>)</dt>
                            <dd class="col-5 text-end text-success fw-semibold mb-0">&minus; <?= e(format_inr($summary['coupon_discount'], true)) ?></dd>
                        <?php endif; ?>
                        <dt class="col-7 text-muted fw-normal">Delivery</dt>
                        <dd class="col-5 text-end mb-0"><?= $summary['shipping_fee'] == 0 ? '<span class="text-success fw-semibold">FREE</span>' : e(format_inr($summary['shipping_fee'])) ?></dd>
                    </dl>
                    <hr>
                    <div class="d-flex justify-content-between align-items-baseline mb-3">
                        <span class="fw-bold text-mm-deep">Grand Total</span>
                        <span class="h4 fw-bold text-mm-deep mb-0"><?= e(format_inr($summary['grand_total'], $summary['coupon_discount'] > 0 && floor($summary['grand_total']) != $summary['grand_total'])) ?></span>
                    </div>

                    <button type="submit" class="btn btn-mm-primary btn-lg w-100 fw-semibold mb-2">
                        <i class="bi bi-check2-circle me-1"></i>Place Demo Order
                    </button>
                    <a href="<?= e(base_url('cart.php')) ?>" class="btn btn-outline-secondary btn-sm w-100">
                        &larr; Back to Cart
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
