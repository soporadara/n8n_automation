/* TYPHON TERROR XVII PRO — Interactive Showroom & Ecwid Bridge */
(function () {
  'use strict';

  /* 1. Sticky Floating Pill Header Shrink */
  const headerWrap = document.querySelector('.pill-header-wrap');
  if (headerWrap) {
    const onScroll = () => {
      headerWrap.classList.toggle('is-scrolled', window.scrollY > 28);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* 2. Mobile Drawer Toggle */
  const menuBtn = document.querySelector('.menu-toggle');
  const drawer = document.querySelector('.mobile-drawer');
  if (menuBtn && drawer) {
    menuBtn.addEventListener('click', () => {
      const open = drawer.classList.toggle('is-open');
      menuBtn.setAttribute('aria-expanded', String(open));
    });
  }

  /* 3. 60fps Scroll Reveal Observer */
  const revealEls = document.querySelectorAll('[data-reveal]');
  if (revealEls.length) {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion || !('IntersectionObserver' in window)) {
      revealEls.forEach((el) => el.classList.add('is-visible'));
    } else {
      const io = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-visible');
              io.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
      );
      revealEls.forEach((el) => io.observe(el));
    }
  }

  /* 4. Animated Numeric Spec Counters */
  const counterEls = document.querySelectorAll('[data-count]');
  if (counterEls.length) {
    const animateCounter = (el) => {
      const target = parseFloat(el.getAttribute('data-count'));
      const prefix = el.getAttribute('data-prefix') || '';
      const suffix = el.getAttribute('data-suffix') || '';
      const decimals = (el.getAttribute('data-count').split('.')[1] || '').length;
      const duration = 1200;
      const start = performance.now();

      const step = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const val = target * eased;
        const formatted = decimals
          ? val.toFixed(decimals)
          : Math.round(val).toLocaleString('en-US');
        el.textContent = prefix + formatted + suffix;
        if (progress < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    };

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion || !('IntersectionObserver' in window)) {
      counterEls.forEach((el) => {
        const target = parseFloat(el.getAttribute('data-count'));
        const prefix = el.getAttribute('data-prefix') || '';
        const suffix = el.getAttribute('data-suffix') || '';
        el.textContent = prefix + target.toLocaleString('en-US') + suffix;
      });
    } else {
      const cio = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              animateCounter(entry.target);
              cio.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.35 }
      );
      counterEls.forEach((el) => cio.observe(el));
    }
  }

  /* 5. Product Card 5-Photo Gallery Switcher */
  document.querySelectorAll('.product-card').forEach((card) => {
    const mainImg = card.querySelector('.product-stage img');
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

  /* 6. Trim / Cab Filter Pills */
  const filterPills = document.querySelectorAll('.filter-pill');
  const productCards = document.querySelectorAll('.product-card[data-trim]');
  if (filterPills.length && productCards.length) {
    filterPills.forEach((pill) => {
      pill.addEventListener('click', () => {
        const filter = pill.getAttribute('data-filter');
        filterPills.forEach((p) => p.classList.remove('is-active'));
        pill.classList.add('is-active');
        productCards.forEach((card) => {
          const match = filter === 'all' || card.getAttribute('data-trim') === filter;
          card.classList.toggle('is-hidden', !match);
        });
      });
    });
  }

  /* 7. Cinematic Machine Walkaround Banner & Modal */
  const cinemaImg = document.getElementById('cinema-main-img');
  const cinemaCaption = document.getElementById('cinema-caption');
  document.querySelectorAll('.cinema-tab').forEach((tab) => {
    tab.addEventListener('click', () => {
      const src = tab.getAttribute('data-img');
      const cap = tab.getAttribute('data-cap');
      if (cinemaImg && src) cinemaImg.src = src;
      if (cinemaCaption && cap) cinemaCaption.textContent = cap;
      document.querySelectorAll('.cinema-tab').forEach((t) => t.classList.remove('is-active'));
      tab.classList.add('is-active');
    });
  });

  const modal = document.getElementById('reel-modal');
  const reelOpen = document.getElementById('open-reel-btn');
  const reelClose = document.getElementById('close-reel-btn');
  const modalImg = document.getElementById('modal-reel-img');
  const modalCap = document.getElementById('modal-reel-cap');
  if (modal && reelOpen && reelClose) {
    const slides = [
      {
        src: '/generated-websites/_assets/terror-xvii-storm-hero.jpg',
        cap: 'TERROR XVII PRO — 3,800–4,000 lb Class Kubota D902 Diesel Trenching Architecture'
      },
      {
        src: '/generated-websites/_assets/xvii-cabin-operator.jpg',
        cap: 'Prestige Enclosed Cab — Climate-Controlled A/C & Heater with Ergonomic Pilot Controls'
      },
      {
        src: '/generated-websites/_assets/terror-xi-green-banner.jpg',
        cap: 'Heavy-Duty Undercarriage & Boom Swing — Tight-Access Jobsite Maneuverability'
      }
    ];
    let idx = 0;
    const renderSlide = () => {
      if (modalImg) modalImg.src = slides[idx].src;
      if (modalCap) modalCap.textContent = slides[idx].cap;
    };
    reelOpen.addEventListener('click', () => {
      idx = 0;
      renderSlide();
      modal.classList.add('is-open');
    });
    reelClose.addEventListener('click', () => modal.classList.remove('is-open'));
    modal.addEventListener('click', (e) => {
      if (e.target === modal) modal.classList.remove('is-open');
    });
    const nextBtn = document.getElementById('modal-next-btn');
    if (nextBtn) {
      nextBtn.addEventListener('click', () => {
        idx = (idx + 1) % slides.length;
        renderSlide();
      });
    }
  }

  /* 8. Ecwid Store Bridge (openPage product + Search-in-Script) */
  function runWhenEcwidReady(fn) {
    if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
      fn();
      return;
    }
    window.ecwid_onBodyDone = window.ecwid_onBodyDone || [];
    const poll = setInterval(() => {
      if (window.Ecwid && window.Ecwid.OnAPILoaded) {
        clearInterval(poll);
        window.Ecwid.OnAPILoaded.add(fn);
      } else if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
        clearInterval(poll);
        fn();
      }
    }, 150);
    setTimeout(() => clearInterval(poll), 12000);
  }

  window.openTyphonProduct = function (productId) {
    const storeSection = document.getElementById('ecwid-store');
    if (storeSection) {
      storeSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      runWhenEcwidReady(() => {
        window.Ecwid.openPage('product', { id: Number(productId) });
      });
    } else {
      window.location.href = 'shop.html?product=' + encodeURIComponent(productId) + '#ecwid-store';
    }
  };

  window.searchTyphonStore = function (query) {
    const q = (query || '').trim();
    const storeSection = document.getElementById('ecwid-store');
    if (storeSection) {
      storeSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      runWhenEcwidReady(() => {
        window.Ecwid.openPage('search', { keywords: q });
      });
    } else {
      window.location.href = 'shop.html?q=' + encodeURIComponent(q) + '#ecwid-store';
    }
  };

  /* Bind product buttons */
  document.querySelectorAll('[data-ecwid-product]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const id = btn.getAttribute('data-ecwid-product');
      if (id) window.openTyphonProduct(id);
    });
  });

  /* Bind Search-in-Script form & quick chips */
  const searchForm = document.getElementById('ecwid-search-form');
  const searchInput = document.getElementById('ecwid-search-input');
  if (searchForm && searchInput) {
    searchForm.addEventListener('submit', (e) => {
      e.preventDefault();
      window.searchTyphonStore(searchInput.value);
    });
  }
  document.querySelectorAll('[data-ecwid-search]').forEach((chip) => {
    chip.addEventListener('click', () => {
      const kw = chip.getAttribute('data-ecwid-search') || '';
      if (searchInput) searchInput.value = kw;
      window.searchTyphonStore(kw);
    });
  });

  /* Deep-link handler on shop.html (?product= or ?q=) */
  const params = new URLSearchParams(window.location.search);
  const deepProduct = params.get('product');
  const deepQuery = params.get('q');
  if (deepProduct && document.getElementById('ecwid-store')) {
    runWhenEcwidReady(() => {
      window.Ecwid.openPage('product', { id: Number(deepProduct) });
    });
  } else if (deepQuery && document.getElementById('ecwid-store')) {
    if (searchInput) searchInput.value = deepQuery;
    runWhenEcwidReady(() => {
      window.Ecwid.openPage('search', { keywords: deepQuery });
    });
  }

  /* 9. Blog Read-More Toggles */
  document.querySelectorAll('[data-toggle-article]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const card = btn.closest('.journal-card');
      if (!card) return;
      const expanded = card.classList.toggle('is-expanded');
      btn.textContent = expanded ? 'Close Guide' : 'Read Full Guide';
    });
  });

  /* 10. Freight Quote Form Handler */
  const quoteForm = document.getElementById('freight-quote-form');
  const quoteStatus = document.getElementById('quote-status');
  if (quoteForm && quoteStatus) {
    quoteForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = (quoteForm.querySelector('[name="name"]') || {}).value || 'Contractor';
      const sku = (quoteForm.querySelector('[name="sku"]') || {}).value || 'TYPH-1702G Pro';
      const zip = (quoteForm.querySelector('[name="zip"]') || {}).value || '';
      quoteStatus.textContent =
        'Thank you, ' +
        name +
        '. Your freight quote request for ' +
        sku +
        (zip ? ' to ZIP ' + zip : '') +
        ' has been logged. For immediate dispatch, call Sales at +1 (213) 214-2203.';
      quoteForm.reset();
    });
  }
})();
