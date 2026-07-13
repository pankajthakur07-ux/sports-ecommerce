<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
global $pdo;

$success = '';
$error   = '';

// Handle add/edit/delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        $pdo->prepare("DELETE FROM products WHERE id=?")->execute([$id]);
        $success = 'Product deleted.';
    } elseif ($action === 'add' || $action === 'edit') {
        $id          = (int)($_POST['id'] ?? 0);
        $name        = sanitize($_POST['name'] ?? '');
        $slug        = sanitize(strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name)));
        $catId       = (int)$_POST['category_id'];
        $desc        = sanitize($_POST['description'] ?? '');
        $price       = (float)$_POST['price'];
        $salePrice   = !empty($_POST['sale_price']) ? (float)$_POST['sale_price'] : null;
        $stock       = (int)$_POST['stock'];
        $brand       = sanitize($_POST['brand'] ?? '');
        $sizes       = sanitize($_POST['sizes'] ?? '');
        $featured    = isset($_POST['featured']) ? 1 : 0;
        $images      = sanitize($_POST['images'] ?? 'placeholder.jpg');

        if (empty($name) || !$price) {
            $error = 'Name and price are required.';
        } else {
            if ($action === 'add') {
                $stmt = $pdo->prepare("INSERT INTO products (category_id,name,slug,description,price,sale_price,stock,brand,sizes,images,featured) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
                $stmt->execute([$catId,$name,$slug,$desc,$price,$salePrice,$stock,$brand,$sizes,$images,$featured]);
                $success = 'Product added successfully!';
            } else {
                $stmt = $pdo->prepare("UPDATE products SET category_id=?,name=?,description=?,price=?,sale_price=?,stock=?,brand=?,sizes=?,images=?,featured=? WHERE id=?");
                $stmt->execute([$catId,$name,$desc,$price,$salePrice,$stock,$brand,$sizes,$images,$featured,$id]);
                $success = 'Product updated successfully!';
            }
        }
    }
}

$editProduct = null;
if (!empty($_GET['edit'])) {
    $editProduct = getProductById((int)$_GET['edit']);
}

