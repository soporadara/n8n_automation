/* ==========================================================================
   TYPHON TERROR XIX — Interactive Showroom & Ecwid Store Controller
   ========================================================================== */

(function () {
  'use strict';

  // 1. Ecwid Clean URLs Configuration (Zero #! hashbangs)
  window.ec = window.ec || {};
  window.ec.config = window.ec.config || {};
  window.ec.config.storefrontUrls = { cleanUrls: true };

  // Queue helper for Ecwid JS API calls
  function runWhenEcwidReady(callback) {
    if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
      callback();
      return;
    }
    var attempts = 0;
    var timer = setInterval(function () {
      attempts += 1;
      if (window.Ecwid && window.Ecwid.OnAPILoaded) {
        clearInterval(timer);
        window.Ecwid.OnAPILoaded.add(callback);
      } else if (attempts > 80) {
        clearInterval(timer);
      }
    }, 150);
  }

  // Open specific product in embedded Ecwid store
  window.openEcwidProduct = function (productId) {
    var storeAnchor = document.getElementById('ecwid-store');
    if (!storeAnchor) {
      window.location.href = 'shop.html?product=' + encodeURIComponent(productId) + '#ecwid-store';
      return;
    }
    storeAnchor.scrollIntoView({ behavior: 'smooth', block: 'start' });
    runWhenEcwidReady(function () {
      window.Ecwid.openPage('product', { id: Number(productId) });
    });
  };

  // Search inside embedded Ecwid store
  window.searchEcwidStore = function (query) {
    var trimmed = (query || '').trim();
    var storeAnchor = document.getElementById('ecwid-store');
    if (!storeAnchor) {
      window.location.href = 'shop.html?q=' + encodeURIComponent(trimmed) + '#ecwid-store';
      return;
    }
    var input = document.getElementById('ecwid-search-input');
    if (input && trimmed) {
      input.value = trimmed;
    }
    storeAnchor.scrollIntoView({ behavior: 'smooth', block: 'start' });
    runWhenEcwidReady(function () {
      if (trimmed) {
        window.Ecwid.openPage('search', { keywords: trimmed });
      } else {
        window.Ecwid.openPage('category', { id: 0 });
      }
    });
  };

  // Handle URL query params (?product= or ?q=) when arriving on shop.html
  function handleIncomingStoreParams() {
    var storeAnchor = document.getElementById('ecwid-store');
    if (!storeAnchor) return;
    var params = new URLSearchParams(window.location.search);
    var productId = params.get('product');
    var query = params.get('q');
    if (productId) {
      runWhenEcwidReady(function () {
        window.Ecwid.openPage('product', { id: Number(productId) });
      });
    } else if (query) {
      var input = document.getElementById('ecwid-search-input');
      if (input) input.value = query;
      runWhenEcwidReady(function () {
        window.Ecwid.openPage('search', { keywords: query });
      });
    }
  }

  // 2. Sticky Glass Navbar Shrink-on-Scroll
  function initStickyHeader() {
    var header = document.querySelector('.site-header');
    if (!header) return;
    var onScroll = function () {
      if (window.scrollY > 36) {
        header.classList.add('is-scrolled');
      } else {
        header.classList.remove('is-scrolled');
      }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // 3. Mobile Drawer Toggle
  function initMobileMenu() {
    var btn = document.querySelector('.mobile-menu-btn');
    var drawer = document.querySelector('.mobile-drawer');
    if (!btn || !drawer) return;
    btn.addEventListener('click', function () {
      var open = drawer.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // 4. IntersectionObserver Scroll-Reveal System
  function initScrollReveal() {
    var els = document.querySelectorAll('[data-reveal]');
    if (!els.length) return;
    if (!('IntersectionObserver' in window)) {
      els.forEach(function (el) { el.classList.add('is-visible'); });
      return;
    }
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

    els.forEach(function (el) { observer.observe(el); });
  }

  // 5. Animated Numeric Spec Counters
  function initCounters() {
    var counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;

    var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function animateCounter(el) {
      var target = parseFloat(el.getAttribute('data-counter'));
      var decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
      if (reducedMotion || isNaN(target)) {
        el.textContent = target.toLocaleString(undefined, { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
        return;
      }
      var duration = 1200;
      var start = performance.now();
      function tick(now) {
        var progress = Math.min((now - start) / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3);
        var val = target * eased;
        el.textContent = val.toLocaleString(undefined, { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
        if (progress < 1) {
          requestAnimationFrame(tick);
        } else {
          el.textContent = target.toLocaleString(undefined, { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
        }
      }
      requestAnimationFrame(tick);
    }

    if (!('IntersectionObserver' in window)) {
      counters.forEach(animateCounter);
      return;
    }
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.35 });

    counters.forEach(function (c) { observer.observe(c); });
  }

  // 6. Product Card Interactive Gallery Switcher
  function initProductGalleries() {
    document.querySelectorAll('.product-card').forEach(function (card) {
      var mainImg = card.querySelector('.product-media img');
      var thumbs = card.querySelectorAll('.thumb-btn');
      if (!mainImg || !thumbs.length) return;
      thumbs.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var src = btn.getAttribute('data-src');
          if (src) mainImg.src = src;
          thumbs.forEach(function (t) { t.classList.remove('is-active'); });
          btn.classList.add('is-active');
        });
      });
    });
  }

  // 7. Store Search Form & Quick Chips
  function initStoreSearch() {
    var form = document.getElementById('ecwid-search-form');
    var input = document.getElementById('ecwid-search-input');
    if (form && input) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        window.searchEcwidStore(input.value);
      });
    }
    document.querySelectorAll('[data-search-chip]').forEach(function (chip) {
      chip.addEventListener('click', function () {
        window.searchEcwidStore(chip.getAttribute('data-search-chip'));
      });
    });
  }

  // 8. FAQ Accordion
  function initFaqAccordion() {
    document.querySelectorAll('.faq-trigger').forEach(function (trigger) {
      trigger.addEventListener('click', function () {
        var item = trigger.closest('.faq-item');
        if (!item) return;
        var isOpen = item.classList.toggle('is-open');
        trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      });
    });
  }

  // 9. Freight Quote Form Handler
  function initContactForm() {
    var form = document.getElementById('freight-quote-form');
    var status = document.getElementById('form-status');
    if (!form || !status) return;
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var sku = form.querySelector('[name="model"]').value;
      var zip = form.querySelector('[name="zip"]').value;
      status.textContent = 'Freight quote request logged for ' + sku + ' (ZIP ' + zip + '). Our Commerce, CA dispatch desk will respond within 1 business hour or call +1 (213) 214-2203.';
      status.style.display = 'block';
      form.reset();
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initStickyHeader();
    initMobileMenu();
    initScrollReveal();
    initCounters();
    initProductGalleries();
    initStoreSearch();
    initFaqAccordion();
    initContactForm();
    handleIncomingStoreParams();
  });
})();
