<?php

namespace App\Services\N8n;

use App\Models\Ai\AiSetting;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

class AgyCliService
{
    /**
     * Resolve the installed Antigravity `agy` CLI binary path across macOS / Linux VPS.
     */
    public function resolveBinary(): ?string
    {
        $configured = trim((string) (AiSetting::getValue('agy_cli_path') ?: env('AGY_CLI_PATH', '')));
        if ($configured !== '' && is_executable($configured)) {
            return $configured;
        }

        $home = getenv('HOME') ?: (getenv('USER') ? '/Users/' . getenv('USER') : '');
        $candidates = array_filter([
            $home !== '' ? $home . '/.local/bin/agy' : null,
            '/Users/soporadararin/.local/bin/agy',
            '/usr/local/bin/agy',
            '/opt/homebrew/bin/agy',
            '/usr/bin/agy',
        ]);

        foreach ($candidates as $path) {
            if (is_executable($path)) {
                return $path;
            }
        }

        try {
            $which = new Process(['which', 'agy']);
            $which->setTimeout(3);
            $which->run();
            $found = trim($which->getOutput());
            if ($which->isSuccessful() && $found !== '' && is_executable($found)) {
                return $found;
            }
        } catch (\Throwable) {
            // ignore
        }

        return null;
    }

    public function status(): array
    {
        $binary = $this->resolveBinary();
        $mode = (string) (AiSetting::getValue('agy_code_engine') ?: 'always_agy');
        $fullAccess = AiSetting::getValue('agy_full_access', 'true') !== 'false';
        $effort = (string) (AiSetting::getValue('agy_effort') ?: 'medium');
        if (! in_array($effort, ['low', 'medium', 'high'], true)) {
            $effort = 'medium';
        }

        return [
            'installed'   => $binary !== null,
            'binary'      => $binary,
            'mode'        => $mode,
            'full_access' => $fullAccess,
            'effort'      => $effort,
            'enabled'     => $binary !== null && $mode !== 'gemini_only',
        ];
    }

