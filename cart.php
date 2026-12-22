<?php
/**
 * MatiMitra Session-Based Shopping Cart Page
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/cart_helpers.php';

$pageTitle = 'Shopping Cart';
$summary = cart_summary();
$coupons = available_coupons();
$recommended = array_slice(get_popular_products(4), 0, 4);

require __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
    <!-- Checkout Steps -->
    <div class="mm-checkout-steps mb-4">
        <div class="mm-step active"><span class="mm-step-num">1</span>Cart</div>
        <div class="mm-step-line"></div>
        <div class="mm-step"><span class="mm-step-num">2</span>Checkout</div>
        <div class="mm-step-line"></div>
        <div class="mm-step"><span class="mm-step-num">3</span>Confirmation</div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 fw-bold text-mm-deep mb-0">
            <i class="bi bi-cart3 me-2 text-mm-primary"></i>Your Shopping Cart
            <?php if ($summary['total_qty'] > 0): ?>
                <span class="fs-6 fw-normal text-muted">(<?= $summary['total_qty'] ?> <?= $summary['total_qty'] === 1 ? 'item' : 'items' ?>)</span>
            <?php endif; ?>
        </h1>
        <?php if (!empty($summary['items'])): ?>
            <form action="<?= e(base_url('cart_action.php')) ?>" method="post" onsubmit="return confirm('Clear all items from your cart?');">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="clear">
                <input type="hidden" name="return_url" value="<?= e(base_url('cart.php')) ?>">
                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                    <i class="bi bi-trash3 me-1"></i>Clear Cart
                </button>
            </form>
        <?php endif; ?>
    </div>

    <?php if (empty($summary['items'])): ?>
        <div class="mm-surface-card p-5 text-center mb-5">
            <i class="bi bi-cart-x display-3 text-muted mb-3 d-block"></i>
            <h2 class="h4 fw-bold text-mm-deep mb-2">Your MatiMitra cart is empty</h2>
            <p class="text-muted mb-4">Explore fertilizers, organic soil conditioners, biofertilizers, seeds, and tools to build your seasonal basket.</p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="<?= e(base_url('products.php')) ?>" class="btn btn-mm-primary rounded-pill px-4 fw-semibold">
                    Browse All Products
                </a>
                <a href="<?= e(base_url('categories.php')) ?>" class="btn btn-outline-success rounded-pill px-4">
                    Explore Categories
                </a>
            </div>
        </div>
    <?php else: ?>
        <!-- Free Shipping Progress Banner -->
        <div class="mm-surface-card p-3 mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <div class="small fw-medium">
                <?php if ($summary['free_shipping_remaining'] > 0): ?>
                    <i class="bi bi-truck text-mm-accent me-1"></i>Add <strong><?= e(format_inr($summary['free_shipping_remaining'])) ?></strong> more to unlock <strong>Free Demo Delivery</strong>.
                <?php else: ?>
                    <i class="bi bi-check-circle-fill text-success me-1"></i>Great! Your demo order qualifies for <strong>Free Delivery</strong>.
                <?php endif; ?>
            </div>
            <div class="progress flex-grow-1" style="height: 8px; max-width: 280px;">
                <?php $pct = min(100, (int) round((($summary['subtotal'] - $summary['coupon_discount']) / FREE_SHIPPING_THRESHOLD) * 100)); ?>
                <div class="progress-bar bg-success" role="progressbar" style="width: <?= max(5, $pct) ?>%;" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Cart Items -->
            <div class="col-lg-8">
                <div class="mm-surface-card overflow-hidden">
                    <div class="p-3 border-bottom bg-light d-none d-md-grid small fw-bold text-uppercase text-muted" style="grid-template-columns: 1fr 140px 110px 90px; gap: 1rem;">
                        <div>Product</div>
                        <div class="text-center">Quantity</div>
                        <div class="text-end">Subtotal</div>
                        <div class="text-end">Actions</div>
                    </div>

                    <?php foreach ($summary['items'] as $item): ?>
                        <div class="p-3 border-bottom">
                            <div class="row align-items-center g-3">
                                <div class="col-12 col-md-6">
                                    <div class="d-flex gap-3 align-items-center">
                                        <a href="<?= e(base_url('product.php?slug=' . urlencode($item['slug']))) ?>" class="flex-shrink-0">
                                            <img src="<?= e($item['image']) ?>" alt="<?= e($item['name']) ?>" width="72" height="72" class="rounded-3 border bg-light p-1" style="object-fit:contain;">
                                        </a>
                                        <div class="min-w-0">
                                            <div class="small text-mm-primary fw-semibold"><?= e($item['brand']) ?> &middot; <?= e($item['sku']) ?></div>
                                            <a href="<?= e(base_url('product.php?slug=' . urlencode($item['slug']))) ?>" class="fw-bold text-dark text-decoration-none d-block text-truncate" style="max-width:300px;">
                                                <?= e($item['name']) ?>
                                            </a>
                                            <div class="d-flex flex-wrap align-items-center gap-2 mt-1 small">
                                                <span class="mm-pack-pill"><?= e($item['variant_label']) ?></span>
                                                <span class="fw-semibold text-mm-deep"><?= e(format_inr($item['unit_price'])) ?></span>
                                                <?php if ($item['unit_mrp'] > $item['unit_price']): ?>
                                                    <span class="text-muted text-decoration-line-through"><?= e(format_inr($item['unit_mrp'])) ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <?php if ($item['stock'] <= 8): ?>
                                                <div class="small text-warning fw-medium mt-1"><i class="bi bi-exclamation-circle me-1"></i>Only <?= (int) $item['stock'] ?> in stock</div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6 col-md-3 d-flex justify-content-md-center">
                                    <form action="<?= e(base_url('cart_action.php')) ?>" method="post" class="d-inline-flex align-items-center gap-1">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="key" value="<?= e($item['key']) ?>">
                                        <input type="hidden" name="return_url" value="<?= e(base_url('cart.php')) ?>">
                                        <div class="mm-qty-stepper">
                                            <button type="button" class="js-qty-btn" data-dir="dec" aria-label="Decrease">&minus;</button>
                                            <input type="number" name="qty" value="<?= (int) $item['qty'] ?>" min="1" max="<?= max(1, (int) $item['stock']) ?>" aria-label="Quantity for <?= e($item['name']) ?>" onchange="this.form.submit()">
                                            <button type="button" class="js-qty-btn" data-dir="inc" aria-label="Increase">+</button>
                                        </div>
                                        <button type="submit" class="btn btn-sm btn-outline-success ms-1" title="Update quantity" aria-label="Update quantity">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </button>
                                    </form>
                                </div>

                                <div class="col-4 col-md-2 text-end">
                                    <div class="fw-bold text-mm-deep"><?= e(format_inr($item['line_total'])) ?></div>
                                    <?php if ($item['line_mrp'] > $item['line_total']): ?>
                                        <div class="small text-success">Save <?= e(format_inr($item['line_mrp'] - $item['line_total'])) ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="col-2 col-md-1 d-flex flex-column align-items-end gap-1">
                                    <form action="<?= e(base_url('cart_action.php')) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="key" value="<?= e($item['key']) ?>">
                                        <input type="hidden" name="return_url" value="<?= e(base_url('cart.php')) ?>">
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-1" title="Remove item" aria-label="Remove item">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                    <form action="<?= e(base_url('cart_action.php')) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="save_for_later">
                                        <input type="hidden" name="key" value="<?= e($item['key']) ?>">
                                        <input type="hidden" name="return_url" value="<?= e(base_url('cart.php')) ?>">
                                        <button type="submit" class="btn btn-sm btn-link text-muted p-1" title="Move to wishlist" aria-label="Move to wishlist">
                                            <i class="bi bi-heart"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-3">
                    <a href="<?= e(base_url('products.php')) ?>" class="btn btn-outline-success btn-sm rounded-pill px-3">
                        <i class="bi bi-arrow-left me-1"></i>Continue Shopping
                    </a>
                </div>
            </div>

            <!-- Summary Sidebar -->
            <div class="col-lg-4">
                <div class="mm-surface-card p-4 sticky-top" style="top: 145px;">
                    <h2 class="h5 fw-bold text-mm-deep mb-3">Order Summary</h2>

                    <!-- Coupon Box -->
                    <form action="<?= e(base_url('cart_action.php')) ?>" method="post" class="mb-3">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="apply_coupon">
                        <input type="hidden" name="return_url" value="<?= e(base_url('cart.php')) ?>">
                        <label for="couponInput" class="form-label small fw-semibold text-muted">Have a Demo Coupon?</label>
                        <div class="input-group input-group-sm">
                            <input type="text" id="couponInput" name="coupon_code" class="form-control text-uppercase" placeholder="e.g. KISAN10" value="<?= e($summary['coupon_code']) ?>">
                            <button type="submit" class="btn btn-mm-primary fw-semibold">Apply</button>
                        </div>
                    </form>

                    <?php if ($summary['coupon_code'] !== ''): ?>
                        <div class="d-flex justify-content-between align-items-center bg-mm-mint-soft rounded-2 px-2 py-1 mb-3 small">
                            <span class="text-success fw-semibold"><i class="bi bi-ticket-perforated-fill me-1"></i><?= e($summary['coupon_code']) ?> applied</span>
                            <form action="<?= e(base_url('cart_action.php')) ?>" method="post" class="m-0">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="remove_coupon">
                                <input type="hidden" name="return_url" value="<?= e(base_url('cart.php')) ?>">
                                <button type="submit" class="btn btn-link btn-sm text-danger p-0 text-decoration-none">Remove</button>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="d-flex flex-wrap gap-1 mb-3">
                            <?php foreach ($coupons as $c): ?>
                                <span class="badge bg-light text-dark border fw-normal" title="<?= e($c['label']) ?>"><?= e($c['code']) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <dl class="row small mb-0 gy-2">
                        <dt class="col-7 text-muted fw-normal">Total MRP</dt>
                        <dd class="col-5 text-end text-muted mb-0"><?= e(format_inr($summary['mrp_total'])) ?></dd>

                        <dt class="col-7 text-muted fw-normal">Subtotal (<?= $summary['total_qty'] ?> qty)</dt>
                        <dd class="col-5 text-end fw-semibold mb-0"><?= e(format_inr($summary['subtotal'])) ?></dd>

                        <?php if ($summary['mrp_savings'] > 0): ?>
                            <dt class="col-7 text-success fw-normal">Catalog Savings</dt>
                            <dd class="col-5 text-end text-success fw-semibold mb-0">&minus; <?= e(format_inr($summary['mrp_savings'])) ?></dd>
                        <?php endif; ?>

                        <?php if ($summary['coupon_discount'] > 0): ?>
                            <dt class="col-7 text-success fw-normal">Coupon (<?= e($summary['coupon_code']) ?>)</dt>
                            <dd class="col-5 text-end text-success fw-semibold mb-0">&minus; <?= e(format_inr($summary['coupon_discount'], true)) ?></dd>
                        <?php endif; ?>

                        <dt class="col-7 text-muted fw-normal">Delivery Fee</dt>
                        <dd class="col-5 text-end mb-0">
                            <?= $summary['shipping_fee'] == 0 ? '<span class="text-success fw-semibold">FREE</span>' : e(format_inr($summary['shipping_fee'])) ?>
                        </dd>
                    </dl>

                    <hr>

                    <div class="d-flex justify-content-between align-items-baseline mb-3">
                        <span class="fw-bold text-mm-deep">Total Payable</span>
                        <span class="h4 fw-bold text-mm-deep mb-0"><?= e(format_inr($summary['grand_total'], $summary['coupon_discount'] > 0 && floor($summary['grand_total']) != $summary['grand_total'])) ?></span>
                    </div>

                    <a href="<?= e(base_url('checkout.php')) ?>" class="btn btn-mm-primary btn-lg w-100 fw-semibold mb-2">
                        Proceed to Checkout <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <div class="small text-muted text-center">
                        <i class="bi bi-shield-lock me-1"></i>Session-based demo checkout — no real payment charged.
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Recommended Products -->
    <section class="mt-5">
        <h2 class="h5 fw-bold text-mm-deep mb-3">Growers Also Viewed</h2>
        <div class="row g-3">
            <?php foreach ($recommended as $product): ?>
                <div class="col-6 col-md-3">
                    <?php require __DIR__ . '/includes/product_card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
