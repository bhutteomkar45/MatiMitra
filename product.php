<?php
/**
 * MatiMitra Product Detail Page
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/data/catalog.php';
require_once __DIR__ . '/includes/wishlist_helpers.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$product = $slug !== '' ? get_product_by_slug($slug) : null;

if (!$product) {
    http_response_code(404);
    $pageTitle = 'Product Not Found';
    require __DIR__ . '/includes/header.php';
    ?>
    <div class="container py-5 text-center">
        <div class="mm-surface-card p-5 mx-auto" style="max-width:560px;">
            <i class="bi bi-exclamation-circle display-4 text-warning mb-3 d-block"></i>
            <h1 class="h3 fw-bold text-mm-deep mb-2">Product Not Found</h1>
            <p class="text-muted mb-4">We could not locate that product in the MatiMitra catalog.</p>
            <a href="<?= e(base_url('products.php')) ?>" class="btn btn-mm-primary rounded-pill px-4">Browse All Products</a>
        </div>
    </div>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$category = get_category($product['category']);
$defaultVariant = $product['variants'][0];
$defaultPrice = (float) $defaultVariant['price'];
$defaultMrp = (float) $defaultVariant['mrp'];
$defaultDiscount = discount_percent($defaultMrp, $defaultPrice);
$defaultStock = (int) $defaultVariant['stock'];
$inWishlist = wishlist_has((int) $product['id']);
$related = get_related_products($product, 4);
$reviews = get_mock_reviews_for_product($product);
$mainImg = product_image_url($product['slug'], 0);
$specImg = product_image_url($product['slug'], 1);

$pageTitle = $product['name'];
$pageDescription = $product['short_desc'];

require __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="<?= e(base_url('index.php')) ?>" class="text-mm-primary text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= e(base_url('products.php')) ?>" class="text-mm-primary text-decoration-none">Products</a></li>
            <?php if ($category): ?>
                <li class="breadcrumb-item"><a href="<?= e(base_url('products.php?category=' . urlencode($category['slug']))) ?>" class="text-mm-primary text-decoration-none"><?= e($category['name']) ?></a></li>
            <?php endif; ?>
            <li class="breadcrumb-item active text-truncate" aria-current="page" style="max-width:260px;"><?= e($product['name']) ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Image Gallery -->
        <div class="col-lg-5">
            <div class="mm-detail-gallery sticky-top" style="top: 145px;">
                <div class="mm-detail-main-img-wrap mb-3" data-bs-toggle="modal" data-bs-target="#galleryZoomModal" title="Click to enlarge">
                    <img id="detailMainImg" src="<?= e($mainImg) ?>" alt="<?= e($product['name']) ?>" class="mm-detail-main-img">
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex gap-2">
                        <button type="button" class="mm-gallery-thumb active js-gallery-thumb" data-src="<?= e($mainImg) ?>" aria-label="Product packaging view">
                            <img src="<?= e($mainImg) ?>" alt="Packaging view">
                        </button>
                        <button type="button" class="mm-gallery-thumb js-gallery-thumb" data-src="<?= e($specImg) ?>" aria-label="Specification sheet view">
                            <img src="<?= e($specImg) ?>" alt="Technical overview card">
                        </button>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" data-bs-toggle="modal" data-bs-target="#galleryZoomModal">
                        <i class="bi bi-zoom-in me-1"></i>Zoom
                    </button>
                </div>
                <div class="small text-muted text-center mt-2">Illustrative local product packaging artwork</div>
            </div>
        </div>

        <!-- Product Purchase Panel -->
        <div class="col-lg-7">
            <div class="mm-surface-card p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= e(base_url('products.php?brand=' . urlencode($product['brand']))) ?>" class="badge bg-mm-mint-soft text-mm-primary border border-success-subtle text-decoration-none px-2 py-1">
                            <?= e($product['brand']) ?>
                        </a>
                        <?php if (!empty($product['badge'])): ?>
                            <span class="badge bg-dark"><?= e($product['badge']) ?></span>
                        <?php endif; ?>
                    </div>
                    <span class="small text-muted">SKU: <strong id="detailSku"><?= e($product['sku'] . '-' . $defaultVariant['sku_suffix']) ?></strong></span>
                </div>

                <h1 class="h3 fw-bold text-mm-deep mb-2"><?= e($product['name']) ?></h1>

                <div class="d-flex flex-wrap align-items-center gap-3 mb-3 pb-3 border-bottom">
                    <div class="d-flex align-items-center gap-1">
                        <?= render_stars((float) $product['rating']) ?>
                        <span class="fw-bold ms-1"><?= e(number_format((float) $product['rating'], 1)) ?></span>
                        <span class="text-muted small">(<?= (int) $product['reviews_count'] ?> illustrative ratings)</span>
                    </div>
                    <?php if ($category): ?>
                        <span class="text-muted small">&middot; Category: <a href="<?= e(base_url('products.php?category=' . urlencode($category['slug']))) ?>" class="text-mm-primary text-decoration-none fw-medium"><?= e($category['name']) ?></a></span>
                    <?php endif; ?>
                </div>

                <!-- Price Block -->
                <div class="d-flex align-items-baseline gap-2 mb-1">
                    <span class="display-6 fw-bold text-mm-deep" id="detailPrice"><?= e(format_inr($defaultPrice)) ?></span>
                    <span class="fs-5 text-muted text-decoration-line-through <?= $defaultDiscount > 0 ? '' : 'd-none' ?>" id="detailMrp"><?= e(format_inr($defaultMrp)) ?></span>
                    <span class="badge bg-danger <?= $defaultDiscount > 0 ? '' : 'd-none' ?>" id="detailSaveBadge"><?= $defaultDiscount ?>% OFF</span>
                </div>
                <div class="small text-muted mb-3">Inclusive of indicative taxes &middot; Demo catalog pricing</div>

                <!-- Stock status -->
                <div id="detailStockText" class="small fw-semibold mb-3 <?= $defaultStock <= 0 ? 'text-danger' : ($defaultStock <= 10 ? 'text-warning' : 'text-success') ?>">
                    <?php if ($defaultStock <= 0): ?>
                        <i class="bi bi-x-circle-fill me-1"></i>Out of Stock for this pack size
                    <?php elseif ($defaultStock <= 10): ?>
                        <i class="bi bi-exclamation-circle-fill me-1"></i>Only <?= $defaultStock ?> units left in demo inventory
                    <?php else: ?>
                        <i class="bi bi-check-circle-fill me-1"></i>In Stock (<?= $defaultStock ?> units available)
                    <?php endif; ?>
                </div>

                <p class="text-secondary mb-3"><?= e($product['short_desc']) ?></p>

                <?php if (!empty($product['is_plant_protection'])): ?>
                    <div class="mm-label-warning-box mb-3 small">
                        <div class="fw-bold text-dark mb-1"><i class="bi bi-shield-exclamation text-warning me-1"></i>Verified Label Policy</div>
                        <?= e(PLANT_PROTECTION_LABEL_NOTICE) ?>
                    </div>
                <?php endif; ?>

                <!-- Pack Size Selector -->
                <div class="mb-4">
                    <div class="small fw-bold text-uppercase text-muted mb-2">Select Pack Size</div>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($product['variants'] as $idx => $v):
                            $vd = discount_percent((float) $v['mrp'], (float) $v['price']);
                            $vStock = (int) $v['stock'];
                            ?>
                            <button
                                type="button"
                                class="mm-variant-btn js-variant-btn <?= $idx === 0 ? 'active' : '' ?> <?= $vStock <= 0 ? 'out-of-stock' : '' ?>"
                                data-variant-id="<?= e($v['id']) ?>"
                                data-price-formatted="<?= e(format_inr($v['price'])) ?>"
                                data-mrp-formatted="<?= e(format_inr($v['mrp'])) ?>"
                                data-discount="<?= $vd ?>"
                                data-stock="<?= $vStock ?>"
                                data-sku="<?= e($product['sku'] . '-' . $v['sku_suffix']) ?>"
                            >
                                <div class="fw-bold small text-mm-deep"><?= e($v['label']) ?></div>
                                <div class="small text-muted">
                                    <?= e(format_inr($v['price'])) ?>
                                    <?= $vStock <= 0 ? ' · Out of stock' : '' ?>
                                </div>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Add to Cart Form -->
                <form action="<?= e(base_url('cart_action.php')) ?>" method="post" class="js-add-to-cart-form mb-3">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <input type="hidden" name="variant_id" id="detailVariantInput" value="<?= e($defaultVariant['id']) ?>">
                    <input type="hidden" name="return_url" value="<?= e($_SERVER['REQUEST_URI'] ?? base_url('product.php?slug=' . urlencode($product['slug']))) ?>">

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <div>
                            <label for="detailQtyInput" class="visually-hidden">Quantity</label>
                            <div class="mm-qty-stepper">
                                <button type="button" class="js-qty-btn" data-dir="dec" aria-label="Decrease quantity">&minus;</button>
                                <input type="number" id="detailQtyInput" name="qty" value="1" min="1" max="<?= max(1, $defaultStock) ?>">
                                <button type="button" class="js-qty-btn" data-dir="inc" aria-label="Increase quantity">+</button>
                            </div>
                        </div>
                        <button type="submit" id="detailAddBtn" class="btn btn-mm-primary btn-lg px-4 fw-semibold flex-grow-1" <?= $defaultStock <= 0 ? 'disabled' : '' ?>>
                            <i class="bi bi-cart-plus me-2"></i>Add to Cart
                        </button>
                        <button type="submit" id="detailBuyNowBtn" class="btn btn-mm-accent btn-lg px-4 fw-semibold" <?= $defaultStock <= 0 ? 'disabled' : '' ?>>
                            Buy Now
                        </button>
                    </div>
                </form>

                <!-- Secondary Actions -->
                <div class="d-flex flex-wrap gap-2 pb-4 border-bottom">
                    <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3 js-wishlist-toggle <?= $inWishlist ? 'is-saved' : '' ?>" data-product-id="<?= (int) $product['id'] ?>">
                        <i class="bi <?= $inWishlist ? 'bi-heart-fill' : 'bi-heart' ?> me-1"></i>
                        <span class="js-wishlist-label"><?= $inWishlist ? 'Saved in Wishlist' : 'Add to Wishlist' ?></span>
                    </button>
                    <a href="<?= e(base_url('bulk-inquiry.php?product=' . urlencode($product['slug']))) ?>" class="btn btn-outline-success btn-sm rounded-pill px-3">
                        <i class="bi bi-boxes me-1"></i>Inquire for Bulk / FPO
                    </a>
                </div>

                <!-- Seller Card & Quick Perks -->
                <div class="row g-3 pt-3">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-mm-mint-soft h-100">
                            <div class="small text-muted fw-semibold text-uppercase mb-1">Sold &amp; Fulfilled By (Demo)</div>
                            <div class="fw-bold text-mm-deep"><?= e($product['seller']['name']) ?></div>
                            <div class="small text-muted mb-1"><i class="bi bi-geo-alt me-1"></i><?= e($product['seller']['location']) ?></div>
                            <div class="d-flex align-items-center gap-2 small">
                                <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle"><?= e($product['seller']['badge']) ?></span>
                                <span><i class="bi bi-star-fill text-warning"></i> <?= e(number_format((float) $product['seller']['rating'], 1)) ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light h-100 small d-grid gap-2">
                            <div><i class="bi bi-truck text-mm-primary me-2"></i>Free shipping above <strong><?= e(format_inr(FREE_SHIPPING_THRESHOLD)) ?></strong></div>
                            <div><i class="bi bi-ticket-perforated text-mm-accent me-2"></i>Apply coupon <strong>KISAN10</strong> at cart</div>
                            <div><i class="bi bi-info-circle text-muted me-2"></i>Checkout runs in PHP session demo mode</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Tabs -->
    <div class="mm-surface-card p-4 mt-4">
        <ul class="nav nav-tabs mb-4" id="productDetailTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-semibold text-mm-deep" id="tab-overview" data-bs-toggle="tab" data-bs-target="#pane-overview" type="button" role="tab">Overview &amp; Highlights</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold text-mm-deep" id="tab-specs" data-bs-toggle="tab" data-bs-target="#pane-specs" type="button" role="tab">Specifications</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold text-mm-deep" id="tab-usage" data-bs-toggle="tab" data-bs-target="#pane-usage" type="button" role="tab">Usage &amp; Label Notice</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold text-mm-deep" id="tab-reviews" data-bs-toggle="tab" data-bs-target="#pane-reviews" type="button" role="tab">Grower Reviews (<?= count($reviews) ?>)</button>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="pane-overview" role="tabpanel">
                <p class="text-secondary"><?= e($product['description']) ?></p>
                <div class="row g-3 mt-1">
                    <div class="col-md-7">
                        <h3 class="h6 fw-bold text-mm-deep mb-2">Key Highlights</h3>
                        <ul class="list-unstyled d-grid gap-2 small mb-0">
                            <?php foreach ($product['highlights'] as $h): ?>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i><?= e($h) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="col-md-5">
                        <h3 class="h6 fw-bold text-mm-deep mb-2">Common Crop Tags</h3>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($product['crop_types'] as $ct): ?>
                                <span class="badge bg-mm-mint-soft text-mm-deep border border-success-subtle fw-medium px-2 py-1"><?= e($ct) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="pane-specs" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle small mb-0" style="max-width:720px;">
                        <tbody>
                            <tr>
                                <th class="bg-light w-40">Brand</th>
                                <td><?= e($product['brand']) ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Base SKU</th>
                                <td><?= e($product['sku']) ?></td>
                            </tr>
                            <?php foreach ($product['specs'] as $label => $value): ?>
                                <tr>
                                    <th class="bg-light"><?= e($label) ?></th>
                                    <td><?= e($value) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="pane-usage" role="tabpanel">
                <div class="<?= !empty($product['is_plant_protection']) ? 'mm-label-warning-box' : 'p-3 rounded-3 bg-mm-mint-soft border border-success-subtle' ?>">
                    <h3 class="h6 fw-bold text-mm-deep mb-2">
                        <i class="bi <?= !empty($product['is_plant_protection']) ? 'bi-shield-exclamation text-warning' : 'bi-info-circle text-mm-primary' ?> me-1"></i>
                        Label &amp; Responsible Use Guidance
                    </h3>
                    <p class="mb-2 small"><?= e($product['usage_note']) ?></p>
                    <p class="mb-0 small text-muted">
                        Store agricultural products in their original sealed containers away from children, food grains, and livestock feed. Always verify batch details, expiry date, and printed instructions on the physical pack before use.
                    </p>
                </div>
            </div>

            <div class="tab-pane fade" id="pane-reviews" role="tabpanel">
                <div class="small text-muted mb-3"><i class="bi bi-info-circle me-1"></i>Sample reviews below are illustrative mock entries for the demo storefront.</div>
                <div class="row g-3">
                    <?php foreach ($reviews as $rev): ?>
                        <div class="col-md-4">
                            <div class="border rounded-3 p-3 h-100 bg-light">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <?= render_stars((float) $rev['rating']) ?>
                                    <span class="text-muted" style="font-size:0.75rem;"><?= e($rev['date']) ?></span>
                                </div>
                                <div class="fw-bold small mb-1"><?= e($rev['title']) ?></div>
                                <p class="small text-secondary mb-2"><?= e($rev['comment']) ?></p>
                                <div class="small fw-semibold text-mm-deep"><?= e($rev['author']) ?></div>
                                <div class="text-muted" style="font-size:0.72rem;"><?= e($rev['crop']) ?> &middot; <?= e($rev['location']) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <section class="mt-5">
        <div class="d-flex justify-content-between align-items-end mb-3">
            <div>
                <div class="mm-section-eyebrow">You May Also Need</div>
                <h2 class="h4 fw-bold text-mm-deep mb-0">Related Products</h2>
            </div>
            <?php if ($category): ?>
                <a href="<?= e(base_url('products.php?category=' . urlencode($category['slug']))) ?>" class="btn btn-sm btn-outline-success rounded-pill">View Category &rarr;</a>
            <?php endif; ?>
        </div>
        <div class="row g-3">
            <?php foreach ($related as $product): ?>
                <div class="col-6 col-md-3">
                    <?php require __DIR__ . '/includes/product_card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<!-- Image Zoom Modal -->
<div class="modal fade" id="galleryZoomModal" tabindex="-1" aria-label="Enlarged product image" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h2 class="h6 modal-title fw-bold text-mm-deep"><?= e($product['name']) ?></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4 bg-light rounded-bottom">
                <img id="galleryModalImg" src="<?= e($mainImg) ?>" alt="<?= e($product['name']) ?>" class="img-fluid" style="max-height:70vh;">
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
