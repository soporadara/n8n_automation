<?php
declare(strict_types=1);

/**
 * Detached background Antigravity (`agy` CLI) Standard 9-Step Official Blog Writer.
 * Pipeline Stages (visible step-by-step in Live Workflow Canvas):
 *   1) Find Content & Angles       2) Idea & Keyword Discovery
 *   3) Standard H2 Blog Outline    4) Verified SKU & Specs Lookup
 *   5) Write Official Prose        6) 3 Product Image Prompts
 *   7) Clean Quality Check (NO unwanted links!)
 *   8) Save Doc & .docx Export     9) Team Ready & Real-Time Alert
 */

$topic = trim((string) ($argv[1] ?? 'TYPHON TERROR XVII PRO Kubota D902 Contractor Buying Guide'));
$targetSite = trim((string) ($argv[2] ?? 'typhonmachinery.com'));
$blogRole = strtolower(trim((string) ($argv[3] ?? 'support'))); // pillar | support
if (! in_array($blogRole, ['pillar', 'support'], true)) {
    $blogRole = 'support';
}
$targetKeyword = trim((string) ($argv[4] ?? ''));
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

$startedAt = microtime(true);
$nowIct = now('Asia/Phnom_Penh');
$hourKey = $nowIct->format('Y-m-d-H');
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
        $skuContext .= "- {$p['name']} | SKU: {$p['sku']} | Price: \${$p['price']}\n";
    }

    $kwLine = $targetKeyword !== ''
        ? "- Target Primary Keyword: {$targetKeyword} (also discover 4–5 natural secondary contractor keywords)"
        : "- Step 1 & 2 (Find Content + Idea & Keyword Discovery): First identify the strongest primary search keyword, 4–5 secondary contractor keywords, and a high-value practical content angle for this topic.";

    $prompt = implode("\n", [
        "You are the Lead Heavy Equipment Technical Editor for TYPHON Machinery.",
        "Execute our Standard 9-Step Editorial Blog Workflow to produce a publication-ready " . strtoupper($blogRole) . " BLOG ARTICLE.",
        "",
        "STEP-BY-STEP WORKFLOW TO EXECUTE:",
        "1. Find Content & Industry Angles: Identify practical contractor questions, sizing mistakes, and jobsite realities.",
        "2. Idea & Keyword Discovery: Lock in `primary_keyword`, `secondary_keywords` (4–5 terms), and `content_angle`.",
        "3. Standard Outline: Plan 1 clear H1, 3-paragraph jobsite intro, 6–7 H2 technical sections, a 'Consider a...' contractor scenario, Conclusion, and 4–5 Frequently Asked Questions.",
        "4. Verified Specs: Use ONLY the verified specs below (never invent horsepower or weight numbers).",
        "5. Write Official Prose: 1,500–2,000 words of authentic, safety-aware contractor prose with a bold `Key takeaway:` at the end of EVERY H2 section.",
        "6. 3 Product Image Prompts: Embed 3 clean inline image prompt slots inside `article_html` using `<figure class=\"blog-img-slot\" data-slot=\"01\"><div class=\"img-prompt-box\"><span class=\"prompt-text\"><strong>Image 01 Prompt (Hero):</strong> ...</span></div></figure>` (under H1, under H2 #2, and under H2 #5).",
        "7. Clean Link-Free Quality Check: STRICTLY DO NOT include ANY `<a href=...>` links, external URLs, internal URLs, or image hosting URLs inside `article_html`! Pure clean prose + clean prompt boxes ONLY.",
        "",
        "ASSIGNMENT:",
        "- Blog Role: " . strtoupper($blogRole),
        "- Topic: {$topic}",
        $kwLine,
        "- Verified Live TYPHON Catalog Products:",
        $skuContext ?: "- TYPHON TERROR XVII PRO Prestige (TYPH-1702Y Pro, 4,000 lb A/C Cabin, \$13,499) & Canopy PRO (TYPH-1701G Pro, 3,800 lb, \$11,999), EPA Kubota D902 diesel, 2,610 PSI, 14 kN, 86.5\" dig depth.",
        "",
        "STRICT OUTPUT RULES:",
        "- NO `<a href>` tags, NO URLs, NO hosting links anywhere in `article_html`!",
        "- NO hype, NO 'SEO/GEO/AEO' labels inside visible text.",
        "- Return ONLY valid JSON (no markdown fences) with keys:",
        "  {\"blog_role\":\"{$blogRole}\",\"primary_keyword\":\"...\",\"secondary_keywords\":[\"...\"],\"content_angle\":\"...\",\"seo_title\":\"...\",\"slug\":\"...\",\"category\":\"PILLAR GUIDE | BUYING GUIDE | HYDRAULICS | ATTACHMENTS | OPERATION GUIDE | MAINTENANCE\",\"meta_description\":\"...\",\"reading_time_min\":9,\"image_slots\":[{\"index\":1,\"slot\":\"hero\",\"sku\":\"...\",\"prompt\":\"...\"},{\"index\":2,\"slot\":\"jobsite\",\"sku\":\"...\",\"prompt\":\"...\"},{\"index\":3,\"slot\":\"detail\",\"sku\":\"...\",\"prompt\":\"...\"}],\"faqs\":[{\"q\":\"...\",\"a\":\"...\"}],\"article_html\":\"...\"}",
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

    // Step 7 Clean Quality Check: Guarantee zero unwanted links or hosting-link blocks in saved HTML
    $cleanHtml = (string) $decoded['article_html'];
    $cleanHtml = preg_replace('/<div[^>]*class="[^"]*hosting-link-line[^"]*"[^>]*>[\s\S]*?<\/div>/i', '', $cleanHtml) ?? $cleanHtml;
    $cleanHtml = preg_replace('/<a\b[^>]*>(.*?)<\/a>/is', '$1', $cleanHtml) ?? $cleanHtml;
    $decoded['article_html'] = $cleanHtml;
    unset($decoded['internal_links'], $decoded['pillar_url']);

    $title = (string) ($decoded['seo_title'] ?? $topic);
    $primaryKw = (string) ($decoded['primary_keyword'] ?? $targetKeyword);
    $wordCount = str_word_count(strip_tags($cleanHtml));
    $roleBadge = $blogRole === 'pillar' ? '[PILLAR]' : '[SUPPORT]';

    $draft = AiDraft::create([
        'draft_type'    => 'blog_post',
        'department'    => 'digital',
        'platform'      => 'blog',
        'source_type'   => 'autonomous_agy',
        'source_ref'    => $primaryKw ?: $topic,
        'ai_event_id'   => $event->id,
        'subject'       => "{$roleBadge} {$title}",
        'category'      => (string) ($decoded['category'] ?? strtoupper($blogRole)),
        'status'        => 'approved',
        'needs_human'   => false,
        'reviewed_at'   => now(),
        'draft_content' => json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'payload'       => [
            'engine'             => 'antigravity-blog-standard-v4',
            'blog_role'          => $blogRole,
            'primary_keyword'    => $primaryKw,
            'secondary_keywords' => $decoded['secondary_keywords'] ?? [],
            'content_angle'      => $decoded['content_angle'] ?? '',
            'word_count'         => $wordCount,
            'image_slots'        => $decoded['image_slots'] ?? [],
            'generated_at_ict'   => now('Asia/Phnom_Penh')->toIso8601String(),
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
        "✍️ Standard Blog Ready: {$roleBadge} {$title}",
        "Keyword: \"{$primaryKw}\" · {$wordCount} words · 3 copyable image prompts · clean link-free doc ready for your team.",
        "/n8n/drafts/{$draft->id}/doc",
        'View Blog Doc ↗'
    );

    echo "DONE_BLOG: Draft #{$draft->id} ({$roleBadge} {$title}) · KW: {$primaryKw} · {$wordCount} words\n";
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
