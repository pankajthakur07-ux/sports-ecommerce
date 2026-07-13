<?php
require_once __DIR__ . '/db.php';

// ─── Session ────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ─── Auth Helpers ────────────────────────────────────────
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        header('Location: ' . SITE_URL . '/index.php');
        exit;
    }
}

function getCurrentUser() {
    global $pdo;
    if (!isLoggedIn()) return null;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

// ─── Product Helpers ─────────────────────────────────────
function getProducts($filters = []) {
    global $pdo;
    $where = ['1=1'];
    $params = [];

    if (!empty($filters['category'])) {
        $where[] = 'c.slug = ?';
        $params[] = $filters['category'];
    }
    if (!empty($filters['search'])) {
        $where[] = '(p.name LIKE ? OR p.brand LIKE ? OR p.description LIKE ?)';
        $s = '%' . $filters['search'] . '%';
        $params[] = $s; $params[] = $s; $params[] = $s;
    }
    if (!empty($filters['min_price'])) {
        $where[] = 'p.price >= ?';
        $params[] = $filters['min_price'];
    }
    if (!empty($filters['max_price'])) {
        $where[] = 'p.price <= ?';
        $params[] = $filters['max_price'];
    }
    if (!empty($filters['brand'])) {
        $where[] = 'p.brand = ?';
        $params[] = $filters['brand'];
    }
    if (!empty($filters['featured'])) {
        $where[] = 'p.featured = 1';
    }

    $order = 'p.created_at DESC';
    if (!empty($filters['sort'])) {
        switch ($filters['sort']) {
            case 'price_asc':   $order = 'p.price ASC'; break;
            case 'price_desc':  $order = 'p.price DESC'; break;
            case 'rating':      $order = 'p.rating DESC'; break;
            case 'popular':     $order = 'p.reviews_count DESC'; break;
            case 'newest':      $order = 'p.created_at DESC'; break;
        }
    }

    $limit = $filters['limit'] ?? 12;
    $offset = $filters['offset'] ?? 0;

    $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE " . implode(' AND ', $where) . " 
            ORDER BY $order 
            LIMIT $limit OFFSET $offset";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getProduct($slug) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT p.*, c.name AS category_name, c.slug AS category_slug 
                           FROM products p LEFT JOIN categories c ON p.category_id = c.id 
                           WHERE p.slug = ?");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

function getProductById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getCategories() {
    global $pdo;
    $stmt = $pdo->query("SELECT c.*, COUNT(p.id) AS product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id ORDER BY c.name");
    return $stmt->fetchAll();
}

function getFeaturedProducts($limit = 8) {
    return getProducts(['featured' => true, 'limit' => $limit]);
}

// ─── Cart Helpers ────────────────────────────────────────
function getCartId() {
    if (!isset($_SESSION['cart_session'])) {
        $_SESSION['cart_session'] = session_id();
    }
    return $_SESSION['cart_session'];
}

function getCartItems() {
    global $pdo;
    $userId = $_SESSION['user_id'] ?? null;
    $sessionId = getCartId();

    if ($userId) {
        $stmt = $pdo->prepare("SELECT c.*, p.name, p.price, p.sale_price, p.images, p.stock, p.slug 
                               FROM cart c JOIN products p ON c.product_id = p.id 
                               WHERE c.user_id = ?");
        $stmt->execute([$userId]);
    } else {
        $stmt = $pdo->prepare("SELECT c.*, p.name, p.price, p.sale_price, p.images, p.stock, p.slug 
                               FROM cart c JOIN products p ON c.product_id = p.id 
                               WHERE c.session_id = ?");
        $stmt->execute([$sessionId]);
    }
    return $stmt->fetchAll();
}

function getCartCount() {
    $items = getCartItems();
    return array_sum(array_column($items, 'quantity'));
}

function getCartTotal() {
    $items = getCartItems();
    $total = 0;
    foreach ($items as $item) {
        $price = $item['sale_price'] ?? $item['price'];
        $total += $price * $item['quantity'];
    }
    return $total;
}

function addToCart($productId, $quantity = 1, $size = '') {
    global $pdo;
    $userId = $_SESSION['user_id'] ?? null;
    $sessionId = getCartId();

    // Check if already in cart
    if ($userId) {
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ? AND size = ?");
        $stmt->execute([$userId, $productId, $size]);
    } else {
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE session_id = ? AND product_id = ? AND size = ?");
        $stmt->execute([$sessionId, $productId, $size]);
    }
    $existing = $stmt->fetch();

    if ($existing) {
        $stmt = $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE id = ?");
        $stmt->execute([$quantity, $existing['id']]);
    } else {
        if ($userId) {
            $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity, size) VALUES (?, ?, ?, ?)");
            $stmt->execute([$userId, $productId, $quantity, $size]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO cart (session_id, product_id, quantity, size) VALUES (?, ?, ?, ?)");
            $stmt->execute([$sessionId, $productId, $quantity, $size]);
        }
    }
    return true;
}

function updateCartItem($cartId, $quantity) {
    global $pdo;
    if ($quantity <= 0) {
        $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ?");
        $stmt->execute([$cartId]);
    } else {
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $stmt->execute([$quantity, $cartId]);
    }
}

function removeFromCart($cartId) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ?");
    $stmt->execute([$cartId]);
}

function clearCart() {
    global $pdo;
    $userId = $_SESSION['user_id'] ?? null;
    $sessionId = getCartId();
    if ($userId) {
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$userId]);
    } else {
        $stmt = $pdo->prepare("DELETE FROM cart WHERE session_id = ?");
        $stmt->execute([$sessionId]);
    }
}

// ─── Coupon Helpers ──────────────────────────────────────
function validateCoupon($code, $orderTotal) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM coupons WHERE code = ? AND is_active = 1 AND (expires_at IS NULL OR expires_at >= CURDATE()) AND (max_uses IS NULL OR used_count < max_uses)");
    $stmt->execute([$code]);
    $coupon = $stmt->fetch();
    if (!$coupon) return ['valid' => false, 'message' => 'Invalid or expired coupon code.'];
    if ($orderTotal < $coupon['min_order']) return ['valid' => false, 'message' => 'Minimum order of ₹' . number_format($coupon['min_order'], 2) . ' required.'];
    
    $discount = $coupon['discount_type'] === 'percentage'
        ? ($orderTotal * $coupon['discount_value'] / 100)
        : $coupon['discount_value'];
    return ['valid' => true, 'coupon' => $coupon, 'discount' => $discount];
}

