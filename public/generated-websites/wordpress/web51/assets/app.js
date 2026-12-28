/* TYPHON SPIDER ONE Walking Excavator — Interactive Showroom Controller */
(function () {
  'use strict';

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // 1. Sticky Glass Navbar Shrink on Scroll + Mobile Toggle
  const header = document.querySelector('.site-header');
  const mobileBtn = document.querySelector('.mobile-toggle');
  if (header) {
    const onScroll = () => {
      header.classList.toggle('is-scrolled', window.scrollY > 24);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }
  if (mobileBtn && header) {
    mobileBtn.addEventListener('click', () => {
      const open = header.classList.toggle('menu-open');
      mobileBtn.setAttribute('aria-expanded', String(open));
    });
  }

  // 2. Scroll-Reveal System ([data-reveal])
  const revealEls = document.querySelectorAll('[data-reveal]');
  if (revealEls.length) {
    if (reducedMotion || !('IntersectionObserver' in window)) {
      revealEls.forEach((el) => el.classList.add('is-revealed'));
    } else {
      const revealObs = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-revealed');
              revealObs.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
      );
      revealEls.forEach((el) => revealObs.observe(el));
    }
  }

  // 3. Animated Numeric Spec Counters
  const counters = document.querySelectorAll('[data-counter]');
  if (counters.length) {
    const animateCounter = (el) => {
      const target = parseFloat(el.dataset.counter);
      const decimals = parseInt(el.dataset.decimals || '0', 10);
      const prefix = el.dataset.prefix || '';
      const suffix = el.dataset.suffix || '';
      if (reducedMotion) {
        el.textContent = prefix + target.toLocaleString(undefined, { minimumFractionDigits: decimals, maximumFractionDigits: decimals }) + suffix;
        return;
      }
      const duration = 1100;
      const start = performance.now();
      const tick = (now) => {
        const p = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - p, 3);
        const val = target * eased;
        el.textContent = prefix + val.toLocaleString(undefined, { minimumFractionDigits: decimals, maximumFractionDigits: decimals }) + suffix;
        if (p < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    };

    const countObs = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            countObs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.35 }
    );
    counters.forEach((el) => countObs.observe(el));
  }

  // 4. Hero Pure-Excavator Ken Burns Motion Reel
  const slides = Array.from(document.querySelectorAll('.hero-slide'));
  const dots = Array.from(document.querySelectorAll('.reel-dot'));
  const captionTitle = document.getElementById('reelCaptionTitle');
  const captionSub = document.getElementById('reelCaptionSub');
  if (slides.length) {
    let idx = 0;
    const setSlide = (nextIdx) => {
      idx = (nextIdx + slides.length) % slides.length;
      slides.forEach((s, i) => s.classList.toggle('is-active', i === idx));
      dots.forEach((d, i) => d.classList.toggle('is-active', i === idx));
      const active = slides[idx];
      if (captionTitle && active.dataset.title) captionTitle.textContent = active.dataset.title;
      if (captionSub && active.dataset.sub) captionSub.textContent = active.dataset.sub;
    };
    dots.forEach((dot, i) => dot.addEventListener('click', () => setSlide(i)));
    if (!reducedMotion) {
      setInterval(() => setSlide(idx + 1), 6500);
    }
  }

  // 5. Interactive SPIDER ONE Configurator + 6-Photo Zoom Lightbox
  const GALLERY = [
    {
      src: '/generated-websites/_assets/terror-xvii-storm-hero.jpg',
      alt: 'TYPHON SPIDER ONE Walking Excavator storm-gray chassis with hydraulic thumb and 16-inch bucket',
      caption: 'SPIDER ONE Walking Excavator — Storm-Gray & Crimson Chassis'
    },
    {
      src: '/generated-websites/_assets/terror-xi-green-banner.jpg',
      alt: 'TYPHON mini excavator working on steep hillside terrain',
      caption: 'Slope & Hillside Articulation — Zero-Tail-Swing Stability'
    },
    {
      src: '/generated-websites/_assets/xvii-cabin-operator.jpg',
      alt: 'TYPHON enclosed operator cabin with ergonomic pilot joysticks',
      caption: 'All-Weather Enclosed Cabin & Pilot Joystick Controls'
    },
    {
      src: '/generated-websites/_assets/terror-iii-model.png',
      alt: 'TYPHON enclosed cabin mini excavator trenching in heavy soil',
      caption: 'Deep-Trench Breakout Geometry & Enclosed ROPS Cab'
    },
    {
      src: '/generated-websites/_assets/v900-kubota-d1105-engine.webp',
      alt: 'EPA Tier 4 Final Kubota 3-cylinder diesel engine detail',
      caption: 'EPA Tier 4 Final Kubota 3-Cylinder Diesel — Zero DEF Required'
    },
    {
      src: '/generated-websites/_assets/v900-hydraulic-valve-inset.webp',
      alt: 'High-pressure auxiliary hydraulic control valve manifold',
      caption: '2,610 PSI Multi-Circuit Auxiliary Hydraulic Valve Block'
    }
  ];

  const CONFIGS = {
    standard: {
      name: 'SPIDER ONE — Open ROPS Canopy',
      sku: 'TYPHON-SPIDER-ONE-STD',
      price: '$24,990',
      weight: '4,180 lbs',
      engine: 'Kubota D1105 24.8 HP Diesel',
      depth: '8 ft 2 in (98")',
      slope: 'Up to 35° Articulated',
      imgIndex: 0,
      storeUrl: 'shop.html?q=SPIDER-ONE'
    },
    cabin: {
      name: 'SPIDER ONE — Enclosed A/C Cabin',
      sku: 'TYPHON-SPIDER-ONE-CAB',
      price: '$28,490',
      weight: '4,420 lbs',
      engine: 'Kubota D1105 24.8 HP Diesel',
      depth: '8 ft 2 in (98")',
      slope: 'Up to 35° Articulated',
      imgIndex: 2,
      storeUrl: 'shop.html?q=SPIDER-ONE-CAB'
    },
    propack: {
      name: 'SPIDER ONE — Slope & Forestry Pro Pack',
      sku: 'TYPHON-SPIDER-ONE-PRO',
      price: '$31,290',
      weight: '4,560 lbs',
      engine: 'Kubota D1105 + Aux High-Flow',
      depth: '8 ft 6 in (102")',
      slope: '35° + Hydraulic Thumb & Auger',
      imgIndex: 1,
      storeUrl: 'shop.html?q=SPIDER-ONE-PRO'
    }
  };

  let activeGalleryIdx = 0;
  const mainImg = document.getElementById('configMainImg');
  const thumbBtns = Array.from(document.querySelectorAll('.thumb-btn'));
  const configTabs = Array.from(document.querySelectorAll('.config-tab'));

  const setGalleryImage = (index) => {
    activeGalleryIdx = (index + GALLERY.length) % GALLERY.length;
    const item = GALLERY[activeGalleryIdx];
    if (mainImg) {
      mainImg.src = item.src;
      mainImg.alt = item.alt;
    }
    thumbBtns.forEach((btn, i) => btn.classList.toggle('is-active', i === activeGalleryIdx));
  };

  thumbBtns.forEach((btn, i) => btn.addEventListener('click', () => setGalleryImage(i)));

  const updateConfig = (key) => {
    const cfg = CONFIGS[key];
    if (!cfg) return;
    configTabs.forEach((t) => t.classList.toggle('is-active', t.dataset.config === key));
    const map = {
      cfgName: cfg.name,
      cfgSku: cfg.sku,
      cfgPrice: cfg.price,
      cfgWeight: cfg.weight,
      cfgEngine: cfg.engine,
      cfgDepth: cfg.depth,
      cfgSlope: cfg.slope
    };
    Object.entries(map).forEach(([id, val]) => {
      const node = document.getElementById(id);
      if (node) node.textContent = val;
    });
    const storeBtn = document.getElementById('cfgStoreLink');
    if (storeBtn) storeBtn.href = cfg.storeUrl;
    setGalleryImage(cfg.imgIndex);
  };

  configTabs.forEach((tab) => tab.addEventListener('click', () => updateConfig(tab.dataset.config)));

  // Lightbox Modal
  const lightbox = document.getElementById('photoLightbox');
  const lbImg = document.getElementById('lightboxImg');
  const lbCap = document.getElementById('lightboxCaption');
  const mainFrame = document.getElementById('configMainFrame');

  const renderLightbox = () => {
    const item = GALLERY[activeGalleryIdx];
    if (lbImg) {
      lbImg.src = item.src;
      lbImg.alt = item.alt;
    }
    if (lbCap) {
      lbCap.textContent = `${activeGalleryIdx + 1} / ${GALLERY.length} — ${item.caption}`;
    }
  };

  const openLightbox = () => {
    if (!lightbox) return;
    renderLightbox();
    lightbox.classList.add('is-open');
    document.body.style.overflow = 'hidden';
  };

  const closeLightbox = () => {
    if (!lightbox) return;
    lightbox.classList.remove('is-open');
    document.body.style.overflow = '';
  };

  if (mainFrame) mainFrame.addEventListener('click', openLightbox);
  const lbClose = document.getElementById('lbClose');
  const lbPrev = document.getElementById('lbPrev');
  const lbNext = document.getElementById('lbNext');
  if (lbClose) lbClose.addEventListener('click', closeLightbox);
  if (lbPrev) lbPrev.addEventListener('click', () => { setGalleryImage(activeGalleryIdx - 1); renderLightbox(); });
  if (lbNext) lbNext.addEventListener('click', () => { setGalleryImage(activeGalleryIdx + 1); renderLightbox(); });
  if (lightbox) {
    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) closeLightbox();
    });
    window.addEventListener('keydown', (e) => {
      if (!lightbox.classList.contains('is-open')) return;
      if (e.key === 'Escape') closeLightbox();
      if (e.key === 'ArrowLeft') { setGalleryImage(activeGalleryIdx - 1); renderLightbox(); }
      if (e.key === 'ArrowRight') { setGalleryImage(activeGalleryIdx + 1); renderLightbox(); }
    });
  }

  // 6. Contractor FAQ Accordion
  document.querySelectorAll('.faq-item').forEach((item) => {
    const btn = item.querySelector('.faq-btn');
    const ans = item.querySelector('.faq-answer');
    if (!btn || !ans) return;
    btn.addEventListener('click', () => {
      const isOpen = item.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', String(isOpen));
      ans.style.maxHeight = isOpen ? ans.scrollHeight + 'px' : '0px';
    });
  });

  // 7. Freight Quote Interactive Form
  const quoteForm = document.getElementById('freightQuoteForm');
  const quoteFeedback = document.getElementById('quoteFeedback');
  if (quoteForm && quoteFeedback) {
    quoteForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const data = new FormData(quoteForm);
      const name = String(data.get('name') || 'Contractor').trim();
      const zip = String(data.get('zip') || '').trim();
      const model = String(data.get('model') || 'TYPHON SPIDER ONE').trim();
      quoteFeedback.textContent = `Freight quote logged for ${name} (${model} to ZIP ${zip}). Our Commerce, CA dispatch desk will respond within 2 business hours, or call +1 (626) 389-2472 for immediate rate lock.`;
      quoteFeedback.classList.add('is-visible');
      quoteForm.reset();
    });
  }
})();
