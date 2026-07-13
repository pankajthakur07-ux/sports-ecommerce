<?php
$pageTitle = 'Shop';
require_once 'includes/functions.php';

// Filters
$filters = [];
if (!empty($_GET['category'])) $filters['category'] = sanitize($_GET['category']);
if (!empty($_GET['search']))   $filters['search']   = sanitize($_GET['search']);
if (!empty($_GET['min_price'])) $filters['min_price'] = (float)$_GET['min_price'];
if (!empty($_GET['max_price'])) $filters['max_price'] = (float)$_GET['max_price'];
if (!empty($_GET['brand']))    $filters['brand']    = sanitize($_GET['brand']);
if (!empty($_GET['featured'])) $filters['featured'] = true;
$filters['sort'] = sanitize($_GET['sort'] ?? 'newest');

// Pagination
$perPage = 12;
$page    = max(1, (int)($_GET['page'] ?? 1));
$filters['limit']  = $perPage;
$filters['offset'] = ($page - 1) * $perPage;

$products   = getProducts($filters);
$categories = getCategories();

// Count for pagination
$countFilters = $filters;
unset($countFilters['limit'], $countFilters['offset']);
$countFilters['limit'] = 9999;
$allProducts = getProducts($countFilters);
$totalProducts = count($allProducts);
$totalPages = ceil($totalProducts / $perPage);

// Brands
global $pdo;
$brands = $pdo->query("SELECT DISTINCT brand FROM products WHERE brand IS NOT NULL ORDER BY brand")->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = !empty($filters['category']) ? ucfirst($filters['category']) . ' Equipment' : 'Shop All Products';
require_once 'includes/header.php';
?>

