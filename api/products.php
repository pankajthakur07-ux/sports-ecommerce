<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/functions.php';

$data   = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $data['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'add_review':
        if (!isLoggedIn()) { echo json_encode(['success'=>false,'error'=>'Login required']); exit; }
        $productId = (int)($_POST['product_id'] ?? 0);
        $rating    = (int)($_POST['rating'] ?? 0);
        $comment   = sanitize($_POST['comment'] ?? '');
        if (!$productId || $rating < 1 || $rating > 5) { echo json_encode(['success'=>false,'error'=>'Invalid data']); exit; }
        global $pdo;
        // Check if user already reviewed
        $check = $pdo->prepare("SELECT id FROM reviews WHERE product_id=? AND user_id=?");
        $check->execute([$productId, $_SESSION['user_id']]);
        if ($check->fetch()) {
            header('Location: ' . $_SERVER['HTTP_REFERER'] . '&review_error=already_reviewed');
            exit;
        }
        $pdo->prepare("INSERT INTO reviews (product_id,user_id,rating,comment) VALUES (?,?,?,?)")
            ->execute([$productId, $_SESSION['user_id'], $rating, $comment]);
        // Update product rating
        $avg = $pdo->prepare("SELECT AVG(rating) as avg, COUNT(*) as cnt FROM reviews WHERE product_id=?");
        $avg->execute([$productId]);
        $stats = $avg->fetch();
        $pdo->prepare("UPDATE products SET rating=?, reviews_count=? WHERE id=?")
            ->execute([round($stats['avg'],1), $stats['cnt'], $productId]);
        header('Location: ' . $_SERVER['HTTP_REFERER'] . (str_contains($_SERVER['HTTP_REFERER'], '?') ? '&' : '?') . 'review_success=1#reviews');
        exit;

    case 'search':
        $query = sanitize($data['q'] ?? '');
        if (strlen($query) < 2) { echo json_encode(['results'=>[]]); break; }
        $results = getProducts(['search'=>$query,'limit'=>5]);
        $simplified = array_map(fn($p) => [
            'id'    => $p['id'],
            'name'  => $p['name'],
            'slug'  => $p['slug'],
            'price' => formatPrice($p['sale_price'] ?? $p['price']),
            'image' => getProductImageUrl(getFirstImage($p['images'])),
        ], $results);
        echo json_encode(['results'=>$simplified]);
        break;

    default:
        echo json_encode(['success'=>false,'error'=>'Unknown action']);
}
