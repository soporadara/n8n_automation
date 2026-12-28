/* ==========================================================================
   TYPHON TERROR XIX Showroom — Interactions, Ecwid Bridge & 60fps Animations
   ========================================================================== */

(function () {
  'use strict';

  // 1. Transparent-to-Solid Header Scroll Transition
  const header = document.querySelector('.site-header');
  const handleScroll = () => {
    if (!header) return;
    if (window.scrollY > 36) {
      header.classList.add('is-scrolled');
    } else {
      header.classList.remove('is-scrolled');
    }
  };
  window.addEventListener('scroll', handleScroll, { passive: true });
  handleScroll();

  // Mobile Menu Toggle
  const navToggle = document.querySelector('.nav-toggle');
  const mainNav = document.querySelector('.main-nav');
  if (navToggle && mainNav) {
    navToggle.addEventListener('click', () => {
      const open = mainNav.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', String(open));
    });
  }

  // 2. IntersectionObserver Scroll-Reveal System ([data-reveal])
  const revealEls = document.querySelectorAll('[data-reveal]');
  if ('IntersectionObserver' in window && revealEls.length) {
    const revealObs = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
    );
    revealEls.forEach((el) => revealObs.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('is-visible'));
  }

  // 3. Animated Numeric Spec Counters ([data-count])
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const counterEls = document.querySelectorAll('[data-count]');
  const animateCounter = (el) => {
    const target = parseFloat(el.dataset.count || '0');
    const decimals = parseInt(el.dataset.decimals || '0', 10);
    const prefix = el.dataset.prefix || '';
    const suffix = el.dataset.suffix || '';
    if (reducedMotion) {
      el.textContent = prefix + target.toLocaleString(undefined, { minimumFractionDigits: decimals, maximumFractionDigits: decimals }) + suffix;
      return;
    }
    const duration = 1200;
    const start = performance.now();
    const tick = (now) => {
      const p = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - p, 3);
      const val = target * eased;
      el.textContent = prefix + val.toLocaleString(undefined, { minimumFractionDigits: decimals, maximumFractionDigits: decimals }) + suffix;
      if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };

  if ('IntersectionObserver' in window && counterEls.length) {
    const countObs = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.35 }
    );
    counterEls.forEach((el) => countObs.observe(el));
  } else {
    counterEls.forEach(animateCounter);
  }

  // 4. Product Card Thumbnail Gallery Switcher
  document.querySelectorAll('.product-card').forEach((card) => {
    const mainImg = card.querySelector('.product-stage img');
    const thumbs = card.querySelectorAll('.thumb-btn');
    thumbs.forEach((btn) => {
      btn.addEventListener('click', () => {
        const src = btn.dataset.src;
        if (mainImg && src) {
          mainImg.src = src;
        }
        thumbs.forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
      });
    });
  });

  // 5. Ecwid Storefront Direct Bridge (Open Product & Search-in-Script)
  const queueEcwidAction = (fn) => {
    if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
      fn();
    } else if (window.Ecwid && window.Ecwid.OnAPILoaded && typeof window.Ecwid.OnAPILoaded.add === 'function') {
      window.Ecwid.OnAPILoaded.add(fn);
    } else {
      window.__pendingEcwidActions = window.__pendingEcwidActions || [];
      window.__pendingEcwidActions.push(fn);
      const poll = setInterval(() => {
        if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
          clearInterval(poll);
          const q = window.__pendingEcwidActions.splice(0);
          q.forEach((cb) => cb());
        }
      }, 250);
      setTimeout(() => clearInterval(poll), 15000);
    }
  };

  window.openEcwidProduct = function (productId) {
    const storeEl = document.getElementById('ecwid-store');
    if (storeEl) {
      storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      queueEcwidAction(() => {
        window.Ecwid.openPage('product', { id: Number(productId) });
      });
    } else {
      window.location.href = 'shop.html?product=' + encodeURIComponent(productId);
    }
  };

  window.searchEcwidStore = function (keywords) {
    const query = (keywords || '').trim();
    const storeEl = document.getElementById('ecwid-store');
    if (storeEl) {
      storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      queueEcwidAction(() => {
        window.Ecwid.openPage('search', { keywords: query });
      });
    } else {
      window.location.href = 'shop.html?q=' + encodeURIComponent(query);
    }
  };

  // Bind [data-ecwid-product] buttons
  document.querySelectorAll('[data-ecwid-product]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      window.openEcwidProduct(btn.dataset.ecwidProduct);
    });
  });

  // Bind Store Search Form & Quick-Search Chips
  const searchForm = document.getElementById('store-search-form');
  const searchInput = document.getElementById('store-search-input');
  if (searchForm && searchInput) {
    searchForm.addEventListener('submit', (e) => {
      e.preventDefault();
      window.searchEcwidStore(searchInput.value);
    });
  }
  document.querySelectorAll('[data-search-chip]').forEach((chip) => {
    chip.addEventListener('click', () => {
      const q = chip.dataset.searchChip || '';
      if (searchInput) searchInput.value = q;
      window.searchEcwidStore(q);
    });
  });

  // Auto-open product or search from query params on shop.html
  const params = new URLSearchParams(window.location.search);
  if (document.getElementById('ecwid-store')) {
    if (params.get('product')) {
      queueEcwidAction(() => {
        window.Ecwid.openPage('product', { id: Number(params.get('product')) });
      });
    } else if (params.get('q')) {
      const q = params.get('q');
      if (searchInput) searchInput.value = q;
      queueEcwidAction(() => {
        window.Ecwid.openPage('search', { keywords: q });
      });
    }
  }

  // 6. FAQ Accordion
  document.querySelectorAll('.faq-question').forEach((btn) => {
    btn.addEventListener('click', () => {
      const item = btn.closest('.faq-item');
      if (!item) return;
      item.classList.toggle('is-open');
    });
  });

  // 7. Jobsite Walkaround Modal
  const openModalBtn = document.getElementById('open-walkaround-modal');
  const modalBackdrop = document.getElementById('walkaround-modal');
  const closeModalBtn = document.getElementById('close-walkaround-modal');
  if (openModalBtn && modalBackdrop) {
    openModalBtn.addEventListener('click', () => modalBackdrop.classList.add('is-open'));
    if (closeModalBtn) {
      closeModalBtn.addEventListener('click', () => modalBackdrop.classList.remove('is-open'));
    }
    modalBackdrop.addEventListener('click', (e) => {
      if (e.target === modalBackdrop) modalBackdrop.classList.remove('is-open');
    });
  }

  // 8. Demo Form Feedback (Contact & Footer Quote Forms)
  document.querySelectorAll('form[data-quote-form]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const status = form.querySelector('.form-status');
      if (status) {
        status.textContent = 'Request received. Our Commerce, CA specialists will reply shortly or call +1 (213) 214-2203.';
        status.style.color = '#10b981';
      }
      form.reset();
    });
  });
})();
