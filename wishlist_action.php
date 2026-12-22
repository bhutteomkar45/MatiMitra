<?php
/**
 * MatiMitra Wishlist Action Endpoint (CSRF-protected POST)
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/wishlist_helpers.php';
require_once __DIR__ . '/includes/cart_helpers.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect_to(base_url('wishlist.php'));
}

$isAjax = is_ajax_request();
$returnUrl = safe_return_url((string) ($_POST['return_url'] ?? ''), base_url('wishlist.php'));

if (!verify_csrf()) {
    if ($isAjax) {
        json_response(['ok' => false, 'message' => 'Security token expired.'], 419);
    }
    set_flash('danger', 'Security token expired. Please try again.');
    redirect_to($returnUrl);
}

$action = strtolower(trim((string) ($_POST['action'] ?? 'toggle')));
$productId = (int) ($_POST['product_id'] ?? 0);

if ($action === 'toggle') {
    $res = wishlist_toggle($productId);
} elseif ($action === 'remove') {
    wishlist_remove($productId);
    $res = ['ok' => true, 'saved' => false, 'message' => 'Removed item from wishlist.', 'count' => wishlist_count()];
} elseif ($action === 'move_to_cart') {
    $product = get_product_by_id($productId);
    if (!$product) {
        $res = ['ok' => false, 'message' => 'Product not found.', 'count' => wishlist_count()];
    } else {
        $added = cart_add_item($productId, $product['variants'][0]['id'], 1);
        if ($added['ok']) {
            wishlist_remove($productId);
        }
        $res = ['ok' => $added['ok'], 'message' => $added['message'], 'count' => wishlist_count()];
    }
} else {
    $res = ['ok' => false, 'message' => 'Invalid wishlist action.', 'count' => wishlist_count()];
}

if ($isAjax) {
    json_response($res + ['cart_count' => cart_total_qty()], $res['ok'] ? 200 : 400);
}

set_flash($res['ok'] ? 'success' : 'danger', $res['message']);
redirect_to($returnUrl);
