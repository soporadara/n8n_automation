/* ==========================================================================
   TYPHON Vigor Commercial Forklifts — Interactive Motion & Ecwid Controller
   ========================================================================== */

(function () {
  'use strict';

  // 1. Sticky Glass Navbar Shrink-on-Scroll
  const header = document.querySelector('.site-header');
  if (header) {
    const onScroll = () => {
      header.classList.toggle('is-scrolled', window.scrollY > 36);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // 2. Mobile Menu & Equipment Dropdown Toggle
  const mobileBtn = document.querySelector('[data-mobile-menu]');
  const navLinks = document.querySelector('.nav-links');
  if (mobileBtn && navLinks) {
    mobileBtn.addEventListener('click', () => {
      const expanded = navLinks.classList.toggle('mobile-open');
      mobileBtn.setAttribute('aria-expanded', String(expanded));
    });
  }

  document.querySelectorAll('.nav-dropdown').forEach((dd) => {
    const trigger = dd.querySelector('.dropdown-trigger');
    if (!trigger) return;
    trigger.addEventListener('click', (e) => {
      e.preventDefault();
      dd.classList.toggle('open');
    });
  });

  // 3. IntersectionObserver Scroll-Reveal System
  const revealEls = document.querySelectorAll('[data-reveal]');
  if (revealEls.length > 0 && 'IntersectionObserver' in window) {
    const revealObs = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -32px 0px' }
    );
    revealEls.forEach((el) => revealObs.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('is-visible'));
  }

  // 4. Animated Numeric Spec Counters
  const counters = document.querySelectorAll('[data-count-to]');
  const animateCounter = (el) => {
    const target = parseFloat(el.getAttribute('data-count-to') || '0');
    const prefix = el.getAttribute('data-prefix') || '';
    const suffix = el.getAttribute('data-suffix') || '';
    const decimals = (el.getAttribute('data-count-to') || '').includes('.') ? 1 : 0;
    const duration = 1250;
    const start = performance.now();

    const step = (now) => {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      const current = target * eased;
      const formatted = decimals
        ? current.toFixed(decimals)
        : Math.round(current).toLocaleString('en-US');
      el.textContent = `${prefix}${formatted}${suffix}`;
      if (progress < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };

  if (counters.length > 0 && 'IntersectionObserver' in window) {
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
    counters.forEach((el) => counterObs.observe(el));
  }

  // 5. Interactive Showroom Spotlight Slideshow (100% Forklift Visuals)
  const slides = document.querySelectorAll('.spotlight-slide');
  const dots = document.querySelectorAll('.spotlight-dot');
  if (slides.length > 1) {
    let currentSlide = 0;
    const setSlide = (idx) => {
      currentSlide = idx % slides.length;
      slides.forEach((s, i) => s.classList.toggle('active', i === currentSlide));
      dots.forEach((d, i) => d.classList.toggle('active', i === currentSlide));
    };
    dots.forEach((dot, idx) => {
      dot.addEventListener('click', () => setSlide(idx));
    });
    setInterval(() => setSlide(currentSlide + 1), 5200);
  }

  // 6. Product Filter Pills
  const filterPills = document.querySelectorAll('[data-filter-pill]');
  const productCards = document.querySelectorAll('[data-product-class]');
  if (filterPills.length > 0 && productCards.length > 0) {
    filterPills.forEach((pill) => {
      pill.addEventListener('click', () => {
        const filter = pill.getAttribute('data-filter-pill');
        filterPills.forEach((p) => p.classList.toggle('active', p === pill));
        productCards.forEach((card) => {
          const classes = (card.getAttribute('data-product-class') || '').split(' ');
          const match = filter === 'all' || classes.includes(filter);
          card.classList.toggle('is-hidden', !match);
        });
      });
    });
  }

  // 7. FAQ Accordion
  document.querySelectorAll('.faq-item').forEach((item) => {
    const btn = item.querySelector('.faq-question');
    const answer = item.querySelector('.faq-answer');
    if (!btn || !answer) return;
    btn.addEventListener('click', () => {
      const isOpen = item.classList.toggle('open');
      btn.setAttribute('aria-expanded', String(isOpen));
      answer.style.maxHeight = isOpen ? `${answer.scrollHeight}px` : '0px';
    });
  });

  // 8. Global Live Ecwid Store Search Bridge (Clean URLs, Zero #! Hashbangs)
  window.typhonSearchStore = function (keywords) {
    const query = (keywords || '').trim();
    const storeEl = document.getElementById('my-store-80100025');

    // If current page has the embedded Ecwid store, scroll and invoke Ecwid API directly
    if (storeEl) {
      storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      const runSearch = () => {
        if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
          if (query) {
            window.Ecwid.openPage('search', { keywords: query });
          } else {
            window.Ecwid.openPage('category', { id: 0 });
          }
        }
      };

      if (window.Ecwid && window.Ecwid.OnAPILoaded) {
        window.Ecwid.OnAPILoaded.add(runSearch);
      } else {
        let tries = 0;
        const wait = setInterval(() => {
          tries++;
          if (window.Ecwid && window.Ecwid.OnAPILoaded) {
            clearInterval(wait);
            window.Ecwid.OnAPILoaded.add(runSearch);
          } else if (tries > 40) {
            clearInterval(wait);
          }
        }, 150);
      }
      return;
    }

    // Otherwise navigate to shop.html with clean query string
    const target = query ? `shop.html?q=${encodeURIComponent(query)}` : 'shop.html';
    window.location.href = target;
  };

  // Auto-run search if shop.html loaded with ?q=
  const urlParams = new URLSearchParams(window.location.search);
  const initialQuery = urlParams.get('q');
  if (initialQuery && document.getElementById('my-store-80100025')) {
    const input = document.querySelector('[data-store-search-input]');
    if (input) input.value = initialQuery;
    window.typhonSearchStore(initialQuery);
  }

  // Bind store search forms & quick chips
  document.querySelectorAll('[data-store-search-form]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const input = form.querySelector('input');
      if (input) window.typhonSearchStore(input.value);
      closeSearchModal();
    });
  });

  document.querySelectorAll('[data-store-chip]').forEach((chip) => {
    chip.addEventListener('click', () => {
      const kw = chip.getAttribute('data-store-chip') || '';
      const input = document.querySelector('[data-store-search-input]');
      if (input) input.value = kw;
      window.typhonSearchStore(kw);
      closeSearchModal();
    });
  });

  // 9. Header Live Search Modal
  const searchModal = document.getElementById('live-search-modal');
  const openSearchBtns = document.querySelectorAll('[data-open-search]');
  const closeSearchBtns = document.querySelectorAll('[data-close-search]');

  function closeSearchModal() {
    if (searchModal) searchModal.classList.remove('open');
  }

  openSearchBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!searchModal) return;
      searchModal.classList.add('open');
      const modalInput = searchModal.querySelector('input');
      if (modalInput) setTimeout(() => modalInput.focus(), 80);
    });
  });

  closeSearchBtns.forEach((btn) => btn.addEventListener('click', closeSearchModal));
  if (searchModal) {
    searchModal.addEventListener('click', (e) => {
      if (e.target === searchModal) closeSearchModal();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeSearchModal();
    });
  }

  // 10. Contact / Appointment Form Feedback
  document.querySelectorAll('[data-demo-form]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const status = form.querySelector('[data-form-status]');
      if (status) {
        status.textContent = 'Request received. Our Commerce, CA sales desk will contact you within 1 business hour.';
        status.style.display = 'block';
      }
      form.reset();
    });
  });
})();
