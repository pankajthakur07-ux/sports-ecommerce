<?php
$pageTitle = 'Checkout';
require_once 'includes/functions.php';

$cartItems = getCartItems();
if (empty($cartItems)) { header('Location: cart.php'); exit; }

$subtotal = getCartTotal();
$shipping = $subtotal >= 999 ? 0 : 99;
$discount = (float)($_SESSION['discount'] ?? 0);
$total    = max(0, $subtotal - $discount) + $shipping;

$user = getCurrentUser();

// Handle POST
$errors = [];
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $required = ['name','email','phone','address','city','state','zip','payment_method'];
  foreach ($required as $field) {
    if (empty($_POST[$field])) $errors[] = ucfirst(str_replace('_',' ',$field)) . ' is required.';
  }
  if (empty($errors)) {
    $order = createOrder([
      'user_id'        => $_SESSION['user_id'] ?? null,
      'subtotal'       => $subtotal,
      'discount'       => $discount,
      'shipping'       => $shipping,
      'total'          => $total,
      'payment_method' => sanitize($_POST['payment_method']),
      'coupon_code'    => $_SESSION['coupon_code'] ?? '',
      'name'           => sanitize($_POST['name']),
      'email'          => sanitize($_POST['email']),
      'phone'          => sanitize($_POST['phone']),
      'address'        => sanitize($_POST['address']),
      'city'           => sanitize($_POST['city']),
      'state'          => sanitize($_POST['state']),
      'zip'            => sanitize($_POST['zip']),
      'notes'          => sanitize($_POST['notes'] ?? ''),
    ]);
    // Add order items
    global $pdo;
    foreach ($cartItems as $item) {
      $ep = $item['sale_price'] ?? $item['price'];
      $stmt = $pdo->prepare("INSERT INTO order_items (order_id,product_id,product_name,product_image,size,quantity,price) VALUES (?,?,?,?,?,?,?)");
      $stmt->execute([$order['id'], $item['product_id'], $item['name'], $item['images'], $item['size'], $item['quantity'], $ep]);
      // Reduce stock
      $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?")->execute([$item['quantity'], $item['product_id']]);
    }
    clearCart();
    unset($_SESSION['discount'], $_SESSION['coupon_code']);
    header('Location: order-success.php?order=' . $order['order_number']);
    exit;
  }
}
require_once 'includes/header.php';
?>

