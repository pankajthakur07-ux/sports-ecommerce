<?php
/**
 * SportZone – Final Setup
 * Run once at: http://localhost/sports%20e%20commerce/setup.php
 */

// ── DB Config ────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sports_ecommerce');

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Exception $e) {
    die('<h2 style="color:red;font-family:sans-serif;padding:40px">❌ Database connection failed: ' . $e->getMessage() . '<br><br>Make sure XAMPP MySQL is running.</h2>');
}

$steps = [];

// Step 1: Create database & tables
try {
    $sql = file_get_contents(__DIR__ . '/database/sports_ecommerce.sql');
    foreach (explode(';', $sql) as $q) {
        $q = trim($q);
        if ($q) $pdo->exec($q);
    }
    $steps[] = ['ok', 'Database & tables created'];
} catch (Exception $e) {
    $steps[] = ['warn', 'Tables may already exist: ' . $e->getMessage()];
}

$pdo->exec("USE sports_ecommerce");

// Step 2: Update all product images to local files
$productImages = [
    'pro-strike-football-boots'  => 'boot1.jpg',
    'elite-football-jersey'      => 'jersey1.jpg',
    'match-football'             => 'ball1.jpg',
    'air-max-basketball-shoes'   => 'bball1.jpg',
    'nba-style-jersey'           => 'jersey2.jpg',
    'professional-basketball'    => 'bball2.jpg',
    'ultraboost-running-shoes'   => 'run1.jpg',
    'compression-running-tights' => 'run2.jpg',
    'sport-running-watch'        => 'watch1.jpg',
    'pro-cricket-bat'            => 'bat1.jpg',
    'cricket-helmet'             => 'helmet1.jpg',
    'pro-tennis-racket'          => 'racket1.jpg',
    'adjustable-dumbbell-set'    => 'dumbbell1.jpg',
    'yoga-mat-premium'           => 'yoga1.jpg',
    'pull-up-bar'                => 'pullup1.jpg',
];

$categoryImages = [
    'football'   => 'football.jpg',
    'basketball' => 'basketball.jpg',
    'running'    => 'running.jpg',
    'cricket'    => 'cricket.jpg',
    'tennis'     => 'tennis.jpg',
    'fitness'    => 'fitness.jpg',
];

$updated = 0;
foreach ($productImages as $slug => $file) {
    $stmt = $pdo->prepare("UPDATE products SET images = ? WHERE slug = ?");
    $stmt->execute([$file, $slug]);
    $updated += $stmt->rowCount();
}
foreach ($categoryImages as $slug => $file) {
    $pdo->prepare("UPDATE categories SET image = ? WHERE slug = ?")->execute([$file, $slug]);
}
$steps[] = ['ok', "Updated $updated product images + 6 category images to local files"];

// Step 3: Verify images exist locally
$missing = [];
foreach ($productImages as $slug => $file) {
    $path = __DIR__ . '/assets/images/products/' . $file;
    if (!file_exists($path)) $missing[] = $file;
}
if (empty($missing)) {
    $steps[] = ['ok', 'All ' . count($productImages) . ' product images found on server'];
} else {
    $steps[] = ['warn', 'Missing image files: ' . implode(', ', $missing)];
}

