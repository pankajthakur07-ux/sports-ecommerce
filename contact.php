<?php
$pageTitle = 'Contact Us';
require_once 'includes/header.php';
$sent = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name    = sanitize($_POST['name'] ?? '');
  $email   = sanitize($_POST['email'] ?? '');
  $subject = sanitize($_POST['subject'] ?? '');
  $message = sanitize($_POST['message'] ?? '');
  if ($name && $email && $subject && $message) {
    $sent = true; // In real project, use mail() or SMTP here
  } else {
    $error = 'Please fill in all fields.';
  }
}
?>
<div class="container" style="padding:50px 0 100px;">
  <div class="breadcrumb">
    <a href="index.php">Home</a>
    <i class="fas fa-chevron-right"></i>
    <span>Contact Us</span>
  </div>

  <div style="text-align:center;padding:50px 20px 40px;">
    <div class="hero-badge" style="width:fit-content;margin:0 auto 16px;"><i class="fas fa-headset"></i> Get In Touch</div>
    <h1 style="font-size:2.5rem;font-weight:900;margin-bottom:12px;">Contact <span style="color:var(--accent);">SportZone</span></h1>
    <p style="color:var(--text-secondary);max-width:500px;margin:0 auto;">Have a question, feedback or need help? We're here for you 24/7.</p>
  </div>

  <div style="display:grid;grid-template-columns:1fr 2fr;gap:40px;max-width:1000px;margin:0 auto;">

    <!-- Info Cards -->
    <div style="display:flex;flex-direction:column;gap:16px;">
      <?php $contacts = [
        ['fas fa-envelope','Email Us','support@sportzone.in','mailto:support@sportzone.in'],
        ['fas fa-phone','Call Us','1800-001-2345','tel:+911800001234'],
        ['fas fa-map-marker-alt','Visit Us','SportZone HQ, Mumbai, Maharashtra, India 400001','#'],
        ['fas fa-clock','Working Hours','Mon–Sat: 9 AM – 8 PM IST','#'],
      ];
      foreach($contacts as $c): ?>
      <a href="<?= $c[3] ?>" style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;display:flex;gap:14px;align-items:flex-start;text-decoration:none;transition:var(--transition);" onmouseover="this.style.borderColor='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'">
        <div style="width:40px;height:40px;background:var(--gradient-accent);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <i class="<?= $c[0] ?>" style="color:#fff;"></i>
        </div>
        <div>
          <div style="font-weight:700;font-size:0.85rem;margin-bottom:4px;"><?= $c[1] ?></div>
          <div style="color:var(--text-secondary);font-size:0.82rem;"><?= $c[2] ?></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>

    <!-- Contact Form -->
    <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);padding:36px;">
      <h3 style="font-size:1.2rem;font-weight:800;margin-bottom:24px;"><i class="fas fa-paper-plane" style="color:var(--accent);margin-right:8px;"></i>Send a Message</h3>

      <?php if ($sent): ?>
      <div style="background:rgba(0,212,170,0.1);border:1px solid rgba(0,212,170,0.4);border-radius:12px;padding:20px;text-align:center;">
        <i class="fas fa-check-circle" style="color:#00d4aa;font-size:2rem;margin-bottom:10px;display:block;"></i>
        <div style="font-weight:700;color:#00d4aa;margin-bottom:6px;">Message Sent!</div>
        <div style="font-size:0.875rem;color:var(--text-secondary);">Thank you for contacting us. We'll get back to you within 24 hours.</div>
      </div>
      <?php else: ?>
      <?php if ($error): ?>
        <div class="alert alert-error" style="margin-bottom:16px;"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
      <?php endif; ?>
      <form method="POST">
        <div class="form-row">
          <div class="form-group">
            <label>Your Name *</label>
            <input type="text" name="name" class="form-control" placeholder="John Doe" value="<?= sanitize($_POST['name'] ?? (isLoggedIn() ? $_SESSION['user_name'] : '')) ?>" required>
          </div>
          <div class="form-group">
            <label>Email Address *</label>
            <input type="email" name="email" class="form-control" placeholder="john@example.com" value="<?= sanitize($_POST['email'] ?? '') ?>" required>
          </div>
        </div>
        <div class="form-group">
          <label>Subject *</label>
          <input type="text" name="subject" class="form-control" placeholder="e.g. Order issue, Product query..." value="<?= sanitize($_POST['subject'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label>Message *</label>
          <textarea name="message" class="form-control" rows="5" placeholder="Describe your query in detail..." required><?= sanitize($_POST['message'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-lg" style="width:100%;margin-top:8px;">
          <i class="fas fa-paper-plane"></i> Send Message
        </button>
      </form>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
