/* TYPHON Road Roller Compactor USA — Interactive Showroom & Ecwid Bridge */
(function () {
  'use strict';

  // Live Ecwid Store #80100025 Catalog (Strict Source of Truth)
  const CATALOG = {
    '805409009': {
      id: 805409009,
      sku: 'TYPH-0903',
      title: 'TYPHON FURY 20 Mini Road Roller 2Ton',
      fullTitle: 'TYPHON FURY 20 Mini Road Roller 2Ton Hydraulic Oil Vibratory B&S 23hp USA engine',
      price: '$12,598.95',
      specs: '2.0 Ton · 23HP B&S USA · Hydraulic Vibratory',
      pillTop: '23HP B&S USA ENGINE',
      pillBottom: '2.0 TON VIBRATORY',
      images: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/805409009/5493861569.png',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/805409009/5493838829.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/805409009/5493856778.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/805409009/5493861503.jpg'
      ]
    },
    '804841692': {
      id: 804841692,
      sku: 'TYPH-0902N',
      title: 'TYPHON FURY 15 Mini Road Roller 1.5Ton',
      fullTitle: 'TYPHON FURY 15 Mini Road Roller 1.5Ton 13.5 hp B&S Gas Engine Hydraulic Steering',
      price: '$8,398.95',
      specs: '1.5 Ton · 13.5HP B&S Gas · Hydraulic Steering',
      pillTop: '13.5HP B&S GAS',
      pillBottom: 'HYDRAULIC STEERING',
      images: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/804841692/5493838811.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/804841692/5493838763.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/804841692/5493499133.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/804841692/5493557396.jpg'
      ]
    },
    '808980252': {
      id: 808980252,
      sku: 'TYPH-0901N',
      title: 'TYPHON Fury 10 Mini Road Roller 1Ton',
      fullTitle: 'TYPHON Fury 10 Mini Road Roller 1Ton Hydraulic oil B&S 13.5hp gas USA air-cooled',
      price: '$6,613.95',
      specs: '1.0 Ton · 13.5HP B&S Air-Cooled · Hydraulic',
      pillTop: '13.5HP AIR-COOLED',
      pillBottom: '1.0 TON COMPACT',
      images: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/808980252/5519289457.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/808980252/5519289359.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/808980252/5519288872.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/808980252/5519288848.jpg'
      ]
    },
    '601207310': {
      id: 601207310,
      sku: 'TYPH-0906',
      title: 'TYPHON 10HP EPA B&S FURY Walk-Behind Roller',
      fullTitle: 'TYPHON 10hp EPA B&S FURY Walk behind Vibratory Roller',
      price: '$5,248.95',
      specs: '10HP EPA B&S · Walk-Behind · Vibratory Drum',
      pillTop: '10HP EPA B&S',
      pillBottom: 'WALK-BEHIND ROLLER',
      images: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/601207310/5871000024.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/601207310/3954791468.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/601207310/3954909360.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/601207310/3954729499.jpg'
      ]
    }
  };

  // Safe Ecwid API Queueing
  function runWhenEcwidReady(callback) {
    if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
      callback();
      return;
    }
    window.Ecwid = window.Ecwid || {};
    window.Ecwid.OnAPILoaded = window.Ecwid.OnAPILoaded || {
      _queue: [],
      add: function (fn) {
        this._queue.push(fn);
      }
    };
    if (typeof window.Ecwid.OnAPILoaded.add === 'function') {
      window.Ecwid.OnAPILoaded.add(callback);
    } else {
      setTimeout(function () {
        if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
          callback();
        }
      }, 900);
    }
  }

  window.openEcwidProduct = function (productId) {
    const id = Number(productId);
    const storeSection = document.getElementById('ecwid-store');
    if (storeSection) {
      storeSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      runWhenEcwidReady(function () {
        window.Ecwid.openPage('product', { id: id });
      });
    } else {
      window.location.href = 'shop.html?product=' + encodeURIComponent(id) + '#ecwid-store';
    }
  };

  window.openEcwidSearch = function (keywords) {
    const query = (keywords || '').trim();
    const storeSection = document.getElementById('ecwid-store');
    if (storeSection) {
      storeSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      runWhenEcwidReady(function () {
        window.Ecwid.openPage('search', { keywords: query });
      });
    } else {
      window.location.href = 'shop.html?search=' + encodeURIComponent(query) + '#ecwid-store';
    }
  };

  // Handle URL params on shop.html / index.html
  function handleIncomingStoreParams() {
    const params = new URLSearchParams(window.location.search);
    const product = params.get('product');
    const search = params.get('search');
    if (product && document.getElementById('ecwid-store')) {
      runWhenEcwidReady(function () {
        window.Ecwid.openPage('product', { id: Number(product) });
      });
    } else if (search && document.getElementById('ecwid-store')) {
      const input = document.getElementById('ecwid-search-input');
      if (input) input.value = search;
      runWhenEcwidReady(function () {
        window.Ecwid.openPage('search', { keywords: search });
      });
    }
  }

  // Sticky Header Shrink + Mobile Toggle
  function initHeader() {
    const header = document.querySelector('.site-header');
    if (header) {
      const onScroll = () => {
        header.classList.toggle('is-scrolled', window.scrollY > 24);
      };
      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();
    }
    const toggle = document.getElementById('mobile-menu-toggle');
    const nav = document.getElementById('primary-nav');
    if (toggle && nav) {
      toggle.addEventListener('click', () => {
        const open = nav.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', String(open));
      });
    }
  }

  // Live Hero Jobsite Configurator
  function initHeroConfigurator() {
    const pills = document.querySelectorAll('.config-pill[data-product-id]');
    if (!pills.length) return;

    const skuEl = document.getElementById('config-sku');
    const nameEl = document.getElementById('config-name');
    const specsEl = document.getElementById('config-specs');
    const priceEl = document.getElementById('config-price');
    const ctaBtn = document.getElementById('config-cta');
    const stageImg = document.getElementById('hero-stage-img');
    const pillTop = document.getElementById('hero-pill-top');
    const pillBottom = document.getElementById('hero-pill-bottom');
    const thumbsWrap = document.getElementById('hero-thumbs');

    function renderModel(id) {
      const item = CATALOG[String(id)];
      if (!item) return;
      if (skuEl) skuEl.textContent = 'SKU ' + item.sku;
      if (nameEl) nameEl.textContent = item.title;
      if (specsEl) specsEl.textContent = item.specs;
      if (priceEl) priceEl.textContent = item.price;
      if (ctaBtn) ctaBtn.setAttribute('data-ecwid-id', String(item.id));
      if (pillTop) pillTop.textContent = item.pillTop;
      if (pillBottom) pillBottom.textContent = item.pillBottom;
      if (stageImg) {
        stageImg.style.opacity = '0.35';
        stageImg.src = item.images[0];
        stageImg.alt = item.fullTitle;
        setTimeout(() => { stageImg.style.opacity = '1'; }, 120);
      }
      if (thumbsWrap) {
        thumbsWrap.innerHTML = item.images.map((src, idx) => (
          `<button type="button" class="hero-thumb ${idx === 0 ? 'active' : ''}" data-src="${src}" aria-label="View angle ${idx + 1}">` +
          `<img src="${src}" alt="${item.title} angle ${idx + 1}" loading="lazy"></button>`
        )).join('');
        thumbsWrap.querySelectorAll('.hero-thumb').forEach((btn) => {
          btn.addEventListener('click', () => {
            thumbsWrap.querySelectorAll('.hero-thumb').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            if (stageImg) stageImg.src = btn.getAttribute('data-src');
          });
        });
      }
    }

    pills.forEach((pill) => {
      pill.addEventListener('click', () => {
        pills.forEach(p => p.classList.remove('active'));
        pill.classList.add('active');
        renderModel(pill.getAttribute('data-product-id'));
      });
    });

    if (ctaBtn) {
      ctaBtn.addEventListener('click', () => {
        window.openEcwidProduct(ctaBtn.getAttribute('data-ecwid-id') || 805409009);
      });
    }

    renderModel('805409009');
  }

  // Product Category Filter Pills & Per-Card Gallery Switcher
  function initCatalogInteractions() {
    const filterBtns = document.querySelectorAll('.filter-pill[data-filter]');
    const cards = document.querySelectorAll('.product-card[data-category]');

    filterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const filter = btn.getAttribute('data-filter');
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        cards.forEach((card) => {
          const cats = (card.getAttribute('data-category') || '').split(' ');
          const show = filter === 'all' || cats.includes(filter);
          card.classList.toggle('is-hidden', !show);
        });
      });
    });

    document.querySelectorAll('.product-card').forEach((card) => {
      const mainImg = card.querySelector('.product-media img');
      const thumbs = card.querySelectorAll('.product-thumb-btn');
      thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
          thumbs.forEach(t => t.classList.remove('active'));
          thumb.classList.add('active');
          if (mainImg) mainImg.src = thumb.getAttribute('data-src');
        });
      });
    });

    // Global Ecwid product click binding
    document.querySelectorAll('[data-open-product]').forEach((el) => {
      el.addEventListener('click', (e) => {
        e.preventDefault();
        window.openEcwidProduct(el.getAttribute('data-open-product'));
      });
    });
  }

  // Showcase Reel Switcher (100% Real Road Roller CloudFront Photos)
  function initShowcaseReel() {
    const btns = document.querySelectorAll('.reel-btn[data-reel-img]');
    const img = document.getElementById('showcase-reel-img');
    const caption = document.getElementById('showcase-reel-caption');
    if (!btns.length || !img) return;
    btns.forEach((btn) => {
      btn.addEventListener('click', () => {
        btns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        img.src = btn.getAttribute('data-reel-img');
        if (caption) caption.textContent = btn.getAttribute('data-reel-caption') || '';
      });
    });
  }

  // Search-in-Script Form + Quick Chips
  function initStoreSearch() {
    const form = document.getElementById('ecwid-search-form');
    const input = document.getElementById('ecwid-search-input');
    if (form && input) {
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        window.openEcwidSearch(input.value);
      });
    }
    document.querySelectorAll('.search-chip[data-search]').forEach((chip) => {
      chip.addEventListener('click', () => {
        const q = chip.getAttribute('data-search') || '';
        if (input) input.value = q;
        window.openEcwidSearch(q);
      });
    });
  }

  // IntersectionObserver Scroll Reveal + Animated Numeric Counters
  function initMotionSystem() {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const revealEls = document.querySelectorAll('[data-reveal]');
    const counterEls = document.querySelectorAll('[data-counter]');

    if (prefersReduced || !('IntersectionObserver' in window)) {
      revealEls.forEach(el => el.classList.add('is-visible'));
      counterEls.forEach(el => {
        el.textContent = el.getAttribute('data-counter');
      });
      return;
    }

    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

    revealEls.forEach(el => revealObserver.observe(el));

    const counterObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        const target = parseFloat(el.getAttribute('data-counter') || '0');
        const decimals = (el.getAttribute('data-counter') || '').includes('.') ? 1 : 0;
        const duration = 1100;
        const start = performance.now();

        function tick(now) {
          const progress = Math.min((now - start) / duration, 1);
          const eased = 1 - Math.pow(1 - progress, 3);
          const current = target * eased;
          el.textContent = decimals ? current.toFixed(decimals) : Math.round(current).toLocaleString('en-US');
          if (progress < 1) {
            requestAnimationFrame(tick);
          } else {
            el.textContent = decimals ? target.toFixed(decimals) : target.toLocaleString('en-US');
          }
        }
        requestAnimationFrame(tick);
        observer.unobserve(el);
      });
    }, { threshold: 0.35 });

    counterEls.forEach(el => counterObserver.observe(el));
  }

  // Contact Inquiry Form Feedback
  function initContactForm() {
    const form = document.getElementById('dispatch-quote-form');
    const status = document.getElementById('dispatch-quote-status');
    if (!form || !status) return;
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      status.textContent = 'Freight quote request received. Our Commerce, CA dispatch desk will respond within 2 business hours.';
      status.style.display = 'block';
      form.reset();
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    initHeader();
    initHeroConfigurator();
    initCatalogInteractions();
    initShowcaseReel();
    initStoreSearch();
    initMotionSystem();
    initContactForm();
    handleIncomingStoreParams();
  });
})();
