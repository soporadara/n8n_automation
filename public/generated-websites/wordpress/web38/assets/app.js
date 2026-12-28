/* ==========================================================================
   TYPHON KUVUO 4.0 Mini Excavator Hub — Interactive Engine & Ecwid Bridge
   ========================================================================== */

(function () {
  'use strict';

  /* ------------------------------------------------------------------------
     1. Sticky Glass Navbar Shrink-on-Scroll & Mobile Drawer
     ------------------------------------------------------------------------ */
  const header = document.querySelector('.site-header');
  const onScroll = () => {
    if (!header) return;
    header.classList.toggle('is-scrolled', window.scrollY > 32);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  const mobileToggle = document.querySelector('[data-mobile-toggle]');
  const navLinks = document.querySelector('.nav-links');
  if (mobileToggle && navLinks) {
    mobileToggle.addEventListener('click', () => {
      const open = navLinks.classList.toggle('is-open');
      mobileToggle.setAttribute('aria-expanded', String(open));
    });
  }

  /* ------------------------------------------------------------------------
     2. IntersectionObserver Scroll-Reveal System ([data-reveal])
     ------------------------------------------------------------------------ */
  const revealEls = document.querySelectorAll('[data-reveal]');
  if ('IntersectionObserver' in window && revealEls.length) {
    const revealObs = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
    );
    revealEls.forEach((el) => revealObs.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('is-visible'));
  }

  /* ------------------------------------------------------------------------
     3. Animated Numeric Spec Counters ([data-counter])
     ------------------------------------------------------------------------ */
  const counterEls = document.querySelectorAll('[data-counter]');
  const animateCounter = (el) => {
    const target = parseFloat(el.getAttribute('data-counter') || '0');
    const decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
    const duration = 1100;
    const start = performance.now();

    const tick = (now) => {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      const current = target * eased;
      el.textContent = decimals > 0 ? current.toFixed(decimals) : Math.round(current).toLocaleString();
      if (progress < 1) {
        requestAnimationFrame(tick);
      } else {
        el.textContent = decimals > 0 ? target.toFixed(decimals) : Math.round(target).toLocaleString();
      }
    };
    requestAnimationFrame(tick);
  };

  if ('IntersectionObserver' in window && counterEls.length) {
    const counterObs = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.35 }
    );
    counterEls.forEach((el) => counterObs.observe(el));
  } else {
    counterEls.forEach((el) => animateCounter(el));
  }

  /* ------------------------------------------------------------------------
     4. Product Card Thumbnail Gallery Switcher & Category Filter
     ------------------------------------------------------------------------ */
  document.querySelectorAll('.product-card').forEach((card) => {
    const mainImg = card.querySelector('.product-media img');
    const thumbs = card.querySelectorAll('.product-thumb');
    thumbs.forEach((btn) => {
      btn.addEventListener('click', () => {
        const src = btn.getAttribute('data-src');
        if (mainImg && src) {
          mainImg.src = src;
          thumbs.forEach((t) => t.classList.remove('is-active'));
          btn.classList.add('is-active');
        }
      });
    });
  });

  const filterTabs = document.querySelectorAll('[data-filter-tab]');
  const productCards = document.querySelectorAll('.product-card[data-category]');
  filterTabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      const cat = tab.getAttribute('data-filter-tab');
      filterTabs.forEach((t) => t.classList.remove('is-active'));
      tab.classList.add('is-active');
      productCards.forEach((card) => {
        const show = cat === 'all' || card.getAttribute('data-category') === cat;
        card.style.display = show ? '' : 'none';
      });
    });
  });

  /* ------------------------------------------------------------------------
     5. FAQ Accordion
     ------------------------------------------------------------------------ */
  document.querySelectorAll('.faq-trigger').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      const item = trigger.closest('.faq-item');
      const panel = item ? item.querySelector('.faq-panel') : null;
      if (!item || !panel) return;
      const isOpen = item.classList.toggle('is-open');
      trigger.setAttribute('aria-expanded', String(isOpen));
      panel.style.maxHeight = isOpen ? panel.scrollHeight + 'px' : '0px';
    });
  });

  /* ------------------------------------------------------------------------
     6. Ecwid Storefront #80100025 API Bridge (Clean URLs + Safe Queuing)
     ------------------------------------------------------------------------ */
  const runWhenEcwidReady = (callback) => {
    if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
      callback();
      return;
    }
    if (window.Ecwid && window.Ecwid.OnAPILoaded && typeof window.Ecwid.OnAPILoaded.add === 'function') {
      window.Ecwid.OnAPILoaded.add(callback);
      return;
    }
    let attempts = 0;
    const poll = setInterval(() => {
      attempts += 1;
      if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
        clearInterval(poll);
        callback();
      } else if (attempts > 80) {
        clearInterval(poll);
      }
    }, 150);
  };

  const scrollToStore = () => {
    const storeEl = document.getElementById('ecwid-store');
    if (storeEl) {
      storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      return true;
    }
    return false;
  };

  window.openEcwidProduct = function (productId) {
    const id = parseInt(productId, 10);
    if (!id) return;
    if (scrollToStore()) {
      runWhenEcwidReady(() => {
        window.Ecwid.openPage('product', { id: id });
      });
    } else {
      window.location.href = 'shop.html?product=' + encodeURIComponent(id) + '#ecwid-store';
    }
  };

  window.searchEcwidStore = function (keywords) {
    const query = (keywords || '').trim();
    if (!query) return;
    if (scrollToStore()) {
      runWhenEcwidReady(() => {
        window.Ecwid.openPage('search', { keywords: query });
      });
    } else {
      window.location.href = 'shop.html?search=' + encodeURIComponent(query) + '#ecwid-store';
    }
  };

  // Delegate clicks on [data-ecwid-product]
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-ecwid-product]');
    if (!btn) return;
    e.preventDefault();
    const id = btn.getAttribute('data-ecwid-product');
    window.openEcwidProduct(id);
  });

  // Bind store search forms & quick chips
  document.querySelectorAll('[data-store-search-form]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const input = form.querySelector('input[type="search"], input[type="text"]');
      if (input && input.value.trim()) {
        closeSearchModal();
        window.searchEcwidStore(input.value.trim());
      }
    });
  });

  document.querySelectorAll('[data-search-chip]').forEach((chip) => {
    chip.addEventListener('click', () => {
      const kw = chip.getAttribute('data-search-chip');
      const mainInput = document.querySelector('#store-search-input');
      if (mainInput) mainInput.value = kw;
      closeSearchModal();
      window.searchEcwidStore(kw);
    });
  });

  // Handle URL deep-links (?product=ID or ?search=QUERY) on shop.html / index.html
  const params = new URLSearchParams(window.location.search);
  const deepProduct = params.get('product');
  const deepSearch = params.get('search');
  if (deepProduct && document.getElementById('ecwid-store')) {
    runWhenEcwidReady(() => {
      window.Ecwid.openPage('product', { id: parseInt(deepProduct, 10) });
    });
  } else if (deepSearch && document.getElementById('ecwid-store')) {
    const mainInput = document.querySelector('#store-search-input');
    if (mainInput) mainInput.value = deepSearch;
    runWhenEcwidReady(() => {
      window.Ecwid.openPage('search', { keywords: deepSearch });
    });
  }

  /* ------------------------------------------------------------------------
     7. Header Search Modal
     ------------------------------------------------------------------------ */
  const modalBackdrop = document.querySelector('[data-search-modal]');
  const openSearchModal = () => {
    if (!modalBackdrop) return;
    modalBackdrop.classList.add('is-open');
    const inp = modalBackdrop.querySelector('input');
    if (inp) setTimeout(() => inp.focus(), 60);
  };
  const closeSearchModal = () => {
    if (!modalBackdrop) return;
    modalBackdrop.classList.remove('is-open');
  };

  document.querySelectorAll('[data-open-search]').forEach((btn) => {
    btn.addEventListener('click', openSearchModal);
  });
  document.querySelectorAll('[data-close-search]').forEach((btn) => {
    btn.addEventListener('click', closeSearchModal);
  });
  if (modalBackdrop) {
    modalBackdrop.addEventListener('click', (e) => {
      if (e.target === modalBackdrop) closeSearchModal();
    });
  }
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeSearchModal();
  });

  /* ------------------------------------------------------------------------
     8. Contact / Freight Quote Form Handler
     ------------------------------------------------------------------------ */
  const contactForm = document.querySelector('[data-contact-form]');
  if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const status = contactForm.querySelector('[data-form-status]');
      if (status) {
        status.textContent = 'Request received. Our Commerce, CA sales desk will contact you shortly, or call +1 (213) 214-2203 for immediate dispatch.';
        status.style.display = 'block';
      }
      contactForm.reset();
    });
  }
})();
