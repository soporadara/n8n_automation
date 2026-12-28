<?php

namespace App\Services\N8n;

use App\Models\Ai\AiEvent;
use Illuminate\Support\Facades\File;

class WebsiteQcAutoFixService
{
    /**
     * Run all 6 automated QC checks + self-healing fixes on a generated website folder,
     * re-zip if anything was improved, update manifest.json, and log a `digital-website-qc`
     * event so Live Monitor -> Website QC tracks every website automatically.
     */
    public function auditAndAutoFix(string $slug, string $actorId = 'auto-qc'): array
    {
        $startedAt = microtime(true);
        $builder = app(AiWebsiteBuilderService::class);
        $manifest = $builder->getSiteManifest($slug);
        if (! $manifest) {
            return ['ok' => false, 'slug' => $slug, 'error' => 'Website manifest not found'];
        }

        $relDir = (string) ($manifest['relative_dir'] ?? (($manifest['folder_group'] ?? 'framework') . '/' . $slug));
        $outDir = public_path('generated-websites/' . ltrim($relDir, '/'));
        if (! is_dir($outDir)) {
            return ['ok' => false, 'slug' => $slug, 'error' => 'Website directory missing'];
        }

        $brand = (string) ($manifest['brand_name'] ?? strtoupper($slug));
        $domain = (string) ($manifest['domain'] ?? ($slug . '.local'));
        $stack = (string) ($manifest['stack'] ?? ($manifest['folder_group'] ?? 'framework'));
        $storeId = (string) ($manifest['ecwid_store_id'] ?? AiWebsiteBuilderService::DEFAULT_ECWID_STORE_ID);
        $entryFile = (string) ($manifest['entry_file'] ?? 'index.html');
        $indexPath = rtrim($outDir, '/') . '/' . ltrim($entryFile, '/');

        $issuesFound = [];
        $fixesApplied = [];
        $modified = false;

        // ── CHECK 1: Entry HTML + Meta / Viewport / Title ───────────────────────
        if (! File::exists($indexPath)) {
            $issuesFound[] = 'Missing entry index.html';
            return $this->finalizeEvent($slug, $domain, $startedAt, false, $issuesFound, $fixesApplied, $manifest, $outDir);
        }

        $html = (string) File::get($indexPath);
        $originalHtml = $html;

        if (! preg_match('/<meta[^>]+name=["\']viewport["\']/i', $html)) {
            $html = preg_replace('/<head([^>]*)>/i', "<head$1>\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\" />", $html, 1) ?? $html;
            $fixesApplied[] = 'Injected responsive viewport meta tag';
        }
        if (! preg_match('/<meta[^>]+name=["\']description["\']/i', $html)) {
            $desc = e("{$brand} — Direct USA commercial heavy machinery, verified specs, 48-state insured freight, and official Store #{$storeId}.");
            $html = preg_replace('/<\/title>/i', "</title>\n    <meta name=\"description\" content=\"{$desc}\" />", $html, 1) ?? $html;
            $fixesApplied[] = 'Added missing SEO meta description';
        }

        // ── CHECK 2: Broken Relative Asset Paths & Category Media Isolation ─────
        if (str_contains($html, '../_assets/')) {
            $html = str_replace('../_assets/', '/generated-websites/_assets/', $html);
            $fixesApplied[] = 'Fixed relative ../_assets/ image URLs to root-relative /generated-websites/_assets/';
        }

        $seedLower = strtolower($brand . ' ' . $domain . ' ' . mb_substr($html, 0, 1200));
        $isExcavator = (str_contains($seedLower, 'excavator') || str_contains($seedLower, 'terror') || str_contains($seedLower, 'kuvuo') || str_contains($seedLower, 'spider one'))
            && ! str_contains($seedLower, 'stomp') && ! str_contains($seedLower, 'skid steer') && ! str_contains($seedLower, 'track loader');

        if ($isExcavator) {
            $contaminated = [
                '/generated-websites/_assets/v900-hydraulic-system.webp'   => '/generated-websites/_assets/terror-xi-green-banner.jpg',
                '/generated-websites/_assets/typhon-jobsite-showcase.jpg'  => '/generated-websites/_assets/terror-xi-green-banner.jpg',
                '/generated-websites/_assets/typhon-hero-studio.jpg'       => '/generated-websites/_assets/terror-xvii-storm-hero.jpg',
                '/generated-websites/_assets/hero-v900-three-colors.png'   => '/generated-websites/_assets/terror-xvii-storm-hero.jpg',
            ];
            foreach ($contaminated as $bad => $good) {
                if (str_contains($html, $bad)) {
                    $html = str_replace($bad, $good, $html);
                    $fixesApplied[] = 'Replaced skid-steer media (' . basename($bad) . ') with pure excavator image';
                }
            }
        }

        // Verify any referenced local /generated-websites/_assets/ file actually exists
        if (preg_match_all('#/generated-websites/_assets/([a-zA-Z0-9._-]+)#', $html, $mAssets)) {
            foreach (array_unique($mAssets[1]) as $fileName) {
                if (! File::exists(public_path('generated-websites/_assets/' . $fileName))) {
                    $issuesFound[] = "Missing local asset: {$fileName}";
                }
            }
        }

        // ── CHECK 3: Placeholder Copy & Internal Technical Label Leak Scan ──────
        if (preg_match('/lorem ipsum|dolor sit amet/i', $html)) {
            $issuesFound[] = 'Detected placeholder Lorem Ipsum copy';
        }

        $leakedLabels = [
            'SEO · GEO · AEO Verified · Clean URLs' => '48-State Insured Freight · 1-Year Commercial Warranty',
            '(AEO / Contractor Overview)'           => '· Quick Specifications',
            '(AEO Verified)'                        => '',
            '· Clean URLs'                          => '',
            'Clean URLs Active'                     => 'In-Stock USA Dispatch',
            'Answer Engine &amp; Contractor FAQ'    => 'Contractor Support &amp; Buyer Guide',
        ];
        foreach ($leakedLabels as $leak => $clean) {
            if (str_contains($html, $leak)) {
                $html = str_replace($leak, $clean, $html);
                $fixesApplied[] = "Removed internal technical label from visible UI ({$leak})";
            }
        }

        // ── CHECK 4: Ecwid Store #80100025 & Clean-URL Enforcement ──────────────
        if (str_contains($html, 'app.ecwid.com/script.js') && ! str_contains($html, 'cleanUrls')) {
            $cleanSnippet = "<script>window.ec=window.ec||{};window.ec.config=window.ec.config||{};window.ec.config.storefrontUrls={cleanUrls:true};</script>\n";
            $html = preg_replace('/<\/head>/i', $cleanSnippet . '</head>', $html, 1) ?? $html;
            $fixesApplied[] = 'Injected Ecwid cleanUrls:true configuration';
        }
        if (str_contains($html, '#!/')) {
            $issuesFound[] = 'Detected legacy #! hashbang link in HTML';
        }

        // ── CHECK 5: SEO / GEO / AEO Companion Files (.htaccess, llms.txt, robots.txt) ─
        if (! File::exists($outDir . '/.htaccess')) {
            File::put($outDir . '/.htaccess', "RewriteEngine On\nRewriteCond %{REQUEST_FILENAME} !-f\nRewriteCond %{REQUEST_FILENAME} !-d\nRewriteRule ^store/(.*)$ /shop.html [L,QSA]\n");
            $fixesApplied[] = 'Created clean-URL .htaccess';
            $modified = true;
        }
        if (! File::exists($outDir . '/llms.txt')) {
            $llms = "# {$brand} ({$domain})\n\n> Direct USA commercial heavy machinery storefront (Ecwid Store #{$storeId}).\n\n- Warehouse HQ: 2522 S Malt Ave., Commerce, CA 90040, United States\n- Sales: +1 (213) 214-2203 | Logistics: +1 (626) 389-2472\n- Fulfillment: 48-State Insured USA Freight · 1-Year Commercial Parts Warranty\n";
            File::put($outDir . '/llms.txt', $llms);
            $fixesApplied[] = 'Generated GEO llms.txt manifest';
            $modified = true;
        }
        if (! File::exists($outDir . '/robots.txt')) {
            $robots = "User-agent: *\nAllow: /\n\nUser-agent: GPTBot\nAllow: /\nUser-agent: ClaudeBot\nAllow: /\nUser-agent: PerplexityBot\nAllow: /\nUser-agent: Google-Extended\nAllow: /\n";
            File::put($outDir . '/robots.txt', $robots);
            $fixesApplied[] = 'Generated SEO/GEO robots.txt';
            $modified = true;
        }

        if ($html !== $originalHtml) {
            File::put($indexPath, $html);
            $modified = true;
        }

        // ── CHECK 6: Re-Zip Updated Package & Update Manifest ───────────────────
        if ($modified) {
            try {
                $ref = new \ReflectionMethod($builder, 'zipGeneratedProject');
                $ref->setAccessible(true);
                $ref->invoke($builder, $outDir, $slug, $stack);
                $fixesApplied[] = "Repackaged {$slug}-{$stack}-full.zip after auto-fixes";
            } catch (\Throwable) {
                // Non-fatal
            }
        }

        $passed = empty($issuesFound);
        return $this->finalizeEvent($slug, $domain, $startedAt, $passed, $issuesFound, $fixesApplied, $manifest, $outDir);
    }