    /**
     * Build a REAL, product-accurate, agency-grade website directly via Antigravity `agy` CLI
     * using Full-Access Auto-Run (`--mode auto --dangerously-skip-permissions`) when enabled.
     */
    public function buildRealProjectFromScratch(string $outDir, array $context, int $timeoutSeconds = 240): array
    {
        $binary = $this->resolveBinary();
        if (! $binary) {
            return ['ok' => false, 'reason' => 'Antigravity agy CLI is not installed on this server.'];
        }

        File::ensureDirectoryExists($outDir);

        $brand = (string) ($context['brand_name'] ?? 'ImpossibleMachinery Direct');
        $domain = (string) ($context['domain'] ?? 'web.local');
        $cls = (string) ($context['website_class'] ?? 'Class 1');
        $stack = strtolower((string) ($context['stack'] ?? 'framework')); // framework | wordpress
        if (! in_array($stack, ['framework', 'wordpress'], true)) {
            $stack = 'framework';
        }
        $siteMode = strtolower((string) ($context['site_mode'] ?? 'ecommerce')); // landing | ecommerce
        $niche = trim((string) ($context['niche'] ?? ''));
        $storeId = (string) ($context['ecwid_store_id'] ?? AiWebsiteBuilderService::DEFAULT_ECWID_STORE_ID);
        $customScript = trim((string) ($context['store_script'] ?? ''));
        $styleHint = (string) ($context['style_hint'] ?? 'Swiss-industrial architectural showroom: crisp light/obsidian contrast, Space Grotesk + Inter + JetBrains Mono, subtle scroll reveals');
        $productUrl = trim((string) ($context['product_url'] ?? ''));
        $csvSpecNote = trim((string) ($context['csv_product_context'] ?? ''));
        $ecwidProducts = is_array($context['ecwid_products'] ?? null) ? $context['ecwid_products'] : [];

        // If real live Ecwid Store products were resolved, pass them as STRICT SOURCE OF TRUTH (real SKUs, real prices, real CloudFront gallery photos & real Ecwid Product IDs!)
        if (! empty($ecwidProducts) && ! empty($ecwidProducts[0]['ecwid_id']) && ! empty($ecwidProducts[0]['images'][0]) && str_starts_with((string) $ecwidProducts[0]['images'][0], 'http')) {
            $lines = ["LIVE ECWID STORE #{$storeId} CATALOG (STRICT SOURCE OF TRUTH — USE ONLY THESE REAL TYPHON SKUS, PRICES, DESCRIPTIONS, REAL CLOUDFRONT PHOTO URLS & ECWID PRODUCT IDs):"];
            foreach (array_slice($ecwidProducts, 0, 6) as $ep) {
                $imgs = implode(', ', array_slice((array) ($ep['images'] ?? []), 0, 5));
                $lines[] = "- SKU: {$ep['sku']} | Ecwid Product ID: {$ep['ecwid_id']} | Price: \${$ep['price']} | Title: {$ep['name']} | Specs: " . implode(' · ', (array) ($ep['specs'] ?? [])) . " | Gallery URLs: {$imgs}";
            }
            $lines[] = "CRITICAL INTERACTION RULE: NEVER embed the Ecwid storefront script on `index.html` (Home Page)! Always put the Ecwid store script on a dedicated `shop.html` page (which reads `?product=<ID>` or `?q=<SKU>` via `Ecwid.OnAPILoaded` and opens that product automatically). When a visitor clicks 'View Product', 'See More', or 'Buy Now' on ANY product card on `index.html`, link directly to `shop.html?product=<Ecwid Product ID>`!";
            $productFocusRule = implode("\n", $lines);
            $assetsList = [];
            foreach (array_slice($ecwidProducts, 0, 6) as $ep) {
                foreach (array_slice((array) ($ep['images'] ?? []), 0, 4) as $u) {
                    $assetsList[] = $u . " ({$ep['sku']})";
                }
            }
        } else {
        // Strictly match local assets to the requested machine category so we NEVER show wrong products!
        $nicheLower = strtolower($niche . ' ' . $brand);
        $isExcavator = str_contains($nicheLower, 'excavator') || str_contains($nicheLower, 'terror') || str_contains($nicheLower, 'digger');
        $isForklift = str_contains($nicheLower, 'forklift');
        $isLoader = str_contains($nicheLower, 'skid') || str_contains($nicheLower, 'stomp') || str_contains($nicheLower, 'loader');

        if ($isExcavator) {
            $assetsList = [
                '/generated-websites/_assets/terror-xvii-storm-hero.jpg (PRIMARY HERO: matte storm-gray & crimson 1.8T mini excavator with hydraulic thumb & 16" bucket)',
                '/generated-websites/_assets/terror-iii-model.png (Enclosed cabin TYPHON mini excavator digging in soil)',
                '/generated-websites/_assets/v900-hydraulic-valve-inset.webp (Close-up hydraulic auxiliary valves)',
                '/generated-websites/_assets/v900-kubota-d1105-engine.webp (Kubota 3-cylinder diesel engine detail)',
            ];
            $productFocusRule = "STRICT PRODUCT MATCH: This website is SPECIFICALLY about the mini excavator \"{$niche}\" (brand: {$brand}). NEVER put skid steer photos, loader photos, or unrelated machines in the hero or primary showcase. Use `/generated-websites/_assets/terror-xvii-storm-hero.jpg` as the hero image.";
        } elseif ($isForklift) {
            $assetsList = [
                '/generated-websites/_assets/fork-yellow.jpg',
                '/generated-websites/_assets/fork-red.jpg',
                '/generated-websites/_assets/fork-blue.jpg',
                '/generated-websites/_assets/v900-hydraulic-system.webp',
            ];
            $productFocusRule = "STRICT PRODUCT MATCH: This website is specifically for \"{$niche}\" forklifts. Use ONLY forklift photos above.";
        } elseif ($isLoader) {
            $assetsList = [
                '/generated-websites/_assets/hero-v900-three-colors.png',
                '/generated-websites/_assets/loader-yellow.png',
                '/generated-websites/_assets/loader-red.png',
                '/generated-websites/_assets/loader-blue.png',
                '/generated-websites/_assets/loader-green.png',
                '/generated-websites/_assets/v900-compact-track-loader-hero.webp',
                '/generated-websites/_assets/v900-kubota-d1105-engine.webp',
                '/generated-websites/_assets/v900-triangular-track-system.webp',
            ];
            $productFocusRule = "STRICT PRODUCT MATCH: Focus specifically on \"{$niche}\" skid steers / track loaders using the loader photos above.";
        } else {
            $assetsList = [
                '/generated-websites/_assets/terror-xvii-storm-hero.jpg (Mini Excavator)',
                '/generated-websites/_assets/terror-iii-model.png (Enclosed Cabin Mini Excavator)',
                '/generated-websites/_assets/loader-yellow.png (Compact Track Loader)',
                '/generated-websites/_assets/loader-red.png (Compact Track Loader Red)',
                '/generated-websites/_assets/fork-yellow.jpg (Forklift)',
                '/generated-websites/_assets/v900-kubota-d1105-engine.webp (Kubota Diesel Engine)',
                '/generated-websites/_assets/v900-hydraulic-valve-inset.webp (Hydraulic System)',
            ];
            $productFocusRule = $niche !== ''
                ? "PRODUCT FOCUS: Prioritize \"{$niche}\" prominently in the hero, headline, specs, and live store search."
                : "MULTI-PRODUCT SHOWROOM: Showcase TYPHON / ImpossibleMachinery mini excavators, compact track loaders, and forklifts with accurate matching photos.";
        }
        }

        if ($productUrl !== '') {
            $productFocusRule .= "\nREFERENCE URL: {$productUrl} — match exact SKU, specs, and pricing.";
        }
        if ($csvSpecNote !== '') {
            $productFocusRule .= "\nCATALOG SPECS:\n{$csvSpecNote}";
        }

        $storeDirective = $customScript !== ''
            ? "DEDICATED STORE PAGE RULE (`shop.html` ONLY — NEVER ON `index.html`!):\n- DO NOT embed the store script on `index.html`! Keep `index.html` fast, visual, and clean.\n- Put this exact store script inside a dedicated `shop.html` page, and link every 'View Product' / 'See More' / 'Order Now' button on `index.html` directly to `shop.html?product=<ID>` or `shop.html?q=<SKU>`:\n{$customScript}"
            : implode("\n", [
                "DEDICATED STORE PAGE RULE (`shop.html` ONLY — NEVER EMBED STORE SCRIPT ON `index.html`!):",
                "- DO NOT mount `<div id=\"my-store-{$storeId}\">` on `index.html`! Every 'View Product' / 'See More' / 'Order in Live Store' button on `index.html` MUST navigate directly to `shop.html?product=<Ecwid Product ID>` (or `shop.html?q=<SKU>`).",
                "- Create a dedicated, matching-branded `shop.html` page that mounts `<div id=\"my-store-{$storeId}\"></div>` with `cleanUrls: true`, loads `https://app.ecwid.com/script.js?{$storeId}&data_platform=code`, calls `xProductBrowser(...)`, and uses `Ecwid.OnAPILoaded` + `URLSearchParams` to automatically open `?product=<ID>` or `?q=<SKU>` the instant the visitor arrives!",
            ]);

        $stackInstructions = $stack === 'wordpress'
            ? implode("\n", [
                "PLATFORM: WordPress Theme + Custom Plugin + Live Browser Preview.",
                "- Create a complete standalone `index.html` in the current directory for instant live preview.",
                "- Also create `wp-theme/style.css` (valid WordPress Theme header for '{$brand}'), `wp-theme/functions.php` (enqueuing assets + Ecwid cleanUrls:true), `wp-theme/header.php`, `wp-theme/footer.php`, `wp-theme/front-page.php`, and `wp-theme/index.php`.",
                "- NEVER auto-activate plugins on production (`auto_activate: false`).",
            ])
            : implode("\n", [
                "PLATFORM: Modern Framework Website (" . ($siteMode === 'landing' ? '1-Page Conversion Landing Site' : 'Full-Menu Multi-Page E-Commerce Site') . ").",
                "- Create a standalone, production-ready `index.html` directly in the current directory (self-contained CSS + smooth vanilla JS animations + responsive design so opening `index.html` works immediately with zero build step).",
                ($siteMode === 'ecommerce'
                    ? "- Also create cohesive sub-pages: `shop.html` (dedicated live store script page), `blog.html`, `about.html`, and `contact.html`."
                    : "- Make `index.html` a razor-sharp, high-converting 1-page flagship product showroom with interactive trim switcher, clickable engineering hotspots on the hero photo, verified spec table, FAQ accordion, and live Search-in-Script store."),
            ]);

        // Load audited live TYPHON portfolio design library with UNIQUE non-repeating header/footer/hero rotation!
        $portfolioBrief = $this->resolvePortfolioBlueprint($siteMode, $niche . ' ' . $brand);

        $pageStructureDirective = $siteMode === 'landing'
            ? implode("\n", [
                "LANDING WEBSITE ARCHITECTURE (ALL-IN-ONE SEAMLESS FLAGSHIP EXPERIENCE — ZERO MESSY TEXTS):",
                "1. Unique Assigned Header + Cinematic Full-Bleed Jobsite Motion Banner (strictly matching the product category: use `/generated-websites/_assets/typhon-showcase.mp4` ONLY for Skid Steer / STOMP V900 websites; for Excavator websites use pure excavator Ken Burns motion reel with `/generated-websites/_assets/terror-xi-green-banner.jpg`, `/generated-websites/_assets/terror-xvii-storm-hero.jpg`, and `/generated-websites/_assets/xvii-cabin-operator.jpg` — NEVER put skid steers on an excavator site!).",
                "2. AEO Quick-Answer Summary Strip (40–60 word scannable answer card for AI Overviews & contractors).",
                "3. Deep Selling-Point Modules (clean 2–3 line blocks + big visual photography, NO text walls): (a) Engine & Powertrain Spotlight (e.g. EPA Kubota diesel, zero DEF, fuel burn, swing-open service hood), (b) Hydraulic & Jobsite Engineering Features (boom swing, oil cooler, hydraulic thumb, pilot joysticks, track stability), (c) Enclosed Cabin vs Open Canopy comparison.",
                "4. Interactive Real-SKU Configurator + 6-Photo Zoom Lightbox + All In-Stock Models Lineup Grid.",
                "5. About Us Section (TYPHON Machinery USA, Commerce CA warehouse, pre-delivery hydraulic QC, 1-year commercial parts warranty, 48-state freight).",
                "6. Contractor FAQ Accordion (backed by matching `FAQPage` JSON-LD schema).",
                "7. Contact & 48-State Freight Quote Section (interactive form + Sales & Logistics phone lines + Commerce CA map link).",
                "8. Unique Verified Contractor Reviews (3 brand-new, machine-specific customer reviews with unique names, unique US cities/states, and real jobsite stories — NEVER repeat generic or identical reviews across websites!).",
                "9. Direct-Click Live Store Page (`shop.html` ONLY — NEVER embed the Ecwid store script on `index.html`! Every 'View Product' / 'See More' button on `index.html` links directly to `shop.html?product=<ID>` or `shop.html?q=<SKU>`).",
                "10. Unique Assigned Footer + full JSON-LD (`Organization`, `LocalBusiness`, `Product` with `AggregateOffer`, `FAQPage`, `BreadcrumbList`) + `llms.txt` and `robots.txt`.",
            ])
            : implode("\n", [
                "FULL-MENU E-COMMERCE ARCHITECTURE (MULTI-PAGE — ZERO MESSY TEXTS):",
                "- Build `index.html` (Hero + Motion Banner + Engine & Feature Selling Points + Featured Front Products linking directly to `shop.html?product=<ID>` + Unique Contractor Reviews — NO Ecwid store script embedded on `index.html`!), plus cohesive linked sub-pages: `shop.html` (dedicated live store script page), `about.html`, `faq.html` (with `FAQPage` JSON-LD), `blog.html`, `contact.html`, plus `llms.txt` and `robots.txt`.",
                "- Use the exact Unique Assigned Color Palette, Typography, Header & Footer consistently across all pages of THIS site (never copy another site's colors, design, reviews, or copy!).",
            ]);

        $prompt = implode("\n", [
            "You are a principal industrial web designer, SEO/GEO/AEO strategist, and engineer building a PREMIUM, 100% product-accurate, VISUALLY UNIQUE website in the current working directory.",
            "Site Name: {$brand} | Domain: {$domain} | Class: {$cls} | Mode: {$siteMode} | Platform: {$stack}",
            $productFocusRule,
            "Visual Direction: {$styleHint}.",
            $portfolioBrief,
            "",
            $pageStructureDirective,
            "",
            "QUALITY & ANTI-CLUTTER GUARDRAILS:",
            "- 100% UNIQUE DESIGN, COLOR PALETTE, COPY & REVIEWS EVERY SINGLE SITE: NEVER reuse the same layout, color theme, headlines, FAQs, or customer reviews as any previous website — invent original, product-specific contractor testimonials (unique full names, unique US cities/states, unique jobsite projects) and strictly implement the Unique Assigned Header, Footer, Palette, and Hero Layout above.",
            "- NO STORE SCRIPT ON HOME PAGE (`index.html`): Put the Ecwid script exclusively on `shop.html`. Clicking 'View Product' or 'See More' on `index.html` goes straight to `shop.html?product=<ID>` (or `shop.html?q=<SKU>`).",
            "- NEVER print internal technical labels like 'SEO', 'GEO', 'AEO Verified', 'Clean URLs', or 'llms.txt' in visible customer-facing UI text, badges, headings, or footers — keep SEO/GEO/AEO strictly invisible in `<meta>`, JSON-LD, `llms.txt`, and `robots.txt`.",
            "- Keep copy punchy, visual, and scannable (2–3 line paragraphs max, bold engineering selling points, real numbers, generous whitespace — ZERO messy text blocks).",
            "- Light-first architectural showroom with crisp hairline borders, `object-contain` studio product frames, rich real jobsite/engine/cabin photography.",
            "- RICH 60FPS MOTION & INTERACTIVE ANIMATIONS (REQUIRED ON EVERY GENERATED WEBSITE):",
            "  * Add an `IntersectionObserver` scroll-reveal system (`[data-reveal]`) with smooth cubic-bezier(0.22,1,0.36,1) fade + translateY(24px -> 0) and staggered delays (60ms, 120ms, 180ms) on product cards, feature modules, and FAQ items.",
            "  * Add slow cinematic Ken Burns zoom (`scale(1.0 -> 1.07)`) on the hero banner image and subtle floating motion on trust/spec highlight pills.",
            "  * Add animated numeric spec counters (counting smoothly up on scroll for operating weight, PSI, dig depth, 48-state freight).",
            "  * Add tactile product card hover elevation (`translateY(-6px)` + crisp shadow + smooth `scale(1.05)` image zoom), CTA button light-sheen hover sweep, and sticky glass navbar shrink-on-scroll.",
            "  * Always honor `@media (prefers-reduced-motion: reduce)` cleanly.",
            "",
            $stackInstructions,
            "",
            "STRICT CATEGORY-MATCHED ASSET RULES (NEVER MIX SKID STEERS ON EXCAVATOR SITES OR EXCAVATORS ON SKID STEER SITES!):",
            "- Pure Excavator-Only Local Assets: `/generated-websites/_assets/terror-xi-green-banner.jpg`, `/generated-websites/_assets/terror-xvii-storm-hero.jpg`, `/generated-websites/_assets/xvii-cabin-operator.jpg`, `/generated-websites/_assets/v900-kubota-d1105-engine.webp` (pure engine cutout), `/generated-websites/_assets/about-team-2.jpg`.",
            "- Pure Skid-Steer-Only Local Assets (DO NOT USE on Excavator sites!): `/generated-websites/_assets/typhon-showcase.mp4` (V900 skid steers video), `/generated-websites/_assets/v900-hydraulic-system.webp` (blue V900 skid steer), `/generated-websites/_assets/hero-v900-three-colors.png`.",
            "- Product Gallery Assets:\n  " . implode("\n  ", $assetsList),
            "",
            $storeDirective,
            "",
            "Write all files directly in the current working directory right now (fast & clean). Reply with a 3-line summary of files written.",
        ]);

        $st = $this->status();
        $cmd = [$binary];
        $cmd[] = '--mode';
        $cmd[] = $st['full_access'] ? 'auto' : 'accept-edits';
        if ($st['full_access']) {
            $cmd[] = '--dangerously-skip-permissions';
        }
        $cmd[] = '--effort';
        $cmd[] = $st['effort'];
        $cmd[] = '--disable-slash-commands';
        $assetsDir = public_path('generated-websites/_assets');
        if (is_dir($assetsDir)) {
            $cmd[] = '--add-dir';
            $cmd[] = $assetsDir;
        }
        $cmd[] = '--print-timeout';
        $cmd[] = $timeoutSeconds . 's';
        $cmd[] = '--output-format';
        $cmd[] = 'text';
        $cmd[] = '--print';
        $cmd[] = $prompt;

        $startedAt = microtime(true);
        try {
            $process = new Process($cmd, $outDir, $this->buildProcessEnv());
            $process->setTimeout($timeoutSeconds + 25);
            $process->run();

            $elapsedMs = (int) round((microtime(true) - $startedAt) * 1000);
            $indexPath = rtrim($outDir, '/') . '/index.html';
            $distIndexPath = rtrim($outDir, '/') . '/dist/index.html';
            $hasDistBuild = File::exists($distIndexPath) && strlen(File::get($distIndexPath)) > 400;
            $entryFile = $hasDistBuild ? 'dist/index.html' : (File::exists($indexPath) ? 'index.html' : null);

            $htmlContent = $entryFile ? File::get(rtrim($outDir, '/') . '/' . $entryFile) : '';
            $valid = $hasDistBuild || ($entryFile !== null && strlen($htmlContent) > 1500 && str_contains(strtolower($htmlContent), '<html'));

            if (! $process->isSuccessful() || ! $valid) {
                $combinedErr = trim($process->getErrorOutput() . "\n" . $process->getOutput());
                $notif = app(RealtimeNotificationService::class);
                if ($limitReason = $notif->detectAiLimit($combinedErr)) {
                    $notif->triggerAiLimitPause($limitReason, 'agy-website-builder');
                }
                Log::warning('AgyCliService build incomplete — falling back cleanly', [
                    'exit_code' => $process->getExitCode(),
                    'valid'     => $valid,
                    'elapsed'   => $elapsedMs,
                    'stderr'    => mb_substr($process->getErrorOutput(), 0, 500),
                ]);
                return [
                    'ok'         => false,
                    'elapsed_ms' => $elapsedMs,
                    'reason'     => trim($process->getErrorOutput()) ?: 'agy CLI did not produce a valid index.html',
                ];
            }

            // Rewrite any accidental relative ../_assets/ paths to root-relative /generated-websites/_assets/
            if (str_contains($htmlContent, '../_assets/')) {
                File::put(rtrim($outDir, '/') . '/' . $entryFile, str_replace('../_assets/', '/generated-websites/_assets/', $htmlContent));
            }

            $filesCreated = array_map(
                fn ($f) => $f->getRelativePathname(),
                array_slice(File::allFiles($outDir), 0, 60)
            );

            return [
                'ok'            => true,
                'elapsed_ms'    => $elapsedMs,
                'entry_file'    => $entryFile,
                'files_created' => $filesCreated,
                'summary'       => trim(mb_substr($process->getOutput(), 0, 800)),
            ];
        } catch (\Throwable $e) {
            Log::warning('AgyCliService exception during build', ['error' => $e->getMessage()]);
            return ['ok' => false, 'reason' => $e->getMessage()];
        }
    }

