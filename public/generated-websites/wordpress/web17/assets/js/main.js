/* ==========================================================================
   TYPHON KUVUO 4.0 Mini Excavator Hub — Interactive Motion & Ecwid Controller
   ========================================================================== */

(function () {
  'use strict';

  /* ---------- 1. Ecwid Queue & Direct Product / Search Navigation ---------- */
  function runWithEcwid(callback) {
    if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
      callback();
      return;
    }
    window.ec = window.ec || {};
    if (window.Ecwid && window.Ecwid.OnAPILoaded) {
      window.Ecwid.OnAPILoaded.add(callback);
    } else {
      var attempts = 0;
      var poll = setInterval(function () {
        attempts++;
        if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
          clearInterval(poll);
          callback();
        } else if (attempts > 60) {
          clearInterval(poll);
        }
      }, 200);
    }
  }

  window.openEcwidProduct = function (productId) {
    var storeEl = document.getElementById('ecwid-store');
    if (storeEl) {
      storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      runWithEcwid(function () {
        window.Ecwid.openPage('product', { id: Number(productId) });
      });
    } else {
      window.location.href = 'shop.html?product=' + encodeURIComponent(productId) + '#ecwid-store';
    }
  };

  window.searchEcwidStore = function (query) {
    var q = (query || '').trim();
    var storeEl = document.getElementById('ecwid-store');
    if (storeEl) {
      storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      runWithEcwid(function () {
        window.Ecwid.openPage('search', { keywords: q });
      });
    } else {
      window.location.href = 'shop.html?search=' + encodeURIComponent(q) + '#ecwid-store';
    }
  };

  /* Handle incoming ?product= or ?search= query params on pages with #ecwid-store */
  document.addEventListener('DOMContentLoaded', function () {
    var params = new URLSearchParams(window.location.search);
    var pid = params.get('product');
    var q = params.get('search');
    if (document.getElementById('ecwid-store')) {
      if (pid) {
        runWithEcwid(function () {
          window.Ecwid.openPage('product', { id: Number(pid) });
        });
      } else if (q) {
        var input = document.getElementById('ecwid-search-input');
        if (input) input.value = q;
        runWithEcwid(function () {
          window.Ecwid.openPage('search', { keywords: q });
        });
      }
    }

    /* Bind search form and quick chips */
    var searchForm = document.getElementById('ecwid-search-form');
    if (searchForm) {
      searchForm.addEventListener('submit', function (e) {
        e.preventDefault();
        var input = document.getElementById('ecwid-search-input');
        window.searchEcwidStore(input ? input.value : '');
      });
    }

    document.querySelectorAll('[data-ecwid-chip]').forEach(function (chip) {
      chip.addEventListener('click', function () {
        var term = chip.getAttribute('data-ecwid-chip');
        var input = document.getElementById('ecwid-search-input');
        if (input) input.value = term;
        window.searchEcwidStore(term);
      });
    });

    /* Bind product cards Buy Now / See More buttons */
    document.querySelectorAll('[data-ecwid-product]').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        var id = btn.getAttribute('data-ecwid-product');
        if (id) window.openEcwidProduct(id);
      });
    });

    /* ---------- 2. Sticky Glass Pill Header Shrink-on-Scroll ---------- */
    var header = document.querySelector('.site-header');
    if (header) {
      var onScroll = function () {
        if (window.scrollY > 36) {
          header.classList.add('is-scrolled');
        } else {
          header.classList.remove('is-scrolled');
        }
      };
      onScroll();
      window.addEventListener('scroll', onScroll, { passive: true });
    }

    /* Mobile drawer toggle */
    var mobileBtn = document.getElementById('mobile-menu-toggle');
    var mobileDrawer = document.getElementById('mobile-drawer');
    if (mobileBtn && mobileDrawer) {
      mobileBtn.addEventListener('click', function () {
        var open = mobileDrawer.classList.toggle('is-open');
        mobileBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    }

    /* ---------- 3. Product Card Gallery Thumbnail Switcher ---------- */
    document.querySelectorAll('.product-card').forEach(function (card) {
      var mainImg = card.querySelector('.product-stage img');
      var thumbs = card.querySelectorAll('.product-thumb');
      thumbs.forEach(function (thumb) {
        thumb.addEventListener('click', function () {
          var src = thumb.getAttribute('data-src');
          if (mainImg && src) {
            mainImg.src = src;
            thumbs.forEach(function (t) { t.classList.remove('active'); });
            thumb.classList.add('active');
          }
        });
      });
    });

    /* ---------- 4. Category Filter Chips (Machines vs Attachments) ---------- */
    var filterBtns = document.querySelectorAll('[data-filter]');
    var cards = document.querySelectorAll('.product-card[data-category]');
    filterBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var cat = btn.getAttribute('data-filter');
        filterBtns.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        cards.forEach(function (card) {
          if (cat === 'all' || card.getAttribute('data-category') === cat) {
            card.style.display = 'flex';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });

    /* ---------- 5. FAQ Accordion ---------- */
    document.querySelectorAll('.faq-q').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var item = btn.closest('.faq-item');
        var panel = item.querySelector('.faq-a');
        var isOpen = item.classList.toggle('open');
        btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        panel.style.maxHeight = isOpen ? panel.scrollHeight + 'px' : '0px';
      });
    });

    /* ---------- 6. IntersectionObserver Scroll-Reveal ([data-reveal]) ---------- */
    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var revealEls = document.querySelectorAll('[data-reveal]');
    if (reducedMotion || !('IntersectionObserver' in window)) {
      revealEls.forEach(function (el) { el.classList.add('is-visible'); });
    } else {
      var revealObs = new IntersectionObserver(function (entries, observer) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
      revealEls.forEach(function (el) { revealObs.observe(el); });
    }

    /* ---------- 7. Animated Numeric Spec Counters ([data-counter]) ---------- */
    var counterEls = document.querySelectorAll('[data-counter]');
    if (counterEls.length) {
      var animateCounter = function (el) {
        var target = parseFloat(el.getAttribute('data-counter'));
        var suffix = el.getAttribute('data-suffix') || '';
        var decimals = (el.getAttribute('data-counter').split('.')[1] || '').length;
        if (reducedMotion) {
          el.textContent = target.toLocaleString(undefined, { minimumFractionDigits: decimals, maximumFractionDigits: decimals }) + suffix;
          return;
        }
        var duration = 1200;
        var start = performance.now();
        var step = function (now) {
          var progress = Math.min((now - start) / duration, 1);
          var eased = 1 - Math.pow(1 - progress, 3);
          var current = target * eased;
          el.textContent = current.toLocaleString(undefined, { minimumFractionDigits: decimals, maximumFractionDigits: decimals }) + suffix;
          if (progress < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
      };

      if ('IntersectionObserver' in window) {
        var countObs = new IntersectionObserver(function (entries, observer) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              animateCounter(entry.target);
              observer.unobserve(entry.target);
            }
          });
        }, { threshold: 0.35 });
        counterEls.forEach(function (el) { countObs.observe(el); });
      } else {
        counterEls.forEach(animateCounter);
      }
    }

    /* ---------- 8. Contact / Freight Quote Form Handler ---------- */
    var quoteForm = document.getElementById('freight-quote-form');
    if (quoteForm) {
      quoteForm.addEventListener('submit', function (e) {
        e.preventDefault();
        var msg = document.getElementById('quote-form-status');
        if (msg) {
          msg.style.display = 'block';
          msg.textContent = 'Thank you. Our Commerce, CA sales & freight desk has received your request and will respond promptly. For immediate dispatch, call +1 (213) 214-2203.';
        }
        quoteForm.reset();
      });
    }
  });
})();
