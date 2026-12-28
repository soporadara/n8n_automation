/* ==========================================================================
   TYPHON Vigor Commercial Forklifts — Interactive Motion & UI Controller
   ========================================================================== */

(function () {
  'use strict';

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* 1. Sticky Glass Pill Header Shrink-on-Scroll */
  const header = document.querySelector('.site-header');
  if (header) {
    const onScroll = () => {
      if (window.scrollY > 28) {
        header.classList.add('is-scrolled');
      } else {
        header.classList.remove('is-scrolled');
      }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* 2. Mobile Navigation Drawer */
  const mobileToggle = document.querySelector('[data-mobile-toggle]');
  const mobileDrawer = document.querySelector('[data-mobile-drawer]');
  if (mobileToggle && mobileDrawer) {
    mobileToggle.addEventListener('click', () => {
      const expanded = mobileDrawer.classList.toggle('open');
      mobileToggle.setAttribute('aria-expanded', String(expanded));
    });
  }

  /* 3. IntersectionObserver Scroll-Reveal System ([data-reveal]) */
  const revealEls = document.querySelectorAll('[data-reveal]');
  if (revealEls.length) {
    if (prefersReduced || !('IntersectionObserver' in window)) {
      revealEls.forEach((el) => el.classList.add('is-revealed'));
    } else {
      const revealObserver = new IntersectionObserver(
        (entries, observer) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-revealed');
              observer.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.12, rootMargin: '0px 0px -36px 0px' }
      );
      revealEls.forEach((el) => revealObserver.observe(el));
    }
  }

  /* 4. Animated Numeric Spec Counters */
  const counterEls = document.querySelectorAll('[data-count-to]');
  if (counterEls.length) {
    const formatNum = (val, decimals) => {
      return val.toLocaleString('en-US', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
      });
    };

    const animateCounter = (el) => {
      const target = parseFloat(el.getAttribute('data-count-to') || '0');
      const prefix = el.getAttribute('data-prefix') || '';
      const suffix = el.getAttribute('data-suffix') || '';
      const decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);

      if (prefersReduced) {
        el.textContent = `${prefix}${formatNum(target, decimals)}${suffix}`;
        return;
      }

      const duration = 1250;
      const startTime = performance.now();

      const step = (now) => {
        const progress = Math.min((now - startTime) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = target * eased;
        el.textContent = `${prefix}${formatNum(current, decimals)}${suffix}`;
        if (progress < 1) {
          requestAnimationFrame(step);
        } else {
          el.textContent = `${prefix}${formatNum(target, decimals)}${suffix}`;
        }
      };
      requestAnimationFrame(step);
    };

    if ('IntersectionObserver' in window) {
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
    } else {
      counterEls.forEach(animateCounter);
    }
  }

  /* 5. Full-Bleed Hero Motion Banner Reel Switcher */
  const heroSlides = document.querySelectorAll('[data-hero-slide]');
  const reelBtns = document.querySelectorAll('[data-reel-btn]');
  const reelTitle = document.querySelector('[data-reel-title]');
  const reelSub = document.querySelector('[data-reel-sub]');
  const reelCap = document.querySelector('[data-reel-cap]');
  const reelMast = document.querySelector('[data-reel-mast]');
  const reelPower = document.querySelector('[data-reel-power]');
  const reelPrice = document.querySelector('[data-reel-price]');
  const reelLink = document.querySelector('[data-reel-link]');

  const reelCatalog = [
    {
      title: 'Vigor FG25 Crimson',
      sub: '2.5-Ton Commercial Diesel Counterbalance',
      cap: '5,500 lb',
      mast: '189 in',
      power: 'EPA Tier 4',
      price: '$16,490',
      href: 'shop.html?q=VIGOR-FG25-RD'
    },
    {
      title: 'Vigor FG30 Gold Edition',
      sub: '3.0-Ton Heavy-Duty Warehouse & Yard Lift',
      cap: '6,600 lb',
      mast: '189 in',
      power: 'Diesel 4-Cyl',
      price: '$18,290',
      href: 'shop.html?q=VIGOR-FG30-YL'
    },
    {
      title: 'Vigor EL25 Cobalt 80V',
      sub: 'Zero-Emission Lithium-Ion Indoor/Outdoor',
      cap: '5,500 lb',
      mast: '189 in',
      power: '80V LiFePO4',
      price: '$19,890',
      href: 'shop.html?q=VIGOR-EL25-BL'
    }
  ];

  if (heroSlides.length && reelBtns.length) {
    let activeIdx = 0;
    let reelTimer = null;

    const setSlide = (idx) => {
      activeIdx = idx % heroSlides.length;
      heroSlides.forEach((s, i) => s.classList.toggle('is-active', i === activeIdx));
      reelBtns.forEach((b, i) => b.classList.toggle('is-active', i === activeIdx));

      const data = reelCatalog[activeIdx];
      if (data) {
        if (reelTitle) reelTitle.textContent = data.title;
        if (reelSub) reelSub.textContent = data.sub;
        if (reelCap) reelCap.textContent = data.cap;
        if (reelMast) reelMast.textContent = data.mast;
        if (reelPower) reelPower.textContent = data.power;
        if (reelPrice) reelPrice.textContent = data.price;
        if (reelLink) reelLink.setAttribute('href', data.href);
      }
    };

    reelBtns.forEach((btn, idx) => {
      btn.addEventListener('click', () => {
        setSlide(idx);
        if (reelTimer) clearInterval(reelTimer);
        if (!prefersReduced) {
          reelTimer = setInterval(() => setSlide(activeIdx + 1), 6500);
        }
      });
    });

    if (!prefersReduced) {
      reelTimer = setInterval(() => setSlide(activeIdx + 1), 6500);
    }
  }

  /* 6. Product Showroom Category Filter Pills */
  const filterPills = document.querySelectorAll('[data-filter-pill]');
  const productCards = document.querySelectorAll('[data-product-card]');
  if (filterPills.length && productCards.length) {
    filterPills.forEach((pill) => {
      pill.addEventListener('click', () => {
        const filter = pill.getAttribute('data-filter-pill');
        filterPills.forEach((p) => p.classList.toggle('is-active', p === pill));
        productCards.forEach((card) => {
          const cats = (card.getAttribute('data-category') || '').split(' ');
          const match = filter === 'all' || cats.includes(filter);
          card.classList.toggle('is-hidden', !match);
        });
      });
    });
  }

  /* 7. FAQ Accordion */
  const faqTriggers = document.querySelectorAll('[data-faq-trigger]');
  if (faqTriggers.length) {
    faqTriggers.forEach((btn) => {
      btn.addEventListener('click', () => {
        const item = btn.closest('.faq-item');
        const panel = item.querySelector('.faq-panel');
        const isOpen = item.classList.contains('is-open');

        document.querySelectorAll('.faq-item.is-open').forEach((openItem) => {
          openItem.classList.remove('is-open');
          const openPanel = openItem.querySelector('.faq-panel');
          if (openPanel) openPanel.style.maxHeight = '0px';
        });

        if (!isOpen) {
          item.classList.add('is-open');
          panel.style.maxHeight = panel.scrollHeight + 'px';
        }
      });
    });
  }

  /* 8. Blog Read-More Expanders */
  const blogToggles = document.querySelectorAll('[data-blog-toggle]');
  if (blogToggles.length) {
    blogToggles.forEach((btn) => {
      btn.addEventListener('click', () => {
        const card = btn.closest('.blog-card');
        const expanded = card.classList.toggle('is-expanded');
        btn.textContent = expanded ? 'Close Field Note' : 'Read Full Brief →';
      });
    });
  }

  /* 9. Contact Freight Quote Form */
  const quoteForm = document.querySelector('[data-quote-form]');
  const quoteStatus = document.querySelector('[data-quote-status]');
  if (quoteForm && quoteStatus) {
    quoteForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = quoteForm.querySelector('[name="name"]')?.value?.trim() || 'Fleet Manager';
      const model = quoteForm.querySelector('[name="model"]')?.value || 'TYPHON Vigor Forklift';
      quoteStatus.textContent = `Thank you, ${name}. Your freight & fleet quote request for ${model} has been logged with our Commerce, CA dispatch desk. Expect a call or written quote within 1 business hour.`;
      quoteStatus.classList.add('is-visible');
      quoteForm.reset();
    });
  }
})();
