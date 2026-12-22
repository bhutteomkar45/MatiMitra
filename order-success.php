<?php
/**
 * MatiMitra Session Order Confirmation / Printable Receipt
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

$orderId = trim((string) ($_GET['id'] ?? ''));
$order = null;
foreach ($_SESSION['orders'] ?? [] as $entry) {
    if (($entry['id'] ?? '') === $orderId) {
        $order = $entry;
        break;
    }
}

$pageTitle = $order ? 'Order Confirmed — ' . $order['id'] : 'Order Confirmation';
require __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
    <div class="mm-checkout-steps mb-4 no-print">
        <div class="mm-step done"><span class="mm-step-num"><i class="bi bi-check"></i></span>Cart</div>
        <div class="mm-step-line"></div>
        <div class="mm-step done"><span class="mm-step-num"><i class="bi bi-check"></i></span>Checkout</div>
        <div class="mm-step-line"></div>
        <div class="mm-step active"><span class="mm-step-num">3</span>Confirmation</div>
    </div>

    <?php if (!$order): ?>
        <div class="mm-surface-card p-5 text-center mx-auto" style="max-width:580px;">
            <i class="bi bi-receipt display-4 text-muted mb-3 d-block"></i>
            <h1 class="h4 fw-bold text-mm-deep mb-2">Session Order Not Found</h1>
            <p class="text-muted mb-4">This receipt could not be located in your current PHP session. Place a new demo order or view your session order history.</p>
            <div class="d-flex justify-content-center gap-2">
                <a href="<?= e(base_url('orders.php')) ?>" class="btn btn-mm-primary rounded-pill px-4">View My Orders</a>
                <a href="<?= e(base_url('products.php')) ?>" class="btn btn-outline-success rounded-pill px-4">Continue Shopping</a>
            </div>
        </div>
    <?php else: ?>
        <div class="mm-surface-card p-4 p-md-5 mx-auto" style="max-width:860px;">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success-subtle text-success mb-3" style="width:68px;height:68px;">
                    <i class="bi bi-check-lg display-6"></i>
                </div>
                <h1 class="h3 fw-bold text-mm-deep mb-1">Demo Order Placed Successfully!</h1>
                <p class="text-muted mb-2">Order ID: <strong class="text-mm-deep"><?= e($order['id']) ?></strong> &middot; Placed on <?= e($order['created_at']) ?></p>
                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill">
                    <i class="bi bi-info-circle me-1"></i>Stored in PHP Session Only (No Real Charge / SQL DB)
                </span>
            </div>

            <div class="row g-3 p-3 bg-mm-mint-soft rounded-3 mb-4 small">
                <div class="col-md-4">
                    <div class="text-muted fw-bold text-uppercase mb-1">Customer</div>
                    <div class="fw-bold text-mm-deep"><?= e($order['customer']['full_name']) ?></div>
                    <div><?= e($order['customer']['phone']) ?></div>
                    <?php if (!empty($order['customer']['email'])): ?><div><?= e($order['customer']['email']) ?></div><?php endif; ?>
                    <?php if (!empty($order['customer']['farm_name'])): ?><div class="text-muted"><?= e($order['customer']['farm_name']) ?></div><?php endif; ?>
                </div>
                <div class="col-md-5">
                    <div class="text-muted fw-bold text-uppercase mb-1">Delivery Address</div>
                    <div><?= e($order['address']['address_line']) ?><?= !empty($order['address']['landmark']) ? ', ' . e($order['address']['landmark']) : '' ?></div>
                    <div><?= e($order['address']['city']) ?>, <?= e($order['address']['district']) ?></div>
                    <div><?= e($order['address']['state']) ?> &ndash; <?= e($order['address']['pincode']) ?></div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted fw-bold text-uppercase mb-1">Status &amp; Payment</div>
                    <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle mb-1"><?= e($order['status']) ?></span>
                    <div class="text-dark fw-medium"><?= e($order['payment_label']) ?></div>
                </div>
            </div>

            <h2 class="h6 fw-bold text-mm-deep mb-2">Order Items</h2>
            <div class="table-responsive mb-3">
                <table class="table table-sm align-middle small">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Pack Size</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Unit Price</th>
                            <th class="text-end">Line Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['items'] as $item): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($item['name']) ?><div class="text-muted fw-normal" style="font-size:0.72rem;"><?= e($item['brand']) ?> &middot; <?= e($item['sku']) ?></div></td>
                                <td><?= e($item['variant_label']) ?></td>
                                <td class="text-center"><?= (int) $item['qty'] ?></td>
                                <td class="text-end"><?= e(format_inr($item['unit_price'])) ?></td>
                                <td class="text-end fw-semibold"><?= e(format_inr($item['line_total'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end">
                <div class="col-md-5">
                    <dl class="row small gy-1 mb-0">
                        <dt class="col-7 text-muted fw-normal">Subtotal</dt>
                        <dd class="col-5 text-end mb-0"><?= e(format_inr($order['totals']['subtotal'])) ?></dd>
                        <?php if ($order['totals']['coupon_discount'] > 0): ?>
                            <dt class="col-7 text-success fw-normal">Coupon (<?= e($order['totals']['coupon_code']) ?>)</dt>
                            <dd class="col-5 text-end text-success mb-0">&minus; <?= e(format_inr($order['totals']['coupon_discount'], true)) ?></dd>
                        <?php endif; ?>
                        <dt class="col-7 text-muted fw-normal">Delivery</dt>
                        <dd class="col-5 text-end mb-0"><?= $order['totals']['shipping_fee'] == 0 ? 'FREE' : e(format_inr($order['totals']['shipping_fee'])) ?></dd>
                        <dt class="col-7 fw-bold text-mm-deep border-top pt-2 mt-1">Total Payable</dt>
                        <dd class="col-5 text-end fw-bold text-mm-deep border-top pt-2 mt-1 mb-0 fs-6"><?= e(format_inr($order['totals']['grand_total'])) ?></dd>
                    </dl>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-center gap-2 mt-4 pt-3 border-top no-print">
                <button type="button" class="btn btn-outline-success rounded-pill px-4" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i>Print Receipt
                </button>
                <a href="<?= e(base_url('orders.php')) ?>" class="btn btn-mm-primary rounded-pill px-4">
                    View All Orders
                </a>
                <a href="<?= e(base_url('products.php')) ?>" class="btn btn-light border rounded-pill px-4">
                    Continue Shopping
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
