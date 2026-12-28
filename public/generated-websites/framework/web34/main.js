/* ==========================================================================
   TYPHON Vigor Commercial Forklifts — Interactive Showroom & Ecwid Script
   ========================================================================== */

(function () {
  'use strict';

  /* ------------------------------------------------------------------------
     1. Sticky Header Shrink-on-Scroll & Mobile Nav Drawer
     ------------------------------------------------------------------------ */
  const header = document.querySelector('.site-header');
  if (header) {
    const onScroll = () => {
      if (window.scrollY > 24) {
        header.classList.add('is-scrolled');
      } else {
        header.classList.remove('is-scrolled');
      }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  const menuBtn = document.querySelector('.mobile-menu-btn');
  const navLinks = document.querySelector('.nav-links');
  if (menuBtn && navLinks) {
    menuBtn.addEventListener('click', () => {
      const open = navLinks.classList.toggle('is-open');
      menuBtn.setAttribute('aria-expanded', String(open));
    });
  }

  /* ------------------------------------------------------------------------
     2. 60fps IntersectionObserver Scroll Reveal ([data-reveal])
     ------------------------------------------------------------------------ */
  const revealEls = document.querySelectorAll('[data-reveal]');
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (prefersReduced || !('IntersectionObserver' in window)) {
    revealEls.forEach((el) => el.classList.add('is-visible'));
  } else {
    const revealObserver = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    );
    revealEls.forEach((el) => revealObserver.observe(el));
  }

  /* ------------------------------------------------------------------------
     3. Animated Numeric Spec Counters ([data-count])
     ------------------------------------------------------------------------ */
  const counters = document.querySelectorAll('[data-count]');
  const animateCounter = (el) => {
    const target = parseFloat(el.getAttribute('data-count')) || 0;
    const prefix = el.getAttribute('data-prefix') || '';
    const suffix = el.getAttribute('data-suffix') || '';
    const decimals = (el.getAttribute('data-count') || '').includes('.') ? 1 : 0;

    if (prefersReduced) {
      el.textContent = prefix + target.toLocaleString(undefined, { minimumFractionDigits: decimals }) + suffix;
      return;
    }

    const duration = 1200;
    const startTime = performance.now();

    const step = (now) => {
      const progress = Math.min((now - startTime) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      const current = target * eased;
      el.textContent =
        prefix +
        (decimals ? current.toFixed(decimals) : Math.round(current).toLocaleString()) +
        suffix;
      if (progress < 1) {
        requestAnimationFrame(step);
      }
    };
    requestAnimationFrame(step);
  };

  if (counters.length) {
    if (prefersReduced || !('IntersectionObserver' in window)) {
      counters.forEach(animateCounter);
    } else {
      const counterObserver = new IntersectionObserver(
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
      counters.forEach((el) => counterObserver.observe(el));
    }
  }

  /* ------------------------------------------------------------------------
     4. Interactive Single-Machine Spotlight Stage (Hero Switcher)
     ------------------------------------------------------------------------ */
  const stageBtns = document.querySelectorAll('[data-stage-btn]');
  if (stageBtns.length) {
    const stageImg = document.getElementById('stage-image');
    const stageModel = document.getElementById('stage-model');
    const stagePrice = document.getElementById('stage-price');
    const stageCap = document.getElementById('stage-cap');
    const stageMast = document.getElementById('stage-mast');
    const stagePower = document.getElementById('stage-power');
    const stagePillTop = document.getElementById('stage-pill-top');
    const stagePillBottom = document.getElementById('stage-pill-bottom');
    const stageCta = document.getElementById('stage-cta');

    stageBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        stageBtns.forEach((b) => b.classList.remove('is-active'));
        btn.classList.add('is-active');

        if (stageImg) {
          stageImg.style.opacity = '0.35';
          setTimeout(() => {
            stageImg.src = btn.dataset.img;
            stageImg.alt = btn.dataset.alt || btn.dataset.model;
            stageImg.style.opacity = '1';
          }, 140);
        }
        if (stageModel) stageModel.textContent = btn.dataset.model;
        if (stagePrice) stagePrice.textContent = btn.dataset.price;
        if (stageCap) stageCap.textContent = btn.dataset.cap;
        if (stageMast) stageMast.textContent = btn.dataset.mast;
        if (stagePower) stagePower.textContent = btn.dataset.power;
        if (stagePillTop) stagePillTop.innerHTML = '<strong>' + btn.dataset.cap + '</strong>Rated Lift Capacity';
        if (stagePillBottom) stagePillBottom.innerHTML = '<strong>' + btn.dataset.sku + '</strong>Commerce CA Stock';
        if (stageCta) stageCta.setAttribute('data-ecwid-search', btn.dataset.query);
      });
    });
  }

  /* ------------------------------------------------------------------------
     5. Product Category Filter Pills
     ------------------------------------------------------------------------ */
  const filterBtns = document.querySelectorAll('[data-filter]');
  const productCards = document.querySelectorAll('[data-category]');

  if (filterBtns.length && productCards.length) {
    filterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const filter = btn.getAttribute('data-filter');
        filterBtns.forEach((b) => b.classList.remove('is-active'));
        btn.classList.add('is-active');

        productCards.forEach((card) => {
          const cats = (card.getAttribute('data-category') || '').split(' ');
          const match = filter === 'all' || cats.includes(filter);
          card.style.display = match ? '' : 'none';
        });
      });
    });
  }

  /* ------------------------------------------------------------------------
     6. Ecwid Storefront Search-in-Script Helper (#80100025)
     ------------------------------------------------------------------------ */
  window.typhonSearchStore = function (query) {
    const cleanQuery = (query || '').trim();
    const storeMount = document.getElementById('my-store-80100025');

    if (!storeMount) {
      window.location.href = 'shop.html' + (cleanQuery ? '?q=' + encodeURIComponent(cleanQuery) : '');
      return;
    }

    const storeSection = document.getElementById('live-store') || storeMount;
    storeSection.scrollIntoView({ behavior: prefersReduced ? 'auto' : 'smooth', block: 'start' });

    const runSearch = () => {
      if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
        if (cleanQuery) {
          window.Ecwid.openPage('search', { keywords: cleanQuery });
        } else {
          window.Ecwid.openPage('category', { id: 0 });
        }
      }
    };

    if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
      runSearch();
    } else if (window.Ecwid && window.Ecwid.OnAPILoaded && typeof window.Ecwid.OnAPILoaded.add === 'function') {
      window.Ecwid.OnAPILoaded.add(runSearch);
    } else {
      window._pendingEcwidQuery = cleanQuery;
      const poll = setInterval(() => {
        if (window.Ecwid && window.Ecwid.OnAPILoaded) {
          clearInterval(poll);
          window.Ecwid.OnAPILoaded.add(() => {
            if (window._pendingEcwidQuery) {
              window.Ecwid.openPage('search', { keywords: window._pendingEcwidQuery });
              window._pendingEcwidQuery = null;
            }
          });
        }
      }, 250);
      setTimeout(() => clearInterval(poll), 10000);
    }
  };

  // Header live SKU search form
  const headerSearchForm = document.querySelector('.header-search-form');
  if (headerSearchForm) {
    headerSearchForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const input = headerSearchForm.querySelector('input');
      window.typhonSearchStore(input ? input.value : '');
    });
  }

  // Dedicated Store Search-in-Script form
  const storeSearchForm = document.getElementById('store-search-form');
  if (storeSearchForm) {
    storeSearchForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const input = document.getElementById('store-search-input');
      window.typhonSearchStore(input ? input.value : '');
    });
  }

  // Quick-search chips & product buttons
  document.addEventListener('click', (e) => {
    const trigger = e.target.closest('[data-ecwid-search]');
    if (!trigger) return;
    e.preventDefault();
    const q = trigger.getAttribute('data-ecwid-search') || '';
    const storeInput = document.getElementById('store-search-input');
    if (storeInput) storeInput.value = q;
    window.typhonSearchStore(q);
  });

  // Auto-run search if arriving on shop.html?q=...
  const params = new URLSearchParams(window.location.search);
  const initialQuery = params.get('q');
  if (initialQuery && document.getElementById('my-store-80100025')) {
    const storeInput = document.getElementById('store-search-input');
    if (storeInput) storeInput.value = initialQuery;
    window.typhonSearchStore(initialQuery);
  }

  /* ------------------------------------------------------------------------
     7. FAQ Accordion
     ------------------------------------------------------------------------ */
  const faqTriggers = document.querySelectorAll('.faq-trigger');
  faqTriggers.forEach((trigger) => {
    trigger.addEventListener('click', () => {
      const item = trigger.closest('.faq-item');
      if (!item) return;
      const isOpen = item.classList.toggle('is-open');
      trigger.setAttribute('aria-expanded', String(isOpen));
    });
  });

  /* ------------------------------------------------------------------------
     8. Contact / Freight Quote Form Handler
     ------------------------------------------------------------------------ */
  const quoteForm = document.getElementById('quote-form');
  if (quoteForm) {
    quoteForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const feedback = document.getElementById('form-feedback');
      if (feedback) {
        feedback.style.display = 'block';
        feedback.textContent =
          'Request received. Our Commerce, CA forklift dispatch team will follow up within 2 business hours—or call Sales directly at +1 (213) 214-2203.';
      }
      quoteForm.reset();
    });
  }
})();
