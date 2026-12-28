/* ==========================================================================
   TYPHON StoneKrusher K1 Mobile Crusher — Showroom Interactions & Ecwid Bridge
   ========================================================================== */

(function () {
  'use strict';

  // --- Ecwid Live Store Queue & Direct Navigation ---
  var pendingEcwidAction = null;

  function runEcwidAction(fn) {
    if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
      try {
        fn();
        return;
      } catch (e) {
        // Fallback to OnAPILoaded queue
      }
    }
    pendingEcwidAction = fn;
    if (window.Ecwid && window.Ecwid.OnAPILoaded && typeof window.Ecwid.OnAPILoaded.add === 'function') {
      window.Ecwid.OnAPILoaded.add(function () {
        if (pendingEcwidAction) {
          var task = pendingEcwidAction;
          pendingEcwidAction = null;
          task();
        }
      });
    } else {
      window._ecwidQueue = window._ecwidQueue || [];
      window._ecwidQueue.push(fn);
    }
  }

  function flushEcwidQueue() {
    if (window.Ecwid && window.Ecwid.OnAPILoaded && typeof window.Ecwid.OnAPILoaded.add === 'function') {
      window.Ecwid.OnAPILoaded.add(function () {
        if (pendingEcwidAction) {
          var task = pendingEcwidAction;
          pendingEcwidAction = null;
          task();
        }
        if (Array.isArray(window._ecwidQueue)) {
          while (window._ecwidQueue.length) {
            var queued = window._ecwidQueue.shift();
            if (typeof queued === 'function') queued();
          }
        }
      });
    } else {
      setTimeout(flushEcwidQueue, 250);
    }
  }

  window.openEcwidProduct = function (productId) {
    var idNum = Number(productId);
    var storeEl = document.getElementById('ecwid-store');
    if (storeEl) {
      storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      runEcwidAction(function () {
        window.Ecwid.openPage('product', { id: idNum });
      });
    } else {
      window.location.href = 'shop.html?product=' + encodeURIComponent(idNum);
    }
  };

  window.searchEcwidStore = function (keywords) {
    var query = (keywords || '').trim();
    var storeEl = document.getElementById('ecwid-store');
    if (storeEl) {
      storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      runEcwidAction(function () {
        window.Ecwid.openPage('search', { keywords: query });
      });
    } else {
      window.location.href = 'shop.html?search=' + encodeURIComponent(query);
    }
  };

  // --- Exact Live Catalog Data for Hero Interactive Stage ---
  var STAGE_MODELS = {
    'TYPH-K1': {
      sku: 'TYPH-K1',
      id: 865508276,
      name: 'TYPHON STONEKRUSHER K1',
      subtitle: 'Compact Towable Rock Crusher · Konstructz Series',
      price: '$8,699',
      pillTop: '1 TON · HONDA GX390',
      pillBottom: 'TOWABLE JAW CRUSHER',
      photos: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865508276/6502163238.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865508276/6502163220.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865508276/6502195002.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865508276/6502161246.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865508276/6502163214.jpg'
      ]
    },
    'TYPH-K2': {
      sku: 'TYPH-K2',
      id: 865478525,
      name: 'TYPHON STONEKRUSHER K2',
      subtitle: 'Tracked Jaw Crusher · 22.1 HP Honda GX690',
      price: '$10,999',
      pillTop: '22.1 HP · HONDA GX690',
      pillBottom: 'TRACKED ROCK & CONCRETE',
      photos: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865478525/6557826535.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865478525/6557818720.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865478525/6557823881.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865478525/6557819944.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865478525/6557823893.jpg'
      ]
    },
    'TYPH-K3': {
      sku: 'TYPH-K3',
      id: 865511272,
      name: 'TYPHON STONEKRUSHER K3',
      subtitle: 'Self-Propelled Tracked Jaw Crusher · 5–10 TPH',
      price: '$25,159.82',
      pillTop: '24.8 HP · KUBOTA D1105',
      pillBottom: '5–10 TPH · SELF-PROPELLED',
      photos: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865511272/6259240736.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865511272/6259256173.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865511272/6259240718.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865511272/6259249428.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865511272/6259240724.jpg'
      ]
    }
  };

  document.addEventListener('DOMContentLoaded', function () {
    // 1. Sticky Header Shrink & Mobile Nav Toggle
    var header = document.querySelector('.site-header');
    if (header) {
      var onScroll = function () {
        if (window.scrollY > 28) {
          header.classList.add('is-scrolled');
        } else {
          header.classList.remove('is-scrolled');
        }
      };
      onScroll();
      window.addEventListener('scroll', onScroll, { passive: true });

      var menuBtn = header.querySelector('.mobile-menu-btn');
      if (menuBtn) {
        menuBtn.addEventListener('click', function () {
          var isOpen = header.classList.toggle('nav-open');
          menuBtn.setAttribute('aria-expanded', String(isOpen));
        });
      }
    }

    // 2. Header SKU Search Form & Store Search-in-Script Form
    document.querySelectorAll('[data-ecwid-search-form]').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var input = form.querySelector('input');
        if (input) window.searchEcwidStore(input.value);
      });
    });

    document.querySelectorAll('[data-ecwid-chip]').forEach(function (chip) {
      chip.addEventListener('click', function () {
        var q = chip.getAttribute('data-ecwid-chip');
        var storeInput = document.getElementById('store-search-input');
        if (storeInput) storeInput.value = q;
        window.searchEcwidStore(q);
      });
    });

    document.querySelectorAll('[data-ecwid-product]').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        var pid = btn.getAttribute('data-ecwid-product');
        if (pid) window.openEcwidProduct(pid);
      });
    });

    // 3. Interactive Hero Spotlight Stage
    var stageImg = document.getElementById('hero-stage-img');
    var stageThumbs = document.getElementById('hero-stage-thumbs');
    var stagePrice = document.getElementById('hero-stage-price');
    var stageSku = document.getElementById('hero-stage-sku');
    var stagePillTop = document.getElementById('hero-pill-top');
    var stagePillBottom = document.getElementById('hero-pill-bottom');
    var stageBuyBtn = document.getElementById('hero-buy-btn');
    var stageSeeBtn = document.getElementById('hero-see-btn');

    function renderHeroModel(skuKey) {
      var model = STAGE_MODELS[skuKey];
      if (!model || !stageImg || !stageThumbs) return;
      stageImg.style.opacity = '0.25';
      setTimeout(function () {
        stageImg.src = model.photos[0];
        stageImg.alt = model.name + ' — ' + model.subtitle;
        stageImg.style.opacity = '1';
      }, 140);

      if (stagePrice) stagePrice.textContent = model.price;
      if (stageSku) stageSku.textContent = 'SKU: ' + model.sku;
      if (stagePillTop) stagePillTop.textContent = model.pillTop;
      if (stagePillBottom) stagePillBottom.textContent = model.pillBottom;
      if (stageBuyBtn) stageBuyBtn.setAttribute('data-ecwid-product', String(model.id));
      if (stageSeeBtn) stageSeeBtn.setAttribute('data-ecwid-product', String(model.id));

      stageThumbs.innerHTML = '';
      model.photos.forEach(function (url, idx) {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'stage-thumb' + (idx === 0 ? ' active' : '');
        btn.setAttribute('aria-label', model.name + ' view ' + (idx + 1));
        btn.innerHTML = '<img src="' + url + '" alt="' + model.name + ' angle ' + (idx + 1) + '" loading="lazy">';
        btn.addEventListener('click', function () {
          stageImg.src = url;
          stageThumbs.querySelectorAll('.stage-thumb').forEach(function (el) {
            el.classList.remove('active');
          });
          btn.classList.add('active');
        });
        stageThumbs.appendChild(btn);
      });
    }

    document.querySelectorAll('[data-stage-model]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.querySelectorAll('[data-stage-model]').forEach(function (b) {
          b.classList.remove('active');
        });
        btn.classList.add('active');
        renderHeroModel(btn.getAttribute('data-stage-model'));
      });
    });

    if (stageImg && stageThumbs) {
      renderHeroModel('TYPH-K1');
    }

    // 4. Per-Card 5-Photo Gallery Switcher
    document.querySelectorAll('.product-card').forEach(function (card) {
      var mainImg = card.querySelector('.product-stage img');
      var thumbs = card.querySelectorAll('.product-thumb-btn');
      if (!mainImg || !thumbs.length) return;
      thumbs.forEach(function (thumb) {
        thumb.addEventListener('click', function () {
          var nextSrc = thumb.getAttribute('data-src');
          if (nextSrc) mainImg.src = nextSrc;
          thumbs.forEach(function (t) { t.classList.remove('active'); });
          thumb.classList.add('active');
        });
      });
    });

    // 5. 60fps IntersectionObserver Scroll-Reveal
    var revealEls = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window && revealEls.length) {
      var revealObs = new IntersectionObserver(function (entries, observer) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
      revealEls.forEach(function (el) { revealObs.observe(el); });
    } else {
      revealEls.forEach(function (el) { el.classList.add('is-visible'); });
    }

    // 6. Animated Numeric Spec Counters
    var counterEls = document.querySelectorAll('[data-counter]');
    if ('IntersectionObserver' in window && counterEls.length) {
      var counterObs = new IntersectionObserver(function (entries, observer) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          var el = entry.target;
          var target = parseFloat(el.getAttribute('data-counter') || '0');
          var decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
          var duration = 1100;
          var start = performance.now();
          function tick(now) {
            var p = Math.min((now - start) / duration, 1);
            var eased = 1 - Math.pow(1 - p, 3);
            var val = target * eased;
            el.textContent = decimals > 0 ? val.toFixed(decimals) : Math.round(val).toLocaleString();
            if (p < 1) requestAnimationFrame(tick);
          }
          requestAnimationFrame(tick);
          observer.unobserve(el);
        });
      }, { threshold: 0.35 });
      counterEls.forEach(function (el) { counterObs.observe(el); });
    }

    // 7. FAQ Accordion
    document.querySelectorAll('.faq-trigger').forEach(function (trigger) {
      trigger.addEventListener('click', function () {
        var item = trigger.closest('.faq-item');
        if (!item) return;
        var willOpen = !item.classList.contains('open');
        item.classList.toggle('open', willOpen);
        trigger.setAttribute('aria-expanded', String(willOpen));
      });
    });

    // 8. Contact Form Feedback
    var contactForm = document.getElementById('quote-form');
    if (contactForm) {
      contactForm.addEventListener('submit', function (e) {
        e.preventDefault();
        var status = document.getElementById('quote-status');
        if (status) {
          status.textContent = 'Request received. Our Commerce, CA sales & freight team will contact you shortly, or call +1 (213) 214-2203 for immediate dispatch.';
          status.style.display = 'block';
        }
        contactForm.reset();
      });
    }

    // 9. Handle Incoming ?product= or ?search= Query Params on Store Pages
    if (document.getElementById('ecwid-store')) {
      flushEcwidQueue();
      var params = new URLSearchParams(window.location.search);
      var qProduct = params.get('product');
      var qSearch = params.get('search');
      if (qProduct) {
        runEcwidAction(function () {
          window.Ecwid.openPage('product', { id: Number(qProduct) });
        });
      } else if (qSearch) {
        var storeInput = document.getElementById('store-search-input');
        if (storeInput) storeInput.value = qSearch;
        runEcwidAction(function () {
          window.Ecwid.openPage('search', { keywords: qSearch });
        });
      }
    }
  });
})();
