<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

global $pdo;

// Stats
$totalOrders   = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue  = $pdo->query("SELECT SUM(total) FROM orders WHERE status != 'cancelled'")->fetchColumn() ?? 0;
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalUsers    = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();

// Recent orders
$recentOrders = $pdo->query("SELECT o.*, u.name AS customer_name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 8")->fetchAll();

// Monthly revenue (last 6 months)
$monthlyRevenue = $pdo->query("SELECT DATE_FORMAT(created_at,'%b %Y') as month, SUM(total) as revenue, COUNT(*) as orders FROM orders WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) AND status != 'cancelled' GROUP BY YEAR(created_at), MONTH(created_at) ORDER BY created_at")->fetchAll();

// Top products
$topProducts = $pdo->query("SELECT p.name, p.images, SUM(oi.quantity) as sold, SUM(oi.price * oi.quantity) as revenue FROM order_items oi JOIN products p ON oi.product_id = p.id GROUP BY p.id ORDER BY sold DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard – SportZone</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Bebas+Neue&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="/sports%20e%20commerce/assets/css/main.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
<div class="toast-container" id="toastContainer"></div>
<div class="admin-layout">


  <aside class="admin-sidebar">
    <div class="sidebar-header">Sport<span>Zone</span> <span style="font-size:0.7rem;color:var(--text-muted);font-family:var(--font-main);font-weight:500;display:block;margin-top:-4px;">Admin Panel</span></div>
    <nav class="sidebar-nav">
      <a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
      <a href="products.php"><i class="fas fa-box"></i>Products</a>
      <a href="orders.php"><i class="fas fa-shopping-bag"></i>Orders</a>
      <a href="users.php"><i class="fas fa-users"></i>Users</a>
      <div style="height:1px;background:var(--border);margin:12px 0;"></div>
      <a href="/sports%20e%20commerce/index.php"><i class="fas fa-store"></i>View Store</a>
      <a href="/sports%20e%20commerce/api/auth.php?action=logout" style="color:#ff4757;"><i class="fas fa-sign-out-alt"></i>Logout</a>
    </nav>
    <div style="padding:16px 20px;border-top:1px solid var(--border);font-size:0.75rem;color:var(--text-muted);">
      Logged in as<br><strong style="color:var(--accent);"><?= sanitize($_SESSION['user_name']) ?></strong>
    </div>
  </aside>

  <main class="admin-main">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:32px;">
      <div>
        <h1 style="font-size:1.6rem;font-weight:800;">Dashboard</h1>
        <p style="color:var(--text-secondary);font-size:0.875rem;">Welcome back, <?= sanitize($_SESSION['user_name']) ?>! Here's what's happening.</p>
      </div>
      <div style="font-size:0.8rem;color:var(--text-muted);"><?= date('l, F j, Y') ?></div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:32px;">
      <a href="orders.php" style="text-decoration:none;" title="View All Orders">
        <div class="stat-card" style="cursor:pointer;transition:transform 0.2s,box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 40px rgba(255,107,43,0.2)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
          <div class="stat-icon orange"><i class="fas fa-shopping-bag"></i></div>
          <div><div class="stat-value"><?= $totalOrders ?></div><div class="stat-label">Total Orders</div></div>
          <div style="margin-top:8px;font-size:0.72rem;color:var(--accent);font-weight:600;">View Orders →</div>
        </div>
      </a>
      <a href="orders.php" style="text-decoration:none;" title="View Revenue">
        <div class="stat-card" style="cursor:pointer;transition:transform 0.2s,box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 40px rgba(0,212,170,0.2)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
          <div class="stat-icon green"><i class="fas fa-rupee-sign"></i></div>
          <div><div class="stat-value">₹<?= number_format($totalRevenue/1000,1) ?>K</div><div class="stat-label">Total Revenue</div></div>
          <div style="margin-top:8px;font-size:0.72rem;color:var(--accent2);font-weight:600;">View Orders →</div>
        </div>
      </a>
      <a href="products.php" style="text-decoration:none;" title="Manage Products">
        <div class="stat-card" style="cursor:pointer;transition:transform 0.2s,box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 40px rgba(59,130,246,0.2)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
          <div class="stat-icon blue"><i class="fas fa-box"></i></div>
          <div><div class="stat-value"><?= $totalProducts ?></div><div class="stat-label">Products</div></div>
          <div style="margin-top:8px;font-size:0.72rem;color:#3b82f6;font-weight:600;">Manage Products →</div>
        </div>
      </a>
      <a href="users.php" style="text-decoration:none;" title="View Customers">
        <div class="stat-card" style="cursor:pointer;transition:transform 0.2s,box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 40px rgba(139,92,246,0.2)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
          <div class="stat-icon purple"><i class="fas fa-users"></i></div>
          <div><div class="stat-value"><?= $totalUsers ?></div><div class="stat-label">Customers</div></div>
          <div style="margin-top:8px;font-size:0.72rem;color:#8b5cf6;font-weight:600;">View Customers →</div>
        </div>
      </a>
    </div>


    <!-- Charts + Top Products -->
    <div style="display:grid;grid-template-columns:2fr 1fr;gap:24px;margin-bottom:32px;">
      <!-- Revenue Chart -->
      <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);padding:24px;">
        <h3 style="font-size:1rem;font-weight:700;margin-bottom:20px;">Revenue Overview</h3>
        <canvas id="revenueChart" style="max-height:280px;"></canvas>
      </div>
      <!-- Top Products -->
      <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);padding:24px;">
        <h3 style="font-size:1rem;font-weight:700;margin-bottom:20px;">Top Selling Products</h3>
        <?php if (empty($topProducts)): ?>
          <p style="color:var(--text-muted);font-size:0.85rem;text-align:center;padding:20px;">No sales data yet</p>
        <?php else: foreach($topProducts as $tp):
          $imgUrl = getProductImageUrl(getFirstImage($tp['images']));
        ?>
        <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border);">
          <img src="<?= $imgUrl ?>" alt="" style="width:40px;height:40px;object-fit:cover;border-radius:8px;" onerror="this.src='https://via.placeholder.com/40x40/0f1428/ff6b2b?text=P'">
          <div style="flex:1;min-width:0;">
            <div style="font-size:0.8rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= sanitize(truncate($tp['name'],30)) ?></div>
            <div style="font-size:0.72rem;color:var(--text-muted);"><?= $tp['sold'] ?> sold</div>
          </div>
          <div style="font-size:0.85rem;font-weight:700;color:var(--accent);"><?= formatPrice($tp['revenue']) ?></div>
        </div>
        <?php endforeach; endif; ?>
      </div>
    </div>

    <!-- Recent Orders -->
    <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);padding:24px;">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <h3 style="font-size:1rem;font-weight:700;">Recent Orders</h3>
        <a href="orders.php" class="btn btn-ghost btn-sm"><i class="fas fa-arrow-right"></i> View All</a>
      </div>
      <?php if (empty($recentOrders)): ?>
        <p style="color:var(--text-muted);text-align:center;padding:20px;">No orders yet</p>
      <?php else: ?>
      <div style="overflow-x:auto;">
        <table class="data-table">
          <thead>
            <tr>
              <th>Order #</th>
              <th>Customer</th>
              <th>Amount</th>
              <th>Payment</th>
              <th>Status</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($recentOrders as $order): ?>
            <tr>
              <td><span style="color:var(--accent);font-weight:700;font-size:0.8rem;"><?= sanitize($order['order_number']) ?></span></td>
              <td><?= sanitize($order['shipping_name'] ?: ($order['customer_name'] ?? 'Guest')) ?></td>
              <td><strong><?= formatPrice($order['total']) ?></strong></td>
              <td style="text-transform:uppercase;font-size:0.8rem;"><?= sanitize($order['payment_method']) ?></td>
              <td><span class="status-badge status-<?= $order['status'] ?>"><?= $order['status'] ?></span></td>
              <td style="font-size:0.8rem;"><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
              <td>
                <a href="orders.php?edit=<?= $order['id'] ?>" class="btn btn-ghost btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>
  </main>
