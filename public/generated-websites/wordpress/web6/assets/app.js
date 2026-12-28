/* TYPHON KUVUO 4.0 Mini Excavator Hub — Storefront & Configurator Controller */
(function () {
  'use strict';

  // Live Ecwid Store #80100025 Exact Catalog Source of Truth
  const CATALOG = {
    'TYPH-KUVUO4': {
      sku: 'TYPH-KUVUO4',
      id: 801841001,
      price: 33999,
      name: 'TYPHON KUVUO 4.0',
      fullTitle: 'TYPHON KUVUO 4.0 four ton cabin mini excavator w Kubota D1703 Diesel engine Metal Tracks, Boom Swing, AC Heater, Hydraulic Control',
      specs: ['4.0 Ton Class', 'Kubota D1703 Diesel', 'Enclosed Cab A/C & Heat', 'Boom Swing', 'Metal Tracks'],
      supports4TonAttachments: true,
      gallery: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/801841001/5673965913.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/801841001/5673594974.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/801841001/5673596905.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/801841001/5673596929.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/801841001/5673596923.jpg'
      ]
    },
    'TYPH-KUVUO27': {
      sku: 'TYPH-KUVUO27',
      id: 869810726,
      price: 21900,
      name: 'TYPHON KUVUO 2.7',
      fullTitle: 'TYPHON KUVUO 2.7 Mini Excavator Konstructz Series - 2.7 Ton with Kubota D1105, Enclosed Cab A/C & Heater, Retractable Metal Tracks, Full Pilot Controls and 2 Speed Travel',
      specs: ['2.7 Ton Class', 'Kubota D1105 Diesel', 'Enclosed Cab A/C & Heat', 'Retractable Metal Tracks', '2-Speed Travel'],
      supports4TonAttachments: false,
      gallery: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/869810726/6557827748.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/869810726/6557836000.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/869810726/6557830896.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/869810726/6557827714.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/869810726/6557827720.jpg'
      ]
    },
    'TYPH-KUVUO25': {
      sku: 'TYPH-KUVUO25',
      id: 877683286,
      price: 19900,
      name: 'TYPHON KUVUO 2.5',
      fullTitle: 'TYPHON KUVUO 2.5 KONSTRUCTZ Series - 2.5 Ton Open Canopy Mini Excavator EPA Kubota D1105 Diesel Engine with Retractable Steel Tracks and Piston Pump',
      specs: ['2.5 Ton Class', 'Kubota D1105 · 19 HP', 'Open ROPS Canopy', 'Retractable Steel Tracks', 'Piston Pump'],
      supports4TonAttachments: false,
      gallery: [
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/877683286/6405098886.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/877683286/6405091474.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/877683286/6405091480.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/877683286/6405103258.jpg',
        'https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/877683286/6405098874.jpg'
      ]
    },
    'TYPH-4015': { sku: 'TYPH-4015', id: 878693277, price: 2526 },
    'TYPH-4006': { sku: 'TYPH-4006', id: 877815567, price: 1996 },
    'TYPH-4010': { sku: 'TYPH-4010', id: 870844054, price: 2002 }
  };

  // Queue Ecwid calls cleanly if script is still hydrating
  function runWithEcwid(callback) {
    if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
      callback();
      return;
    }
    window._ecwidPendingCalls = window._ecwidPendingCalls || [];
    window._ecwidPendingCalls.push(callback);

    if (!window._ecwidQueueBound) {
      window._ecwidQueueBound = true;
      var poll = setInterval(function () {
        if (window.Ecwid && window.Ecwid.OnAPILoaded && typeof window.Ecwid.OnAPILoaded.add === 'function') {
          clearInterval(poll);
          window.Ecwid.OnAPILoaded.add(function () {
            while (window._ecwidPendingCalls && window._ecwidPendingCalls.length) {
              var fn = window._ecwidPendingCalls.shift();
              try { fn(); } catch (e) {}
            }
          });
        }
      }, 150);
    }
  }

  // Global helper: Open exact Ecwid product inside #ecwid-store (or redirect to shop.html?product=<id>)
  window.openEcwidProduct = function (productId) {
    var storeAnchor = document.getElementById('ecwid-store');
    if (!storeAnchor) {
      window.location.href = 'shop.html?product=' + encodeURIComponent(productId) + '#ecwid-store';
      return;
    }
    storeAnchor.scrollIntoView({ behavior: 'smooth', block: 'start' });
    runWithEcwid(function () {
      window.Ecwid.openPage('product', { id: Number(productId) });
    });
  };

  // Global helper: Search in Store Script
  window.searchEcwidStore = function (keywords) {
    var q = (keywords || '').trim();
    var storeAnchor = document.getElementById('ecwid-store');
    if (!storeAnchor) {
      window.location.href = 'shop.html?search=' + encodeURIComponent(q) + '#ecwid-store';
      return;
    }
    storeAnchor.scrollIntoView({ behavior: 'smooth', block: 'start' });
    runWithEcwid(function () {
      window.Ecwid.openPage('search', { keywords: q });
    });
  };

  // Handle URL query params on shop.html or index.html (?product=... or ?search=...)
  function handleIncomingQueryParams() {
    var params = new URLSearchParams(window.location.search);
    var pid = params.get('product');
    var q = params.get('search');
    if (pid && document.getElementById('ecwid-store')) {
      runWithEcwid(function () {
        window.Ecwid.openPage('product', { id: Number(pid) });
      });
    } else if (q && document.getElementById('ecwid-store')) {
      var input = document.getElementById('store-search-input');
      if (input) input.value = q;
      runWithEcwid(function () {
        window.Ecwid.openPage('search', { keywords: q });
      });
    }
  }

  // Hero Live Configurator
  function initConfigurator() {
    var root = document.getElementById('kuvuo-configurator');
    if (!root) return;

    var state = {
      modelSku: 'TYPH-KUVUO4',
      attachments: {}
    };

    var imgEl = document.getElementById('config-main-img');
    var thumbsEl = document.getElementById('config-thumbs');
    var skuBadgeEl = document.getElementById('config-sku-badge');
    var totalEl = document.getElementById('config-total-price');
    var openBtn = document.getElementById('config-open-store');
    var modelBtns = root.querySelectorAll('.model-btn');
    var attCheckboxes = root.querySelectorAll('.att-checkbox');

    function formatUSD(n) {
      return '$' + Number(n).toLocaleString('en-US');
    }

    function render() {
      var model = CATALOG[state.modelSku];
      if (!model) return;

      skuBadgeEl.textContent = model.sku;
      imgEl.src = model.gallery[0];
      imgEl.alt = model.fullTitle;

      // Render thumbnails
      thumbsEl.innerHTML = '';
      model.gallery.forEach(function (url, idx) {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'config-thumb' + (idx === 0 ? ' active' : '');
        btn.setAttribute('aria-label', model.name + ' view ' + (idx + 1));
        btn.innerHTML = '<img src="' + url + '" alt="' + model.name + ' view ' + (idx + 1) + '" loading="lazy">';
        btn.addEventListener('click', function () {
          imgEl.src = url;
          thumbsEl.querySelectorAll('.config-thumb').forEach(function (b) { b.classList.remove('active'); });
          btn.classList.add('active');
        });
        thumbsEl.appendChild(btn);
      });

      // Attachment compatibility (4-ton attachments apply to KUVUO 4.0)
      var total = model.price;
      attCheckboxes.forEach(function (cb) {
        var label = cb.closest('.att-toggle');
        var sku = cb.value;
        if (!model.supports4TonAttachments) {
          cb.checked = false;
          cb.disabled = true;
          state.attachments[sku] = false;
          label.classList.add('disabled');
          label.classList.remove('checked');
        } else {
          cb.disabled = false;
          label.classList.remove('disabled');
          if (cb.checked) {
            total += CATALOG[sku].price;
            label.classList.add('checked');
          } else {
            label.classList.remove('checked');
          }
        }
      });

      totalEl.textContent = formatUSD(total);
      openBtn.setAttribute('data-product-id', model.id);
    }

    modelBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        modelBtns.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        state.modelSku = btn.getAttribute('data-sku');
        render();
      });
    });

    attCheckboxes.forEach(function (cb) {
      cb.addEventListener('change', function () {
        state.attachments[cb.value] = cb.checked;
        render();
      });
    });

    openBtn.addEventListener('click', function () {
      var pid = openBtn.getAttribute('data-product-id');
      window.openEcwidProduct(pid);
    });

    render();
  }

  // Interactive Field Showcase Cinema Reel
  function initCinemaReel() {
    var wrap = document.getElementById('field-cinema');
    if (!wrap) return;

    var imgs = wrap.querySelectorAll('.cinema-img');
    var btns = wrap.querySelectorAll('.chapter-btn');
    var titleEl = document.getElementById('cinema-title');
    var descEl = document.getElementById('cinema-desc');
    var playBtn = document.getElementById('cinema-play-toggle');

    var chapters = [
      {
        title: '4-Ton Excavation Force with Swing Boom Precision',
        desc: 'Powered by the EPA Kubota D1703 diesel engine, the KUVUO 4.0 trenches tight utility corridors and residential foundations with zero compromises.'
      },
      {
        title: 'All-Weather Enclosed Cabin with A/C & Heater',
        desc: 'Full hydraulic pilot controls, panoramic glazing, and climate control keep operators productive across 10-hour commercial shifts.'
      },
      {
        title: 'Commercial Grade Attachments Ready to Ship',
        desc: 'Pair your KUVUO 4.0 with our 800 mm hydraulic tilting bucket, heavy-duty log grapple, or 48-inch hydraulic hedge trimmer.'
      }
    ];

    var current = 0;
    var playing = true;
    var timer = null;

    function activate(idx) {
      current = idx % chapters.length;
      imgs.forEach(function (im, i) { im.classList.toggle('active', i === current); });
      btns.forEach(function (b, i) { b.classList.toggle('active', i === current); });
      titleEl.textContent = chapters[current].title;
      descEl.textContent = chapters[current].desc;
    }

    function startAuto() {
      stopAuto();
      timer = setInterval(function () {
        activate(current + 1);
      }, 5200);
    }

    function stopAuto() {
      if (timer) clearInterval(timer);
      timer = null;
    }

    btns.forEach(function (btn, idx) {
      btn.addEventListener('click', function () {
        activate(idx);
        if (playing) startAuto();
      });
    });

    if (playBtn) {
      playBtn.addEventListener('click', function () {
        playing = !playing;
        playBtn.textContent = playing ? 'PAUSE REEL' : 'PLAY REEL';
        if (playing) startAuto(); else stopAuto();
      });
    }

    activate(0);
    startAuto();
  }

  // Product Cards: Gallery thumbnail switcher + Category filters + Ecwid openPage triggers
  function initProductCards() {
    document.querySelectorAll('.product-card').forEach(function (card) {
      var mainImg = card.querySelector('.product-main-img');
      var thumbs = card.querySelectorAll('.product-thumb-btn');
      thumbs.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var src = btn.getAttribute('data-src');
          if (mainImg && src) mainImg.src = src;
          thumbs.forEach(function (t) { t.classList.remove('active'); });
          btn.classList.add('active');
        });
      });
    });

    // Category filter tabs
    var tabs = document.querySelectorAll('.filter-tab');
    var cards = document.querySelectorAll('.product-card[data-category]');
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var cat = tab.getAttribute('data-filter');
        tabs.forEach(function (t) { t.classList.remove('active'); });
        tab.classList.add('active');
        cards.forEach(function (c) {
          var match = (cat === 'all' || c.getAttribute('data-category') === cat);
          c.style.display = match ? 'flex' : 'none';
        });
      });
    });

    // Delegate Ecwid product open buttons
    document.addEventListener('click', function (e) {
      var trigger = e.target.closest('[data-ecwid-product]');
      if (!trigger) return;
      e.preventDefault();
      var pid = trigger.getAttribute('data-ecwid-product');
      window.openEcwidProduct(pid);
    });
  }

  // Search-in-Script Form + Quick Chips
  function initStoreSearch() {
    var form = document.getElementById('store-search-form');
    var input = document.getElementById('store-search-input');
    if (form && input) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        window.searchEcwidStore(input.value);
      });
    }

    document.querySelectorAll('[data-search-chip]').forEach(function (chip) {
      chip.addEventListener('click', function () {
        var kw = chip.getAttribute('data-search-chip');
        if (input) input.value = kw;
        window.searchEcwidStore(kw);
      });
    });
  }

  // Mobile Menu
  function initMobileNav() {
    var toggle = document.getElementById('mobile-nav-toggle');
    var nav = document.getElementById('primary-nav');
    if (!toggle || !nav) return;
    toggle.addEventListener('click', function () {
      nav.classList.toggle('open');
    });
  }

  // Smooth 60fps Scroll Reveals
  function initReveals() {
    var els = document.querySelectorAll('.reveal');
    if (!('IntersectionObserver' in window)) {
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
    }, { threshold: 0.12 });
    els.forEach(function (el) { io.observe(el); });
  }

  // Contact Form Feedback
  function initContactForm() {
    var form = document.getElementById('quote-contact-form');
    if (!form) return;
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var status = document.getElementById('contact-form-status');
      if (status) {
        status.textContent = 'Request received. Our Commerce, CA sales desk will contact you within 1 business hour, or call +1 (213) 214-2203.';
        status.style.display = 'block';
      }
      form.reset();
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initConfigurator();
    initCinemaReel();
    initProductCards();
    initStoreSearch();
    initMobileNav();
    initReveals();
    initContactForm();
    handleIncomingQueryParams();
  });
})();