    /**
     * General-purpose non-interactive Antigravity `agy` CLI prompt runner (full-access auto mode).
     */
    public function generateCode(string $prompt, ?string $cwd = null, int $timeoutSeconds = 120): array
    {
        $binary = $this->resolveBinary();
        if (! $binary) {
            return ['ok' => false, 'output' => '', 'reason' => 'agy CLI not installed'];
        }

        $st = $this->status();
        $cmd = [$binary, '--mode', $st['full_access'] ? 'auto' : 'accept-edits'];
        if ($st['full_access']) {
            $cmd[] = '--dangerously-skip-permissions';
        }
        $cmd[] = '--effort';
        $cmd[] = $st['effort'];
        $cmd[] = '--disable-slash-commands';
        $cmd[] = '--print-timeout';
        $cmd[] = $timeoutSeconds . 's';
        $cmd[] = '--output-format';
        $cmd[] = 'text';
        $cmd[] = '--print';
        $cmd[] = $prompt;

        try {
            $process = new Process($cmd, $cwd ?: base_path(), $this->buildProcessEnv());
            $process->setTimeout($timeoutSeconds + 15);
            $process->run();

            if (! $process->isSuccessful()) {
                $errOut = trim($process->getErrorOutput() . "\n" . $process->getOutput()) ?: 'agy CLI failed';
                $notif = app(RealtimeNotificationService::class);
                if ($limitReason = $notif->detectAiLimit($errOut)) {
                    $notif->triggerAiLimitPause($limitReason, 'agy-cli');
                }
                return ['ok' => false, 'output' => '', 'reason' => $errOut];
            }

            return ['ok' => true, 'output' => trim($process->getOutput()), 'reason' => null];
        } catch (\Throwable $e) {
            $notif = app(RealtimeNotificationService::class);
            if ($limitReason = $notif->detectAiLimit($e->getMessage())) {
                $notif->triggerAiLimitPause($limitReason, 'agy-cli');
            }
            return ['ok' => false, 'output' => '', 'reason' => $e->getMessage()];
        }
    }

