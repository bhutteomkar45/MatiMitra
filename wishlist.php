<?php
/**
 * MatiMitra Saved Wishlist Page (Session-based)
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/wishlist_helpers.php';

$pageTitle = 'My Wishlist';
$items = wishlist_products();
require __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="<?= e(base_url('index.php')) ?>" class="text-mm-primary text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Wishlist</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold text-mm-deep mb-0"><i class="bi bi-heart-fill text-danger me-2"></i>Saved Wishlist <span class="fs-6 fw-normal text-muted">(<?= count($items) ?>)</span></h1>
        <a href="<?= e(base_url('products.php')) ?>" class="btn btn-outline-success btn-sm rounded-pill px-3">Explore More</a>
    </div>

    <?php if (empty($items)): ?>
        <div class="mm-surface-card p-5 text-center">
            <i class="bi bi-heart display-3 text-muted mb-3 d-block"></i>
            <h2 class="h4 fw-bold text-mm-deep mb-2">No saved products yet</h2>
            <p class="text-muted mb-4">Tap the heart icon on any fertilizer, seed, or tool to compare and save it for later in this session.</p>
            <a href="<?= e(base_url('products.php')) ?>" class="btn btn-mm-primary rounded-pill px-4 fw-semibold">Browse Products</a>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($items as $p):
                $v = $p['variants'][0];
                $url = base_url('product.php?slug=' . urlencode($p['slug']));
                ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="mm-product-card h-100 d-flex flex-column">
                        <div class="mm-product-thumb-wrap">
                            <a href="<?= e($url) ?>" class="mm-product-thumb-link">
                                <img src="<?= e(product_image_url($p['slug'])) ?>" alt="<?= e($p['name']) ?>" class="mm-product-thumb">
                            </a>
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="mm-product-brand mb-1"><?= e($p['brand']) ?></div>
                            <h2 class="mm-product-title mb-2"><a href="<?= e($url) ?>" class="text-decoration-none text-dark"><?= e($p['name']) ?></a></h2>
                            <div class="d-flex align-items-baseline gap-2 mb-3 mt-auto">
                                <span class="mm-price"><?= e(format_inr($v['price'])) ?></span>
                                <span class="mm-pack-pill"><?= e($v['label']) ?></span>
                            </div>
                            <div class="d-grid gap-2">
                                <form action="<?= e(base_url('wishlist_action.php')) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="move_to_cart">
                                    <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                    <button type="submit" class="btn btn-mm-primary btn-sm w-100 fw-semibold" <?= (int) $v['stock'] <= 0 ? 'disabled' : '' ?>>
                                        <i class="bi bi-cart-plus me-1"></i>Move to Cart
                                    </button>
                                </form>
                                <form action="<?= e(base_url('wishlist_action.php')) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                        <i class="bi bi-trash3 me-1"></i>Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
