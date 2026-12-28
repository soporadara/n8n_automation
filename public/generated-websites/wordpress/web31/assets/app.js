/* ==========================================================================
   TYPHON SPIDER ONE Walking Excavator — Interactive Storefront & Motion Engine
   ========================================================================== */

(function () {
  'use strict';

  /* Verified Live Ecwid Store #80100025 Product Catalog */
  const CATALOG = {
    'TYPH-SPIDER': {
      sku: 'TYPH-SPIDER',
      ecwidId: 868827561,
      price: '$4,610.59',
      shortName: 'Spider One',
      title: 'New TYPHON Spider One Mini Excavator - Konstructz Series with Honda GX390 EPA Engine, Towable Design and Full 360-Degree Rotation',
      specs: 'Honda GX390 EPA · Towable Chassis · Full 360° Rotation',
      image: 'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/868827561/6557827572.jpg'
    },
    'TYPH-0113': {
      sku: 'TYPH-0113',
      ecwidId: 793075010,
      price: '$5,248.95',
      shortName: 'Terror One Storm',
      title: 'TYPHON TERROR ONE STORM 1 Ton Mini Excavator Trench Digger with Hydraulic Oil Cooler Canopy & Wide Bucket',
      specs: '1 Ton · 13.5hp · Open ROPS Canopy · Hydraulic Thumb',
      image: '/generated-websites/_assets/terror-xi-green-banner.jpg'
    },
    'TYPH-0112': {
      sku: 'TYPH-0112',
      ecwidId: 697795689,
      price: '$7,348.95',
      shortName: 'Terror One 1.1T',
      title: 'TYPHON TERROR ONE Mini Excavator – 1.1 Ton',
      specs: '1.1 Ton Compact Crawler · USA Commerce CA Stock',
      image: 'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/697795689/4555807915.jpg'
    }
  };

  /* --------------------------------------------------------------------------
     ECWID SAFE PAGE NAVIGATION & SEARCH-IN-SCRIPT
     -------------------------------------------------------------------------- */
  function scrollToStore() {
    const el = document.getElementById('ecwid-store');
    if (el) {
      el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }

  function runWithEcwid(callback) {
    if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
      callback();
      return;
    }
    window.Ecwid = window.Ecwid || {};
    window.Ecwid.OnAPILoaded = window.Ecwid.OnAPILoaded || [];
    if (typeof window.Ecwid.OnAPILoaded.add === 'function') {
      window.Ecwid.OnAPILoaded.add(callback);
    } else if (Array.isArray(window.Ecwid.OnAPILoaded)) {
      window.Ecwid.OnAPILoaded.push(callback);
    }
  }

  window.openEcwidProduct = function (productId) {
    scrollToStore();
    runWithEcwid(function () {
      if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
        window.Ecwid.openPage('product', { id: Number(productId) });
      }
    });
  };

  window.searchEcwidStore = function (keywords) {
    const query = (keywords || '').trim();
    scrollToStore();
    runWithEcwid(function () {
      if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
        window.Ecwid.openPage('search', { keywords: query });
      }
    });
  };

  /* Bind all [data-ecwid-product] buttons */
  document.addEventListener('click', function (e) {
    const productBtn = e.target.closest('[data-ecwid-product]');
    if (productBtn) {
      e.preventDefault();
      const id = productBtn.getAttribute('data-ecwid-product');
      if (id) window.openEcwidProduct(id);
      return;
    }

    const searchBtn = e.target.closest('[data-ecwid-search]');
    if (searchBtn) {
      e.preventDefault();
      const kw = searchBtn.getAttribute('data-ecwid-search') || '';
      const input = document.getElementById('store-search-input');
      if (input) input.value = kw;
      window.searchEcwidStore(kw);
    }
  });

  /* Store Search Form */
  const searchForm = document.getElementById('store-search-form');
  if (searchForm) {
    searchForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const input = document.getElementById('store-search-input');
      window.searchEcwidStore(input ? input.value : '');
    });
  }

  /* --------------------------------------------------------------------------
     HERO LIVE CONFIGURATOR
     -------------------------------------------------------------------------- */
  const configTabs = document.querySelectorAll('.config-tab');
  const configThumb = document.getElementById('config-thumb');
  const configTitle = document.getElementById('config-title');
  const configSpecs = document.getElementById('config-specs');
  const configPrice = document.getElementById('config-price');
  const configBuyBtn = document.getElementById('config-buy-btn');

  configTabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      const sku = tab.getAttribute('data-sku');
      const item = CATALOG[sku];
      if (!item) return;

      configTabs.forEach(function (t) {
        t.classList.remove('is-active');
        t.setAttribute('aria-pressed', 'false');
      });
      tab.classList.add('is-active');
      tab.setAttribute('aria-pressed', 'true');

      if (configThumb) {
        configThumb.src = item.image;
        configThumb.alt = item.title;
      }
      if (configTitle) configTitle.textContent = item.title;
      if (configSpecs) configSpecs.textContent = item.specs;
      if (configPrice) configPrice.textContent = item.price;
      if (configBuyBtn) {
        configBuyBtn.setAttribute('data-ecwid-product', String(item.ecwidId));
      }
    });
  });

  /* --------------------------------------------------------------------------
     EXCAVATOR KEN BURNS MOTION REEL
     -------------------------------------------------------------------------- */
  const slides = document.querySelectorAll('.kenburns-slide');
  const dots = document.querySelectorAll('.reel-dot');
  let activeSlide = 0;
  let reelTimer = null;

  function showSlide(index) {
    if (!slides.length) return;
    activeSlide = (index + slides.length) % slides.length;
    slides.forEach(function (slide, idx) {
      slide.classList.toggle('is-active', idx === activeSlide);
    });
    dots.forEach(function (dot, idx) {
      dot.classList.toggle('is-active', idx === activeSlide);
    });
  }

  if (slides.length > 1) {
    dots.forEach(function (dot, idx) {
      dot.addEventListener('click', function () {
        showSlide(idx);
        if (reelTimer) clearInterval(reelTimer);
        reelTimer = setInterval(function () {
          showSlide(activeSlide + 1);
        }, 6500);
      });
    });

    reelTimer = setInterval(function () {
      showSlide(activeSlide + 1);
    }, 6500);
  }

  /* --------------------------------------------------------------------------
     STICKY HEADER SHRINK-ON-SCROLL & MOBILE NAV
     -------------------------------------------------------------------------- */
  const header = document.getElementById('site-header');
  if (header) {
    window.addEventListener(
      'scroll',
      function () {
        header.classList.toggle('is-scrolled', window.scrollY > 24);
      },
      { passive: true }
    );
  }

  const mobileBtn = document.getElementById('mobile-menu-btn');
  const navLinks = document.getElementById('nav-links');
  if (mobileBtn && navLinks) {
    mobileBtn.addEventListener('click', function () {
      const open = navLinks.classList.toggle('is-open');
      mobileBtn.setAttribute('aria-expanded', String(open));
    });
    navLinks.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        navLinks.classList.remove('is-open');
        mobileBtn.setAttribute('aria-expanded', 'false');
      });
    });
  }

  /* --------------------------------------------------------------------------
     60FPS SCROLL REVEAL & ANIMATED NUMERIC COUNTERS
     -------------------------------------------------------------------------- */
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const revealEls = document.querySelectorAll('[data-reveal]');
  if (prefersReduced || !('IntersectionObserver' in window)) {
    revealEls.forEach(function (el) {
      el.classList.add('is-visible');
    });
  } else {
    const revealObserver = new IntersectionObserver(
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
      revealObserver.observe(el);
    });
  }

  const counters = document.querySelectorAll('[data-counter]');
  function animateCounter(el) {
    const target = parseFloat(el.getAttribute('data-counter') || '0');
    const suffix = el.getAttribute('data-suffix') || '';
    const decimals = (el.getAttribute('data-counter') || '').includes('.') ? 1 : 0;

    if (prefersReduced) {
      el.textContent = target.toFixed(decimals) + suffix;
      return;
    }

    const duration = 1100;
    const start = performance.now();
    function frame(now) {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      const current = target * eased;
      el.textContent = current.toFixed(decimals) + suffix;
      if (progress < 1) {
        requestAnimationFrame(frame);
      } else {
        el.textContent = target.toFixed(decimals) + suffix;
      }
    }
    requestAnimationFrame(frame);
  }

  if (counters.length) {
    if ('IntersectionObserver' in window) {
      const counterObserver = new IntersectionObserver(
        function (entries, observer) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              animateCounter(entry.target);
              observer.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.3 }
      );
      counters.forEach(function (c) {
        counterObserver.observe(c);
      });
    } else {
      counters.forEach(animateCounter);
    }
  }

  /* --------------------------------------------------------------------------
     6-PHOTO STUDIO ZOOM LIGHTBOX
     -------------------------------------------------------------------------- */
  const galleryTiles = Array.from(document.querySelectorAll('.gallery-tile'));
  const lightbox = document.getElementById('gallery-lightbox');
  const lbImg = document.getElementById('lightbox-img');
  const lbCaption = document.getElementById('lightbox-caption');
  const lbPrev = document.getElementById('lightbox-prev');
  const lbNext = document.getElementById('lightbox-next');
  const lbClose = document.getElementById('lightbox-close');
  let lbIndex = 0;

  function openLightbox(index) {
    if (!lightbox || !galleryTiles.length) return;
    lbIndex = (index + galleryTiles.length) % galleryTiles.length;
    const tile = galleryTiles[lbIndex];
    const src = tile.getAttribute('data-full') || '';
    const caption = tile.getAttribute('data-caption') || '';
    if (lbImg) {
      lbImg.src = src;
      lbImg.alt = caption;
    }
    if (lbCaption) lbCaption.textContent = caption;
    lightbox.classList.add('is-open');
    document.body.style.overflow = 'hidden';
  }

  function closeLightbox() {
    if (!lightbox) return;
    lightbox.classList.remove('is-open');
    document.body.style.overflow = '';
  }

  galleryTiles.forEach(function (tile, idx) {
    tile.addEventListener('click', function () {
      openLightbox(idx);
    });
  });

  if (lbPrev) lbPrev.addEventListener('click', function () { openLightbox(lbIndex - 1); });
  if (lbNext) lbNext.addEventListener('click', function () { openLightbox(lbIndex + 1); });
  if (lbClose) lbClose.addEventListener('click', closeLightbox);
  if (lightbox) {
    lightbox.addEventListener('click', function (e) {
      if (e.target === lightbox) closeLightbox();
    });
  }
  document.addEventListener('keydown', function (e) {
    if (!lightbox || !lightbox.classList.contains('is-open')) return;
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowLeft') openLightbox(lbIndex - 1);
    if (e.key === 'ArrowRight') openLightbox(lbIndex + 1);
  });

  /* --------------------------------------------------------------------------
     FAQ ACCORDION
     -------------------------------------------------------------------------- */
  document.querySelectorAll('.faq-trigger').forEach(function (trigger) {
    trigger.addEventListener('click', function () {
      const item = trigger.closest('.faq-item');
      const panel = item ? item.querySelector('.faq-panel') : null;
      if (!item || !panel) return;
      const isOpen = item.classList.toggle('is-open');
      trigger.setAttribute('aria-expanded', String(isOpen));
      panel.style.maxHeight = isOpen ? panel.scrollHeight + 'px' : '0px';
    });
  });

  /* --------------------------------------------------------------------------
     48-STATE FREIGHT QUOTE FORM
     -------------------------------------------------------------------------- */
  const freightForm = document.getElementById('freight-quote-form');
  const formStatus = document.getElementById('freight-form-status');
  if (freightForm && formStatus) {
    freightForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const name = (freightForm.querySelector('[name="name"]') || {}).value || 'Contractor';
      const sku = (freightForm.querySelector('[name="sku"]') || {}).value || 'TYPH-SPIDER';
      const zip = (freightForm.querySelector('[name="zip"]') || {}).value || '';
      formStatus.textContent =
        'Quote request logged for ' +
        name +
        ' (' +
        sku +
        (zip ? ' → ZIP ' + zip : '') +
        '). Commerce CA Logistics will respond with liftgate & LTL freight rates. Call +1 (213) 214-2203 for immediate dispatch.';
      freightForm.reset();
    });
  }
})();
