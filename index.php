<?php
$pageTitle = 'Home';
$pageDesc = 'SportZone – India\'s #1 online sports store. Shop premium football, basketball, running, cricket gear and more with free delivery.';
require_once 'includes/functions.php';
$featuredProducts = getFeaturedProducts(8);
$categories = getCategories();
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid-lines"></div>
  <div class="container">
    <div class="hero-content animate-fade-up">
      <div class="hero-badge">
        <i class="fas fa-fire"></i> Summer Sale – Up to 40% Off
      </div>
      <h1>Play Hard.<br><span class="highlight">Win Harder.</span></h1>
      <p>Gear up with world-class sports equipment from top brands. From training to championship – we have everything you need to perform at your best.</p>
      <div class="hero-btns">
        <a href="products.php" class="btn btn-primary btn-lg">
          <i class="fas fa-shopping-bag"></i> Shop Now
        </a>
        <a href="products.php?featured=1" class="btn btn-outline btn-lg">
          <i class="fas fa-star"></i> Featured Gear
        </a>
      </div>
      <div class="hero-stats">
        <div class="stat-item">
          <span class="stat-num">50K+</span>
          <span class="stat-label">Happy Athletes</span>
        </div>
        <div class="stat-item">
          <span class="stat-num">200+</span>
          <span class="stat-label">Premium Brands</span>
        </div>
        <div class="stat-item">
          <span class="stat-num">99%</span>
          <span class="stat-label">Satisfaction Rate</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Features Strip -->
<section class="section-sm" style="background:var(--bg-secondary);border-top:1px solid var(--border);border-bottom:1px solid var(--border);">
  <div class="container">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px;">
      <?php $features = [
        ['icon'=>'fas fa-shipping-fast','title'=>'Free Shipping','desc'=>'On orders above ₹999'],
        ['icon'=>'fas fa-shield-alt','title'=>'Secure Payment','desc'=>'100% safe & encrypted'],
        ['icon'=>'fas fa-undo','title'=>'30-Day Returns','desc'=>'Easy return policy'],
        ['icon'=>'fas fa-headset','title'=>'24/7 Support','desc'=>'Expert sports advice'],
      ]; foreach($features as $f): ?>
      <div style="display:flex;align-items:center;gap:16px;">
        <div style="width:52px;height:52px;background:rgba(255,107,43,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;color:var(--accent);font-size:1.3rem;flex-shrink:0;">
          <i class="<?= $f['icon'] ?>"></i>
        </div>
        <div>
          <div style="font-weight:700;font-size:0.9rem;margin-bottom:2px;"><?= $f['title'] ?></div>
          <div style="font-size:0.78rem;color:var(--text-secondary);"><?= $f['desc'] ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Categories -->
<section class="section">
  <div class="container">
    <div class="section-header animate-fade-up">
      <span class="label">Browse By Sport</span>
      <h2>Shop by Category</h2>
      <p>Find the perfect gear for every sport and activity you love</p>
    </div>
    <div class="categories-grid">
      <?php
      $catIcons = ['football'=>'fas fa-futbol','basketball'=>'fas fa-basketball-ball','running'=>'fas fa-running','cricket'=>'fas fa-baseball-ball','tennis'=>'fas fa-table-tennis','fitness'=>'fas fa-dumbbell'];
      $catColors = ['football'=>'#ff6b2b','basketball'=>'#ff8c52','running'=>'#00d4aa','cricket'=>'#fbbf24','tennis'=>'#60a5fa','fitness'=>'#a78bfa'];
      foreach($categories as $i => $cat):
        $icon = $catIcons[$cat['slug']] ?? 'fas fa-sports';
        $color = $catColors[$cat['slug']] ?? '#ff6b2b';
      ?>
      <a href="products.php?category=<?= $cat['slug'] ?>" class="category-card animate-fade-up animate-delay-<?= ($i % 4) + 1 ?>">
        <div style="width:100%;height:100%;background:linear-gradient(135deg,#0f1428,#1a2040);display:flex;align-items:center;justify-content:center;font-size:4rem;color:<?= $color ?>;opacity:0.3;">
          <i class="<?= $icon ?>"></i>
        </div>
        <div class="overlay">
          <div class="cat-icon" style="background:linear-gradient(135deg,<?= $color ?>,<?= $color ?>99);">
            <i class="<?= $icon ?>"></i>
          </div>
          <h3><?= sanitize($cat['name']) ?></h3>
          <span><?= $cat['product_count'] ?> Products</span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Featured Products -->
