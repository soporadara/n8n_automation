/* ==========================================================================
   TYPHON StoneKrusher K1 Mobile Crusher — Interactive Showroom & Ecwid API
   ========================================================================== */

(function () {
  'use strict';

  /* ------------------------------------------------------------------------
     1. Sticky Two-Tier Header Shrink-on-Scroll & Mobile Drawer
     ------------------------------------------------------------------------ */
  const header = document.querySelector('.site-header');
  const mobileBtn = document.querySelector('.mobile-menu-btn');
  const mobileDrawer = document.querySelector('.mobile-drawer');

  function handleHeaderScroll() {
    if (!header) return;
    if (window.scrollY > 44) {
      header.classList.add('is-scrolled');
    } else {
      header.classList.remove('is-scrolled');
    }
  }
  window.addEventListener('scroll', handleHeaderScroll, { passive: true });
  handleHeaderScroll();

  if (mobileBtn && mobileDrawer) {
    mobileBtn.addEventListener('click', function () {
      const expanded = mobileDrawer.classList.toggle('open');
      mobileBtn.setAttribute('aria-expanded', String(expanded));
    });
  }

  /* ------------------------------------------------------------------------
     2. 60FPS Scroll-Reveal System (IntersectionObserver)
     ------------------------------------------------------------------------ */
  const revealEls = document.querySelectorAll('[data-reveal]');
  if ('IntersectionObserver' in window && revealEls.length) {
    const revealObs = new IntersectionObserver(
      function (entries, observer) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
    );
    revealEls.forEach(function (el) {
      revealObs.observe(el);
    });
  } else {
    revealEls.forEach(function (el) {
      el.classList.add('is-visible');
    });
  }

  /* ------------------------------------------------------------------------
     3. Animated Numeric Spec Counters
     ------------------------------------------------------------------------ */
  const countEls = document.querySelectorAll('[data-count]');
  const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function animateCounter(el) {
    const target = parseFloat(el.getAttribute('data-count'));
    const prefix = el.getAttribute('data-prefix') || '';
    const suffix = el.getAttribute('data-suffix') || '';
    const decimals = (el.getAttribute('data-decimals') || '0') * 1;

    if (prefersReduced || isNaN(target)) {
      el.textContent = prefix + target.toFixed(decimals) + suffix;
      return;
    }

    const duration = 1250;
    const startTime = performance.now();

    function step(now) {
      const progress = Math.min((now - startTime) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      const current = target * eased;
      el.textContent = prefix + current.toFixed(decimals) + suffix;
      if (progress < 1) {
        requestAnimationFrame(step);
      } else {
        el.textContent = prefix + target.toFixed(decimals) + suffix;
      }
    }
    requestAnimationFrame(step);
  }

  if ('IntersectionObserver' in window && countEls.length) {
    const countObs = new IntersectionObserver(
      function (entries, observer) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.35 }
    );
    countEls.forEach(function (el) {
      countObs.observe(el);
    });
  } else {
    countEls.forEach(animateCounter);
  }

  /* ------------------------------------------------------------------------
     4. Product Card 5-Photo Gallery Switcher & Interactive Config Selector
     ------------------------------------------------------------------------ */
  document.querySelectorAll('.product-card').forEach(function (card) {
    const mainImg = card.querySelector('.product-stage img');
    const thumbs = card.querySelectorAll('.thumb-btn');

    thumbs.forEach(function (btn) {
      btn.addEventListener('click', function () {
        const src = btn.getAttribute('data-src');
        if (mainImg && src) {
          mainImg.src = src;
        }
        thumbs.forEach(function (t) {
          t.classList.remove('active');
        });
        btn.classList.add('active');
      });
    });

    const configBtns = card.querySelectorAll('.config-btn');
    const stockNote = card.querySelector('.stock-note');
    configBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        configBtns.forEach(function (b) {
          b.classList.remove('active');
        });
        btn.classList.add('active');
        const note = btn.getAttribute('data-note');
        if (stockNote && note) {
          stockNote.textContent = note;
        }
      });
    });
  });

  /* ------------------------------------------------------------------------
     5. Showroom Action Banner Interactive Machine Switcher
     ------------------------------------------------------------------------ */
  const reelTabs = document.querySelectorAll('.reel-tab');
  const stageImg = document.getElementById('action-stage-img');
  const stageBadge = document.getElementById('action-stage-badge');
  const stageTitle = document.getElementById('action-stage-title');
  const stageCopy = document.getElementById('action-stage-copy');
  const stageCta = document.getElementById('action-stage-cta');

  reelTabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      reelTabs.forEach(function (t) {
        t.classList.remove('active');
      });
      tab.classList.add('active');

      if (stageImg) stageImg.src = tab.getAttribute('data-img');
      if (stageBadge) stageBadge.textContent = tab.getAttribute('data-badge');
      if (stageTitle) stageTitle.textContent = tab.getAttribute('data-title');
      if (stageCopy) stageCopy.textContent = tab.getAttribute('data-copy');
      if (stageCta) {
        const pid = tab.getAttribute('data-ecwid-id');
        stageCta.setAttribute('data-ecwid-product', pid);
        stageCta.textContent = 'Inspect ' + tab.getAttribute('data-sku') + ' in Live Store';
      }
    });
  });

  /* ------------------------------------------------------------------------
     6. Ecwid Storefront #80100025 Bridge (openPage Product & Search)
     ------------------------------------------------------------------------ */
  function queueEcwidCall(fn) {
    if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
      fn();
    } else if (window.Ecwid && window.Ecwid.OnAPILoaded && typeof window.Ecwid.OnAPILoaded.add === 'function') {
      window.Ecwid.OnAPILoaded.add(fn);
    } else {
      window._typhonEcwidQueue = window._typhonEcwidQueue || [];
      window._typhonEcwidQueue.push(fn);
      var tries = 0;
      var poll = setInterval(function () {
        tries++;
        if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
          clearInterval(poll);
          while (window._typhonEcwidQueue.length) {
            var next = window._typhonEcwidQueue.shift();
            next();
          }
        } else if (tries > 60) {
          clearInterval(poll);
        }
      }, 250);
    }
  }

  window.openEcwidProduct = function (productId) {
    const idNum = Number(productId);
    const storeSection = document.getElementById('ecwid-store');
    if (storeSection) {
      storeSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      queueEcwidCall(function () {
        window.Ecwid.openPage('product', { id: idNum });
      });
    } else {
      window.location.href = 'shop.html?product=' + encodeURIComponent(idNum) + '#ecwid-store';
    }
  };

  window.searchEcwidStore = function (query) {
    const clean = (query || '').trim();
    const storeSection = document.getElementById('ecwid-store');
    if (storeSection) {
      storeSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      queueEcwidCall(function () {
        window.Ecwid.openPage('search', { keywords: clean });
      });
    } else {
      window.location.href = 'shop.html?search=' + encodeURIComponent(clean) + '#ecwid-store';
    }
  };

  // Delegate clicks on any [data-ecwid-product] or [data-ecwid-search]
  document.addEventListener('click', function (e) {
    const prodBtn = e.target.closest('[data-ecwid-product]');
    if (prodBtn) {
      e.preventDefault();
      window.openEcwidProduct(prodBtn.getAttribute('data-ecwid-product'));
      return;
    }

    const chipBtn = e.target.closest('[data-ecwid-search]');
    if (chipBtn) {
      e.preventDefault();
      const kw = chipBtn.getAttribute('data-ecwid-search');
      const input = document.getElementById('store-search-input');
      if (input) input.value = kw;
      closeSearchModal();
      window.searchEcwidStore(kw);
    }
  });

  // Search-in-store forms
  document.querySelectorAll('.store-search-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const input = form.querySelector('input[type="search"], input[type="text"]');
      if (input) {
        closeSearchModal();
        window.searchEcwidStore(input.value);
      }
    });
  });

  // Handle URL parameters (?product=ID or ?search=QUERY) on pages with #ecwid-store
  if (document.getElementById('ecwid-store')) {
    const params = new URLSearchParams(window.location.search);
    const paramProd = params.get('product');
    const paramSearch = params.get('search');
    if (paramProd) {
      queueEcwidCall(function () {
        window.Ecwid.openPage('product', { id: Number(paramProd) });
      });
    } else if (paramSearch) {
      const input = document.getElementById('store-search-input');
      if (input) input.value = paramSearch;
      queueEcwidCall(function () {
        window.Ecwid.openPage('search', { keywords: paramSearch });
      });
    }
  }

  /* ------------------------------------------------------------------------
     7. Header Live Search Modal
     ------------------------------------------------------------------------ */
  const searchModal = document.getElementById('search-modal');
  const searchTriggers = document.querySelectorAll('[data-open-search]');
  const modalCloseBtn = document.querySelector('[data-close-search]');

  function openSearchModal() {
    if (!searchModal) return;
    searchModal.classList.add('open');
    const inp = searchModal.querySelector('input');
    if (inp) setTimeout(function () { inp.focus(); }, 60);
  }

  function closeSearchModal() {
    if (!searchModal) return;
    searchModal.classList.remove('open');
  }

  searchTriggers.forEach(function (btn) {
    btn.addEventListener('click', openSearchModal);
  });

  if (modalCloseBtn) {
    modalCloseBtn.addEventListener('click', closeSearchModal);
  }

  if (searchModal) {
    searchModal.addEventListener('click', function (e) {
      if (e.target === searchModal) closeSearchModal();
    });
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeSearchModal();
  });

  /* ------------------------------------------------------------------------
     8. FAQ Accordion & Contact Form Feedback
     ------------------------------------------------------------------------ */
  document.querySelectorAll('.faq-question').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const item = btn.closest('.faq-item');
      if (!item) return;
      const isOpen = item.classList.toggle('open');
      btn.setAttribute('aria-expanded', String(isOpen));
    });
  });

  const contactForm = document.getElementById('showroom-contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const status = contactForm.querySelector('.form-status');
      if (status) {
        status.style.display = 'block';
        status.textContent = 'Request received. Our Commerce, CA sales desk (+1 213-214-2203) will follow up shortly.';
      }
      contactForm.reset();
    });
  }
})();
