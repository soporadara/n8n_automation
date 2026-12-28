<?php /* Template Name: KIUQ Storefront Home */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TYPHON KUVUO 4.0 Mini Excavator Hub | Commercial Skid Steers, Track Loaders &amp; Mini Excavators USA</title>
    <meta name="description" content="Shop Kubota-powered mini skid steers, compact track loaders &amp; mini excavators at TYPHON KUVUO 4.0 Mini Excavator Hub. 1-year commercial warranty &amp; 48-state USA delivery." />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet" />
    <link rel="preconnect" href="https://app.ecwid.com" crossorigin />
    <link rel="preconnect" href="https://images.ecwid-shopping.com" crossorigin />
    <script>
        window.ec = window.ec || {};
        window.ec.config = window.ec.config || {};
        window.ec.config.storefrontUrls = window.ec.config.storefrontUrls || {};
        window.ec.config.storefrontUrls.cleanUrls = true;
        window.ecwid_script_defer = true;
        window.ecwid_dynamic_widgets = true;
    </script>
    <script data-cfasync="false" src="https://app.ecwid.com/script.js?80100025&data_platform=code" charset="utf-8" async></script>
    <style>
        :root {
            --accent: #8c6f38;
            --bg-dark: #26392c;
            --bg-panel: #0b1222;
            --bg-light: #f8faf9;
            --ink: #0a0f1c;
            --muted: #64748b;
            --border: rgba(15, 23, 42, 0.09);
            --border-dark: rgba(255, 255, 255, 0.1);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; background: #ffffff; color: var(--ink); line-height: 1.55; -webkit-font-smoothing: antialiased; overflow-x: hidden; }
        h1, h2, h3, .display { font-family: 'Outfit', 'Inter', sans-serif; letter-spacing: -0.03em; }

        /* Floating Pill Header */
        .nav-shell { position: fixed; top: 16px; left: 0; right: 0; z-index: 60; padding: 0 20px; pointer-events: none; }
        .nav-pill { pointer-events: auto; max-width: 1180px; margin: 0 auto; background: rgba(7, 12, 24, 0.78); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.12); border-radius: 999px; padding: 10px 14px 10px 20px; display: flex; align-items: center; justify-content: space-between; gap: 16px; box-shadow: 0 20px 50px -15px rgba(0,0,0,0.55); }
        .brand { display: flex; align-items: center; gap: 10px; color: #fff; text-decoration: none; }
        .brand-mark { width: 32px; height: 32px; border-radius: 999px; background: var(--accent); color: #050914; font-weight: 800; font-size: 13px; display: grid; place-items: center; }
        .brand-name { font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 15px; letter-spacing: -0.02em; }
        .nav-links { display: flex; align-items: center; gap: 26px; }
        .nav-links a { color: #cbd5e1; text-decoration: none; font-size: 13px; font-weight: 500; transition: color .15s; }
        .nav-links a:hover { color: #fff; }
        .nav-btn { background: #fff; color: #050914; padding: 9px 18px; border-radius: 999px; font-size: 12.5px; font-weight: 700; text-decoration: none; transition: transform .15s, background .15s; }
        .nav-btn:hover { background: var(--accent); transform: translateY(-1px); }
        @media (max-width: 820px) { .nav-links { display: none; } }

        /* Next-Gen Dark Studio Hero with Blueprint Grid & Floating Studio Cutout */
        .hero { position: relative; min-height: 100vh; background: var(--bg-dark); color: #fff; display: flex; flex-direction: column; justify-content: center; padding: 118px 24px 56px; overflow: hidden; }
        .hero-grid-bg { position: absolute; inset: 0; background-image: linear-gradient(rgba(255,255,255,0.035) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.035) 1px, transparent 1px); background-size: 56px 56px; mask-image: radial-gradient(ellipse 80% 70% at 50% 45%, #000 35%, transparent 100%); -webkit-mask-image: radial-gradient(ellipse 80% 70% at 50% 45%, #000 35%, transparent 100%); pointer-events: none; }
        .hero-glow { position: absolute; width: 780px; height: 780px; border-radius: 999px; background: radial-gradient(circle, rgba(245,158,11,0.18) 0%, rgba(14,165,233,0.08) 42%, transparent 72%); top: 48%; left: 50%; transform: translate(-50%, -46%); pointer-events: none; filter: blur(18px); }
        .hero-inner { position: relative; z-index: 2; max-width: 1220px; width: 100%; margin: 0 auto; display: grid; grid-template-columns: 1.05fr 1fr; gap: 36px; align-items: center; }
        @media (max-width: 960px) { .hero-inner { grid-template-columns: 1fr; text-align: center; } }
        .hero-tag { display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 999px; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12); font-size: 11.5px; font-weight: 600; color: #e2e8f0; margin-bottom: 20px; }
        .hero-tag i { width: 7px; height: 7px; border-radius: 999px; background: #10b981; display: inline-block; box-shadow: 0 0 10px #10b981; }
        .hero h1 { font-size: clamp(38px, 5.2vw, 66px); font-weight: 700; line-height: 1.02; color: #fff; margin-bottom: 18px; }
        .hero h1 span { color: var(--accent); }
        .hero-sub { font-size: 16px; color: #94a3b8; max-width: 520px; margin-bottom: 28px; }
        @media (max-width: 960px) { .hero-sub { margin-left: auto; margin-right: auto; } }
        .hero-ctas { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 34px; }
        @media (max-width: 960px) { .hero-ctas { justify-content: center; } }
        .btn-accent { display: inline-flex; align-items: center; gap: 8px; padding: 13px 26px; border-radius: 999px; background: var(--accent); color: #050914; font-weight: 700; font-size: 13.5px; text-decoration: none; border: none; cursor: pointer; transition: transform .15s, box-shadow .15s; box-shadow: 0 14px 34px -8px rgba(245,158,11,0.5); }
        .btn-accent:hover { transform: translateY(-2px); }
        .btn-glass { display: inline-flex; align-items: center; gap: 8px; padding: 13px 24px; border-radius: 999px; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.18); color: #fff; font-weight: 600; font-size: 13.5px; text-decoration: none; cursor: pointer; transition: background .15s; }
        .btn-glass:hover { background: rgba(255,255,255,0.12); }

        .hero-stage { position: relative; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .hero-machine { width: 100%; max-width: 600px; height: auto; filter: drop-shadow(0 36px 42px rgba(0,0,0,0.75)); animation: floatY 6s ease-in-out infinite; }
        @keyframes floatY { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
        .hero-telemetry { position: relative; z-index: 2; max-width: 1220px; width: 100%; margin: 44px auto 0; padding-top: 26px; border-top: 1px solid var(--border-dark); display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
        @media (max-width: 720px) { .hero-telemetry { grid-template-columns: repeat(2, 1fr); } }
        .tel-val { font-family: 'Space Grotesk', sans-serif; font-size: 24px; font-weight: 700; color: #fff; }
        .tel-lbl { font-size: 12px; color: #94a3b8; margin-top: 2px; }

        /* Section Shell */
        .wrap { max-width: 1220px; margin: 0 auto; padding: 88px 24px; }
        .sec-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 20px; margin-bottom: 44px; }
        .sec-kicker { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.14em; color: #d97706; margin-bottom: 8px; }
        .sec-title { font-size: clamp(28px, 3.6vw, 44px); font-weight: 700; line-height: 1.08; color: var(--ink); }
        .sec-desc { font-size: 14.5px; color: var(--muted); max-width: 440px; }

        /* Interactive 4-Color Studio Configurator (Happy Machinery Style) */
        .config-band { background: var(--bg-light); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); }
        .config-shell { background: #fff; border: 1px solid var(--border); border-radius: 28px; padding: 40px; display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 40px; align-items: center; box-shadow: 0 24px 60px -30px rgba(15,23,42,0.16); }
        @media (max-width: 900px) { .config-shell { grid-template-columns: 1fr; padding: 24px; } }
        .pedestal { position: relative; background: radial-gradient(circle at 50% 48%, #ffffff 0%, #eef2f7 72%, #e2e8f0 100%); border-radius: 22px; padding: 32px; min-height: 390px; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .pedestal::after { content: ''; position: absolute; bottom: 26px; width: 64%; height: 22px; background: radial-gradient(ellipse, rgba(15,23,42,0.22) 0%, transparent 72%); filter: blur(4px); }
        .pedestal img { position: relative; z-index: 2; max-width: 92%; max-height: 330px; object-fit: contain; transition: opacity .25s ease, transform .3s ease; }
        .swatch-row { display: flex; align-items: center; gap: 12px; margin: 20px 0 24px; }
        .swatch { width: 42px; height: 42px; border-radius: 999px; border: 3px solid transparent; cursor: pointer; transition: transform .15s, box-shadow .15s; box-shadow: inset 0 2px 4px rgba(255,255,255,0.45), 0 4px 10px rgba(0,0,0,0.14); }
        .swatch.active { border-color: #050914; transform: scale(1.12); box-shadow: 0 0 0 3px #fff, 0 0 0 5px #050914; }
        .ed-specs { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin: 18px 0 24px; }
        .ed-spec { background: var(--bg-light); border-radius: 12px; padding: 10px 14px; font-size: 12.5px; font-weight: 600; color: #1e293b; }

        /* Interactive Blueprint Engineering Hotspot Stage (V900Showcase Style) */
        .blueprint-band { background: var(--bg-dark); color: #fff; padding: 88px 24px; }
        .bp-inner { max-width: 1220px; margin: 0 auto; }
        .bp-tabs { display: inline-flex; background: rgba(255,255,255,0.06); border: 1px solid var(--border-dark); border-radius: 999px; padding: 4px; gap: 4px; }
        .bp-tab { background: transparent; border: none; color: #94a3b8; padding: 9px 18px; border-radius: 999px; font-size: 12.5px; font-weight: 600; cursor: pointer; transition: all .15s; }
        .bp-tab.active { background: var(--accent); color: #050914; font-weight: 700; }
        .bp-grid { display: grid; grid-template-columns: 1.25fr 0.75fr; gap: 28px; align-items: center; margin-top: 32px; }
        @media (max-width: 920px) { .bp-grid { grid-template-columns: 1fr; } }
        .bp-canvas { position: relative; border-radius: 24px; overflow: hidden; border: 1px solid var(--border-dark); background: #0b1222; aspect-ratio: 16 / 10; }
        .bp-canvas img { width: 100%; height: 100%; object-fit: cover; display: block; opacity: 0.92; }
        .pin { position: absolute; width: 32px; height: 32px; border-radius: 999px; background: rgba(5,9,20,0.86); border: 2px solid var(--accent); color: #fff; font-size: 11px; font-weight: 800; display: grid; place-items: center; cursor: pointer; transform: translate(-50%, -50%); transition: transform .15s, background .15s; box-shadow: 0 0 0 6px rgba(245,158,11,0.22); }
        .pin:hover, .pin.active { background: var(--accent); color: #050914; transform: translate(-50%, -50%) scale(1.18); box-shadow: 0 0 0 10px rgba(245,158,11,0.35); }
        .bp-cards { display: grid; gap: 12px; }
        .bp-card { background: rgba(255,255,255,0.04); border: 1px solid var(--border-dark); border-radius: 16px; padding: 16px 18px; cursor: pointer; transition: all .15s; }
        .bp-card.active, .bp-card:hover { background: rgba(245,158,11,0.1); border-color: rgba(245,158,11,0.55); }
        .bp-card-head { display: flex; align-items: center; gap: 10px; margin-bottom: 4px; }
        .bp-num { font-family: 'Space Grotesk', sans-serif; font-size: 12px; font-weight: 700; color: var(--accent); }
        .bp-card h4 { font-size: 14.5px; font-weight: 700; color: #fff; }
        .bp-card p { font-size: 12.5px; color: #94a3b8; }

        /* Studio Fleet Grid (4 Machines × 5 Interactive Angles + Quick Inspect Modal) */
        .fleet-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 28px; }
        @media (max-width: 880px) { .fleet-grid { grid-template-columns: 1fr; } }
        .f-card { background: #fff; border: 1px solid var(--border); border-radius: 24px; overflow: hidden; display: flex; flex-direction: column; transition: transform .2s, box-shadow .2s; }
        .f-card:hover { transform: translateY(-4px); box-shadow: 0 28px 60px -28px rgba(15,23,42,0.2); }
        .f-stage { position: relative; background: radial-gradient(circle at 50% 45%, #ffffff 0%, #f1f5f9 100%); aspect-ratio: 16 / 10; display: flex; align-items: center; justify-content: center; overflow: hidden; cursor: pointer; }
        .f-stage img.is-contain { width: 88%; height: 88%; object-fit: contain; transition: transform .35s ease; }
        .f-stage img.is-cover { width: 100%; height: 100%; object-fit: cover; transition: transform .35s ease; }
        .f-card:hover .f-stage img { transform: scale(1.04); }
        .f-badge { position: absolute; top: 14px; left: 14px; background: #050914; color: #fff; padding: 5px 12px; border-radius: 999px; font-size: 10.5px; font-weight: 700; }
        .f-thumbs { display: grid; grid-template-columns: repeat(5, 1fr); gap: 6px; padding: 10px 14px; background: #f8fafc; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); }
        .f-thumb { width: 100%; aspect-ratio: 16 / 11; object-fit: cover; border-radius: 8px; cursor: pointer; border: 2px solid transparent; opacity: 0.65; transition: all .15s; background: #fff; }
        .f-thumb:hover, .f-thumb.active { border-color: #050914; opacity: 1; }
        .f-body { padding: 22px 24px 24px; flex: 1; display: flex; flex-direction: column; gap: 14px; }
        .f-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; }
        .f-cat { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: #d97706; }
        .f-name { font-size: 20px; font-weight: 700; color: var(--ink); line-height: 1.2; margin-top: 2px; }
        .f-price { font-family: 'Space Grotesk', sans-serif; font-size: 24px; font-weight: 700; color: var(--ink); white-space: nowrap; }
        .f-specs { display: flex; flex-wrap: wrap; gap: 6px; }
        .f-spec { background: var(--bg-light); border: 1px solid var(--border); padding: 5px 10px; border-radius: 8px; font-size: 11.5px; font-weight: 600; color: #334155; }
        .f-actions { display: grid; grid-template-columns: 1fr 1.3fr; gap: 10px; margin-top: auto; padding-top: 6px; }
        .f-btn-sec { padding: 11px 14px; border-radius: 12px; background: var(--bg-light); border: 1px solid var(--border); color: var(--ink); font-size: 12.5px; font-weight: 700; cursor: pointer; }
        .f-btn-sec:hover { background: #e2e8f0; }
        .f-btn-pri { padding: 11px 14px; border-radius: 12px; background: #050914; border: none; color: #fff; font-size: 12.5px; font-weight: 700; cursor: pointer; transition: background .15s; }
        .f-btn-pri:hover { background: var(--accent); color: #050914; }

        /* Quick-Inspect Modal */
        .modal-bg { position: fixed; inset: 0; z-index: 90; background: rgba(5,9,20,0.78); backdrop-filter: blur(10px); display: none; align-items: center; justify-content: center; padding: 20px; }
        .modal-bg.open { display: flex; }
        .modal-box { background: #fff; border-radius: 24px; max-width: 860px; width: 100%; overflow: hidden; display: grid; grid-template-columns: 1.1fr 0.9fr; box-shadow: 0 32px 80px rgba(0,0,0,0.45); }
        @media (max-width: 760px) { .modal-box { grid-template-columns: 1fr; max-height: 90vh; overflow-y: auto; } }
        .modal-media { background: #f1f5f9; padding: 24px; display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 12px; }
        .modal-media img { max-width: 100%; max-height: 300px; object-fit: contain; border-radius: 12px; }
        .modal-info { padding: 28px; display: flex; flex-direction: column; gap: 12px; }

        /* Embedded Ecwid Store */
        .store-wrap { background: var(--bg-light); border-top: 1px solid var(--border); }
        .store-card { background: #fff; border: 1px solid var(--border); border-radius: 24px; padding: 32px; box-shadow: 0 20px 50px -28px rgba(15,23,42,0.12); }

        /* Footer */
        footer { background: var(--bg-dark); color: #94a3b8; padding: 56px 24px 32px; }
        .foot-inner { max-width: 1220px; margin: 0 auto; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 24px; padding-bottom: 28px; border-bottom: 1px solid var(--border-dark); }
        .foot-bottom { max-width: 1220px; margin: 20px auto 0; display: flex; flex-wrap: wrap; justify-content: space-between; font-size: 12px; }
        
                    body { background: #ffffff; color: #0f172a; }
                    .nav-shell { top: 14px; }
                    .nav-pill { background: rgba(38, 57, 44, 0.94); border: 1px solid rgba(140, 111, 56, 0.35); }
                    .brand-mark, .nav-btn { background: #8c6f38; color: #ffffff; }
                    .hero { background: linear-gradient(135deg, #1a261e 0%, #26392c 60%, #1d2d22 100%); }
                    .hero-tag { background: rgba(140,111,56,0.18); border-color: rgba(140,111,56,0.45); color: #f3d79e; }
                    .btn-accent { background: #8c6f38; color: #ffffff; box-shadow: 0 14px 30px -8px rgba(140,111,56,0.45); }
                    .sec-kicker, .f-cat { color: #8c6f38; }
                    .f-card { background: #ffffff; border: 1px solid rgba(0,0,0,0.08); }
                    .f-card:hover { border-color: rgba(140,111,56,0.35); box-shadow: 0 14px 28px rgba(0,0,0,0.07); }
                    .blueprint-band, footer { background: #1a261e; }
                
    </style>
</head>
<body>
    <!-- Floating Pill Navigation -->
    <div class="nav-shell">
        <header class="nav-pill">
            <a href="#" class="brand">
                <div class="brand-mark">KQ</div>
                <span class="brand-name">TYPHON KUVUO 4.0 Mini Excavator Hub</span>
            </a>
            <nav class="nav-links">
                <a href="index.html">Home</a><a href="#fleet">Featured Fleet</a><a href="shop.html">All Equipment</a><a href="blog.html">Buying Guides</a><a href="about.html">About</a><a href="contact.html">Contact</a>
            </nav>
            <a href="shop.html" class="nav-btn">Shop All Equipment →</a>
        </header>
    </div>

    <!-- Full-Viewport Dark Studio Hero -->
    <section class="hero">
        <div class="hero-grid-bg"></div>
        <div class="hero-glow"></div>
        <div class="hero-inner">
            <div>
                <div class="hero-tag"><i></i> USA Warehouse Stock · 48-State Freight · 1-Year Warranty</div>
                <h1>KUVUO.<span> Built to Dig.</span></h1>
                <p class="hero-sub">EPA-certified Kubota diesel compact mini excavator with hydraulic thumb, dual auxiliary lines, and direct USA warehouse delivery.</p>
                <div class="hero-ctas">
                    <a href="#fleet" class="btn-accent">Explore Flagship Fleet ↓</a>
                    <a href="#configurator" class="btn-glass">Interactive Color Studio</a>
                </div>
            </div>
            <div class="hero-stage">
                <img src="https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/877683286/6405098886.jpg" alt="TYPHON KUVUO 4.0 Mini Excavator Hub Studio Fleet" class="hero-machine" />
            </div>
        </div>
        <div class="hero-telemetry">
            <div><div class="tel-val">4.9 ★</div><div class="tel-lbl">128+ Verified Contractors</div></div>
            <div><div class="tel-val">25–50 HP</div><div class="tel-lbl">EPA Kubota Diesel Power</div></div>
            <div><div class="tel-val">48 States</div><div class="tel-lbl">Insured Nationwide Freight</div></div>
            <div><div class="tel-val">1-Year</div><div class="tel-lbl">Commercial Parts Warranty</div></div>
        </div>
    </section>

    <!-- Interactive 4-Color Studio Configurator -->
    <section class="config-band" id="configurator">
        <div class="wrap">
            <div class="sec-head">
                <div>
                    <div class="sec-kicker">Interactive Color Studio</div>
                    <h2 class="sec-title">TYPHON STOMP V900 Lineup</h2>
                </div>
                <p class="sec-desc">Switch between all 4 commercial paint editions live. Same 25 HP Kubota D1105 diesel power and universal quick-attach plate.</p>
            </div>
            <div class="config-shell">
                <div class="pedestal">
                    <img id="cfg-img" src="/generated-websites/_assets/loader-yellow.png" alt="STOMP V900 Edition" />
                </div>
                <div>
                    <span id="cfg-code" style="background:#fef3c7;color:#92400e;padding:4px 12px;border-radius:999px;font-size:11px;font-weight:800;">V900Y · SAFETY YELLOW</span>
                    <h3 id="cfg-title" style="font-size:28px;margin-top:12px;color:#0a0f1c;">STOMP V900Y Track Loader</h3>
                    <div style="font-family:'Space Grotesk',sans-serif;font-size:32px;font-weight:700;margin-top:4px;">$12,900 <span style="font-size:12px;font-weight:600;color:#059669;">In Stock · USA</span></div>
                    <div class="swatch-row">
                        <button type="button" class="swatch active" style="background:#eab308;" title="Safety Yellow" onclick="setColor('yellow', this)"></button>
                        <button type="button" class="swatch" style="background:#dc2626;" title="Crimson Red" onclick="setColor('red', this)"></button>
                        <button type="button" class="swatch" style="background:#2563eb;" title="Cobalt Blue" onclick="setColor('blue', this)"></button>
                        <button type="button" class="swatch" style="background:#3f6212;" title="Army Green" onclick="setColor('green', this)"></button>
                    </div>
                    <div class="ed-specs">
                        <div class="ed-spec">25 HP Kubota D1105 Diesel</div>
                        <div class="ed-spec">900 lb Operating Lift</div>
                        <div class="ed-spec">3.8 PSI Low Ground Pressure</div>
                        <div class="ed-spec">Universal Quick-Attach</div>
                    </div>
                    <a href="#ecwid-store" class="btn-accent" style="width:100%;justify-content:center;">Order This Edition in Live Store →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Engineering Blueprint Hotspot Inspector -->
    <section class="blueprint-band" id="engineering">
        <div class="bp-inner">
            <div class="sec-head" style="margin-bottom:20px;">
                <div>
                    <div class="sec-kicker" style="color:var(--accent);">Interactive Engineering Blueprint</div>
                    <h2 class="sec-title" style="color:#fff;">Click Any Pin to Inspect Specs</h2>
                </div>
                <div class="bp-tabs">
                    <button type="button" class="bp-tab active" onclick="setBp('track', this)">Triangular Tracks</button>
                    <button type="button" class="bp-tab" onclick="setBp('engine', this)">Kubota D1105 Engine</button>
                </div>
            </div>
            <div class="bp-grid">
                <div class="bp-canvas" id="bp-canvas">
                    <img id="bp-img" src="/generated-websites/_assets/v900-triangular-track-system.webp" alt="Engineering Blueprint" />
                    <div id="bp-pins"></div>
                </div>
                <div class="bp-cards" id="bp-cards"></div>
            </div>
        </div>
    </section>

    <!-- Flagship Studio Fleet (4 Machines × 5 Interactive Angles) -->
    <section class="wrap" id="fleet">
        <div class="sec-head">
            <div>
                <div class="sec-kicker">Featured USA Inventory · Class 1</div>
                <h2 class="sec-title">Inspect Every Machine From 5 Angles</h2>
            </div>
            <p class="sec-desc">Click any thumbnail to switch angles, click Quick Inspect for full specs, or jump directly to checkout in the live store.</p>
        </div>
        <div class="fleet-grid" id="product-grid"></div>
    </section>

    <!-- Technical Specs Comparison Matrix (Long-Form Real Site Content) -->
    <section class="wrap" id="specs" style="padding-top:16px;">
        <div class="sec-head">
            <div>
                <div class="sec-kicker">Full Engineering Comparison</div>
                <h2 class="sec-title">Compare Flagship Machine Specs Side-by-Side</h2>
            </div>
            <p class="sec-desc">Verified operating weight, EPA diesel horsepower, hydraulic flow, and warranty coverage across our core USA lineup.</p>
        </div>
        <div style="overflow-x:auto;background:#fff;border:1px solid var(--border);border-radius:20px;box-shadow:0 20px 50px -28px rgba(15,23,42,0.12);">
            <table style="width:100%;border-collapse:collapse;text-align:left;font-size:13px;">
                <thead style="background:#050914;color:#fff;">
                    <tr>
                        <th style="padding:16px 20px;">Model</th>
                        <th style="padding:16px 20px;">Operating Weight</th>
                        <th style="padding:16px 20px;">Engine / Power</th>
                        <th style="padding:16px 20px;">Lift / Dig Rating</th>
                        <th style="padding:16px 20px;">Hydraulics &amp; Coupler</th>
                        <th style="padding:16px 20px;text-align:right;">Direct Price</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom:1px solid var(--border);"><td style="padding:15px 20px;font-weight:700;">TYPHON STOMP V900</td><td style="padding:15px 20px;">1,400 kg (3,086 lb)</td><td style="padding:15px 20px;">25 HP Kubota D1105 Diesel</td><td style="padding:15px 20px;">900 lb Operating Lift</td><td style="padding:15px 20px;">Aux Quick-Attach · 3.8 PSI Tracks</td><td style="padding:15px 20px;text-align:right;font-weight:800;">$12,900</td></tr>
                    <tr style="border-bottom:1px solid var(--border);background:#f8fafc;"><td style="padding:15px 20px;font-weight:700;">TYPHON TERROR III PROPACT</td><td style="padding:15px 20px;">2,700 kg (6,000 lb)</td><td style="padding:15px 20px;">25 HP Kubota D1105 Diesel</td><td style="padding:15px 20px;">2.85 m Dig Depth</td><td style="padding:15px 20px;">Pilot Joysticks · Enclosed ROPS</td><td style="padding:15px 20px;text-align:right;font-weight:800;">$19,800</td></tr>
                    <tr style="border-bottom:1px solid var(--border);"><td style="padding:15px 20px;font-weight:700;">TYPHON TITAN 920 Loader</td><td style="padding:15px 20px;">3,800 kg (8,377 lb)</td><td style="padding:15px 20px;">50 HP 4-Cyl Diesel</td><td style="padding:15px 20px;">0.8 m³ Bucket · 4WD</td><td style="padding:15px 20px;">Hydraulic Quick-Coupler</td><td style="padding:15px 20px;text-align:right;font-weight:800;">$16,500</td></tr>
                    <tr style="background:#f8fafc;"><td style="padding:15px 20px;font-weight:700;">TYPHON VIGOR 30 Forklift</td><td style="padding:15px 20px;">4,350 kg</td><td style="padding:15px 20px;">Commercial Diesel / Electric</td><td style="padding:15px 20px;">3,000 kg · 4.5 m Mast</td><td style="padding:15px 20px;">3-Stage Mast + Side-Shift</td><td style="padding:15px 20px;text-align:right;font-weight:800;">$14,900</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Universal Quick-Attach Implements & Attachments -->
    <section class="config-band" id="attachments">
        <div class="wrap">
            <div class="sec-head">
                <div>
                    <div class="sec-kicker">Universal Quick-Attach Ecosystem</div>
                    <h2 class="sec-title">Compatible Hydraulic Attachments</h2>
                </div>
                <p class="sec-desc">Swap buckets, augers, forks, and breakers in under 60 seconds with standard universal skid-steer &amp; mini excavator couplers.</p>
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px;">
                <div style="background:#fff;border:1px solid var(--border);border-radius:18px;padding:22px;"><div class="f-cat">Drilling</div><h3 style="font-size:17px;margin:4px 0 8px;">Hydraulic Post-Hole Auger</h3><p style="font-size:13px;color:var(--muted);">Heavy-duty planetary drive with 6", 9", and 12" rock/soil bits for fencing, decks, and commercial footing holes.</p></div>
                <div style="background:#fff;border:1px solid var(--border);border-radius:18px;padding:22px;"><div class="f-cat">Material Handling</div><h3 style="font-size:17px;margin:4px 0 8px;">4-in-1 Multi-Purpose Bucket</h3><p style="font-size:13px;color:var(--muted);">Grade, doze, grapple, and dump with dual hydraulic cylinders and replaceable hardened cutting edge.</p></div>
                <div style="background:#fff;border:1px solid var(--border);border-radius:18px;padding:22px;"><div class="f-cat">Logistics</div><h3 style="font-size:17px;margin:4px 0 8px;">42" Forged Pallet Forks</h3><p style="font-size:13px;color:var(--muted);">High-visibility brick guard carriage rated up to 2,500 lb for unloading pallets, lumber, and stone crates.</p></div>
                <div style="background:#fff;border:1px solid var(--border);border-radius:18px;padding:22px;"><div class="f-cat">Trenching</div><h3 style="font-size:17px;margin:4px 0 8px;">36" Chain Utility Trencher</h3><p style="font-size:13px;color:var(--muted);">Clean irrigation, fiber, and electrical trenches in compacted clay with side-discharge auger spoil clearing.</p></div>
                <div style="background:#fff;border:1px solid var(--border);border-radius:18px;padding:22px;"><div class="f-cat">Demolition</div><h3 style="font-size:17px;margin:4px 0 8px;">Hydraulic Concrete Breaker</h3><p style="font-size:13px;color:var(--muted);">Nitrogen-charged impact hammer for breaking driveways, slabs, and rocky trench beds with moil &amp; chisel points.</p></div>
                <div style="background:#fff;border:1px solid var(--border);border-radius:18px;padding:22px;"><div class="f-cat">Land Clearing</div><h3 style="font-size:17px;margin:4px 0 8px;">Root &amp; Brush Grapple Rake</h3><p style="font-size:13px;color:var(--muted);">Sift soil while clamping logs, brush piles, and storm debris cleanly for fast landscaping cleanup.</p></div>
            </div>
        </div>
    </section>

    <!-- 48-State USA Freight & Verified Contractor Reviews -->
    <section class="wrap" id="delivery">
        <div class="sec-head">
            <div>
                <div class="sec-kicker">Direct Logistics &amp; Proof</div>
                <h2 class="sec-title">48-State Freight Delivery &amp; Contractor Reviews</h2>
            </div>
            <p class="sec-desc">Every unit passes pre-delivery hydraulic &amp; engine QC before insured dispatch from our US hubs.</p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:36px;">
            <div style="background:var(--bg-light);border:1px solid var(--border);border-radius:16px;padding:20px;"><div class="f-cat">Step 01</div><h4 style="font-size:16px;margin:4px 0 6px;">Pre-Ship QC Check</h4><p style="font-size:12.5px;color:var(--muted);">Full fluid check, hydraulic pressure test, and cold-start verification before crating.</p></div>
            <div style="background:var(--bg-light);border:1px solid var(--border);border-radius:16px;padding:20px;"><div class="f-cat">Step 02</div><h4 style="font-size:16px;margin:4px 0 6px;">2–3 Day Dispatch</h4><p style="font-size:12.5px;color:var(--muted);">Insured LTL or flatbed freight booked with live tracking and appointment call ahead.</p></div>
            <div style="background:var(--bg-light);border:1px solid var(--border);border-radius:16px;padding:20px;"><div class="f-cat">Step 03</div><h4 style="font-size:16px;margin:4px 0 6px;">Jobsite / Dock Drop</h4><p style="font-size:12.5px;color:var(--muted);">Deliver directly to commercial docks, farms, or residential addresses with liftgate support.</p></div>
            <div style="background:var(--bg-light);border:1px solid var(--border);border-radius:16px;padding:20px;"><div class="f-cat">Step 04</div><h4 style="font-size:16px;margin:4px 0 6px;">1-Year USA Support</h4><p style="font-size:12.5px;color:var(--muted);">Stocked filters, seals, rubber tracks, and dedicated technical assistance nationwide.</p></div>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:20px;">
            <div style="background:#fff;border:1px solid var(--border);border-radius:18px;padding:24px;"><div style="color:#eab308;font-size:14px;margin-bottom:8px;">★★★★★</div><p style="font-size:13.5px;color:#334155;margin-bottom:14px;">"Our STOMP V900Y paid for itself on the first two backyard drainage jobs. Fits through 36-inch gates and the Kubota D1105 starts instantly every morning."</p><div style="font-weight:700;font-size:13px;">Marcus T. · Landscape Contractor, TX</div></div>
            <div style="background:#fff;border:1px solid var(--border);border-radius:18px;padding:24px;"><div style="color:#eab308;font-size:14px;margin-bottom:8px;">★★★★★</div><p style="font-size:13.5px;color:#334155;margin-bottom:14px;">"Delivery to Ohio took 4 days on a flatbed. Hydraulics are smooth, enclosed cab is quiet, and parts support answered my filter question in 10 minutes."</p><div style="font-weight:700;font-size:13px;">Daniel R. · Excavation &amp; Grading, OH</div></div>
            <div style="background:#fff;border:1px solid var(--border);border-radius:18px;padding:24px;"><div style="color:#eab308;font-size:14px;margin-bottom:8px;">★★★★★</div><p style="font-size:13.5px;color:#334155;margin-bottom:14px;">"Ordered the TITAN wheel loader with pallet forks for our supply yard. Half the cost of big dealership brands and handles full stone pallets effortlessly."</p><div style="font-weight:700;font-size:13px;">Elena K. · Hardscape Supply, FL</div></div>
        </div>
    </section>

    <!-- Long-Form Technical Guides & FAQ -->
    <section class="wrap" id="guides" style="padding-top:8px;">
        <div class="sec-head">
            <div>
                <div class="sec-kicker">Technical Knowledge Hub · Class 1</div>
                <h2 class="sec-title">Contractor Buying Guides &amp; FAQ</h2>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:22px;margin-bottom:44px;">
            <article style="background:#fff;border:1px solid var(--border);border-radius:18px;overflow:hidden;"><img src="/generated-websites/_assets/kuvuo-27-cab-and-controls.webp" alt="Choosing Between a 1.8T and 2.7T Kubota Mini Excavator" style="width:100%;height:175px;object-fit:cover;"/><div style="padding:20px;"><div class="f-cat">Buying Guide</div><h3 style="font-size:16.5px;margin:6px 0 8px;">Choosing Between a 1.8T and 2.7T Kubota Mini Excavator</h3><p style="font-size:13px;color:var(--muted);">Evaluate trailer towing weight, trench depth, auxiliary hydraulic flow for breakers, and zero-tail swing clearance for residential yards.</p></div></article><article style="background:#fff;border:1px solid var(--border);border-radius:18px;overflow:hidden;"><img src="/generated-websites/_assets/v900-hydraulic-valve-inset.webp" alt="50-Hour Hydraulic, Track &amp; Kubota Diesel Service Checklist" style="width:100%;height:175px;object-fit:cover;"/><div style="padding:20px;"><div class="f-cat">Maintenance</div><h3 style="font-size:16.5px;margin:6px 0 8px;">50-Hour Hydraulic, Track &amp; Kubota Diesel Service Checklist</h3><p style="font-size:13px;color:var(--muted);">Exact grease zerk intervals, AW-46 hydraulic fluid specs, fuel-water separator draining, and rubber track tension calibration.</p></div></article><article style="background:#fff;border:1px solid var(--border);border-radius:18px;overflow:hidden;"><img src="/generated-websites/_assets/why-choose-collage.jpg" alt="Why Compact Excavators &amp; Track Loaders Dominate Tight Residential Jobs" style="width:100%;height:175px;object-fit:cover;"/><div style="padding:20px;"><div class="f-cat">Fleet Strategy</div><h3 style="font-size:16.5px;margin:6px 0 8px;">Why Compact Excavators &amp; Track Loaders Dominate Tight Residential Jobs</h3><p style="font-size:13px;color:var(--muted);">Compare turf-safe rubber tracks against full-size machines on wet clay, narrow backyard gates, and rapid attachment swaps.</p></div></article>
        </div>
        <div style="max-width:880px;margin:0 auto;display:grid;gap:12px;">
            <details open style="background:#fff;border:1px solid var(--border);border-radius:14px;padding:18px 22px;"><summary style="font-weight:700;cursor:pointer;">Are all machines powered by EPA-certified engines compliant in all 50 states?</summary><p style="margin-top:10px;font-size:13.5px;color:#475569;">Yes. Our Kubota diesel models (D902, D1105, D1703) carry full US EPA Tier-4 Final certification for commercial jobsite operation nationwide.</p></details>
            <details style="background:#fff;border:1px solid var(--border);border-radius:14px;padding:18px 22px;"><summary style="font-weight:700;cursor:pointer;">What does the 1-year commercial warranty cover?</summary><p style="margin-top:10px;font-size:13.5px;color:#475569;">It covers major structural components, hydraulic pumps, drive motors, and engine defects, backed by stocked replacement parts in our US warehouses.</p></details>
            <details style="background:#fff;border:1px solid var(--border);border-radius:14px;padding:18px 22px;"><summary style="font-weight:700;cursor:pointer;">Can I unload the machine without a commercial loading dock?</summary><p style="margin-top:10px;font-size:13.5px;color:#475569;">Yes. Compact models can be delivered with liftgate service or driven straight off a rollback/lowboy flatbed onto your driveway or jobsite.</p></details>
            <details style="background:#fff;border:1px solid var(--border);border-radius:14px;padding:18px 22px;"><summary style="font-weight:700;cursor:pointer;">Are quick-attach buckets, augers, and forks interchangeable?</summary><p style="margin-top:10px;font-size:13.5px;color:#475569;">Yes. Standard mini skid steer universal plates and quick-connect auxiliary hydraulic couplers fit our full attachment catalog.</p></details>
        </div>
    </section>

    <!-- Embedded Live Ecwid Store (Clean URLs, Zero #!) + Direct Script Search -->
    <section class="store-wrap" id="ecwid-store">
        <div class="wrap">
            <div class="store-card">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:18px;padding-bottom:16px;border-bottom:1px solid var(--border);">
                    <div>
                        <h2 style="font-size:26px;">Live Storefront &amp; Script Search</h2>
                        <p style="font-size:13px;color:var(--muted);">Official Store #80100025 · Search real-time stock, pricing, and compatible attachments</p>
                    </div>
                    <span style="background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;padding:5px 12px;border-radius:999px;font-size:11px;font-weight:700;">● In-Stock USA Dispatch</span>
                </div>

                <!-- Interactive Search-in-Script Bar -->
                <form onsubmit="event.preventDefault(); searchInStoreScript(document.getElementById('store-script-q').value);"
                      style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:14px;">
                    <input id="store-script-q" type="text" value="KUVUO"
                           placeholder="Search in store script (e.g. TERROR XVII STORM, Mini Excavator, Hydraulic Thumb)..."
                           style="flex:1;min-width:240px;padding:11px 16px;border-radius:12px;border:1.5px solid #cbd5e1;font-size:14px;outline:none;" />
                    <button type="submit" class="btn-accent" style="padding:11px 22px;border-radius:12px;font-size:13.5px;border:none;cursor:pointer;">🔍 Search in Store Script</button>
                </form>
                <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-bottom:20px;font-size:12px;">
                    <span style="color:var(--muted);font-weight:600;">Quick Search:</span>
                    <button type="button" onclick="searchInStoreScript('TERROR XVII STORM')" style="padding:5px 12px;border-radius:999px;border:1px solid #cbd5e1;background:#f8fafc;font-weight:700;font-size:11.5px;cursor:pointer;">TERROR XVII STORM</button>
                    <button type="button" onclick="searchInStoreScript('TERROR XVII')" style="padding:5px 12px;border-radius:999px;border:1px solid #cbd5e1;background:#f8fafc;font-weight:700;font-size:11.5px;cursor:pointer;">TERROR XVII</button>
                    <button type="button" onclick="searchInStoreScript('Mini Excavator')" style="padding:5px 12px;border-radius:999px;border:1px solid #cbd5e1;background:#f8fafc;font-weight:700;font-size:11.5px;cursor:pointer;">Mini Excavator</button>
                    <button type="button" onclick="searchInStoreScript('Hydraulic Thumb')" style="padding:5px 12px;border-radius:999px;border:1px solid #cbd5e1;background:#f8fafc;font-weight:700;font-size:11.5px;cursor:pointer;">Hydraulic Thumb</button>
                    <button type="button" onclick="searchInStoreScript('Auger')" style="padding:5px 12px;border-radius:999px;border:1px solid #cbd5e1;background:#f8fafc;font-weight:700;font-size:11.5px;cursor:pointer;">Auger &amp; Attachments</button>
                    <span id="store-search-status" style="margin-left:auto;color:#059669;font-weight:700;font-size:11.5px;"></span>
                </div>

                <div id="my-store-80100025"></div>
                <script type="text/javascript">
                    window.xProductBrowser && xProductBrowser("categoriesPerRow=3","views=grid(20,3) list(60) table(60)","categoryView=grid","searchView=list","id=my-store-80100025");
                </script>
            </div>
        </div>
    </section>

    <!-- Quick-Inspect Modal -->
    <div class="modal-bg" id="inspect-modal" onclick="if(event.target===this) closeInspect()">
        <div class="modal-box">
            <div class="modal-media">
                <img id="m-img" src="" alt="Machine Preview" />
                <div id="m-thumbs" style="display:grid;grid-template-columns:repeat(5,1fr);gap:6px;width:100%;"></div>
            </div>
            <div class="modal-info">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span id="m-cat" class="f-cat"></span>
                    <button type="button" onclick="closeInspect()" style="background:#f1f5f9;border:none;width:30px;height:30px;border-radius:999px;font-weight:800;cursor:pointer;">✕</button>
                </div>
                <h3 id="m-name" style="font-size:22px;"></h3>
                <div id="m-price" style="font-family:'Space Grotesk',sans-serif;font-size:26px;font-weight:700;"></div>
                <div id="m-specs" class="f-specs"></div>
                <p id="m-desc" style="font-size:13px;color:#475569;flex:1;"></p>
                <button type="button" id="m-buy" class="btn-accent" style="width:100%;justify-content:center;">Buy in Live Ecwid Store →</button>
            </div>
        </div>
    </div>

    <footer>
        <div class="foot-inner">
            <div>
                <div class="brand" style="margin-bottom:8px;">
                    <div class="brand-mark">KQ</div>
                    <span class="brand-name">TYPHON KUVUO 4.0 Mini Excavator Hub</span>
                </div>
                <p style="font-size:12.5px;max-width:380px;">Commercial compact track loaders, mini excavators, wheel loaders &amp; forklifts with 1-year warranty and 48-state USA delivery.</p>
            </div>
            <div style="display:flex;gap:28px;font-size:13px;align-items:center;">
                <a href="#configurator" style="color:#94a3b8;text-decoration:none;">Color Studio</a>
                <a href="#engineering" style="color:#94a3b8;text-decoration:none;">Engineering</a>
                <a href="#fleet" style="color:#94a3b8;text-decoration:none;">Fleet</a>
                <a href="#ecwid-store" style="color:#94a3b8;text-decoration:none;">Store</a>
            </div>
        </div>
        <div class="foot-bottom">
            <span>© 2026 TYPHON KUVUO 4.0 Mini Excavator Hub (web38.local)</span>
            <span>KIUQ.COM CO., LTD · Class 1</span>
        </div>
    </footer>

    <script>
        const PRODUCTS = [{"ecwid_id":"877683286","sku":"TYPH-KUVUO25","name":"TYPHON KUVUO 2.5 KONSTRUCTZ Series - 2.5 Ton Open Canopy Mini Excavator EPA Kubota D1105 Diesel Engine with Retractable Steel Tracks and Piston Pump","model":"TYPH-KUVUO25","category":"TYPHON Mini Excavator","badge":"SKU: TYPH-KUVUO25","price":19900,"specs":["Weight: 5 Ton","Engine: Kubota D1105","Power: 19 HP","Open ROPS Canopy"],"desc":"The TYPHON KUVUO 2.5 KONSTRUCTZ Series Mini Excavator combines compact design with dependable excavation performance in a 5,000 lb operating weight. Powered by an EPA-certified Kubota D1105 three-cylinder diesel engine, it delivers 19 HP rated output and up to 25 HP, providing reliable power for demanding digging and lifting tasks. Designed for restricted access, the KUVUO 2.5 features retractable","full_desc":"The TYPHON KUVUO 2.5 KONSTRUCTZ Series Mini Excavator combines compact design with dependable excavation performance in a 5,000 lb operating weight. Powered by an EPA-certified Kubota D1105 three-cylinder diesel engine, it delivers 19 HP rated output and up to 25 HP, providing reliable power for demanding digging and lifting tasks. Designed for restricted access, the KUVUO 2.5 features retractable","images":["https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/877683286/6405098886.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/877683286/6405091474.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/877683286/6405091480.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/877683286/6405103258.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/877683286/6405098874.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/877683286/6405102525.jpg"],"store_url":"https://americanskidsteer.com/TYPHON-KUVUO-2-5-KONSTRUCTZ-Series-2-5-Ton-Open-Canopy-Mini-Excavator-EPA-Kubota-D1105-Diesel-Engine-with-Retractable-Steel-Tracks-and-Piston-Pump-p877683286","contain":false},{"ecwid_id":"869810726","sku":"TYPH-KUVUO27","name":"TYPHON KUVUO 2.7 Mini Excavator Konstructz Series - 2.7 Ton with Kubota D1105, Enclosed Cab A/C & Heater, Retractable Metal Tracks, Full Pilot Controls and 2 Speed Travel","model":"TYPH-KUVUO27","category":"TYPHON Mini Excavator","badge":"SKU: TYPH-KUVUO27","price":21900,"specs":["Weight: 7 Ton","Engine: Kubota D1105","Enclosed Cabin · A/C & Heat"],"desc":"Introducing the TYPHON KUVUO 2.7 Mini Excavator, part of the KONSTRUCTZ Series, a 5,300 lbs mini excavator designed to bring power, comfort, versatility, and efficiency to small and medium construction projects. With its compact yet robust design, this machine is engineered for easy maneuverability in restricted spaces while delivering the performance needed for demanding excavation work. Its","full_desc":"Introducing the TYPHON KUVUO 2.7 Mini Excavator, part of the KONSTRUCTZ Series, a 5,300 lbs mini excavator designed to bring power, comfort, versatility, and efficiency to small and medium construction projects. With its compact yet robust design, this machine is engineered for easy maneuverability in restricted spaces while delivering the performance needed for demanding excavation work. Its","images":["https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/869810726/6557827748.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/869810726/6557836000.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/869810726/6557830896.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/869810726/6557827714.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/869810726/6557827720.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/869810726/6557827994.jpg"],"store_url":"https://americanskidsteer.com/TYPHON-KUVUO-2-7-Mini-Excavator-Konstructz-Series-2-7-Ton-with-Kubota-D1105-Enclosed-Cab-A-C-&-Heater-Retractable-Metal-Tracks-Full-Pilot-Controls-and-2-Speed-Travel-p869810726","contain":false},{"ecwid_id":"801841001","sku":"TYPH-KUVUO4","name":"TYPHON KUVUO 4.0 four ton cabin mini excavator w Kubota D1703 Diesel engine Metal Tracks, Boom Swing, AC Heater, Hydraulic Control","model":"TYPH-KUVUO4","category":"TYPHON Mini Excavator","badge":"SKU: TYPH-KUVUO4","price":33999,"specs":["Engine: Kubota D1703","Enclosed Cabin · A/C & Heat","Boom Swing"],"desc":"TYPHON KUVUO 4.0 mini excavator is a versatile and reliable machine designed to work efficiently in tight spaces. Its compact size and system allow smooth maneuvering through narrow areas, making it ideal for construction sites, farms, and urban projects. Built for strength and consistent performance, it handles digging, trenching, landscaping, and material handling with ease. The addition of boom","full_desc":"TYPHON KUVUO 4.0 mini excavator is a versatile and reliable machine designed to work efficiently in tight spaces. Its compact size and system allow smooth maneuvering through narrow areas, making it ideal for construction sites, farms, and urban projects. Built for strength and consistent performance, it handles digging, trenching, landscaping, and material handling with ease. The addition of boom","images":["https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/801841001/5673965913.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/801841001/5673594974.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/801841001/5673596905.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/801841001/5673596929.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/801841001/5673596923.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/801841001/5673596941.jpg"],"store_url":"https://americanskidsteer.com/TYPHON-KUVUO-4-0-four-ton-cabin-mini-excavator-w-Kubota-D1703-Diesel-engine-Metal-Tracks-Boom-Swing-AC-Heater-Hydraulic-Control-p801841001","contain":false},{"ecwid_id":"878693277","sku":"TYPH-4015","name":"TYPHON KUVUO 4.0 Hydraulic Hedge Trimmer Attachment for 4-Ton Mini Excavators – 48-Inch, 35mm Cutting Capacity","model":"TYPH-4015","category":"TYPHON Attachment","badge":"SKU: TYPH-4015","price":2526,"specs":["TYPHON Genuine USA Stock","1-Year Warranty","48-State Freight"],"desc":"Designed for the TYPHON KUVUO 4.0 Mini Excavator, this hydraulic hedge trimmer attachment is built for trimming hedges, cutting shrubs, and maintaining overgrown vegetation. With a cutting capacity of up to 1.38 inches (35 mm) in diameter, it is suitable for landscaping, property maintenance, vegetation management, and other outdoor maintenance applications. The hydraulic cutting system delivers","full_desc":"Designed for the TYPHON KUVUO 4.0 Mini Excavator, this hydraulic hedge trimmer attachment is built for trimming hedges, cutting shrubs, and maintaining overgrown vegetation. With a cutting capacity of up to 1.38 inches (35 mm) in diameter, it is suitable for landscaping, property maintenance, vegetation management, and other outdoor maintenance applications. The hydraulic cutting system delivers","images":["https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/878693277/6421797042.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/878693277/6421796525.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/878693277/6421767883.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/878693277/6421767877.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/878693277/6421767895.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/878693277/6421737996.jpg"],"store_url":"https://americanskidsteer.com/TYPHON-KUVUO-4-0-Hydraulic-Hedge-Trimmer-Attachment-for-4-Ton-Mini-Excavators-48-Inch-35mm-Cutting-Capacity-p878693277","contain":false},{"ecwid_id":"877815567","sku":"TYPH-4006","name":"TYPHON Heavy-Duty Grapple Attachment for KUVUO 4.0 and Other 4 Ton Mini Excavator - Material Handling, Logs, Rocks & Debris","model":"TYPH-4006","category":"TYPHON Attachment","badge":"SKU: TYPH-4006","price":1996,"specs":["Weight: 4 Ton"],"desc":"Designed for the TYPHON KUVUO 4.0 Mini Excavator, this Grapple Attachment is built for gripping, lifting, and handling irregular materials such as branches, logs, rocks, brush, and construction debris. It is suitable for land clearing, landscaping, construction, property maintenance, and other material-handling applications. The grapple design provides a secure grip on bulky and uneven materials,","full_desc":"Designed for the TYPHON KUVUO 4.0 Mini Excavator, this Grapple Attachment is built for gripping, lifting, and handling irregular materials such as branches, logs, rocks, brush, and construction debris. It is suitable for land clearing, landscaping, construction, property maintenance, and other material-handling applications. The grapple design provides a secure grip on bulky and uneven materials,","images":["https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/877815567/6407572836.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/877815567/6407436387.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/877815567/6407532016.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/877815567/6407532010.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/877815567/6407459639.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/877815567/6407436393.jpg"],"store_url":"https://americanskidsteer.com/TYPHON-Heavy-Duty-Grapple-Attachment-for-KUVUO-4-0-and-Other-4-Ton-Mini-Excavator-Material-Handling-Logs-Rocks-&-Debris-p877815567","contain":false},{"ecwid_id":"870844054","sku":"TYPH-4010","name":"800 mm Hydraulic Tilting Bucket Attachment USA For TYPHON KUVUO 4.0 and Other 4 Ton Mini Excavators","model":"TYPH-4010","category":"TYPHON Attachment","badge":"SKU: TYPH-4010","price":2002,"specs":["Weight: 4 Ton"],"desc":"Designed for the TYPHON KUVUO 4.0 Mini Excavator, this 800 mm Tilting Bucket is built for grading, shaping, leveling, ditch cleaning, slope work, landscaping, and other applications where controlled bucket movement is important. The tilting design allows the bucket to adjust its working angle, helping operators create cleaner grades and work more effectively across uneven ground. With a 31.5-inch","full_desc":"Designed for the TYPHON KUVUO 4.0 Mini Excavator, this 800 mm Tilting Bucket is built for grading, shaping, leveling, ditch cleaning, slope work, landscaping, and other applications where controlled bucket movement is important. The tilting design allows the bucket to adjust its working angle, helping operators create cleaner grades and work more effectively across uneven ground. With a 31.5-inch","images":["https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/870844054/6379417668.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/870844054/6317808550.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/870844054/6317806835.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/870844054/6317789419.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/870844054/6317781171.jpg","https://d2j6dbq0eux0bg.cloudfront.net/images/80100025/products/870844054/6317789425.jpg"],"store_url":"https://americanskidsteer.com/800-mm-Hydraulic-Tilting-Bucket-Attachment-USA-For-TYPHON-KUVUO-4-0-and-Other-4-Ton-Mini-Excavators-p870844054","contain":false}];

        // 1. 4-Color Studio Switcher
        const EDITIONS = {
            yellow: { img: '/generated-websites/_assets/loader-yellow.png', code: 'V900Y · SAFETY YELLOW', title: 'STOMP V900Y Track Loader' },
            red:    { img: '/generated-websites/_assets/loader-red.png',    code: 'V900R · CRIMSON RED',   title: 'STOMP V900R Track Loader' },
            blue:   { img: '/generated-websites/_assets/loader-blue.png',   code: 'V900B · COBALT BLUE',   title: 'STOMP V900B Track Loader' },
            green:  { img: '/generated-websites/_assets/loader-green.png',  code: 'V900G · ARMY GREEN',    title: 'STOMP V900G Track Loader' }
        };
        window.setColor = function(key, btn) {
            const ed = EDITIONS[key];
            if (!ed) return;
            const img = document.getElementById('cfg-img');
            img.style.opacity = '0.2';
            setTimeout(() => { img.src = ed.img; img.style.opacity = '1'; }, 120);
            document.getElementById('cfg-code').textContent = ed.code;
            document.getElementById('cfg-title').textContent = ed.title;
            btn.parentElement.querySelectorAll('.swatch').forEach(s => s.classList.remove('active'));
            btn.classList.add('active');
        };

        // 2. Interactive Engineering Blueprint Hotspots
        const BLUEPRINTS = {
            track: {
                img: '/generated-websites/_assets/v900-triangular-track-system.webp',
                pins: [
                    { id: 't1', x: 66, y: 46, title: 'Elevated Drive Sprocket', desc: 'Raised clear of mud, sand, and jobsite water to double sprocket service life.' },
                    { id: 't2', x: 50, y: 78, title: 'Chevron Rubber Track (3.8 PSI)', desc: 'Ultra-low ground pressure protects finished residential lawns while gripping mud.' },
                    { id: 't3', x: 30, y: 66, title: 'Heavy-Duty Front Idler', desc: 'Self-cleaning tension geometry keeps track alignment locked under heavy loads.' },
                    { id: 't4', x: 55, y: 30, title: 'Reinforced Steel Side Frame', desc: 'CNC-welded chassis built for daily commercial trenching and pallet lifting.' }
                ]
            },
            engine: {
                img: '/generated-websites/_assets/v900-kubota-d1105-engine.webp',
                pins: [
                    { id: 'e1', x: 46, y: 42, title: 'Kubota D1105 3-Cyl Diesel', desc: '25 HP EPA Tier-4 Final Japanese diesel delivering high torque at low RPM.' },
                    { id: 'e2', x: 70, y: 55, title: 'High-Flow Hydraulic Pump', desc: 'Powers augers, trenchers, breakers, and 4-in-1 buckets without pressure drop.' },
                    { id: 'e3', x: 30, y: 62, title: 'Easy-Access Spin-On Filters', desc: '50-hour oil and hydraulic service completed in minutes with standard US filters.' },
                    { id: 'e4', x: 58, y: 26, title: 'Heavy Cooling Radiator', desc: 'Oversized aluminum core rated for continuous summer commercial operation.' }
                ]
            }
        };
        let activeBp = 'track', activePin = 't1';
        function renderBp() {
            const data = BLUEPRINTS[activeBp];
            document.getElementById('bp-img').src = data.img;
            document.getElementById('bp-pins').innerHTML = data.pins.map((p, i) =>
                `<button type="button" class="pin ${activePin===p.id?'active':''}" style="left:${p.x}%;top:${p.y}%;" onclick="selectPin('${p.id}')">0${i+1}</button>`
            ).join('');
            document.getElementById('bp-cards').innerHTML = data.pins.map((p, i) =>
                `<div class="bp-card ${activePin===p.id?'active':''}" onclick="selectPin('${p.id}')">
                    <div class="bp-card-head"><span class="bp-num">0${i+1}</span><h4>${p.title}</h4></div>
                    <p>${p.desc}</p>
                </div>`
            ).join('');
        }
        window.setBp = function(key, btn) {
            activeBp = key;
            activePin = BLUEPRINTS[key].pins[0].id;
            btn.parentElement.querySelectorAll('.bp-tab').forEach(t => t.classList.remove('active'));
            btn.classList.add('active');
            renderBp();
        };
        window.selectPin = function(id) { activePin = id; renderBp(); };
        renderBp();

        // 3. Studio Fleet Cards + Quick-Inspect Modal + Live Store-Script Search
        const SITE_MODE = 'ecommerce';
        const SEE_MORE_TARGET = 'shop.html';
        window.searchInStoreScript = function(rawQuery) {
            const q = String(rawQuery || '').trim();
            const input = document.getElementById('store-script-q');
            if (input && q) input.value = q;
            const statusEl = document.getElementById('store-search-status');
            if (statusEl) statusEl.textContent = q ? ('Searching store script: "' + q + '"...') : '';
            const storeEl = document.getElementById('ecwid-store');
            if (storeEl) storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
            const runSearch = () => {
                if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
                    try {
                        window.Ecwid.openPage('search', q ? { keywords: q } : {});
                        if (statusEl) statusEl.textContent = q ? ('✓ Showing store results for "' + q + '"') : '';
                    } catch (e) {}
                }
            };
            if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
                runSearch();
            } else if (window.Ecwid && window.Ecwid.OnAPILoaded && typeof window.Ecwid.OnAPILoaded.add === 'function') {
                window.Ecwid.OnAPILoaded.add(runSearch);
            }
        };
        function openInEcwid(product) {
            closeInspect();
            if (SITE_MODE === 'ecommerce' && SEE_MORE_TARGET === 'shop.html') {
                window.location.href = 'shop.html?q=' + encodeURIComponent(product.sku || product.model || product.name);
                return;
            }
            const storeEl = document.getElementById('ecwid-store');
            if (storeEl) storeEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
            const openProd = () => {
                if (window.Ecwid && typeof window.Ecwid.openPage === 'function') {
                    try {
                        if (product.ecwid_id && Number(product.ecwid_id) > 100000) {
                            window.Ecwid.openPage('product', { id: Number(product.ecwid_id) });
                        } else {
                            window.Ecwid.openPage('search', { keywords: product.sku || product.model || product.name });
                        }
                    } catch (e) {}
                }
            };
            if (window.Ecwid && typeof window.Ecwid.openPage === 'function') openProd();
            else if (window.Ecwid && window.Ecwid.OnAPILoaded) window.Ecwid.OnAPILoaded.add(openProd);
        }
        window.openInspect = function(idx) {
            const p = PRODUCTS[idx];
            if (!p) return;
            document.getElementById('m-img').src = p.images[0];
            document.getElementById('m-cat').textContent = p.category;
            document.getElementById('m-name').textContent = p.name;
            document.getElementById('m-price').textContent = '$' + Number(p.price).toLocaleString();
            document.getElementById('m-specs').innerHTML = p.specs.map(s => `<span class="f-spec">${s}</span>`).join('');
            document.getElementById('m-desc').textContent = p.desc;
            document.getElementById('m-thumbs').innerHTML = p.images.map((src, i) =>
                `<img src="${src}" class="f-thumb ${i===0?'active':''}" onclick="document.getElementById('m-img').src='${src}'" />`
            ).join('');
            document.getElementById('m-buy').onclick = () => openInEcwid(p);
            document.getElementById('inspect-modal').classList.add('open');
        };
        window.closeInspect = function() { document.getElementById('inspect-modal').classList.remove('open'); };

        const grid = document.getElementById('product-grid');
        PRODUCTS.forEach((p, idx) => {
            const card = document.createElement('article');
            card.className = 'f-card';
            const mainId = 'main-img-' + idx;
            const imgClass = p.contain ? 'is-contain' : 'is-cover';
            const thumbsHtml = p.images.map((src, ti) =>
                `<img src="${src}" class="f-thumb ${ti===0?'active':''}" alt="${p.name} angle ${ti+1}" loading="lazy" onclick="selectThumb('${mainId}', this, '${src}')" />`
            ).join('');
            const specsHtml = p.specs.map(s => `<span class="f-spec">${s}</span>`).join('');
            card.innerHTML = `
                <div class="f-stage" onclick="openInspect(${idx})">
                    <img id="${mainId}" src="${p.images[0]}" class="${imgClass}" alt="${p.name}" />
                    <span class="f-badge">${p.badge || p.category}</span>
                </div>
                <div class="f-thumbs">${thumbsHtml}</div>
                <div class="f-body">
                    <div class="f-top">
                        <div>
                            <div class="f-cat">${p.category}</div>
                            <h3 class="f-name">${p.name}</h3>
                        </div>
                        <div class="f-price">$${Number(p.price).toLocaleString()}</div>
                    </div>
                    <div class="f-specs">${specsHtml}</div>
                    <div class="f-actions">
                        <button type="button" class="f-btn-sec" onclick="openInspect(${idx})">Quick Inspect</button>
                        <button type="button" class="f-btn-pri" data-buy="${idx}">See More →</button>
                    </div>
                </div>
            `;
            card.querySelector('[data-buy]').addEventListener('click', () => openInEcwid(p));
            grid.appendChild(card);
        });
        if (grid && grid.parentElement) {
            const moreBar = document.createElement('div');
            moreBar.style.cssText = 'text-align:center;margin-top:32px;';
            moreBar.innerHTML = `<a href="${SEE_MORE_TARGET}" class="btn-accent" style="display:inline-flex;align-items:center;gap:8px;text-decoration:none;padding:14px 28px;border-radius:14px;font-weight:800;">See More Products in Full Store →</a>`;
            grid.parentElement.appendChild(moreBar);
        }

        window.selectThumb = function(mainId, el, src) {
            const main = document.getElementById(mainId);
            if (main) {
                main.src = src;
                main.className = src.endsWith('.png') ? 'is-contain' : 'is-cover';
            }
            el.parentElement.querySelectorAll('.f-thumb').forEach(t => t.classList.remove('active'));
            el.classList.add('active');
        };
    </script>
</body>
</html>