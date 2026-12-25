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

        return [
            'installed' => $binary !== null,
            'binary'    => $binary,
            'mode'      => $mode,
            'enabled'   => $binary !== null && $mode !== 'gemini_only',
        ];
    }

    /**
     * Build a 100% REAL, FROM-SCRATCH multi-file website project using Antigravity `agy` CLI
     * in an EMPTY directory (React+Vite, WordPress Theme, Laravel Blade, or Multi-Page HTML).
     * Never starts from a recycled PHP template — every website has its own unique layout, files & code.
     */
    public function buildRealProjectFromScratch(string $outDir, array $context, int $timeoutSeconds = 360): array
    {
        $binary = $this->resolveBinary();
        if (! $binary) {
            return ['ok' => false, 'reason' => 'Antigravity agy CLI is not installed on this server.'];
        }

        File::ensureDirectoryExists($outDir);

        $brand = (string) ($context['brand_name'] ?? 'TYPHON Heavy Equipment USA');
        $domain = (string) ($context['domain'] ?? 'typhon-equipment.com');
        $cls = (string) ($context['website_class'] ?? 'Class 1');
        $stack = (string) ($context['stack'] ?? 'react'); // react | wordpress | laravel | html
        $storeId = (string) ($context['ecwid_store_id'] ?? AiWebsiteBuilderService::DEFAULT_ECWID_STORE_ID);
        $styleHint = (string) ($context['style_hint'] ?? 'invent a fresh, original industrial brand identity');
        $productUrl = trim((string) ($context['product_url'] ?? ''));
        $csvSpecNote = trim((string) ($context['csv_product_context'] ?? ''));
        $singleProductRule = $productUrl !== ''
            ? "SINGLE-PRODUCT FOCUS: Fetch/use ONLY the exact real product from {$productUrl} (exact SKU, price, specs, and real CloudFront/Ecwid product images). Do NOT mix in unrelated products or wrong images."
            : ($csvSpecNote !== '' ? "CSV PRODUCT CATALOG DATA (STRICT SOURCE OF TRUTH — use ONLY these exact products, prices, specs, and image URLs):\n{$csvSpecNote}" : '');

        $assetsList = [
            '/generated-websites/_assets/typhon-logo.png',
            '/generated-websites/_assets/typhon-hero-studio.jpg',
            '/generated-websites/_assets/typhon-jobsite-showcase.jpg',
            '/generated-websites/_assets/hero-v900-three-colors.png',
            '/generated-websites/_assets/terror-iii-model.png',
            '/generated-websites/_assets/excavator-crisp.png',
            '/generated-websites/_assets/loader-yellow.png',
            '/generated-websites/_assets/loader-red.png',
            '/generated-websites/_assets/loader-blue.png',
            '/generated-websites/_assets/loader-green.png',
            '/generated-websites/_assets/v900-delivery-4colors.jpg',
            '/generated-websites/_assets/why-choose-collage.jpg',
            '/generated-websites/_assets/kuvuo-27-cab-and-controls.webp',
            '/generated-websites/_assets/v900-compact-track-loader-hero.webp',
            '/generated-websites/_assets/v900-kubota-d1105-engine.webp',
            '/generated-websites/_assets/v900-hydraulic-system.webp',
            '/generated-websites/_assets/v900-triangular-track-system.webp',
            '/generated-websites/_assets/v900-lifting-capacity-poster.webp',
            '/generated-websites/_assets/fork-yellow.jpg',
            '/generated-websites/_assets/fork-red.jpg',
            '/generated-websites/_assets/fork-blue.jpg',
        ];

        $stackInstructions = match ($stack) {
            'react' => implode("\n", [
                "STACK: REAL React + Vite project.",
                "- Create a complete, real modular React + Vite project in the current directory: `package.json`, `vite.config.js` (with `base: './'`), `src/main.jsx`, `src/App.jsx`, `src/data/fleet.js`, `src/components/Header.jsx`, `src/components/Hero.jsx`, `src/components/FleetGrid.jsx`, `src/components/SpecsTable.jsx`, `src/components/EcwidSection.jsx`, `src/components/Footer.jsx`, and `src/styles.css`.",
                "- ALSO create a standalone browser-ready `index.html` in the root that loads the complete styled site immediately (or run `npm install && npm run build` so `dist/index.html` works, AND ensure root `index.html` renders the full website directly when opened at `/generated-websites/<slug>/index.html`).",
            ]),
            'wordpress' => implode("\n", [
                "STACK: REAL WordPress Custom Theme (installable on Hostinger WordPress).",
                "- Create a complete WordPress theme inside `wp-theme/` with real modular PHP templates: `wp-theme/style.css` (with valid WordPress Theme Name header for '{$brand}'), `wp-theme/functions.php` (enqueuing CSS/JS + Ecwid cleanUrls:true), `wp-theme/header.php`, `wp-theme/footer.php`, `wp-theme/front-page.php`, `wp-theme/page-equipment.php`, `wp-theme/single.php`, `wp-theme/index.php`, `wp-theme/assets/css/theme.css`, and `wp-theme/assets/js/theme.js`.",
                "- ALSO render a matching standalone `index.html` in the current directory (sharing the exact same custom CSS & JS design) so the user can live-preview the WordPress theme immediately in the browser.",
            ]),
            'laravel' => implode("\n", [
                "STACK: REAL Laravel Blade Frontend Package.",
                "- Create real modular Laravel files inside `laravel-app/`: `routes/web.php`, `resources/views/layouts/app.blade.php`, `resources/views/home.blade.php`, `resources/views/partials/fleet.blade.php`, `resources/views/partials/ecwid.blade.php`, `public/css/site.css`, `public/js/site.js`.",
                "- ALSO render a matching standalone `index.html` in the current directory (using `laravel-app/public/css/site.css` and `laravel-app/public/js/site.js`) so the user can live-preview it immediately in the browser.",
            ]),
            default => implode("\n", [
                "STACK: REAL Multi-Page Static Website (HTML5 + Separate CSS + Separate JS).",
                "- Create separate, real files: `index.html`, `fleet.html`, `attachments.html`, `guides.html`, `contact.html`, `css/style.css`, `js/app.js`, and `.htaccess`.",
            ]),
        };

        $prompt = implode("\n", [
            "You are a senior award-winning web designer and full-stack developer building a REAL, 100% UNIQUE commercial heavy-equipment e-commerce website from scratch in an EMPTY folder for TYPHON Machinery.",
            "MANDATORY BRAND RULE: ALL machinery, models, product titles, headings, specs, testimonials, and copy MUST be for **TYPHON Machinery** (e.g. TYPHON STOMP V900, TYPHON TERROR III, TYPHON KUVUO, TYPHON TITAN Wheel Loader, TYPHON VIGOR Forklift). NEVER invent or use any other equipment manufacturer brand.",
            "Site Name: {$brand} (Official TYPHON Machinery Dealer) | Domain: {$domain} | Website Class: {$cls}",
            $singleProductRule,
            "Creative Direction: {$styleHint}. Do NOT copy any generic dark template — invent a genuinely original layout, color palette, Google Font pairing, navigation structure, hero composition, and card design specifically for this TYPHON Machinery storefront.",
            "",
            $stackInstructions,
            "",
            "MANDATORY CONTENT & FEATURES (make it long, rich, and agency-grade like a real US machinery dealership):",
            "1. Use ONLY real image paths from this local library (they already exist at `../_assets/`): " . implode(', ', $assetsList),
            "2. Feature at least 4 flagship machines (Mini Excavators, Skid Steer Track Loaders, Wheel Loaders, Forklifts) — each with 5 clickable angle thumbnail photos and an interactive Quick-Inspect modal or spec drawer.",
            "3. Include rich, long-form dealership sections: Hero + Trust Stats, Flagship Fleet Showcase, Full Side-by-Side Technical Specs Comparison Table, Compatible Hydraulic Attachments (6 implements), 48-State USA Freight & Delivery Process, Verified Contractor Testimonials, 3 Technical Buying/Maintenance Articles, Interactive FAQ Accordion, and a Multi-Column Footer.",
            "4. Embed the live Ecwid Store (`#{$storeId}`) with Clean URLs enabled (NO `#!` hashbangs):",
            "   - `window.ec = window.ec || {}; window.ec.config = window.ec.config || {}; window.ec.config.storefrontUrls = { cleanUrls: true };`",
            "   - `<script data-cfasync=\"false\" src=\"https://app.ecwid.com/script.js?{$storeId}&data_platform=code\" charset=\"utf-8\" async></script>`",
            "   - `<div id=\"my-store-{$storeId}\"></div>` + `xProductBrowser(...)`.",
            "5. Create `.htaccess` with Apache clean-URL rewrite rules.",
            "6. Write all files directly in the current working directory. Reply briefly with the list of files created and the unique visual design you chose.",
        ]);

        $startedAt = microtime(true);
        try {
            $process = new Process([
                $binary,
                '--mode', 'accept-edits',
                '--disable-slash-commands',
                '--print-timeout', $timeoutSeconds . 's',
                '--output-format', 'text',
                '--print', $prompt,
            ], $outDir);
            $process->setTimeout($timeoutSeconds + 20);
            $process->run();

            $elapsedMs = (int) round((microtime(true) - $startedAt) * 1000);
            $indexPath = rtrim($outDir, '/') . '/index.html';
            $distIndexPath = rtrim($outDir, '/') . '/dist/index.html';
            $hasDistBuild = File::exists($distIndexPath) && strlen(File::get($distIndexPath)) > 250;
            $entryFile = $hasDistBuild ? 'dist/index.html' : (File::exists($indexPath) ? 'index.html' : null);

            $htmlContent = $entryFile ? File::get(rtrim($outDir, '/') . '/' . $entryFile) : '';
            $valid = $hasDistBuild || ($entryFile !== null && strlen($htmlContent) > 1200);

            if (! $process->isSuccessful() || ! $valid) {
                Log::warning('AgyCliService from-scratch build failed or incomplete', [
                    'exit_code' => $process->getExitCode(),
                    'valid'     => $valid,
                    'stderr'    => mb_substr($process->getErrorOutput(), 0, 500),
                ]);
                return [
                    'ok'         => false,
                    'elapsed_ms' => $elapsedMs,
                    'reason'     => trim($process->getErrorOutput()) ?: 'agy CLI did not produce a valid index.html',
                ];
            }

            $filesCreated = array_map(
                fn ($f) => $f->getRelativePathname(),
                array_slice(File::allFiles($outDir), 0, 40)
            );

            return [
                'ok'            => true,
                'elapsed_ms'    => $elapsedMs,
                'entry_file'    => $entryFile,
                'files_created' => $filesCreated,
                'summary'       => trim(mb_substr($process->getOutput(), 0, 800)),
            ];
        } catch (\Throwable $e) {
            Log::warning('AgyCliService exception during from-scratch build', ['error' => $e->getMessage()]);
            return ['ok' => false, 'reason' => $e->getMessage()];
        }
    }

    /**
     * General-purpose non-interactive code helper via Antigravity `agy` CLI.
     */
    public function generateCode(string $prompt, ?string $cwd = null, int $timeoutSeconds = 90): array
    {
        $binary = $this->resolveBinary();
        if (! $binary) {
            return ['ok' => false, 'output' => '', 'reason' => 'agy CLI not installed'];
        }

        try {
            $process = new Process([
                $binary,
                '--disable-slash-commands',
                '--print-timeout', $timeoutSeconds . 's',
                '--output-format', 'text',
                '--print', $prompt,
            ], $cwd ?: base_path());
            $process->setTimeout($timeoutSeconds + 10);
            $process->run();

            if (! $process->isSuccessful()) {
                return ['ok' => false, 'output' => '', 'reason' => trim($process->getErrorOutput()) ?: 'agy CLI failed'];
            }

            return ['ok' => true, 'output' => trim($process->getOutput()), 'reason' => null];
        } catch (\Throwable $e) {
            return ['ok' => false, 'output' => '', 'reason' => $e->getMessage()];
        }
    }
}
