/* ==========================================================================
   TYPHON StoneKrusher K1 Mobile Crusher — Core Interactivity & Ecwid Bridge
   ========================================================================== */

(function () {
  'use strict';

  /* ------------------------------------------------------------------------
     1. Ecwid Live Store Bridge (Clean URLs + Queued openPage)
     ------------------------------------------------------------------------ */
  var ecwidQueue = [];
  var ecwidReady = false;

  function flushEcwidQueue() {
    ecwidReady = true;
    while (ecwidQueue.length > 0) {
      var task = ecwidQueue.shift();
      try {
        task();
      } catch (e) {
        // Ignore transient Ecwid init errors
      }
    }
  }

  function whenEcwidReady(fn) {
    if (ecwidReady && window.Ecwid && typeof window.Ecwid.openPage === 'function') {
      fn();
      return;
    }
    ecwidQueue.push(fn);
    bindEcwidListener();
  }

  var listenerBound = false;
  function bindEcwidListener() {
    if (listenerBound) return;
    if (window.Ecwid && window.Ecwid.OnAPILoaded && typeof window.Ecwid.OnAPILoaded.add === 'function') {
      listenerBound = true;
      window.Ecwid.OnAPILoaded.add(flushEcwidQueue);
    } else {
      var tries = 0;
      var poll = setInterval(function () {
        tries += 1;
        if (window.Ecwid && window.Ecwid.OnAPILoaded && typeof window.Ecwid.OnAPILoaded.add === 'function') {
          clearInterval(poll);
          if (!listenerBound) {
            listenerBound = true;
            window.Ecwid.OnAPILoaded.add(flushEcwidQueue);
          }
        } else if (tries > 120) {
          clearInterval(poll);
        }
      }, 150);
    }
  }

  function scrollToStore() {
    var storeEl = document.getElementById('ecwid-store');
    if (storeEl) {
      storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      return true;
    }
    return false;
  }

  window.openEcwidProduct = function (productId) {
    var idNum = Number(productId);
    if (!idNum) return;
    if (scrollToStore()) {
      whenEcwidReady(function () {
        window.Ecwid.openPage('product', { id: idNum });
      });
    } else {
      window.location.href = 'shop.html?product=' + encodeURIComponent(idNum);
    }
  };

  window.searchEcwidStore = function (query) {
    var q = (query || '').trim();
    if (scrollToStore()) {
      whenEcwidReady(function () {
        if (q) {
          window.Ecwid.openPage('search', { keywords: q });
        } else {
          window.Ecwid.openPage('category', { id: 0 });
        }
      });
    } else {
      window.location.href = 'shop.html?search=' + encodeURIComponent(q);
    }
  };

  /* ------------------------------------------------------------------------
     2. DOM Ready Initializers
     ------------------------------------------------------------------------ */
  document.addEventListener('DOMContentLoaded', function () {
    // Handle deep-link query params on shop.html or index.html
    var params = new URLSearchParams(window.location.search);
    var pid = params.get('product');
    var sq = params.get('search');
    if (pid && document.getElementById('ecwid-store')) {
      window.openEcwidProduct(pid);
    } else if (sq && document.getElementById('ecwid-store')) {
      var searchInput = document.getElementById('ecwid-search-input');
      if (searchInput) searchInput.value = sq;
      window.searchEcwidStore(sq);
    }

    // Bind product action buttons ([data-ecwid-product])
    document.querySelectorAll('[data-ecwid-product]').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        window.openEcwidProduct(btn.getAttribute('data-ecwid-product'));
      });
    });

    // Bind Search-in-Store form & quick-search chips
    var searchForm = document.getElementById('ecwid-search-form');
    if (searchForm) {
      searchForm.addEventListener('submit', function (e) {
        e.preventDefault();
        var input = document.getElementById('ecwid-search-input');
        window.searchEcwidStore(input ? input.value : '');
      });
    }

    document.querySelectorAll('[data-ecwid-search]').forEach(function (chip) {
      chip.addEventListener('click', function () {
        var kw = chip.getAttribute('data-ecwid-search') || '';
        var input = document.getElementById('ecwid-search-input');
        if (input) input.value = kw;
        window.searchEcwidStore(kw);
      });
    });

    // Sticky Glass Pill Header shrink-on-scroll
    var header = document.querySelector('.site-header');
    if (header) {
      var onScroll = function () {
        if (window.scrollY > 28) {
          header.classList.add('is-scrolled');
        } else {
          header.classList.remove('is-scrolled');
        }
      };
      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();
    }

    // Mobile Navigation Drawer
    var drawer = document.getElementById('mobile-drawer');
    var openBtn = document.getElementById('menu-open-btn');
    var closeBtn = document.getElementById('menu-close-btn');
    if (drawer && openBtn && closeBtn) {
      openBtn.addEventListener('click', function () {
        drawer.classList.add('is-open');
      });
      closeBtn.addEventListener('click', function () {
        drawer.classList.remove('is-open');
      });
      drawer.addEventListener('click', function (e) {
        if (e.target === drawer) drawer.classList.remove('is-open');
      });
    }

    // Product Card Thumbnail Switcher
    document.querySelectorAll('.product-card').forEach(function (card) {
      var mainImg = card.querySelector('.product-main-img');
      var thumbs = card.querySelectorAll('.product-thumb');
      if (!mainImg || !thumbs.length) return;
      thumbs.forEach(function (thumb) {
        thumb.addEventListener('click', function () {
          var src = thumb.getAttribute('data-src');
          if (src) mainImg.src = src;
          thumbs.forEach(function (t) { t.classList.remove('is-active'); });
          thumb.classList.add('is-active');
        });
      });
    });

    // Hero Full-Bleed Motion Banner Slide Crossfade
    var heroSlides = document.querySelectorAll('.hero-slide');
    var reelDots = document.querySelectorAll('.reel-dot');
    if (heroSlides.length > 1) {
      var currentSlide = 0;
      var prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      var setSlide = function (idx) {
        currentSlide = idx % heroSlides.length;
        heroSlides.forEach(function (s, i) {
          s.classList.toggle('is-active', i === currentSlide);
        });
        reelDots.forEach(function (d, i) {
          d.classList.toggle('is-active', i === currentSlide);
        });
      };
      reelDots.forEach(function (dot, idx) {
        dot.addEventListener('click', function () {
          setSlide(idx);
        });
      });
      if (!prefersReduced) {
        setInterval(function () {
          setSlide(currentSlide + 1);
        }, 6500);
      }
    }

    // IntersectionObserver Scroll-Reveal ([data-reveal])
    var revealEls = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window && revealEls.length) {
      var revealObs = new IntersectionObserver(function (entries, observer) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-revealed');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

      revealEls.forEach(function (el) {
        revealObs.observe(el);
      });
    } else {
      revealEls.forEach(function (el) {
        el.classList.add('is-revealed');
      });
    }

    // Animated Numeric Spec Counters ([data-count])
    var counterEls = document.querySelectorAll('[data-count]');
    if ('IntersectionObserver' in window && counterEls.length) {
      var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      var countObs = new IntersectionObserver(function (entries, observer) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          var el = entry.target;
          var target = parseFloat(el.getAttribute('data-count'));
          var decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
          if (reducedMotion || isNaN(target)) {
            el.textContent = target.toFixed(decimals);
            observer.unobserve(el);
            return;
          }
          var duration = 1200;
          var start = performance.now();
          var tick = function (now) {
            var progress = Math.min((now - start) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = (target * eased).toFixed(decimals);
            if (progress < 1) {
              requestAnimationFrame(tick);
            } else {
              el.textContent = target.toFixed(decimals);
            }
          };
          requestAnimationFrame(tick);
          observer.unobserve(el);
        });
      }, { threshold: 0.35 });

      counterEls.forEach(function (el) {
        countObs.observe(el);
      });
    }

    // FAQ Accordion
    document.querySelectorAll('.faq-trigger').forEach(function (trigger) {
      trigger.addEventListener('click', function () {
        var item = trigger.closest('.faq-item');
        var panel = item.querySelector('.faq-panel');
        var isOpen = item.classList.contains('is-open');
        item.classList.toggle('is-open', !isOpen);
        trigger.setAttribute('aria-expanded', String(!isOpen));
        panel.style.maxHeight = !isOpen ? panel.scrollHeight + 'px' : '0px';
      });
    });

    // Contact / Freight Quote Form Handler
    var quoteForm = document.getElementById('freight-quote-form');
    if (quoteForm) {
      quoteForm.addEventListener('submit', function (e) {
        e.preventDefault();
        var status = document.getElementById('form-status');
        if (status) {
          status.classList.add('is-visible');
        }
        quoteForm.reset();
      });
    }
  });
})();