// ─── Order Helpers ───────────────────────────────────────
function createOrder($data) {
    global $pdo;
    $orderNumber = 'ORD-' . strtoupper(uniqid());
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, order_number, subtotal, discount, shipping, total, payment_method, coupon_code, shipping_name, shipping_email, shipping_phone, shipping_address, shipping_city, shipping_state, shipping_zip, notes) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([
        $data['user_id'], $orderNumber, $data['subtotal'], $data['discount'],
        $data['shipping'], $data['total'], $data['payment_method'], $data['coupon_code'] ?? '',
        $data['name'], $data['email'], $data['phone'], $data['address'],
        $data['city'], $data['state'], $data['zip'], $data['notes'] ?? ''
    ]);
    return ['id' => $pdo->lastInsertId(), 'order_number' => $orderNumber];
}

// ─── Format Helpers ──────────────────────────────────────
function formatPrice($price) {
    return '₹' . number_format($price, 2);
}

function getProductImages($imagesStr) {
    return explode(',', $imagesStr);
}

function getFirstImage($imagesStr) {
    $imgs = getProductImages($imagesStr);
    return trim($imgs[0]);
}

function getProductSizes($sizesStr) {
    return array_map('trim', explode(',', $sizesStr));
}

function truncate($text, $length = 100) {
    return strlen($text) > $length ? substr($text, 0, $length) . '...' : $text;
}

function generateStars($rating) {
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $rating) $html .= '<i class="fas fa-star"></i>';
        elseif ($i - 0.5 <= $rating) $html .= '<i class="fas fa-star-half-alt"></i>';
        else $html .= '<i class="far fa-star"></i>';
    }
    return $html;
}

function getProductImageUrl($image) {
    if (empty($image)) return 'https://placehold.co/600x600/0f1428/ff6b2b?text=No+Image';
    if (str_starts_with($image, 'http')) return $image;        // full external URL
    if (str_starts_with($image, '/'))   return $image;        // already absolute path
    return '/sports%20e%20commerce/assets/images/products/' . $image; // plain filename
}

function getCategoryImageUrl($image) {
    if (empty($image)) return 'https://placehold.co/600x400/0f1428/ff6b2b?text=Category';
    if (str_starts_with($image, 'http')) return $image;
    if (str_starts_with($image, '/'))   return $image;
    return '/sports%20e%20commerce/assets/images/categories/' . $image;
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
