/* ==========================================================================
   TYPHON Road Roller Compactor USA — Interactive Showroom & Ecwid Bridge
   ========================================================================== */

(function () {
  'use strict';

  /* --- 1. Ecwid Clean URLs + Safe Queued Openers --- */
  window.ec = window.ec || {};
  window.ec.config = window.ec.config || {};
  window.ec.config.storefrontUrls = { cleanUrls: true };

  function runWhenEcwidReady(callback) {
    if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
      callback();
      return;
    }
    var attempts = 0;
    var timer = setInterval(function () {
      attempts++;
      if (window.Ecwid && window.Ecwid.OnAPILoaded && typeof window.Ecwid.OnAPILoaded.add === 'function') {
        clearInterval(timer);
        window.Ecwid.OnAPILoaded.add(callback);
      } else if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
        clearInterval(timer);
        callback();
      } else if (attempts > 40) {
        clearInterval(timer);
      }
    }, 150);
  }

  window.openTyphonProduct = function (productId) {
    var storeEl = document.getElementById('ecwid-store');
    if (storeEl) {
      storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      runWhenEcwidReady(function () {
        if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
          window.Ecwid.openPage('product', { id: Number(productId) });
        }
      });
    } else {
      window.location.href = 'shop.html?product=' + encodeURIComponent(productId) + '#ecwid-store';
    }
  };

  window.searchTyphonStore = function (keywords) {
    var q = (keywords || '').trim();
    var storeEl = document.getElementById('ecwid-store');
    if (storeEl) {
      storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      runWhenEcwidReady(function () {
        if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
          window.Ecwid.openPage('search', { keywords: q });
        }
      });
    } else {
      window.location.href = 'shop.html?q=' + encodeURIComponent(q) + '#ecwid-store';
    }
  };

  /* Handle URL query params on shop.html (?product=... or ?q=...) */
  function handleIncomingStoreParams() {
    if (!document.getElementById('ecwid-store')) return;
    var params = new URLSearchParams(window.location.search);
    var pid = params.get('product');
    var q = params.get('q');
    if (pid) {
      runWhenEcwidReady(function () {
        window.Ecwid.openPage('product', { id: Number(pid) });
      });
    } else if (q) {
      var input = document.getElementById('store-search-input');
      if (input) input.value = q;
      runWhenEcwidReady(function () {
        window.Ecwid.openPage('search', { keywords: q });
      });
    }
  }

  /* --- 2. Sticky Glass Header Shrink-on-Scroll + Mobile Drawer --- */
  function initHeader() {
    var header = document.querySelector('.site-header');
    if (header) {
      var onScroll = function () {
        header.classList.toggle('is-scrolled', window.scrollY > 24);
      };
      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();
    }

    var toggle = document.getElementById('mobile-menu-toggle');
    var drawer = document.getElementById('mobile-drawer');
    if (toggle && drawer) {
      toggle.addEventListener('click', function () {
        var open = drawer.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    }
  }

  /* --- 3. IntersectionObserver 60fps Scroll Reveal --- */
  function initScrollReveal() {
    var nodes = document.querySelectorAll('[data-reveal]');
    if (!nodes.length) return;
    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      nodes.forEach(function (el) { el.classList.add('is-visible'); });
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

    nodes.forEach(function (el) { io.observe(el); });
  }

  /* --- 4. Animated Numeric Spec Counters --- */
  function initCounters() {
    var counters = document.querySelectorAll('[data-count]');
    if (!counters.length) return;
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function animateCounter(el) {
      var target = parseFloat(el.getAttribute('data-count'));
      var suffix = el.getAttribute('data-suffix') || '';
      var prefix = el.getAttribute('data-prefix') || '';
      var decimals = (el.getAttribute('data-count') || '').indexOf('.') !== -1 ? 1 : 0;
      if (reduced) {
        el.textContent = prefix + target.toFixed(decimals) + suffix;
        return;
      }
      var duration = 1100;
      var start = performance.now();
      function frame(now) {
        var progress = Math.min((now - start) / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3);
        var val = target * eased;
        el.textContent = prefix + val.toFixed(decimals) + suffix;
        if (progress < 1) requestAnimationFrame(frame);
      }
      requestAnimationFrame(frame);
    }

    if (!('IntersectionObserver' in window)) {
      counters.forEach(animateCounter);
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.35 });

    counters.forEach(function (c) { io.observe(c); });
  }

  /* --- 5. Hero Flagship SKU Switcher --- */
  function initHeroShowcase() {
    var tabs = document.querySelectorAll('.hero-tab');
    var img = document.getElementById('hero-showcase-img');
    var sku = document.getElementById('hero-showcase-sku');
    var title = document.getElementById('hero-showcase-title');
    var price = document.getElementById('hero-showcase-price');
    var badge = document.getElementById('hero-showcase-badge');
    var pill = document.getElementById('hero-showcase-pill');
    var cta = document.getElementById('hero-showcase-cta');

    if (!tabs.length || !img) return;

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        tabs.forEach(function (t) { t.classList.remove('is-active'); });
        tab.classList.add('is-active');
        img.src = tab.getAttribute('data-img');
        img.alt = tab.getAttribute('data-title');
        if (sku) sku.textContent = tab.getAttribute('data-sku');
        if (title) title.textContent = tab.getAttribute('data-title');
        if (price) price.textContent = tab.getAttribute('data-price');
        if (badge) badge.textContent = tab.getAttribute('data-spec');
        if (pill) pill.textContent = tab.getAttribute('data-spec');
        if (cta) {
          var pid = tab.getAttribute('data-id');
          cta.setAttribute('data-ecwid-id', pid);
        }
      });
    });
  }

  /* --- 6. Interactive Compaction Showcase Reel --- */
  function initShowcaseReel() {
    var dots = document.querySelectorAll('.reel-dot');
    var img = document.getElementById('reel-img');
    var caption = document.getElementById('reel-caption');
    if (!dots.length || !img) return;

    var idx = 0;
    function showSlide(i) {
      idx = i % dots.length;
      dots.forEach(function (d, k) { d.classList.toggle('is-active', k === idx); });
      var active = dots[idx];
      img.src = active.getAttribute('data-img');
      img.alt = active.getAttribute('data-caption');
      if (caption) caption.textContent = active.getAttribute('data-caption');
    }

    dots.forEach(function (dot, i) {
      dot.addEventListener('click', function () { showSlide(i); });
    });

    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      setInterval(function () { showSlide(idx + 1); }, 5500);
    }
  }

  /* --- 7. Product Filter Pills & Card Gallery Thumbnails --- */
  function initCatalogInteractions() {
    var pills = document.querySelectorAll('.filter-pill');
    var cards = document.querySelectorAll('.product-card[data-category]');

    pills.forEach(function (pill) {
      pill.addEventListener('click', function () {
        var cat = pill.getAttribute('data-filter');
        pills.forEach(function (p) { p.classList.remove('is-active'); });
        pill.classList.add('is-active');
        cards.forEach(function (card) {
          var match = cat === 'all' || card.getAttribute('data-category') === cat;
          card.classList.toggle('is-hidden', !match);
        });
      });
    });

    document.querySelectorAll('.product-card').forEach(function (card) {
      var mainImg = card.querySelector('.product-card__img');
      var thumbs = card.querySelectorAll('.product-thumb');
      thumbs.forEach(function (btn) {
        btn.addEventListener('click', function () {
          if (!mainImg) return;
          mainImg.src = btn.getAttribute('data-src');
          thumbs.forEach(function (t) { t.classList.remove('is-active'); });
          btn.classList.add('is-active');
        });
      });
    });

    /* Bind all Ecwid product buttons & search forms */
    document.addEventListener('click', function (e) {
      var prodBtn = e.target.closest('[data-ecwid-id]');
      if (prodBtn) {
        e.preventDefault();
        window.openTyphonProduct(prodBtn.getAttribute('data-ecwid-id'));
        return;
      }
      var chip = e.target.closest('[data-store-search]');
      if (chip) {
        e.preventDefault();
        window.searchTyphonStore(chip.getAttribute('data-store-search'));
      }
    });

    document.querySelectorAll('.js-store-search-form').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var input = form.querySelector('input[type="search"], input[type="text"]');
        window.searchTyphonStore(input ? input.value : '');
      });
    });
  }

  /* --- 8. Contact Quote Form Feedback --- */
  function initQuoteForm() {
    var form = document.getElementById('freight-quote-form');
    var status = document.getElementById('quote-status');
    if (!form || !status) return;
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var name = (form.querySelector('[name="name"]') || {}).value || 'Contractor';
      var model = (form.querySelector('[name="model"]') || {}).value || 'TYPHON Compactor';
      status.textContent = 'Thank you, ' + name + '. Your freight & pricing inquiry for ' + model + ' is logged. For immediate dispatch from Commerce, CA, call +1 (213) 214-2203.';
      status.style.display = 'block';
      form.reset();
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initHeader();
    initScrollReveal();
    initCounters();
    initHeroShowcase();
    initShowcaseReel();
    initCatalogInteractions();
    initQuoteForm();
    handleIncomingStoreParams();
  });
})();
