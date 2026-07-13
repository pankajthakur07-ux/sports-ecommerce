<?php
$pageTitle = 'Order Confirmed!';
require_once 'includes/functions.php';

$orderNumber = sanitize($_GET['order'] ?? '');
if (!$orderNumber) { header('Location: index.php'); exit; }

global $pdo;
$stmt = $pdo->prepare("SELECT o.*, u.name AS customer_name FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE o.order_number = ?");
$stmt->execute([$orderNumber]);
$order = $stmt->fetch();

if (!$order) { header('Location: index.php'); exit; }

$items = $pdo->prepare("SELECT oi.*, p.slug FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$items->execute([$order['id']]);
$orderItems = $items->fetchAll();

require_once 'includes/header.php';
?>

<div class="container" style="padding:60px 20px 100px;">
  <div class="success-page">
    <div class="success-card">
      <div class="success-icon"><i class="fas fa-check"></i></div>
      <div class="tag tag-green" style="margin:0 auto 16px;width:fit-content;"><i class="fas fa-check-circle"></i> Order Confirmed</div>
      <h1 style="font-size:1.8rem;font-weight:800;margin-bottom:12px;">Thank You for Your Order!</h1>
      <p style="color:var(--text-secondary);margin-bottom:24px;">Your order has been placed successfully. We'll send you updates via email.</p>

      <div style="background:var(--bg-glass);border:1px solid var(--border);border-radius:var(--radius);padding:20px;margin-bottom:24px;text-align:left;">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;font-size:0.875rem;">
          <div>
            <div style="color:var(--text-muted);font-size:0.75rem;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">Order Number</div>
            <div style="font-weight:700;color:var(--accent);"><?= sanitize($orderNumber) ?></div>
          </div>
          <div>
            <div style="color:var(--text-muted);font-size:0.75rem;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">Order Date</div>
            <div style="font-weight:700;"><?= date('M d, Y', strtotime($order['created_at'])) ?></div>
          </div>
          <div>
            <div style="color:var(--text-muted);font-size:0.75rem;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">Payment Method</div>
            <div style="font-weight:700;text-transform:uppercase;"><?= sanitize($order['payment_method']) ?></div>
          </div>
          <div>
            <div style="color:var(--text-muted);font-size:0.75rem;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">Total Amount</div>
            <div style="font-weight:700;color:var(--accent);font-size:1.1rem;"><?= formatPrice($order['total']) ?></div>
          </div>
        </div>
      </div>

      <!-- Ordered Items -->
      <div style="text-align:left;margin-bottom:24px;">
        <h4 style="font-size:0.9rem;font-weight:700;margin-bottom:12px;color:var(--text-secondary);">ITEMS ORDERED</h4>
        <?php foreach($orderItems as $item): 
          $imgUrl = getProductImageUrl(getFirstImage($item['product_image'] ?? 'placeholder.jpg'));
        ?>
        <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border);">
          <img src="<?= $imgUrl ?>" alt="<?= sanitize($item['product_name']) ?>" style="width:44px;height:44px;object-fit:cover;border-radius:8px;" onerror="this.src='https://via.placeholder.com/44x44/0f1428/ff6b2b?text=Item'">
          <div style="flex:1;">
            <div style="font-size:0.85rem;font-weight:600;"><?= sanitize($item['product_name']) ?></div>
            <div style="font-size:0.72rem;color:var(--text-muted);">Qty: <?= $item['quantity'] ?><?= $item['size'] ? ' | Size: '.$item['size'] : '' ?></div>
          </div>
          <div style="font-size:0.875rem;font-weight:700;color:var(--accent);"><?= formatPrice($item['price'] * $item['quantity']) ?></div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Status Timeline -->
      <div style="margin-bottom:24px;text-align:left;">
        <h4 style="font-size:0.9rem;font-weight:700;margin-bottom:16px;color:var(--text-secondary);">ESTIMATED DELIVERY</h4>
        <div style="display:flex;align-items:center;gap:0;">
          <?php $steps = ['Order Placed','Processing','Shipped','Delivered'];
          foreach($steps as $i => $step): ?>
          <div style="display:flex;flex-direction:column;align-items:center;flex:1;position:relative;">
            <div style="width:32px;height:32px;border-radius:50%;background:<?= $i === 0 ? 'var(--accent)' : 'var(--bg-glass)' ?>;border:2px solid <?= $i === 0 ? 'var(--accent)' : 'var(--border)' ?>;display:flex;align-items:center;justify-content:center;font-size:0.75rem;z-index:1;">
              <?= $i === 0 ? '<i class="fas fa-check"></i>' : ($i+1) ?>
            </div>
            <div style="font-size:0.65rem;color:<?= $i === 0 ? 'var(--accent)' : 'var(--text-muted)' ?>;margin-top:6px;text-align:center;"><?= $step ?></div>
            <?php if ($i < count($steps)-1): ?>
              <div style="position:absolute;top:16px;left:50%;width:100%;height:2px;background:var(--border);z-index:0;"></div>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>
        <div style="text-align:center;margin-top:12px;font-size:0.8rem;color:var(--text-secondary);">Expected delivery in <strong style="color:var(--accent2);">3-5 business days</strong></div>
      </div>

      <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
        <a href="products.php" class="btn btn-primary"><i class="fas fa-shopping-bag"></i> Continue Shopping</a>
        <?php if (isLoggedIn()): ?>
          <a href="account.php" class="btn btn-ghost"><i class="fas fa-box"></i> My Orders</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
