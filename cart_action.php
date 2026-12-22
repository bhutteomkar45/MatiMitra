<?php
/**
 * MatiMitra Cart & Newsletter Action Controller (CSRF-protected POST)
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/cart_helpers.php';
require_once __DIR__ . '/includes/wishlist_helpers.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect_to(base_url('cart.php'));
}

$isAjax = is_ajax_request();
$returnUrl = safe_return_url((string) ($_POST['return_url'] ?? ''), base_url('cart.php'));

if (!verify_csrf()) {
    if ($isAjax) {
        json_response(['ok' => false, 'message' => 'Security token expired. Please refresh and try again.'], 419);
    }
    set_flash('danger', 'Security token expired. Please try again.');
    redirect_to($returnUrl);
}

$action = strtolower(trim((string) ($_POST['action'] ?? '')));

switch ($action) {
    case 'add':
        $productId = (int) ($_POST['product_id'] ?? 0);
        $variantId = isset($_POST['variant_id']) ? trim((string) $_POST['variant_id']) : null;
        $qtyRaw = $_POST['qty'] ?? '1';
        if (!is_numeric($qtyRaw) || (int) $qtyRaw < 1) {
            $result = ['ok' => false, 'message' => 'Please enter a valid positive quantity.'];
        } else {
            $result = cart_add_item($productId, $variantId, min(99, (int) $qtyRaw));
        }
        break;

    case 'update':
        $key = trim((string) ($_POST['key'] ?? ''));
        $qtyRaw = $_POST['qty'] ?? '1';
        if (!is_numeric($qtyRaw)) {
            $result = ['ok' => false, 'message' => 'Quantity must be a valid number.'];
        } else {
            $result = cart_update_item($key, min(99, (int) $qtyRaw));
        }
        break;

    case 'remove':
        $key = trim((string) ($_POST['key'] ?? ''));
        $result = cart_remove_item($key);
        break;

    case 'save_for_later':
        $key = trim((string) ($_POST['key'] ?? ''));
        if (isset($_SESSION['cart'][$key])) {
            $pid = (int) $_SESSION['cart'][$key]['product_id'];
            if (!wishlist_has($pid)) {
                wishlist_toggle($pid);
            }
            unset($_SESSION['cart'][$key]);
            $result = ['ok' => true, 'message' => 'Item moved to your wishlist.'];
        } else {
            $result = ['ok' => false, 'message' => 'Cart item was not found.'];
        }
        break;

    case 'clear':
        cart_clear();
        $result = ['ok' => true, 'message' => 'Your shopping cart has been cleared.'];
        break;

    case 'apply_coupon':
        $code = (string) ($_POST['coupon_code'] ?? '');
        $result = cart_apply_coupon($code);
        break;

    case 'remove_coupon':
        $_SESSION['coupon_code'] = '';
        $result = ['ok' => true, 'message' => 'Coupon removed from cart.'];
        break;

    case 'newsletter':
        $email = trim((string) ($_POST['email'] ?? ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $result = ['ok' => false, 'message' => 'Please enter a valid email address.'];
        } else {
            if (!in_array(strtolower($email), $_SESSION['newsletter_subscribers'], true)) {
                $_SESSION['newsletter_subscribers'][] = strtolower($email);
            }
            $result = ['ok' => true, 'message' => 'Subscribed ' . $email . ' for seasonal alerts (stored in this demo session only).'];
        }
        break;

    default:
        $result = ['ok' => false, 'message' => 'Unsupported action.'];
}

if ($isAjax) {
    $summary = cart_summary();
    json_response([
        'ok' => $result['ok'],
        'message' => $result['message'],
        'cart_count' => $summary['total_qty'],
        'subtotal' => $summary['subtotal'],
        'grand_total' => $summary['grand_total'],
        'wishlist_count' => wishlist_count(),
    ], $result['ok'] ? 200 : 400);
}

set_flash($result['ok'] ? 'success' : 'danger', $result['message']);
redirect_to($returnUrl);