<div class="container" style="padding:30px 0 80px;">
  <div class="breadcrumb">
    <a href="index.php">Home</a>
    <i class="fas fa-chevron-right"></i>
    <a href="cart.php">Cart</a>
    <i class="fas fa-chevron-right"></i>
    <span>Checkout</span>
  </div>

  <h1 style="font-size:1.8rem;font-weight:800;margin:20px 0 30px;"><i class="fas fa-lock" style="color:var(--accent);margin-right:10px;"></i>Secure Checkout</h1>

  <?php foreach($errors as $err): ?>
    <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i><?= sanitize($err) ?></div>
  <?php endforeach; ?>

  <form method="POST" id="checkoutForm">
    <div class="checkout-layout">
      <!-- Left: Form -->
      <div>
        <!-- Shipping Info -->
        <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);padding:28px;margin-bottom:24px;">
          <h3 style="font-size:1.1rem;font-weight:700;margin-bottom:20px;padding-bottom:14px;border-bottom:1px solid var(--border);">
            <i class="fas fa-map-marker-alt" style="color:var(--accent);margin-right:8px;"></i> Shipping Information
          </h3>
          <div class="form-row">
            <div class="form-group">
              <label>Full Name *</label>
              <input type="text" name="name" class="form-control" value="<?= sanitize($user['name'] ?? $_POST['name'] ?? '') ?>" required placeholder="John Doe">
            </div>
            <div class="form-group">
              <label>Email *</label>
              <input type="email" name="email" class="form-control" value="<?= sanitize($user['email'] ?? $_POST['email'] ?? '') ?>" required placeholder="john@example.com">
            </div>
          </div>
          <div class="form-group">
            <label>Phone *</label>
            <input type="tel" name="phone" class="form-control" value="<?= sanitize($user['phone'] ?? $_POST['phone'] ?? '') ?>" required placeholder="+91 9876543210">
          </div>
          <div class="form-group">
            <label>Address *</label>
            <textarea name="address" class="form-control" rows="2" required placeholder="House no., Street, Landmark"><?= sanitize($user['address'] ?? $_POST['address'] ?? '') ?></textarea>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>City *</label>
              <input type="text" name="city" class="form-control" value="<?= sanitize($user['city'] ?? $_POST['city'] ?? '') ?>" required placeholder="Mumbai">
            </div>
            <div class="form-group">
              <label>State *</label>
              <?php
                $states = ['Andhra Pradesh','Assam','Bihar','Delhi','Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand','West Bengal'];
                $selectedState = $_POST['state'] ?? $user['state'] ?? '';
              ?>
              <!-- Hidden real input for form submission -->
              <input type="hidden" name="state" id="stateInput" value="<?= htmlspecialchars($selectedState) ?>" required>
              <!-- Custom dropdown -->
              <div class="custom-select-wrap" id="stateSelectWrap">
                <div class="cs-selected" id="stateSelected" onclick="toggleStateDropdown()">
                  <span id="stateLabel" class="<?= $selectedState ? '' : 'cs-placeholder' ?>">
                    <?= $selectedState ? htmlspecialchars($selectedState) : 'Select State' ?>
                  </span>
                  <i class="fas fa-chevron-down cs-arrow"></i>
                </div>
                <div class="cs-dropdown" id="stateDropdown">
                  <?php foreach($states as $s): ?>
                  <div class="cs-option <?= $selectedState === $s ? 'cs-active' : '' ?>"
                       onclick="selectState('<?= addslashes($s) ?>')">
                    <?= htmlspecialchars($s) ?>
                  </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>PIN Code *</label>
            <input type="text" name="zip" class="form-control" value="<?= sanitize($user['zip'] ?? $_POST['zip'] ?? '') ?>" required placeholder="400001" maxlength="6" pattern="[0-9]{6}">
          </div>
          <div class="form-group">
            <label>Order Notes (Optional)</label>
            <textarea name="notes" class="form-control" rows="2" placeholder="Any special instructions..."></textarea>
          </div>
        </div>

        <!-- Payment Method -->
        <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);padding:28px;">
          <h3 style="font-size:1.1rem;font-weight:700;margin-bottom:20px;padding-bottom:14px;border-bottom:1px solid var(--border);">
            <i class="fas fa-credit-card" style="color:var(--accent);margin-right:8px;"></i> Payment Method
          </h3>
          <?php $payments = [
            ['id'=>'cod','icon'=>'fas fa-money-bill','label'=>'Cash on Delivery','desc'=>'Pay when your order arrives'],
            ['id'=>'upi','icon'=>'fas fa-mobile-alt','label'=>'UPI / PhonePe / GPay','desc'=>'Pay via any UPI app'],
            ['id'=>'card','icon'=>'fas fa-credit-card','label'=>'Debit / Credit Card','desc'=>'Visa, Mastercard, RuPay'],
            ['id'=>'netbanking','icon'=>'fas fa-university','label'=>'Net Banking','desc'=>'All major banks supported'],
          ]; foreach($payments as $pay): ?>
          <label class="payment-option" onclick="selectPayment(this, '<?= $pay['id'] ?>')">
            <input type="radio" name="payment_method" value="<?= $pay['id'] ?>" style="display:none;" <?= $pay['id'] === 'cod' ? 'checked' : '' ?>>
            <div class="pay-icon"><i class="<?= $pay['icon'] ?>"></i></div>
            <div>
              <div class="pay-label"><?= $pay['label'] ?></div>
              <div class="pay-desc"><?= $pay['desc'] ?></div>
            </div>
            <div style="margin-left:auto;width:20px;height:20px;border-radius:50%;border:2px solid var(--border);display:flex;align-items:center;justify-content:center;" class="radio-dot">
              <div style="width:10px;height:10px;border-radius:50%;background:var(--accent);display:none;" class="radio-fill"></div>
            </div>
          </label>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Right: Summary -->
      <div class="order-summary">
        <h3><i class="fas fa-shopping-bag" style="color:var(--accent);margin-right:8px;"></i> Order Summary</h3>
        
        <!-- Items -->
        <div style="margin-bottom:16px;max-height:250px;overflow-y:auto;">
          <?php foreach($cartItems as $item):
            $ep = $item['sale_price'] ?? $item['price'];
            $imgUrl = getProductImageUrl(getFirstImage($item['images']));
          ?>
          <div style="display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid var(--border);">
            <img src="<?= $imgUrl ?>" alt="<?= sanitize($item['name']) ?>" style="width:48px;height:48px;object-fit:cover;border-radius:8px;" onerror="this.src='https://via.placeholder.com/48x48/0f1428/ff6b2b?text=Item'">
            <div style="flex:1;min-width:0;">
              <div style="font-size:0.8rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= sanitize(truncate($item['name'], 30)) ?></div>
              <div style="font-size:0.72rem;color:var(--text-muted);">Qty: <?= $item['quantity'] ?><?= $item['size'] ? ' | Size: '.$item['size'] : '' ?></div>
            </div>
            <div style="font-size:0.85rem;font-weight:700;color:var(--accent);white-space:nowrap;"><?= formatPrice($ep * $item['quantity']) ?></div>
          </div>
          <?php endforeach; ?>
        </div>

        <div class="summary-row"><span>Subtotal</span><span><?= formatPrice($subtotal) ?></span></div>
        <?php if ($discount > 0): ?>
          <div class="summary-row"><span style="color:var(--accent2);">Discount</span><span style="color:var(--accent2);">-<?= formatPrice($discount) ?></span></div>
        <?php endif; ?>
        <div class="summary-row">
          <span>Shipping</span>
          <span style="color:var(--accent2);"><?= $shipping === 0 ? 'FREE' : formatPrice($shipping) ?></span>
        </div>
        <div class="summary-row total">
          <span>Total</span>
          <span><?= formatPrice($total) ?></span>
        </div>
        <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-top:20px;" id="placeOrderBtn">
          <i class="fas fa-check-circle"></i> Place Order
        </button>
        <div style="text-align:center;margin-top:14px;font-size:0.72rem;color:var(--text-muted);">
          By placing your order, you agree to our <a href="#" style="color:var(--accent);">Terms</a> and <a href="#" style="color:var(--accent);">Privacy Policy</a>
        </div>
      </div>
    </div>
  </form>
