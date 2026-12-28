/* ==========================================================================
   TYPHON Road Roller Compactor USA — Interactive Showroom & Ecwid Bridge
   ========================================================================== */

(function () {
  'use strict';

  const CONFIGURATOR_MODELS = {
    '808980252': {
      id: 808980252,
      sku: 'TYPH-0901N',
      title: 'TYPHON Fury 10 Mini Road Roller 1Ton Hydraulic Oil B&S 13.5hp',
      specs: 'Weight: 1 Ton · Power: 13.5HP B&S Air-Cooled Gas · Hydraulic Drive',
      price: '$6,613.95',
      pillTop: 'B&S 13.5HP EPA · 1-TON CLASS',
      pillBottom: 'COMMERCE, CA IN STOCK',
      images: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/808980252/5519289457.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/808980252/5519289359.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/808980252/5519288872.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/808980252/5519288848.jpg'
      ]
    },
    '804841692': {
      id: 804841692,
      sku: 'TYPH-0902N',
      title: 'TYPHON FURY 15 Mini Road Roller 1.5Ton 13.5hp B&S Hydraulic Steering',
      specs: 'Weight: 1.5 Ton · Power: 13.5HP B&S Gas · Hydraulic Steering',
      price: '$8,398.95',
      pillTop: 'HYDRAULIC STEERING · 1.5-TON',
      pillBottom: '48-STATE FREIGHT READY',
      images: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/804841692/5493838811.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/804841692/5493838763.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/804841692/5493499133.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/804841692/5493557396.jpg'
      ]
    },
    '601207310': {
      id: 601207310,
      sku: 'TYPH-0906',
      title: 'TYPHON 10hp EPA B&S FURY Walk-Behind Vibratory Roller',
      specs: 'Power: 10HP EPA Briggs & Stratton · Walk-Behind Vibratory Drum',
      price: '$5,248.95',
      pillTop: '10HP EPA B&S · WALK-BEHIND',
      pillBottom: 'COMPACT TRENCH & PATH',
      images: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/601207310/5871000024.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/601207310/3954791468.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/601207310/3954909360.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/601207310/3954729499.jpg'
      ]
    }
  };

  /* ------------------------------------------------------------------------
     Ecwid Live Bridge (Clean Queue + Scroll to #ecwid-store)
     ------------------------------------------------------------------------ */
  function runWhenEcwidReady(callback) {
    if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
      callback();
      return;
    }
    if (window.Ecwid && window.Ecwid.OnAPILoaded) {
      window.Ecwid.OnAPILoaded.add(callback);
      return;
    }
    var attempts = 0;
    var timer = setInterval(function () {
      attempts += 1;
      if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
        clearInterval(timer);
        callback();
      } else if (attempts > 40) {
        clearInterval(timer);
      }
    }, 250);
  }

  window.openEcwidProduct = function (productId) {
    var storeEl = document.getElementById('ecwid-store');
    if (!storeEl) {
      window.location.href = 'shop.html?product=' + encodeURIComponent(productId);
      return;
    }
    storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
    runWhenEcwidReady(function () {
      window.Ecwid.openPage('product', { id: Number(productId) });
    });
  };

  window.searchEcwidStore = function (keywords) {
    var q = (keywords || '').trim();
    var storeEl = document.getElementById('ecwid-store');
    if (!storeEl) {
      window.location.href = 'shop.html?search=' + encodeURIComponent(q);
      return;
    }
    storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
    runWhenEcwidReady(function () {
      window.Ecwid.openPage('search', { keywords: q });
    });
  };

  /* ------------------------------------------------------------------------
     Sticky Header Shrink & Mobile Nav
     ------------------------------------------------------------------------ */
  var header = document.querySelector('.site-header');
  if (header) {
    window.addEventListener('scroll', function () {
      header.classList.toggle('is-scrolled', window.scrollY > 24);
    }, { passive: true });
  }

  var menuBtn = document.querySelector('.mobile-menu-btn');
  var navLinks = document.querySelector('.nav-links');
  if (menuBtn && navLinks) {
    menuBtn.addEventListener('click', function () {
      var expanded = navLinks.classList.toggle('is-open');
      menuBtn.setAttribute('aria-expanded', String(expanded));
    });
  }

  /* ------------------------------------------------------------------------
     Hero Live Compactor Configurator
     ------------------------------------------------------------------------ */
  var configTabs = document.querySelectorAll('[data-config-id]');
  var heroMainImg = document.getElementById('hero-stage-img');
  var heroThumbsWrap = document.getElementById('hero-thumbs');
  var cfgTitle = document.getElementById('cfg-title');
  var cfgSpecs = document.getElementById('cfg-specs');
  var cfgPrice = document.getElementById('cfg-price');
  var cfgPillTop = document.getElementById('cfg-pill-top');
  var cfgPillBottom = document.getElementById('cfg-pill-bottom');
  var cfgBuyBtn = document.getElementById('cfg-buy-btn');
  var cfgDetailsBtn = document.getElementById('cfg-details-btn');

  function setHeroModel(id) {
    var model = CONFIGURATOR_MODELS[String(id)];
    if (!model) return;

    configTabs.forEach(function (btn) {
      btn.classList.toggle('is-active', btn.getAttribute('data-config-id') === String(id));
    });

    if (cfgTitle) cfgTitle.textContent = model.title;
    if (cfgSpecs) cfgSpecs.textContent = model.specs;
    if (cfgPrice) cfgPrice.textContent = model.price;
    if (cfgPillTop) cfgPillTop.textContent = model.pillTop;
    if (cfgPillBottom) cfgPillBottom.textContent = model.pillBottom;

    if (cfgBuyBtn) cfgBuyBtn.setAttribute('data-ecwid-product', String(model.id));
    if (cfgDetailsBtn) cfgDetailsBtn.setAttribute('data-ecwid-product', String(model.id));

    if (heroMainImg) {
      heroMainImg.style.opacity = '0.35';
      heroMainImg.src = model.images[0];
      heroMainImg.alt = model.title;
      setTimeout(function () {
        heroMainImg.style.opacity = '1';
      }, 120);
    }

    if (heroThumbsWrap) {
      heroThumbsWrap.innerHTML = '';
      model.images.forEach(function (url, idx) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'hero-thumb' + (idx === 0 ? ' is-active' : '');
        b.setAttribute('aria-label', 'View angle ' + (idx + 1));
        b.innerHTML = '<img src="' + url + '" alt="' + model.sku + ' angle ' + (idx + 1) + '" loading="lazy">';
        b.addEventListener('click', function () {
          if (heroMainImg) heroMainImg.src = url;
          heroThumbsWrap.querySelectorAll('.hero-thumb').forEach(function (t) {
            t.classList.remove('is-active');
          });
          b.classList.add('is-active');
        });
        heroThumbsWrap.appendChild(b);
      });
    }
  }

  configTabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      setHeroModel(tab.getAttribute('data-config-id'));
    });
  });

  if (configTabs.length > 0) {
    setHeroModel('808980252');
  }

  /* ------------------------------------------------------------------------
     Global Product & Search Event Delegation
     ------------------------------------------------------------------------ */
  document.addEventListener('click', function (e) {
    var prodTrigger = e.target.closest('[data-ecwid-product]');
    if (prodTrigger) {
      e.preventDefault();
      window.openEcwidProduct(prodTrigger.getAttribute('data-ecwid-product'));
      return;
    }

    var chip = e.target.closest('[data-ecwid-search]');
    if (chip) {
      e.preventDefault();
      var q = chip.getAttribute('data-ecwid-search');
      var input = document.getElementById('store-search-input');
      if (input) input.value = q;
      window.searchEcwidStore(q);
    }
  });

  var searchForm = document.getElementById('store-search-form');
  if (searchForm) {
    searchForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var input = document.getElementById('store-search-input');
      window.searchEcwidStore(input ? input.value : '');
    });
  }

  /* Handle Deep Links (?product=ID or ?search=QUERY) */
  var params = new URLSearchParams(window.location.search);
  if (params.get('product')) {
    setTimeout(function () {
      window.openEcwidProduct(params.get('product'));
    }, 350);
  } else if (params.get('search')) {
    var sq = params.get('search');
    var sInput = document.getElementById('store-search-input');
    if (sInput) sInput.value = sq;
    setTimeout(function () {
      window.searchEcwidStore(sq);
    }, 350);
  }

  /* ------------------------------------------------------------------------
     IntersectionObserver Scroll Reveal & Numeric Counters
     ------------------------------------------------------------------------ */
  var prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var revealEls = document.querySelectorAll('[data-reveal]');

  if (prefersReduced || !('IntersectionObserver' in window)) {
    revealEls.forEach(function (el) { el.classList.add('is-visible'); });
  } else {
    var revealObserver = new IntersectionObserver(function (entries, obs) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

    revealEls.forEach(function (el) { revealObserver.observe(el); });
  }

  var counterEls = document.querySelectorAll('[data-counter]');
  function animateCounter(el) {
    var target = parseFloat(el.getAttribute('data-counter'));
    var decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
    var suffix = el.getAttribute('data-suffix') || '';
    if (prefersReduced) {
      el.textContent = target.toFixed(decimals) + suffix;
      return;
    }
    var duration = 1100;
    var startTime = performance.now();
    function tick(now) {
      var progress = Math.min((now - startTime) / duration, 1);
      var eased = 1 - Math.pow(1 - progress, 3);
      var current = target * eased;
      el.textContent = current.toFixed(decimals) + suffix;
      if (progress < 1) {
        requestAnimationFrame(tick);
      } else {
        el.textContent = target.toFixed(decimals) + suffix;
      }
    }
    requestAnimationFrame(tick);
  }

  if (counterEls.length && 'IntersectionObserver' in window) {
    var counterObserver = new IntersectionObserver(function (entries, obs) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.35 });
    counterEls.forEach(function (el) { counterObserver.observe(el); });
  }

  /* ------------------------------------------------------------------------
     FAQ Accordion & Contact Form Feedback
     ------------------------------------------------------------------------ */
  document.querySelectorAll('.faq-question').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var item = btn.closest('.faq-item');
      if (item) item.classList.toggle('is-open');
    });
  });

  var contactForm = document.getElementById('dispatch-contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var status = document.getElementById('contact-status');
      if (status) {
        status.textContent = 'Dispatch request received. Our Commerce, CA sales team will respond within 2 business hours.';
        status.style.display = 'block';
      }
      contactForm.reset();
    });
  }
})();