</div>

<script src="/sports%20e%20commerce/assets/js/main.js"></script>
<script>
// Revenue Chart
const ctx = document.getElementById('revenueChart');
const months = <?= json_encode(array_column($monthlyRevenue, 'month')) ?>;
const revenue = <?= json_encode(array_column($monthlyRevenue, 'revenue')) ?>;
const orders  = <?= json_encode(array_column($monthlyRevenue, 'orders')) ?>;

new Chart(ctx, {
  type: 'bar',
  data: {
    labels: months.length ? months : ['No Data'],
    datasets: [
      {
        label: 'Revenue (₹)',
        data: revenue.length ? revenue : [0],
        backgroundColor: 'rgba(255,107,43,0.7)',
        borderColor: 'rgba(255,107,43,1)',
        borderWidth: 2,
        borderRadius: 8,
        yAxisID: 'y',
      },
      {
        label: 'Orders',
        data: orders.length ? orders : [0],
        type: 'line',
        borderColor: 'rgba(0,212,170,1)',
        backgroundColor: 'rgba(0,212,170,0.1)',
        borderWidth: 2,
        fill: true,
        tension: 0.4,
        yAxisID: 'y1',
        pointBackgroundColor: 'rgba(0,212,170,1)',
        pointRadius: 5,
      }
    ]
  },
  options: {
    responsive: true,
    interaction: { mode: 'index', intersect: false },
    plugins: {
      legend: { labels: { color: '#8892b0', font: { size: 11 } } }
    },
    scales: {
      x: { ticks: { color: '#8892b0' }, grid: { color: 'rgba(255,255,255,0.04)' } },
      y: { ticks: { color: '#8892b0', callback: v => '₹'+v.toLocaleString() }, grid: { color: 'rgba(255,255,255,0.06)' } },
      y1: { position: 'right', ticks: { color: '#00d4aa' }, grid: { display: false } }
    }
  }
});
</script>
</body>
</html>