</div>

<script>
// Select first payment by default
document.querySelector('.payment-option')?.classList.add('selected');
document.querySelector('.payment-option .radio-fill')?.style.setProperty('display', 'block');

function selectPayment(el, id) {
  document.querySelectorAll('.payment-option').forEach(opt => {
    opt.classList.remove('selected');
    opt.querySelector('.radio-fill').style.display = 'none';
  });
  el.classList.add('selected');
  el.querySelector('input[type="radio"]').checked = true;
  el.querySelector('.radio-fill').style.display = 'block';
}

document.getElementById('checkoutForm').addEventListener('submit', function(e) {
  // Validate state
  if (!document.getElementById('stateInput').value) {
    e.preventDefault();
    alert('Please select a State.');
    document.getElementById('stateSelectWrap').querySelector('.cs-selected').style.borderColor = '#ff4757';
    return;
  }
  const btn = document.getElementById('placeOrderBtn');
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Placing Order...';
  btn.disabled = true;
});

// ── Custom State Dropdown ──────────────────────
function toggleStateDropdown() {
  const wrap = document.getElementById('stateSelectWrap');
  wrap.classList.toggle('open');
}

function selectState(value) {
  document.getElementById('stateInput').value = value;
  const lbl = document.getElementById('stateLabel');
  lbl.textContent = value;
  lbl.classList.remove('cs-placeholder');
  // Mark active option
  document.querySelectorAll('.cs-option').forEach(o => {
    o.classList.toggle('cs-active', o.textContent.trim() === value);
  });
  // Reset border color
  document.getElementById('stateSelectWrap').querySelector('.cs-selected').style.borderColor = '';
  // Close dropdown
  document.getElementById('stateSelectWrap').classList.remove('open');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
  const wrap = document.getElementById('stateSelectWrap');
  if (wrap && !wrap.contains(e.target)) {
    wrap.classList.remove('open');
  }
});

</script>

<?php require_once 'includes/footer.php'; ?>
