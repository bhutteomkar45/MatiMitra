<?php
/**
 * MatiMitra Dedicated Agri Assistant Full-Page Interface
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Agri Assistant';
$hideAssistantWidget = true;
require __DIR__ . '/includes/header.php';
?>

<div class="container py-4 mm-assistant-page">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="<?= e(base_url('index.php')) ?>" class="text-mm-primary text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Agri Assistant</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="mm-surface-card p-4 h-100">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="mm-trust-icon"><i class="bi bi-chat-dots-fill"></i></div>
                    <div>
                        <h1 class="h4 fw-bold text-mm-deep mb-0">MatiMitra Agri Assist</h1>
                        <div class="small text-muted">Rule-based Catalog Helper</div>
                    </div>
                </div>
                <p class="small text-secondary mb-3">
                    Ask naturally to discover fertilizers, organic inputs, biofertilizers, micronutrients, seeds, sprayers, demo coupons, cart totals, or bulk inquiry steps.
                </p>

                <div class="mm-label-warning-box small mb-3">
                    <strong><i class="bi bi-shield-exclamation text-warning me-1"></i>Responsible Advisory Scope</strong>
                    <p class="mb-0 mt-1">This assistant never invents pesticide dosages, spray mixtures, or safety claims. Always verify registered product labels and consult a licensed agronomist or your nearest KVK.</p>
                </div>

                <div class="small fw-bold text-uppercase text-muted mb-2">Quick Prompts</div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn mm-chip" data-prompt="Show chemical NPK fertilizers">NPK fertilizers</button>
                    <button type="button" class="btn mm-chip" data-prompt="Show organic vermicompost">Organic compost</button>
                    <button type="button" class="btn mm-chip" data-prompt="Best biofertilizers for pulses">Biofertilizers</button>
                    <button type="button" class="btn mm-chip" data-prompt="Chelated zinc micronutrient">Zinc EDTA</button>
                    <button type="button" class="btn mm-chip" data-prompt="Hybrid tomato seeds">Tomato seeds</button>
                    <button type="button" class="btn mm-chip" data-prompt="Battery knapsack sprayer">Sprayers</button>
                    <button type="button" class="btn mm-chip" data-prompt="What is the pesticide dosage?">Dosage policy</button>
                    <button type="button" class="btn mm-chip" data-prompt="What is my cart status?">Cart &amp; coupons</button>
                    <button type="button" class="btn mm-chip" data-prompt="Bulk cooperative quote">Bulk inquiry</button>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="mm-surface-card overflow-hidden d-flex flex-column" style="height: 540px;">
                <div class="mm-assistant-head px-4 py-3 d-flex align-items-center justify-content-between text-white">
                    <div class="d-flex align-items-center gap-2">
                        <span class="mm-assistant-avatar"><i class="bi bi-flower2"></i></span>
                        <div>
                            <div class="fw-bold">Agri Assist Chat</div>
                            <div class="small text-white-50">Connected to live MatiMitra catalog &amp; session cart</div>
                        </div>
                    </div>
                    <span class="badge bg-warning text-dark rounded-pill">Demo Helper</span>
                </div>

                <div class="mm-assistant-body p-4" id="assistantPageMessages">
                    <div class="mm-chat-msg bot">
                        Namaste! Welcome to <strong>MatiMitra Agri Assist</strong>. Ask me about any category, brand, crop tag, bulk inquiry, coupon code, or your current shopping cart.
                    </div>
                </div>

                <form class="p-3 bg-white border-top d-flex gap-2" id="assistantPageForm">
                    <input type="text" class="form-control" id="assistantPageInput" placeholder="Type your question (e.g., Show seaweed extract, Cart status...)" maxlength="240" required>
                    <button type="submit" class="btn btn-mm-primary px-4 fw-semibold">
                        <i class="bi bi-send-fill me-1"></i>Send
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
