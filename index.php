<?php
/**
 * MatiMitra — Homepage
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/data/catalog.php';

$pageTitle = 'Agricultural Marketplace for Fertilizers, Seeds & Farm Supplies';
$pageDescription = 'Shop chemical, organic, and biofertilizers, crop nutrition, micronutrients, high-germination seeds, label-guided plant protection, and farm tools at MatiMitra.';

$categories = get_categories();
$catCounts = get_category_counts();
$featuredProducts = get_featured_products(8);
$popularProducts = get_popular_products(8);
$brands = array_keys(get_all_brands());

$popularCrops = [
    ['name' => 'Tomato', 'icon' => 'bi-record-circle'],
    ['name' => 'Paddy', 'icon' => 'bi-flower3'],
    ['name' => 'Wheat', 'icon' => 'bi-brightness-alt-high'],
    ['name' => 'Grapes', 'icon' => 'bi-droplet'],
    ['name' => 'Cotton', 'icon' => 'bi-cloud'],
    ['name' => 'Onion', 'icon' => 'bi-layers'],
    ['name' => 'Soybean', 'icon' => 'bi-seedling'],
    ['name' => 'Sugarcane', 'icon' => 'bi-bar-chart-line'],
];

require __DIR__ . '/includes/header.php';
?>

<!-- Hero Showcase -->
<section class="mm-hero-section py-3 py-lg-4">
    <div class="container">
        <div class="row g-3 align-items-stretch">
            <!-- Primary Carousel -->
            <div class="col-lg-9">
                <div id="heroCarousel" class="carousel slide carousel-fade h-100" data-bs-ride="carousel" data-bs-interval="5500">
                    <div class="carousel-indicators mb-3">
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    </div>
                    <div class="carousel-inner h-100">
                        <!-- Slide 1 -->
                        <div class="carousel-item active h-100">
                            <div class="mm-hero-slide h-100 d-flex align-items-center">
                                <img src="<?= e(asset_url('images/banners/hero-1.jpg')) ?>" alt="Lush green Indian farmland at sunrise" class="mm-hero-img">
                                <div class="mm-hero-overlay"></div>
                                <div class="mm-hero-content">
                                    <span class="mm-hero-eyebrow mb-3"><i class="bi bi-flower2"></i>MatiMitra Marketplace</span>
                                    <h1 class="mm-hero-title mb-3">Healthy Soil.<br>Stronger Harvests.</h1>
                                    <p class="mm-hero-text mb-4">Discover trusted chemical, organic, and biofertilizers, chelated micronutrients, quality seeds, and field tools — all organised in one farmer-first marketplace.</p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="<?= e(base_url('products.php')) ?>" class="btn btn-warning btn-lg fw-bold px-4 rounded-pill">
                                            Shop Products <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                        <a href="<?= e(base_url('categories.php')) ?>" class="btn btn-outline-light btn-lg fw-semibold px-4 rounded-pill">
                                            Browse Categories
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Slide 2 -->
                        <div class="carousel-item h-100">
                            <div class="mm-hero-slide h-100 d-flex align-items-center">
                                <img src="<?= e(asset_url('images/banners/hero-2.jpg')) ?>" alt="Rich organic compost soil with fresh green sprouts" class="mm-hero-img">
                                <div class="mm-hero-overlay"></div>
                                <div class="mm-hero-content">
                                    <span class="mm-hero-eyebrow mb-3"><i class="bi bi-flower1"></i>Organic &amp; Biofertilizers</span>
                                    <h2 class="mm-hero-title mb-3">Nourish Life<br>Below the Surface</h2>
                                    <p class="mm-hero-text mb-4">Enrich soil carbon and root biology with vermicompost, cold-pressed neem cake, Rhizobium, PSB, and multi-strain microbial biofertilizers.</p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="<?= e(base_url('products.php?category=organic-fertilizers')) ?>" class="btn btn-warning btn-lg fw-bold px-4 rounded-pill">
                                            Explore Organic <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                        <a href="<?= e(base_url('products.php?category=biofertilizers')) ?>" class="btn btn-outline-light btn-lg fw-semibold px-4 rounded-pill">
                                            View Biofertilizers
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Slide 3 -->
                        <div class="carousel-item h-100">
                            <div class="mm-hero-slide h-100 d-flex align-items-center">
                                <img src="<?= e(asset_url('images/banners/hero-3.jpg')) ?>" alt="Assorted agricultural crop seeds in rustic wooden bowls" class="mm-hero-img">
                                <div class="mm-hero-overlay"></div>
                                <div class="mm-hero-content">
                                    <span class="mm-hero-eyebrow mb-3"><i class="bi bi-seedling"></i>Seasonal Seeds &amp; Nutrition</span>
                                    <h2 class="mm-hero-title mb-3">Plan Your Season<br>With Confidence</h2>
                                    <p class="mm-hero-text mb-4">Browse hybrid vegetable seeds, water-soluble NPK grades, seaweed extracts, and practical sprayers with transparent pack sizes and specifications.</p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="<?= e(base_url('products.php?category=seeds')) ?>" class="btn btn-warning btn-lg fw-bold px-4 rounded-pill">
                                            Shop Seeds <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                        <a href="<?= e(base_url('bulk-inquiry.php')) ?>" class="btn btn-outline-light btn-lg fw-semibold px-4 rounded-pill">
                                            Bulk / FPO Quotes
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="Previous slide">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="Next slide">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                </div>
            </div>

            <!-- Right Quick Action Cards -->
            <div class="col-lg-3 d-flex flex-column gap-3">
                <div class="mm-hero-side-card p-4 flex-grow-1 d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge bg-warning text-dark fw-bold rounded-pill mb-2">FPO &amp; Dealers</span>
                        <h3 class="h5 fw-bold mb-2">Need Bulk Supply?</h3>
                        <p class="small text-white-50 mb-3">Request tailored seasonal estimates for 25 kg / 50 kg fertilizer sacks, seeds, and equipment.</p>
                    </div>
                    <a href="<?= e(base_url('bulk-inquiry.php')) ?>" class="btn btn-warning btn-sm fw-bold rounded-pill align-self-start px-3">
                        Request Quote <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="mm-hero-side-light p-4">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="mm-trust-icon" style="width:38px;height:38px;font-size:1.1rem;background:#FEF3C7;color:#B45309;">
                            <i class="bi bi-chat-dots-fill"></i>
                        </span>
                        <div class="fw-bold text-mm-deep lh-sm">Agri Assistant</div>
                    </div>
                    <p class="small text-muted mb-3">Search inputs faster, compare categories, or check your session cart instantly.</p>
                    <a href="<?= e(base_url('assistant.php')) ?>" class="btn btn-outline-success btn-sm fw-semibold rounded-pill w-100">
                        Open Agri Assist
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Trust Highlights Strip -->
<section class="py-3">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="mm-trust-card">
                    <div class="mm-trust-icon"><i class="bi bi-patch-check-fill"></i></div>
                    <div>
                        <div class="fw-bold small text-mm-deep">Transparent Specs</div>
                        <div class="text-muted" style="font-size:0.77rem;">Clear pack sizes &amp; seller details</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="mm-trust-card">
                    <div class="mm-trust-icon"><i class="bi bi-shield-lock-fill"></i></div>
                    <div>
                        <div class="fw-bold small text-mm-deep">Label-Safe Guidance</div>
                        <div class="text-muted" style="font-size:0.77rem;">Zero invented pesticide dosages</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="mm-trust-card">
                    <div class="mm-trust-icon"><i class="bi bi-truck"></i></div>
                    <div>
                        <div class="fw-bold small text-mm-deep">Free Delivery <?= e(format_inr(FREE_SHIPPING_THRESHOLD)) ?>+</div>
                        <div class="text-muted" style="font-size:0.77rem;">Calculated cleanly in demo cart</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="mm-trust-card">
                    <div class="mm-trust-icon"><i class="bi bi-boxes"></i></div>
                    <div>
                        <div class="fw-bold small text-mm-deep">FPO Bulk Support</div>
                        <div class="text-muted" style="font-size:0.77rem;">Dedicated cooperative inquiry form</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Grid -->
<section class="py-4 py-lg-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <div class="mm-section-eyebrow">Organised Catalog</div>
                <h2 class="mm-section-title mb-0">Shop by Category</h2>
            </div>
            <a href="<?= e(base_url('categories.php')) ?>" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold">
                All 8 Categories <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3">
            <?php foreach ($categories as $slug => $cat): ?>
                <div class="col-6 col-md-3 col-xl-3">
                    <a href="<?= e(base_url('products.php?category=' . urlencode($slug))) ?>" class="mm-cat-card">
                        <span class="mm-cat-icon" style="background: <?= e($cat['bg']) ?>; color: <?= e($cat['color']) ?>;">
                            <i class="bi <?= e($cat['icon']) ?>"></i>
                        </span>
                        <span class="mm-cat-title mb-1"><?= e($cat['name']) ?></span>
                        <span class="text-muted" style="font-size:0.76rem;"><?= (int) ($catCounts[$slug] ?? 0) ?> Products &middot; <?= e($cat['banner_tag']) ?></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-4">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <div class="mm-section-eyebrow">Curated Picks</div>
                <h2 class="mm-section-title mb-0">Featured Agricultural Products</h2>
            </div>
            <a href="<?= e(base_url('products.php?sort=featured')) ?>" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold">
                View All Featured <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3 g-lg-4">
            <?php foreach ($featuredProducts as $product): ?>
                <div class="col-6 col-md-4 col-xl-3">
                    <?php require __DIR__ . '/includes/product_card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Split Promotional Banners -->
<section class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="mm-promo-banner h-100 d-flex align-items-center">
                    <img src="<?= e(asset_url('images/banners/hero-2.jpg')) ?>" alt="Organic soil conditioning" class="mm-promo-banner-img">
                    <div class="mm-promo-overlay-green"></div>
                    <div class="mm-promo-content">
                        <span class="badge bg-warning text-dark fw-bold rounded-pill mb-2">Sustainable Soil Health</span>
                        <h3 class="h3 fw-bold mb-2">Organic &amp; Microbial Inputs</h3>
                        <p class="small text-white-50 mb-3">Pair vermicompost and neem cake with live Rhizobium or PSB cultures to build long-term soil fertility.</p>
                        <a href="<?= e(base_url('products.php?category=organic-fertilizers')) ?>" class="btn btn-light btn-sm fw-bold rounded-pill px-3 text-mm-deep">
                            Shop Organic Range <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="mm-promo-banner h-100 d-flex align-items-center">
                    <img src="<?= e(asset_url('images/banners/promo-bulk.jpg')) ?>" alt="Agricultural warehouse bulk supply sacks" class="mm-promo-banner-img">
                    <div class="mm-promo-overlay-amber"></div>
                    <div class="mm-promo-content">
                        <span class="badge bg-light text-dark fw-bold rounded-pill mb-2">Wholesale &amp; FPO Desk</span>
                        <h3 class="h3 fw-bold mb-2">Bulk Agricultural Supply</h3>
                        <p class="small text-white-50 mb-3">Planning procurement for a cooperative, dealer shop, or large acreage? Submit a structured bulk inquiry in under a minute.</p>
                        <a href="<?= e(base_url('bulk-inquiry.php')) ?>" class="btn btn-warning btn-sm fw-bold rounded-pill px-3">
                            Submit Bulk Inquiry <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Browse by Crop Interest -->
<section class="py-3">
    <div class="container">
        <div class="mm-surface-card p-4">
            <div class="row align-items-center g-3">
                <div class="col-lg-3">
                    <div class="mm-section-eyebrow">Quick Discovery</div>
                    <h3 class="h5 fw-bold text-mm-deep mb-1">Explore by Crop</h3>
                    <p class="small text-muted mb-0">Filter catalog tags suited for major field and horticultural crops.</p>
                </div>
                <div class="col-lg-9 d-flex flex-wrap gap-2">
                    <?php foreach ($popularCrops as $crop): ?>
                        <a href="<?= e(base_url('products.php?q=' . urlencode($crop['name']))) ?>" class="mm-crop-pill">
                            <i class="bi <?= e($crop['icon']) ?> text-mm-primary"></i><?= e($crop['name']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Popular Products -->
<section class="py-4 py-lg-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <div class="mm-section-eyebrow">Farmer Favourites</div>
                <h2 class="mm-section-title mb-0">Popular Right Now</h2>
            </div>
            <a href="<?= e(base_url('products.php?sort=rating')) ?>" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold">
                Top Rated Products <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3 g-lg-4">
            <?php foreach ($popularProducts as $product): ?>
                <div class="col-6 col-md-4 col-xl-3">
                    <?php require __DIR__ . '/includes/product_card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Brands Showcase -->
<section class="py-4">
    <div class="container">
        <div class="text-center mb-4">
            <div class="mm-section-eyebrow">Illustrative Marketplace Brands</div>
            <h2 class="mm-section-title mb-1">Shop by Brand</h2>
        </div>
        <div class="row g-3 justify-content-center">
            <?php foreach ($brands as $brandName): ?>
                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                    <a href="<?= e(base_url('products.php?brand=' . urlencode($brandName))) ?>" class="mm-brand-chip d-block h-100">
                        <i class="bi bi-award text-mm-accent d-block fs-5 mb-1"></i>
                        <?= e($brandName) ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Why MatiMitra + Knowledge Hub -->
<section class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="mm-surface-card p-4 h-100" style="background: linear-gradient(155deg, #1B4332 0%, #2D6A4F 100%); color: #fff;">
                    <span class="badge bg-warning text-dark fw-bold rounded-pill mb-3">Why MatiMitra</span>
                    <h2 class="h3 fw-bold mb-3">Built for Honest, Practical Farm Shopping</h2>
                    <ul class="list-unstyled d-grid gap-3 small text-white-50 mb-4">
                        <li class="d-flex gap-3">
                            <i class="bi bi-check2-circle text-warning fs-5"></i>
                            <span><strong class="text-white">Multi-pack flexibility:</strong> Compare trial sachets, standard bags, and bulk sacks directly on each product page.</span>
                        </li>
                        <li class="d-flex gap-3">
                            <i class="bi bi-check2-circle text-warning fs-5"></i>
                            <span><strong class="text-white">Responsible plant protection:</strong> We never invent pesticide dosages or unverified safety claims—physical labels come first.</span>
                        </li>
                        <li class="d-flex gap-3">
                            <i class="bi bi-check2-circle text-warning fs-5"></i>
                            <span><strong class="text-white">Unified workflow:</strong> Live search, wishlist, session cart, demo coupon codes, bulk inquiry, Agri Assist, and a mock admin console.</span>
                        </li>
                    </ul>
                    <a href="<?= e(base_url('about.php')) ?>" class="btn btn-light btn-sm fw-bold rounded-pill px-4 text-mm-deep">
                        Learn About MatiMitra
                    </a>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="mm-surface-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="mm-section-eyebrow">Grower Notes</div>
                            <h3 class="h4 fw-bold text-mm-deep mb-0">Marketplace Guides &amp; Best Practices</h3>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-mm-mint-soft h-100">
                                <i class="bi bi-journal-check fs-4 text-mm-primary mb-2 d-block"></i>
                                <h4 class="h6 fw-bold">Start With a Soil Test</h4>
                                <p class="small text-muted mb-2">Check Soil Health Card reports before choosing primary NPK or micronutrient supplements.</p>
                                <a href="<?= e(base_url('products.php?category=micronutrients')) ?>" class="small fw-semibold text-mm-primary text-decoration-none">Browse Nutrients &rarr;</a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-mm-mint-soft h-100">
                                <i class="bi bi-shield-exclamation fs-4 text-mm-accent mb-2 d-block"></i>
                                <h4 class="h6 fw-bold">Always Read the Label</h4>
                                <p class="small text-muted mb-2">Verify approved crops, dilutions, and safety guidance strictly on registered product packs.</p>
                                <a href="<?= e(base_url('products.php?category=plant-protection')) ?>" class="small fw-semibold text-mm-primary text-decoration-none">Label-Guided Care &rarr;</a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-mm-mint-soft h-100">
                                <i class="bi bi-recycle fs-4 text-success mb-2 d-block"></i>
                                <h4 class="h6 fw-bold">Balance Soil Carbon</h4>
                                <p class="small text-muted mb-2">Combine organic humus inputs with beneficial biofertilizers for sustained soil health.</p>
                                <a href="<?= e(base_url('products.php?category=biofertilizers')) ?>" class="small fw-semibold text-mm-primary text-decoration-none">Explore Bio Range &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Illustrative Testimonials -->
<section class="py-3">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-3">
            <div>
                <div class="mm-section-eyebrow">Community Voices <span class="badge bg-light text-muted border fw-normal ms-1">Illustrative Demo</span></div>
                <h2 class="mm-section-title mb-0">What Growers Appreciate</h2>
            </div>
        </div>
        <div class="row g-3">
            <?php
            $stories = [
                ['name' => 'Ramesh Kulkarni', 'region' => 'Nashik, Maharashtra', 'crop' => 'Grape & Tomato Grower', 'quote' => 'Clear pack-size switching and upfront pricing make comparing water-soluble NPK grades very convenient before ordering.'],
                ['name' => 'Anjali Patel', 'region' => 'Anand, Gujarat', 'crop' => 'Organic Vegetable Farmer', 'quote' => 'Having organic vermicompost, neem cake, and live biofertilizers organised cleanly under separate filters saves real time.'],
                ['name' => 'Harpreet Singh Gill', 'region' => 'Ludhiana, Punjab', 'crop' => 'Wheat & Paddy Grower', 'quote' => 'The bulk inquiry page lets cooperatives list sack quantities and preferred timelines without back-and-forth phone calls.'],
            ];
            foreach ($stories as $st): ?>
                <div class="col-md-4">
                    <div class="mm-surface-card p-4 h-100">
                        <div class="mb-2"><?= render_stars(5) ?></div>
                        <p class="small text-secondary mb-3">&ldquo;<?= e($st['quote']) ?>&rdquo;</p>
                        <div class="fw-bold text-mm-deep small"><?= e($st['name']) ?></div>
                        <div class="text-muted" style="font-size:0.75rem;"><?= e($st['crop']) ?> &middot; <?= e($st['region']) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
