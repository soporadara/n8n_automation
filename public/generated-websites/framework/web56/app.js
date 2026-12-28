/* ==========================================================================
   TYPHON TERROR XVII PRO — Interactive Showroom & Motion Engine
   ========================================================================== */
(function () {
  'use strict';

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // 1. Sticky Glass Navbar Shrink-on-Scroll
  const header = document.querySelector('.site-header');
  if (header) {
    const onScroll = () => {
      if (window.scrollY > 44) {
        header.classList.add('is-scrolled');
      } else {
        header.classList.remove('is-scrolled');
      }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // 2. Mobile Menu & Equipment Dropdown
  const menuBtn = document.getElementById('mobileMenuBtn');
  const navLinks = document.getElementById('primaryNavLinks');
  if (menuBtn && navLinks) {
    menuBtn.addEventListener('click', () => {
      const open = navLinks.classList.toggle('is-open');
      menuBtn.setAttribute('aria-expanded', String(open));
    });
  }

  const equipDropdown = document.querySelector('.nav-dropdown');
  const equipTrigger = document.querySelector('.nav-dropdown > button');
  if (equipDropdown && equipTrigger) {
    equipTrigger.addEventListener('click', (e) => {
      e.preventDefault();
      equipDropdown.classList.toggle('is-open');
    });
    document.addEventListener('click', (e) => {
      if (!equipDropdown.contains(e.target)) {
        equipDropdown.classList.remove('is-open');
      }
    });
  }

  // 3. Live Search Overlay -> Navigates to shop.html?q=<query>
  const searchOpenBtn = document.getElementById('openSearchBtn');
  const searchOverlay = document.getElementById('searchOverlay');
  const searchCloseBtn = document.getElementById('closeSearchBtn');
  const searchForm = document.getElementById('siteSearchForm');
  const searchInput = document.getElementById('siteSearchInput');

  const closeSearch = () => {
    if (searchOverlay) searchOverlay.classList.remove('is-open');
  };

  if (searchOpenBtn && searchOverlay) {
    searchOpenBtn.addEventListener('click', () => {
      searchOverlay.classList.add('is-open');
      if (searchInput) setTimeout(() => searchInput.focus(), 60);
    });
  }
  if (searchCloseBtn) {
    searchCloseBtn.addEventListener('click', closeSearch);
  }
  if (searchOverlay) {
    searchOverlay.addEventListener('click', (e) => {
      if (e.target === searchOverlay) closeSearch();
    });
  }
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeSearch();
  });

  if (searchForm && searchInput) {
    searchForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const q = searchInput.value.trim();
      if (q) {
        window.location.href = 'shop.html?q=' + encodeURIComponent(q);
      } else {
        window.location.href = 'shop.html';
      }
    });
  }

  // 4. IntersectionObserver Scroll-Reveal System
  const revealEls = document.querySelectorAll('[data-reveal]');
  if (revealEls.length > 0) {
    if (prefersReduced || !('IntersectionObserver' in window)) {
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
        { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
      );
      revealEls.forEach((el) => revealObserver.observe(el));
    }
  }

  // 5. Animated Numeric Spec Counters
  const counters = document.querySelectorAll('[data-counter]');
  if (counters.length > 0) {
    const animateCounter = (el) => {
      const target = parseFloat(el.getAttribute('data-counter'));
      const decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
      if (isNaN(target)) return;

      if (prefersReduced) {
        el.textContent = target.toLocaleString('en-US', {
          minimumFractionDigits: decimals,
          maximumFractionDigits: decimals
        });
        return;
      }

      const duration = 1200;
      const startTime = performance.now();

      const step = (now) => {
        const progress = Math.min((now - startTime) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = target * eased;
        el.textContent = current.toLocaleString('en-US', {
          minimumFractionDigits: decimals,
          maximumFractionDigits: decimals
        });
        if (progress < 1) {
          requestAnimationFrame(step);
        }
      };
      requestAnimationFrame(step);
    };

    if ('IntersectionObserver' in window) {
      const counterObs = new IntersectionObserver(
        (entries, obs) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              animateCounter(entry.target);
              obs.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.3 }
      );
      counters.forEach((c) => counterObs.observe(c));
    } else {
      counters.forEach(animateCounter);
    }
  }

  // 6. Product Card 5-Photo Interactive Gallery Switcher
  document.querySelectorAll('.product-card').forEach((card) => {
    const mainImg = card.querySelector('.product-main-img');
    const thumbs = card.querySelectorAll('.thumb-btn');
    if (!mainImg || thumbs.length === 0) return;

    thumbs.forEach((btn) => {
      btn.addEventListener('click', () => {
        const src = btn.getAttribute('data-src');
        if (!src) return;
        mainImg.src = src;
        thumbs.forEach((b) => b.classList.remove('is-active'));
        btn.classList.add('is-active');
      });
    });
  });

  // 7. Catalog Edition Filter Tabs (All / Open ROPS / Prestige Enclosed Cab)
  const filterTabs = document.querySelectorAll('.filter-tab');
  const productCards = document.querySelectorAll('.product-card[data-edition]');
  if (filterTabs.length > 0 && productCards.length > 0) {
    filterTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const filter = tab.getAttribute('data-filter');
        filterTabs.forEach((t) => t.classList.remove('is-active'));
        tab.classList.add('is-active');

        productCards.forEach((card) => {
          const edition = card.getAttribute('data-edition');
          if (filter === 'all' || edition === filter) {
            card.classList.remove('is-hidden');
          } else {
            card.classList.add('is-hidden');
          }
        });
      });
    });
  }

  // 8. FAQ Accordion
  document.querySelectorAll('.faq-trigger').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      const item = trigger.closest('.faq-item');
      const answer = item.querySelector('.faq-answer');
      const isOpen = item.classList.toggle('is-open');
      trigger.setAttribute('aria-expanded', String(isOpen));
      if (isOpen) {
        answer.style.maxHeight = answer.scrollHeight + 'px';
      } else {
        answer.style.maxHeight = '0px';
      }
    });
  });

  // 9. Contact / Freight Quote Form Handler
  const contactForm = document.getElementById('contactRequestForm');
  const formStatus = document.getElementById('formStatusMsg');
  if (contactForm && formStatus) {
    contactForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = contactForm.querySelector('[name="full_name"]').value.trim();
      const sku = contactForm.querySelector('[name="sku_interest"]').value;
      formStatus.style.display = 'block';
      formStatus.textContent =
        'Thank you, ' +
        (name || 'Contractor') +
        '. Your inquiry for ' +
        sku +
        ' has been logged for our Commerce, CA desk. For immediate freight dispatch, call Sales at +1 (213) 214-2203.';
      contactForm.reset();
    });
  }
})();
