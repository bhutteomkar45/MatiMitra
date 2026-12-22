<?php
/**
 * MatiMitra Product Listing, Search, Filter & Sorting Page
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/data/catalog.php';

$allCategories = get_categories();
$catCounts = get_category_counts();
$allBrands = get_all_brands();

// Read & sanitize query filters
$q = trim((string) ($_GET['q'] ?? ''));
$category = trim((string) ($_GET['category'] ?? ''));
if ($category !== '' && !isset($allCategories[$category])) {
    $category = '';
}
$brand = trim((string) ($_GET['brand'] ?? ''));
$minPrice = isset($_GET['min_price']) && is_numeric($_GET['min_price']) ? (string) max(0, (int) $_GET['min_price']) : '';
$maxPrice = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? (string) max(0, (int) $_GET['max_price']) : '';
$inStock = !empty($_GET['in_stock']);
$minRating = isset($_GET['min_rating']) && is_numeric($_GET['min_rating']) ? (string) max(0, min(5, (float) $_GET['min_rating'])) : '';
$sort = (string) ($_GET['sort'] ?? 'featured');
$allowedSorts = ['featured', 'price_asc', 'price_desc', 'rating', 'discount', 'name_asc'];
if (!in_array($sort, $allowedSorts, true)) {
    $sort = 'featured';
}

$filtered = search_and_filter_products([
    'q' => $q,
    'category' => $category,
    'brand' => $brand,
    'min_price' => $minPrice,
    'max_price' => $maxPrice,
    'in_stock' => $inStock,
    'min_rating' => $minRating,
    'sort' => $sort,
]);

// Pagination
$perPage = 12;
$totalItems = count($filtered);
$totalPages = max(1, (int) ceil($totalItems / $perPage));
$page = max(1, min($totalPages, (int) ($_GET['page'] ?? 1)));
$offset = ($page - 1) * $perPage;
$pageProducts = array_slice($filtered, $offset, $perPage);

$activeCategoryMeta = $category !== '' ? $allCategories[$category] : null;
$pageTitle = $activeCategoryMeta
    ? $activeCategoryMeta['name']
    : ($q !== '' ? 'Search: ' . $q : 'All Agricultural Products');

function filter_url_without(string $removeKey): string
{
    $params = $_GET;
    unset($params[$removeKey], $params['page']);
    $qs = http_build_query($params);
    return base_url('products.php' . ($qs !== '' ? '?' . $qs : ''));
}

function page_url(int $targetPage): string
{
    $params = $_GET;
    $params['page'] = $targetPage;
    return base_url('products.php?' . http_build_query($params));
}

$hasActiveFilters = ($q !== '' || $category !== '' || $brand !== '' || $minPrice !== '' || $maxPrice !== '' || $inStock || $minRating !== '');

require __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="<?= e(base_url('index.php')) ?>" class="text-mm-primary text-decoration-none">Home</a></li>
            <?php if ($activeCategoryMeta): ?>
                <li class="breadcrumb-item"><a href="<?= e(base_url('products.php')) ?>" class="text-mm-primary text-decoration-none">Products</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= e($activeCategoryMeta['name']) ?></li>
            <?php else: ?>
                <li class="breadcrumb-item active" aria-current="page">Products</li>
            <?php endif; ?>
        </ol>
    </nav>

    <!-- Header Banner -->
    <div class="mm-surface-card p-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h1 class="h3 fw-bold text-mm-deep mb-1">
                <?php if ($activeCategoryMeta): ?>
                    <i class="bi <?= e($activeCategoryMeta['icon']) ?> me-2" style="color: <?= e($activeCategoryMeta['color']) ?>;"></i><?= e($activeCategoryMeta['name']) ?>
                <?php elseif ($q !== ''): ?>
                    Search Results for &ldquo;<?= e($q) ?>&rdquo;
                <?php else: ?>
                    All Agricultural Products
                <?php endif; ?>
            </h1>
            <p class="small text-muted mb-0">
                <?= $activeCategoryMeta ? e($activeCategoryMeta['description']) : 'Browse fertilizers, organic inputs, biofertilizers, crop nutrition, micronutrients, seeds, label-guided plant protection, and tools.' ?>
            </p>
        </div>
        <div class="d-flex align-items-center gap-2 text-nowrap">
            <span class="badge bg-mm-mint-soft text-mm-deep border border-success-subtle px-3 py-2 fs-6 fw-semibold">
                <?= $totalItems ?> <?= $totalItems === 1 ? 'Product' : 'Products' ?>
            </span>
        </div>
    </div>

    <?php if ($category === 'plant-protection'): ?>
        <div class="mm-label-warning-box mb-4 small">
            <div class="fw-bold text-dark mb-1"><i class="bi bi-shield-exclamation text-warning me-1"></i>Responsible Plant Protection Notice</div>
            <?= e(PLANT_PROTECTION_LABEL_NOTICE) ?>
        </div>
    <?php endif; ?>

    <!-- Category Quick Chips -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="<?= e(base_url('products.php' . ($q !== '' ? '?q=' . urlencode($q) : ''))) ?>" class="btn btn-sm rounded-pill <?= $category === '' ? 'btn-mm-primary' : 'btn-outline-success' ?>">
            All Categories
        </a>
        <?php foreach ($allCategories as $slug => $cat): ?>
            <a href="<?= e(base_url('products.php?category=' . urlencode($slug) . ($q !== '' ? '&q=' . urlencode($q) : ''))) ?>" class="btn btn-sm rounded-pill <?= $category === $slug ? 'btn-mm-primary' : 'btn-outline-secondary bg-white' ?>">
                <i class="bi <?= e($cat['icon']) ?> me-1"></i><?= e($cat['short_name']) ?> (<?= (int) ($catCounts[$slug] ?? 0) ?>)
            </a>
        <?php endforeach; ?>
    </div>

    <div class="row g-4">
        <!-- Sidebar Filters (Desktop) -->
        <aside class="col-lg-3 d-none d-lg-block">
            <div class="mm-filter-card sticky-top" style="top: 145px;">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-sliders me-2 text-mm-primary"></i>Filters</h2>
                    <?php if ($hasActiveFilters): ?>
                        <a href="<?= e(base_url('products.php')) ?>" class="small text-danger text-decoration-none fw-semibold">Clear All</a>
                    <?php endif; ?>
                </div>
                <?php
                $filterFormId = 'desktopFilterForm';
                require __DIR__ . '/includes/product_filters_form.php';
                ?>
            </div>
        </aside>

        <!-- Product Results Column -->
        <div class="col-lg-9">
            <!-- Toolbar -->
            <div class="mm-surface-card p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-outline-success d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileFiltersDrawer">
                        <i class="bi bi-funnel me-1"></i>Filters
                    </button>
                    <span class="small text-muted">
                        Showing <strong><?= $totalItems === 0 ? 0 : ($offset + 1) ?>&ndash;<?= min($totalItems, $offset + $perPage) ?></strong> of <strong><?= $totalItems ?></strong>
                    </span>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <form method="get" action="<?= e(base_url('products.php')) ?>" class="d-flex align-items-center gap-2">
                        <?php foreach (['q', 'category', 'brand', 'min_price', 'max_price', 'in_stock', 'min_rating'] as $k): ?>
                            <?php if (!empty($_GET[$k])): ?>
                                <input type="hidden" name="<?= e($k) ?>" value="<?= e((string) $_GET[$k]) ?>">
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <label for="sortSelect" class="small text-muted text-nowrap d-none d-sm-inline">Sort by:</label>
                        <select name="sort" id="sortSelect" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="featured" <?= $sort === 'featured' ? 'selected' : '' ?>>Featured</option>
                            <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                            <option value="rating" <?= $sort === 'rating' ? 'selected' : '' ?>>Top Rated</option>
                            <option value="discount" <?= $sort === 'discount' ? 'selected' : '' ?>>Biggest Discount</option>
                            <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Name: A to Z</option>
                        </select>
                    </form>
                    <div class="btn-group btn-group-sm d-none d-sm-inline-flex" role="group" aria-label="View layout">
                        <button type="button" class="btn btn-outline-success active" id="viewGridBtn" title="Grid view" aria-label="Grid view"><i class="bi bi-grid-3x3-gap"></i></button>
                        <button type="button" class="btn btn-outline-success" id="viewListBtn" title="List view" aria-label="List view"><i class="bi bi-list-ul"></i></button>
                    </div>
                </div>
            </div>

            <!-- Active Filter Chips -->
            <?php if ($hasActiveFilters): ?>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <?php if ($q !== ''): ?>
                        <a href="<?= e(filter_url_without('q')) ?>" class="mm-filter-chip">Search: <?= e($q) ?> <i class="bi bi-x"></i></a>
                    <?php endif; ?>
                    <?php if ($activeCategoryMeta): ?>
                        <a href="<?= e(filter_url_without('category')) ?>" class="mm-filter-chip">Category: <?= e($activeCategoryMeta['name']) ?> <i class="bi bi-x"></i></a>
                    <?php endif; ?>
                    <?php if ($brand !== ''): ?>
                        <a href="<?= e(filter_url_without('brand')) ?>" class="mm-filter-chip">Brand: <?= e($brand) ?> <i class="bi bi-x"></i></a>
                    <?php endif; ?>
                    <?php if ($minPrice !== ''): ?>
                        <a href="<?= e(filter_url_without('min_price')) ?>" class="mm-filter-chip">Min: <?= e(format_inr($minPrice)) ?> <i class="bi bi-x"></i></a>
                    <?php endif; ?>
                    <?php if ($maxPrice !== ''): ?>
                        <a href="<?= e(filter_url_without('max_price')) ?>" class="mm-filter-chip">Max: <?= e(format_inr($maxPrice)) ?> <i class="bi bi-x"></i></a>
                    <?php endif; ?>
                    <?php if ($inStock): ?>
                        <a href="<?= e(filter_url_without('in_stock')) ?>" class="mm-filter-chip">In Stock Only <i class="bi bi-x"></i></a>
                    <?php endif; ?>
                    <?php if ($minRating !== ''): ?>
                        <a href="<?= e(filter_url_without('min_rating')) ?>" class="mm-filter-chip"><?= e($minRating) ?>&#9733; &amp; up <i class="bi bi-x"></i></a>
                    <?php endif; ?>
                    <a href="<?= e(base_url('products.php')) ?>" class="small align-self-center text-danger text-decoration-none ms-1">Reset All</a>
                </div>
            <?php endif; ?>

            <!-- Results Grid -->
            <?php if (empty($pageProducts)): ?>
                <div class="mm-surface-card p-5 text-center">
                    <i class="bi bi-search display-4 text-muted mb-3 d-block"></i>
                    <h2 class="h4 fw-bold text-mm-deep mb-2">No products matched your filters</h2>
                    <p class="text-muted mb-4">Try clearing a price filter, broadening your search keyword, or browsing another agricultural category.</p>
                    <a href="<?= e(base_url('products.php')) ?>" class="btn btn-mm-primary rounded-pill px-4">Reset Filters &amp; View All</a>
                </div>
            <?php else: ?>
                <div class="row g-3" id="productsGrid">
                    <?php foreach ($pageProducts as $product): ?>
                        <div class="col-6 col-md-4 col-xl-4">
                            <?php require __DIR__ . '/includes/product_card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <nav aria-label="Product pages" class="mt-4 d-flex justify-content-center">
                        <ul class="pagination pagination-sm">
                            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= e(page_url(max(1, $page - 1))) ?>">&laquo; Prev</a>
                            </li>
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                    <a class="page-link <?= $i === $page ? 'bg-mm-deep border-success' : 'text-mm-primary' ?>" href="<?= e(page_url($i)) ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                            <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= e(page_url(min($totalPages, $page + 1))) ?>">Next &raquo;</a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Mobile Filter Offcanvas -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileFiltersDrawer" aria-labelledby="mobileFiltersLabel">
    <div class="offcanvas-header bg-mm-deep text-white">
        <h2 class="h6 offcanvas-title mb-0" id="mobileFiltersLabel"><i class="bi bi-sliders me-2"></i>Filter Products</h2>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <?php
        $filterFormId = 'mobileFilterForm';
        require __DIR__ . '/includes/product_filters_form.php';
        ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
