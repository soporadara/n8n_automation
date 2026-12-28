/* TYPHON Road Roller Compactor USA — Interactive Showroom & Ecwid Bridge */
(function () {
  'use strict';

  // 1. Transparent-to-Solid Cinematic Header Scroll Behavior
  const header = document.querySelector('.site-header');
  const updateHeader = () => {
    if (!header) return;
    if (window.scrollY > 36) {
      header.classList.add('is-scrolled');
    } else {
      header.classList.remove('is-scrolled');
    }
  };
  updateHeader();
  window.addEventListener('scroll', updateHeader, { passive: true });

  // Mobile Menu Toggle
  const navToggle = document.querySelector('.nav-toggle');
  const mainNav = document.querySelector('.main-nav');
  if (navToggle && mainNav) {
    navToggle.addEventListener('click', () => {
      const open = mainNav.classList.toggle('open');
      navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // 2. IntersectionObserver Scroll Reveal ([data-reveal])
  const revealEls = document.querySelectorAll('[data-reveal]');
  if ('IntersectionObserver' in window && revealEls.length) {
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
    );
    revealEls.forEach((el) => io.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('is-visible'));
  }

  // 3. Animated Numeric Spec Counters ([data-counter])
  const counters = document.querySelectorAll('[data-counter]');
  const animateCounter = (el) => {
    const target = parseFloat(el.getAttribute('data-counter'));
    const decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
    const suffix = el.getAttribute('data-suffix') || '';
    const duration = 1100;
    const start = performance.now();
    const tick = (now) => {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      const value = target * eased;
      el.textContent = value.toFixed(decimals) + suffix;
      if (progress < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };

  if ('IntersectionObserver' in window && counters.length) {
    const cio = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            cio.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.3 }
    );
    counters.forEach((el) => cio.observe(el));
  } else {
    counters.forEach(animateCounter);
  }

  // 4. Product Card Multi-Angle Thumbnail Switcher
  document.querySelectorAll('.product-card').forEach((card) => {
    const mainImg = card.querySelector('.product-media img');
    const thumbs = card.querySelectorAll('.p-thumb');
    thumbs.forEach((btn) => {
      btn.addEventListener('click', () => {
        const src = btn.getAttribute('data-img');
        if (src && mainImg) {
          mainImg.src = src;
          thumbs.forEach((t) => t.classList.remove('active'));
          btn.classList.add('active');
        }
      });
    });
  });

  // 5. Showcase Banner Interactive Gallery Switcher
  const stageImg = document.getElementById('showcase-stage-img');
  const stageCaption = document.getElementById('showcase-caption');
  const stageThumbs = document.querySelectorAll('.showcase-thumb');
  stageThumbs.forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!stageImg) return;
      stageImg.src = btn.getAttribute('data-src');
      if (stageCaption && btn.getAttribute('data-caption')) {
        stageCaption.textContent = btn.getAttribute('data-caption');
      }
      stageThumbs.forEach((t) => t.classList.remove('active'));
      btn.classList.add('active');
    });
  });

  // 6. Ecwid Clean-URL Action Queue (Product Open + Search-in-Script)
  const pendingEcwidActions = [];
  let ecwidReady = false;

  const runOrQueueEcwid = (fn) => {
    if (ecwidReady && window.Ecwid && typeof window.Ecwid.openPage === 'function') {
      fn();
    } else {
      pendingEcwidActions.push(fn);
      attachEcwidListener();
    }
  };

  let listenerAttached = false;
  const attachEcwidListener = () => {
    if (listenerAttached) return;
    if (window.Ecwid && window.Ecwid.OnAPILoaded) {
      listenerAttached = true;
      window.Ecwid.OnAPILoaded.add(() => {
        ecwidReady = true;
        while (pendingEcwidActions.length) {
          const act = pendingEcwidActions.shift();
          try { act(); } catch (e) {}
        }
      });
    } else {
      setTimeout(attachEcwidListener, 180);
    }
  };
  attachEcwidListener();

  window.openTyphonProduct = function (productId) {
    const storeEl = document.getElementById('ecwid-store');
    if (storeEl) {
      storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      runOrQueueEcwid(() => {
        window.Ecwid.openPage('product', { id: Number(productId) });
      });
    } else {
      window.location.href = 'shop.html?product=' + encodeURIComponent(productId) + '#ecwid-store';
    }
  };

  window.searchTyphonStore = function (query) {
    const clean = (query || '').trim();
    const storeEl = document.getElementById('ecwid-store');
    if (storeEl) {
      storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      runOrQueueEcwid(() => {
        window.Ecwid.openPage('search', { keywords: clean });
      });
    } else {
      window.location.href = 'shop.html?q=' + encodeURIComponent(clean) + '#ecwid-store';
    }
  };

  // Bind product buttons ([data-ecwid-product])
  document.querySelectorAll('[data-ecwid-product]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const pid = btn.getAttribute('data-ecwid-product');
      if (pid) window.openTyphonProduct(pid);
    });
  });

  // Bind Search-in-Script form & quick chips
  const searchForm = document.getElementById('ecwid-search-form');
  const searchInput = document.getElementById('ecwid-search-input');
  if (searchForm && searchInput) {
    searchForm.addEventListener('submit', (e) => {
      e.preventDefault();
      window.searchTyphonStore(searchInput.value);
    });
  }

  document.querySelectorAll('[data-search-chip]').forEach((chip) => {
    chip.addEventListener('click', () => {
      const kw = chip.getAttribute('data-search-chip');
      if (searchInput) searchInput.value = kw;
      window.searchTyphonStore(kw);
    });
  });

  // Handle deep-linked query params on shop.html (?product= or ?q=)
  const params = new URLSearchParams(window.location.search);
  const urlProd = params.get('product');
  const urlQuery = params.get('q');
  if (urlProd && document.getElementById('ecwid-store')) {
    runOrQueueEcwid(() => window.Ecwid.openPage('product', { id: Number(urlProd) }));
  } else if (urlQuery && document.getElementById('ecwid-store')) {
    if (searchInput) searchInput.value = urlQuery;
    runOrQueueEcwid(() => window.Ecwid.openPage('search', { keywords: urlQuery }));
  }

  // Simple client-side feedback on newsletter & quote forms
  document.querySelectorAll('[data-demo-form]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const status = form.querySelector('.form-status');
      if (status) {
        status.textContent = 'Received! Our Commerce, CA sales team will reply shortly — or call +1 (213) 214-2203.';
        status.style.color = '#d97706';
      }
      form.reset();
    });
  });
})();