// Fetch all products for preview
$products = $pdo->query("SELECT p.name, p.images, p.price, p.sale_price, c.name as cat FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.category_id, p.id")->fetchAll();
$cats = $pdo->query("SELECT name, image FROM categories ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SportZone Setup</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:'Inter',sans-serif;background:#0a0e1a;color:#f0f4ff;min-height:100vh;padding:40px 20px;}
    .container{max-width:900px;margin:0 auto;}
    .logo{font-size:2.2rem;font-weight:900;letter-spacing:3px;text-align:center;margin-bottom:4px;}
    .logo span{color:#ff6b2b;}
    .subtitle{text-align:center;color:#8892b0;font-size:0.9rem;margin-bottom:32px;}
    .section{background:#131929;border:1px solid rgba(255,255,255,0.07);border-radius:16px;padding:28px;margin-bottom:24px;}
    h2{font-size:1.1rem;font-weight:700;margin-bottom:16px;display:flex;align-items:center;gap:10px;}
    .step{display:flex;align-items:center;gap:12px;padding:10px 14px;border-radius:10px;margin-bottom:8px;font-size:0.875rem;}
    .step.ok{background:rgba(0,212,170,0.08);border:1px solid rgba(0,212,170,0.2);color:#00d4aa;}
    .step.warn{background:rgba(255,193,7,0.08);border:1px solid rgba(255,193,7,0.2);color:#fbbf24;}
    .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px;}
    .img-card{background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.07);border-radius:12px;overflow:hidden;}
    .img-card img{width:100%;height:120px;object-fit:cover;display:block;}
    .img-card .lbl{padding:8px 10px;font-size:0.72rem;font-weight:600;color:#8892b0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
    .img-card .lbl .price{color:#ff6b2b;font-weight:700;display:block;font-size:0.75rem;}
    .cred-box{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
    .cred{background:rgba(255,107,43,0.06);border:1px solid rgba(255,107,43,0.2);border-radius:12px;padding:16px;}
    .cred .role{font-size:0.7rem;text-transform:uppercase;letter-spacing:1px;color:#ff6b2b;font-weight:700;margin-bottom:8px;}
    .cred .field{font-size:0.8rem;color:#8892b0;margin-bottom:4px;}
    .cred .val{font-size:0.875rem;color:#f0f4ff;font-weight:600;font-family:monospace;background:rgba(255,255,255,0.05);padding:4px 10px;border-radius:6px;display:inline-block;margin-top:2px;}
    .btn{display:inline-flex;align-items:center;gap:8px;padding:13px 32px;background:linear-gradient(135deg,#ff6b2b,#ff4757);border-radius:50px;color:white;font-weight:700;text-decoration:none;font-size:0.9rem;transition:all 0.3s;}
    .btn:hover{transform:translateY(-2px);box-shadow:0 15px 40px rgba(255,107,43,0.3);}
    .btn-ghost{background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.12);}
    .actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:8px;}
    .divider{height:1px;background:rgba(255,255,255,0.06);margin:16px 0;}
  </style>
</head>
<body>
<div class="container">
  <div class="logo">Sport<span>Zone</span></div>
  <p class="subtitle">Setup Complete — Your sports store is ready!</p>

  <!-- Setup Steps -->
  <div class="section">
    <h2><i class="fas fa-tasks" style="color:#ff6b2b"></i> Setup Status</h2>
    <?php foreach($steps as [$type, $msg]): ?>
    <div class="step <?= $type ?>">
      <i class="fas fa-<?= $type === 'ok' ? 'check-circle' : 'exclamation-triangle' ?>"></i>
      <?= htmlspecialchars($msg) ?>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Login Credentials -->
  <div class="section">
    <h2><i class="fas fa-key" style="color:#ff6b2b"></i> Login Credentials</h2>
    <div class="cred-box">
      <div class="cred">
        <div class="role"><i class="fas fa-user-shield"></i> Admin</div>
        <div class="field">Email</div><div class="val">admin@sports.com</div>
        <div class="field" style="margin-top:8px;">Password</div><div class="val">password</div>
      </div>
      <div class="cred">
        <div class="role"><i class="fas fa-user"></i> Customer</div>
        <div class="field">Email</div><div class="val">john@example.com</div>
        <div class="field" style="margin-top:8px;">Password</div><div class="val">password</div>
      </div>
    </div>
    <div style="margin-top:12px;font-size:0.78rem;color:#4a5568;">
      Coupon Codes: <span style="color:#ff6b2b;font-weight:700;">SPORTS10</span> (10% off) &nbsp;|&nbsp;
      <span style="color:#ff6b2b;font-weight:700;">NEWUSER20</span> (20% off) &nbsp;|&nbsp;
      <span style="color:#ff6b2b;font-weight:700;">FLAT500</span> (₹500 off)
    </div>
  </div>

  <!-- Product Images Preview -->
  <div class="section">
    <h2><i class="fas fa-images" style="color:#ff6b2b"></i> All Products (<?= count($products) ?>)</h2>
    <div class="grid">
      <?php foreach($products as $p):
        $img = '/sports%20e%20commerce/assets/images/products/' . $p['images'];
      ?>
      <div class="img-card">
        <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($p['name']) ?>"
             onerror="this.onerror=null;this.src='https://placehold.co/150x120/131929/ff6b2b?text=IMG'">
        <div class="lbl">
          <?= htmlspecialchars($p['name']) ?>
          <span class="price">₹<?= number_format($p['sale_price'] ?? $p['price'], 0) ?></span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Quick Links -->
  <div class="section">
    <h2><i class="fas fa-rocket" style="color:#ff6b2b"></i> Go to Store</h2>
    <div class="actions">
      <a href="/sports%20e%20commerce/index.php" class="btn"><i class="fas fa-home"></i> Homepage</a>
      <a href="/sports%20e%20commerce/products.php" class="btn btn-ghost"><i class="fas fa-th-large"></i> All Products</a>
      <a href="/sports%20e%20commerce/admin/index.php" class="btn btn-ghost"><i class="fas fa-tachometer-alt"></i> Admin Panel</a>
      <a href="/sports%20e%20commerce/login.php" class="btn btn-ghost"><i class="fas fa-sign-in-alt"></i> Login</a>
    </div>
  </div>
</div>
</body>
</html>
