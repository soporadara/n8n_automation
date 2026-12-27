<?php
declare(strict_types=1);

/**
 * Detached background Antigravity (`agy` CLI) Professional Contractor Blog Writer.
 * Researches live Ecwid Store #80100025 products, writes a publication-ready 1,500+ word
 * engineering blog matching groundripper.com / kuvuo.net / skidsteers.online quality,
 * stores it in `ai_drafts`, and streams progress to Live Monitor (`ai_events`).
 */

$topic = trim((string) ($argv[1] ?? 'TYPHON TERROR XVII PRO Kubota D902 Contractor Buying Guide'));
$targetSite = trim((string) ($argv[2] ?? 'typhonmachinery.com'));

require dirname(__DIR__) . '/vendor/autoload.php';
$app = require dirname(__DIR__) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Ai\AiDraft;
use App\Models\Ai\AiEvent;
use App\Models\Ai\AiSetting;
use App\Services\N8n\AgyCliService;
use App\Services\N8n\EcwidCatalogService;

$startedAt = microtime(true);
$hourKey = now('Asia/Phnom_Penh')->format('Y-m-d-H');

$event = AiEvent::create([
    'workflow'   => 'blog-brief',
    'department' => 'digital',
    'platform'   => 'blog',
    'ref_id'     => $targetSite . ' · ' . mb_substr($topic, 0, 50),
    'status'     => 'running',
    'model'      => 'antigravity-agy-cli-blog',
    'created_at' => now(),
]);

try {
    $catalog = app(EcwidCatalogService::class);
    $products = $catalog->searchProducts($topic, '80100025', 4);
    $skuContext = '';
    foreach ($products as $p) {
        $skuContext .= "- {$p['name']} | SKU: {$p['sku']} | Price: \${$p['price']} | Ecwid ID: {$p['ecwid_id']} | Hero Image: " . ($p['images'][0] ?? '') . "\n";
    }

    $prompt = implode("\n", [
        "You are a Senior Heavy Equipment Technical Editor writing a PUBLICATION-READY, 1,500+ word contractor blog article for TYPHON Machinery / ImpossibleMachinery.",
        "Topic: {$topic}",
        "Target Website: {$targetSite}",
        "Verified Live Ecwid Store #80100025 Products (USE EXACT REAL SKUS, PRICES & CLOUDFRONT IMAGE URLS):",
        $skuContext ?: "- TYPHON TERROR XVII PRO Prestige (TYPH-1702Y Pro, 4,000 lb A/C Cabin, \$13,499) & Canopy PRO (TYPH-1701G Pro, 3,800 lb, \$11,999), EPA Kubota D902 diesel, 2,610 PSI, 14 kN, 86.5\" dig depth.",
        "",
        "EDITORIAL QUALITY STANDARD (Match groundripper.com, kuvuo.net & skidsteers.online):",
        "- Practical, safety-aware, zero-hype contractor prose (NO generic AI fluff!).",
        "- Return ONLY valid JSON (no markdown code fences) with keys:",
        "  {",
        "    \"seo_title\": \"...\",",
        "    \"slug\": \"...\",",
        "    \"category\": \"BUYING GUIDE | HYDRAULICS | ATTACHMENTS | MAINTENANCE | OPERATIONS\",",
        "    \"meta_description\": \"150-160 char compelling contractor description\",",
        "    \"reading_time_min\": 8,",
        "    \"featured_image\": \"exact verified CloudFront photo URL\",",
        "    \"key_takeaways\": [\"4 concise high-value engineering takeaways\"],",
        "    \"image_prompts\": [",
        "      {\"slot\": \"hero\", \"sku\": \"...\", \"prompt\": \"Studio/hero shot prompt\"},",
        "      {\"slot\": \"jobsite\", \"sku\": \"...\", \"prompt\": \"In-use contractor jobsite prompt\"},",
        "      {\"slot\": \"detail\", \"sku\": \"...\", \"prompt\": \"Engine/hydraulic/attachment close-up prompt\"}",
        "    ],",
        "    \"faqs\": [{\"q\": \"...\", \"a\": \"...\"}],",
        "    \"article_html\": \"Rich semantic HTML with <h2>, <h3>, <div class='callout-takeaway'>, <table> comparison table, <div class='callout-safety'>, inline product links, Conclusion, and FAQ\"",
        "  }",
    ]);

    $agy = app(AgyCliService::class);
    $res = $agy->generateCode($prompt, base_path(), 180);

    $rawOut = trim((string) ($res['output'] ?? ''));
    // Strip optional markdown JSON fences if returned
    if (preg_match('/\{[\s\S]*\}/', $rawOut, $m)) {
        $rawOut = $m[0];
    }
    $decoded = json_decode($rawOut, true);
    if (! is_array($decoded) || empty($decoded['article_html'])) {
        throw new \RuntimeException('Antigravity blog output was not valid JSON article_html: ' . ($res['reason'] ?? 'empty'));
    }

    $title = (string) ($decoded['seo_title'] ?? $topic);
    $draft = AiDraft::create([
        'draft_type'    => 'blog_post',
        'department'    => 'digital',
        'platform'      => 'blog',
        'source_type'   => 'autonomous_agy',
        'source_ref'    => $targetSite,
        'ai_event_id'   => $event->id,
        'subject'       => '[Pro Blog] ' . $title,
        'category'      => (string) ($decoded['category'] ?? 'BUYING GUIDE'),
        'status'        => 'ai_draft',
        'needs_human'   => true,
        'draft_content' => json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'payload'       => [
            'engine'          => 'antigravity-agy-cli',
            'target_site'     => $targetSite,
            'word_count'      => str_word_count(strip_tags((string) $decoded['article_html'])),
            'featured_image'  => $decoded['featured_image'] ?? ($products[0]['images'][0] ?? null),
            'generated_at_ict'=> now('Asia/Phnom_Penh')->toIso8601String(),
        ],
    ]);

    AiSetting::setValue('autonomous_blog_last_hour', $hourKey, 'n8n-autonomous');

    $event->update([
        'status'     => 'drafted',
        'qc_passed'  => true,
        'qc_issues'  => [],
        'latency_ms' => (int) round((microtime(true) - $startedAt) * 1000),
    ]);

    echo "DONE_BLOG: Draft #{$draft->id} ({$title}) · " . str_word_count(strip_tags((string) $decoded['article_html'])) . " words\n";
} catch (\Throwable $e) {
    fwrite(STDERR, "BLOG_ERROR: " . $e->getMessage() . "\n");
    $event->update([
        'status'    => 'error',
        'qc_passed' => false,
        'qc_issues' => [$e->getMessage()],
    ]);
    exit(1);
}
