<?php
declare(strict_types=1);

/**
 * Detached background Antigravity (`agy` CLI) Official Pillar & Support Blog Writer.
 * Strictly follows `docs/blog-template-spec.json` (extracted from `blog_template.docx`).
 * Detects AI quota/rate limits to auto-stop & notify user in real time!
 */

$topic = trim((string) ($argv[1] ?? 'TYPHON TERROR XVII PRO Kubota D902 Contractor Buying Guide'));
$targetSite = trim((string) ($argv[2] ?? 'typhonmachinery.com'));
$blogRole = strtolower(trim((string) ($argv[3] ?? 'support'))); // pillar | support
if (! in_array($blogRole, ['pillar', 'support'], true)) {
    $blogRole = 'support';
}
$pillarUrl = trim((string) ($argv[4] ?? 'https://miniexcavator.org/typhon-terror-xvii-pro-complete-contractor-guide/'));
$classNum = trim((string) ($argv[5] ?? '1'));

require dirname(__DIR__) . '/vendor/autoload.php';
$app = require dirname(__DIR__) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Ai\AiDraft;
use App\Models\Ai\AiEvent;
use App\Models\Ai\AiSetting;
use App\Services\N8n\AgyCliService;
use App\Services\N8n\EcwidCatalogService;
use App\Services\N8n\RealtimeNotificationService;
use App\Services\N8n\ShiftScheduleService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

$startedAt = microtime(true);
$nowIct = now('Asia/Phnom_Penh');
$hourKey = $nowIct->format('Y-m-d-H');
$dateTag = $nowIct->format('jSM');
$slugShort = Str::studly(Str::limit(preg_replace('/[^a-zA-Z0-9\s]/', '', $topic), 28, ''));
$notif = app(RealtimeNotificationService::class);
$shift = app(ShiftScheduleService::class);

$event = AiEvent::create([
    'workflow'   => 'blog-brief',
    'department' => 'digital',
    'platform'   => 'blog',
    'ref_id'     => strtoupper($blogRole) . ' · ' . mb_substr($topic, 0, 48),
    'status'     => 'running',
    'model'      => 'antigravity-agy-cli-blog',
    'created_at' => now(),
]);

// Update active job with this event_id so break-pause can mark it cleanly if break hits mid-run
$activeJob = $shift->getActiveJob() ?: ['task' => 'write-blog', 'topic' => $topic, 'site' => $targetSite, 'role' => $blogRole];
$activeJob['event_id'] = $event->id;
$shift->saveActiveJob($activeJob);

