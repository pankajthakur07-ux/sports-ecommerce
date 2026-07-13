<?php
require_once 'includes/functions.php';

$slug = sanitize($_GET['slug'] ?? '');
if (!$slug) { header('Location: products.php'); exit; }

$product = getProduct($slug);
if (!$product) { header('Location: products.php'); exit; }

// Reviews
global $pdo;
$reviewsStmt = $pdo->prepare("SELECT r.*, u.name AS user_name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = ? ORDER BY r.created_at DESC");
$reviewsStmt->execute([$product['id']]);
$reviews = $reviewsStmt->fetchAll();

// Check if current user already reviewed
$alreadyReviewed = false;
if (isLoggedIn()) {
  $chk = $pdo->prepare("SELECT id FROM reviews WHERE product_id=? AND user_id=?");
  $chk->execute([$product['id'], $_SESSION['user_id']]);
  $alreadyReviewed = (bool)$chk->fetch();
}

// Review feedback messages
$reviewSuccess = isset($_GET['review_success']);
$reviewError   = $_GET['review_error'] ?? '';

// Related Products
$related = getProducts(['category' => $product['category_slug'], 'limit' => 4]);
$related = array_filter($related, fn($p) => $p['id'] != $product['id']);

$images = getProductImages($product['images']);
$sizes  = getProductSizes($product['sizes']);
$effectivePrice = $product['sale_price'] ?? $product['price'];
$discount = $product['sale_price'] ? round((($product['price'] - $product['sale_price']) / $product['price']) * 100) : 0;

$pageTitle = $product['name'];
$pageDesc  = truncate($product['description'], 150);
require_once 'includes/header.php';
?>

