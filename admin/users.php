<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
global $pdo;

$users = $pdo->query("SELECT u.*, COUNT(o.id) AS order_count, COALESCE(SUM(o.total),0) AS total_spent FROM users u LEFT JOIN orders o ON u.id = o.user_id GROUP BY u.id ORDER BY u.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Users – SportZone Admin</title>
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
      <a href="orders.php"><i class="fas fa-shopping-bag"></i>Orders</a>
      <a href="users.php" class="active"><i class="fas fa-users"></i>Users</a>
      <div style="height:1px;background:var(--border);margin:12px 0;"></div>
      <a href="/sports%20e%20commerce/index.php"><i class="fas fa-store"></i>View Store</a>
      <a href="/sports%20e%20commerce/api/auth.php?action=logout" style="color:#ff4757;"><i class="fas fa-sign-out-alt"></i>Logout</a>
    </nav>
  </aside>

  <main class="admin-main">
    <div style="margin-bottom:28px;">
      <h1 style="font-size:1.5rem;font-weight:800;">Users</h1>
      <p style="color:var(--text-secondary);font-size:0.875rem;"><?= count($users) ?> registered users</p>
    </div>

    <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;">
      <div style="overflow-x:auto;">
        <table class="data-table">
          <thead>
            <tr>
              <th>Avatar</th>
              <th>Name</th>
              <th>Email</th>
              <th>Role</th>
              <th>Orders</th>
              <th>Total Spent</th>
              <th>Joined</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($users as $u): ?>
            <tr>
              <td>
                <div style="width:36px;height:36px;background:var(--gradient-accent);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.875rem;">
                  <?= strtoupper(substr($u['name'],0,1)) ?>
                </div>
              </td>
              <td><div style="font-weight:600;font-size:0.875rem;"><?= sanitize($u['name']) ?></div></td>
              <td style="font-size:0.8rem;color:var(--text-secondary);"><?= sanitize($u['email']) ?></td>
              <td>
                <?php if ($u['role'] === 'admin'): ?>
                  <span class="tag tag-orange"><i class="fas fa-star"></i> Admin</span>
                <?php else: ?>
                  <span class="tag tag-blue"><i class="fas fa-user"></i> User</span>
                <?php endif; ?>
              </td>
              <td><strong><?= $u['order_count'] ?></strong></td>
              <td><span style="color:var(--accent);font-weight:700;"><?= formatPrice($u['total_spent']) ?></span></td>
              <td style="font-size:0.8rem;"><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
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
