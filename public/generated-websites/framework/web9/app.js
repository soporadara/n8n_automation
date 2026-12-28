/* TYPHON StoneKrusher K1 Mobile Crusher — Interactive Showroom & Ecwid Storefront Controller */
(function () {
  'use strict';

  // Exact Live Ecwid #80100025 StoneKrusher Catalog
  const STONEKRUSHER_MODELS = {
    k1: {
      sku: 'TYPH-K1',
      ecwidId: 865508276,
      price: '$8,699',
      shortName: 'STONEKRUSHER K1',
      title: 'TYPHON STONEKRUSHER K1 Compact Rock Crusher',
      subtitle: 'Honda GX390 Towable Jaw Crusher · Konstructz Series',
      spec1Val: 'Honda GX390',
      spec1Lbl: 'Commercial Engine',
      spec2Val: '1 Ton',
      spec2Lbl: 'Operating Weight',
      spec3Val: 'Towable',
      spec3Lbl: 'Rapid Jobsite Mobility',
      badge: 'TYPH-K1 · TOWABLE JAW CRUSHER',
      images: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865508276/6502163238.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865508276/6502163220.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865508276/6502195002.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865508276/6502161246.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865508276/6502163214.jpg'
      ]
    },
    k2: {
      sku: 'TYPH-K2',
      ecwidId: 865478525,
      price: '$10,999',
      shortName: 'STONEKRUSHER K2',
      title: 'TYPHON STONEKRUSHER K2 Tracked Jaw Crusher',
      subtitle: '22.1 HP Honda GX690 · Heavy-Duty Rock & Concrete',
      spec1Val: 'Honda GX690',
      spec1Lbl: 'V-Twin Engine',
      spec2Val: '22.1 HP',
      spec2Lbl: 'Crushing Power',
      spec3Val: 'Tracked',
      spec3Lbl: 'Self-Propelled Chassis',
      badge: 'TYPH-K2 · 22.1 HP TRACKED CRUSHER',
      images: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865478525/6557826535.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865478525/6557818720.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865478525/6557823881.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865478525/6557819944.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865478525/6557823893.jpg'
      ]
    },
    k3: {
      sku: 'TYPH-K3',
      ecwidId: 865511272,
      price: '$25,159.82',
      shortName: 'STONEKRUSHER K3',
      title: 'TYPHON STONEKRUSHER K3 Tracked Jaw Crusher',
      subtitle: '24.8 HP Kubota D1105 · 5–10 TPH Self-Propelled Mobile Crusher',
      spec1Val: 'Kubota D1105',
      spec1Lbl: '3-Cyl Diesel Engine',
      spec2Val: '24.8 HP',
      spec2Lbl: 'Diesel Output',
      spec3Val: '5–10 TPH',
      spec3Lbl: 'Production Rate',
      badge: 'TYPH-K3 · 24.8 HP KUBOTA DIESEL',
      images: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865511272/6259240736.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865511272/6259256173.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865511272/6259240718.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865511272/6259249428.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865511272/6259240724.jpg'
      ]
    }
  };

  // Safe Ecwid API dispatcher (queues cleanly if Ecwid is still loading)
  function runEcwidCommand(fn) {
    if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
      fn();
      return;
    }
    window.ecwidPendingQueue = window.ecwidPendingQueue || [];
    window.ecwidPendingQueue.push(fn);
    if (!window.ecwidQueueHooked) {
      window.ecwidQueueHooked = true;
      var poll = setInterval(function () {
        if (window.Ecwid && window.Ecwid.OnAPILoaded && typeof window.Ecwid.OnAPILoaded.add === 'function') {
          clearInterval(poll);
          window.Ecwid.OnAPILoaded.add(function () {
            while (window.ecwidPendingQueue.length) {
              var next = window.ecwidPendingQueue.shift();
              try { next(); } catch (e) {}
            }
          });
        }
      }, 150);
    }
  }

  window.openEcwidProduct = function (productId) {
    var storeEl = document.getElementById('ecwid-store');
    if (storeEl) {
      storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      runEcwidCommand(function () {
        window.Ecwid.openPage('product', { id: Number(productId) });
      });
    } else {
      window.location.href = 'shop.html?product=' + encodeURIComponent(productId);
    }
  };

  window.searchEcwidStore = function (query) {
    var trimmed = (query || '').trim();
    var storeEl = document.getElementById('ecwid-store');
    if (storeEl) {
      storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      runEcwidCommand(function () {
        if (trimmed) {
          window.Ecwid.openPage('search', { keywords: trimmed });
        } else {
          window.Ecwid.openPage('category', { id: 0 });
        }
      });
    } else {
      window.location.href = 'shop.html?q=' + encodeURIComponent(trimmed);
    }
  };

  // Handle query params on shop.html (?product=ID or ?q=keywords)
  function initUrlDeepLink() {
    if (!document.getElementById('ecwid-store')) return;
    var params = new URLSearchParams(window.location.search);
    var productId = params.get('product');
    var q = params.get('q');
    if (productId) {
      runEcwidCommand(function () {
        window.Ecwid.openPage('product', { id: Number(productId) });
      });
    } else if (q) {
      var storeInput = document.getElementById('store-search-input');
      if (storeInput) storeInput.value = q;
      runEcwidCommand(function () {
        window.Ecwid.openPage('search', { keywords: q });
      });
    }
  }

  // Interactive Hero Spotlight Stage (K1 default, switchable to K2/K3)
  function initHeroStage() {
    var stageImg = document.getElementById('stage-main-img');
    var stageThumbs = document.getElementById('stage-thumbs');
    if (!stageImg || !stageThumbs) return;

    var currentKey = 'k1';

    function renderModel(key) {
      currentKey = key;
      var m = STONEKRUSHER_MODELS[key];
      if (!m) return;

      document.querySelectorAll('.stage-tab').forEach(function (btn) {
        btn.classList.toggle('active', btn.dataset.model === key);
      });

      var badgeEl = document.getElementById('stage-badge');
      var titleEl = document.getElementById('hero-model-title');
      var subEl = document.getElementById('hero-model-sub');
      var priceEl = document.getElementById('hero-price-val');
      var skuEl = document.getElementById('hero-sku-pill');
      var k1v = document.getElementById('kpi-1-val');
      var k1l = document.getElementById('kpi-1-lbl');
      var k2v = document.getElementById('kpi-2-val');
      var k2l = document.getElementById('kpi-2-lbl');
      var k3v = document.getElementById('kpi-3-val');
      var k3l = document.getElementById('kpi-3-lbl');
      var buyBtn = document.getElementById('hero-buy-btn');
      var moreBtn = document.getElementById('hero-more-btn');

      if (badgeEl) badgeEl.textContent = m.badge;
      if (titleEl) titleEl.textContent = m.title;
      if (subEl) subEl.textContent = m.subtitle;
      if (priceEl) priceEl.textContent = m.price;
      if (skuEl) skuEl.textContent = 'SKU: ' + m.sku;
      if (k1v) k1v.textContent = m.spec1Val;
      if (k1l) k1l.textContent = m.spec1Lbl;
      if (k2v) k2v.textContent = m.spec2Val;
      if (k2l) k2l.textContent = m.spec2Lbl;
      if (k3v) k3v.textContent = m.spec3Val;
      if (k3l) k3l.textContent = m.spec3Lbl;

      if (buyBtn) buyBtn.onclick = function () { window.openEcwidProduct(m.ecwidId); };
      if (moreBtn) moreBtn.onclick = function () { window.openEcwidProduct(m.ecwidId); };

      stageImg.style.opacity = '0.25';
      setTimeout(function () {
        stageImg.src = m.images[0];
        stageImg.alt = m.title;
        stageImg.style.opacity = '1';
      }, 110);

      stageThumbs.innerHTML = '';
      m.images.forEach(function (url, idx) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'stage-thumb' + (idx === 0 ? ' active' : '');
        b.setAttribute('aria-label', m.shortName + ' view ' + (idx + 1));
        b.innerHTML = '<img src="' + url + '" alt="' + m.shortName + ' angle ' + (idx + 1) + '" loading="lazy">';
        b.addEventListener('click', function () {
          stageThumbs.querySelectorAll('.stage-thumb').forEach(function (t) { t.classList.remove('active'); });
          b.classList.add('active');
          stageImg.src = url;
        });
        stageThumbs.appendChild(b);
      });
    }

    document.querySelectorAll('.stage-tab').forEach(function (btn) {
      btn.addEventListener('click', function () {
        renderModel(btn.dataset.model);
      });
    });

    renderModel(currentKey);
  }

  // Interactive Showcase Reel in Action Banner (uses real StoneKrusher photos only)
  function initShowcaseReel() {
    var img = document.getElementById('showcase-reel-img');
    var cap = document.getElementById('showcase-reel-caption');
    var dots = document.querySelectorAll('.reel-dot');
    if (!img || !dots.length) return;

    var slides = [
      {
        url: 'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865508276/6502163220.jpg',
        caption: 'TYPH-K1 · Towable Jaw Chamber & Honda GX390 Drive'
      },
      {
        url: 'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865478525/6557818720.jpg',
        caption: 'TYPH-K2 · Tracked Chassis & 22.1 HP Honda GX690'
      },
      {
        url: 'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/865511272/6259256173.jpg',
        caption: 'TYPH-K3 · 24.8 HP Kubota D1105 · 5–10 TPH Production'
      }
    ];
    var idx = 0;

    function showSlide(i) {
      idx = i % slides.length;
      img.src = slides[idx].url;
      if (cap) cap.textContent = slides[idx].caption;
      dots.forEach(function (d, di) { d.classList.toggle('active', di === idx); });
    }

    dots.forEach(function (d, di) {
      d.addEventListener('click', function () { showSlide(di); });
    });

    setInterval(function () { showSlide(idx + 1); }, 4800);
  }

  // Product card thumbnail switcher
  function initCardThumbs() {
    document.querySelectorAll('.product-card').forEach(function (card) {
      var mainImg = card.querySelector('.product-frame img');
      var thumbs = card.querySelectorAll('.card-thumb');
      if (!mainImg || !thumbs.length) return;
      thumbs.forEach(function (btn) {
        btn.addEventListener('click', function () {
          thumbs.forEach(function (t) { t.classList.remove('active'); });
          btn.classList.add('active');
          mainImg.src = btn.dataset.src;
        });
      });
    });
  }

  // Header & Store Search Forms
  function initSearchForms() {
    document.querySelectorAll('[data-ecwid-search-form]').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var input = form.querySelector('input');
        window.searchEcwidStore(input ? input.value : '');
      });
    });

    document.querySelectorAll('[data-search-chip]').forEach(function (chip) {
      chip.addEventListener('click', function () {
        var kw = chip.dataset.searchChip;
        var storeInput = document.getElementById('store-search-input');
        if (storeInput) storeInput.value = kw;
        window.searchEcwidStore(kw);
      });
    });
  }

  // Mobile Menu Drawer
  function initMobileMenu() {
    var btn = document.getElementById('mobile-menu-btn');
    var drawer = document.getElementById('mobile-drawer');
    if (!btn || !drawer) return;
    btn.addEventListener('click', function () {
      var isOpen = drawer.classList.toggle('open');
      btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
  }

  // FAQ Accordions
  function initFaq() {
    document.querySelectorAll('.faq-q').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var item = btn.closest('.faq-item');
        var isOpen = item.classList.toggle('open');
        var icon = btn.querySelector('.icon');
        if (icon) icon.textContent = isOpen ? '−' : '+';
      });
    });
  }

  // Contact Form Feedback
  function initContactForm() {
    var form = document.getElementById('dealer-contact-form');
    var status = document.getElementById('contact-form-status');
    if (!form || !status) return;
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      status.style.display = 'block';
      form.reset();
    });
  }

  // Smooth 60fps Scroll Reveal
  function initReveal() {
    var els = document.querySelectorAll('.reveal');
    if (!els.length || !('IntersectionObserver' in window)) {
      els.forEach(function (el) { el.classList.add('visible'); });
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08 });
    els.forEach(function (el) { io.observe(el); });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initHeroStage();
    initShowcaseReel();
    initCardThumbs();
    initSearchForms();
    initMobileMenu();
    initFaq();
    initContactForm();
    initReveal();
    initUrlDeepLink();
  });
})();
