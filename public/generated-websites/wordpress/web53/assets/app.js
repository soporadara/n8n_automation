/* TYPHON Road Roller Compactor USA — Interactive Runtime */
(function () {
  'use strict';

  var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // 1. Transparent-to-Solid Sticky Navbar on Scroll
  var header = document.querySelector('.site-header');
  if (header && !header.classList.contains('is-solid')) {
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

  // 2. Mobile Navigation Toggle
  var mobileBtn = document.querySelector('.mobile-toggle');
  var navLinks = document.querySelector('.nav-links');
  if (mobileBtn && navLinks) {
    mobileBtn.addEventListener('click', function () {
      var expanded = navLinks.classList.toggle('is-open');
      mobileBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
    });
  }

  // 3. IntersectionObserver Scroll-Reveal System ([data-reveal])
  var revealEls = document.querySelectorAll('[data-reveal]');
  if (revealEls.length) {
    if (prefersReduced || !('IntersectionObserver' in window)) {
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
  }

  // 4. Animated Numeric Spec Counters
  var counterEls = document.querySelectorAll('[data-counter]');
  if (counterEls.length) {
    var animateCounter = function (el) {
      var target = parseFloat(el.getAttribute('data-counter'));
      var decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
      var prefix = el.getAttribute('data-prefix') || '';
      var suffix = el.getAttribute('data-suffix') || '';

      if (prefersReduced) {
        el.textContent = prefix + target.toFixed(decimals) + suffix;
        return;
      }

      var duration = 1200;
      var start = performance.now();
      var step = function (now) {
        var progress = Math.min((now - start) / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3);
        var current = target * eased;
        el.textContent = prefix + current.toFixed(decimals) + suffix;
        if (progress < 1) {
          requestAnimationFrame(step);
        } else {
          el.textContent = prefix + target.toFixed(decimals) + suffix;
        }
      };
      requestAnimationFrame(step);
    };

    if ('IntersectionObserver' in window && !prefersReduced) {
      var countObs = new IntersectionObserver(function (entries, observer) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.25 });
      counterEls.forEach(function (el) { countObs.observe(el); });
    } else {
      counterEls.forEach(animateCounter);
    }
  }

  // 5. Category Filter Pills on Catalog Grid
  var filterBtns = document.querySelectorAll('.filter-pill');
  var cards = document.querySelectorAll('.product-card');
  if (filterBtns.length && cards.length) {
    filterBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var filter = btn.getAttribute('data-filter');
        filterBtns.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');

        cards.forEach(function (card) {
          var cat = card.getAttribute('data-category');
          if (filter === 'all' || cat === filter) {
            card.classList.remove('is-hidden');
          } else {
            card.classList.add('is-hidden');
          }
        });
      });
    });
  }

  // 6. Product Card Gallery Thumbnail Switcher
  var thumbStrips = document.querySelectorAll('.thumb-strip');
  thumbStrips.forEach(function (strip) {
    var card = strip.closest('.product-card');
    var mainImg = card ? card.querySelector('img.main-img') : null;
    if (!mainImg) return;

    var btns = strip.querySelectorAll('.thumb-btn');
    btns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var src = btn.getAttribute('data-src');
        if (src) {
          mainImg.src = src;
          btns.forEach(function (b) { b.classList.remove('active'); });
          btn.classList.add('active');
        }
      });
    });
  });

  // 7. FAQ Accordion
  var faqButtons = document.querySelectorAll('.faq-q');
  faqButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var item = btn.closest('.faq-item');
      var answer = item.querySelector('.faq-a');
      var isOpen = item.classList.toggle('open');
      btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      if (isOpen) {
        answer.style.maxHeight = answer.scrollHeight + 'px';
      } else {
        answer.style.maxHeight = '0px';
      }
    });
  });

  // 8. Fleet Quote & Footer Forms (Client-Side Confirmation)
  var forms = document.querySelectorAll('[data-async-form]');
  forms.forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var status = form.querySelector('.form-status');
      if (status) {
        status.textContent = 'Request received. Commerce, CA dispatch will reply within 1 business hour.';
      }
      form.reset();
    });
  });
})();