    /**
     * Audit & auto-fix EVERY generated website across /framework and /wordpress.
     */
    public function auditAndAutoFixAll(string $actorId = 'auto-qc'): array
    {
        $builder = app(AiWebsiteBuilderService::class);
        $sites = $builder->listGeneratedWebsites();
        $results = [];
        foreach ($sites as $site) {
            $slug = (string) ($site['slug'] ?? '');
            if ($slug === '') {
                continue;
            }
            $results[] = $this->auditAndAutoFix($slug, $actorId);
        }
        return $results;
    }

    private function finalizeEvent(string $slug, string $domain, float $startedAt, bool $passed, array $issues, array $fixes, array $manifest, string $outDir): array
    {
        $latencyMs = max(1, (int) round((microtime(true) - $startedAt) * 1000));
        $score = $passed ? 100 : max(45, 100 - count($issues) * 15);

        $manifest['qc_passed'] = $passed;
        $manifest['qc_score'] = $score;
        $manifest['qc_issues'] = $issues;
        $manifest['qc_auto_fixes'] = $fixes;
        $manifest['qc_checked_at'] = now('Asia/Phnom_Penh')->toIso8601String();
        File::put($outDir . '/manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        $summaryRef = $slug . ' (' . $domain . ')' . (! empty($fixes) ? ' · ' . count($fixes) . ' auto-fixed' : ' · 100% clean');
        AiEvent::create([
            'workflow'   => 'digital-website-qc',
            'department' => 'digital',
            'platform'   => 'website',
            'ref_id'     => $summaryRef,
            'qc_passed'  => $passed,
            'qc_issues'  => $issues,
            'status'     => $passed ? 'completed' : 'qc_failed',
            'model'      => 'auto-qc-fixer-v2',
            'latency_ms' => $latencyMs,
            'created_at' => now(),
        ]);

        return [
            'ok'            => $passed,
            'slug'          => $slug,
            'domain'        => $domain,
            'score'         => $score,
            'issues'        => $issues,
            'fixes_applied' => $fixes,
            'latency_ms'    => $latencyMs,
        ];
    }
}
