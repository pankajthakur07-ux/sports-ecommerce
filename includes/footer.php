<?php
// Footer include
?>
<!-- Marquee -->
<div class="marquee-section">
  <div class="marquee-track">
    <?php $items = ['Free Shipping Over ₹999','Premium Quality Gear','Official Licensed Products','30-Day Returns','Secure Payments','Top Brands'];
    $repeated = array_merge($items,$items,$items);
    foreach($repeated as $item): ?>
      <div class="marquee-item"><i class="fas fa-star"></i><?= $item ?></div>
    <?php endforeach; ?>
  </div>
</div>

<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="logo"><i class="fas fa-bolt" style="color:var(--accent);margin-right:8px;"></i>Sport<span>Zone</span></div>
        <p>India's premier destination for premium sports equipment, apparel and accessories. Elevate your game with world-class gear.</p>
      </div>
      <div class="footer-col">
        <h4>Shop</h4>
        <ul>
          <?php foreach(getCategories() as $cat): ?>
          <li><a href="/sports%20e%20commerce/products.php?category=<?= $cat['slug'] ?>"><?= sanitize($cat['name']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Help</h4>
        <ul>
          <li><a href="#">About Us</a></li>
          <li><a href="#">Contact</a></li>
          <li><a href="#">FAQs</a></li>
          <li><a href="#">Shipping Policy</a></li>
          <li><a href="#">Returns</a></li>
          <li><a href="#">Track Order</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Contact</h4>
        <ul>
          <li><a href="mailto:support@sportzone.in"><i class="fas fa-envelope" style="margin-right:8px;color:var(--accent);"></i>support@sportzone.in</a></li>
          <li><a href="tel:+911800001234"><i class="fas fa-phone" style="margin-right:8px;color:var(--accent);"></i>1800-001-2345</a></li>
          <li><a href="#"><i class="fas fa-map-marker-alt" style="margin-right:8px;color:var(--accent);"></i>Mumbai, India</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> SportZone. All rights reserved.</span>
      <span>Made with <i class="fas fa-heart" style="color:var(--accent);"></i> for Sports Lovers</span>
    </div>
  </div>
</footer>

<script src="/sports%20e%20commerce/assets/js/main.js"></script>
<?php if (isset($extraJS)): ?>
  <script src="<?= $extraJS ?>"></script>
<?php endif; ?>
</body>
</html>
