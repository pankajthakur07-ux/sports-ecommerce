<?php
$pageTitle = 'Shopping Cart';
require_once 'includes/functions.php';
$cartItems = getCartItems();
$subtotal  = getCartTotal();
$shipping  = $subtotal >= 999 ? 0 : 99;
$total     = $subtotal + $shipping;
require_once 'includes/header.php';
?>

<div class="container" style="padding:30px 0 80px;">
  <div class="breadcrumb">
    <a href="index.php">Home</a>
    <i class="fas fa-chevron-right"></i>
    <span>Shopping Cart</span>
  </div>

  <div style="display:flex;align-items:center;justify-content:space-between;margin:20px 0 30px;">
    <h1 style="font-size:1.8rem;font-weight:800;">Shopping Cart <span style="font-size:1rem;font-weight:400;color:var(--text-secondary);">(<?= array_sum(array_column($cartItems, 'quantity')) ?> items)</span></h1>
    <a href="products.php" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Continue Shopping</a>
  </div>

  <?php if (empty($cartItems)): ?>
    <div class="empty-state" style="padding:100px 20px;">
      <i class="fas fa-shopping-cart"></i>
      <h3>Your Cart is Empty</h3>
      <p>Add some amazing sports gear to get started!</p>
      <a href="products.php" class="btn btn-primary btn-lg"><i class="fas fa-shopping-bag"></i> Start Shopping</a>
    </div>
  <?php else: ?>

  <div class="checkout-layout">
    <!-- Cart Items -->
    <div>
      <?php foreach($cartItems as $item):
        $ep = $item['sale_price'] ?? $item['price'];
        $rowTotal = $ep * $item['quantity'];
        $imgUrl = getProductImageUrl(getFirstImage($item['images']));
      ?>
      <div class="cart-item" id="cartItem-<?= $item['id'] ?>">
        <a href="product-detail.php?slug=<?= $item['slug'] ?>">
          <img src="<?= $imgUrl ?>" alt="<?= sanitize($item['name']) ?>" onerror="this.src='https://via.placeholder.com/80x80/0f1428/ff6b2b?text=Item'">
        </a>
        <div class="item-info">
          <a href="product-detail.php?slug=<?= $item['slug'] ?>" style="color:var(--text-primary);">
            <h4><?= sanitize($item['name']) ?></h4>
          </a>
          <?php if ($item['size'] && $item['size'] !== 'One Size'): ?>
            <p>Size: <?= sanitize($item['size']) ?></p>
          <?php endif; ?>
          <p style="color:var(--accent);font-weight:700;"><?= formatPrice($ep) ?> each</p>
          <div class="item-actions" style="display:flex;align-items:center;gap:16px;margin-top:10px;">
            <div class="qty-control">
              <button onclick="updateQty(<?= $item['id'] ?>, -1)" class="qty-minus"><i class="fas fa-minus"></i></button>
              <span id="qty-<?= $item['id'] ?>"><?= $item['quantity'] ?></span>
              <button onclick="updateQty(<?= $item['id'] ?>, 1)" class="qty-plus"><i class="fas fa-plus"></i></button>
            </div>
            <button onclick="removeItem(<?= $item['id'] ?>)" style="background:none;border:none;color:#ff4757;font-size:0.85rem;cursor:pointer;display:flex;align-items:center;gap:6px;">
              <i class="fas fa-trash"></i> Remove
            </button>
          </div>
        </div>
        <div class="item-price" id="rowTotal-<?= $item['id'] ?>"><?= formatPrice($rowTotal) ?></div>
      </div>
      <?php endforeach; ?>

      <!-- Coupon -->
      <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;margin-top:24px;">
        <h4 style="font-size:0.95rem;font-weight:700;margin-bottom:14px;"><i class="fas fa-tag" style="color:var(--accent);margin-right:8px;"></i> Coupon Code</h4>
        <div style="display:flex;gap:10px;">
          <input type="text" id="couponCode" class="form-control" placeholder="Enter coupon code (e.g. SPORTS10)" style="max-width:300px;">
          <button class="btn btn-ghost" onclick="applyCoupon()"><i class="fas fa-check"></i> Apply</button>
        </div>
        <div id="couponResult" style="margin-top:10px;font-size:0.85rem;"></div>
        <div style="margin-top:12px;font-size:0.78rem;color:var(--text-muted);">Available codes: SPORTS10 (10% off), NEWUSER20 (20% off), FLAT500 (₹500 off)</div>
      </div>
    </div>

    <!-- Order Summary -->
    <div class="order-summary" id="orderSummary">
      <h3><i class="fas fa-receipt" style="color:var(--accent);margin-right:8px;"></i> Order Summary</h3>
      <div class="summary-row">
        <span>Subtotal</span>
        <span id="summarySubtotal"><?= formatPrice($subtotal) ?></span>
      </div>
      <div class="summary-row" id="discountRow" style="display:none;">
        <span style="color:var(--accent2);">Discount</span>
        <span style="color:var(--accent2);" id="summaryDiscount">-₹0.00</span>
      </div>
      <div class="summary-row">
        <span>Shipping</span>
        <span id="summaryShipping" style="color:var(--accent2);">
          <?= $shipping === 0 ? 'FREE' : formatPrice($shipping) ?>
        </span>
      </div>
      <?php if ($shipping === 0): ?>
        <div style="font-size:0.75rem;color:var(--accent2);text-align:right;margin-top:-6px;"><i class="fas fa-check-circle"></i> Free shipping applied</div>
      <?php else: ?>
        <div style="font-size:0.75rem;color:var(--text-muted);text-align:right;margin-top:-6px;">Add ₹<?= number_format(999 - $subtotal, 2) ?> more for free shipping</div>
      <?php endif; ?>
      <div class="summary-row total">
        <span>Total</span>
        <span id="summaryTotal"><?= formatPrice($total) ?></span>
      </div>
      <a href="checkout.php" class="btn btn-primary btn-full btn-lg" style="margin-top:20px;">
        <i class="fas fa-lock"></i> Secure Checkout
      </a>
      <div style="text-align:center;margin-top:14px;font-size:0.75rem;color:var(--text-muted);">
        <i class="fas fa-shield-alt" style="color:var(--accent2);"></i> Secured by SSL encryption
      </div>
      <div class="divider"></div>
      <div style="display:flex;justify-content:center;gap:12px;font-size:0.75rem;color:var(--text-muted);">
        <span><i class="fas fa-cc-visa" style="font-size:1.2rem;"></i></span>
        <span><i class="fas fa-cc-mastercard" style="font-size:1.2rem;"></i></span>
        <span><i class="fas fa-mobile-alt" style="color:var(--accent);"></i> UPI</span>
        <span><i class="fas fa-money-bill" style="color:var(--accent2);"></i> COD</span>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>