    /**
     * Load the audited TYPHON portfolio design blueprint (`docs/portfolio-design-library.json`)
     * matching the requested site mode & product category so every new site inherits real live UI DNA.
     */
    public function resolvePortfolioBlueprint(string $siteMode, string $topicSeed): string
    {
        $path = base_path('docs/portfolio-design-library.json');
        if (! File::exists($path)) {
            return '';
        }

        $lib = json_decode((string) File::get($path), true);
        if (! is_array($lib) || empty($lib['design_systems'])) {
            return '';
        }

        // Rotate unique non-repeating layout/header/footer combination on every build!
        $seq = (int) (AiSetting::getValue('website_factory_uniqueness_seq') ?? 0);
        AiSetting::setValue('website_factory_uniqueness_seq', (string) ($seq + 1), 'agy-builder');

        $systems = $lib['design_systems'];
        $sysKeys = array_keys($systems);
        $seed = strtolower($topicSeed);
        if ($siteMode === 'landing' && $seq % 2 === 0) {
            $key = 'kuvuo_olive_sand_landing';
        } elseif (str_contains($seed, 'skid') || str_contains($seed, 'stomp') || str_contains($seed, 'loader') || str_contains($seed, 'forklift')) {
            $key = $seq % 2 === 0 ? 'skidsteers_slate_crimson' : 'konstructz_forest_gold';
        } else {
            $key = $sysKeys[$seq % count($sysKeys)];
        }

        $sys = $systems[$key] ?? reset($systems);
        $headers = $lib['uniqueness_engine']['header_variants'] ?? [];
        $footers = $lib['uniqueness_engine']['footer_variants'] ?? [];
        $heroes = $lib['uniqueness_engine']['hero_variants'] ?? [];
        $header = ! empty($headers) ? $headers[$seq % count($headers)] : ['name' => 'Custom Architectural Header', 'description' => $sys['nav_pattern'] ?? ''];
        $footer = ! empty($footers) ? $footers[($seq + 2) % count($footers)] : ['name' => 'Custom Dealership Footer', 'description' => $sys['footer_pattern'] ?? ''];
        $heroLayout = ! empty($heroes) ? $heroes[$seq % count($heroes)] : 'full_bleed_video_banner_hero';

        $brand = $lib['brand_identity'] ?? [];
        $colors = json_encode($sys['colors'] ?? [], JSON_UNESCAPED_SLASHES);
        $fonts = ($sys['typography']['headings'] ?? 'Outfit') . ' (headings) + ' . ($sys['typography']['body'] ?? 'Inter') . ' (body) + JetBrains Mono (specs)';
        $sources = implode(', ', (array) ($sys['source_sites'] ?? []));

        return implode("\n", [
            "AUDITED LIVE PORTFOLIO DESIGN BLUEPRINT (Build Variant #{$seq} — Matched from real TYPHON sites: {$sources}):",
            "- Preset: {$sys['label']} ({$sys['mode']})",
            "- Exact Palette Tokens: {$colors}",
            "- Typography: {$fonts} (Google Fonts: " . ($sys['typography']['google_fonts'] ?? '') . ")",
            "- UNIQUE ASSIGNED HEADER STYLE: {$header['name']} — {$header['description']}",
            "- UNIQUE ASSIGNED HERO LAYOUT: {$heroLayout}",
            "- UNIQUE ASSIGNED FOOTER STYLE: {$footer['name']} — {$footer['description']}",
            "- Product Cards: " . ($sys['card_pattern'] ?? ''),
            "- Verified USA Warehouse & Contact: " . ($brand['warehouse_address'] ?? '2522 S Malt Ave., Commerce, CA 90040') . " | Sales: " . ($brand['sales_phone'] ?? '+1 (213) 214-2203') . " | Logistics: " . ($brand['logistics_phone'] ?? '+1 (626) 389-2472') . " | " . ($brand['warranty'] ?? '1-Year Commercial Parts Warranty'),
        ]);
    }

    /**
     * Ensure HOME and PATH are always preserved when invoked from PHP-FPM / Laravel serve.
     */
    private function buildProcessEnv(): array
    {
        $home = getenv('HOME') ?: '/Users/soporadararin';
        $path = getenv('PATH') ?: '/opt/homebrew/bin:/usr/local/bin:/usr/bin:/bin';
        if (! str_contains($path, $home . '/.local/bin')) {
            $path = $home . '/.local/bin:' . $path;
        }
        return [
            'HOME' => $home,
            'PATH' => $path,
        ];
    }
}
