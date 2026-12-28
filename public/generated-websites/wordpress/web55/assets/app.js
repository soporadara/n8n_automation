/* ==========================================================================
   TYPHON TERROR XIX Showroom Interactive Engine
   - Scroll Reveal (IntersectionObserver)
   - Sticky Glass Navbar Shrink
   - Animated Numeric Spec Counters
   - Hero Live Configurator (TYPH-1902, TYPH-1901 PRO, TYPH-1701G Pro)
   - Product Card Gallery Switcher & Category Filter
   - FAQ Accordion & Contact Form Handler
   ========================================================================== */

(function () {
  'use strict';

  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* 1. Sticky Navbar Shrink & Mobile Menu */
  const header = document.querySelector('.site-header');
  if (header) {
    const onScroll = () => {
      header.classList.toggle('is-scrolled', window.scrollY > 24);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    const toggle = header.querySelector('.mobile-toggle');
    if (toggle) {
      toggle.addEventListener('click', () => {
        const isOpen = header.classList.toggle('nav-open');
        toggle.setAttribute('aria-expanded', String(isOpen));
      });
    }
  }

  /* 2. IntersectionObserver Scroll Reveal */
  const revealEls = document.querySelectorAll('[data-reveal]');
  if (revealEls.length) {
    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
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
        { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
      );
      revealEls.forEach((el) => revealObserver.observe(el));
    }
  }

  /* 3. Animated Numeric Spec Counters */
  const counterEls = document.querySelectorAll('[data-counter]');
  if (counterEls.length) {
    const animateCounter = (el) => {
      const target = parseFloat(el.dataset.counter);
      const decimals = parseInt(el.dataset.decimals || '0', 10);
      const suffix = el.dataset.suffix || '';
      if (prefersReducedMotion) {
        el.innerHTML = target.toLocaleString(undefined, {
          minimumFractionDigits: decimals,
          maximumFractionDigits: decimals
        }) + (suffix ? `<span class="unit">${suffix}</span>` : '');
        return;
      }
      const duration = 1200;
      const start = performance.now();
      const step = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = target * eased;
        el.innerHTML = current.toLocaleString(undefined, {
          minimumFractionDigits: decimals,
          maximumFractionDigits: decimals
        }) + (suffix ? `<span class="unit">${suffix}</span>` : '');
        if (progress < 1) {
          requestAnimationFrame(step);
        }
      };
      requestAnimationFrame(step);
    };

    if ('IntersectionObserver' in window) {
      const counterObserver = new IntersectionObserver(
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
      counterEls.forEach((el) => counterObserver.observe(el));
    } else {
      counterEls.forEach(animateCounter);
    }
  }

  /* 4. Hero Live Configurator */
  const heroModels = {
    '799468415': {
      sku: 'TYPH-1902',
      title: 'TERROR XIX Prestige Cabin',
      weight: '4,200 lbs',
      engine: 'Kubota D902 · 20.4 HP',
      cab: 'Enclosed A/C & Heat',
      price: '$16,999',
      pillTop: 'SKU: TYPH-1902 · 4,200 LBS',
      pillBottom: 'Retractable Tracks · Boom Swing',
      images: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/799468415/5676873416.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/799468415/6204138970.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/799468415/5676873314.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/799468415/5676866825.jpg'
      ]
    },
    '657733569': {
      sku: 'TYPH-1901 PRO',
      title: 'TERROR XIX STORM Canopy',
      weight: '4,000 lbs',
      engine: 'Diesel Trenching Spec',
      cab: 'Open ROPS Canopy',
      price: '$15,499',
      pillTop: 'SKU: TYPH-1901 PRO · 4,000 LBS',
      pillBottom: 'Open ROPS · Retractable Tracks',
      images: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/657733569/5346351519.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/657733569/5372815658.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/657733569/5372815622.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/657733569/5372815628.jpg'
      ]
    },
    '866208511': {
      sku: 'TYPH-30',
      title: 'TERROR III 6000 lb Cabin',
      weight: '6,000 lbs',
      engine: 'Kubota Diesel',
      cab: 'Enclosed A/C & Heat',
      price: '$28,999',
      pillTop: 'SKU: TYPH-30 · 6,000 LBS',
      pillBottom: 'Kubota Diesel · Retractable Tracks',
      images: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/866208511/6271899513.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/866208511/6271878239.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/866208511/6271870212.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/866208511/6271878245.jpg'
      ]
    }
  };

  const configTabs = document.querySelectorAll('[data-config-id]');
  if (configTabs.length) {
    const mainImg = document.getElementById('hero-stage-main');
    const thumbWrap = document.getElementById('hero-stage-thumbs');
    const specWeight = document.getElementById('cfg-weight');
    const specEngine = document.getElementById('cfg-engine');
    const specCab = document.getElementById('cfg-cab');
    const priceEl = document.getElementById('cfg-price');
    const ctaEl = document.getElementById('cfg-cta');
    const pillTop = document.getElementById('hero-pill-top');
    const pillBottom = document.getElementById('hero-pill-bottom');

    const renderModel = (id) => {
      const m = heroModels[id];
      if (!m) return;
      configTabs.forEach((t) => t.classList.toggle('active', t.dataset.configId === id));
      if (specWeight) specWeight.textContent = m.weight;
      if (specEngine) specEngine.textContent = m.engine;
      if (specCab) specCab.textContent = m.cab;
      if (priceEl) priceEl.textContent = m.price;
      if (ctaEl) ctaEl.setAttribute('href', `shop.html?product=${id}`);
      if (pillTop) pillTop.textContent = m.pillTop;
      if (pillBottom) pillBottom.textContent = m.pillBottom;
      if (mainImg) {
        mainImg.src = m.images[0];
        mainImg.alt = m.title;
      }
      if (thumbWrap) {
        thumbWrap.innerHTML = m.images
          .map(
            (url, i) =>
              `<button type="button" class="stage-thumb ${i === 0 ? 'active' : ''}" data-src="${url}" aria-label="View angle ${i + 1} of ${m.title}"><img src="${url}" alt="${m.title} angle ${i + 1}" loading="lazy"></button>`
          )
          .join('');
        thumbWrap.querySelectorAll('.stage-thumb').forEach((btn) => {
          btn.addEventListener('click', () => {
            thumbWrap.querySelectorAll('.stage-thumb').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            if (mainImg) mainImg.src = btn.dataset.src;
          });
        });
      }
    };

    configTabs.forEach((tab) => {
      tab.addEventListener('click', () => renderModel(tab.dataset.configId));
    });
    renderModel('799468415');
  }

  /* 5. Product Card Thumbnail Switcher & Category Filter */
  document.querySelectorAll('.product-card').forEach((card) => {
    const mainImg = card.querySelector('.product-frame img');
    const thumbs = card.querySelectorAll('.p-thumb');
    thumbs.forEach((btn) => {
      btn.addEventListener('click', () => {
        thumbs.forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        if (mainImg && btn.dataset.src) mainImg.src = btn.dataset.src;
      });
    });
  });

  const filterBtns = document.querySelectorAll('[data-filter]');
  const productCards = document.querySelectorAll('.product-card[data-category]');
  if (filterBtns.length && productCards.length) {
    filterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const filter = btn.dataset.filter;
        filterBtns.forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        productCards.forEach((card) => {
          const cats = (card.dataset.category || '').split(' ');
          const match = filter === 'all' || cats.includes(filter);
          card.style.display = match ? 'flex' : 'none';
        });
      });
    });
  }

  /* 6. FAQ Accordion */
  document.querySelectorAll('.faq-q').forEach((btn) => {
    btn.addEventListener('click', () => {
      const item = btn.closest('.faq-item');
      if (!item) return;
      const isOpen = item.classList.toggle('open');
      btn.setAttribute('aria-expanded', String(isOpen));
    });
  });

  /* 7. Contact / Quote Form Feedback */
  const quoteForm = document.getElementById('typhon-quote-form');
  if (quoteForm) {
    quoteForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const status = document.getElementById('quote-form-status');
      if (status) {
        status.textContent = 'Dispatch request logged. Our Commerce, CA sales desk (+1 213-214-2203) will respond with freight and machine availability shortly.';
        status.style.display = 'block';
      }
      quoteForm.reset();
    });
  }
})();
