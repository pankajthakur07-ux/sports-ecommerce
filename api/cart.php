<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/functions.php';

$data   = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $data['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'add':
        $productId = (int)($data['product_id'] ?? 0);
        $quantity  = max(1, (int)($data['quantity'] ?? 1));
        $size      = sanitize($data['size'] ?? '');
        
        if (!$productId) { echo json_encode(['success'=>false,'error'=>'Invalid product']); break; }
        
        $product = getProductById($productId);
        if (!$product) { echo json_encode(['success'=>false,'error'=>'Product not found']); break; }
        if ($product['stock'] < $quantity) { echo json_encode(['success'=>false,'error'=>'Not enough stock']); break; }
        
        addToCart($productId, $quantity, $size);
        echo json_encode(['success'=>true,'message'=>'Added to cart','cart_count'=>getCartCount()]);
        break;

    case 'update':
        $cartId   = (int)($data['cart_id'] ?? 0);
        $quantity = (int)($data['quantity'] ?? 1);
        if (!$cartId) { echo json_encode(['success'=>false,'error'=>'Invalid cart item']); break; }
        updateCartItem($cartId, $quantity);
        echo json_encode(['success'=>true,'cart_count'=>getCartCount(),'cart_total'=>getCartTotal()]);
        break;

    case 'remove':
        $cartId = (int)($data['cart_id'] ?? 0);
        if (!$cartId) { echo json_encode(['success'=>false,'error'=>'Invalid cart item']); break; }
        removeFromCart($cartId);
        echo json_encode(['success'=>true,'cart_count'=>getCartCount(),'cart_total'=>getCartTotal()]);
        break;

    case 'count':
        echo json_encode(['count'=>getCartCount()]);
        break;

    case 'apply_coupon':
        $code  = sanitize($data['code'] ?? '');
        $total = getCartTotal();
        $result = validateCoupon($code, $total);
        if ($result['valid']) {
            $_SESSION['discount']    = $result['discount'];
            $_SESSION['coupon_code'] = $code;
            echo json_encode(['success'=>true,'message'=>'Coupon applied! You save '.formatPrice($result['discount']),'discount'=>$result['discount']]);
        } else {
            echo json_encode(['success'=>false,'message'=>$result['message']]);
        }
        break;

    case 'get':
        $items = getCartItems();
        echo json_encode(['success'=>true,'items'=>$items,'total'=>getCartTotal(),'count'=>getCartCount()]);
        break;

    default:
        echo json_encode(['success'=>false,'error'=>'Unknown action']);
}
