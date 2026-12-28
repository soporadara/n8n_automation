/* ==========================================================================
   TYPHON Vigor Commercial Forklifts — Interactive Motion & Store Controller
   ========================================================================== */

(function () {
  'use strict';

  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* 1. Sticky Floating Glassmorphic Pill Header Shrink-on-Scroll */
  const headerWrap = document.querySelector('.pill-header-wrap');
  if (headerWrap) {
    const onScroll = () => {
      headerWrap.classList.toggle('is-scrolled', window.scrollY > 28);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* 2. Mobile Navigation Drawer */
  const mobileBtn = document.getElementById('mobileMenuBtn');
  const mobileDrawer = document.getElementById('mobileDrawer');
  if (mobileBtn && mobileDrawer) {
    mobileBtn.addEventListener('click', () => {
      const open = mobileDrawer.classList.toggle('is-open');
      mobileBtn.setAttribute('aria-expanded', String(open));
    });
  }

  /* 3. IntersectionObserver Scroll-Reveal System ([data-reveal]) */
  const revealEls = document.querySelectorAll('[data-reveal]');
  if (revealEls.length) {
    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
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
        { threshold: 0.12, rootMargin: '0px 0px -36px 0px' }
      );
      revealEls.forEach((el) => revealObserver.observe(el));
    }
  }

  /* 4. Animated Numeric Spec Counters ([data-counter]) */
  const counterEls = document.querySelectorAll('[data-counter]');
  if (counterEls.length) {
    const animateCounter = (el) => {
      const target = parseFloat(el.getAttribute('data-counter') || '0');
      const suffix = el.getAttribute('data-suffix') || '';
      const prefix = el.getAttribute('data-prefix') || '';
      if (prefersReducedMotion) {
        el.innerHTML = `${prefix}${target.toLocaleString()}<span>${suffix}</span>`;
        return;
      }
      const duration = 1200;
      const startTime = performance.now();
      const step = (now) => {
        const progress = Math.min((now - startTime) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = Math.round(target * eased);
        el.innerHTML = `${prefix}${current.toLocaleString()}<span>${suffix}</span>`;
        if (progress < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    };

    if (!('IntersectionObserver' in window)) {
      counterEls.forEach(animateCounter);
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
        { threshold: 0.3 }
      );
      counterEls.forEach((el) => counterObserver.observe(el));
    }
  }

  /* 5. Full-Bleed Motion Banner Hero Reel Switcher */
  const heroSlides = document.querySelectorAll('.hero-slide');
  const heroThumbs = document.querySelectorAll('.hero-reel-thumb');
  const heroReelCaption = document.getElementById('heroReelCaption');
  if (heroSlides.length > 1) {
    let activeIdx = 0;
    const setSlide = (idx) => {
      activeIdx = idx;
      heroSlides.forEach((s, i) => s.classList.toggle('is-active', i === idx));
      heroThumbs.forEach((t, i) => t.classList.toggle('is-active', i === idx));
      if (heroReelCaption && heroThumbs[idx]) {
        heroReelCaption.textContent = heroThumbs[idx].getAttribute('data-label') || '';
      }
    };

    heroThumbs.forEach((thumb, idx) => {
      thumb.addEventListener('click', () => setSlide(idx));
    });

    if (!prefersReducedMotion) {
      setInterval(() => {
        setSlide((activeIdx + 1) % heroSlides.length);
      }, 6500);
    }
  }

  /* 6. Product Filter Pills */
  const filterPills = document.querySelectorAll('.filter-pill');
  const productCards = document.querySelectorAll('.product-card[data-category]');
  if (filterPills.length && productCards.length) {
    filterPills.forEach((pill) => {
      pill.addEventListener('click', () => {
        const filter = pill.getAttribute('data-filter');
        filterPills.forEach((p) => p.classList.remove('is-active'));
        pill.classList.add('is-active');
        productCards.forEach((card) => {
          const cats = (card.getAttribute('data-category') || '').split(' ');
          const match = filter === 'all' || cats.includes(filter);
          card.style.display = match ? 'flex' : 'none';
        });
      });
    });
  }

  /* 7. Ecwid Live Store Search-in-Script Helper */
  window.runEcwidStoreSearch = function (query) {
    const cleanQuery = (query || '').trim();
    const storeContainer = document.getElementById('my-store-80100025');
    if (!storeContainer) {
      window.location.href = `shop.html?q=${encodeURIComponent(cleanQuery)}`;
      return;
    }

    const executeSearch = () => {
      if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
        if (cleanQuery) {
          window.Ecwid.openPage('search', { keywords: cleanQuery });
        } else {
          window.Ecwid.openPage('category', { id: 0 });
        }
        storeContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    };

    if (window.Ecwid && window.Ecwid.OnAPILoaded && typeof window.Ecwid.OnAPILoaded.add === 'function') {
      window.Ecwid.OnAPILoaded.add(executeSearch);
    } else if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
      executeSearch();
    } else {
      window.ec = window.ec || {};
      const poll = setInterval(() => {
        if (window.Ecwid && window.Ecwid.OnAPILoaded) {
          clearInterval(poll);
          window.Ecwid.OnAPILoaded.add(executeSearch);
        }
      }, 200);
      setTimeout(() => clearInterval(poll), 8000);
    }
  };

  const searchForm = document.getElementById('storeSearchForm');
  const searchInput = document.getElementById('storeSearchInput');
  if (searchForm && searchInput) {
    searchForm.addEventListener('submit', (e) => {
      e.preventDefault();
      window.runEcwidStoreSearch(searchInput.value);
    });
  }

  document.querySelectorAll('[data-store-query]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const q = btn.getAttribute('data-store-query') || '';
      if (searchInput) searchInput.value = q;
      window.runEcwidStoreSearch(q);
    });
  });

  // Auto-run ?q= parameter on shop.html
  const urlParams = new URLSearchParams(window.location.search);
  const initialQuery = urlParams.get('q');
  if (initialQuery && document.getElementById('my-store-80100025')) {
    if (searchInput) searchInput.value = initialQuery;
    window.runEcwidStoreSearch(initialQuery);
  }

  /* 8. FAQ Accordion */
  document.querySelectorAll('.accordion-trigger').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      const item = trigger.closest('.accordion-item');
      if (!item) return;
      const wasOpen = item.classList.contains('is-open');
      document.querySelectorAll('.accordion-item').forEach((i) => i.classList.remove('is-open'));
      if (!wasOpen) item.classList.add('is-open');
    });
  });

  /* 9. Contact / Freight Quote Form Confirmation */
  const quoteForm = document.getElementById('freightQuoteForm');
  const quoteStatus = document.getElementById('freightQuoteStatus');
  if (quoteForm && quoteStatus) {
    quoteForm.addEventListener('submit', (e) => {
      e.preventDefault();
      quoteStatus.style.display = 'block';
      quoteForm.reset();
    });
  }
})();
