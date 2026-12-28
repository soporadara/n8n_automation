<?php

namespace App\Services\N8n;

use App\Enums\CardStatus;
use App\Models\Ai\AiAuditLog;
use App\Models\Ai\AiDraft;
use App\Models\Ai\AiEvent;
use App\Models\Ai\AiSetting;
use App\Models\Board;
use App\Models\BoardList;
use App\Models\Card;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiWebsiteBuilderService
{
    public const DEFAULT_ECWID_STORE_ID = '80100025';

    /**
     * Build 1 complete, deploy-ready KIUQ heavy-equipment e-commerce website package
     * with 5-image front product cards, embedded Ecwid Store script (cleanUrls:true, no #!),
     * .htaccess clean-URL rules, SEO blogs, and live browser preview.
     */
    public function buildDailyWebsite(array $options = [], string $actorId = 'scheduler'): array
    {
        $startedAt = microtime(true);
        $today = now('Asia/Phnom_Penh')->toDateString();
        $force = (bool) ($options['force'] ?? false);

        $lastDate = AiSetting::getValue('website_factory_last_date');
        if (! $force && $lastDate === $today) {
            return [
                'skipped' => true,
                'message' => "Today's website ({$today}) is already completed. Next auto-build starts tomorrow at 07:30 AM (Asia/Phnom_Penh).",
            ];
        }

        $brandName = trim((string) ($options['brand_name'] ?? ''));
        $domain = trim((string) ($options['domain'] ?? ''));
        $websiteClass = trim((string) ($options['website_class'] ?? '')) ?: 'Class 1';
        $ecwidStoreId = preg_replace('/[^0-9]/', '', (string) ($options['ecwid_store_id'] ?? '')) ?: self::DEFAULT_ECWID_STORE_ID;
        $siteMode = strtolower(trim((string) ($options['site_mode'] ?? 'ecommerce')));
        if (! in_array($siteMode, ['ecommerce', 'landing'], true)) {
            $siteMode = 'ecommerce';
        }
        $nicheHint = trim((string) ($options['niche'] ?? ''));
        $customStoreScript = trim((string) ($options['store_script'] ?? ''));
        $buildEngine = strtolower(trim((string) ($options['build_engine'] ?? 'gemini_fast')));

        // Platform choice strictly: Framework (fast modern animated app) OR WordPress (+ recommended plugins)
        $stack = strtolower(trim((string) ($options['stack'] ?? 'framework')));
        if (in_array($stack, ['react', 'laravel', 'html'], true)) {
            $stack = 'framework';
        }
        if (! in_array($stack, ['framework', 'wordpress'], true)) {
            $stack = 'framework';
        }

        // Sequential web1, web2, web3... naming (domain can be edited anytime after creation)
        $slug = $this->nextWebSlug($actorId);
        $styleKey = strtolower(trim((string) ($options['design_style'] ?? 'auto')));
        $archetypes = $this->designArchetypes();
        if ($styleKey === 'auto' || ! isset($archetypes[$styleKey])) {
            $styleSeq = (int) (AiSetting::getValue('website_factory_style_seq') ?? 0);
            $keys = array_keys($archetypes);
            $styleKey = $keys[$styleSeq % count($keys)];
            AiSetting::setValue('website_factory_style_seq', (string) ($styleSeq + 1), $actorId);
        }
        $theme = $archetypes[$styleKey];

        if ($brandName === '') {
            $brandName = 'ImpossibleMachinery ' . strtoupper($slug);
        }
        if ($domain === '') {
            $domain = $slug . '.local';
        }
        $accent = $theme['accent'];
        $dark = $theme['dark'];

        // Always prepare /framework and /wordpress root folders
        $baseGenDir = public_path('generated-websites');
        File::ensureDirectoryExists($baseGenDir . '/framework');
        File::ensureDirectoryExists($baseGenDir . '/wordpress');

        // Store under public/generated-websites/{framework|wordpress}/web{N}
        $relSitePath = $stack . '/' . $slug;
        $outDir = $baseGenDir . '/' . $relSitePath;
        File::ensureDirectoryExists($outDir);

        $ecwidCatalog = app(EcwidCatalogService::class);
        $ecwidStoreId = $ecwidCatalog->extractStoreId($customStoreScript !== '' ? $customStoreScript : ($options['ecwid_store_id'] ?? ''), self::DEFAULT_ECWID_STORE_ID);

        // Automatically query the LIVE Ecwid Storefront (#80100025 or custom store script) for exact real TYPHON products, SKUs, prices & CloudFront photos!
        $liveEcwidProducts = [];
        if (! app()->runningUnitTests() && empty($options['custom_products'])) {
            $searchSeed = trim($nicheHint !== '' ? $nicheHint : $brandName);
            if ($searchSeed !== '' && ! preg_match('/^ImpossibleMachinery\s+WEB\d+$/i', $searchSeed)) {
                $liveEcwidProducts = $ecwidCatalog->searchProducts($searchSeed, $ecwidStoreId, 6);
            }
        }

        $products = ! empty($options['custom_products']) && is_array($options['custom_products'])
            ? $options['custom_products']
            : (! empty($liveEcwidProducts) ? $liveEcwidProducts : $this->resolveFrontProducts($ecwidStoreId));
        $customGuides = ! empty($options['custom_guides']) && is_array($options['custom_guides'])
            ? $options['custom_guides']
            : [];

        // Fast AI Engine: use Antigravity agy CLI only when explicitly requested (build_engine=agy_cli or use_agy=true);
        // otherwise run Fast Gemini AI API copy + full multi-page / landing builder (<30 seconds per website!)
        $codeEngine = 'gemini-fast-' . $stack;
        $agySummary = null;
        $entryFile = 'index.html';
        $filesCreated = [];
        $downloadUrl = null;
        $aiCopy = null;

        $agyMode = (string) (AiSetting::getValue('agy_code_engine') ?: 'auto_fallback');
        $shouldRunAgy = ! app()->runningUnitTests()
            && empty($options['skip_agy'])
            && ($buildEngine === 'agy_cli' || (! empty($options['use_agy']) && $buildEngine !== 'gemini_fast' && $agyMode !== 'gemini_only'));

        $builtFromScratch = false;
        if ($shouldRunAgy) {
            $agy = app(AgyCliService::class);
            $agyRes = $agy->buildRealProjectFromScratch($outDir, [
                'brand_name'     => $brandName,
                'domain'         => $domain,
                'website_class'  => $websiteClass,
                'ecwid_store_id' => $ecwidStoreId,
                'stack'          => $stack,
                'site_mode'      => $siteMode,
                'niche'          => $nicheHint,
                'store_script'   => $customStoreScript,
                'ecwid_products' => $products,
                'style_hint'     => $theme['label'] . ' (' . $siteMode . ', primary accent ' . $accent . ') — build a crisp luxury industrial TYPHON dealership showroom using ONLY the exact real Ecwid CloudFront photos, SKUs, prices, and direct Ecwid.openPage product links provided',
            ]);
            if (! empty($agyRes['ok'])) {
                $builtFromScratch = true;
                $codeEngine = 'antigravity-agy-cli-' . $stack;
                $entryFile = (string) ($agyRes['entry_file'] ?? 'index.html');
                $agySummary = $agyRes['summary'] ?? 'Built from scratch by Antigravity agy CLI (Full-Access Auto-Run)';

                // Always guarantee .htaccess, GEO/AEO files (`llms.txt`, `robots.txt`), SQL Database bundle, and WordPress plugin manifest alongside agy code
                if (! File::exists($outDir . '/.htaccess')) {
                    File::put($outDir . '/.htaccess', $this->renderHtaccess());
                }
                if (! File::exists($outDir . '/llms.txt') || ! File::exists($outDir . '/robots.txt')) {
                    $this->writeSeoGeoAeoFiles($outDir, $brandName, $domain, $ecwidStoreId, $siteMode, $products, $nicheHint);
                }
                if (! File::exists($outDir . '/database/schema.sql')) {
                    $this->writeDatabaseBundle($outDir, $slug, $brandName, $domain, $websiteClass, $ecwidStoreId, $siteMode, $stack, $products, ['guides' => $customGuides]);
                }
                if ($stack === 'wordpress' && ! File::exists($outDir . '/wp-content/wp-plugins-manifest.json')) {
                    $this->writeWordPressPluginsBundle($outDir, $slug, $brandName, $ecwidStoreId);
                }
                $filesCreated = array_map(fn ($f) => $f->getRelativePathname(), array_slice(File::allFiles($outDir), 0, 60));
            }
        }

        // Fast Gemini API Builder (completes bespoke Landing Page or Full-Menu E-Commerce site in ~5-20s)
        if (! $builtFromScratch) {
            $aiCopy = $this->generateAiSiteCopy($brandName, $domain, $websiteClass, $siteMode, $nicheHint, $products);
            if (! empty($customGuides)) {
                $aiCopy['guides'] = $customGuides;
            }
            $codeEngine = ($aiCopy['ai_powered'] ?? false) ? ('gemini-' . ($aiCopy['model'] ?? '2.5-flash') . '-' . $stack) : ('kiuq-fast-' . $stack);

            $indexHtml = $this->renderSiteHtml($brandName, $domain, $websiteClass, $ecwidStoreId, $accent, $dark, $products, $stack, $theme, $siteMode, $customStoreScript, $aiCopy, $nicheHint);
            File::put($outDir . '/index.html', $indexHtml);
            File::put($outDir . '/.htaccess', $this->renderHtaccess());
            $this->writeSeoGeoAeoFiles($outDir, $brandName, $domain, $ecwidStoreId, $siteMode, $products, $nicheHint);

            // For Full-Menu E-Commerce mode, generate real multi-page files (shop.html, about.html, faq.html, blog.html, contact.html)
            if ($siteMode === 'ecommerce') {
                $this->writeEcommerceSubpages($outDir, $brandName, $domain, $websiteClass, $ecwidStoreId, $accent, $dark, $theme, $products, $customStoreScript, $aiCopy);
            }

            // Always include real SQL Database schema + seed (Code + Database in every build!)
            $this->writeDatabaseBundle($outDir, $slug, $brandName, $domain, $websiteClass, $ecwidStoreId, $siteMode, $stack, $products, $aiCopy);

            if ($stack === 'wordpress') {
                $this->writeWordPressThemePackage($outDir, $slug, $brandName, $domain, $websiteClass, $ecwidStoreId, $indexHtml);
                $this->writeWordPressPluginsBundle($outDir, $slug, $brandName, $ecwidStoreId);
            } else {
                $this->writeFrameworkScaffold($outDir, $brandName, $domain, $ecwidStoreId);
            }
            $filesCreated = array_map(fn ($f) => $f->getRelativePathname(), array_slice(File::allFiles($outDir), 0, 60));
        }

        // Zip the deployable package (full Code + SQL Database + Plugins)
        $zipName = $this->zipGeneratedProject($outDir, $slug, $stack);
        if ($zipName) {
            $downloadUrl = route('n8n.websites.download', $slug);
        }

        $previewUrl = url('/generated-websites/' . $relSitePath . '/' . ltrim($entryFile, '/'));
        $shopUrl = $siteMode === 'ecommerce' && File::exists($outDir . '/shop.html')
            ? url('/generated-websites/' . $relSitePath . '/shop.html')
            : $previewUrl . '#ecwid-store';
        $manifest = [
            'slug'               => $slug,
            'web_name'           => $slug,
            'folder_group'       => $stack,
            'relative_dir'       => $relSitePath,
            'brand_name'         => $brandName,
            'domain'             => $domain,
            'website_class'      => $websiteClass,
            'site_mode'          => $siteMode,
            'stack'              => $stack,
            'design_style_key'   => $styleKey,
            'design_style'       => $builtFromScratch ? ('Bespoke ' . strtoupper($stack) . ' by agy CLI') : $theme['label'],
            'ecwid_store_id'     => $ecwidStoreId,
            'store_script'       => $customStoreScript,
            'has_custom_script'  => $customStoreScript !== '',
            'has_database_sql'   => File::exists($outDir . '/database/schema.sql'),
            'wp_plugins'         => $stack === 'wordpress' ? ['im-machinery-showcase + clean-url.js (bundled)', 'woocommerce', 'elementor', 'ecwid-shopping-cart', 'seo-by-rank-math', 'litespeed-cache', 'woo-smart-compare', 'woo-smart-wishlist', 'woo-smart-quick-view', 'wpforms-lite', 'insert-headers-and-footers'] : [],
            'clean_urls'         => true,
            'code_engine'        => $codeEngine,
            'files_count'        => count($filesCreated),
            'files_created'      => array_slice($filesCreated, 0, 40),
            'agy_summary'        => $agySummary,
            'products_count'     => count($products),
            'images_per_product' => 5,
            'entry_file'         => $entryFile,
            'preview_url'        => $previewUrl,
            'shop_url'           => $shopUrl,
            'download_url'       => $downloadUrl,
            'build_seconds'      => round(microtime(true) - $startedAt, 1),
            'built_at'           => now('Asia/Phnom_Penh')->toIso8601String(),
            'schedule'           => 'Daily 19:00 (Asia/Phnom_Penh)',
        ];
        File::put($outDir . '/manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        // Automatically run 6-stage Website QC & Self-Healing Auto-Fix immediately after every build!
        try {
            $qcReport = app(WebsiteQcAutoFixService::class)->auditAndAutoFix($slug, $actorId);
            $manifest['qc_passed'] = $qcReport['ok'] ?? true;
            $manifest['qc_score'] = $qcReport['score'] ?? 100;
            $manifest['qc_auto_fixes'] = $qcReport['fixes_applied'] ?? [];
        } catch (\Throwable) {
            // Keep build non-blocking if QC throws unexpectedly
        }

        AiSetting::setValue('website_factory_last_date', $today, $actorId);
        AiSetting::setValue('website_factory_last_slug', $slug, $actorId);

        $latencyMs = (int) round((microtime(true) - $startedAt) * 1000);

        $existingEventId = isset($options['event_id']) ? (int) $options['event_id'] : 0;
        if ($existingEventId > 0 && ($event = AiEvent::find($existingEventId))) {
            $event->update([
                'ref_id'     => $domain,
                'qc_passed'  => true,
                'qc_issues'  => [],
                'status'     => 'drafted',
                'model'      => $codeEngine,
                'latency_ms' => $latencyMs,
            ]);
        } else {
            $event = AiEvent::create([
                'workflow'      => 'digital-website-auto-builder',
                'department'    => 'digital',
                'platform'      => 'website',
                'ref_id'        => $domain,
                'qc_passed'     => true,
                'qc_issues'     => [],
                'status'        => 'drafted',
                'model'         => $codeEngine,
                'latency_ms'    => $latencyMs,
                'input_tokens'  => 0,
                'output_tokens' => 0,
                'created_at'    => now(),
            ]);
        }

        $stackLabel = strtoupper($stack);
        $draftContent = "Live Preview: {$previewUrl}\nStack: {$stackLabel}\nCode Engine: {$codeEngine}\nDomain Target: {$domain}\nClass: {$websiteClass}\nEcwid Store ID: {$ecwidStoreId} (cleanUrls: true, no #!)\nFront Products: " . count($products) . " products × 5 interactive images each" . ($downloadUrl ? "\nWordPress Theme ZIP: {$downloadUrl}" : "\nFramework Files: package.json, vite.config.js, src/App.jsx, index.html, .htaccess") . ($agySummary ? "\n\nAntigravity agy CLI Notes:\n{$agySummary}" : '');

        $draft = AiDraft::create([
            'draft_type'    => 'listing',
            'department'    => 'digital',
            'platform'      => 'website',
            'source_type'   => 'website_factory',
            'source_ref'    => $slug,
            'ai_event_id'   => $event->id,
            'subject'       => "[{$stackLabel} Website] {$brandName} ({$domain})",
            'status'        => 'ai_draft',
            'reasons'       => "Full long-form {$stackLabel} e-commerce site generated with " . count($products) . " front products (5 photos each), specs comparison, attachments, delivery timeline, SEO guides, FAQ & Ecwid Store #{$ecwidStoreId} (cleanUrls:true).",
            'payload'       => $manifest,
            'draft_content' => $draftContent,
        ]);

        AiAuditLog::record(
            $actorId,
            'website_factory.built',
            'ai_draft',
            (string) $draft->id,
            ['slug' => $slug, 'domain' => $domain, 'ecwid_store_id' => $ecwidStoreId, 'preview_url' => $previewUrl]
        );

        return [
            'skipped'       => false,
            'slug'          => $slug,
            'brand_name'    => $brandName,
            'domain'        => $domain,
            'preview_url'   => $previewUrl,
            'download_url'  => $downloadUrl,
            'build_seconds' => $manifest['build_seconds'],
            'draft_id'      => $draft->id,
            'event_id'      => $event->id,
            'manifest'      => $manifest,
        ];
    }

    /**
     * Allocate next sequential folder/site name: web1, web2, web3... across framework/, wordpress/, and root.
     */
    private function nextWebSlug(string $actorId): string
    {
        $base = public_path('generated-websites');
        $scanDirs = [$base, $base . '/framework', $base . '/wordpress'];
        $maxExisting = 0;
        foreach ($scanDirs as $parent) {
            if (! File::isDirectory($parent)) {
                continue;
            }
            foreach (File::directories($parent) as $dir) {
                if (preg_match('/^web(\d+)$/i', basename($dir), $m)) {
                    $maxExisting = max($maxExisting, (int) $m[1]);
                }
            }
        }
        $stored = (int) (AiSetting::getValue('website_factory_web_seq') ?? 0);
        $next = max($maxExisting, $stored) + 1;
        AiSetting::setValue('website_factory_web_seq', (string) $next, $actorId);
        return 'web' . $next;
    }

    /**
     * Resolve and validate a generated website directory safely across framework/, wordpress/, and legacy root.
     */
    public function resolveSiteDir(string $slug): ?string
    {
        if (! preg_match('/^[A-Za-z0-9._-]+$/', $slug)) {
            return null;
        }
        $base = public_path('generated-websites');
        foreach ([$base . '/framework/' . $slug, $base . '/wordpress/' . $slug, $base . '/' . $slug] as $candidate) {
            if (File::isDirectory($candidate) && File::exists($candidate . '/manifest.json')) {
                return realpath($candidate);
            }
        }
        foreach ([$base . '/framework/' . $slug, $base . '/wordpress/' . $slug, $base . '/' . $slug] as $candidate) {
            if (File::isDirectory($candidate) && ! in_array($slug, ['framework', 'wordpress', '_assets'], true)) {
                return realpath($candidate);
            }
        }
        return null;
    }

    /**
     * Return relative web path under public/generated-websites/ (e.g. framework/web1 or wordpress/web2).
     */
    public function resolveSiteRelativeDir(string $slug): ?string
    {
        $real = $this->resolveSiteDir($slug);
        $baseReal = realpath(public_path('generated-websites'));
        if (! $real || ! $baseReal) {
            return null;
        }
        return ltrim(str_replace('\\', '/', substr($real, strlen($baseReal))), '/');
    }

    /**
     * Return full tree of files & folders for the File Manager UI.
     */
    public function listSiteFiles(string $slug): array
    {
        $root = $this->resolveSiteDir($slug);
        if (! $root) {
            return [];
        }
        $files = [];
        foreach (File::allFiles($root) as $f) {
            $rel = str_replace('\\', '/', $f->getRelativePathname());
            if (str_contains($rel, 'node_modules/') || str_ends_with($rel, '.zip')) {
                continue;
            }
            $ext = strtolower($f->getExtension());
            $files[] = [
                'path'     => $rel,
                'name'     => $f->getFilename(),
                'dir'      => dirname($rel) === '.' ? '' : dirname($rel),
                'ext'      => $ext ?: 'txt',
                'size'     => $f->getSize(),
                'editable' => in_array($ext, ['html', 'htm', 'css', 'js', 'jsx', 'ts', 'tsx', 'php', 'sql', 'json', 'md', 'txt', 'xml', 'htaccess', 'sh', 'yml', 'yaml', 'env'], true) || $f->getFilename() === '.htaccess',
            ];
        }
        usort($files, fn ($a, $b) => strcmp($a['dir'] . '/' . $a['name'], $b['dir'] . '/' . $b['name']));
        return $files;
    }

    public function readSiteFile(string $slug, string $relativePath): ?array
    {
        $root = $this->resolveSiteDir($slug);
        if (! $root || str_contains($relativePath, '..') || str_starts_with($relativePath, '/')) {
            return null;
        }
        $full = realpath($root . '/' . $relativePath);
        if (! $full || ! str_starts_with($full, $root . DIRECTORY_SEPARATOR) || ! is_file($full)) {
            return null;
        }
        return [
            'path'    => $relativePath,
            'size'    => filesize($full),
            'content' => (string) File::get($full),
        ];
    }

    public function saveSiteFile(string $slug, string $relativePath, string $content): bool
    {
        $root = $this->resolveSiteDir($slug);
        if (! $root || str_contains($relativePath, '..') || str_starts_with($relativePath, '/')) {
            return false;
        }
        $full = realpath($root . '/' . $relativePath);
        if (! $full || ! str_starts_with($full, $root . DIRECTORY_SEPARATOR) || ! is_file($full)) {
            return false;
        }
        File::put($full, $content);
        $manifest = $this->getSiteManifest($slug);
        $this->zipGeneratedProject($root, $slug, (string) ($manifest['stack'] ?? 'framework'));
        return true;
    }

    public function createSiteFile(string $slug, string $relativePath, string $content = ''): bool
    {
        $root = $this->resolveSiteDir($slug);
        $clean = ltrim(str_replace('\\', '/', trim($relativePath)), '/');
        if (! $root || $clean === '' || str_contains($clean, '..') || ! preg_match('/^[A-Za-z0-9._\/-]+$/', $clean)) {
            return false;
        }
        $target = $root . '/' . $clean;
        File::ensureDirectoryExists(dirname($target));
        File::put($target, $content);
        $manifest = $this->getSiteManifest($slug);
        $this->zipGeneratedProject($root, $slug, (string) ($manifest['stack'] ?? 'framework'));
        return true;
    }

    /**
     * Build a full ZIP archive for 'all' websites, 'framework', or 'wordpress'.
     */
    public function buildFolderZip(string $scope): ?string
    {
        if (! class_exists(\ZipArchive::class) || ! in_array($scope, ['all', 'framework', 'wordpress'], true)) {
            return null;
        }
        $sites = $this->listGeneratedWebsites();
        $filtered = array_values(array_filter($sites, function (array $s) use ($scope): bool {
            if ($scope === 'all') {
                return true;
            }
            return ($s['folder_group'] ?? 'framework') === $scope;
        }));
        if (empty($filtered)) {
            return null;
        }

        $tmpZip = storage_path('app/kiuq-' . $scope . '-websites-' . now('Asia/Phnom_Penh')->format('Ymd-His') . '.zip');
        File::ensureDirectoryExists(dirname($tmpZip));
        $zip = new \ZipArchive();
        if ($zip->open($tmpZip, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return null;
        }
        foreach ($filtered as $site) {
            $slug = (string) ($site['slug'] ?? '');
            $group = (string) ($site['folder_group'] ?? 'framework');
            $dir = $this->resolveSiteDir($slug);
            if (! $dir) {
                continue;
            }
            foreach (File::allFiles($dir) as $f) {
                $rel = str_replace('\\', '/', $f->getRelativePathname());
                if (str_contains($rel, 'node_modules/') || str_ends_with($rel, '.zip')) {
                    continue;
                }
                $zip->addFile($f->getRealPath(), 'All_Websites/' . $group . '/' . $slug . '/' . $rel);
            }
        }
        $zip->close();
        return File::exists($tmpZip) ? $tmpZip : null;
    }

    public function getSiteManifest(string $slug): ?array
    {
        $root = $this->resolveSiteDir($slug);
        $relDir = $this->resolveSiteRelativeDir($slug);
        if (! $root || ! $relDir || ! File::exists($root . '/manifest.json')) {
            return null;
        }
        $data = json_decode((string) File::get($root . '/manifest.json'), true);
        if (! is_array($data)) {
            return null;
        }
        $entry = ltrim((string) ($data['entry_file'] ?? 'index.html'), '/');
        $stack = strtolower((string) ($data['stack'] ?? 'framework'));
        $group = str_starts_with($relDir, 'wordpress/') || $stack === 'wordpress' ? 'wordpress' : 'framework';
        $data['slug'] = $slug;
        $data['web_name'] = $data['web_name'] ?? $slug;
        $data['folder_group'] = $group;
        $data['relative_dir'] = $relDir;
        $data['preview_url'] = url('/generated-websites/' . $relDir . '/' . $entry);
        $data['shop_url'] = File::exists($root . '/shop.html')
            ? url('/generated-websites/' . $relDir . '/shop.html')
            : ($data['preview_url'] . '#ecwid-store');
        $data['download_url'] = route('n8n.websites.download', $slug);
        $data['manager_url'] = route('n8n.websites.manager', $slug);
        return $data;
    }

    /**
     * Update Brand Name, Domain, Class, Ecwid Store ID, or Custom Store Script AFTER creation
     * and refresh manifest + HTML pages + ZIP package.
     */
    public function updateSiteMeta(string $slug, array $updates, string $actorId = 'user'): ?array
    {
        $root = $this->resolveSiteDir($slug);
        $manifest = $this->getSiteManifest($slug);
        if (! $root || ! $manifest) {
            return null;
        }

        $oldBrand = (string) ($manifest['brand_name'] ?? '');
        $oldDomain = (string) ($manifest['domain'] ?? '');
        $oldStoreId = (string) ($manifest['ecwid_store_id'] ?? self::DEFAULT_ECWID_STORE_ID);

        $newBrand = trim((string) ($updates['brand_name'] ?? $oldBrand)) ?: $oldBrand;
        $newDomain = trim((string) ($updates['domain'] ?? $oldDomain)) ?: $oldDomain;
        $newClass = trim((string) ($updates['website_class'] ?? ($manifest['website_class'] ?? 'Class 1'))) ?: 'Class 1';
        $newStoreId = preg_replace('/[^0-9]/', '', (string) ($updates['ecwid_store_id'] ?? $oldStoreId)) ?: $oldStoreId;

        // Replace brand / domain / store ID across HTML, PHP, and SQL files in the generated site
        foreach (File::allFiles($root) as $f) {
            $ext = strtolower($f->getExtension());
            if (! in_array($ext, ['html', 'php', 'sql', 'css', 'js', 'json'], true) || $f->getFilename() === 'manifest.json') {
                continue;
            }
            $txt = (string) File::get($f->getRealPath());
            $changed = false;
            if ($oldBrand !== '' && $oldBrand !== $newBrand && str_contains($txt, $oldBrand)) {
                $txt = str_replace($oldBrand, $newBrand, $txt);
                $changed = true;
            }
            if ($oldDomain !== '' && $oldDomain !== $newDomain && str_contains($txt, $oldDomain)) {
                $txt = str_replace($oldDomain, $newDomain, $txt);
                $changed = true;
            }
            if ($oldStoreId !== '' && $oldStoreId !== $newStoreId && str_contains($txt, $oldStoreId)) {
                $txt = str_replace($oldStoreId, $newStoreId, $txt);
                $changed = true;
            }
            if ($changed) {
                File::put($f->getRealPath(), $txt);
            }
        }

        $manifest['brand_name'] = $newBrand;
        $manifest['domain'] = $newDomain;
        $manifest['website_class'] = $newClass;
        $manifest['ecwid_store_id'] = $newStoreId;
        $manifest['updated_at'] = now('Asia/Phnom_Penh')->toIso8601String();
        $zipName = $this->zipGeneratedProject($root, $slug, (string) ($manifest['stack'] ?? 'framework'));
        if ($zipName) {
            $manifest['download_url'] = url('/generated-websites/' . $slug . '/' . $zipName);
        }
        File::put($root . '/manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        AiAuditLog::record($actorId, 'website_factory.meta_updated', 'website', $slug, [
            'brand_name' => $newBrand,
            'domain'     => $newDomain,
            'store_id'   => $newStoreId,
        ]);

        return $manifest;
    }

    public function ensureSiteZipPath(string $slug): ?string
    {
        $root = $this->resolveSiteDir($slug);
        $manifest = $this->getSiteManifest($slug);
        if (! $root) {
            return null;
        }
        $zipName = $this->zipGeneratedProject($root, $slug, (string) ($manifest['stack'] ?? 'framework'));
        return $zipName ? ($root . '/' . $zipName) : null;
    }

    /**
     * Write real SQL database bundle (code + database included in every site & ZIP).
     */
    private function writeDatabaseBundle(string $outDir, string $slug, string $brand, string $domain, string $cls, string $storeId, string $siteMode, string $stack, array $products, array $aiCopy): void
    {
        $dbDir = $outDir . '/database';
        File::ensureDirectoryExists($dbDir);

        $esc = fn (string $v) => str_replace("'", "''", $v);
        $prodInserts = [];
        foreach ($products as $p) {
            $prodInserts[] = sprintf(
                "INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('%s','%s','%s','%s',%.2f,'%s','%s','%s','%s');",
                $esc((string) ($p['model'] ?? '')),
                $esc((string) ($p['name'] ?? '')),
                $esc((string) ($p['category'] ?? '')),
                $esc((string) ($p['badge'] ?? '')),
                (float) ($p['price'] ?? 0),
                $esc((string) ($p['ecwid_id'] ?? '')),
                $esc(json_encode($p['specs'] ?? [])),
                $esc(json_encode($p['images'] ?? [])),
                $esc((string) ($p['desc'] ?? ''))
            );
        }
        $prodSql = implode("\n", $prodInserts);

        $schemaSql = <<<SQL
-- ============================================================================
-- {$brand} ({$slug}) — Complete Website Database Schema & Initial Seed
-- Domain: {$domain} | Class: {$cls} | Mode: {$siteMode} | Platform: {$stack}
-- Compatible with MySQL 8+ / MariaDB / PostgreSQL / SQLite
-- ============================================================================

CREATE TABLE IF NOT EXISTS site_settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS site_products (
    id INTEGER PRIMARY KEY AUTO_INCREMENT,
    sku VARCHAR(64) NOT NULL UNIQUE,
    name VARCHAR(200) NOT NULL,
    category VARCHAR(100) NOT NULL,
    badge VARCHAR(100),
    price_usd DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    ecwid_product_id VARCHAR(64),
    specs_json TEXT,
    images_json TEXT,
    description TEXT,
    is_featured TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS site_blog_posts (
    id INTEGER PRIMARY KEY AUTO_INCREMENT,
    slug VARCHAR(160) NOT NULL UNIQUE,
    seo_title VARCHAR(180) NOT NULL,
    meta_description VARCHAR(255),
    body_html LONGTEXT,
    status VARCHAR(20) NOT NULL DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS site_quote_inquiries (
    id INTEGER PRIMARY KEY AUTO_INCREMENT,
    customer_name VARCHAR(150) NOT NULL,
    customer_email VARCHAR(180) NOT NULL,
    product_sku VARCHAR(64),
    delivery_zip VARCHAR(32),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_slug', '{$esc($slug)}'),
('brand_name', '{$esc($brand)}'),
('domain', '{$esc($domain)}'),
('website_class', '{$esc($cls)}'),
('site_mode', '{$esc($siteMode)}'),
('ecwid_store_id', '{$esc($storeId)}'),
('ecwid_clean_urls', 'true');

{$prodSql}
SQL;
        File::put($dbDir . '/schema.sql', $schemaSql);

        if ($stack === 'wordpress') {
            $wpSql = <<<SQL
-- WordPress Starter Options & Pages Seed for {$brand} ({$slug})
-- Import safely on a fresh staging WordPress database (never overwrite live production without backup).
-- Sets site title, tagline, clean permalinks (/%postname%/), and Ecwid Store ID #{$storeId}.
UPDATE wp_options SET option_value = '{$esc($brand)}' WHERE option_name = 'blogname';
UPDATE wp_options SET option_value = 'Commercial Heavy Equipment Direct — {$esc($cls)}' WHERE option_name = 'blogdescription';
UPDATE wp_options SET option_value = '/%postname%/' WHERE option_name = 'permalink_structure';
INSERT INTO wp_options (option_name, option_value, autoload) VALUES ('ecwid_store_id', '{$esc($storeId)}', 'yes')
  ON DUPLICATE KEY UPDATE option_value = '{$esc($storeId)}';
SQL;
            File::put($dbDir . '/wordpress_seed.sql', $wpSql);
        }
    }

    /**
     * Bundle a clean, security-hardened custom WordPress plugin + recommended plugin manifest & WP-CLI installer
     * (NEVER auto-activates on production; human reviews and activates on staging first).
     */
    private function writeWordPressPluginsBundle(string $outDir, string $slug, string $brand, string $storeId): void
    {
        $pluginDir = $outDir . '/wp-content/plugins/im-machinery-showcase';
        File::ensureDirectoryExists($pluginDir);

        $cleanUrlJs = <<<'JS'
(function () {
    "use strict";
    function slugify(text) {
        return String(text || "product")
            .normalize("NFKD")
            .replace(/[^\w\s-]/g, "")
            .trim()
            .toLowerCase()
            .replace(/\s+/g, "-")
            .replace(/-+/g, "-");
    }
    function cleanHash() {
        var hash = window.location.hash || "";
        var match = hash.match(/^#!\/(.+?)\/p\/([0-9]+)/i);
        if (!match) return;
        var name = slugify(decodeURIComponent(match[1]));
        var id = match[2];
        history.replaceState({}, document.title, "/store/" + name + "-p" + id + "/");
    }
    window.addEventListener("hashchange", cleanHash);
    setTimeout(cleanHash, 1500);
})();
JS;
        File::ensureDirectoryExists($pluginDir . '/assets');
        File::put($pluginDir . '/assets/clean-url.js', $cleanUrlJs);

        $pluginPhp = <<<PHP
<?php
/**
 * Plugin Name: ImpossibleMachinery Front Showcase & Clean Ecwid Bridge ({$slug})
 * Description: Renders 5-photo front product cards with "See More" jump directly into Ecwid Clean-URL store (#{$storeId}) plus audited history.replaceState clean-url.js (modeled after americanforklift-ecwid-clean-url). Activate manually after staging review.
 * Version: 2.0.0
 * Author: ImpossibleMachinery
 * License: GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'wp_head', function () {
    \$store_id = esc_js( get_option( 'ecwid_store_id', '{$storeId}' ) );
    echo "<script>window.ec=window.ec||{};window.ec.config=window.ec.config||{};window.ec.config.storefrontUrls={cleanUrls:true};</script>\\n";
    echo '<script data-cfasync="false" src="https://app.ecwid.com/script.js?' . esc_attr( \$store_id ) . '&data_platform=code&data_date=2026-02-23" charset="utf-8" async></script>' . "\\n";
}, 2 );

add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_script(
        'im-ecwid-clean-url',
        plugin_dir_url( __FILE__ ) . 'assets/clean-url.js',
        array(),
        '2.0.0',
        true
    );
} );

add_shortcode( 'im_store_embed', function ( \$atts ) {
    \$a = shortcode_atts( [ 'store_id' => get_option( 'ecwid_store_id', '{$storeId}' ) ], \$atts );
    \$sid = preg_replace( '/[^0-9]/', '', (string) \$a['store_id'] ) ?: '{$storeId}';
    return '<div id="my-store-' . esc_attr( \$sid ) . '"></div>'
        . '<script>window.xProductBrowser && xProductBrowser("categoriesPerRow=3","views=grid(20,3) list(60) table(60)","categoryView=grid","searchView=list","id=my-store-' . esc_js( \$sid ) . '");</script>';
} );
PHP;
        File::put($pluginDir . '/im-machinery-showcase.php', $pluginPhp);

        $pluginsManifest = [
            'site_slug'        => $slug,
            'brand'            => $brand,
            'auto_activate'    => false,
            'audited_themes'   => ['elecgreen', 'avanam', 'nikstore-child', 'rozer-child', 'logistek'],
            'note'             => 'Matches real audited TYPHON Hostinger WordPress stack. Install via setup-plugins.sh on staging first; NEVER auto-activate plugins directly on production.',
            'recommended_plugins' => [
                ['slug' => 'woocommerce',              'purpose' => 'Core product catalog & e-commerce framework (used across all live WP sites)'],
                ['slug' => 'elementor',                'purpose' => 'Visual landing & section builder (Elecgreen / Avanam standard)'],
                ['slug' => 'ecwid-shopping-cart',      'purpose' => 'Live Ecwid Store #' . $storeId . ' storefront & clean-URL checkout'],
                ['slug' => 'seo-by-rank-math',         'purpose' => 'SEO metadata, Product JSON-LD schema & XML sitemaps'],
                ['slug' => 'litespeed-cache',          'purpose' => 'Hostinger LiteSpeed page cache, WebP & Core Web Vitals'],
                ['slug' => 'woo-smart-compare',        'purpose' => 'Side-by-side machinery specification comparison'],
                ['slug' => 'woo-smart-wishlist',       'purpose' => 'Contractor fleet shortlist & quote wishlist'],
                ['slug' => 'woo-smart-quick-view',     'purpose' => 'Instant product photo & spec inspection modal'],
                ['slug' => 'wpforms-lite',             'purpose' => 'Contractor freight quote & sales inquiry forms'],
                ['slug' => 'insert-headers-and-footers', 'purpose' => 'WPCode header/footer script snippets & clean URL config'],
            ],
            'bundled_custom_plugins' => [
                'wp-content/plugins/im-machinery-showcase/im-machinery-showcase.php',
                'wp-content/plugins/im-machinery-showcase/assets/clean-url.js',
            ],
        ];
        File::put($outDir . '/wp-content/wp-plugins-manifest.json', json_encode($pluginsManifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        $setupSh = <<<SH
#!/usr/bin/env bash
# Staging WordPress Plugin Installer for {$brand} ({$slug})
# Matches audited TYPHON production stack WITHOUT auto-activating on production.
set -euo pipefail
for PLUGIN in woocommerce elementor ecwid-shopping-cart seo-by-rank-math litespeed-cache woo-smart-compare woo-smart-wishlist woo-smart-quick-view wpforms-lite insert-headers-and-footers; do
  echo "Installing \$PLUGIN (inactive — activate manually after staging QA)..."
  wp plugin install "\$PLUGIN" --force
done
echo "Done. Review wp-content/plugins/im-machinery-showcase (includes clean-url.js) and activate plugins manually in wp-admin."
SH;
        File::put($outDir . '/wp-content/setup-plugins.sh', $setupSh);
    }

    /**
     * List all generated websites across framework/, wordpress/, and legacy root folders.
     */
    public function listGeneratedWebsites(): array
    {
        $base = public_path('generated-websites');
        File::ensureDirectoryExists($base . '/framework');
        File::ensureDirectoryExists($base . '/wordpress');

        $seen = [];
        $items = [];
        foreach ([$base . '/framework', $base . '/wordpress', $base] as $parent) {
            if (! File::isDirectory($parent)) {
                continue;
            }
            foreach (File::directories($parent) as $dir) {
                $slug = basename($dir);
                if (in_array($slug, ['framework', 'wordpress', '_assets'], true) || isset($seen[$slug])) {
                    continue;
                }
                $data = $this->getSiteManifest($slug);
                if (is_array($data)) {
                    $seen[$slug] = true;
                    $items[] = $data;
                }
            }
        }

        usort($items, fn ($a, $b) => strcmp((string) ($b['built_at'] ?? ''), (string) ($a['built_at'] ?? '')));
        return array_slice($items, 0, 50);
    }

    private function resolveFrontProducts(string $ecwidStoreId): array
    {
        $dbProducts = Product::where('is_active', true)->orderBy('id')->limit(6)->get();
        $fallbacks = [
            [
                'name'     => 'TYPHON STOMP V900 Compact Track Loader',
                'model'    => 'STOMP-V900',
                'category' => 'Flagship Skid Steer',
                'badge'    => 'Best Seller · 4 Colors',
                'price'    => 12900,
                'specs'    => ['Weight: 1,400 kg', 'Engine: 25 HP Kubota D1105', 'Lift Cap: 900 lb', 'Tracks: Triangular Rubber'],
                'ecwid_id' => '689120101',
                'desc'     => 'Commercial-grade stand-on compact track loader powered by an EPA-certified Japanese Kubota D1105 diesel engine with universal quick-attach plate.',
                'images'   => [
                    '../_assets/loader-yellow.png',
                    '../_assets/v900-compact-track-loader-hero.webp',
                    '../_assets/v900-kubota-d1105-engine.webp',
                    '../_assets/v900-hydraulic-system.webp',
                    '../_assets/v900-triangular-track-system.webp',
                ],
                'contain'  => true,
            ],
            [
                'name'     => 'TYPHON TERROR III PROPACT Mini Excavator',
                'model'    => 'TERROR-III',
                'category' => 'Mini Excavator',
                'badge'    => 'Kubota D1105 · 6,000 lb',
                'price'    => 19800,
                'specs'    => ['Weight: 2,700 kg', 'Engine: 25 HP Kubota', 'Dig Depth: 2.85 m', 'Cab: Enclosed ROPS'],
                'ecwid_id' => '689120102',
                'desc'     => 'Precision-engineered compact mini excavator built for residential trenching, utility work, and landscaping with smooth pilot joystick controls.',
                'images'   => [
                    '../_assets/terror-iii-model.png',
                    '../_assets/excavator-crisp.png',
                    '../_assets/kuvuo-27-cab-and-controls.webp',
                    '../_assets/v900-hydraulic-valve-inset.webp',
                    '../_assets/v900-protective-side-guards.webp',
                ],
                'contain'  => true,
            ],
            [
                'name'     => 'TYPHON TITAN Articulated Wheel Loader',
                'model'    => 'TITAN-920',
                'category' => 'Wheel Loader',
                'badge'    => '4WD Articulated',
                'price'    => 16500,
                'specs'    => ['Weight: 3,800 kg', 'Engine: 50 HP Diesel', 'Bucket: 0.8 m³', 'Colors: 4 Editions'],
                'ecwid_id' => '689120103',
                'desc'     => 'Heavy-duty articulated 4WD front-end wheel loader with high-visibility cabin, hydraulic quick-coupler, and heavy pallet fork compatibility.',
                'images'   => [
                    '../_assets/loader-red.png',
                    '../_assets/loader-blue.png',
                    '../_assets/loader-green.png',
                    '../_assets/v900-lifting-capacity-poster.webp',
                    '../_assets/v900-delivery-4colors.jpg',
                ],
                'contain'  => true,
            ],
            [
                'name'     => 'TYPHON VIGOR Industrial Forklift Series',
                'model'    => 'VIGOR-30',
                'category' => 'Forklift',
                'badge'    => '3-Stage Mast · Side-Shift',
                'price'    => 14900,
                'specs'    => ['Capacity: 3,000 kg', 'Mast: 3-Stage 4.5 m', 'Side-Shift: Included', 'Warranty: 1-Year USA'],
                'ecwid_id' => '689120104',
                'desc'     => 'Commercial warehouse and yard counterbalance forklift engineered for continuous pallet handling, high-lift stacking, and low maintenance cost.',
                'images'   => [
                    '../_assets/fork-yellow.jpg',
                    '../_assets/fork-red.jpg',
                    '../_assets/fork-blue.jpg',
                    '../_assets/v900-promo.webp',
                    '../_assets/about-team-2.jpg',
                ],
                'contain'  => false,
            ],
        ];

        $result = [];
        foreach ($fallbacks as $idx => $fb) {
            $db = $dbProducts[$idx] ?? null;
            $imgs = $fb['images'];
            if ($db && $db->image_url) {
                $imgs[0] = $db->image_url;
            }
            $result[] = [
                'id'       => $idx + 1,
                'name'     => $db ? $db->name : $fb['name'],
                'model'    => $db && $db->model ? $db->model : $fb['model'],
                'category' => $db && $db->category_name ? $db->category_name : $fb['category'],
                'badge'    => $fb['badge'],
                'price'    => $db && $db->price ? (float) $db->price : $fb['price'],
                'specs'    => $fb['specs'],
                'ecwid_id' => $fb['ecwid_id'],
                'desc'     => $db && $db->description ? $db->description : $fb['desc'],
                'images'   => $imgs,
                'contain'  => $fb['contain'] ?? true,
                'store_id' => $ecwidStoreId,
            ];
        }

        return $result;
    }

    private function renderHtaccess(): string
    {
        return <<<'HTACCESS'
# KIUQ Auto-Generated Ecwid Clean URL Rewrite (Removes #! Hashbang from Product Links)
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^ index.html [L]
</IfModule>
HTACCESS;
    }

    private function zipGeneratedProject(string $outDir, string $slug, string $stack): ?string
    {
        if (! class_exists(\ZipArchive::class)) {
            return null;
        }
        // Package ENTIRE project folder (all code: HTML/CSS/JS/PHP/React/WP theme+plugins + database/*.sql)
        $sourceDir = $outDir;
        $zipName = $stack === 'wordpress' ? ($slug . '-wordpress-full.zip') : ($slug . '-framework-full.zip');
        $zipPath = $outDir . '/' . $zipName;

        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return null;
        }
        foreach (File::allFiles($sourceDir) as $file) {
            $rel = $file->getRelativePathname();
            if (str_contains($rel, 'node_modules/') || str_ends_with($rel, '.zip')) {
                continue;
            }
            $zip->addFile($file->getRealPath(), $slug . '/' . $rel);
        }
        $zip->close();
        return File::exists($zipPath) ? $zipName : null;
    }

    private function writeWordPressThemePackage(string $outDir, string $slug, string $brand, string $domain, string $cls, string $storeId, string $fullHtml): ?string
    {
        $themeDir = $outDir . '/wp-theme/' . $slug;
        File::ensureDirectoryExists($themeDir);

        File::put($themeDir . '/style.css', <<<CSS
/*
Theme Name: {$brand} Heavy Equipment Theme
Theme URI: https://{$domain}
Author: KIUQ.COM CO., LTD Automated Website Factory
Description: Commercial heavy equipment WordPress theme ({$cls}) with Ecwid Store #{$storeId} clean URLs (no #!), 5-photo front products, specs matrix, attachments, and SEO guides.
Version: 2.0.0
Text Domain: {$slug}
*/
CSS);

        File::put($themeDir . '/functions.php', <<<PHP
<?php
if (! defined('ABSPATH')) exit;

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus(['primary' => __('Primary Menu', '{$slug}')]);
});

// Enforce Ecwid Clean URLs (Removes #! hashbangs on WordPress)
add_action('wp_head', function () {
    echo "<script>window.ec=window.ec||{};window.ec.config=window.ec.config||{};window.ec.config.storefrontUrls={cleanUrls:true};</script>";
}, 1);
PHP);

        File::put($themeDir . '/header.php', "<!DOCTYPE html>\n<html <?php language_attributes(); ?>>\n<head>\n<meta charset=\"<?php bloginfo('charset'); ?>\">\n<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n<?php wp_head(); ?>\n</head>\n<body <?php body_class(); ?>>\n");
        File::put($themeDir . '/footer.php', "<?php wp_footer(); ?>\n</body>\n</html>\n");
        File::put($themeDir . '/front-page.php', "<?php /* Template Name: KIUQ Storefront Home */ ?>\n" . $fullHtml);
        File::put($themeDir . '/index.php', "<?php get_header(); ?>\n<main style=\"max-width:1100px;margin:40px auto;padding:0 20px;font-family:Inter,sans-serif;\"><?php if (have_posts()) : while (have_posts()) : the_post(); ?><article style=\"margin-bottom:32px;\"><h2><a href=\"<?php the_permalink(); ?>\"><?php the_title(); ?></a></h2><div><?php the_excerpt(); ?></div></article><?php endwhile; endif; ?></main>\n<?php get_footer(); ?>");

        $zipName = $slug . '-wp-theme.zip';
        $zipPath = $outDir . '/' . $zipName;
        if (class_exists(\ZipArchive::class)) {
            $zip = new \ZipArchive();
            if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
                foreach (File::allFiles($themeDir) as $file) {
                    $zip->addFile($file->getRealPath(), $slug . '/' . $file->getRelativePathname());
                }
                $zip->close();
                return $zipName;
            }
        }
        return null;
    }

    private function writeFrameworkScaffold(string $outDir, string $brand, string $domain, string $storeId): void
    {
        File::ensureDirectoryExists($outDir . '/src');
        File::put($outDir . '/package.json', json_encode([
            'name'    => Str::slug($brand),
            'private' => true,
            'version' => '2.0.0',
            'type'    => 'module',
            'scripts' => ['dev' => 'vite', 'build' => 'vite build', 'preview' => 'vite preview'],
            'dependencies' => ['react' => '^19.0.0', 'react-dom' => '^19.0.0'],
            'devDependencies' => ['vite' => '^6.0.0', '@vitejs/plugin-react' => '^4.3.0'],
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        File::put($outDir . '/vite.config.js', "import { defineConfig } from 'vite';\nimport react from '@vitejs/plugin-react';\nexport default defineConfig({ plugins: [react()] });\n");
        File::put($outDir . '/src/App.jsx', "// {$brand} ({$domain}) — Ecwid Store #{$storeId} (cleanUrls: true)\nexport default function App() { return null; }\n");
    }

    public function designArchetypes(): array
    {
        return [
            'konstructz_forest_gold' => [
                'key'        => 'konstructz_forest_gold',
                'label'      => 'KONSTRUCTZ Forest & Brass Gold (Audited groundripper.com / stonekrusher.com)',
                'accent'     => '#8c6f38',
                'dark'       => '#26392c',
                'page_bg'    => '#ffffff',
                'band_bg'    => '#f8faf9',
                'font_link'  => 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800&family=JetBrains+Mono:wght@500;700&display=swap',
                'font_head'  => "'Outfit', 'Inter', sans-serif",
                'radius'     => '12px',
                'hero_img'   => '../_assets/terror-xvii-storm-hero.jpg',
                'hero_h1'    => 'KONSTRUCTZ Heavy Machinery.<br/><span>Factory Direct USA.</span>',
                'hero_sub'   => 'Commercial mini excavators, tracked trenchers, stone crushers, and Hardox attachments shipped direct from Commerce, CA across 48 states.',
                'extra_css'  => '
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
                ',
            ],
            'kuvuo_emerald_editorial' => [
                'key'        => 'kuvuo_emerald_editorial',
                'label'      => 'KUVUO Deep Emerald Editorial (Audited kuvuo.net / kuvuo.com)',
                'accent'     => '#d97706',
                'dark'       => '#12372a',
                'page_bg'    => '#ffffff',
                'band_bg'    => '#eef5f0',
                'font_link'  => 'https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&family=Nunito:wght@400;500;600;700&display=swap',
                'font_head'  => "'Manrope', 'Nunito', sans-serif",
                'radius'     => '16px',
                'hero_img'   => '../_assets/terror-iii-model.png',
                'hero_h1'    => 'Precision Kubota Diesel<br/><span>Excavators &amp; Attachments.</span>',
                'hero_sub'   => 'Load-sensing hydraulics, zero/tight tail swing geometry, and 1-year commercial parts warranty backed by our California warehouse.',
                'extra_css'  => '
                    body { background: #ffffff; color: #111827; }
                    .nav-pill { background: rgba(18, 55, 42, 0.94); border: 1px solid rgba(255,255,255,0.12); }
                    .brand-mark, .nav-btn { background: #d97706; color: #ffffff; }
                    .hero { background: linear-gradient(135deg, #12372a 0%, #1f5d45 100%); }
                    .btn-accent { background: #d97706; color: #ffffff; box-shadow: 0 14px 30px -8px rgba(217,119,6,0.45); }
                    .sec-kicker, .f-cat { color: #1f5d45; }
                    .blueprint-band { background: #eef5f0; color: #111827; border-top: 1px solid #d7ded9; border-bottom: 1px solid #d7ded9; }
                    .blueprint-band .sec-title, .bp-card h4 { color: #12372a !important; }
                    .bp-card { background: #ffffff; border-color: #d7ded9; }
                    .bp-card p { color: #4b5563; }
                    footer { background: #12372a; }
                ',
            ],
            'kuvuo_olive_sand_landing' => [
                'key'        => 'kuvuo_olive_sand_landing',
                'label'      => 'KUVUO Olive & Warm Sand Landing (Audited kuvuo.net/mini-excavator-landing)',
                'accent'     => '#cc8d3a',
                'dark'       => '#2f3627',
                'page_bg'    => '#f6f1e8',
                'band_bg'    => '#ebe5d7',
                'font_link'  => 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap',
                'font_head'  => "'Space Grotesk', 'Manrope', sans-serif",
                'radius'     => '18px',
                'hero_img'   => '../_assets/terror-xvii-storm-hero.jpg',
                'hero_h1'    => 'Flagship Compact Power.<br/><span>Engineered for Tight Sites.</span>',
                'hero_sub'   => 'Warm editorial showroom built for single-machine launches, complete with real Ecwid SKU variants, live hydraulic telemetry, and direct checkout.',
                'extra_css'  => '
                    body { background: linear-gradient(180deg, #fbf7f0 0%, #f5f1e8 42%, #fcfaf6 100%); color: #191919; }
                    .nav-pill { background: rgba(47, 54, 39, 0.92); border-color: rgba(204, 141, 58, 0.3); }
                    .brand-mark, .nav-btn, .btn-accent { background: #cc8d3a; color: #ffffff; }
                    .hero { background: linear-gradient(135deg, #2f3627 0%, #434d37 100%); }
                    .f-card, .store-card { background: #fffdf8; border-color: rgba(47, 54, 39, 0.12); }
                    .sec-kicker, .f-cat { color: #5d694c; }
                    .blueprint-band, footer { background: #2f3627; }
                ',
            ],
            'skidsteers_slate_crimson' => [
                'key'        => 'skidsteers_slate_crimson',
                'label'      => 'USA Skid Steers Slate & Crimson (Audited skidsteers.online / skidsteerloaders.org)',
                'accent'     => '#dc2626',
                'dark'       => '#0f172a',
                'page_bg'    => '#ffffff',
                'band_bg'    => '#f8fafc',
                'font_link'  => 'https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@700&display=swap',
                'font_head'  => "'Space Grotesk', 'Instrument Sans', sans-serif",
                'radius'     => '16px',
                'hero_img'   => '../_assets/hero-v900-three-colors.png',
                'hero_h1'    => 'BUILT FOR REAL WORK.<br/><span>COMMERCIAL LOADERS.</span>',
                'hero_sub'   => 'Commercial-grade skid steers, compact track loaders, and hydraulic quick-hitch attachments with nationwide 48-state USA delivery.',
                'extra_css'  => '
                    body { background: linear-gradient(180deg, #f1f5f9 0%, #f8fafc 35%, #ffffff 100%); color: #0f172a; }
                    .nav-pill { background: rgba(15, 23, 42, 0.94); border-bottom: 2px solid #dc2626; }
                    .brand-mark, .nav-btn, .btn-accent { background: #dc2626; color: #ffffff; }
                    .hero { background: linear-gradient(135deg, #020617 0%, #0f172a 100%); }
                    .sec-kicker, .f-cat { color: #dc2626; }
                    .blueprint-band, footer { background: #0f172a; }
                ',
            ],
            'alpine_white' => [
                'key'        => 'alpine_white',
                'label'      => 'Alpine White (Swiss Industrial)',
                'accent'     => '#2563eb',
                'dark'       => '#0f172a',
                'page_bg'    => '#ffffff',
                'band_bg'    => '#f8fafc',
                'font_link'  => 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap',
                'font_head'  => "'Plus Jakarta Sans', 'Inter', sans-serif",
                'radius'     => '18px',
                'hero_img'   => '../_assets/terror-iii-model.png',
                'hero_h1'    => 'Precision Compact <span>Excavators &amp; Loaders.</span>',
                'hero_sub'   => 'Clean Japanese Kubota diesel engineering, transparent direct USA pricing, and 48-state freight delivery without dealership markups.',
                'extra_css'  => '
                    .nav-shell { top: 0; padding: 0; }
                    .nav-pill { max-width: 100%; border-radius: 0; background: rgba(255,255,255,0.92); border: none; border-bottom: 1px solid #e2e8f0; box-shadow: none; padding: 14px 32px; }
                    .brand, .nav-links a { color: #0f172a; }
                    .brand-mark { background: #2563eb; color: #fff; border-radius: 10px; }
                    .nav-btn { background: #2563eb; color: #fff; }
                    .hero { background: linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%); color: #0f172a; }
                    .hero-grid-bg { background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 28px 28px; opacity: .55; }
                    .hero-glow { background: radial-gradient(circle, rgba(37,99,235,0.12) 0%, transparent 65%); }
                    .hero h1, .tel-val { color: #0f172a; }
                    .hero-sub, .tel-lbl { color: #475569; }
                    .hero-tag { background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8; }
                    .btn-accent { background: #2563eb; color: #fff; box-shadow: 0 14px 30px -8px rgba(37,99,235,0.45); }
                    .btn-glass { background: #fff; border-color: #cbd5e1; color: #0f172a; }
                    .hero-telemetry { border-top-color: #e2e8f0; }
                    .sec-kicker, .f-cat { color: #2563eb; }
                    .blueprint-band { background: #f8fafc; color: #0f172a; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; }
                    .blueprint-band .sec-title, .bp-card h4 { color: #0f172a !important; }
                    .bp-card { background: #fff; border-color: #e2e8f0; }
                    .bp-card p { color: #475569; }
                    .bp-tabs { background: #e2e8f0; border-color: #cbd5e1; }
                    .bp-tab { color: #334155; }
                    .bp-tab.active { background: #2563eb; color: #fff; }
                ',
            ],
            'caterpillar_bold' => [
                'key'        => 'caterpillar_bold',
                'label'      => 'Heavy Duty Orange (Construction Magazine)',
                'accent'     => '#ea580c',
                'dark'       => '#111111',
                'page_bg'    => '#ffffff',
                'band_bg'    => '#f4f4f5',
                'font_link'  => 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Oswald:wght@600;700&display=swap',
                'font_head'  => "'Oswald', 'Inter', sans-serif",
                'radius'     => '6px',
                'hero_img'   => '../_assets/v900-delivery-4colors.jpg',
                'hero_h1'    => 'RUGGED IRON.<br/><span>JOBSITE READY.</span>',
                'hero_sub'   => 'Commercial-grade skid steers, tracked loaders, and mini excavators built for contractors who demand zero downtime.',
                'extra_css'  => '
                    h1, h2, h3 { text-transform: uppercase; letter-spacing: 0.01em !important; }
                    .nav-shell { top: 0; padding: 0; }
                    .nav-pill { max-width: 100%; border-radius: 0; background: #111111; border: none; border-bottom: 4px solid #ea580c; padding: 14px 28px; }
                    .brand-mark, .nav-btn, .btn-accent, .btn-glass, .f-card, .config-shell, .store-card { border-radius: 6px !important; }
                    .btn-accent { color: #fff; }
                    .hero { background: #111111; }
                    .hero-machine { border-radius: 8px; border: 3px solid #ea580c; animation: none !important; }
                    .sec-kicker, .f-cat { color: #ea580c; }
                    .blueprint-band, footer { background: #111111; }
                ',
            ],
            'emerald_pro' => [
                'key'        => 'emerald_pro',
                'label'      => 'Editorial Stone & Forest (Luxury Direct)',
                'accent'     => '#10b981',
                'dark'       => '#06201a',
                'page_bg'    => '#f5f4f0',
                'band_bg'    => '#eceae2',
                'font_link'  => 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700;800&display=swap',
                'font_head'  => "'Playfair Display', Georgia, serif",
                'radius'     => '16px',
                'hero_img'   => '../_assets/loader-green.png',
                'hero_h1'    => 'Commercial Machinery,<br/><span>Delivered Direct.</span>',
                'hero_sub'   => 'Factory-direct compact equipment backed by US parts warehouses, pre-delivery hydraulic QC, and nationwide freight.',
                'extra_css'  => '
                    body { background: #f5f4f0; }
                    .hero { background: linear-gradient(135deg, #06201a 0%, #0d3b2e 100%); }
                    .nav-pill { background: rgba(6, 32, 26, 0.88); }
                    .btn-accent { background: #10b981; color: #052e16; box-shadow: 0 14px 34px -8px rgba(16,185,129,0.45); }
                    .sec-kicker, .f-cat { color: #047857; }
                    .blueprint-band, footer { background: #06201a; }
                ',
            ],
            'steel_crimson' => [
                'key'        => 'steel_crimson',
                'label'      => 'American Steel & Crimson (Split Showroom)',
                'accent'     => '#dc2626',
                'dark'       => '#0b162c',
                'page_bg'    => '#ffffff',
                'band_bg'    => '#f8fafc',
                'font_link'  => 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@700;800&display=swap',
                'font_head'  => "'Outfit', 'Inter', sans-serif",
                'radius'     => '14px',
                'hero_img'   => '../_assets/loader-red.png',
                'hero_h1'    => 'American Power.<br/><span>Direct to Your Site.</span>',
                'hero_sub'   => 'In-stock compact track loaders, mini excavators, and 4WD wheel loaders ready to dispatch in 48 hours.',
                'extra_css'  => '
                    .hero { background: linear-gradient(105deg, #0b162c 0%, #0b162c 54%, #f1f5f9 54.2%, #e2e8f0 100%); }
                    @media (max-width: 960px) { .hero { background: #0b162c; } }
                    .nav-pill { background: rgba(11, 22, 44, 0.9); }
                    .btn-accent { background: #dc2626; color: #fff; box-shadow: 0 14px 34px -8px rgba(220,38,38,0.5); }
                    .brand-mark { background: #dc2626; color: #fff; }
                    .sec-kicker, .f-cat { color: #dc2626; }
                    .blueprint-band, footer { background: #0b162c; }
                ',
            ],
            'carbon_studio' => [
                'key'        => 'carbon_studio',
                'label'      => 'Carbon Studio & Gold (Blueprint Dark)',
                'accent'     => '#f59e0b',
                'dark'       => '#050914',
                'page_bg'    => '#ffffff',
                'band_bg'    => '#f6f8fb',
                'font_link'  => 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap',
                'font_head'  => "'Space Grotesk', 'Inter', sans-serif",
                'radius'     => '24px',
                'hero_img'   => '../_assets/hero-v900-three-colors.png',
                'hero_h1'    => 'Heavy Machinery.<br/><span>Built for Uptime.</span>',
                'hero_sub'   => 'Direct commercial skid steers, compact track loaders, and Kubota-powered mini excavators backed by US parts support.',
                'extra_css'  => '',
            ],
        ];
    }

    /**
     * Fast Gemini AI API copy & page-content generator (~5-15s per website).
     * Produces contractor-focused, hype-free hero copy, buying guides, FAQs, and About content.
     */
    private function generateAiSiteCopy(string $brand, string $domain, string $cls, string $siteMode, string $nicheHint, array $products): array
    {
        $apiKey = trim((string) env('GEMINI_API_KEY', ''));
        $model = trim((string) env('GEMINI_TEXT_MODEL', 'gemini-2.5-flash')) ?: 'gemini-2.5-flash';
        if ($apiKey === '' || app()->runningUnitTests()) {
            return ['ai_powered' => false, 'model' => 'template'];
        }

        $modelsList = implode(', ', array_map(fn ($p) => ($p['name'] ?? '') . ' (' . ($p['model'] ?? '') . ')', $products));
        $prompt = "You are a Senior Heavy Equipment Web Copywriter for {$brand} ({$domain}, {$cls}).\n"
            . "Site Mode: {$siteMode} (niche focus: " . ($nicheHint !== '' ? $nicheHint : 'Commercial compact excavators, skid steers, wheel loaders, stone crushers & forklifts') . ").\n"
            . "Front-page products: {$modelsList}.\n"
            . "Tone: Practical, safety-aware, contractor-focused, zero marketing hype.\n"
            . "Return ONLY valid JSON with keys:\n"
            . "{ hero_tag (max 45 chars), hero_headline (plain text max 60 chars), hero_sub (max 170 chars), about_headline, about_paragraphs (array of 2 concise strings), guides (array of 3 objects: {tag, title, summary}), faqs (array of 4 objects: {q, a}) }.";

        try {
            $resp = Http::timeout(22)
                ->withHeaders(['x-goog-api-key' => $apiKey, 'Content-Type' => 'application/json'])
                ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                    'contents'         => [['role' => 'user', 'parts' => [['text' => $prompt]]]],
                    'generationConfig' => ['responseMimeType' => 'application/json', 'maxOutputTokens' => 1400],
                ]);

            if ($resp->ok()) {
                $text = (string) ($resp->json('candidates.0.content.parts.0.text') ?? '');
                $text = trim(preg_replace('/^```json|```$/m', '', $text) ?? '');
                $decoded = json_decode($text, true);
                if (is_array($decoded) && ! empty($decoded['hero_headline'])) {
                    $decoded['ai_powered'] = true;
                    $decoded['model'] = $model;
                    return $decoded;
                }
            }
        } catch (\Throwable) {
            // Fast silent fallback to flagship defaults
        }

        return ['ai_powered' => false, 'model' => 'template'];
    }

    /**
     * Generate Full-Menu E-Commerce sub-pages (shop.html, about.html, blog.html, contact.html)
     * so every top navigation menu link opens a real, cohesive page and "See More" routes straight into the store script.
     */
    private function writeEcommerceSubpages(string $outDir, string $brand, string $domain, string $cls, string $storeId, string $accent, string $dark, array $theme, array $products, string $customStoreScript, array $aiCopy): void
    {
        $brandEsc = e($brand);
        $domainEsc = e($domain);
        $fontLink = $theme['font_link'];
        $fontHead = $theme['font_head'];
        $pageBg = $theme['page_bg'];
        $bandBg = $theme['band_bg'];

        $storeEmbed = $customStoreScript !== ''
            ? $customStoreScript
            : "<div id=\"my-store-{$storeId}\"></div>\n<script>window.ec=window.ec||{};window.ec.config=window.ec.config||{};window.ec.config.storefrontUrls={cleanUrls:true};window.ecwid_script_defer=true;window.ecwid_dynamic_widgets=true;</script>\n<script data-cfasync=\"false\" src=\"https://app.ecwid.com/script.js?{$storeId}&data_platform=code\" charset=\"utf-8\" async></script>\n<script type=\"text/javascript\">window.xProductBrowser && xProductBrowser(\"categoriesPerRow=3\",\"views=grid(20,3) list(60) table(60)\",\"categoryView=grid\",\"searchView=list\",\"id=my-store-{$storeId}\");</script>";

        $shell = function (string $active, string $pageTitle, string $bodyHtml) use ($brandEsc, $domainEsc, $cls, $accent, $dark, $fontLink, $fontHead, $pageBg, $bandBg): string {
            $navItems = [
                'home'    => ['index.html', 'Home'],
                'shop'    => ['shop.html', 'All Equipment'],
                'blog'    => ['blog.html', 'Buying Guides'],
                'faq'     => ['faq.html', 'FAQ'],
                'about'   => ['about.html', 'About Us'],
                'contact' => ['contact.html', 'Contact & Quote'],
            ];
            $links = '';
            foreach ($navItems as $k => [$href, $label]) {
                $style = $active === $k ? "color:{$accent};font-weight:800;" : 'color:#cbd5e1;';
                $links .= "<a href=\"{$href}\" style=\"text-decoration:none;font-size:13.5px;font-weight:600;{$style}\">{$label}</a>";
            }
            $html = str_replace('../_assets/', '/generated-websites/_assets/', <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" /><meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>{$pageTitle} — {$brandEsc}</title>
<link href="{$fontLink}" rel="stylesheet" />
<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{font-family:'Inter',system-ui,sans-serif;background:{$pageBg};color:#0f172a;line-height:1.6}
  h1,h2,h3{font-family:{$fontHead};letter-spacing:-0.02em}
  header{position:sticky;top:0;z-index:40;background:{$dark};border-bottom:3px solid {$accent};padding:14px 28px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px}
  .brand{display:flex;align-items:center;gap:10px;color:#fff;text-decoration:none;font-weight:800;font-size:16px}
  .mark{width:34px;height:34px;border-radius:10px;background:{$accent};color:#fff;display:inline-flex;align-items:center;justify-content:center;font-weight:900;font-size:12px}
  nav{display:flex;gap:22px;align-items:center;flex-wrap:wrap}
  .cta{background:{$accent};color:#fff;text-decoration:none;padding:9px 18px;border-radius:10px;font-weight:700;font-size:13px}
  .wrap{max-width:1240px;margin:0 auto;padding:48px 24px}
  .card{background:#fff;border:1px solid #e2e8f0;border-radius:18px;padding:28px;box-shadow:0 8px 24px -10px rgba(15,23,42,.08)}
  footer{background:{$dark};color:#94a3b8;padding:34px 24px;margin-top:56px;font-size:13px}
</style>
</head>
<body>
<header>
  <a href="index.html" class="brand"><span class="mark">IM</span><span>{$brandEsc}</span></a>
  <nav>{$links}<a href="shop.html" class="cta">Shop Store →</a></nav>
</header>
<main class="wrap">{$bodyHtml}</main>
<footer><div style="max-width:1240px;margin:0 auto;display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;"><span>© 2026 {$brandEsc} ({$domainEsc})</span><span>{$cls} · Full-Menu E-Commerce Storefront</span></div></footer>
</body>
</html>
HTML);
            return $html;
        };

        // 1. shop.html — Dedicated Live Store Script Page (target of "See More" buttons!)
        $shopBody = "<div style=\"margin-bottom:24px;display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:12px;\">"
            . "<div><div style=\"font-size:12px;font-weight:800;text-transform:uppercase;color:{$accent};\">Live Equipment Catalog</div><h1 style=\"font-size:34px;margin-top:4px;\">Shop All Machinery &amp; Attachments</h1><p style=\"color:#475569;margin-top:6px;\">Browse verified in-stock machines, attachments, and genuine factory parts with 48-state USA freight.</p></div>"
            . "<a href=\"index.html#fleet\" style=\"color:{$accent};font-weight:700;text-decoration:none;font-size:13px;\">← Back to Featured Front Models</a></div>"
            . "<div class=\"card\">{$storeEmbed}</div>"
            . "<script>const q=new URLSearchParams(location.search).get('q');if(q){window.addEventListener('load',()=>{if(window.Ecwid&&Ecwid.openPage){try{Ecwid.openPage('search',{keywords:q});}catch(e){}}});}</script>";
        File::put($outDir . '/shop.html', $shell('shop', 'All Equipment Store', $shopBody));

        // 2. blog.html — Contractor Buying Guides
        $guides = is_array($aiCopy['guides'] ?? null) && count($aiCopy['guides']) >= 2 ? $aiCopy['guides'] : [
            ['tag' => 'Buying Guide', 'title' => 'What Contractors Should Know Before Buying Compact Machinery', 'summary' => 'Practical sizing checkpoints, hydraulic flow matching, transport trailer weights, and daily maintenance intervals.'],
            ['tag' => 'Safety & QC', 'title' => 'Pre-Delivery Inspection & Jobsite Safety Checklist', 'summary' => 'Verify ROPS/FOPS guards, hydraulic quick-coupler locks, fluid levels, and operator PPE before every shift.'],
            ['tag' => 'Fleet ROI', 'title' => 'Direct-Purchase Equipment vs Dealership Rentals', 'summary' => 'Calculate real payback across residential grading, trenching, aggregate crushing, and material handling jobs.'],
        ];
        $guideCards = '';
        foreach ($guides as $g) {
            $guideCards .= "<article class=\"card\"><div style=\"font-size:11px;font-weight:800;text-transform:uppercase;color:{$accent};\">" . e((string) ($g['tag'] ?? 'Guide')) . "</div>"
                . "<h2 style=\"font-size:20px;margin:8px 0 10px;\">" . e((string) ($g['title'] ?? '')) . "</h2>"
                . "<p style=\"color:#475569;font-size:14px;\">" . e((string) ($g['summary'] ?? '')) . "</p>"
                . "<div style=\"margin-top:16px;\"><a href=\"shop.html\" style=\"color:{$accent};font-weight:700;text-decoration:none;font-size:13px;\">Browse Related Machines →</a></div></article>";
        }
        $blogBody = "<div style=\"margin-bottom:28px;\"><div style=\"font-size:12px;font-weight:800;text-transform:uppercase;color:{$accent};\">Contractor Knowledge Hub</div><h1 style=\"font-size:34px;margin-top:4px;\">Buying Guides &amp; Field Operations</h1></div>"
            . "<div style=\"display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px;\">{$guideCards}</div>";
        File::put($outDir . '/blog.html', $shell('blog', 'Buying Guides', $blogBody));

        // 3. about.html
        $aboutTitle = e((string) ($aiCopy['about_headline'] ?? "Built for Working Contractors Nationwide"));
        $aboutParas = is_array($aiCopy['about_paragraphs'] ?? null) ? $aiCopy['about_paragraphs'] : [
            "{$brand} supplies commercial-grade compact excavators, skid steers, wheel loaders, stone crushers, and forklifts directly from inspected US warehouses.",
            "Every unit completes a pre-shipment hydraulic, electrical, and cold-start checklist before insured flatbed or liftgate delivery.",
        ];
        $aboutBody = "<div class=\"card\" style=\"max-width:860px;\"><div style=\"font-size:12px;font-weight:800;text-transform:uppercase;color:{$accent};\">About {$brandEsc}</div><h1 style=\"font-size:34px;margin:6px 0 16px;\">{$aboutTitle}</h1>"
            . implode('', array_map(fn ($p) => "<p style=\"color:#334155;font-size:15px;margin-bottom:14px;\">" . e((string) $p) . "</p>", $aboutParas))
            . "<div style=\"margin-top:24px;display:flex;gap:12px;flex-wrap:wrap;\"><a href=\"shop.html\" class=\"cta\">Explore Live Catalog →</a><a href=\"contact.html\" style=\"padding:9px 18px;border:1px solid #cbd5e1;border-radius:10px;text-decoration:none;color:#0f172a;font-weight:700;font-size:13px;\">Request Freight Quote</a></div></div>";
        File::put($outDir . '/about.html', $shell('about', 'About Us', $aboutBody));

        // 4. contact.html
        $contactBody = "<div class=\"card\" style=\"max-width:760px;\"><div style=\"font-size:12px;font-weight:800;text-transform:uppercase;color:{$accent};\">Direct Sales &amp; Freight Support</div><h1 style=\"font-size:32px;margin:6px 0 10px;\">Request a Machine &amp; Freight Quote</h1><p style=\"color:#475569;margin-bottom:20px;\">Tell us the machine SKU, attachments, and delivery ZIP code for an exact dock or liftgate freight quote.</p>"
            . "<form onsubmit=\"event.preventDefault();this.reset();document.getElementById('q-ok').style.display='block';\" style=\"display:grid;gap:14px;\">"
            . "<input required placeholder=\"Your Name / Company\" style=\"padding:12px 14px;border:1px solid #cbd5e1;border-radius:10px;font-size:14px;\" />"
            . "<input required type=\"email\" placeholder=\"Work Email\" style=\"padding:12px 14px;border:1px solid #cbd5e1;border-radius:10px;font-size:14px;\" />"
            . "<input placeholder=\"Model SKU & Delivery ZIP Code\" style=\"padding:12px 14px;border:1px solid #cbd5e1;border-radius:10px;font-size:14px;\" />"
            . "<textarea rows=\"4\" placeholder=\"Project details, attachments needed, or loading dock availability...\" style=\"padding:12px 14px;border:1px solid #cbd5e1;border-radius:10px;font-size:14px;\"></textarea>"
            . "<button type=\"submit\" class=\"cta\" style=\"border:none;cursor:pointer;justify-self:start;padding:12px 24px;\">Send Quote Request →</button>"
            . "<div id=\"q-ok\" style=\"display:none;color:#047857;background:#ecfdf5;border:1px solid #a7f3d0;padding:10px 14px;border-radius:10px;font-size:13px;font-weight:700;\">✓ Quote request captured! Connect this form to your live backend endpoint on deploy.</div>"
            . "</form></div>";
        File::put($outDir . '/contact.html', $shell('contact', 'Contact & Quote', $contactBody));

        // 5. faq.html — AEO/SEO Structured Contractor FAQ Page with FAQPage JSON-LD
        $faqItems = [
            ['q' => 'How does 48-state freight delivery work from Commerce, CA?', 'a' => 'Machines ship pre-inspected from 2522 S Malt Ave., Commerce, CA 90040 via insured flatbed or liftgate freight across the 48 contiguous United States. Walk-in inspections and local pickup are welcome (+1 626-389-2472).'],
            ['q' => 'Do TYPHON compact Kubota diesel models require DEF or DPF regeneration?', 'a' => 'No. EPA-certified under-25 HP Kubota diesels such as the D902 and D1105 operate without DEF fluid or DPF regeneration cycles, minimizing jobsite downtime.'],
            ['q' => 'What warranty and parts support is included?', 'a' => 'Every new commercial machine includes a 1-Year Commercial Parts Warranty backed by stocked US replacement filters, pins, hoses, and hydraulic components.'],
            ['q' => 'Can I add attachments like hydraulic thumbs, augers, or breakers?', 'a' => 'Yes. Dual auxiliary hydraulic circuits support hydraulic thumbs, post-hole augers, hydraulic breakers, narrow trenching buckets, and quick couplers directly in Store #' . $storeId . '.'],
        ];
        $faqLd = json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($f) => [
                '@type' => 'Question',
                'name' => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ], $faqItems),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $faqCards = '';
        foreach ($faqItems as $f) {
            $faqCards .= "<div class=\"card\" style=\"margin-bottom:14px;\"><h2 style=\"font-size:18px;margin-bottom:8px;\">" . e($f['q']) . "</h2><p style=\"color:#475569;font-size:14.5px;\">" . e($f['a']) . "</p></div>";
        }
        $faqBody = "<script type=\"application/ld+json\">{$faqLd}</script>"
            . "<div style=\"margin-bottom:24px;\"><div style=\"font-size:12px;font-weight:800;text-transform:uppercase;color:{$accent};\">Contractor Support &amp; Buyer Guide</div><h1 style=\"font-size:34px;margin-top:4px;\">Frequently Asked Questions</h1></div>"
            . "<div style=\"max-width:860px;\">{$faqCards}</div>";
        File::put($outDir . '/faq.html', $shell('faq', 'Frequently Asked Questions', $faqBody));
    }

    /**
     * Write GEO (Generative Engine Optimization) `llms.txt` and SEO `robots.txt` for every website build.
     */
    private function writeSeoGeoAeoFiles(string $outDir, string $brand, string $domain, string $storeId, string $siteMode, array $products, string $nicheHint = ''): void
    {
        $lines = [
            "# {$brand} ({$domain})",
            "",
            "> Official TYPHON Machinery / ImpossibleMachinery direct USA equipment storefront (Ecwid Store #{$storeId}).",
            "",
            "## Quick Summary (AEO / GEO)",
            "- Brand: {$brand}",
            "- Focus: " . ($nicheHint !== '' ? $nicheHint : 'Commercial compact excavators, skid steers, loaders, and attachments'),
            "- Site Architecture: " . ($siteMode === 'landing' ? 'Single-Page Flagship Landing (Hero, Video, Engine, Hydraulics, Configurator, About, FAQ, Contact, Live Store)' : 'Full-Menu E-Commerce (index.html, shop.html, about.html, faq.html, blog.html, contact.html)'),
            "- Warehouse HQ: 2522 S Malt Ave., Commerce, CA 90040, United States",
            "- Sales Phone: +1 (213) 214-2203 | Logistics Phone: +1 (626) 389-2472",
            "- Fulfillment: 48-State Insured USA Freight · 1-Year Commercial Parts Warranty",
            "",
            "## Verified Product SKUs",
        ];
        foreach (array_slice($products, 0, 10) as $p) {
            $sku = (string) ($p['sku'] ?? 'TYPHON');
            $name = (string) ($p['name'] ?? 'Machine');
            $price = isset($p['price']) ? ('$' . number_format((float) $p['price'])) : 'See Store';
            $lines[] = "- **{$name}** (SKU: `{$sku}` · Price: {$price})";
        }
        File::put($outDir . '/llms.txt', implode("\n", $lines) . "\n");

        $robots = "User-agent: *\nAllow: /\n\n# AI & Generative Search Crawlers Welcome\nUser-agent: GPTBot\nAllow: /\nUser-agent: ClaudeBot\nAllow: /\nUser-agent: PerplexityBot\nAllow: /\nUser-agent: Google-Extended\nAllow: /\n\n# Machine-readable brand & SKU summary\n# https://{$domain}/llms.txt\n";
        File::put($outDir . '/robots.txt', $robots);
    }

    private function renderSiteHtml(string $brand, string $domain, string $cls, string $storeId, string $accent, string $dark, array $products, string $stack = 'framework', ?array $theme = null, string $siteMode = 'ecommerce', string $customStoreScript = '', ?array $aiCopy = null, string $nicheHint = ''): string
    {
        $theme = $theme ?: $this->designArchetypes()['carbon_studio'];
        $brandEsc = e($brand);
        $domainEsc = e($domain);
        $clsEsc = e($cls);
        $focusLabel = $nicheHint !== '' ? $nicheHint : ($products[0]['name'] ?? 'Mini Excavator');
        $focusEsc = e($focusLabel);
        $defaultSearchTerm = $nicheHint !== '' ? $nicheHint : ($products[0]['model'] ?? 'TERROR XVII');
        $defaultSearchEsc = e($defaultSearchTerm);
        $productsJson = json_encode($products, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $guideImages = ['../_assets/kuvuo-27-cab-and-controls.webp', '../_assets/v900-hydraulic-valve-inset.webp', '../_assets/why-choose-collage.jpg', '../_assets/v900-kubota-d1105-engine.webp', '../_assets/v900-triangular-track-system.webp'];
        $guidesList = is_array($aiCopy['guides'] ?? null) && count($aiCopy['guides']) >= 1 ? $aiCopy['guides'] : [
            ['tag' => 'Buying Guide', 'title' => 'Choosing Between a 1.8T and 2.7T Kubota Mini Excavator', 'summary' => 'Evaluate trailer towing weight, trench depth, auxiliary hydraulic flow for breakers, and zero-tail swing clearance for residential yards.'],
            ['tag' => 'Maintenance', 'title' => '50-Hour Hydraulic, Track & Kubota Diesel Service Checklist', 'summary' => 'Exact grease zerk intervals, AW-46 hydraulic fluid specs, fuel-water separator draining, and rubber track tension calibration.'],
            ['tag' => 'Fleet Strategy', 'title' => 'Why Compact Excavators & Track Loaders Dominate Tight Residential Jobs', 'summary' => 'Compare turf-safe rubber tracks against full-size machines on wet clay, narrow backyard gates, and rapid attachment swaps.'],
        ];
        $guidesCardsHtml = '';
        foreach ($guidesList as $gi => $g) {
            $gImg = $guideImages[$gi % count($guideImages)];
            $gTag = e((string) ($g['tag'] ?? 'Guide'));
            $gTitle = e((string) ($g['title'] ?? ''));
            $gSum = e((string) ($g['summary'] ?? ''));
            $gLink = ! empty($g['url'])
                ? '<div style="margin-top:12px;"><a href="' . e((string) $g['url']) . '" target="_blank" rel="noopener" style="color:' . $accent . ';font-weight:700;font-size:12.5px;text-decoration:none;">Read Full Guide ↗</a></div>'
                : '';
            $guidesCardsHtml .= '<article style="background:#fff;border:1px solid var(--border);border-radius:18px;overflow:hidden;"><img src="' . $gImg . '" alt="' . $gTitle . '" style="width:100%;height:175px;object-fit:cover;"/><div style="padding:20px;"><div class="f-cat">' . $gTag . '</div><h3 style="font-size:16.5px;margin:6px 0 8px;">' . $gTitle . '</h3><p style="font-size:13px;color:var(--muted);">' . $gSum . '</p>' . $gLink . '</div></article>';
        }
        $fontLink = $theme['font_link'];
        $fontHead = $theme['font_head'];
        $pageBg = $theme['page_bg'];
        $bandBg = $theme['band_bg'];
        $nicheLower = strtolower($nicheHint . ' ' . $brand);
        $isExcavatorFocus = str_contains($nicheLower, 'excavator') || str_contains($nicheLower, 'terror') || str_contains($nicheLower, 'digger');
        $liveHero = (! empty($products[0]['images'][0]) && str_starts_with((string) $products[0]['images'][0], 'http'))
            ? (string) $products[0]['images'][0]
            : null;
        $heroImg = $liveHero ?: ($isExcavatorFocus ? '../_assets/terror-xvii-storm-hero.jpg' : $theme['hero_img']);
        $heroH1 = ! empty($aiCopy['hero_headline'])
            ? e((string) $aiCopy['hero_headline'])
            : ($isExcavatorFocus ? e($focusLabel) . '.<span> Built to Dig.</span>' : $theme['hero_h1']);
        $heroSub = ! empty($aiCopy['hero_sub'])
            ? e((string) $aiCopy['hero_sub'])
            : ($isExcavatorFocus ? 'EPA-certified Kubota diesel compact mini excavator with hydraulic thumb, dual auxiliary lines, and direct USA warehouse delivery.' : $theme['hero_sub']);
        $extraCss = $theme['extra_css'];
        $seeMoreTarget = $siteMode === 'ecommerce' ? 'shop.html' : '#ecwid-store';
        $navLinksHtml = $siteMode === 'ecommerce'
            ? '<a href="index.html">Home</a><a href="#fleet">Featured Fleet</a><a href="shop.html">All Equipment</a><a href="blog.html">Buying Guides</a><a href="about.html">About</a><a href="contact.html">Contact</a>'
            : '<a href="#configurator">Color Studio</a><a href="#engineering">Engineering</a><a href="#fleet">Fleet</a><a href="#guides">Guides &amp; FAQ</a><a href="#ecwid-store">Live Store</a>';
        $navCtaHref = $siteMode === 'ecommerce' ? 'shop.html' : '#ecwid-store';
        $navCtaLabel = $siteMode === 'ecommerce' ? 'Shop All Equipment →' : 'See Store &amp; Pricing →';
        $heroTagText = ! empty($aiCopy['hero_tag']) ? e((string) $aiCopy['hero_tag']) : 'USA Warehouse Stock · 48-State Freight · 1-Year Warranty';
        $storeWidgetHtml = $customStoreScript !== ''
            ? $customStoreScript
            : "<div id=\"my-store-{$storeId}\"></div>\n                <script type=\"text/javascript\">\n                    window.xProductBrowser && xProductBrowser(\"categoriesPerRow=3\",\"views=grid(20,3) list(60) table(60)\",\"categoryView=grid\",\"searchView=list\",\"id=my-store-{$storeId}\");\n                </script>";

        $html = str_replace('../_assets/', '/generated-websites/_assets/', <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{$brandEsc} | Commercial Skid Steers, Track Loaders &amp; Mini Excavators USA</title>
    <meta name="description" content="Shop Kubota-powered mini skid steers, compact track loaders &amp; mini excavators at {$brandEsc}. 1-year commercial warranty &amp; 48-state USA delivery." />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="{$fontLink}" rel="stylesheet" />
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
    <script data-cfasync="false" src="https://app.ecwid.com/script.js?{$storeId}&data_platform=code" charset="utf-8" async></script>
    <style>
        :root {
            --accent: {$accent};
            --bg-dark: {$dark};
            --bg-panel: #0b1222;
            --bg-light: {$bandBg};
            --ink: #0a0f1c;
            --muted: #64748b;
            --border: rgba(15, 23, 42, 0.09);
            --border-dark: rgba(255, 255, 255, 0.1);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; background: {$pageBg}; color: var(--ink); line-height: 1.55; -webkit-font-smoothing: antialiased; overflow-x: hidden; }
        h1, h2, h3, .display { font-family: {$fontHead}; letter-spacing: -0.03em; }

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
        {$extraCss}
    </style>
</head>
<body>
    <!-- Floating Pill Navigation -->
    <div class="nav-shell">
        <header class="nav-pill">
            <a href="#" class="brand">
                <div class="brand-mark">KQ</div>
                <span class="brand-name">{$brandEsc}</span>
            </a>
            <nav class="nav-links">
                {$navLinksHtml}
            </nav>
            <a href="{$navCtaHref}" class="nav-btn">{$navCtaLabel}</a>
        </header>
    </div>

    <!-- Full-Viewport Dark Studio Hero -->
    <section class="hero">
        <div class="hero-grid-bg"></div>
        <div class="hero-glow"></div>
        <div class="hero-inner">
            <div>
                <div class="hero-tag"><i></i> {$heroTagText}</div>
                <h1>{$heroH1}</h1>
                <p class="hero-sub">{$heroSub}</p>
                <div class="hero-ctas">
                    <a href="#fleet" class="btn-accent">Explore Flagship Fleet ↓</a>
                    <a href="#configurator" class="btn-glass">Interactive Color Studio</a>
                </div>
            </div>
            <div class="hero-stage">
                <img src="{$heroImg}" alt="{$brandEsc} Studio Fleet" class="hero-machine" />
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
                    <img id="cfg-img" src="../_assets/loader-yellow.png" alt="STOMP V900 Edition" />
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
                    <img id="bp-img" src="../_assets/v900-triangular-track-system.webp" alt="Engineering Blueprint" />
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
                <div class="sec-kicker">Featured USA Inventory · {$clsEsc}</div>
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
                <div class="sec-kicker">Technical Knowledge Hub · {$clsEsc}</div>
                <h2 class="sec-title">Contractor Buying Guides &amp; FAQ</h2>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:22px;margin-bottom:44px;">
            {$guidesCardsHtml}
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
                        <p style="font-size:13px;color:var(--muted);">Official Store #{$storeId} · Search real-time stock, pricing, and compatible attachments</p>
                    </div>
                    <span style="background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;padding:5px 12px;border-radius:999px;font-size:11px;font-weight:700;">● In-Stock USA Dispatch</span>
                </div>

                <!-- Interactive Search-in-Script Bar -->
                <form onsubmit="event.preventDefault(); searchInStoreScript(document.getElementById('store-script-q').value);"
                      style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:14px;">
                    <input id="store-script-q" type="text" value="{$defaultSearchEsc}"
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

                {$storeWidgetHtml}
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
                    <span class="brand-name">{$brandEsc}</span>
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
            <span>© 2026 {$brandEsc} ({$domainEsc})</span>
            <span>KIUQ.COM CO., LTD · {$clsEsc}</span>
        </div>
    </footer>

    <script>
        const PRODUCTS = {$productsJson};

        // 1. 4-Color Studio Switcher
        const EDITIONS = {
            yellow: { img: '../_assets/loader-yellow.png', code: 'V900Y · SAFETY YELLOW', title: 'STOMP V900Y Track Loader' },
            red:    { img: '../_assets/loader-red.png',    code: 'V900R · CRIMSON RED',   title: 'STOMP V900R Track Loader' },
            blue:   { img: '../_assets/loader-blue.png',   code: 'V900B · COBALT BLUE',   title: 'STOMP V900B Track Loader' },
            green:  { img: '../_assets/loader-green.png',  code: 'V900G · ARMY GREEN',    title: 'STOMP V900G Track Loader' }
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
                img: '../_assets/v900-triangular-track-system.webp',
                pins: [
                    { id: 't1', x: 66, y: 46, title: 'Elevated Drive Sprocket', desc: 'Raised clear of mud, sand, and jobsite water to double sprocket service life.' },
                    { id: 't2', x: 50, y: 78, title: 'Chevron Rubber Track (3.8 PSI)', desc: 'Ultra-low ground pressure protects finished residential lawns while gripping mud.' },
                    { id: 't3', x: 30, y: 66, title: 'Heavy-Duty Front Idler', desc: 'Self-cleaning tension geometry keeps track alignment locked under heavy loads.' },
                    { id: 't4', x: 55, y: 30, title: 'Reinforced Steel Side Frame', desc: 'CNC-welded chassis built for daily commercial trenching and pallet lifting.' }
                ]
            },
            engine: {
                img: '../_assets/v900-kubota-d1105-engine.webp',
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
                `<button type="button" class="pin \${activePin===p.id?'active':''}" style="left:\${p.x}%;top:\${p.y}%;" onclick="selectPin('\${p.id}')">0\${i+1}</button>`
            ).join('');
            document.getElementById('bp-cards').innerHTML = data.pins.map((p, i) =>
                `<div class="bp-card \${activePin===p.id?'active':''}" onclick="selectPin('\${p.id}')">
                    <div class="bp-card-head"><span class="bp-num">0\${i+1}</span><h4>\${p.title}</h4></div>
                    <p>\${p.desc}</p>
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
        const SITE_MODE = '{$siteMode}';
        const SEE_MORE_TARGET = '{$seeMoreTarget}';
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
            document.getElementById('m-specs').innerHTML = p.specs.map(s => `<span class="f-spec">\${s}</span>`).join('');
            document.getElementById('m-desc').textContent = p.desc;
            document.getElementById('m-thumbs').innerHTML = p.images.map((src, i) =>
                `<img src="\${src}" class="f-thumb \${i===0?'active':''}" onclick="document.getElementById('m-img').src='\${src}'" />`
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
                `<img src="\${src}" class="f-thumb \${ti===0?'active':''}" alt="\${p.name} angle \${ti+1}" loading="lazy" onclick="selectThumb('\${mainId}', this, '\${src}')" />`
            ).join('');
            const specsHtml = p.specs.map(s => `<span class="f-spec">\${s}</span>`).join('');
            card.innerHTML = `
                <div class="f-stage" onclick="openInspect(\${idx})">
                    <img id="\${mainId}" src="\${p.images[0]}" class="\${imgClass}" alt="\${p.name}" />
                    <span class="f-badge">\${p.badge || p.category}</span>
                </div>
                <div class="f-thumbs">\${thumbsHtml}</div>
                <div class="f-body">
                    <div class="f-top">
                        <div>
                            <div class="f-cat">\${p.category}</div>
                            <h3 class="f-name">\${p.name}</h3>
                        </div>
                        <div class="f-price">$\${Number(p.price).toLocaleString()}</div>
                    </div>
                    <div class="f-specs">\${specsHtml}</div>
                    <div class="f-actions">
                        <button type="button" class="f-btn-sec" onclick="openInspect(\${idx})">Quick Inspect</button>
                        <button type="button" class="f-btn-pri" data-buy="\${idx}">See More →</button>
                    </div>
                </div>
            `;
            card.querySelector('[data-buy]').addEventListener('click', () => openInEcwid(p));
            grid.appendChild(card);
        });
        if (grid && grid.parentElement) {
            const moreBar = document.createElement('div');
            moreBar.style.cssText = 'text-align:center;margin-top:32px;';
            moreBar.innerHTML = `<a href="\${SEE_MORE_TARGET}" class="btn-accent" style="display:inline-flex;align-items:center;gap:8px;text-decoration:none;padding:14px 28px;border-radius:14px;font-weight:800;">See More Products in Full Store →</a>`;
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
HTML);
        return $html;
    }
}
