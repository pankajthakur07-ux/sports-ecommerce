<?php
require_once __DIR__ . '/functions.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$cartCount = getCartCount();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>?</text></svg>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' – ' : '' ?>SportZone | Premium Sports Equipment</title>
  <meta name="description" content="<?= isset($pageDesc) ? sanitize($pageDesc) : 'SportZone – India\'s premier online sports store. Shop football, basketball, running gear, cricket equipment and more.' ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Bebas+Neue&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="/sports%20e%20commerce/assets/css/main.css">
  <?php if (isset($extraCSS)): ?>
    <link rel="stylesheet" href="<?= $extraCSS ?>">
  <?php endif; ?>
</head>
<body>

<!-- Toast Container -->
<div class="toast-container" id="toastContainer"></div>

<!-- Mobile Nav -->
<div class="mobile-nav" id="mobileNav">
  <button class="close-btn" id="mobileNavClose"><i class="fas fa-times"></i></button>
  <a href="/sports%20e%20commerce/index.php" class="<?= $currentPage === 'index' ? 'active' : '' ?>">Home</a>
  <a href="/sports%20e%20commerce/products.php" class="<?= $currentPage === 'products' ? 'active' : '' ?>">Shop</a>
  <?php foreach (getCategories() as $cat): ?>
    <a href="/sports%20e%20commerce/products.php?category=<?= $cat['slug'] ?>"><?= sanitize($cat['name']) ?></a>
  <?php endforeach; ?>
  <?php if (isLoggedIn()): ?>
    <a href="/sports%20e%20commerce/account.php">My Account</a>
    <a href="/sports%20e%20commerce/api/auth.php?action=logout">Logout</a>
  <?php else: ?>
    <a href="/sports%20e%20commerce/login.php">Login</a>
    <a href="/sports%20e%20commerce/register.php">Register</a>
  <?php endif; ?>
</div>

<!-- Navbar -->
<nav class="navbar">
  <div class="nav-inner">
    <!-- Logo -->
    <a href="/sports%20e%20commerce/index.php" class="logo">
      <i class="fas fa-bolt"></i> Sport<span>Zone</span>
    </a>

    <!-- Nav Links -->
    <div class="nav-links">
      <a href="/sports%20e%20commerce/index.php" class="<?= $currentPage === 'index' ? 'active' : '' ?>">Home</a>
      <a href="/sports%20e%20commerce/products.php" class="<?= $currentPage === 'products' ? 'active' : '' ?>">Shop</a>
      <?php foreach (getCategories() as $cat): ?>
        <a href="/sports%20e%20commerce/products.php?category=<?= $cat['slug'] ?>"><?= sanitize($cat['name']) ?></a>
      <?php endforeach; ?>
    </div>

    <!-- Search -->
    <form class="nav-search" action="/sports%20e%20commerce/products.php" method="GET">
      <i class="fas fa-search"></i>
      <input type="text" name="search" placeholder="Search products..." value="<?= sanitize($_GET['search'] ?? '') ?>">
    </form>

    <!-- Actions -->
    <div class="nav-actions">
      <a href="/sports%20e%20commerce/cart.php" class="nav-icon-btn" title="Cart">
        <i class="fas fa-shopping-cart"></i>
        <?php if ($cartCount > 0): ?>
          <span class="badge" id="cartBadge"><?= $cartCount ?></span>
        <?php endif; ?>
      </a>
      <?php if (isLoggedIn()): ?>
        <a href="/sports%20e%20commerce/account.php" class="nav-icon-btn" title="Account">
          <i class="fas fa-user"></i>
        </a>
        <?php if (isAdmin()): ?>
          <a href="/sports%20e%20commerce/admin/index.php" class="btn btn-ghost btn-sm">
            <i class="fas fa-cog"></i> Admin
          </a>
        <?php endif; ?>
        <a href="/sports%20e%20commerce/api/auth.php?action=logout" class="btn btn-outline btn-sm">Logout</a>
      <?php else: ?>
        <a href="/sports%20e%20commerce/login.php" class="btn-nav-login">
          <i class="fas fa-sign-in-alt"></i> Login
        </a>
      <?php endif; ?>
    </div>

    <!-- Hamburger -->
    <button class="hamburger" id="hamburger" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>