// Listing
$search = sanitize($_GET['search'] ?? '');
$where  = $search ? "WHERE p.name LIKE '%$search%' OR p.brand LIKE '%$search%'" : '';
$products = $pdo->query("SELECT p.*, c.name AS cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id $where ORDER BY p.created_at DESC")->fetchAll();
$categories = getCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Products – SportZone Admin</title>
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
      <a href="products.php" class="active"><i class="fas fa-box"></i>Products</a>
      <a href="orders.php"><i class="fas fa-shopping-bag"></i>Orders</a>
      <a href="users.php"><i class="fas fa-users"></i>Users</a>
      <div style="height:1px;background:var(--border);margin:12px 0;"></div>
      <a href="/sports%20e%20commerce/index.php"><i class="fas fa-store"></i>View Store</a>
      <a href="/sports%20e%20commerce/api/auth.php?action=logout" style="color:#ff4757;"><i class="fas fa-sign-out-alt"></i>Logout</a>
    </nav>
  </aside>

  <main class="admin-main">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;">
      <div>
        <h1 style="font-size:1.5rem;font-weight:800;">Products</h1>
        <p style="color:var(--text-secondary);font-size:0.875rem;"><?= count($products) ?> products in database</p>
      </div>
      <button class="btn btn-primary" onclick="toggleForm()"><i class="fas fa-plus"></i> Add Product</button>
    </div>

    <?php if ($success): ?>
      <div class="alert alert-success"><i class="fas fa-check-circle"></i><?= sanitize($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i><?= sanitize($error) ?></div>
    <?php endif; ?>

    <!-- Add/Edit Form -->
    <div id="productForm" style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);padding:28px;margin-bottom:28px;display:<?= $editProduct ? 'block' : 'none' ?>;">
      <h3 style="font-size:1rem;font-weight:700;margin-bottom:20px;padding-bottom:14px;border-bottom:1px solid var(--border);">
        <i class="fas fa-<?= $editProduct ? 'edit' : 'plus' ?>" style="color:var(--accent);margin-right:8px;"></i>
        <?= $editProduct ? 'Edit Product' : 'Add New Product' ?>
      </h3>
      <form method="POST">
        <input type="hidden" name="action" value="<?= $editProduct ? 'edit' : 'add' ?>">
        <?php if ($editProduct): ?>
          <input type="hidden" name="id" value="<?= $editProduct['id'] ?>">
        <?php endif; ?>
        <div class="form-row">
          <div class="form-group">
            <label>Product Name *</label>
            <input type="text" name="name" class="form-control" required value="<?= sanitize($editProduct['name'] ?? '') ?>" placeholder="e.g. Pro Strike Football Boots">
          </div>
          <div class="form-group">
            <label>Category *</label>
            <select name="category_id" class="form-control" required>
              <option value="">Select Category</option>
              <?php foreach($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($editProduct['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= sanitize($cat['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label>Description</label>
          <textarea name="description" class="form-control" rows="3" placeholder="Product description..."><?= sanitize($editProduct['description'] ?? '') ?></textarea>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Price (₹) *</label>
            <input type="number" name="price" class="form-control" required step="0.01" min="0" value="<?= $editProduct['price'] ?? '' ?>" placeholder="999.00">
          </div>
          <div class="form-group">
            <label>Sale Price (₹)</label>
            <input type="number" name="sale_price" class="form-control" step="0.01" min="0" value="<?= $editProduct['sale_price'] ?? '' ?>" placeholder="Leave empty for no sale">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Stock</label>
            <input type="number" name="stock" class="form-control" min="0" value="<?= $editProduct['stock'] ?? 0 ?>">
          </div>
          <div class="form-group">
            <label>Brand</label>
            <input type="text" name="brand" class="form-control" value="<?= sanitize($editProduct['brand'] ?? '') ?>" placeholder="Nike, Adidas, etc.">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Sizes (comma-separated)</label>
            <input type="text" name="sizes" class="form-control" value="<?= sanitize($editProduct['sizes'] ?? '') ?>" placeholder="S,M,L,XL or 6,7,8,9 or One Size">
          </div>
          <div class="form-group">
            <label>Image Filenames (comma-separated)</label>
            <input type="text" name="images" class="form-control" value="<?= sanitize($editProduct['images'] ?? '') ?>" placeholder="image1.jpg,image2.jpg">
          </div>
        </div>
        <label style="display:flex;align-items:center;gap:10px;margin-bottom:20px;cursor:pointer;">
          <input type="checkbox" name="featured" style="accent-color:var(--accent);width:18px;height:18px;" <?= ($editProduct['featured'] ?? 0) ? 'checked' : '' ?>>
          <span>Featured Product (show on homepage)</span>
        </label>
        <div style="display:flex;gap:12px;">
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?= $editProduct ? 'Update Product' : 'Add Product' ?></button>
          <a href="products.php" class="btn btn-ghost"><i class="fas fa-times"></i> Cancel</a>
        </div>
      </form>
    </div>

    <!-- Search -->
    <div style="margin-bottom:20px;">
      <form method="GET" action="products.php" style="display:flex;gap:10px;">
        <input type="text" name="search" class="form-control" placeholder="Search products..." value="<?= sanitize($search) ?>" style="max-width:320px;">
        <button type="submit" class="btn btn-ghost"><i class="fas fa-search"></i> Search</button>
        <?php if ($search): ?><a href="products.php" class="btn btn-outline"><i class="fas fa-times"></i> Clear</a><?php endif; ?>
      </form>
    </div>

    <!-- Table -->
    <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;">
      <div style="overflow-x:auto;">
        <table class="data-table">
          <thead>
            <tr>
              <th>Image</th>
              <th>Product</th>
              <th>Category</th>
              <th>Price</th>
              <th>Stock</th>
              <th>Rating</th>
              <th>Featured</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($products as $p):
              $imgUrl = getProductImageUrl(getFirstImage($p['images']));
            ?>
            <tr>
              <td><img src="<?= $imgUrl ?>" alt="" onerror="this.src='https://via.placeholder.com/40x40/0f1428/ff6b2b?text=P'"></td>
              <td>
                <div style="font-weight:600;font-size:0.875rem;"><?= sanitize(truncate($p['name'],35)) ?></div>
                <div style="font-size:0.72rem;color:var(--text-muted);"><?= sanitize($p['brand']) ?></div>
              </td>
              <td><span class="tag tag-blue"><?= sanitize($p['cat_name'] ?? 'N/A') ?></span></td>
              <td>
                <div style="font-weight:700;color:var(--accent);"><?= formatPrice($p['sale_price'] ?? $p['price']) ?></div>
                <?php if ($p['sale_price']): ?>
                  <div style="font-size:0.72rem;text-decoration:line-through;color:var(--text-muted);"><?= formatPrice($p['price']) ?></div>
                <?php endif; ?>
              </td>
              <td>
                <span style="color:<?= $p['stock'] < 5 ? '#fbbf24' : 'var(--accent2)' ?>;font-weight:600;"><?= $p['stock'] ?></span>
              </td>
              <td>
                <div class="stars" style="font-size:0.75rem;"><?= generateStars($p['rating']) ?></div>
                <div style="font-size:0.7rem;color:var(--text-muted);"><?= $p['reviews_count'] ?> reviews</div>
              </td>
              <td>
                <?php if ($p['featured']): ?>
                  <span class="tag tag-orange"><i class="fas fa-star"></i> Yes</span>
                <?php else: ?>
                  <span style="color:var(--text-muted);font-size:0.8rem;">No</span>
                <?php endif; ?>
              </td>
              <td>
                <div style="display:flex;gap:6px;">
                  <a href="products.php?edit=<?= $p['id'] ?>" class="btn btn-ghost btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                  <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this product?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                    <button type="submit" class="btn btn-sm" style="background:rgba(255,71,87,0.1);color:#ff4757;border:1px solid rgba(255,71,87,0.3);" title="Delete">
                      <i class="fas fa-trash"></i>
                    </button>
                  </form>
                </div>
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
<script>
function toggleForm() {
  const form = document.getElementById('productForm');
  form.style.display = form.style.display === 'none' ? 'block' : 'none';
}
</script>
</body>
</html>
