<?php
$pageTitle = 'Login';
require_once 'includes/functions.php';

if (isLoggedIn()) { header('Location: index.php'); exit; }

$error = '';
$success = '';
$redirect = sanitize($_GET['redirect'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            
            // Merge guest cart
            $guestSession = getCartId();
            if ($guestSession) {
                $pdo->prepare("UPDATE cart SET user_id = ?, session_id = NULL WHERE session_id = ?")->execute([$user['id'], $guestSession]);
            }
            
            $redirectTo = $redirect ?: ($user['role'] === 'admin' ? '/sports%20e%20commerce/admin/index.php' : '/sports%20e%20commerce/index.php');
            header('Location: ' . $redirectTo);
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login – SportZone</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Bebas+Neue&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="/sports%20e%20commerce/assets/css/main.css">
</head>
<body>
<div class="toast-container" id="toastContainer"></div>

<div class="auth-page">
  <div class="auth-card animate-scale-in">
    <a href="index.php" class="auth-logo">Sport<span>Zone</span></a>
    <p class="auth-subtitle">Welcome back, athlete! Sign in to your account</p>
    
    <?php if ($error): ?>
      <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i><?= sanitize($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="alert alert-success"><i class="fas fa-check-circle"></i><?= sanitize($success) ?></div>
    <?php endif; ?>

    <form method="POST" id="loginForm">
      <div class="form-group">
        <label>Email Address</label>
        <div style="position:relative;">
          <input type="email" name="email" id="email" class="form-control" required placeholder="john@example.com" value="<?= sanitize($_POST['email'] ?? '') ?>" style="padding-left:44px;">
          <i class="fas fa-envelope" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.85rem;"></i>
        </div>
      </div>
      <div class="form-group">
        <label style="display:flex;justify-content:space-between;align-items:center;">
          Password <a href="#" style="font-size:0.8rem;color:var(--accent);">Forgot password?</a>
        </label>
        <div style="position:relative;">
          <input type="password" name="password" id="password" class="form-control" required placeholder="••••••••" style="padding-left:44px;padding-right:44px;">
          <i class="fas fa-lock" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.85rem;"></i>
          <button type="button" onclick="togglePassword()" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer;">
            <i class="fas fa-eye" id="eyeIcon"></i>
          </button>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-full btn-lg" id="loginBtn">
        <i class="fas fa-sign-in-alt"></i> Sign In
      </button>
    </form>

    <div class="auth-divider"><span>or</span></div>

    <div style="text-align:center;margin-bottom:20px;">
      <p style="font-size:0.85rem;color:var(--text-secondary);">Demo Credentials:</p>
      <div style="display:flex;gap:10px;justify-content:center;margin-top:8px;flex-wrap:wrap;">
        <button onclick="fillDemo('admin@sports.com','password')" class="btn btn-ghost btn-sm"><i class="fas fa-user-shield"></i> Admin Login</button>
        <button onclick="fillDemo('john@example.com','password')" class="btn btn-ghost btn-sm"><i class="fas fa-user"></i> User Login</button>
      </div>
    </div>

    <p style="text-align:center;font-size:0.875rem;color:var(--text-secondary);">
      Don't have an account? <a href="register.php" style="color:var(--accent);font-weight:600;">Create Account</a>
    </p>
    <div style="text-align:center;margin-top:16px;">
      <a href="index.php" style="font-size:0.8rem;color:var(--text-muted);"><i class="fas fa-arrow-left" style="margin-right:6px;"></i>Back to Home</a>
    </div>
  </div>
</div>

<script src="/sports%20e%20commerce/assets/js/main.js"></script>
<script>
function togglePassword() {
  const pwd = document.getElementById('password');
  const icon = document.getElementById('eyeIcon');
  if (pwd.type === 'password') {
    pwd.type = 'text';
    icon.className = 'fas fa-eye-slash';
  } else {
    pwd.type = 'password';
    icon.className = 'fas fa-eye';
  }
}

function fillDemo(email, pass) {
  document.getElementById('email').value = email;
  document.getElementById('password').value = pass;
}

document.getElementById('loginForm').addEventListener('submit', function() {
  const btn = document.getElementById('loginBtn');
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing In...';
  btn.disabled = true;
});
</script>
</body>
</html>
