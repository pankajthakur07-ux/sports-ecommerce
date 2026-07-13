// =====================================================
// SportZone – Main JavaScript
// =====================================================

document.addEventListener('DOMContentLoaded', () => {

  // ── Mobile Nav ──────────────────────────────────
  const hamburger     = document.getElementById('hamburger');
  const mobileNav     = document.getElementById('mobileNav');
  const mobileNavClose= document.getElementById('mobileNavClose');

  if (hamburger) {
    hamburger.addEventListener('click', () => {
      mobileNav.classList.add('open');
      document.body.style.overflow = 'hidden';
    });
  }
  if (mobileNavClose) {
    mobileNavClose.addEventListener('click', closeMobileNav);
  }

  function closeMobileNav() {
    mobileNav.classList.remove('open');
    document.body.style.overflow = '';
  }

  // Close on backdrop click
  if (mobileNav) {
    mobileNav.addEventListener('click', e => {
      if (e.target === mobileNav) closeMobileNav();
    });
  }

  // ── Intersection Observer Animations ─────────────
  const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
        observer.unobserve(entry.target);
      }
    });
  }, observerOptions);

  document.querySelectorAll('.animate-fade-up').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
  });

  // ── Toast System ─────────────────────────────────
  window.showToast = function(message, type = 'info', duration = 3500) {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    const icons = { success: 'fa-check-circle', error: 'fa-exclamation-circle', info: 'fa-info-circle' };
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `<i class="fas ${icons[type] || icons.info} ${type}"></i><span>${message}</span>`;
    container.appendChild(toast);
    setTimeout(() => {
      toast.style.opacity = '0';
      toast.style.transform = 'translateX(50px)';
      toast.style.transition = 'all 0.3s ease';
      setTimeout(() => toast.remove(), 300);
    }, duration);
  };

  // ── Cart Badge Update ─────────────────────────────
  window.updateCartBadge = function(count) {
    const badges = document.querySelectorAll('#cartBadge, .cart-badge');
    badges.forEach(badge => {
      if (count > 0) {
        badge.textContent = count;
        badge.style.display = 'flex';
      } else {
        badge.style.display = 'none';
      }
    });
    // Update cart count links
    const cartCountEls = document.querySelectorAll('.cart-count-text');
    cartCountEls.forEach(el => el.textContent = count);
  };

  // ── Navbar Scroll Effect ──────────────────────────
  const navbar = document.querySelector('.navbar');
  if (navbar) {
    window.addEventListener('scroll', () => {
      navbar.style.backdropFilter = window.scrollY > 20 ? 'blur(25px)' : 'blur(20px)';
    }, { passive: true });
  }

  // ── Smooth scroll for anchor links ────────────────
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', e => {
      const target = document.querySelector(anchor.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // ── Add to Cart (generic) ─────────────────────────
  window.addToCart = async function(productId, quantity = 1, size = '') {
    try {
      const resp = await fetch('/sports%20e%20commerce/api/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'add', product_id: productId, quantity, size })
      });
      const data = await resp.json();
      if (data.success) {
        showToast('Item added to cart!', 'success');
        updateCartBadge(data.cart_count);
        return true;
      } else {
        showToast(data.error || 'Failed to add item', 'error');
        return false;
      }
    } catch (err) {
      showToast('Network error, please try again', 'error');
      return false;
    }
  };

  // ── View Toggle (grid/list) ───────────────────────
  const viewBtns = document.querySelectorAll('.view-toggle button');
  const productsGrid = document.querySelector('.products-grid');
  viewBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      viewBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      if (productsGrid) {
        const isGrid = btn.dataset.view === 'grid';
        productsGrid.style.gridTemplateColumns = isGrid ? '' : '1fr';
      }
    });
  });

  // ── Size Selector ─────────────────────────────────
  document.querySelectorAll('.size-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const group = btn.closest('.size-options');
      if (group) group.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
    });
  });

  // ── Product Image Gallery ─────────────────────────
  const galleryThumbs = document.querySelectorAll('.thumb');
  const galleryMain   = document.getElementById('galleryMainImg');
  galleryThumbs.forEach(thumb => {
    thumb.addEventListener('click', () => {
      galleryThumbs.forEach(t => t.classList.remove('active'));
      thumb.classList.add('active');
      if (galleryMain) {
        galleryMain.style.opacity = '0';
        galleryMain.style.transform = 'scale(0.95)';
        setTimeout(() => {
          galleryMain.src = thumb.querySelector('img').src;
          galleryMain.style.opacity = '1';
          galleryMain.style.transform = 'scale(1)';
        }, 200);
      }
    });
  });
  if (galleryMain) {
    galleryMain.style.transition = 'opacity 0.2s ease, transform 0.2s ease';
  }

  // ── Quantity Controls ─────────────────────────────
  document.querySelectorAll('.qty-minus').forEach(btn => {
    btn.addEventListener('click', () => {
      const span = btn.nextElementSibling;
      let val = parseInt(span.textContent) || 1;
      if (val > 1) { val--; span.textContent = val; triggerQtyChange(btn, val); }
    });
  });
  document.querySelectorAll('.qty-plus').forEach(btn => {
    btn.addEventListener('click', () => {
      const span = btn.previousElementSibling;
      let val = parseInt(span.textContent) || 1;
      val++;
      span.textContent = val;
      triggerQtyChange(btn, val);
    });
  });

  function triggerQtyChange(btn, val) {
    const hiddenInput = btn.closest('.qty-control')?.querySelector('input[type="hidden"]');
    if (hiddenInput) { hiddenInput.value = val; }
    btn.closest('.qty-control')?.dispatchEvent(new CustomEvent('qtychange', { detail: { qty: val } }));
  }

  // ── Price Range Slider ────────────────────────────
  const priceRange = document.getElementById('priceRange');
  const priceMax   = document.getElementById('priceMax');
  if (priceRange && priceMax) {
    priceRange.addEventListener('input', () => {
      priceMax.textContent = '₹' + parseInt(priceRange.value).toLocaleString();
    });
  }

  // ── Auto-dismiss flash messages ───────────────────
  document.querySelectorAll('.alert').forEach(alert => {
    setTimeout(() => {
      alert.style.opacity = '0';
      alert.style.transition = 'opacity 0.5s';
      setTimeout(() => alert.remove(), 500);
    }, 5000);
  });

  // ── Confirm Dialogs ───────────────────────────────
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
      if (!confirm(el.dataset.confirm)) e.preventDefault();
    });
  });

  // ── Number counter animation ──────────────────────
  function animateCounter(el) {
    const target = parseInt(el.dataset.target || el.textContent);
    const suffix = el.dataset.suffix || '';
    const duration = 1500;
    const step = target / (duration / 16);
    let current = 0;
    const timer = setInterval(() => {
      current = Math.min(current + step, target);
      el.textContent = Math.floor(current).toLocaleString() + suffix;
      if (current >= target) clearInterval(timer);
    }, 16);
  }

  // Counter Observer
  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
        counterObserver.unobserve(entry.target);
      }
    });
  });
  document.querySelectorAll('[data-counter]').forEach(el => counterObserver.observe(el));

  // ── Page Loader ───────────────────────────────────
  document.body.style.transition = 'opacity 0.4s ease';
  document.body.style.opacity = '1';

});
