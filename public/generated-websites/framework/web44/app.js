/* ==========================================================================
   TYPHON Vigor Commercial Forklifts — Interactive Engine & Ecwid Store Bridge
   ========================================================================== */

(function () {
  'use strict';

  /* ------------------------------------------------------------------------
     1. Sticky Glass Navbar Shrink-on-Scroll & Mobile Drawer
     ------------------------------------------------------------------------ */
  const header = document.querySelector('.site-header');
  if (header) {
    const onScroll = () => {
      header.classList.toggle('is-scrolled', window.scrollY > 32);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  const mobileBtn = document.querySelector('[data-mobile-toggle]');
  const navLinks = document.querySelector('[data-nav-links]');
  if (mobileBtn && navLinks) {
    mobileBtn.addEventListener('click', () => {
      const open = navLinks.classList.toggle('is-mobile-open');
      mobileBtn.setAttribute('aria-expanded', String(open));
    });
  }

  /* ------------------------------------------------------------------------
     2. IntersectionObserver Scroll-Reveal ([data-reveal])
     ------------------------------------------------------------------------ */
  const revealNodes = document.querySelectorAll('[data-reveal]');
  if (revealNodes.length) {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduced || !('IntersectionObserver' in window)) {
      revealNodes.forEach((el) => el.classList.add('is-revealed'));
    } else {
      const revealObserver = new IntersectionObserver(
        (entries, obs) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-revealed');
              obs.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.12, rootMargin: '0px 0px -36px 0px' }
      );
      revealNodes.forEach((el) => revealObserver.observe(el));
    }
  }

  /* ------------------------------------------------------------------------
     3. Animated Numeric Spec Counters ([data-count])
     ------------------------------------------------------------------------ */
  const counters = document.querySelectorAll('[data-count]');
  if (counters.length) {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const formatNum = (val, decimals) =>
      Number(val).toLocaleString('en-US', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
      });

    const animateCounter = (el) => {
      const target = parseFloat(el.getAttribute('data-count') || '0');
      const decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
      if (reduced) {
        el.textContent = formatNum(target, decimals);
        return;
      }
      const duration = 1250;
      const start = performance.now();
      const step = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = formatNum(target * eased, decimals);
        if (progress < 1) requestAnimationFrame(step);
        else el.textContent = formatNum(target, decimals);
      };
      requestAnimationFrame(step);
    };

    if ('IntersectionObserver' in window) {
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
      counters.forEach((el) => countObs.observe(el));
    } else {
      counters.forEach(animateCounter);
    }
  }

  /* ------------------------------------------------------------------------
     4. Product Category Filter Pills
     ------------------------------------------------------------------------ */
  const filterPills = document.querySelectorAll('[data-filter]');
  const productCards = document.querySelectorAll('[data-category]');
  if (filterPills.length && productCards.length) {
    filterPills.forEach((pill) => {
      pill.addEventListener('click', () => {
        const selected = pill.getAttribute('data-filter');
        filterPills.forEach((p) => p.classList.remove('is-active'));
        pill.classList.add('is-active');
        productCards.forEach((card) => {
          const cats = (card.getAttribute('data-category') || '').split(' ');
          const match = selected === 'all' || cats.includes(selected);
          card.classList.toggle('is-hidden', !match);
        });
      });
    });
  }

  /* ------------------------------------------------------------------------
     5. Interactive Forklift Showroom Reel Banner
     ------------------------------------------------------------------------ */
  const reelTabs = document.querySelectorAll('[data-reel-target]');
  const reelSlides = document.querySelectorAll('[data-reel-slide]');
  if (reelTabs.length && reelSlides.length) {
    let currentIdx = 0;
    let reelTimer = null;

    const setReel = (idx) => {
      currentIdx = idx % reelSlides.length;
      reelSlides.forEach((s, i) => s.classList.toggle('is-active', i === currentIdx));
      reelTabs.forEach((t, i) => t.classList.toggle('is-active', i === currentIdx));
    };

    reelTabs.forEach((tab, idx) => {
      tab.addEventListener('click', () => {
        setReel(idx);
        if (reelTimer) {
          clearInterval(reelTimer);
          reelTimer = setInterval(() => setReel(currentIdx + 1), 5200);
        }
      });
    });

    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      reelTimer = setInterval(() => setReel(currentIdx + 1), 5200);
    }
  }

  /* ------------------------------------------------------------------------
     6. Live Search Modal + Ecwid Store Script Search Bridge (#80100025)
     ------------------------------------------------------------------------ */
  const pendingQueries = [];

  function runEcwidSearch(keywords) {
    const q = (keywords || '').trim();
    const storeEl = document.getElementById('my-store-80100025');

    // If current page has no Ecwid container, navigate cleanly to shop.html?q=...
    if (!storeEl) {
      window.location.href = 'shop.html' + (q ? '?q=' + encodeURIComponent(q) : '');
      return;
    }

    const execute = () => {
      if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
        if (q) {
          window.Ecwid.openPage('search', { keywords: q });
        } else {
          window.Ecwid.openPage('category', { id: 0 });
        }
        storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    };

    if (window.Ecwid && window.Ecwid.OnAPILoaded && typeof window.Ecwid.openPage === 'function') {
      execute();
    } else if (window.Ecwid && window.Ecwid.OnAPILoaded && typeof window.Ecwid.OnAPILoaded.add === 'function') {
      window.Ecwid.OnAPILoaded.add(execute);
    } else {
      pendingQueries.push(q);
      const poll = setInterval(() => {
        if (window.Ecwid && window.Ecwid.OnAPILoaded && typeof window.Ecwid.OnAPILoaded.add === 'function') {
          clearInterval(poll);
          window.Ecwid.OnAPILoaded.add(() => {
            const latest = pendingQueries.pop();
            if (latest !== undefined && typeof window.Ecwid.openPage === 'function') {
              if (latest) window.Ecwid.openPage('search', { keywords: latest });
              else window.Ecwid.openPage('category', { id: 0 });
              storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
          });
        }
      }, 250);
      setTimeout(() => clearInterval(poll), 12000);
    }
  }

  window.typhonStoreSearch = runEcwidSearch;

  // Bind all store search forms (page & modal)
  document.querySelectorAll('[data-store-search-form]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const input = form.querySelector('input[type="search"], input[type="text"]');
      const modal = document.getElementById('header-search-modal');
      if (modal) modal.classList.remove('is-open');
      runEcwidSearch(input ? input.value : '');
    });
  });

  // Bind quick-search chips and product "Inspect in Live Store" triggers
  document.querySelectorAll('[data-ecwid-search]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      const kw = btn.getAttribute('data-ecwid-search') || '';
      const modal = document.getElementById('header-search-modal');
      if (modal) modal.classList.remove('is-open');
      if (document.getElementById('my-store-80100025')) {
        e.preventDefault();
        const pageInput = document.querySelector('#store-search-input');
        if (pageInput) pageInput.value = kw;
        runEcwidSearch(kw);
      }
    });
  });

  // Header live search modal controls
  const searchModal = document.getElementById('header-search-modal');
  const openSearchBtns = document.querySelectorAll('[data-open-search]');
  const closeSearchBtns = document.querySelectorAll('[data-close-search]');
  if (searchModal) {
    openSearchBtns.forEach((b) =>
      b.addEventListener('click', () => {
        searchModal.classList.add('is-open');
        const input = searchModal.querySelector('input');
        if (input) setTimeout(() => input.focus(), 80);
      })
    );
    closeSearchBtns.forEach((b) =>
      b.addEventListener('click', () => searchModal.classList.remove('is-open'))
    );
    searchModal.addEventListener('click', (e) => {
      if (e.target === searchModal) searchModal.classList.remove('is-open');
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') searchModal.classList.remove('is-open');
    });
  }

  // Auto-run search if shop.html is opened with ?q=...
  const params = new URLSearchParams(window.location.search);
  const initialQuery = params.get('q');
  if (initialQuery && document.getElementById('my-store-80100025')) {
    const pageInput = document.querySelector('#store-search-input');
    if (pageInput) pageInput.value = initialQuery;
    runEcwidSearch(initialQuery);
  }

  /* ------------------------------------------------------------------------
     7. Contact & Showroom Appointment Form Feedback
     ------------------------------------------------------------------------ */
  const contactForm = document.querySelector('[data-contact-form]');
  if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const status = contactForm.querySelector('[data-form-status]');
      if (status) {
        status.classList.add('is-visible');
      }
      contactForm.reset();
    });
  }
})();
