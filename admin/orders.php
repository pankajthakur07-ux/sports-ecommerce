<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
global $pdo;

$success = '';
$error = '';

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_status') {
        $id     = (int)$_POST['order_id'];
        $status = sanitize($_POST['status']);
        $allowed = ['pending','processing','shipped','delivered','cancelled'];
        if (in_array($status, $allowed)) {
            $pdo->prepare("UPDATE orders SET status=? WHERE id=?")->execute([$status, $id]);
            $success = 'Order status updated!';
        }
    }
}

// View order
$viewOrder = null;
$viewItems = [];
if (!empty($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT o.*, u.name AS customer_name FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE o.id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $viewOrder = $stmt->fetch();
    if ($viewOrder) {
        $itemStmt = $pdo->prepare("SELECT oi.*, p.slug FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id=?");
        $itemStmt->execute([$viewOrder['id']]);
        $viewItems = $itemStmt->fetchAll();
    }
}

// Filters
$statusFilter = sanitize($_GET['status'] ?? '');
$where = $statusFilter ? "WHERE o.status = '$statusFilter'" : '';
$orders = $pdo->query("SELECT o.*, u.name AS customer_name FROM orders o LEFT JOIN users u ON o.user_id = u.id $where ORDER BY o.created_at DESC LIMIT 50")->fetchAll();

$statuses = ['','pending','processing','shipped','delivered','cancelled'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Orders – SportZone Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Bebas+Neue&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="/sports%20e%20commerce/assets/css/main.css">
</head>
<body>
<div class="toast-container" id="toastContainer"></div>
<div class="admin-layout">
  <aside class="admin-sidebar">
    <div class="sidebar-header">Sport<span>Zone</span></div>
    <nav class="sidebar-nav">
      <a href="index.php"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
      <a href="products.php"><i class="fas fa-box"></i>Products</a>
      <a href="orders.php" class="active"><i class="fas fa-shopping-bag"></i>Orders</a>
      <a href="users.php"><i class="fas fa-users"></i>Users</a>
      <div style="height:1px;background:var(--border);margin:12px 0;"></div>
      <a href="/sports%20e%20commerce/index.php"><i class="fas fa-store"></i>View Store</a>
      <a href="/sports%20e%20commerce/api/auth.php?action=logout" style="color:#ff4757;"><i class="fas fa-sign-out-alt"></i>Logout</a>
    </nav>
  </aside>

  <main class="admin-main">
    <div style="margin-bottom:28px;">
      <h1 style="font-size:1.5rem;font-weight:800;">Orders</h1>
      <p style="color:var(--text-secondary);font-size:0.875rem;"><?= count($orders) ?> orders</p>
    </div>

    <?php if ($success): ?>
      <div class="alert alert-success"><i class="fas fa-check-circle"></i><?= sanitize($success) ?></div>
    <?php endif; ?>

    <!-- View Order Detail -->
    <?php if ($viewOrder): ?>
    <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);padding:28px;margin-bottom:28px;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--border);">
        <h3 style="font-size:1rem;font-weight:700;"><i class="fas fa-eye" style="color:var(--accent);margin-right:8px;"></i>Order Details – <?= sanitize($viewOrder['order_number']) ?></h3>
        <a href="orders.php" class="btn btn-ghost btn-sm"><i class="fas fa-times"></i> Close</a>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:20px;">
        <div>
          <h4 style="font-size:0.8rem;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);margin-bottom:10px;">Customer Info</h4>
          <p><?= sanitize($viewOrder['shipping_name']) ?></p>
          <p style="color:var(--text-secondary);font-size:0.875rem;"><?= sanitize($viewOrder['shipping_email']) ?></p>
          <p style="color:var(--text-secondary);font-size:0.875rem;"><?= sanitize($viewOrder['shipping_phone']) ?></p>
        </div>
        <div>
          <h4 style="font-size:0.8rem;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);margin-bottom:10px;">Shipping Address</h4>
          <p style="color:var(--text-secondary);font-size:0.875rem;line-height:1.6;"><?= sanitize($viewOrder['shipping_address']) ?>, <?= sanitize($viewOrder['shipping_city']) ?>, <?= sanitize($viewOrder['shipping_state']) ?> – <?= sanitize($viewOrder['shipping_zip']) ?></p>
        </div>
        <div>
          <h4 style="font-size:0.8rem;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);margin-bottom:10px;">Payment</h4>
          <p style="text-transform:uppercase;font-weight:600;"><?= sanitize($viewOrder['payment_method']) ?></p>
          <span class="status-badge status-<?= $viewOrder['payment_status'] ?>"><?= $viewOrder['payment_status'] ?></span>
        </div>
        <div>
          <h4 style="font-size:0.8rem;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);margin-bottom:10px;">Update Status</h4>
          <form method="POST" style="display:flex;gap:8px;">
            <input type="hidden" name="action" value="update_status">
            <input type="hidden" name="order_id" value="<?= $viewOrder['id'] ?>">
            <select name="status" class="form-control" style="width:auto;">
              <?php foreach(['pending','processing','shipped','delivered','cancelled'] as $s): ?>
                <option value="<?= $s ?>" <?= $viewOrder['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
              <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> Update</button>
          </form>
        </div>
      </div>
      <!-- Items -->
      <h4 style="font-size:0.8rem;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);margin-bottom:12px;">Order Items</h4>
      <table class="data-table" style="margin-bottom:16px;">
        <thead><tr><th>Product</th><th>Size</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
        <tbody>
          <?php foreach($viewItems as $item): ?>
          <tr>
            <td><div style="font-size:0.875rem;font-weight:600;"><?= sanitize($item['product_name']) ?></div></td>
            <td><?= sanitize($item['size'] ?: 'N/A') ?></td>
            <td><?= $item['quantity'] ?></td>
            <td><?= formatPrice($item['price']) ?></td>
            <td><strong><?= formatPrice($item['price'] * $item['quantity']) ?></strong></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <div style="text-align:right;">
        <div class="summary-row" style="justify-content:flex-end;gap:40px;"><span>Subtotal:</span><span><?= formatPrice($viewOrder['subtotal']) ?></span></div>
        <?php if ($viewOrder['discount']): ?><div class="summary-row" style="justify-content:flex-end;gap:40px;"><span style="color:var(--accent2);">Discount:</span><span style="color:var(--accent2);">-<?= formatPrice($viewOrder['discount']) ?></span></div><?php endif; ?>
        <div class="summary-row" style="justify-content:flex-end;gap:40px;"><span>Shipping:</span><span><?= $viewOrder['shipping'] == 0 ? 'FREE' : formatPrice($viewOrder['shipping']) ?></span></div>
        <div class="summary-row total" style="justify-content:flex-end;gap:40px;"><span>Total:</span><span><?= formatPrice($viewOrder['total']) ?></span></div>
      </div>
    </div>
    <?php endif; ?>

    <!-- Status Filter -->
    <div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap;">
      <?php foreach($statuses as $s): ?>
        <a href="orders.php<?= $s ? '?status='.$s : '' ?>" class="btn btn-sm <?= $statusFilter === $s ? 'btn-primary' : 'btn-ghost' ?>" style="text-transform:capitalize;">
          <?= $s ?: 'All Orders' ?>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Orders Table -->
    <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;">
      <div style="overflow-x:auto;">
        <table class="data-table">
          <thead>
            <tr>
              <th>Order #</th>
              <th>Customer</th>
              <th>Items</th>
              <th>Total</th>
              <th>Payment</th>
              <th>Status</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($orders as $order):
              $itemCount = $pdo->prepare("SELECT SUM(quantity) FROM order_items WHERE order_id=?");
              $itemCount->execute([$order['id']]);
              $items = $itemCount->fetchColumn();
            ?>
            <tr>
              <td><span style="color:var(--accent);font-weight:700;font-size:0.8rem;"><?= sanitize($order['order_number']) ?></span></td>
              <td>
                <div style="font-size:0.875rem;font-weight:600;"><?= sanitize($order['shipping_name'] ?: ($order['customer_name'] ?? 'Guest')) ?></div>
                <div style="font-size:0.72rem;color:var(--text-muted);"><?= sanitize($order['shipping_email']) ?></div>
              </td>
              <td><?= $items ?? 0 ?> items</td>
              <td><strong><?= formatPrice($order['total']) ?></strong></td>
              <td style="text-transform:uppercase;font-size:0.8rem;"><?= sanitize($order['payment_method']) ?></td>
              <td><span class="status-badge status-<?= $order['status'] ?>"><?= $order['status'] ?></span></td>
              <td style="font-size:0.8rem;"><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
              <td>
                <a href="orders.php?edit=<?= $order['id'] ?>" class="btn btn-ghost btn-sm" title="View"><i class="fas fa-eye"></i></a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>
<script src="/sports%20e%20commerce/assets/js/main.js"></script>
</body>
</html>
