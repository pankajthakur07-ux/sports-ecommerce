<?php
$pageTitle = 'My Account';
require_once 'includes/functions.php';
requireLogin();

$user = getCurrentUser();
global $pdo;

// Handle profile update
$success = '';
$error   = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'update_profile') {
        $name  = sanitize($_POST['name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $addr  = sanitize($_POST['address'] ?? '');
        $city  = sanitize($_POST['city'] ?? '');
        $state = sanitize($_POST['state'] ?? '');
        $zip   = sanitize($_POST['zip'] ?? '');
        $stmt  = $pdo->prepare("UPDATE users SET name=?,phone=?,address=?,city=?,state=?,zip=? WHERE id=?");
        $stmt->execute([$name,$phone,$addr,$city,$state,$zip,$user['id']]);
        $_SESSION['user_name'] = $name;
        $success = 'Profile updated successfully!';
        $user    = getCurrentUser();
    } elseif ($action === 'change_password') {
        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        if (!password_verify($current, $user['password'])) {
            $error = 'Current password is incorrect.';
        } elseif (strlen($new) < 6) {
            $error = 'New password must be at least 6 characters.';
        } elseif ($new !== $confirm) {
            $error = 'New passwords do not match.';
        } else {
            $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([password_hash($new, PASSWORD_DEFAULT), $user['id']]);
            $success = 'Password changed successfully!';
        }
    }
}

// Orders
$orders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$orders->execute([$user['id']]);
$orders = $orders->fetchAll();

$activeTab = $_GET['tab'] ?? 'profile';
require_once 'includes/header.php';
?>

<div class="container" style="padding:30px 0 80px;">
  <div class="breadcrumb">
    <a href="index.php">Home</a>
    <i class="fas fa-chevron-right"></i>
    <span>My Account</span>
  </div>

  <div style="display:grid;grid-template-columns:240px 1fr;gap:32px;margin-top:20px;align-items:start;">
    <!-- Sidebar -->
    <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;">
      <div style="background:linear-gradient(135deg,rgba(255,107,43,0.1),rgba(0,212,170,0.08));padding:28px;text-align:center;border-bottom:1px solid var(--border);">
        <div style="width:72px;height:72px;background:var(--gradient-accent);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.8rem;font-weight:800;margin:0 auto 12px;"><?= strtoupper(substr($user['name'],0,1)) ?></div>
        <div style="font-weight:700;font-size:1rem;"><?= sanitize($user['name']) ?></div>
        <div style="font-size:0.8rem;color:var(--text-secondary);"><?= sanitize($user['email']) ?></div>
        <?php if ($user['role'] === 'admin'): ?>
          <div class="tag tag-orange" style="margin-top:8px;display:inline-flex;"><i class="fas fa-star"></i> Admin</div>
        <?php endif; ?>
      </div>
      <nav style="padding:12px;">
        <?php $tabs = [
          'profile' => ['icon'=>'fas fa-user','label'=>'Profile'],
          'orders'  => ['icon'=>'fas fa-box','label'=>'My Orders ('.count($orders).')'],
          'password'=> ['icon'=>'fas fa-lock','label'=>'Change Password'],
        ]; foreach($tabs as $key => $tab): ?>
        <a href="?tab=<?= $key ?>" style="display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:var(--radius-sm);color:<?= $activeTab === $key ? 'var(--accent)' : 'var(--text-secondary)' ?>;background:<?= $activeTab === $key ? 'rgba(255,107,43,0.08)' : 'transparent' ?>;font-size:0.875rem;font-weight:500;margin-bottom:4px;transition:var(--transition);">
          <i class="<?= $tab['icon'] ?>"></i><?= $tab['label'] ?>
        </a>
        <?php endforeach; ?>
        <div style="height:1px;background:var(--border);margin:12px 0;"></div>
        <a href="api/auth.php?action=logout" style="display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:var(--radius-sm);color:#ff4757;font-size:0.875rem;font-weight:500;transition:var(--transition);">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </nav>
    </div>

    <!-- Content -->
    <div>
      <?php if ($success): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i><?= sanitize($success) ?></div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i><?= sanitize($error) ?></div>
      <?php endif; ?>

      <?php if ($activeTab === 'profile'): ?>
      <!-- Profile Tab -->
      <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);padding:32px;">
        <h2 style="font-size:1.2rem;font-weight:700;margin-bottom:24px;padding-bottom:16px;border-bottom:1px solid var(--border);">
          <i class="fas fa-user" style="color:var(--accent);margin-right:8px;"></i> Personal Information
        </h2>
        <form method="POST">
          <input type="hidden" name="action" value="update_profile">
          <div class="form-row">
            <div class="form-group">
              <label>Full Name</label>
              <input type="text" name="name" class="form-control" value="<?= sanitize($user['name']) ?>" required>
            </div>
            <div class="form-group">
              <label>Email Address</label>
              <input type="email" class="form-control" value="<?= sanitize($user['email']) ?>" disabled style="opacity:0.6;cursor:not-allowed;">
            </div>
          </div>
          <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="phone" class="form-control" value="<?= sanitize($user['phone'] ?? '') ?>" placeholder="+91 9876543210">
          </div>
          <div class="form-group">
            <label>Address</label>
            <textarea name="address" class="form-control" rows="2" placeholder="House no., Street"><?= sanitize($user['address'] ?? '') ?></textarea>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>City</label>
              <input type="text" name="city" class="form-control" value="<?= sanitize($user['city'] ?? '') ?>" placeholder="Mumbai">
            </div>
            <div class="form-group">
              <label>State</label>
              <input type="text" name="state" class="form-control" value="<?= sanitize($user['state'] ?? '') ?>" placeholder="Maharashtra">
            </div>
          </div>
          <div class="form-group">
            <label>PIN Code</label>
            <input type="text" name="zip" class="form-control" value="<?= sanitize($user['zip'] ?? '') ?>" placeholder="400001">
          </div>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
        </form>
      </div>

      <?php elseif ($activeTab === 'orders'): ?>
      <!-- Orders Tab -->
      <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);padding:32px;">
        <h2 style="font-size:1.2rem;font-weight:700;margin-bottom:24px;padding-bottom:16px;border-bottom:1px solid var(--border);">
          <i class="fas fa-box" style="color:var(--accent);margin-right:8px;"></i> My Orders
        </h2>
        <?php if (empty($orders)): ?>
          <div class="empty-state" style="padding:40px 20px;">
            <i class="fas fa-box-open"></i>
            <h3>No Orders Yet</h3>
            <p>Start shopping to see your orders here</p>
            <a href="products.php" class="btn btn-primary"><i class="fas fa-shopping-bag"></i> Shop Now</a>
          </div>
        <?php else: ?>
          <?php foreach($orders as $order): ?>
          <div style="background:var(--bg-glass);border:1px solid var(--border);border-radius:var(--radius);padding:20px;margin-bottom:16px;transition:var(--transition);" onmouseover="this.style.borderColor='var(--border-hover)'" onmouseout="this.style.borderColor='var(--border)'">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:12px;">
              <div>
                <div style="font-weight:700;color:var(--accent);font-size:0.9rem;"><?= sanitize($order['order_number']) ?></div>
                <div style="font-size:0.75rem;color:var(--text-muted);margin-top:2px;"><?= date('M d, Y \a\t h:i A', strtotime($order['created_at'])) ?></div>
              </div>
              <div style="display:flex;align-items:center;gap:12px;">
                <span class="status-badge status-<?= $order['status'] ?>"><?= $order['status'] ?></span>
                <span style="font-weight:800;color:var(--accent);font-size:1rem;"><?= formatPrice($order['total']) ?></span>
              </div>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.8rem;color:var(--text-secondary);">
              <span><i class="fas fa-credit-card" style="margin-right:6px;color:var(--accent);"></i><?= strtoupper($order['payment_method']) ?></span>
              <span><i class="fas fa-truck" style="margin-right:6px;color:var(--accent2);"></i><?= $order['shipping_city'] ?>, <?= $order['shipping_state'] ?></span>
            </div>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <?php elseif ($activeTab === 'password'): ?>
      <!-- Password Tab -->
      <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);padding:32px;max-width:480px;">
        <h2 style="font-size:1.2rem;font-weight:700;margin-bottom:24px;padding-bottom:16px;border-bottom:1px solid var(--border);">
          <i class="fas fa-lock" style="color:var(--accent);margin-right:8px;"></i> Change Password
        </h2>
        <form method="POST">
          <input type="hidden" name="action" value="change_password">
          <div class="form-group">
            <label>Current Password</label>
            <input type="password" name="current_password" class="form-control" required placeholder="••••••••">
          </div>
          <div class="form-group">
            <label>New Password</label>
            <input type="password" name="new_password" class="form-control" required placeholder="••••••••" minlength="6">
          </div>
          <div class="form-group">
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" class="form-control" required placeholder="••••••••">
          </div>
          <button type="submit" class="btn btn-primary"><i class="fas fa-key"></i> Change Password</button>
        </form>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
