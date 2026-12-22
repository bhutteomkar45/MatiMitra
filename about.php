<?php
/**
 * MatiMitra About Page
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/data/catalog.php';

$pageTitle = 'About MatiMitra';
require __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="<?= e(base_url('index.php')) ?>" class="text-mm-primary text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">About MatiMitra</li>
        </ol>
    </nav>

    <div class="mm-hero-slide mb-4 d-flex align-items-center" style="min-height: 290px;">
        <img src="<?= e(asset_url('images/banners/hero-1.jpg')) ?>" alt="Green agricultural farmland" class="mm-hero-img">
        <div class="mm-hero-overlay"></div>
        <div class="mm-hero-content">
            <span class="mm-hero-eyebrow mb-2">Our Mission</span>
            <h1 class="h1 fw-bold mb-2">Empowering Farmers With Transparent Agri-Input Discovery</h1>
            <p class="mb-0 text-white-50">MatiMitra (&ldquo;Friend of the Soil&rdquo;) brings fertilizers, organic inputs, biofertilizers, seeds, nutrition, and farm tools into one clean, responsible digital marketplace.</p>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="mm-surface-card p-4 h-100">
                <div class="mm-trust-icon mb-3"><i class="bi bi-compass"></i></div>
                <h2 class="h5 fw-bold text-mm-deep">Organised Discovery</h2>
                <p class="small text-muted mb-0">8 clearly structured product categories, live search autocomplete, crop tags, price filters, sorting, and multi-pack comparison make product selection fast across mobile and desktop.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mm-surface-card p-4 h-100">
                <div class="mm-trust-icon mb-3"><i class="bi bi-shield-check"></i></div>
                <h2 class="h5 fw-bold text-mm-deep">Responsible Information</h2>
                <p class="small text-muted mb-0">We uphold strict accuracy: plant protection products never display invented dosages, spray mixtures, or unverified safety claims—physical registered labels always govern usage.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mm-surface-card p-4 h-100">
                <div class="mm-trust-icon mb-3"><i class="bi bi-layers"></i></div>
                <h2 class="h5 fw-bold text-mm-deep">Approved Scope Integrity</h2>
                <p class="small text-muted mb-0">Built on PHP, HTML5, CSS3, Vanilla JS, Bootstrap 5 CDN, and XAMPP. Shopping cart, checkout, wishlist, inquiries, and the Phase 7 admin panel operate cleanly on PHP sessions and mock data.</p>
            </div>
        </div>
    </div>

    <div class="mm-surface-card p-4">
        <h2 class="h4 fw-bold text-mm-deep mb-3">Marketplace Highlights</h2>
        <div class="row g-3 text-center">
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3 bg-mm-mint-soft">
                    <div class="h2 fw-bold text-mm-deep mb-0"><?= count(get_categories()) ?></div>
                    <div class="small text-muted">Agri Categories</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3 bg-mm-mint-soft">
                    <div class="h2 fw-bold text-mm-deep mb-0"><?= count(get_products()) ?></div>
                    <div class="small text-muted">Catalog Products</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3 bg-mm-mint-soft">
                    <div class="h2 fw-bold text-mm-deep mb-0"><?= count(get_all_brands()) ?></div>
                    <div class="small text-muted">Illustrative Brands</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3 bg-mm-mint-soft">
                    <div class="h2 fw-bold text-mm-deep mb-0">7</div>
                    <div class="small text-muted">Completed Phases</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
