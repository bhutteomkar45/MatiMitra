<?php
/**
 * MatiMitra Customer Order Management Page
 * Displays orders placed in the current PHP session plus clearly labelled illustrative mock samples.
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/data/admin_mock.php';

$pageTitle = 'My Orders';
$sessionOrders = $_SESSION['orders'] ?? [];
$sampleOrders = array_slice(mock_historical_orders(), 0, 2);

require __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="<?= e(base_url('index.php')) ?>" class="text-mm-primary text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">My Orders</li>
        </ol>
    </nav>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold text-mm-deep mb-1"><i class="bi bi-box-seam me-2 text-mm-primary"></i>Order Management</h1>
            <p class="small text-muted mb-0">Track demo orders placed in your current browser session alongside clearly marked sample history cards.</p>
        </div>
        <a href="<?= e(base_url('products.php')) ?>" class="btn btn-mm-primary btn-sm rounded-pill px-4 fw-semibold">Shop Products</a>
    </div>

    <!-- Current Session Orders -->
    <section class="mb-5">
        <h2 class="h5 fw-bold text-mm-deep mb-3">Orders Placed in This Session (<?= count($sessionOrders) ?>)</h2>
        <?php if (empty($sessionOrders)): ?>
            <div class="mm-surface-card p-4 text-center">
                <p class="text-muted mb-3">You have not placed a checkout order in this PHP session yet.</p>
                <a href="<?= e(base_url('products.php')) ?>" class="btn btn-outline-success btn-sm rounded-pill px-4">Add Products to Cart</a>
            </div>
        <?php else: ?>
            <div class="d-grid gap-3">
                <?php foreach ($sessionOrders as $ord): ?>
                    <div class="mm-surface-card p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 pb-3 border-bottom mb-3">
                            <div>
                                <span class="badge bg-success text-white rounded-pill me-2">Current Session</span>
                                <strong class="text-mm-deep"><?= e($ord['id']) ?></strong>
                                <div class="small text-muted">Placed <?= e($ord['created_at']) ?> &middot; <?= e($ord['payment_label']) ?></div>
                            </div>
                            <div class="text-md-end">
                                <span class="badge <?= e(admin_status_badge_class($ord['status'])) ?>"><?= e($ord['status']) ?></span>
                                <div class="h5 fw-bold text-mm-deep mb-0 mt-1"><?= e(format_inr($ord['totals']['grand_total'])) ?></div>
                            </div>
                        </div>

                        <div class="row g-3 small mb-3">
                            <div class="col-md-7">
                                <div class="fw-bold text-muted text-uppercase mb-1" style="font-size:0.7rem;">Items (<?= (int) $ord['totals']['total_qty'] ?>)</div>
                                <ul class="list-unstyled mb-0 d-grid gap-1">
                                    <?php foreach ($ord['items'] as $it): ?>
                                        <li>&bull; <strong><?= e($it['name']) ?></strong> (<?= e($it['variant_label']) ?>) &times; <?= (int) $it['qty'] ?> &mdash; <?= e(format_inr($it['line_total'])) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="col-md-5">
                                <div class="fw-bold text-muted text-uppercase mb-1" style="font-size:0.7rem;">Delivery Destination</div>
                                <div><?= e($ord['customer']['full_name']) ?> &middot; <?= e($ord['customer']['phone']) ?></div>
                                <div class="text-muted"><?= e($ord['address']['city']) ?>, <?= e($ord['address']['district']) ?>, <?= e($ord['address']['state']) ?> &ndash; <?= e($ord['address']['pincode']) ?></div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?= e(base_url('order-success.php?id=' . urlencode($ord['id']))) ?>" class="btn btn-sm btn-outline-success rounded-pill px-3">
                                <i class="bi bi-receipt me-1"></i>View / Print Receipt
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Clearly Labelled Illustrative Sample Orders -->
    <section>
        <div class="d-flex align-items-center gap-2 mb-3">
            <h2 class="h5 fw-bold text-mm-deep mb-0">Illustrative Sample Orders</h2>
            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Mock Preview</span>
        </div>
        <div class="row g-3">
            <?php foreach ($sampleOrders as $s): ?>
                <div class="col-md-6">
                    <div class="mm-surface-card p-4 h-100 opacity-90">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <div class="fw-bold text-mm-deep"><?= e($s['id']) ?></div>
                                <div class="small text-muted"><?= e($s['date']) ?> &middot; <?= e($s['city']) ?>, <?= e($s['state']) ?></div>
                            </div>
                            <span class="badge <?= e(admin_status_badge_class($s['status'])) ?>"><?= e($s['status']) ?></span>
                        </div>
                        <ul class="list-unstyled small text-muted mb-3">
                            <?php foreach ($s['items'] as $it): ?>
                                <li>&bull; <?= e($it['name']) ?> (<?= e($it['variant']) ?>) &times; <?= (int) $it['qty'] ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="d-flex justify-content-between align-items-center border-top pt-2 small">
                            <span class="text-muted"><?= e($s['payment_method']) ?></span>
                            <strong class="text-mm-deep fs-6"><?= e(format_inr($s['total'])) ?></strong>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