<div class="container" style="padding-top:30px;">
  <!-- Breadcrumb -->
  <div class="breadcrumb">
    <a href="index.php">Home</a>
    <i class="fas fa-chevron-right"></i>
    <span>Shop</span>
    <?php if (!empty($filters['category'])): ?>
      <i class="fas fa-chevron-right"></i>
      <span><?= sanitize(ucfirst($filters['category'])) ?></span>
    <?php endif; ?>
  </div>

  <div style="display:grid;grid-template-columns:260px 1fr;gap:32px;align-items:start;padding:20px 0 60px;">

    <!-- Filter Sidebar -->
    <aside class="filter-sidebar">
      <h3 style="font-size:1rem;font-weight:700;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--border);">
        <i class="fas fa-sliders-h" style="color:var(--accent);margin-right:8px;"></i> Filters
      </h3>

      <form id="filterForm" method="GET" action="products.php">
        <?php if (!empty($filters['search'])): ?>
          <input type="hidden" name="search" value="<?= sanitize($filters['search']) ?>">
        <?php endif; ?>

        <!-- Category -->
        <div class="filter-group">
          <h4>Category</h4>
          <label class="filter-option">
            <input type="radio" name="category" value="" <?= empty($filters['category']) ? 'checked' : '' ?> onchange="this.form.submit()">
            <span>All Categories</span>
          </label>
          <?php foreach($categories as $cat): ?>
          <label class="filter-option">
            <input type="radio" name="category" value="<?= $cat['slug'] ?>" <?= ($filters['category'] ?? '') === $cat['slug'] ? 'checked' : '' ?> onchange="this.form.submit()">
            <span><?= sanitize($cat['name']) ?> <small style="color:var(--text-muted);">(<?= $cat['product_count'] ?>)</small></span>
          </label>
          <?php endforeach; ?>
        </div>

        <!-- Price Range -->
        <div class="filter-group">
          <h4>Price Range</h4>
          <div class="price-range">
            <input type="range" id="priceRange" name="max_price" min="0" max="20000" step="500" value="<?= $filters['max_price'] ?? 20000 ?>" oninput="document.getElementById('priceMax').textContent='₹'+parseInt(this.value).toLocaleString()">
            <div class="price-display">
              <span>₹0</span>
              <span id="priceMax">₹<?= number_format($filters['max_price'] ?? 20000) ?></span>
            </div>
          </div>
          <button type="submit" class="btn btn-ghost btn-sm btn-full" style="margin-top:12px;">Apply Price</button>
        </div>

        <!-- Brand -->
        <div class="filter-group">
          <h4>Brand</h4>
          <label class="filter-option">
            <input type="radio" name="brand" value="" <?= empty($filters['brand']) ? 'checked' : '' ?> onchange="this.form.submit()">
            <span>All Brands</span>
          </label>
          <?php foreach($brands as $brand): ?>
          <label class="filter-option">
            <input type="radio" name="brand" value="<?= sanitize($brand) ?>" <?= ($filters['brand'] ?? '') === $brand ? 'checked' : '' ?> onchange="this.form.submit()">
            <span><?= sanitize($brand) ?></span>
          </label>
          <?php endforeach; ?>
        </div>

        <!-- Clear -->
        <a href="products.php" class="btn btn-outline btn-sm btn-full">
          <i class="fas fa-times"></i> Clear Filters
        </a>
      </form>
    </aside>

    <!-- Products Area -->
    <main>
      <!-- Sort Bar -->
      <div class="sort-bar">
        <div class="results-count">
          Showing <span><?= count($products) ?></span> of <span><?= $totalProducts ?></span> products
          <?php if (!empty($filters['category'])): ?>
            in <strong style="color:var(--accent);"><?= sanitize(ucfirst($filters['category'])) ?></strong>
          <?php endif; ?>
        </div>
        <div style="display:flex;align-items:center;gap:12px;">
          <div class="view-toggle">
            <button data-view="grid" class="active" title="Grid View"><i class="fas fa-th"></i></button>
            <button data-view="list" title="List View"><i class="fas fa-list"></i></button>
          </div>
          <select class="form-control" style="width:auto;padding:8px 14px;" onchange="updateSort(this.value)">
            <?php $sorts = ['newest'=>'Newest First','popular'=>'Most Popular','rating'=>'Top Rated','price_asc'=>'Price: Low to High','price_desc'=>'Price: High to Low']; ?>
            <?php foreach($sorts as $val => $label): ?>
              <option value="<?= $val ?>" <?= $filters['sort'] === $val ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <!-- Products Grid -->
      <?php if (empty($products)): ?>
        <div class="empty-state">
          <i class="fas fa-search"></i>
          <h3>No Products Found</h3>
          <p>Try adjusting your filters or search terms</p>
          <a href="products.php" class="btn btn-primary">Clear All Filters</a>
        </div>
      <?php else: ?>
      <div class="products-grid" id="productsGrid">
        <?php foreach($products as $i => $p):
          $img = getFirstImage($p['images']);
          $imgUrl = getProductImageUrl($img);
          $effectivePrice = $p['sale_price'] ?? $p['price'];
          $discount = $p['sale_price'] ? round((($p['price'] - $p['sale_price']) / $p['price']) * 100) : 0;
        ?>
        <div class="product-card animate-fade-up animate-delay-<?= ($i % 4) + 1 ?>">
          <div class="img-wrap">
            <img src="<?= $imgUrl ?>" alt="<?= sanitize($p['name']) ?>" loading="lazy"
                 onerror="this.src='https://via.placeholder.com/400x400/0f1428/ff6b2b?text=<?= urlencode($p['name']) ?>'">
            <?php if ($discount > 0): ?>
              <div class="badge-sale"><?= $discount ?>% OFF</div>
            <?php endif; ?>
            <?php if ($p['stock'] < 5 && $p['stock'] > 0): ?>
              <div style="position:absolute;top:12px;right:12px;background:rgba(251,191,36,0.15);color:#fbbf24;border:1px solid rgba(251,191,36,0.3);font-size:0.65rem;font-weight:700;padding:3px 8px;border-radius:50px;text-transform:uppercase;">Low Stock</div>
            <?php endif; ?>
            <div class="quick-actions">
              <button class="btn btn-primary btn-sm" style="flex:1;" onclick="addToCart(<?= $p['id'] ?>, 1, '')">
                <i class="fas fa-cart-plus"></i> Add to Cart
              </button>
              <a href="product-detail.php?slug=<?= $p['slug'] ?>" class="btn btn-ghost btn-sm">
                <i class="fas fa-eye"></i>
              </a>
            </div>
          </div>
          <div class="body">
            <div class="category"><?= sanitize($p['category_name'] ?? '') ?></div>
            <a href="product-detail.php?slug=<?= $p['slug'] ?>" class="name"><?= sanitize($p['name']) ?></a>
            <div class="brand"><?= sanitize($p['brand']) ?></div>
            <div class="rating">
              <div class="stars"><?= generateStars($p['rating']) ?></div>
              <span class="count">(<?= $p['reviews_count'] ?>)</span>
            </div>
            <div class="price-row">
              <span class="price"><?= formatPrice($effectivePrice) ?></span>
              <?php if ($p['sale_price']): ?>
                <span class="original-price"><?= formatPrice($p['price']) ?></span>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Pagination -->
      <?php if ($totalPages > 1): ?>
      <div class="pagination">
        <?php if ($page > 1): ?>
          <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>" class="page-btn"><i class="fas fa-chevron-left"></i></a>
        <?php endif; ?>
        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
          <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>" class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($page < $totalPages): ?>
          <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>" class="page-btn"><i class="fas fa-chevron-right"></i></a>
        <?php endif; ?>
      </div>
      <?php endif; ?>
      <?php endif; ?>
    </main>
  </div>
</div>

<script>
function updateSort(value) {
  const url = new URL(window.location);
  url.searchParams.set('sort', value);
  url.searchParams.delete('page');
  window.location = url.toString();
}
async function addToCart(id, qty, size) {
  const res = await fetch('/sports%20e%20commerce/api/cart.php', {
    method:'POST', headers:{'Content-Type':'application/json'},
    body: JSON.stringify({action:'add', product_id:id, quantity:qty, size:size})
  });
  const data = await res.json();
  showToast(data.success ? 'Added to cart!' : (data.error||'Error'), data.success ? 'success':'error');
  if(data.success) updateCartBadge(data.cart_count);
}
</script>

<?php require_once 'includes/footer.php'; ?>