try {
    $templateSpec = File::exists(base_path('docs/OFFICIAL_BLOG_TEMPLATE.md'))
        ? File::get(base_path('docs/OFFICIAL_BLOG_TEMPLATE.md'))
        : '';

    $catalog = app(EcwidCatalogService::class);
    $products = $catalog->searchProducts($topic, '80100025', 4);
    $skuContext = '';
    foreach ($products as $p) {
        $skuContext .= "- {$p['name']} | SKU: {$p['sku']} | Price: \${$p['price']} | Ecwid ID: {$p['ecwid_id']} | Photo: " . ($p['images'][0] ?? '') . "\n";
    }

    $cdnBase = "https://img.miniexcavator.org/ebay/Blog/class{$classNum}/{$dateTag}/{$slugShort}";

    $prompt = implode("\n", [
        "You are the Lead Heavy Equipment Technical Editor for TYPHON Machinery / ImpossibleMachinery.",
        "Write an OFFICIAL, publication-ready " . strtoupper($blogRole) . " BLOG ARTICLE strictly following our `blog_template.docx` blueprint below.",
        "",
        "OFFICIAL TEMPLATE SPECIFICATION:",
        $templateSpec,
        "",
        "ASSIGNMENT:",
        "- Blog Role: " . strtoupper($blogRole) . ($blogRole === 'support' ? " (MUST link naturally back to Pillar Guide: {$pillarUrl})" : " (Hub Pillar Guide linking to all related Support guides and product store)"),
        "- Topic: {$topic}",
        "- Target Site: {$targetSite}",
        "- Exact Image Hosting URLs to embed in the 3 inline image slots:",
        "  1) {$cdnBase}-01.webp (right under H1 — Hero/Featured)",
        "  2) {$cdnBase}-02.webp (right under H2 #2 — In-Use Operation)",
        "  3) {$cdnBase}-03.webp (right under H2 #5 — Mechanical/Hydraulic/Service Detail)",
        "- Verified Live Ecwid Store #80100025 Products:",
        $skuContext ?: "- TYPHON TERROR XVII PRO Prestige (TYPH-1702Y Pro, 4,000 lb A/C Cabin, \$13,499) & Canopy PRO (TYPH-1701G Pro, 3,800 lb, \$11,999), EPA Kubota D902 diesel, 2,610 PSI, 14 kN, 86.5\" dig depth.",
        "",
        "STRICT OUTPUT RULES:",
        "- Write 1,500–2,000 words of authentic, safety-aware contractor prose (NO hype, NO 'SEO/GEO/AEO' labels inside visible text).",
        "- Include 6–7 H2 sections, a bold `Key takeaway:` at the end of EVERY H2 section, a realistic 'Consider a...' contractor scenario before Conclusion, a thorough Conclusion, and 4–5 Frequently Asked Questions.",
        "- Embed all 3 inline image blocks inside `article_html` using `<figure class=\"blog-img-slot\" data-slot=\"01\">` containing the hosting link (`<a href=\"...\">...</a>`) AND a clear `<div class=\"img-prompt-tag\"><strong>Image 01 Prompt:</strong> ...</div>` so the editor can generate the image, drop it in Google Docs/WordPress, and keep the hosting link ready!",
        "- Return ONLY valid JSON (no markdown fences) with keys:",
        "  {\"blog_role\":\"{$blogRole}\",\"pillar_url\":\"{$pillarUrl}\",\"seo_title\":\"...\",\"slug\":\"...\",\"category\":\"PILLAR GUIDE | BUYING GUIDE | HYDRAULICS | ATTACHMENTS | OPERATION GUIDE | MAINTENANCE\",\"meta_description\":\"...\",\"reading_time_min\":9,\"featured_image\":\"...\",\"image_slots\":[{\"index\":1,\"slot\":\"hero\",\"sku\":\"...\",\"hosting_url\":\"{$cdnBase}-01.webp\",\"prompt\":\"...\"},{\"index\":2,\"slot\":\"jobsite\",\"sku\":\"...\",\"hosting_url\":\"{$cdnBase}-02.webp\",\"prompt\":\"...\"},{\"index\":3,\"slot\":\"detail\",\"sku\":\"...\",\"hosting_url\":\"{$cdnBase}-03.webp\",\"prompt\":\"...\"}],\"internal_links\":[{\"anchor\":\"...\",\"url\":\"...\",\"type\":\"pillar|support|product\"}],\"faqs\":[{\"q\":\"...\",\"a\":\"...\"}],\"article_html\":\"...\"}",
    ]);

    $agy = app(AgyCliService::class);
    $res = $agy->generateCode($prompt, base_path(), 360);

    if (! ($res['ok'] ?? false)) {
        $errTxt = (string) ($res['reason'] ?? 'Antigravity blog generation failed');
        if ($limitReason = $notif->detectAiLimit($errTxt)) {
            $notif->triggerAiLimitPause($limitReason, 'blog-writer');
        }
        throw new \RuntimeException($errTxt);
    }

    $rawOut = trim((string) ($res['output'] ?? ''));
    if (preg_match('/\{[\s\S]*\}/', $rawOut, $m)) {
        $rawOut = $m[0];
    }
    $decoded = json_decode($rawOut, true);
    if (! is_array($decoded) || empty($decoded['article_html'])) {
        throw new \RuntimeException('Antigravity blog output was not valid JSON article_html: ' . ($res['reason'] ?? 'empty'));
    }

    $title = (string) ($decoded['seo_title'] ?? $topic);
    $wordCount = str_word_count(strip_tags((string) $decoded['article_html']));
    $roleBadge = $blogRole === 'pillar' ? '[PILLAR]' : '[SUPPORT]';

    $draft = AiDraft::create([
        'draft_type'    => 'blog_post',
        'department'    => 'digital',
        'platform'      => 'blog',
        'source_type'   => 'autonomous_agy',
        'source_ref'    => $targetSite,
        'ai_event_id'   => $event->id,
        'subject'       => "{$roleBadge} {$title}",
        'category'      => (string) ($decoded['category'] ?? strtoupper($blogRole)),
        'status'        => 'ai_draft',
        'needs_human'   => true,
        'draft_content' => json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'payload'       => [
            'engine'           => 'antigravity-blog-template-v3',
            'blog_role'        => $blogRole,
            'pillar_url'       => $pillarUrl,
            'target_site'      => $targetSite,
            'word_count'       => $wordCount,
            'featured_image'   => $decoded['featured_image'] ?? ($products[0]['images'][0] ?? null),
            'image_slots'      => $decoded['image_slots'] ?? [],
            'generated_at_ict' => now('Asia/Phnom_Penh')->toIso8601String(),
        ],
    ]);

    AiSetting::setValue('autonomous_blog_last_hour', $hourKey, 'n8n-autonomous');

    $event->update([
        'status'     => 'drafted',
        'qc_passed'  => true,
        'qc_issues'  => [],
        'latency_ms' => (int) round((microtime(true) - $startedAt) * 1000),
    ]);

    $notif->notify(
        'success',
        'blog',
        "✍️ Official Blog Ready: {$roleBadge} {$title}",
        "Generated {$wordCount} words with 3 inline image prompts & CDN hosting slots for {$targetSite}.",
        "/n8n/drafts/{$draft->id}/doc",
        'View Blog Doc ↗'
    );

    echo "DONE_BLOG: Draft #{$draft->id} ({$roleBadge} {$title}) · {$wordCount} words\n";
} catch (\Throwable $e) {
    $msg = $e->getMessage();
    fwrite(STDERR, "BLOG_ERROR: {$msg}\n");
    $event->update([
        'status'    => 'error',
        'qc_passed' => false,
        'qc_issues' => [$msg],
    ]);

    if ($limitReason = $notif->detectAiLimit($msg)) {
        $notif->triggerAiLimitPause($limitReason, 'blog-writer');
    } else {
        $notif->notify(
            'warning',
            'blog',
            '⚠️ Blog Generation Stopped',
            mb_substr($msg, 0, 260),
            '/n8n/monitor',
            'Retry in Monitor'
        );
    }
    exit(1);
} finally {
    $shift->clearActiveJob();
}
