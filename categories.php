<?php
/**
 * MatiMitra Product Categories Directory
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/data/catalog.php';

$pageTitle = 'Agricultural Product Categories';
$categories = get_categories();
$catCounts = get_category_counts();

require __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="<?= e(base_url('index.php')) ?>" class="text-mm-primary text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Categories</li>
        </ol>
    </nav>

    <div class="mm-surface-card p-4 mb-4">
        <div class="mm-section-eyebrow">Complete Marketplace Directory</div>
        <h1 class="h2 fw-bold text-mm-deep mb-2">Browse Agricultural Categories</h1>
        <p class="text-muted mb-0">Explore organised inputs from primary fertilizers and organic soil builders to certified-lot seeds, label-guided plant protection, and practical field gear.</p>
    </div>

    <div class="row g-4">
        <?php foreach ($categories as $slug => $cat):
            $catProducts = search_and_filter_products(['category' => $slug]);
            ?>
            <div class="col-md-6 col-xl-4">
                <div class="mm-surface-card p-4 h-100 d-flex flex-column">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <span class="mm-cat-icon m-0" style="background: <?= e($cat['bg']) ?>; color: <?= e($cat['color']) ?>;">
                            <i class="bi <?= e($cat['icon']) ?>"></i>
                        </span>
                        <span class="badge bg-light text-dark border"><?= (int) ($catCounts[$slug] ?? 0) ?> Products</span>
                    </div>
                    <h2 class="h5 fw-bold text-mm-deep mb-2"><?= e($cat['name']) ?></h2>
                    <p class="small text-muted mb-3"><?= e($cat['description']) ?></p>

                    <div class="border-top pt-3 mb-3 mt-auto">
                        <div class="small text-uppercase fw-bold text-muted mb-2" style="font-size:0.7rem;">Sample Products</div>
                        <ul class="list-unstyled small mb-0 d-grid gap-1">
                            <?php foreach (array_slice($catProducts, 0, 3) as $cp): ?>
                                <li>
                                    <a href="<?= e(base_url('product.php?slug=' . urlencode($cp['slug']))) ?>" class="text-decoration-none text-dark d-flex justify-content-between gap-2">
                                        <span class="text-truncate">&bull; <?= e($cp['name']) ?></span>
                                        <span class="fw-semibold text-mm-primary text-nowrap"><?= e(format_inr(product_min_price($cp))) ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <a href="<?= e(base_url('products.php?category=' . urlencode($slug))) ?>" class="btn btn-mm-primary btn-sm rounded-pill w-100 fw-semibold">
                        Explore <?= e($cat['short_name']) ?> <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