<section class="section" style="background:var(--bg-secondary);">
  <div class="container">
    <div class="section-header animate-fade-up">
      <span class="label">Hand-Picked</span>
      <h2>Featured Products</h2>
      <p>Our best-selling sports equipment chosen by professional athletes</p>
    </div>
    <?php if (empty($featuredProducts)): ?>
      <div class="empty-state">
        <i class="fas fa-box-open"></i>
        <h3>No Products Yet</h3>
        <p>Check back soon for amazing products!</p>
      </div>
    <?php else: ?>
    <div class="products-grid">
      <?php foreach($featuredProducts as $i => $p):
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
          <?php if ($p['featured']): ?>
            <div class="badge-featured"><i class="fas fa-star"></i> Featured</div>
          <?php endif; ?>
          <div class="quick-actions">
            <button class="btn btn-primary btn-sm" style="flex:1;" onclick="addToCartQuick(<?= $p['id'] ?>)">
              <i class="fas fa-cart-plus"></i> Add to Cart
            </button>
            <a href="product-detail.php?slug=<?= $p['slug'] ?>" class="btn btn-ghost btn-sm">
              <i class="fas fa-eye"></i>
            </a>
          </div>
        </div>
        <div class="body">
          <div class="category"><?= sanitize($p['category_name'] ?? 'Sports') ?></div>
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
    <div class="text-center" style="margin-top:40px;">
      <a href="products.php" class="btn btn-outline btn-lg">
        <i class="fas fa-th-large"></i> View All Products
      </a>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- Promo Banner -->
<section class="section">
  <div class="container">
    <div style="background:linear-gradient(135deg,rgba(255,107,43,0.1),rgba(0,212,170,0.08));border:1px solid var(--border);border-radius:24px;padding:60px;display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center;">
      <div>
        <div class="hero-badge" style="margin-bottom:20px;width:fit-content;"><i class="fas fa-tag"></i> Limited Time Offer</div>
        <h2 style="font-size:2.5rem;font-weight:900;margin-bottom:16px;">Get 20% Off<br>Your First Order</h2>
        <p style="color:var(--text-secondary);margin-bottom:28px;">Use code <strong style="color:var(--accent2);background:rgba(0,212,170,0.1);padding:4px 10px;border-radius:6px;">NEWUSER20</strong> at checkout. Valid for new customers only.</p>
        <a href="register.php" class="btn btn-primary btn-lg"><i class="fas fa-gift"></i> Claim Offer</a>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <?php foreach(array_slice($featuredProducts, 0, 4) as $p):
          $imgUrl = getProductImageUrl(getFirstImage($p['images']));
        ?>
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:12px;padding:16px;text-align:center;transition:var(--transition);" onmouseover="this.style.borderColor='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'">
          <img src="<?= $imgUrl ?>" alt="<?= sanitize($p['name']) ?>" style="width:80px;height:80px;object-fit:cover;border-radius:8px;margin:0 auto 10px;" onerror="this.src='https://via.placeholder.com/80x80/0f1428/ff6b2b?text=Gear'">
          <div style="font-size:0.78rem;font-weight:700;margin-bottom:4px;"><?= sanitize(truncate($p['name'], 30)) ?></div>
          <div style="color:var(--accent);font-weight:800;font-size:0.9rem;"><?= formatPrice($p['sale_price'] ?? $p['price']) ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section class="section" style="background:var(--bg-secondary);">
  <div class="container">
    <div class="section-header animate-fade-up">
      <span class="label">Customer Reviews</span>
      <h2>What Athletes Say</h2>
      <p>Trusted by thousands of sports enthusiasts across India</p>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:24px;">
      <?php $testimonials = [
        ['name'=>'Rahul Sharma','role'=>'Football Player','text'=>'The Pro Strike boots completely transformed my game. Incredible ball control and the fit is perfect. Delivery was super fast too!','rating'=>5,'initial'=>'R'],
        ['name'=>'Priya Patel','role'=>'Marathon Runner','text'=>'UltraBoost running shoes are worth every rupee. My PB dropped by 8 minutes in the next race. SportZone has amazing quality!','rating'=>5,'initial'=>'P'],
        ['name'=>'Arjun Singh','role'=>'Cricket Enthusiast','text'=>'Ordered the Pro Cricket Bat and it exceeded expectations. Great pickup, solid edge, and the English willow quality is top-notch.','rating'=>4,'initial'=>'A'],
        ['name'=>'Sneha Reddy','role'=>'Fitness Trainer','text'=>'The adjustable dumbbells are fantastic for my home gym. Saved so much space and money. My clients love them!','rating'=>5,'initial'=>'S'],
      ]; foreach($testimonials as $i => $t): ?>
      <div class="testimonial-card animate-fade-up animate-delay-<?= $i + 1 ?>">
        <div class="stars" style="margin-bottom:14px;font-size:0.9rem;"><?= generateStars($t['rating']) ?></div>
        <p class="text">"<?= $t['text'] ?>"</p>
        <div style="display:flex;align-items:center;gap:12px;">
          <div class="avatar"><?= $t['initial'] ?></div>
          <div>
            <div class="author"><?= $t['name'] ?></div>
            <div class="role"><?= $t['role'] ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>



<script>
async function addToCartQuick(productId) {
  const resp = await fetch('/sports%20e%20commerce/api/cart.php', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({action:'add', product_id: productId, quantity: 1, size: ''})
  });
  const data = await resp.json();
  showToast(data.success ? 'Added to cart!' : (data.error || 'Error'), data.success ? 'success' : 'error');
  if (data.success) updateCartBadge(data.cart_count);
}


</script>

<?php require_once 'includes/footer.php'; ?>
