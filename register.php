<?php
$pageTitle = 'Register';
require_once 'includes/functions.php';
if (isLoggedIn()) { header('Location: index.php'); exit; }

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = sanitize($_POST['name'] ?? '');
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        global $pdo;
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt   = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hashed]);
            $userId = $pdo->lastInsertId();
            
            $_SESSION['user_id']   = $userId;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_role'] = 'user';
            
            header('Location: index.php?welcome=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account – SportZone</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Bebas+Neue&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="/sports%20e%20commerce/assets/css/main.css">
</head>
<body>
<div class="toast-container" id="toastContainer"></div>
<div class="auth-page">
  <div class="auth-card animate-scale-in" style="max-width:500px;">
    <a href="index.php" class="auth-logo">Sport<span>Zone</span></a>
    <p class="auth-subtitle">Join thousands of athletes shopping with us</p>

    <?php if ($error): ?>
      <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i><?= sanitize($error) ?></div>
    <?php endif; ?>

    <form method="POST" id="registerForm">
      <div class="form-group">
        <label>Full Name</label>
        <div style="position:relative;">
          <input type="text" name="name" class="form-control" required placeholder="John Doe" value="<?= sanitize($_POST['name'] ?? '') ?>" style="padding-left:44px;">
          <i class="fas fa-user" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.85rem;"></i>
        </div>
      </div>
      <div class="form-group">
        <label>Email Address</label>
        <div style="position:relative;">
          <input type="email" name="email" class="form-control" required placeholder="john@example.com" value="<?= sanitize($_POST['email'] ?? '') ?>" style="padding-left:44px;">
          <i class="fas fa-envelope" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.85rem;"></i>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Password</label>
          <div style="position:relative;">
            <input type="password" name="password" id="password" class="form-control" required placeholder="••••••••" style="padding-left:44px;">
            <i class="fas fa-lock" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.85rem;"></i>
          </div>
        </div>
        <div class="form-group">
          <label>Confirm Password</label>
          <div style="position:relative;">
            <input type="password" name="confirm_password" id="confirmPassword" class="form-control" required placeholder="••••••••" style="padding-left:44px;">
            <i class="fas fa-lock" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.85rem;"></i>
          </div>
        </div>
      </div>
      
      <!-- Password strength -->
      <div style="margin-bottom:16px;">
        <div style="height:4px;background:var(--border);border-radius:2px;overflow:hidden;margin-bottom:4px;">
          <div id="strengthBar" style="height:100%;width:0%;background:var(--accent);transition:all 0.3s ease;border-radius:2px;"></div>
        </div>
        <div id="strengthText" style="font-size:0.75rem;color:var(--text-muted);"></div>
      </div>

      <label style="display:flex;align-items:flex-start;gap:10px;margin-bottom:20px;cursor:pointer;">
        <input type="checkbox" required style="margin-top:3px;accent-color:var(--accent);">
        <span style="font-size:0.85rem;color:var(--text-secondary);">I agree to the <a href="#" style="color:var(--accent);">Terms of Service</a> and <a href="#" style="color:var(--accent);">Privacy Policy</a></span>
      </label>
      
      <button type="submit" class="btn btn-primary btn-full btn-lg" id="registerBtn">
        <i class="fas fa-user-plus"></i> Create Account
      </button>
    </form>

    <p style="text-align:center;font-size:0.875rem;color:var(--text-secondary);margin-top:20px;">
      Already have an account? <a href="login.php" style="color:var(--accent);font-weight:600;">Sign In</a>
    </p>
    <div style="text-align:center;margin-top:12px;">
      <a href="index.php" style="font-size:0.8rem;color:var(--text-muted);"><i class="fas fa-arrow-left" style="margin-right:6px;"></i>Back to Home</a>
    </div>
  </div>
</div>
<script src="/sports%20e%20commerce/assets/js/main.js"></script>
<script>
document.getElementById('password').addEventListener('input', function() {
  const pwd = this.value;
  const bar = document.getElementById('strengthBar');
  const txt = document.getElementById('strengthText');
  let strength = 0;
  if (pwd.length >= 6) strength++;
  if (pwd.length >= 10) strength++;
  if (/[A-Z]/.test(pwd)) strength++;
  if (/[0-9]/.test(pwd)) strength++;
  if (/[^A-Za-z0-9]/.test(pwd)) strength++;
  const levels = [
    {width:'20%',color:'#ff4757',text:'Very Weak'},
    {width:'40%',color:'#ff6b2b',text:'Weak'},
    {width:'60%',color:'#fbbf24',text:'Fair'},
    {width:'80%',color:'#00d4aa',text:'Strong'},
    {width:'100%',color:'#10b981',text:'Very Strong'},
  ];
  const lvl = levels[Math.min(strength-1, 4)] || {width:'0%',color:'var(--accent)',text:''};
  bar.style.width = pwd ? lvl.width : '0%';
  bar.style.background = lvl.color;
  txt.textContent = pwd ? lvl.text : '';
  txt.style.color = lvl.color;
});

document.getElementById('registerForm').addEventListener('submit', function(e) {
  const pwd = document.getElementById('password').value;
  const con = document.getElementById('confirmPassword').value;
  if (pwd !== con) {
    e.preventDefault();
    showToast('Passwords do not match!', 'error');
    return;
  }
  const btn = document.getElementById('registerBtn');
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';
  btn.disabled = true;
});
</script>
</body>
</html>