<div class="container" style="padding:30px 0 80px;">
  <!-- Breadcrumb -->
  <div class="breadcrumb">
    <a href="index.php">Home</a>
    <i class="fas fa-chevron-right"></i>
    <a href="products.php">Shop</a>
    <i class="fas fa-chevron-right"></i>
    <a href="products.php?category=<?= $product['category_slug'] ?>"><?= sanitize($product['category_name']) ?></a>
    <i class="fas fa-chevron-right"></i>
    <span><?= sanitize(truncate($product['name'], 40)) ?></span>
  </div>

  <!-- Product Detail -->
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:start;margin-top:20px;">
    <!-- Gallery -->
    <div class="product-gallery animate-fade-up">
      <div class="gallery-main">
        <img id="galleryMainImg"
          src="<?= getProductImageUrl($images[0]) ?>"
          alt="<?= sanitize($product['name']) ?>"
          onerror="this.src='https://via.placeholder.com/600x600/0f1428/ff6b2b?text=<?= urlencode($product['name']) ?>'">
        <?php if ($discount > 0): ?>
          <div class="badge-sale" style="top:16px;left:16px;font-size:0.85rem;padding:6px 14px;"><?= $discount ?>% OFF</div>
        <?php endif; ?>
      </div>
      <?php if (count($images) > 1): ?>
      <div class="gallery-thumbnails">
        <?php foreach($images as $i => $img): ?>
        <div class="thumb <?= $i === 0 ? 'active' : '' ?>">
          <img src="<?= getProductImageUrl(trim($img)) ?>" alt="Image <?= $i+1 ?>"
               onerror="this.src='https://via.placeholder.com/70x70/0f1428/ff6b2b?text=<?= $i+1 ?>'">
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- Info -->
    <div class="animate-fade-up animate-delay-2">
      <!-- Category & Brand -->
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
        <span class="tag tag-orange"><?= sanitize($product['category_name']) ?></span>
        <span class="tag tag-blue"><?= sanitize($product['brand']) ?></span>
      </div>

      <h1 style="font-size:1.8rem;font-weight:800;line-height:1.3;margin-bottom:12px;"><?= sanitize($product['name']) ?></h1>

      <!-- Rating -->
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;">
        <div class="stars" style="font-size:1rem;"><?= generateStars($product['rating']) ?></div>
        <span style="color:var(--text-secondary);font-size:0.875rem;"><?= $product['rating'] ?>/5 (<?= count($reviews) ?> reviews)</span>
        <?php if ($product['stock'] > 0): ?>
          <span class="tag tag-green"><i class="fas fa-check-circle"></i> In Stock (<?= $product['stock'] ?>)</span>
        <?php else: ?>
          <span class="tag" style="background:rgba(255,71,87,0.1);color:#ff4757;border-color:rgba(255,71,87,0.3);">Out of Stock</span>
        <?php endif; ?>
      </div>

      <!-- Price -->
      <div style="margin-bottom:24px;">
        <div style="display:flex;align-items:center;gap:14px;">
          <span style="font-size:2.2rem;font-weight:900;color:var(--accent);"><?= formatPrice($effectivePrice) ?></span>
          <?php if ($product['sale_price']): ?>
            <span style="font-size:1.1rem;color:var(--text-muted);text-decoration:line-through;"><?= formatPrice($product['price']) ?></span>
            <span class="tag tag-orange"><?= $discount ?>% OFF</span>
          <?php endif; ?>
        </div>
        <div style="font-size:0.8rem;color:var(--text-muted);margin-top:4px;">Inclusive of all taxes. Free shipping above ₹999</div>
      </div>

      <!-- Description -->
      <p style="color:var(--text-secondary);line-height:1.8;margin-bottom:28px;"><?= sanitize($product['description']) ?></p>

      <!-- Size Selector -->
      <?php if (!empty($sizes) && $sizes[0] !== 'One Size'): ?>
      <div style="margin-bottom:24px;">
        <div style="font-size:0.85rem;font-weight:700;color:var(--text-secondary);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px;">Select Size</div>
        <div class="size-options" id="sizeOptions">
          <?php foreach($sizes as $size): ?>
            <button class="size-btn" data-size="<?= sanitize($size) ?>"><?= sanitize($size) ?></button>
          <?php endforeach; ?>
        </div>
        <div id="sizeError" style="color:#ff4757;font-size:0.8rem;margin-top:6px;display:none;">Please select a size</div>
      </div>
      <?php else: ?>
        <input type="hidden" id="selectedSize" value="One Size">
      <?php endif; ?>

      <!-- Quantity -->
      <div style="margin-bottom:24px;">
        <div style="font-size:0.85rem;font-weight:700;color:var(--text-secondary);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px;">Quantity</div>
        <div class="qty-control" style="width:fit-content;">
          <button class="qty-minus" id="qtyMinus"><i class="fas fa-minus"></i></button>
          <span id="qtyDisplay">1</span>
          <button class="qty-plus" id="qtyPlus"><i class="fas fa-plus"></i></button>
        </div>
      </div>

      <!-- Actions -->
      <div style="display:flex;gap:12px;margin-bottom:28px;">
        <?php if ($product['stock'] > 0): ?>
          <button class="btn btn-primary btn-lg" style="flex:1;" id="addToCartBtn">
            <i class="fas fa-cart-plus"></i> Add to Cart
          </button>
          <button class="btn btn-green btn-lg" id="buyNowBtn">
            <i class="fas fa-bolt"></i> Buy Now
          </button>
        <?php else: ?>
          <button class="btn btn-outline btn-lg" style="flex:1;" disabled>
            <i class="fas fa-times"></i> Out of Stock
          </button>
        <?php endif; ?>
        <button class="btn btn-ghost" id="wishlistBtn" title="Add to Wishlist" style="min-width:48px;">
          <i class="far fa-heart"></i>
        </button>
      </div>

      <!-- Product Features -->
      <div style="background:var(--bg-glass);border:1px solid var(--border);border-radius:var(--radius);padding:20px;">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:0.85rem;">
          <div style="display:flex;align-items:center;gap:8px;color:var(--text-secondary);">
            <i class="fas fa-shipping-fast" style="color:var(--accent);"></i> Free shipping ₹999+
          </div>
          <div style="display:flex;align-items:center;gap:8px;color:var(--text-secondary);">
            <i class="fas fa-undo" style="color:var(--accent2);"></i> 30-day returns
          </div>
          <div style="display:flex;align-items:center;gap:8px;color:var(--text-secondary);">
            <i class="fas fa-shield-alt" style="color:var(--accent);"></i> Genuine product
          </div>
          <div style="display:flex;align-items:center;gap:8px;color:var(--text-secondary);">
            <i class="fas fa-headset" style="color:var(--accent2);"></i> 24/7 support
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Reviews Section -->
  <div style="margin-top:60px;" id="reviews">
    <div style="display:grid;grid-template-columns:1fr 2fr;gap:48px;align-items:start;">

      <!-- Review Summary -->
      <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);padding:32px;text-align:center;position:sticky;top:100px;">
        <div style="font-size:4rem;font-weight:900;color:var(--accent);line-height:1;"><?= number_format($product['rating'],1) ?></div>
        <div class="stars" style="font-size:1.3rem;margin:8px 0;"><?= generateStars($product['rating']) ?></div>
        <div style="font-size:0.875rem;color:var(--text-secondary);margin-bottom:8px;"><?= count($reviews) ?> <?= count($reviews) === 1 ? 'Review' : 'Reviews' ?></div>

        <?php if (!isLoggedIn()): ?>
          <div style="margin-top:16px;">
            <a href="login.php?redirect=<?= urlencode('product-detail.php?slug='.$slug.'#reviews') ?>" class="btn btn-primary btn-full">
              <i class="fas fa-sign-in-alt"></i> Login to Write Review
            </a>
          </div>
        <?php elseif ($alreadyReviewed): ?>
          <div style="margin-top:16px;background:rgba(0,212,170,0.1);border:1px solid rgba(0,212,170,0.3);border-radius:10px;padding:12px;font-size:0.85rem;color:#00d4aa;">
            <i class="fas fa-check-circle"></i> You have reviewed this product
          </div>
        <?php else: ?>
          <div style="margin-top:16px;background:rgba(255,107,43,0.08);border:1px solid rgba(255,107,43,0.2);border-radius:10px;padding:12px;font-size:0.82rem;color:var(--text-secondary);">
            <i class="fas fa-star" style="color:#fbbf24;"></i> Share your experience below
          </div>
        <?php endif; ?>
      </div>

      <!-- Reviews List + Form -->
      <div>
        <h3 style="font-size:1.2rem;font-weight:800;margin-bottom:20px;"><i class="fas fa-comments" style="color:var(--accent);margin-right:8px;"></i>Customer Reviews</h3>

        <!-- Success / Error alerts -->
        <?php if ($reviewSuccess): ?>
        <div style="background:rgba(0,212,170,0.1);border:1px solid rgba(0,212,170,0.4);border-radius:12px;padding:14px 18px;margin-bottom:20px;display:flex;align-items:center;gap:10px;color:#00d4aa;font-weight:600;">
          <i class="fas fa-check-circle fa-lg"></i> Your review has been submitted successfully!
        </div>
        <?php elseif ($reviewError === 'already_reviewed'): ?>
        <div style="background:rgba(255,71,87,0.1);border:1px solid rgba(255,71,87,0.4);border-radius:12px;padding:14px 18px;margin-bottom:20px;display:flex;align-items:center;gap:10px;color:#ff4757;font-weight:600;">
          <i class="fas fa-exclamation-circle fa-lg"></i> You have already reviewed this product.
        </div>
        <?php endif; ?>

        <!-- Review Form (only for logged-in, non-reviewed users) -->
        <?php if (isLoggedIn() && !$alreadyReviewed): ?>
        <div style="background:var(--bg-glass);border:1px solid var(--border);border-radius:var(--radius);padding:28px;margin-bottom:28px;">
          <h4 style="font-size:1rem;font-weight:700;margin-bottom:20px;display:flex;align-items:center;gap:8px;">
            <i class="fas fa-pen" style="color:var(--accent);"></i> Write Your Review
          </h4>
          <form method="POST" action="api/products.php" id="reviewForm">
            <input type="hidden" name="action" value="add_review">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <!-- Star Rating -->
            <div class="form-group">
              <label style="font-size:0.8rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-secondary);margin-bottom:10px;display:block;">Your Rating *</label>
              <div class="star-input" id="starInput" style="display:flex;gap:6px;font-size:2rem;cursor:pointer;margin-bottom:8px;">
                <?php for($i=1;$i<=5;$i++): ?>
                  <i class="far fa-star"
                     data-val="<?= $i ?>"
                     style="color:#fbbf24;transition:transform 0.15s;"
                     onmouseover="hoverStars(<?= $i ?>)"
                     onmouseout="resetStars()"
                     onclick="setRating(<?= $i ?>)"></i>
                <?php endfor; ?>
              </div>
              <input type="hidden" name="rating" id="ratingInput">
              <div id="ratingLabel" style="font-size:0.8rem;color:var(--text-muted);min-height:18px;"></div>
            </div>
            <!-- Comment -->
            <div class="form-group" style="margin-top:16px;">
              <label style="font-size:0.8rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-secondary);margin-bottom:8px;display:block;">Your Review *</label>
              <textarea name="comment" class="form-control" rows="4"
                placeholder="What did you like or dislike? How was the quality, fit, or performance?"
                required minlength="10"></textarea>
              <div style="font-size:0.75rem;color:var(--text-muted);margin-top:4px;">Minimum 10 characters</div>
            </div>
            <!-- Submit -->
            <div style="display:flex;gap:12px;margin-top:20px;">
              <button type="submit" class="btn btn-primary" id="submitReviewBtn">
                <i class="fas fa-paper-plane"></i> Submit Review
              </button>
              <div style="font-size:0.8rem;color:var(--text-muted);display:flex;align-items:center;">
                Logged in as <strong style="color:var(--accent);margin-left:4px;"><?= sanitize($_SESSION['user_name'] ?? '') ?></strong>
              </div>
            </div>
          </form>
        </div>
        <?php endif; ?>

        <!-- Reviews List -->
        <?php if (empty($reviews)): ?>
          <div class="empty-state" style="padding:40px 20px;">
            <i class="far fa-comments"></i>
            <h3>No Reviews Yet</h3>
            <p>Be the first to review this product!</p>
          </div>
        <?php else: ?>
          <?php foreach($reviews as $review): ?>
          <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;margin-bottom:14px;">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px;">
              <div style="display:flex;align-items:center;gap:12px;">
                <div style="width:42px;height:42px;background:var(--gradient-accent);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:1rem;">
                  <?= strtoupper(substr($review['user_name'], 0, 1)) ?>
                </div>
                <div>
                  <div style="font-weight:700;font-size:0.9rem;"><?= sanitize($review['user_name']) ?></div>
                  <div style="font-size:0.72rem;color:var(--text-muted);"><?= date('M d, Y', strtotime($review['created_at'])) ?></div>
                </div>
              </div>
              <div class="stars" style="font-size:0.9rem;"><?= generateStars($review['rating']) ?></div>
            </div>
            <p style="color:var(--text-secondary);font-size:0.9rem;line-height:1.7;margin:0;"><?= sanitize($review['comment']) ?></p>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Related Products -->
  <?php if (!empty($related)): ?>
  <div style="margin-top:60px;">
    <div class="section-header" style="text-align:left;margin-bottom:30px;">
      <span class="label">You May Also Like</span>
      <h2>Related Products</h2>
    </div>
    <div class="products-grid" style="grid-template-columns:repeat(4,1fr);">
      <?php foreach(array_slice($related, 0, 4) as $p):
        $imgUrl = getProductImageUrl(getFirstImage($p['images']));
        $ep = $p['sale_price'] ?? $p['price'];
        $d  = $p['sale_price'] ? round((($p['price']-$p['sale_price'])/$p['price'])*100) : 0;
      ?>
      <div class="product-card">
        <div class="img-wrap">
          <img src="<?= $imgUrl ?>" alt="<?= sanitize($p['name']) ?>" onerror="this.src='https://via.placeholder.com/400x400/0f1428/ff6b2b?text=<?= urlencode($p['name']) ?>'">
          <?php if($d > 0): ?><div class="badge-sale"><?= $d ?>% OFF</div><?php endif; ?>
          <div class="quick-actions">
            <button class="btn btn-primary btn-sm" style="flex:1;" onclick="addToCart(<?= $p['id'] ?>,1,'')"><i class="fas fa-cart-plus"></i> Add to Cart</button>
            <a href="product-detail.php?slug=<?= $p['slug'] ?>" class="btn btn-ghost btn-sm"><i class="fas fa-eye"></i></a>
          </div>
        </div>
        <div class="body">
          <a href="product-detail.php?slug=<?= $p['slug'] ?>" class="name"><?= sanitize($p['name']) ?></a>
          <div class="price-row"><span class="price"><?= formatPrice($ep) ?></span><?php if($p['sale_price']): ?><span class="original-price"><?= formatPrice($p['price']) ?></span><?php endif; ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<script>
