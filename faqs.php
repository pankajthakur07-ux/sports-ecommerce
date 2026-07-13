<?php
$pageTitle = 'FAQs';
require_once 'includes/header.php';
$faqs = [
  ['Ordering & Payment', [
    ['How do I place an order?', 'Browse our products, select your size and quantity, add to cart, and proceed to checkout. You can pay via Cash on Delivery, UPI, or Credit/Debit Card.'],
    ['What payment methods do you accept?', 'We accept Cash on Delivery (COD), UPI (PhonePe, GPay, Paytm), Net Banking, and all major Credit/Debit cards (Visa, Mastercard, RuPay).'],
    ['Can I cancel my order?', 'Yes, you can cancel your order before it is shipped. Go to My Account → Orders and click Cancel. Once shipped, cancellation is not possible.'],
    ['Will I get an order confirmation?', 'Yes! An order confirmation page is shown immediately after placing your order with your order number.'],
  ]],
  ['Shipping & Delivery', [
    ['How long does delivery take?', 'Standard delivery takes 3–5 business days pan-India. Metro cities may receive orders in 2–3 days.'],
    ['Is there free shipping?', 'Yes! Orders above ₹999 qualify for FREE shipping. Orders below ₹999 have a flat ₹99 shipping charge.'],
    ['Do you ship across India?', 'Yes, we ship to all major cities and towns across India.'],
    ['How do I track my order?', 'After your order is shipped, the status updates in My Account → Orders. Contact support for tracking details.'],
  ]],
  ['Returns & Refunds', [
    ['What is your return policy?', 'We offer a 30-day return policy from the date of delivery. Products must be unused, unwashed, and in original packaging.'],
    ['How do I return a product?', 'Contact our support team at support@sportzone.in or call 1800-001-2345 within 30 days of delivery to initiate a return.'],
    ['When will I get my refund?', 'Refunds are processed within 5–7 business days after we receive and inspect the returned product.'],
    ['What if I receive a damaged product?', 'If you receive a damaged or wrong product, contact us within 48 hours with photos and we will arrange an immediate replacement.'],
  ]],
  ['Products & Account', [
    ['Are all products genuine?', 'Yes! We source directly from brands and authorized distributors. All products are 100% genuine and authentic.'],
    ['How do I choose the right size?', 'Each product page has a size guide. When in doubt, go one size up for sports apparel.'],
    ['How do I create an account?', 'Click Register on the top navigation bar and fill in your name, email and password to create a free account.'],
    ['Can I write a product review?', 'Yes! After purchasing a product, visit the product page, scroll to the Reviews section and share your experience.'],
  ]],
];
?>
<div class="container" style="padding:50px 0 100px;">
  <div class="breadcrumb">
    <a href="index.php">Home</a>
    <i class="fas fa-chevron-right"></i>
    <span>FAQs</span>
  </div>

  <div style="text-align:center;padding:50px 20px 40px;">
    <div class="hero-badge" style="width:fit-content;margin:0 auto 16px;"><i class="fas fa-question-circle"></i> Help Center</div>
    <h1 style="font-size:2.5rem;font-weight:900;margin-bottom:12px;">Frequently Asked <span style="color:var(--accent);">Questions</span></h1>
    <p style="color:var(--text-secondary);max-width:500px;margin:0 auto;">Everything you need to know about ordering, shipping and returns at SportZone.</p>
  </div>

  <div style="max-width:860px;margin:0 auto;">
    <?php foreach($faqs as $section): ?>
    <div style="margin-bottom:40px;">
      <h2 style="font-size:1.1rem;font-weight:800;color:var(--accent);text-transform:uppercase;letter-spacing:1px;margin-bottom:16px;padding-bottom:10px;border-bottom:1px solid var(--border);">
        <?= $section[0] ?>
      </h2>
      <?php foreach($section[1] as $i => $faq): ?>
      <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:12px;margin-bottom:10px;overflow:hidden;">
        <button onclick="toggleFaq(this)" style="width:100%;text-align:left;padding:18px 20px;display:flex;justify-content:space-between;align-items:center;background:none;border:none;color:var(--text-primary);font-weight:600;font-size:0.95rem;cursor:pointer;font-family:var(--font-main);">
          <?= $faq[0] ?>
          <i class="fas fa-chevron-down" style="color:var(--accent);transition:transform 0.3s;flex-shrink:0;margin-left:12px;"></i>
        </button>
        <div style="display:none;padding:0 20px 18px;color:var(--text-secondary);font-size:0.9rem;line-height:1.8;border-top:1px solid var(--border);">
          <?= $faq[1] ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>

    <div style="background:var(--gradient-card);border:1px solid var(--border);border-radius:var(--radius);padding:32px;text-align:center;margin-top:20px;">
      <i class="fas fa-headset" style="font-size:2rem;color:var(--accent);margin-bottom:12px;display:block;"></i>
      <h3 style="font-weight:800;margin-bottom:8px;">Still have questions?</h3>
      <p style="color:var(--text-secondary);margin-bottom:20px;">Our support team is available 24/7 to help you.</p>
      <a href="contact.php" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Contact Us</a>
    </div>
  </div>
</div>
<script>
function toggleFaq(btn) {
  const answer = btn.nextElementSibling;
  const icon = btn.querySelector('i');
  const isOpen = answer.style.display === 'block';
  answer.style.display = isOpen ? 'none' : 'block';
  icon.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
  btn.style.color = isOpen ? 'var(--text-primary)' : 'var(--accent)';
}
</script>
<?php require_once 'includes/footer.php'; ?>
