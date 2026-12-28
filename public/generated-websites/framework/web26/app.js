/* ==========================================================================
   TYPHON TERROR XVII PRO Mini Excavator Direct — Interactive Controller
   ========================================================================== */

(function () {
  'use strict';

  /* ------------------------------------------------------------------------
     1. Sticky Header Shrink-on-Scroll + Mobile Drawer + Header Search
     ------------------------------------------------------------------------ */
  const header = document.querySelector('.site-header');
  if (header) {
    const onScroll = () => {
      header.classList.toggle('is-scrolled', window.scrollY > 28);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  const mobileBtn = document.getElementById('mobileMenuBtn');
  const mobileDrawer = document.getElementById('mobileNavDrawer');
  if (mobileBtn && mobileDrawer) {
    mobileBtn.addEventListener('click', () => {
      const open = mobileDrawer.classList.toggle('is-open');
      mobileBtn.setAttribute('aria-expanded', String(open));
    });
  }

  const searchToggle = document.getElementById('headerSearchToggle');
  const searchDrawer = document.getElementById('headerSearchDrawer');
  const headerSearchInput = document.getElementById('headerSearchInput');
  if (searchToggle && searchDrawer) {
    searchToggle.addEventListener('click', () => {
      const open = searchDrawer.classList.toggle('is-open');
      searchToggle.setAttribute('aria-expanded', String(open));
      if (open && headerSearchInput) {
        headerSearchInput.focus();
      }
    });
  }

  /* ------------------------------------------------------------------------
     2. 60fps IntersectionObserver Scroll-Reveal System
     ------------------------------------------------------------------------ */
  const revealEls = document.querySelectorAll('[data-reveal]');
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (revealEls.length) {
    if (prefersReduced || !('IntersectionObserver' in window)) {
      revealEls.forEach((el) => el.classList.add('is-visible'));
    } else {
      const revealObserver = new IntersectionObserver(
        (entries, obs) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-visible');
              obs.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.12, rootMargin: '0px 0px -32px 0px' }
      );
      revealEls.forEach((el) => revealObserver.observe(el));
    }
  }

  /* ------------------------------------------------------------------------
     3. Animated Numeric Spec Counters
     ------------------------------------------------------------------------ */
  const counterEls = document.querySelectorAll('[data-counter]');
  const runCounter = (el) => {
    const target = parseFloat(el.dataset.counter);
    const decimals = parseInt(el.dataset.decimals || '0', 10);
    const prefix = el.dataset.prefix || '';
    const suffix = el.dataset.suffix || '';
    if (prefersReduced || Number.isNaN(target)) {
      el.textContent = prefix + target.toLocaleString(undefined, { minimumFractionDigits: decimals, maximumFractionDigits: decimals }) + suffix;
      return;
    }
    const duration = 1200;
    const start = performance.now();
    const tick = (now) => {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      const current = target * eased;
      el.textContent =
        prefix +
        current.toLocaleString(undefined, {
          minimumFractionDigits: decimals,
          maximumFractionDigits: decimals
        }) +
        suffix;
      if (progress < 1) {
        requestAnimationFrame(tick);
      }
    };
    requestAnimationFrame(tick);
  };

  if (counterEls.length) {
    if (prefersReduced || !('IntersectionObserver' in window)) {
      counterEls.forEach(runCounter);
    } else {
      const counterObserver = new IntersectionObserver(
        (entries, obs) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              runCounter(entry.target);
              obs.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.35 }
      );
      counterEls.forEach((el) => counterObserver.observe(el));
    }
  }

  /* ------------------------------------------------------------------------
     4. Product Card Thumbnail Gallery Switcher & Category Filter
     ------------------------------------------------------------------------ */
  document.querySelectorAll('.product-card').forEach((card) => {
    const mainImg = card.querySelector('.product-main-stage img');
    const thumbs = card.querySelectorAll('.product-thumb');
    thumbs.forEach((btn) => {
      btn.addEventListener('click', () => {
        const src = btn.dataset.src;
        if (mainImg && src) {
          mainImg.src = src;
          thumbs.forEach((t) => t.classList.remove('is-active'));
          btn.classList.add('is-active');
        }
      });
    });
  });

  const filterButtons = document.querySelectorAll('[data-fleet-filter]');
  const productCards = document.querySelectorAll('.product-card[data-category]');
  if (filterButtons.length && productCards.length) {
    filterButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const cat = btn.dataset.fleetFilter;
        filterButtons.forEach((b) => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        productCards.forEach((card) => {
          const match = cat === 'all' || card.dataset.category === cat;
          card.style.display = match ? '' : 'none';
        });
      });
    });
  }

  /* ------------------------------------------------------------------------
     5. Cinematic Field Showcase Tab Switcher (Pure Excavator Assets)
     ------------------------------------------------------------------------ */
  const showcaseTabs = document.querySelectorAll('[data-showcase-img]');
  const showcaseImg = document.getElementById('showcaseMainImg');
  const showcaseCaption = document.getElementById('showcaseBadgeText');
  if (showcaseTabs.length && showcaseImg) {
    showcaseTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        showcaseTabs.forEach((t) => t.classList.remove('is-active'));
        tab.classList.add('is-active');
        showcaseImg.src = tab.dataset.showcaseImg;
        if (showcaseCaption && tab.dataset.showcaseBadge) {
          showcaseCaption.textContent = tab.dataset.showcaseBadge;
        }
      });
    });
  }

  /* ------------------------------------------------------------------------
     6. FAQ Accordion
     ------------------------------------------------------------------------ */
  document.querySelectorAll('.faq-trigger').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      const item = trigger.closest('.faq-item');
      const isOpen = item.classList.toggle('is-open');
      trigger.setAttribute('aria-expanded', String(isOpen));
    });
  });

  /* ------------------------------------------------------------------------
     7. Live Ecwid Store (#80100025) Controller (Open Product & Search)
     ------------------------------------------------------------------------ */
  const runWhenEcwidReady = (fn) => {
    if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
      fn();
      return;
    }
    window.Ecwid = window.Ecwid || {};
    window.Ecwid.OnAPILoaded = window.Ecwid.OnAPILoaded || {
      _queue: [],
      add: function (cb) {
        this._queue.push(cb);
      }
    };
    if (typeof window.Ecwid.OnAPILoaded.add === 'function') {
      window.Ecwid.OnAPILoaded.add(fn);
    }
  };

  window.openEcwidProduct = function (productId) {
    const storeSection = document.getElementById('ecwid-store');
    if (!storeSection) {
      window.location.href = 'shop.html?product=' + encodeURIComponent(productId);
      return;
    }
    storeSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    runWhenEcwidReady(() => {
      window.Ecwid.openPage('product', { id: Number(productId) });
    });
  };

  window.searchEcwidStore = function (query) {
    const cleanQuery = (query || '').trim();
    const storeSection = document.getElementById('ecwid-store');
    if (!storeSection) {
      window.location.href = 'shop.html?search=' + encodeURIComponent(cleanQuery);
      return;
    }
    storeSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    runWhenEcwidReady(() => {
      window.Ecwid.openPage('search', { keywords: cleanQuery });
    });
  };

  // Bind product action buttons
  document.querySelectorAll('[data-ecwid-product]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      window.openEcwidProduct(btn.dataset.ecwidProduct);
    });
  });

  // Bind store search forms
  document.querySelectorAll('[data-ecwid-search-form]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const input = form.querySelector('input');
      if (input) {
        window.searchEcwidStore(input.value);
      }
    });
  });

  // Bind quick search chips
  document.querySelectorAll('[data-ecwid-search-chip]').forEach((chip) => {
    chip.addEventListener('click', () => {
      const kw = chip.dataset.ecwidSearchChip;
      const storeInput = document.getElementById('storeSearchInput');
      if (storeInput) storeInput.value = kw;
      window.searchEcwidStore(kw);
    });
  });

  // Handle URL parameters on shop.html / index.html (?product=... or ?search=...)
  const params = new URLSearchParams(window.location.search);
  const urlProduct = params.get('product');
  const urlSearch = params.get('search');
  if (urlProduct && document.getElementById('ecwid-store')) {
    window.openEcwidProduct(urlProduct);
  } else if (urlSearch && document.getElementById('ecwid-store')) {
    const storeInput = document.getElementById('storeSearchInput');
    if (storeInput) storeInput.value = urlSearch;
    window.searchEcwidStore(urlSearch);
  }

  /* ------------------------------------------------------------------------
     8. Contact Form Client Confirmation
     ------------------------------------------------------------------------ */
  const contactForm = document.getElementById('dealershipInquiryForm');
  const contactStatus = document.getElementById('contactFormStatus');
  if (contactForm && contactStatus) {
    contactForm.addEventListener('submit', (e) => {
      e.preventDefault();
      contactStatus.style.display = 'block';
      contactForm.reset();
    });
  }
})();
