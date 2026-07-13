<?php
$pageTitle = 'About Us';
require_once 'includes/header.php';
?>
<div class="container" style="padding:50px 0 100px;">
  <div class="breadcrumb">
    <a href="index.php">Home</a>
    <i class="fas fa-chevron-right"></i>
    <span>About Us</span>
  </div>

  <!-- Hero -->
  <div style="text-align:center;padding:60px 20px 50px;">
    <div class="hero-badge" style="width:fit-content;margin:0 auto 16px;"><i class="fas fa-bolt"></i> Our Story</div>
    <h1 style="font-size:2.8rem;font-weight:900;margin-bottom:16px;">About <span style="color:var(--accent);">SportZone</span></h1>
    <p style="color:var(--text-secondary);font-size:1.1rem;max-width:600px;margin:0 auto;">India's premier destination for premium sports equipment, apparel and accessories. We help athletes perform at their best.</p>
  </div>

  <!-- Stats -->
  <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:60px;">
    <?php $stats = [['50K+','Athletes Served'],['200+','Top Brands'],['15+','Sport Categories'],['99%','Happy Customers']];
    foreach($stats as $s): ?>
    <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);padding:28px;text-align:center;">
      <div style="font-size:2.2rem;font-weight:900;color:var(--accent);margin-bottom:6px;"><?= $s[0] ?></div>
      <div style="font-size:0.875rem;color:var(--text-secondary);"><?= $s[1] ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Mission -->
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center;margin-bottom:60px;">
    <div>
      <span class="label">Our Mission</span>
      <h2 style="font-size:2rem;font-weight:800;margin:12px 0 20px;">Elevate Every <span style="color:var(--accent);">Athlete's Game</span></h2>
      <p style="color:var(--text-secondary);line-height:1.9;margin-bottom:16px;">Founded in 2020, SportZone was born from a passion for sports and a frustration with poor-quality gear. We believe every athlete — from beginner to professional — deserves access to world-class equipment at fair prices.</p>
      <p style="color:var(--text-secondary);line-height:1.9;">We partner directly with top brands like Nike, Adidas, Puma, SS, Wilson and more to bring you authentic products with the best deals in India.</p>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
      <?php $values = [['fas fa-medal','Quality First','Only genuine, top-grade products from verified brands'],['fas fa-tags','Fair Pricing','Best prices guaranteed with regular sale offers'],['fas fa-shipping-fast','Fast Delivery','Pan-India delivery in 3–5 business days'],['fas fa-headset','24/7 Support','Always here to help before, during and after your purchase']];
      foreach($values as $v): ?>
      <div style="background:var(--bg-glass);border:1px solid var(--border);border-radius:12px;padding:20px;">
        <i class="<?= $v[0] ?>" style="color:var(--accent);font-size:1.5rem;margin-bottom:10px;display:block;"></i>
        <div style="font-weight:700;font-size:0.9rem;margin-bottom:6px;"><?= $v[1] ?></div>
        <div style="font-size:0.8rem;color:var(--text-muted);"><?= $v[2] ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- CTA -->
  <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);padding:48px;text-align:center;">
    <h3 style="font-size:1.6rem;font-weight:800;margin-bottom:12px;">Ready to Elevate Your Game?</h3>
    <p style="color:var(--text-secondary);margin-bottom:24px;">Explore our complete range of sports equipment and apparel.</p>
    <a href="products.php" class="btn btn-primary btn-lg"><i class="fas fa-shopping-bag"></i> Shop Now</a>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