let currentQty = 1;
let selectedSize = '';
const productId = <?= $product['id'] ?>;
const hasSizes = <?= (!empty($sizes) && $sizes[0] !== 'One Size') ? 'true' : 'false' ?>;

// Qty controls
document.getElementById('qtyMinus')?.addEventListener('click', () => {
  if (currentQty > 1) { currentQty--; document.getElementById('qtyDisplay').textContent = currentQty; }
});
document.getElementById('qtyPlus')?.addEventListener('click', () => {
  currentQty++;
  document.getElementById('qtyDisplay').textContent = currentQty;
});

// Size selection
document.querySelectorAll('.size-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    selectedSize = btn.dataset.size;
    document.getElementById('sizeError').style.display = 'none';
  });
});

// Add to cart
async function addToCart(id, qty, size) {
  const res = await fetch('/sports%20e%20commerce/api/cart.php', {
    method: 'POST', headers: {'Content-Type':'application/json'},
    body: JSON.stringify({action:'add', product_id:id, quantity:qty, size:size})
  });
  const data = await res.json();
  showToast(data.success ? 'Added to cart!' : (data.error || 'Error'), data.success ? 'success' : 'error');
  if (data.success) updateCartBadge(data.cart_count);
}

document.getElementById('addToCartBtn')?.addEventListener('click', () => {
  if (hasSizes && !selectedSize) {
    document.getElementById('sizeError').style.display = 'block';
    return;
  }
  addToCart(productId, currentQty, selectedSize || document.getElementById('selectedSize')?.value || '');
});

