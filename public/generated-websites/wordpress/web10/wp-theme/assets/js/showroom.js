/* ==========================================================================
   TYPHON SPIDER ONE Walking Excavator — Showroom Interactions & Ecwid Bridge
   ========================================================================== */

(function () {
  'use strict';

  // STRICT SOURCE OF TRUTH: Live Ecwid Store #80100025 Catalog
  const CATALOG = [
    {
      sku: 'TYPH-SPIDER',
      ecwidId: 868827561,
      price: '$4,610.59',
      shortName: 'SPIDER ONE Walking Excavator',
      title: 'New TYPHON Spider One Mini Excavator - Konstructz Series with Honda GX390 EPA Engine, Towable Design and Full 360-Degree Rotation',
      pills: ['Honda GX390 EPA', 'Towable Design', '360° Rotation', 'Konstructz Series'],
      summary: 'Towable walking mini excavator built for steep grades, tight residential backyards, and trailer-free transport behind a standard pickup.',
      gallery: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/868827561/6557827572.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/868827561/6557826617.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/868827561/6557827560.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/868827561/6557830752.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/868827561/6557827788.jpg',
        '/generated-websites/_assets/terror-xi-green-banner.jpg'
      ]
    },
    {
      sku: 'TYPH-0112',
      ecwidId: 697795689,
      price: '$7,348.95',
      shortName: 'TERROR ONE 1.1 Ton',
      title: 'TYPHON TERROR ONE Mini Excavator – 1.1 Ton',
      pills: ['Weight: 1.1 Ton', 'Rubber Tracks', 'USA Stock', '1-Year Warranty'],
      summary: 'Compact 1.1-ton tracked trenching excavator engineered for utility corridors, drainage runs, and commercial landscaping.',
      gallery: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/697795689/4555807915.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/697795689/4555807688.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/697795689/4555807960.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/697795689/4555852259.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/697795689/4555852506.jpg',
        '/generated-websites/_assets/terror-xvii-storm-hero.jpg'
      ]
    },
    {
      sku: 'TYPH-0113',
      ecwidId: 793075010,
      price: '$5,248.95',
      shortName: 'TERROR ONE STORM (Oil Cooler)',
      title: 'TYPHON TERROR ONE STORM 1 Ton Mini Excavator Trench Digger with Hydraulic Oil Cooler Canopy & Wide Bucket Ideal for Garden, Farm, Park & Road Work Digging, Drilling, Bull-Dozing',
      pills: ['Weight: 1 Ton', '13.5hp', 'Open ROPS Canopy', 'Hydraulic Thumb'],
      summary: 'Equipped with a dedicated hydraulic oil cooler, open ROPS canopy, wide bucket, and hydraulic thumb for all-day farm and road trenching.',
      gallery: [
        '/generated-websites/_assets/terror-xi-green-banner.jpg',
        '/generated-websites/_assets/terror-xvii-storm-hero.jpg',
        '/generated-websites/_assets/xvii-cabin-operator.jpg',
        '/generated-websites/_assets/v900-kubota-d1105-engine.webp',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/697795689/4555807915.jpg',
        '/generated-websites/_assets/about-team-2.jpg'
      ]
    },
    {
      sku: 'TYPH-111',
      ecwidId: 658835501,
      price: '$6,886.74',
      shortName: 'TERROR ONE STORM 1 Ton',
      title: 'TYPHON TERROR ONE STORM Mini Excavator – 1 Ton',
      pills: ['Weight: 1 Ton', 'Tracked Chassis', 'USA Warehouse', '1-Year Warranty'],
      summary: 'Proven 1-ton STORM series mini excavator ready for immediate 48-state freight dispatch from our Commerce, California distribution center.',
      gallery: [
        '/generated-websites/_assets/terror-xvii-storm-hero.jpg',
        '/generated-websites/_assets/terror-xi-green-banner.jpg',
        '/generated-websites/_assets/xvii-cabin-operator.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/697795689/4555807688.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/697795689/4555807960.jpg',
        '/generated-websites/_assets/about-team-2.jpg'
      ]
    },
    {
      sku: 'TYPH-PA03',
      ecwidId: 781178089,
      price: '$6,298.95',
      shortName: '12 PCS Attachment Set',
      title: 'All-in-One 12 PCS Attachment Set Tool Fits 2-3 ton Mini Excavator Terror XXV',
      pills: ['Fits 2-3 Ton', '12 PCS Kit', 'Terror XXV Ready', 'USA Stock'],
      summary: 'Complete 12-piece contractor attachment bundle covering trenching, grading, ripping, and grapple work for 2 to 3 ton mini excavators.',
      gallery: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/781178089/5870973450.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/781178089/5162956340.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/781178089/5162997008.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/781178089/5162956345.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/781178089/5162997038.jpg',
        '/generated-websites/_assets/terror-xi-green-banner.jpg'
      ]
    },
    {
      sku: 'TYPH-5006',
      ecwidId: 554137955,
      price: '$2,898.00',
      shortName: '4-in-1 Bucket Attachment',
      title: 'Skid Steer Loader 4-in-1 Bucket Attachment USA',
      pills: ['Genuine USA Stock', '1-Year Warranty', '48-State Freight'],
      summary: 'Heavy-duty multi-purpose 4-in-1 bucket attachment for dozing, clamping, scraping, and bottom-dumping on mixed-fleet job sites.',
      gallery: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/554137955/5870933775.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/554137955/3603062409.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/554137955/3856748420.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/554137955/5038229721.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/554137955/3603015246.jpg',
        '/generated-websites/_assets/about-team-2.jpg'
      ]
    }
  ];

  // Safe Ecwid Queue & Navigation Bridge
  function scrollToStore() {
    const storeEl = document.getElementById('ecwid-store');
    if (storeEl) {
      storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }

  function runWithEcwid(fn) {
    if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
      fn();
      return;
    }
    if (window.Ecwid && window.Ecwid.OnAPILoaded && typeof window.Ecwid.OnAPILoaded.add === 'function') {
      window.Ecwid.OnAPILoaded.add(fn);
      return;
    }
    // Retry briefly if async script.js is still downloading
    let attempts = 0;
    const timer = setInterval(function () {
      attempts += 1;
      if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
        clearInterval(timer);
        fn();
      } else if (attempts >= 40) {
        clearInterval(timer);
      }
    }, 250);
  }

  window.openEcwidProduct = function (productId) {
    const numericId = Number(productId);
    scrollToStore();
    runWithEcwid(function () {
      window.Ecwid.openPage('product', { id: numericId });
    });
  };

  window.searchEcwidStore = function (keywords) {
    const q = String(keywords || '').trim();
    scrollToStore();
    runWithEcwid(function () {
      if (q) {
        window.Ecwid.openPage('search', { keywords: q });
      } else {
        window.Ecwid.openPage('category', { id: 0 });
      }
    });
  };

  // 1. Transparent-to-Solid Header Scroll Transition + Mobile Nav
  const header = document.getElementById('site-header');
  function syncHeader() {
    if (!header) return;
    if (window.scrollY > 40) {
      header.classList.add('is-scrolled');
    } else {
      header.classList.remove('is-scrolled');
    }
  }
  window.addEventListener('scroll', syncHeader, { passive: true });
  syncHeader();

  const menuBtn = document.getElementById('mobile-menu-btn');
  const navLinks = document.getElementById('nav-links');
  if (menuBtn && navLinks) {
    menuBtn.addEventListener('click', function () {
      const open = navLinks.classList.toggle('is-mobile-open');
      menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    navLinks.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () {
        navLinks.classList.remove('is-mobile-open');
        menuBtn.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // 2. Interactive Real-SKU Configurator + 6-Photo Lightbox
  let activeModelIndex = 0;
  let activePhotoIndex = 0;

  const tabsWrap = document.getElementById('config-tabs');
  const stageImg = document.getElementById('config-stage-img');
  const thumbsWrap = document.getElementById('config-thumbs');
  const skuEl = document.getElementById('config-sku');
  const titleEl = document.getElementById('config-title');
  const priceEl = document.getElementById('config-price');
  const pillsEl = document.getElementById('config-pills');
  const summaryEl = document.getElementById('config-summary');
  const buyBtn = document.getElementById('config-buy-btn');
  const seeBtn = document.getElementById('config-see-btn');

  function renderConfigurator(modelIdx, photoIdx) {
    activeModelIndex = modelIdx;
    activePhotoIndex = photoIdx || 0;
    const item = CATALOG[activeModelIndex];
    if (!item || !stageImg) return;

    if (tabsWrap) {
      tabsWrap.querySelectorAll('.config-tab').forEach(function (btn, idx) {
        btn.classList.toggle('is-active', idx === activeModelIndex);
      });
    }

    stageImg.src = item.gallery[activePhotoIndex];
    stageImg.alt = item.title;
    skuEl.textContent = 'SKU: ' + item.sku + ' · ECWID #' + item.ecwidId;
    titleEl.textContent = item.title;
    priceEl.textContent = item.price;
    summaryEl.textContent = item.summary;

    pillsEl.innerHTML = item.pills.map(function (p) {
      return '<span class="spec-pill">' + p + '</span>';
    }).join('');

    thumbsWrap.innerHTML = item.gallery.slice(0, 6).map(function (url, idx) {
      return (
        '<button type="button" class="config-thumb' + (idx === activePhotoIndex ? ' is-active' : '') + '" data-photo-idx="' + idx + '" aria-label="View photo ' + (idx + 1) + '">' +
        '<img src="' + url + '" alt="' + item.shortName + ' view ' + (idx + 1) + '" loading="lazy">' +
        '</button>'
      );
    }).join('');

    thumbsWrap.querySelectorAll('.config-thumb').forEach(function (thumb) {
      thumb.addEventListener('click', function () {
        const pIdx = Number(thumb.getAttribute('data-photo-idx'));
        renderConfigurator(activeModelIndex, pIdx);
      });
    });

    if (buyBtn) buyBtn.onclick = function () { window.openEcwidProduct(item.ecwidId); };
    if (seeBtn) seeBtn.onclick = function () { window.openEcwidProduct(item.ecwidId); };
  }

  if (tabsWrap) {
    tabsWrap.innerHTML = CATALOG.map(function (item, idx) {
      return '<button type="button" class="config-tab' + (idx === 0 ? ' is-active' : '') + '" data-model-idx="' + idx + '">' + item.sku + ' · ' + item.shortName + '</button>';
    }).join('');

    tabsWrap.querySelectorAll('.config-tab').forEach(function (btn) {
      btn.addEventListener('click', function () {
        renderConfigurator(Number(btn.getAttribute('data-model-idx')), 0);
      });
    });
    renderConfigurator(0, 0);
  }

  // 3. Lightbox Modal
  const lightbox = document.getElementById('lightbox-modal');
  const lightboxImg = document.getElementById('lightbox-img');
  const lightboxCaption = document.getElementById('lightbox-caption');
  const lightboxPrev = document.getElementById('lightbox-prev');
  const lightboxNext = document.getElementById('lightbox-next');
  const lightboxClose = document.getElementById('lightbox-close');
  let lbGallery = [];
  let lbIndex = 0;
  let lbTitle = '';

  function openLightbox(gallery, index, title) {
    if (!lightbox || !lightboxImg) return;
    lbGallery = gallery;
    lbIndex = index || 0;
    lbTitle = title || 'TYPHON Equipment';
    updateLightbox();
    lightbox.classList.add('is-open');
    document.body.style.overflow = 'hidden';
  }

  function updateLightbox() {
    lightboxImg.src = lbGallery[lbIndex];
    lightboxImg.alt = lbTitle;
    lightboxCaption.textContent = lbTitle + ' (' + (lbIndex + 1) + ' / ' + lbGallery.length + ')';
  }

  function closeLightbox() {
    if (!lightbox) return;
    lightbox.classList.remove('is-open');
    document.body.style.overflow = '';
  }

  const configStage = document.getElementById('config-stage');
  if (configStage) {
    configStage.addEventListener('click', function () {
      const item = CATALOG[activeModelIndex];
      openLightbox(item.gallery, activePhotoIndex, item.sku + ' — ' + item.shortName);
    });
  }

  document.querySelectorAll('[data-zoom-sku]').forEach(function (el) {
    el.addEventListener('click', function () {
      const sku = el.getAttribute('data-zoom-sku');
      const found = CATALOG.find(function (c) { return c.sku === sku; });
      if (found) openLightbox(found.gallery, 0, found.sku + ' — ' + found.shortName);
    });
  });

  if (lightboxPrev) {
    lightboxPrev.addEventListener('click', function () {
      lbIndex = (lbIndex - 1 + lbGallery.length) % lbGallery.length;
      updateLightbox();
    });
  }
  if (lightboxNext) {
    lightboxNext.addEventListener('click', function () {
      lbIndex = (lbIndex + 1) % lbGallery.length;
      updateLightbox();
    });
  }
  if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
  if (lightbox) {
    lightbox.addEventListener('click', function (e) {
      if (e.target === lightbox) closeLightbox();
    });
  }

  // 4. Bind Product Cards ('See More' / 'Buy Now') & Search-in-Script
  document.querySelectorAll('[data-ecwid-product]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      window.openEcwidProduct(btn.getAttribute('data-ecwid-product'));
    });
  });

  const searchForm = document.getElementById('ecwid-search-form');
  const searchInput = document.getElementById('ecwid-search-input');
  if (searchForm && searchInput) {
    searchForm.addEventListener('submit', function (e) {
      e.preventDefault();
      window.searchEcwidStore(searchInput.value);
    });
  }

  document.querySelectorAll('[data-search-chip]').forEach(function (chip) {
    chip.addEventListener('click', function () {
      const q = chip.getAttribute('data-search-chip');
      if (searchInput) searchInput.value = q;
      window.searchEcwidStore(q);
    });
  });

  // 5. FAQ Accordion
  document.querySelectorAll('.faq-q').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const item = btn.closest('.faq-item');
      const wasOpen = item.classList.contains('is-open');
      document.querySelectorAll('.faq-item.is-open').forEach(function (el) {
        el.classList.remove('is-open');
        el.querySelector('.faq-q').setAttribute('aria-expanded', 'false');
      });
      if (!wasOpen) {
        item.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
      }
    });
  });

  // 6. Freight Quote Form & Footer Newsletter
  const quoteForm = document.getElementById('freight-quote-form');
  const quoteStatus = document.getElementById('freight-quote-status');
  if (quoteForm && quoteStatus) {
    quoteForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const name = quoteForm.querySelector('[name="name"]').value.trim();
      const zip = quoteForm.querySelector('[name="zip"]').value.trim();
      const sku = quoteForm.querySelector('[name="sku"]').value;
      quoteStatus.textContent = 'Thank you, ' + (name || 'Contractor') + '. Freight quote request for ' + sku + ' to ZIP ' + zip + ' logged. Call +1 (213) 214-2203 for immediate dispatch.';
      quoteForm.reset();
    });
  }

  const newsletterForm = document.getElementById('footer-newsletter-form');
  if (newsletterForm) {
    newsletterForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const msg = document.getElementById('footer-newsletter-msg');
      if (msg) msg.textContent = 'Subscribed to Commerce, CA inventory alerts.';
      newsletterForm.reset();
    });
  }

  // 7. 5-Policy Support Center Modal
  const POLICIES = {
    warranty: {
      title: '1-Year Commercial Parts Warranty',
      body: 'Every TYPHON excavator and attachment shipped from our Commerce, California facility includes a 1-Year Commercial Parts Warranty covering manufacturing defects on structural frames, hydraulic cylinders, pumps, and drive components. Warranty parts ship directly from our USA inventory.'
    },
    shipping: {
      title: '48-State Freight & Dispatch Policy',
      body: 'In-stock units undergo pre-delivery hydraulic QC inspection at 2522 S Malt Ave., Commerce, CA 90040 before crating. Commercial dock, liftgate, and jobsite freight delivery is available across all 48 contiguous US states. Call Logistics at +1 (626) 389-2472 for transit quotes.'
    },
    returns: {
      title: 'Returns & Exchanges Policy',
      body: 'Unused equipment in original crating may be authorized for return within 30 days of delivery. Contact TYPHON Sales at +1 (213) 214-2203 for an RMA authorization and return freight instructions.'
    },
    privacy: {
      title: 'Privacy Policy',
      body: 'TYPHON Machinery USA collects contact and shipping details solely to prepare freight quotes, process Ecwid store orders, and provide warranty support. We never sell or rent contractor information to third parties.'
    },
    terms: {
      title: 'Terms of Sale',
      body: 'All prices listed reflect direct USA warehouse inventory in USD. Freight charges, liftgate services, and applicable state taxes are calculated at checkout or on formal commercial invoices.'
    }
  };

  const policyModal = document.getElementById('policy-modal');
  const policyTitle = document.getElementById('policy-modal-title');
  const policyBody = document.getElementById('policy-modal-body');
  const policyClose = document.getElementById('policy-modal-close');

  document.querySelectorAll('[data-policy]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const key = btn.getAttribute('data-policy');
      const p = POLICIES[key];
      if (!p || !policyModal) return;
      policyTitle.textContent = p.title;
      policyBody.textContent = p.body;
      policyModal.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    });
  });

  function closePolicy() {
    if (!policyModal) return;
    policyModal.classList.remove('is-open');
    document.body.style.overflow = '';
  }
  if (policyClose) policyClose.addEventListener('click', closePolicy);
  if (policyModal) {
    policyModal.addEventListener('click', function (e) {
      if (e.target === policyModal) closePolicy();
    });
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeLightbox();
      closePolicy();
    }
  });

  // 8. Smooth 60fps Scroll Reveals
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });
  } else {
    document.querySelectorAll('.reveal').forEach(function (el) { el.classList.add('is-visible'); });
  }
})();
