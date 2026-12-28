window.ec = window.ec || {};
window.ec.config = window.ec.config || {};
window.ec.config.storefrontUrls = { cleanUrls: true };

(function () {
  const ecwidQueue = [];
  let ecwidReady = false;

  function flushEcwidQueue() {
    ecwidReady = true;
    while (ecwidQueue.length) {
      const fn = ecwidQueue.shift();
      try { fn(); } catch (e) { /* noop */ }
    }
  }

  function runWhenEcwidReady(fn) {
    if (window.Ecwid && typeof window.Ecwid.openPage === 'function' && ecwidReady) {
      fn();
      return;
    }
    ecwidQueue.push(fn);
    if (window.Ecwid && window.Ecwid.OnAPILoaded && typeof window.Ecwid.OnAPILoaded.add === 'function') {
      window.Ecwid.OnAPILoaded.add(flushEcwidQueue);
    }
  }

  function attachEcwidWatcher() {
    if (window.Ecwid && window.Ecwid.OnAPILoaded) {
      window.Ecwid.OnAPILoaded.add(flushEcwidQueue);
      return;
    }
    let tries = 0;
    const timer = setInterval(() => {
      tries += 1;
      if (window.Ecwid && window.Ecwid.OnAPILoaded) {
        clearInterval(timer);
        window.Ecwid.OnAPILoaded.add(flushEcwidQueue);
      } else if (tries > 60) {
        clearInterval(timer);
      }
    }, 250);
  }
  attachEcwidWatcher();

  window.openEcwidProduct = function (productId) {
    const storeEl = document.getElementById('ecwid-store');
    if (storeEl) {
      storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      runWhenEcwidReady(() => {
        window.Ecwid.openPage('product', { id: Number(productId) });
      });
    } else {
      window.location.href = 'shop.html?product=' + encodeURIComponent(productId) + '#ecwid-store';
    }
  };

  window.searchEcwidStore = function (query) {
    const q = (query || '').trim();
    const storeEl = document.getElementById('ecwid-store');
    if (storeEl) {
      storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      runWhenEcwidReady(() => {
        if (q) {
          window.Ecwid.openPage('search', { keywords: q });
        } else {
          window.Ecwid.openPage('category', { id: 0 });
        }
      });
    } else {
      window.location.href = 'shop.html?q=' + encodeURIComponent(q) + '#ecwid-store';
    }
  };

  document.addEventListener('DOMContentLoaded', () => {
    // Handle deep-linked ?product= or ?q= on shop.html
    const params = new URLSearchParams(window.location.search);
    const pid = params.get('product');
    const q = params.get('q');
    if (pid && document.getElementById('ecwid-store')) {
      runWhenEcwidReady(() => window.Ecwid.openPage('product', { id: Number(pid) }));
    } else if (q && document.getElementById('ecwid-store')) {
      const storeInput = document.getElementById('store-search-input');
      if (storeInput) storeInput.value = q;
      runWhenEcwidReady(() => window.Ecwid.openPage('search', { keywords: q }));
    }

    // Sticky navbar shrink-on-scroll
    const header = document.querySelector('.site-header');
    if (header) {
      const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 36);
      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();
    }

    // Mobile nav toggle
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('.main-nav');
    if (toggle && nav) {
      toggle.addEventListener('click', () => nav.classList.toggle('open'));
    }

    // Header SKU search form
    document.querySelectorAll('[data-ecwid-search-form]').forEach((form) => {
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        const input = form.querySelector('input');
        window.searchEcwidStore(input ? input.value : '');
      });
    });

    // Quick-search chips
    document.querySelectorAll('[data-search-chip]').forEach((chip) => {
      chip.addEventListener('click', () => {
        const kw = chip.getAttribute('data-search-chip') || '';
        const storeInput = document.getElementById('store-search-input');
        if (storeInput) storeInput.value = kw;
        window.searchEcwidStore(kw);
      });
    });

    // Product open triggers
    document.querySelectorAll('[data-ecwid-product]').forEach((btn) => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        const id = btn.getAttribute('data-ecwid-product');
        if (id) window.openEcwidProduct(id);
      });
    });

    // Hero interactive spotlight stage switcher
    const stageImg = document.getElementById('hero-stage-img');
    const stageThumbs = document.querySelectorAll('.stage-thumb');
    if (stageImg && stageThumbs.length) {
      stageThumbs.forEach((btn) => {
        btn.addEventListener('click', () => {
          const src = btn.getAttribute('data-stage-src');
          if (!src) return;
          stageThumbs.forEach((b) => b.classList.remove('active'));
          btn.classList.add('active');
          stageImg.style.opacity = '0.25';
          setTimeout(() => {
            stageImg.src = src;
            stageImg.style.opacity = '1';
          }, 140);
        });
      });
    }

    // Product card gallery switcher
    document.querySelectorAll('.product-card').forEach((card) => {
      const mainImg = card.querySelector('.product-main-img');
      const thumbs = card.querySelectorAll('.p-thumb');
      thumbs.forEach((t) => {
        t.addEventListener('click', () => {
          const src = t.getAttribute('data-src');
          if (!src || !mainImg) return;
          thumbs.forEach((b) => b.classList.remove('active'));
          t.classList.add('active');
          mainImg.src = src;
        });
      });
    });

    // Category filter tabs on home catalog
    const filterBtns = document.querySelectorAll('[data-filter]');
    const productCards = document.querySelectorAll('.product-card[data-category]');
    if (filterBtns.length && productCards.length) {
      filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
          const cat = btn.getAttribute('data-filter');
          filterBtns.forEach((b) => b.classList.remove('active'));
          btn.classList.add('active');
          productCards.forEach((card) => {
            const match = cat === 'all' || card.getAttribute('data-category') === cat;
            card.style.display = match ? 'flex' : 'none';
          });
        });
      });
    }

    // FAQ accordion
    document.querySelectorAll('.faq-q').forEach((btn) => {
      btn.addEventListener('click', () => {
        const item = btn.closest('.faq-item');
        if (item) item.classList.toggle('open');
      });
    });

    // Contact form confirmation
    const contactForm = document.getElementById('quote-form');
    if (contactForm) {
      contactForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const status = document.getElementById('form-status');
        if (status) {
          status.textContent = 'Request received. Our Commerce, CA dispatch team will respond within 1 business day.';
          status.style.color = '#2f3627';
        }
        contactForm.reset();
      });
    }

    // Scroll reveal IntersectionObserver
    const revealEls = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window && revealEls.length) {
      const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            io.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12 });
      revealEls.forEach((el) => io.observe(el));
    } else {
      revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // Animated numeric spec counters
    const counters = document.querySelectorAll('[data-count]');
    if ('IntersectionObserver' in window && counters.length) {
      const cio = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          const el = entry.target;
          const target = parseFloat(el.getAttribute('data-count') || '0');
          const decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
          const suffix = el.getAttribute('data-suffix') || '';
          const start = performance.now();
          const duration = 1100;
          function tick(now) {
            const p = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - p, 3);
            const val = target * eased;
            el.textContent = (decimals ? val.toFixed(decimals) : Math.round(val).toLocaleString()) + suffix;
            if (p < 1) requestAnimationFrame(tick);
          }
          requestAnimationFrame(tick);
          cio.unobserve(el);
        });
      }, { threshold: 0.3 });
      counters.forEach((c) => cio.observe(c));
    }
  });
})();