document.getElementById('buyNowBtn')?.addEventListener('click', async () => {
  if (hasSizes && !selectedSize) {
    document.getElementById('sizeError').style.display = 'block';
    return;
  }
  const ok = await addToCart(productId, currentQty, selectedSize || '');
  if (ok) window.location.href = '/sports%20e%20commerce/cart.php';
});

document.getElementById('wishlistBtn')?.addEventListener('click', function() {
  this.innerHTML = '<i class="fas fa-heart" style="color:var(--accent);"></i>';
  showToast('Added to wishlist!', 'info');
});

// Star rating
const ratingLabels = {1:'Poor',2:'Fair',3:'Good',4:'Very Good',5:'Excellent'};
let currentRating = 0;

function hoverStars(val) {
  document.querySelectorAll('#starInput i').forEach((s,i) => {
    s.className = i < val ? 'fas fa-star' : 'far fa-star';
    s.style.transform = i < val ? 'scale(1.2)' : 'scale(1)';
  });
  document.getElementById('ratingLabel').textContent = ratingLabels[val] || '';
}
function resetStars() {
  hoverStars(currentRating);
  document.getElementById('ratingLabel').textContent = currentRating ? ratingLabels[currentRating] : 'Click to rate';
}
function setRating(val) {
  currentRating = val;
  document.getElementById('ratingInput').value = val;
  hoverStars(val);
  document.getElementById('ratingLabel').textContent = ratingLabels[val];
}

// Show 'Click to rate' hint on load
if (document.getElementById('ratingLabel')) {
  document.getElementById('ratingLabel').textContent = 'Click to rate';
}

// Validate rating before submit
document.getElementById('reviewForm')?.addEventListener('submit', function(e) {
  if (!document.getElementById('ratingInput').value) {
    e.preventDefault();
    document.getElementById('ratingLabel').textContent = '⚠ Please select a star rating';
    document.getElementById('ratingLabel').style.color = '#ff4757';
    return;
  }
  const btn = document.getElementById('submitReviewBtn');
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
  btn.disabled = true;
});
</script>

<?php require_once 'includes/footer.php'; ?>