<script>
let discountAmount = 0;
const baseSubtotal = <?= $subtotal ?>;
const baseShipping = <?= $shipping ?>;

async function updateQty(cartId, delta) {
  const span = document.getElementById(`qty-${cartId}`);
  const currentQty = parseInt(span.textContent);
  const newQty = currentQty + delta;
  if (newQty < 1) { removeItem(cartId); return; }
  
  const res = await fetch('/sports%20e%20commerce/api/cart.php', {
    method: 'POST', headers: {'Content-Type':'application/json'},
    body: JSON.stringify({action:'update', cart_id:cartId, quantity:newQty})
  });
  const data = await res.json();
  if (data.success) {
    span.textContent = newQty;
    updateCartBadge(data.cart_count);
    refreshTotals();
    showToast('Cart updated', 'info');
  }
}

async function removeItem(cartId) {
  if (!confirm('Remove this item from cart?')) return;
  const res = await fetch('/sports%20e%20commerce/api/cart.php', {
    method: 'POST', headers: {'Content-Type':'application/json'},
    body: JSON.stringify({action:'remove', cart_id:cartId})
  });
  const data = await res.json();
  if (data.success) {
    const el = document.getElementById(`cartItem-${cartId}`);
    el.style.opacity = '0';
    el.style.transform = 'translateX(50px)';
    el.style.transition = 'all 0.3s ease';
    setTimeout(() => { el.remove(); refreshTotals(); }, 300);
    updateCartBadge(data.cart_count);
    showToast('Item removed from cart', 'info');
  }
}

async function applyCoupon() {
  const code = document.getElementById('couponCode').value.trim();
  if (!code) { showToast('Please enter a coupon code', 'error'); return; }
  
  const res = await fetch('/sports%20e%20commerce/api/cart.php', {
    method: 'POST', headers: {'Content-Type':'application/json'},
    body: JSON.stringify({action:'apply_coupon', code: code})
  });
  const data = await res.json();
  const result = document.getElementById('couponResult');
  
  if (data.success) {
    discountAmount = data.discount;
    result.innerHTML = `<span style="color:var(--accent2)"><i class="fas fa-check-circle"></i> ${data.message}</span>`;
    document.getElementById('discountRow').style.display = 'flex';
    document.getElementById('summaryDiscount').textContent = '-₹' + data.discount.toFixed(2);
    refreshTotals();
  } else {
    result.innerHTML = `<span style="color:#ff4757"><i class="fas fa-times-circle"></i> ${data.message}</span>`;
    discountAmount = 0;
  }
}

function refreshTotals() {
  // Reload page to recalculate totals properly
  const newTotal = Math.max(0, baseSubtotal - discountAmount) + baseShipping;
  // Simple display update
  document.getElementById('summaryTotal').textContent = '₹' + newTotal.toFixed(2);
}
</script>

<?php require_once 'includes/footer.php'; ?>
