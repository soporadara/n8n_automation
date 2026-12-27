<?php

namespace App\Http\Controllers\N8n;

use App\Enums\CardStatus;
use App\Http\Controllers\Controller;
use App\Jobs\DispatchN8nWebhookJob;
use App\Models\Ai\AiAuditLog;
use App\Models\Ai\AiDraft;
use App\Models\Ai\AiEvent;
use App\Models\Ai\AiReview;
use App\Models\Ai\AiServiceToken;
use App\Models\Ai\AiSetting;
use App\Models\Board;
use App\Models\BoardList;
use App\Models\Card;
use App\Models\User;
use App\Services\N8n\AiPermissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class N8nWorkspaceController extends Controller
{
    public function __construct(private readonly AiPermissionService $perms)
    {
    }

    /**
     * 1. n8n -> Dashboard (Digital Media Supervisor Dashboard)
     */
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $days = in_array((int) $request->query('days', 7), [7, 30], true) ? (int) $request->query('days', 7) : 7;
        $since = now()->subDays($days);

        $canDigital = $this->perms->can($user, 'digital.stats.view') || $this->perms->can($user, 'admin.audit.read') || $this->perms->can($user, 'admin.ai.configure');

        $allowedDepts = $canDigital ? ['digital'] : [];

        $eventsQuery = AiEvent::where('created_at', '>=', $since);
        if (! empty($allowedDepts)) {
            $eventsQuery->whereIn('department', $allowedDepts);
        } else {
            $eventsQuery->whereRaw('1 = 0');
        }
        $events = $eventsQuery->orderByDesc('created_at')->limit(100)->get();

        $deptStats = [];
        foreach ($allowedDepts as $dept) {
            $deptEvents = $events->where('department', $dept);
            $eventIds = $deptEvents->pluck('id')->all();
            $reviews = empty($eventIds)
                ? collect()
                : AiReview::whereIn('event_id', $eventIds)->get();

            // Also include draft reviews in the same period/department
            $draftReviews = AiReview::where('reviewed_at', '>=', $since)
                ->whereNotNull('draft_id')
                ->whereIn('draft_id', AiDraft::where('department', $dept)->pluck('id'))
                ->get();

            $allReviews = $reviews->merge($draftReviews)->unique('id');
            $approved = $allReviews->where('decision', 'approved')->count();
            $edited = $allReviews->where('decision', 'edited')->count();
            $rejected = $allReviews->where('decision', 'rejected')->count();
            $reviewedTotal = $approved + $edited + $rejected;

            $deptStats[$dept] = [
                'ai_outputs'     => $deptEvents->count(),
                'escalated'      => $deptEvents->where('status', 'escalated')->count(),
                'qc_failed'      => $deptEvents->where('qc_passed', false)->count(),
                'approved'       => $approved,
                'edited'         => $edited,
                'rejected'       => $rejected,
                'approval_rate'  => $reviewedTotal > 0 ? round(($approved / $reviewedTotal) * 100) : null,
                'avg_latency_ms' => (int) round((float) ($deptEvents->avg('latency_ms') ?? 0)),
                'tokens'         => (int) $deptEvents->sum(fn ($e) => (int) ($e->input_tokens ?? 0) + (int) ($e->output_tokens ?? 0)),
            ];
        }

        $pendingDraftsCount = AiDraft::whereIn('status', ['ai_draft', 'escalated'])
            ->when(! empty($allowedDepts), fn ($q) => $q->whereIn('department', $allowedDepts))
            ->count();

        return view('n8n.dashboard', [
            'days'               => $days,
            'deptStats'          => $deptStats,
            'recentEvents'       => $events->take(25),
            'pendingDraftsCount' => $pendingDraftsCount,
            'automationEnabled'  => AiSetting::isAutomationEnabled(),
            'userPerms'          => $this->perms->permissionsFor($user),
        ]);
    }

    /**
     * 2. n8n -> AI Drafts & Reviews (Approve / Edit / Reject with Maker != Checker)
     */
    public function reviews(Request $request): View
    {
        $user = $request->user();
        $canDigital = $this->perms->can($user, 'digital.ai.view')
            || $this->perms->can($user, 'digital.listing.approve')
            || $this->perms->can($user, 'digital.content.approve')
            || $this->perms->can($user, 'qc.review')
            || $this->perms->can($user, 'admin.ai.configure');

        $depts = $canDigital ? ['digital'] : [];

        $statusFilter = (string) $request->query('status', 'pending');
        $query = AiDraft::with(['card', 'reviews'])->orderByDesc('id');
        if (! empty($depts)) {
            $query->whereIn('department', $depts);
        } else {
            $query->whereRaw('1 = 0');
        }

        if ($statusFilter === 'pending') {
            $query->whereIn('status', ['ai_draft', 'escalated']);
        } elseif ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $drafts = $query->limit(50)->get();

        return view('n8n.reviews', [
            'drafts'       => $drafts,
            'statusFilter' => $statusFilter,
            'userPerms'    => $this->perms->permissionsFor($user),
            'permsService' => $this->perms,
        ]);
    }

    /**
     * 2B. n8n -> Digital Media Team AI Hub (Auto-Write Blogs, Auto-Create Content, Live Monitor, 200-Member Scale)
     */
    public function digitalHub(Request $request): View
    {
        $user = $request->user();
        $squad = strtolower(trim((string) $request->query('squad', 'all')));
        $statusFilter = strtolower(trim((string) $request->query('status', 'pending')));
        $search = trim((string) $request->query('q', ''));

        $query = AiDraft::with(['card', 'reviews'])
            ->where('department', 'digital')
            ->orderByDesc('id');

        if ($squad !== 'all') {
            $query->where('platform', $squad);
        }

        if ($statusFilter === 'pending') {
            $query->whereIn('status', ['ai_draft', 'escalated']);
        } elseif ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        if ($search !== '') {
            $query->where(function ($sq) use ($search) {
                $sq->where('subject', 'like', '%' . $search . '%')
                   ->orWhere('source_ref', 'like', '%' . $search . '%')
                   ->orWhere('draft_content', 'like', '%' . $search . '%');
            });
        }

        $drafts = $query->paginate(15)->withQueryString();

        $counts = [
            'all'     => AiDraft::where('department', 'digital')->whereIn('status', ['ai_draft', 'escalated'])->count(),
            'listing' => AiDraft::where('department', 'digital')->where('platform', 'listing')->whereIn('status', ['ai_draft', 'escalated'])->count(),
            'blog'    => AiDraft::where('department', 'digital')->where('platform', 'blog')->whereIn('status', ['ai_draft', 'escalated'])->count(),
            'social'  => AiDraft::where('department', 'digital')->where('platform', 'social')->whereIn('status', ['ai_draft', 'escalated'])->count(),
            'website' => AiDraft::where('department', 'digital')->where('platform', 'website')->whereIn('status', ['ai_draft', 'escalated'])->count(),
        ];

        // Live Enterprise Monitor metrics (last 7 days across all Digital workflows)
        $since7d = now()->subDays(7);
        $recentDigitalRuns = AiEvent::where('department', 'digital')
            ->orderByDesc('created_at')
            ->limit(15)
            ->get();

        $monitor = [
            'blogs_7d'    => AiEvent::where('department', 'digital')->where('workflow', 'digital-seo-blog')->where('created_at', '>=', $since7d)->count(),
            'smm_7d'      => AiEvent::where('department', 'digital')->where('workflow', 'digital-smm-calendar')->where('created_at', '>=', $since7d)->count(),
            'listings_7d' => AiEvent::where('department', 'digital')->whereIn('workflow', ['digital-product-launch', 'digital-listing-optimizer'])->where('created_at', '>=', $since7d)->count(),
            'websites_7d' => AiEvent::where('department', 'digital')->whereIn('workflow', ['digital-website-qc', 'digital-website-auto-builder'])->where('created_at', '>=', $since7d)->count(),
            'qc_fails_7d' => AiEvent::where('department', 'digital')->where('qc_passed', false)->where('created_at', '>=', $since7d)->count(),
            'active_staff'=> User::where('is_active', true)->count(),
        ];

        $factory = app(\App\Services\N8n\AiWebsiteBuilderService::class);
        $generatedWebsites = $factory->listGeneratedWebsites();
        $websiteFactoryLastDate = AiSetting::getValue('website_factory_last_date');

        $contentSchedule = [
            'enabled'   => AiSetting::getValue('content_schedule_enabled', 'true') === 'true',
            'days'      => json_decode((string) (AiSetting::getValue('content_schedule_days') ?: '["Mon","Wed","Fri"]'), true) ?: ['Mon', 'Wed', 'Fri'],
            'time'      => AiSetting::getValue('content_schedule_time', '08:00') ?: '08:00',
            'class'     => AiSetting::getValue('content_schedule_class', 'Class 1') ?: 'Class 1',
            'last_date' => AiSetting::getValue('content_schedule_last_date'),
        ];

        return view('n8n.digital', [
            'drafts'                 => $drafts,
            'squad'                  => $squad,
            'statusFilter'           => $statusFilter,
            'search'                 => $search,
            'counts'                 => $counts,
            'monitor'                => $monitor,
            'recentDigitalRuns'      => $recentDigitalRuns,
            'generatedWebsites'      => $generatedWebsites,
            'websiteFactoryLastDate' => $websiteFactoryLastDate,
            'contentSchedule'        => $contentSchedule,
            'automationEnabled'      => AiSetting::isAutomationEnabled(),
            'userPerms'              => $this->perms->permissionsFor($user),
            'permsService'           => $this->perms,
        ]);
    }

    /**
     * POST /n8n/digital/launch — 1-Click Auto-Write Blog, 7-Platform SMM, Creative Brief, Website Auto-Build, or Website QC
     */
    public function launchDigitalAutomation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action_type'    => ['required', 'in:blog,smm,creative,website_build,website_qc'],
            'topic'          => ['nullable', 'string', 'max:200'],
            'keyword'        => ['nullable', 'string', 'max:150'],
            'website_class'  => ['nullable', 'string', 'max:40'],
            'website'        => ['nullable', 'string', 'max:180'],
            'model'          => ['nullable', 'string', 'max:150'],
            'brand_name'     => ['nullable', 'string', 'max:120'],
            'domain'         => ['nullable', 'string', 'max:180'],
            'url'            => ['nullable', 'url', 'max:300'],
            'stack'          => ['nullable', 'in:framework,wordpress,react,laravel,html'],
            'design_style'   => ['nullable', 'in:auto,alpine_white,caterpillar_bold,emerald_pro,steel_crimson,carbon_studio'],
            'site_mode'      => ['nullable', 'in:ecommerce,landing'],
            'niche'          => ['nullable', 'string', 'max:200'],
            'ecwid_store_id' => ['nullable', 'string', 'max:32'],
            'store_script'   => ['nullable', 'string', 'max:8000'],
            'build_engine'   => ['nullable', 'in:gemini_fast,agy_cli'],
            'use_agy'        => ['nullable', 'boolean'],
        ]);

        $actorId = (string) $request->user()->id;

        if ($validated['action_type'] === 'website_build') {
            $buildEngine = (string) ($validated['build_engine'] ?? ($request->boolean('use_agy') ? 'agy_cli' : 'gemini_fast'));
            $wantsAgy = $buildEngine === 'agy_cli';
            $brandInput = trim((string) ($validated['brand_name'] ?? ''));
            $domainInput = trim((string) ($validated['domain'] ?? ''));
            $classInput = trim((string) ($validated['website_class'] ?? '')) ?: 'Class 1';
            $stackInput = (string) ($validated['stack'] ?? 'framework');
            $styleInput = (string) ($validated['design_style'] ?? 'auto');
            $siteModeInput = (string) ($validated['site_mode'] ?? 'ecommerce');
            $nicheInput = trim((string) ($validated['niche'] ?? ''));
            $ecwidInput = trim((string) ($validated['ecwid_store_id'] ?? ''));
            $storeScriptInput = trim((string) ($validated['store_script'] ?? ''));

            if ($wantsAgy && app(\App\Services\N8n\AgyCliService::class)->resolveBinary()) {
                $runningEvent = AiEvent::create([
                    'workflow'   => 'digital-website-auto-builder',
                    'department' => 'digital',
                    'platform'   => 'website',
                    'ref_id'     => $domainInput ?: ($brandInput ?: 'agy-' . $stackInput . '-build'),
                    'status'     => 'running',
                    'model'      => 'antigravity-agy-cli-' . $stackInput,
                    'created_at' => now(),
                ]);

                \App\Jobs\BuildWebsiteWithAgyJob::dispatch([
                    'brand_name'     => $brandInput,
                    'domain'         => $domainInput,
                    'website_class'  => $classInput,
                    'stack'          => $stackInput,
                    'design_style'   => $styleInput,
                    'site_mode'      => $siteModeInput,
                    'niche'          => $nicheInput,
                    'ecwid_store_id' => $ecwidInput,
                    'store_script'   => $storeScriptInput,
                    'build_engine'   => 'agy_cli',
                ], $actorId, $runningEvent->id);

                return back()->with('success', 'Started Antigravity (agy CLI) ' . strtoupper($stackInput) . ' Website Build! Watch it live in Live Monitor until 100% DONE.');
            }

            $built = app(\App\Services\N8n\AiWebsiteBuilderService::class)->buildDailyWebsite([
                'brand_name'     => $brandInput,
                'domain'         => $domainInput,
                'website_class'  => $classInput,
                'stack'          => $stackInput,
                'design_style'   => $styleInput,
                'site_mode'      => $siteModeInput,
                'niche'          => $nicheInput,
                'ecwid_store_id' => $ecwidInput,
                'store_script'   => $storeScriptInput,
                'build_engine'   => 'gemini_fast',
                'skip_agy'       => true,
                'force'          => true,
            ], $actorId);

            if (AiSetting::isAutomationEnabled()) {
                DispatchN8nWebhookJob::dispatch('website-builder', [
                    'brand_name'    => $built['brand_name'],
                    'domain'        => $built['domain'],
                    'website_class' => $built['manifest']['website_class'] ?? 'Class 1',
                    'site_mode'     => $siteModeInput,
                    'stack'         => $stackInput,
                ], $actorId);
            }

            $modeLabel = $siteModeInput === 'landing' ? '1-Page Landing Site' : 'Full-Menu E-Commerce Site';
            $sec = $built['manifest']['build_seconds'] ?? 'fast';
            $platformLabel = $stackInput === 'wordpress' ? 'WordPress + Plugins' : 'Framework';
            return redirect()->route('n8n.digital', ['tab' => 'websites'])
                ->with('success', "⚡ Built {$built['slug']} ({$platformLabel} · {$modeLabel}) in {$sec}s — Code + SQL Database ready in File Manager & .zip!");
        }

        if (! AiSetting::isAutomationEnabled()) {
            return back()->with('error', 'Automation is currently OFF. Enable AI_AUTOMATION_ENABLED in Tokens & Settings first.');
        }

        $topic = trim((string) ($validated['topic'] ?? ''));
        $keyword = trim((string) ($validated['keyword'] ?? ''));
        $websiteClass = trim((string) ($validated['website_class'] ?? '')) ?: 'Class 1';
        $website = trim((string) ($validated['website'] ?? '')) ?: 'typhonmachinery.com';
        $model = trim((string) ($validated['model'] ?? '')) ?: 'TY-100 Mini Excavator';
        $brandName = trim((string) ($validated['brand_name'] ?? ''));
        $domain = trim((string) ($validated['domain'] ?? '')) ?: 'new-machinery-site.com';
        $url = trim((string) ($validated['url'] ?? '')) ?: 'https://typhonmachinery.com';

        [$webhookPath, $payload, $label] = match ($validated['action_type']) {
            'blog' => [
                'blog-brief',
                [
                    'topic'         => $topic !== '' ? $topic : 'Mini Excavator Maintenance & Buying Guide',
                    'keyword'       => $keyword !== '' ? $keyword : ($topic !== '' ? $topic : 'mini excavator'),
                    'website_class' => $websiteClass,
                    'website'       => $website,
                ],
                "Auto-Write SEO Blog ({$websiteClass})",
            ],
            'smm' => [
                'smm-calendar',
                [
                    'campaign'  => $topic !== '' ? $topic : 'Next-Week 7-Platform Heavy Equipment Calendar',
                    'models'    => [$model, 'Skid Steer', 'Wheel Loader'],
                    'platforms' => ['Facebook', 'Instagram', 'X', 'Tumblr', 'YouTube', 'Pinterest', 'TikTok'],
                ],
                'Auto-Create 7-Platform SMM Calendar (+7d Ahead)',
            ],
            'creative' => [
                'creative-brief',
                [
                    'model'      => $model,
                    'store_name' => $brandName !== '' ? $brandName : 'Typhon Machinery eBay Store',
                ],
                'Auto-Create Graphic, Video & eBay Store Renovation Brief',
            ],
            'website_build' => [
                'website-builder',
                [
                    'brand_name'    => $brandName !== '' ? $brandName : 'Typhon Machinery Direct',
                    'domain'        => $domain,
                    'website_class' => $websiteClass,
                    'models'        => [$model],
                ],
                'Website Auto-Builder + Ecwid Clean-URL Blueprint',
            ],
            'website_qc' => [
                'website-qc',
                [
                    'url'       => $url,
                    'site_name' => $brandName !== '' ? $brandName : $url,
                ],
                'Website & Ecwid (#!-Free) Automated QC Check',
            ],
        };

        [$workflowName, $refId] = match ($validated['action_type']) {
            'blog'       => ['digital-seo-blog', $payload['topic']],
            'smm'        => ['digital-smm-calendar', $payload['campaign']],
            'creative'   => ['digital-creative-brief', $payload['model']],
            'website_qc' => ['digital-website-qc', $payload['site_name']],
            default      => ['digital-' . $validated['action_type'], $brandName ?: $domain],
        };

        $runningEvent = AiEvent::create([
            'workflow'   => $workflowName,
            'department' => 'digital',
            'platform'   => $validated['action_type'],
            'ref_id'     => $refId,
            'status'     => 'running',
            'model'      => 'gemini-3.5-flash-lite',
            'created_at' => now(),
        ]);

        DispatchN8nWebhookJob::dispatch($webhookPath, $payload, $actorId, $runningEvent->id);

        AiAuditLog::record(
            $actorId,
            'digital.automation.launched',
            'webhook',
            $webhookPath,
            ['action_type' => $validated['action_type'], 'label' => $label, 'event_id' => $runningEvent->id],
            implode(',', $this->perms->rolesFor($request->user()))
        );

        return back()->with('success', "Started: {$label}. Watch the Live Process Monitor below — it auto-updates every 4 seconds until DONE.");
    }

    /**
     * POST /n8n/digital/content-schedule — Save user-chosen days & time for auto content production
     */
    public function saveContentSchedule(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'enabled' => ['nullable', 'boolean'],
            'days'    => ['required', 'array', 'min:1'],
            'days.*'  => ['in:Mon,Tue,Wed,Thu,Fri,Sat,Sun'],
            'time'    => ['required', 'regex:/^\d{2}:\d{2}$/'],
            'class'   => ['nullable', 'string', 'max:30'],
        ]);

        $actorId = (string) $request->user()->id;
        AiSetting::setValue('content_schedule_enabled', $request->boolean('enabled') ? 'true' : 'false', $actorId);
        AiSetting::setValue('content_schedule_days', json_encode(array_values(array_unique($validated['days']))), $actorId);
        AiSetting::setValue('content_schedule_time', $validated['time'], $actorId);
        AiSetting::setValue('content_schedule_class', $validated['class'] ?: 'Class 1', $actorId);

        AiAuditLog::record(
            $actorId,
            'content.schedule.updated',
            'ai_settings',
            'content_schedule',
            ['days' => $validated['days'], 'time' => $validated['time'], 'enabled' => $request->boolean('enabled')],
            implode(',', $this->perms->rolesFor($request->user()))
        );

        return back()->with('success', 'Content auto-production schedule saved: ' . implode(', ', $validated['days']) . ' at ' . $validated['time'] . ' (Asia/Phnom_Penh).');
    }

    /**
     * GET /n8n/file-manager — Central File Manager Menu (All Websites / framework / wordpress / web1, web2...)
     */
    public function fileManagerHub(Request $request): View
    {
        $svc = app(\App\Services\N8n\AiWebsiteBuilderService::class);
        $sites = $svc->listGeneratedWebsites();
        $initialSite = trim((string) $request->query('site', ''));
        $initialFolder = trim((string) $request->query('folder', 'all'));

        $treeSites = array_map(function (array $s) use ($svc): array {
            $slug = (string) ($s['slug'] ?? '');
            $s['files'] = $svc->listSiteFiles($slug);
            return $s;
        }, $sites);

        return view('n8n.file-manager-hub', [
            'sites'         => $treeSites,
            'initialSite'   => $initialSite,
            'initialFolder' => in_array($initialFolder, ['all', 'framework', 'wordpress'], true) ? $initialFolder : 'all',
        ]);
    }

    /**
     * GET /n8n/file-manager/download/{scope} — Download Full ZIP of All Websites, /framework, or /wordpress
     */
    public function downloadFolderZip(string $scope)
    {
        $zipPath = app(\App\Services\N8n\AiWebsiteBuilderService::class)->buildFolderZip($scope);
        if (! $zipPath || ! is_file($zipPath)) {
            return back()->with('error', "No websites available inside /{$scope} to zip yet.");
        }
        return response()->download($zipPath, basename($zipPath))->deleteFileAfterSend(true);
    }

    /**
     * GET /n8n/websites/{slug}/files-list — Return JSON file list for a site
     */
    public function listWebsiteFilesJson(string $slug): \Illuminate\Http\JsonResponse
    {
        $files = app(\App\Services\N8n\AiWebsiteBuilderService::class)->listSiteFiles($slug);
        return response()->json(['ok' => true, 'files' => $files]);
    }

    /**
     * POST /n8n/websites/{slug}/file-create — Create a new file inside a generated website & rebuild ZIP
     */
    public function createWebsiteFile(Request $request, string $slug): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'path'    => ['required', 'string', 'max:240'],
            'content' => ['nullable', 'string', 'max:500000'],
        ]);
        $ok = app(\App\Services\N8n\AiWebsiteBuilderService::class)
            ->createSiteFile($slug, $validated['path'], (string) ($validated['content'] ?? ''));
        if (! $ok) {
            return response()->json(['ok' => false, 'message' => 'Invalid file path.'], 422);
        }
        return response()->json([
            'ok'      => true,
            'message' => 'Created ' . $validated['path'] . ' and updated ZIP.',
            'files'   => app(\App\Services\N8n\AiWebsiteBuilderService::class)->listSiteFiles($slug),
        ]);
    }

    /**
     * GET /n8n/websites/{slug}/manager — Real Interactive File Manager (Code + SQL Database + Edit Domain)
     */
    public function websiteFileManager(string $slug): View
    {
        $svc = app(\App\Services\N8n\AiWebsiteBuilderService::class);
        $manifest = $svc->getSiteManifest($slug);
        if (! $manifest) {
            abort(404, 'Generated website not found.');
        }
        $files = $svc->listSiteFiles($slug);
        $defaultFile = collect($files)->firstWhere('path', 'index.html') ?? ($files[0] ?? null);
        $initialContent = $defaultFile ? ($svc->readSiteFile($slug, $defaultFile['path'])['content'] ?? '') : '';

        return view('n8n.file-manager', [
            'slug'           => $slug,
            'manifest'       => $manifest,
            'files'          => $files,
            'initialPath'    => $defaultFile['path'] ?? '',
            'initialContent' => $initialContent,
        ]);
    }

    /**
     * GET /n8n/websites/{slug}/file?path=... — Read a single file inside a generated website
     */
    public function readWebsiteFile(Request $request, string $slug): \Illuminate\Http\JsonResponse
    {
        $path = trim((string) $request->query('path', ''));
        $file = app(\App\Services\N8n\AiWebsiteBuilderService::class)->readSiteFile($slug, $path);
        if (! $file) {
            return response()->json(['ok' => false, 'message' => 'File not found.'], 404);
        }
        return response()->json(['ok' => true] + $file);
    }

    /**
     * POST /n8n/websites/{slug}/file — Save edited source/SQL file & refresh ZIP package
     */
    public function saveWebsiteFile(Request $request, string $slug): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'path'    => ['required', 'string', 'max:260'],
            'content' => ['required', 'string', 'max:500000'],
        ]);
        $ok = app(\App\Services\N8n\AiWebsiteBuilderService::class)
            ->saveSiteFile($slug, $validated['path'], $validated['content']);
        if (! $ok) {
            return response()->json(['ok' => false, 'message' => 'Unable to save file.'], 422);
        }
        return response()->json(['ok' => true, 'message' => 'Saved ' . $validated['path'] . ' and updated ZIP package.']);
    }

    /**
     * POST /n8n/websites/{slug}/meta — Edit Domain, Brand Name, Class, and Ecwid Store ID AFTER creation
     */
    public function updateWebsiteMeta(Request $request, string $slug)
    {
        $validated = $request->validate([
            'brand_name'     => ['required', 'string', 'max:120'],
            'domain'         => ['required', 'string', 'max:180'],
            'website_class'  => ['nullable', 'string', 'max:40'],
            'ecwid_store_id' => ['nullable', 'string', 'max:32'],
        ]);
        $updated = app(\App\Services\N8n\AiWebsiteBuilderService::class)
            ->updateSiteMeta($slug, $validated, (string) $request->user()->id);
        if (! $updated) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Website package not found.'], 404);
            }
            return back()->with('error', 'Website package not found.');
        }
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => "Saved {$slug} ({$updated['domain']}) & rebuilt ZIP!", 'manifest' => $updated]);
        }
        return back()->with('success', "Updated {$slug}: domain set to {$updated['domain']} ({$updated['brand_name']}) & ZIP rebuilt!");
    }

    /**
     * GET /n8n/websites/{slug}/download — Download complete Code + SQL Database ZIP archive
     */
    public function downloadWebsiteZip(string $slug)
    {
        $zipPath = app(\App\Services\N8n\AiWebsiteBuilderService::class)->ensureSiteZipPath($slug);
        if (! $zipPath || ! is_file($zipPath)) {
            abort(404, 'Unable to build ZIP archive.');
        }
        return response()->download($zipPath, basename($zipPath));
    }

    /**
     * GET /n8n/monitor — Dedicated Live Automation Progress Monitor page (auto-refreshes every 3s)
     */
    public function liveMonitor(Request $request): View
    {
        $this->syncLocalN8nControlEvents();

        $websiteFactoryLastDate = AiSetting::getValue('website_factory_last_date');
        $contentDaysRaw = AiSetting::getValue('content_schedule_days', '["Mon","Wed","Fri"]');
        $contentDays = json_decode((string) $contentDaysRaw, true);
        if (! is_array($contentDays) || empty($contentDays)) {
            $contentDays = ['Mon', 'Wed', 'Fri'];
        }

        return view('n8n.monitor', [
            'websiteFactoryLastDate' => $websiteFactoryLastDate,
            'contentSchedule' => [
                'enabled'   => AiSetting::getValue('content_schedule_enabled', 'true') === 'true',
                'days'      => $contentDays,
                'time'      => AiSetting::getValue('content_schedule_time', '08:00'),
                'class'     => AiSetting::getValue('content_schedule_class', 'Class 1'),
                'last_date' => AiSetting::getValue('content_schedule_last_date'),
            ],
            'automationEnabled' => AiSetting::isAutomationEnabled(),
            'n8nStudioUrl'      => rtrim((string) (AiSetting::getValue('n8n_studio_url') ?: config('services.n8n.studio_url', 'http://localhost:5678')), '/'),
        ]);
    }

    /**
     * GET /n8n/digital/monitor-status — Live JSON polling endpoint so users see exact Done / Running / Failed process status & progress %
     */
    public function digitalMonitorStatus(Request $request): \Illuminate\Http\JsonResponse
    {
        $this->syncLocalN8nControlEvents();

        $query = AiEvent::where('department', 'digital')->orderByDesc('id')->limit(25);

        $targetBoardId = (int) (AiSetting::getValue('n8n_target_board_id') ?? 0);
        if ($targetBoardId <= 0) {
            $targetBoardId = (int) (Board::where('is_archived', false)->orderBy('id')->value('id') ?? 0);
        }

        $runs = $query->get()
            ->map(function (AiEvent $e) use ($targetBoardId) {
                $done = in_array($e->status, ['drafted', 'completed', 'approved'], true) && $e->qc_passed !== false;
                $failed = $e->qc_passed === false || in_array($e->status, ['qc_failed', 'error', 'failed', 'escalated'], true);
                $ageSeconds = $e->created_at ? max(0, (int) $e->created_at->diffInSeconds(now())) : 0;
                $isAgy = str_contains((string) $e->model, 'agy');

                if ($done) {
                    $progress = 100;
                    $stage = 'Completed & QC Passed';
                } elseif ($failed) {
                    $progress = 100;
                    $stage = $e->status === 'escalated' ? 'Escalated to Human' : 'QC Flag / Error';
                } elseif ($isAgy) {
                    // Real-time smooth progress for Antigravity agy CLI (~2-3 min high-quality build)
                    $progress = min(94, 18 + (int) floor($ageSeconds * 0.55));
                    $stage = match (true) {
                        $ageSeconds < 6   => "Queued → Starting Antigravity agy CLI ({$ageSeconds}s)...",
                        $ageSeconds < 35  => "Scaffolding & Designing UI ({$ageSeconds}s)...",
                        $ageSeconds < 110 => "Antigravity agy CLI Writing Code ({$ageSeconds}s)...",
                        default           => "Finalizing Ecwid & QC Checks ({$ageSeconds}s)...",
                    };
                } else {
                    $progress = min(92, 25 + (int) floor($ageSeconds * 5));
                    $stage = $ageSeconds >= 4
                        ? "AI Generating (n8n + Gemini · {$ageSeconds}s)..."
                        : "Queued → Starting n8n ({$ageSeconds}s)...";
                }

                // Resolve direct View Result, Website Preview, and Kanban Board links
                $draft = AiDraft::where('ai_event_id', $e->id)
                    ->orWhere(function ($q) use ($e) {
                        if ($e->ref_id) {
                            $q->where('source_ref', $e->ref_id);
                        }
                    })
                    ->orderByDesc('id')
                    ->first();

                $previewUrl = null;
                $shopUrl = null;
                $downloadUrl = null;
                $managerUrl = null;
                $siteMode = null;
                if ($e->workflow === 'digital-website-auto-builder' && $draft && is_array($draft->payload) && ! empty($draft->payload['slug'])) {
                    $wSlug = (string) $draft->payload['slug'];
                    $m = app(\App\Services\N8n\AiWebsiteBuilderService::class)->getSiteManifest($wSlug);
                    if ($m) {
                        $previewUrl = $m['preview_url'] ?? null;
                        $shopUrl = $m['shop_url'] ?? null;
                        $downloadUrl = $m['download_url'] ?? route('n8n.websites.download', $wSlug);
                        $managerUrl = route('n8n.websites.manager', $wSlug);
                        $siteMode = $m['site_mode'] ?? 'ecommerce';
                    }
                }

                $wfLower = strtolower((string) $e->workflow);
                $category = match (true) {
                    str_contains($wfLower, 'website-qc') || str_contains($wfLower, 'qc') => 'qc',
                    str_contains($wfLower, 'website') || str_contains($wfLower, 'builder') => 'website',
                    str_contains($wfLower, 'blog') => 'blog',
                    str_contains($wfLower, 'smm') || str_contains($wfLower, 'social') => 'smm',
                    str_contains($wfLower, 'creative') => 'creative',
                    default => 'product',
                };

                $totalSteps = in_array($category, ['website', 'blog', 'smm'], true) ? 9 : 6;
                if ($done) {
                    $activeStep = $totalSteps + 1; // all steps done
                } elseif ($failed) {
                    $activeStep = max(2, $totalSteps - 1);
                } else {
                    $activeStep = min($totalSteps, max(1, (int) ceil(($progress / 100) * $totalSteps)));
                }

                $stepIndex = $done ? 4 : ($failed ? 3 : ($progress >= 75 ? 3 : ($progress >= 35 ? 2 : 1)));

                $squadKey = match (true) {
                    str_contains((string) $e->workflow, 'blog') => 'blog',
                    str_contains((string) $e->workflow, 'smm') => 'social',
                    str_contains((string) $e->workflow, 'website') => 'website',
                    default => 'listing',
                };
                $resultUrl = route('n8n.digital', ['tab' => 'queue', 'squad' => $squadKey, 'status' => 'all', 'q' => $e->ref_id ?: '']);

                $docUrl = $draft ? route('n8n.drafts.doc', $draft) : null;
                $docxUrl = $draft ? route('n8n.drafts.docx', $draft) : null;

                return [
                    'id'            => $e->id,
                    'time'          => $e->created_at?->format('M d, H:i:s'),
                    'department'    => $e->department ?: 'digital',
                    'workflow'      => $e->workflow,
                    'ref_id'        => $e->ref_id ?: '—',
                    'status'        => $e->status,
                    'done'          => $done,
                    'failed'        => $failed,
                    'running'       => ! $done && ! $failed,
                    'progress'      => $progress,
                    'stage'         => $stage,
                    'model'         => $e->model ?: 'gemini-2.5-flash',
                    'category'      => $category,
                    'total_steps'   => $totalSteps,
                    'active_step'   => $activeStep,
                    'step_index'    => $stepIndex,
                    'age_seconds'   => $ageSeconds,
                    'qc_passed'     => $e->qc_passed,
                    'latency_ms'    => $e->latency_ms,
                    'tokens'        => (int) ($e->input_tokens ?? 0) + (int) ($e->output_tokens ?? 0),
                    'preview_url'   => $previewUrl,
                    'shop_url'      => $shopUrl,
                    'download_url'  => $downloadUrl,
                    'manager_url'   => $managerUrl,
                    'site_mode'     => $siteMode,
                    'result_url'    => $resultUrl,
                    'doc_url'       => $docUrl,
                    'docx_url'      => $docxUrl,
                ];
            })
            ->values();

        $todayStart = now()->startOfDay();
        $runningCount = AiEvent::where('department', 'digital')->where('status', 'running')->count();
        $doneToday = AiEvent::where('department', 'digital')->where('created_at', '>=', $todayStart)
            ->whereIn('status', ['drafted', 'completed', 'approved'])
            ->count();
        $failedToday = AiEvent::where('department', 'digital')->where('created_at', '>=', $todayStart)
            ->where(function ($q) {
                $q->where('qc_passed', false)->orWhereIn('status', ['qc_failed', 'error', 'failed']);
            })
            ->count();

        return response()->json([
            'ok'               => true,
            'checked_at'       => now('Asia/Phnom_Penh')->format('H:i:s'),
            'running_count'    => $runningCount,
            'done_today'       => $doneToday,
            'failed_today'     => $failedToday,
            'pending_drafts'   => AiDraft::where('department', 'digital')->whereIn('status', ['ai_draft', 'escalated'])->count(),
            'queued_jobs'      => \Illuminate\Support\Facades\Schema::hasTable('jobs') ? DB::table('jobs')->count() : 0,
            'runs'             => $runs,
        ]);
    }

    /**
     * Pull latest completed n8n events from local Postgres kiuq_control (when running localhost stack)
     * so any running job in the Live Process Monitor automatically flips from RUNNING -> DONE.
     */
    private function syncLocalN8nControlEvents(): void
    {
        if (app()->runningUnitTests() || ! extension_loaded('pdo_pgsql')) {
            return;
        }
        $envPath = base_path('All_update/kiuq-n8n/.env.local');
        if (! is_file($envPath)) {
            return;
        }

        try {
            $env = [];
            foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
                if (str_starts_with(trim($line), '#') || ! str_contains($line, '=')) {
                    continue;
                }
                [$k, $v] = explode('=', $line, 2);
                $env[trim($k)] = trim($v, " \t\n\r\0\x0B\"'");
            }
            $user = $env['DB_USER'] ?? '';
            $pass = $env['DB_PASSWORD'] ?? '';
            if ($user === '' || $pass === '') {
                return;
            }

            $pdo = new \PDO(
                'pgsql:host=127.0.0.1;port=5432;dbname=kiuq_control;connect_timeout=1',
                $user,
                $pass,
                [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
            );
            $stmt = $pdo->query('SELECT workflow, department, ref_id, status, qc_passed, latency_ms, input_tokens, output_tokens, model, created_at FROM ai_events ORDER BY id DESC LIMIT 15');
            $rows = $stmt ? $stmt->fetchAll(\PDO::FETCH_ASSOC) : [];

            foreach (array_reverse($rows) as $row) {
                $wf = (string) ($row['workflow'] ?? '');
                $ref = (string) ($row['ref_id'] ?? '');
                if ($wf === '') {
                    continue;
                }
                $qc = array_key_exists('qc_passed', $row) && $row['qc_passed'] !== null ? (bool) $row['qc_passed'] : null;

                // If there is a matching 'running' row in local ai_events, flip it to completed!
                $running = AiEvent::where('workflow', $wf)
                    ->where('ref_id', $ref)
                    ->where('status', 'running')
                    ->orderByDesc('id')
                    ->first();

                if ($running) {
                    $running->update([
                        'status'        => (string) ($row['status'] ?? 'drafted'),
                        'qc_passed'     => $qc,
                        'latency_ms'    => $row['latency_ms'] !== null ? (int) $row['latency_ms'] : null,
                        'input_tokens'  => $row['input_tokens'] !== null ? (int) $row['input_tokens'] : 0,
                        'output_tokens' => $row['output_tokens'] !== null ? (int) $row['output_tokens'] : 0,
                        'model'         => (string) ($row['model'] ?? 'gemini-3.5-flash-lite'),
                    ]);
                    $this->ensureDraftAndBoardCardForEvent($running->fresh());
                    continue;
                }

                // Otherwise ensure completed event exists locally
                $existingEvent = AiEvent::where('workflow', $wf)
                    ->where('ref_id', $ref)
                    ->where('latency_ms', $row['latency_ms'] !== null ? (int) $row['latency_ms'] : null)
                    ->first();
                if (! $existingEvent) {
                    $existingEvent = AiEvent::create([
                        'workflow'      => $wf,
                        'department'    => (string) ($row['department'] ?? 'digital'),
                        'ref_id'        => $ref,
                        'status'        => (string) ($row['status'] ?? 'drafted'),
                        'qc_passed'     => $qc,
                        'latency_ms'    => $row['latency_ms'] !== null ? (int) $row['latency_ms'] : null,
                        'input_tokens'  => $row['input_tokens'] !== null ? (int) $row['input_tokens'] : 0,
                        'output_tokens' => $row['output_tokens'] !== null ? (int) $row['output_tokens'] : 0,
                        'model'         => (string) ($row['model'] ?? 'gemini-3.5-flash-lite'),
                        'created_at'    => now(),
                    ]);
                }
                if ($existingEvent && $existingEvent->department === 'digital') {
                    $this->ensureDraftAndBoardCardForEvent($existingEvent);
                }
            }
        } catch (\Throwable) {
            // Silently ignore if local Postgres is unavailable
        }
    }

    /**
     * Ensure every completed Digital n8n event has both an AiDraft (for Digital AI Hub)
     * and a real Kanban Card on the target Board so users can view results in Board & Digital Hub.
     */
    private function ensureDraftAndBoardCardForEvent(AiEvent $event): void
    {
        if ($event->department !== 'digital' || ! $event->ref_id) {
            return;
        }

        $draft = AiDraft::where('ai_event_id', $event->id)
            ->orWhere('source_ref', $event->ref_id)
            ->orderByDesc('id')
            ->first();

        [$draftType, $platform, $label, $prefix] = match (true) {
            str_contains((string) $event->workflow, 'blog') => ['blog', 'blog', 'Content', '[SEO Blog]'],
            str_contains((string) $event->workflow, 'smm') => ['social', 'social', 'SMM', '[SMM 7-Platform]'],
            str_contains((string) $event->workflow, 'website') => ['listing', 'website', 'Website', '[Website]'],
            default => ['listing', 'ebay', 'Listing', '[AI Output]'],
        };

        // Pull the FULL untruncated generated JSON payload from .runtime/outputs.jsonl first
        $extractedText = null;
        $outputsFile = base_path('All_update/kiuq-n8n/.runtime/outputs.jsonl');
        if (is_file($outputsFile)) {
            $lines = @file($outputsFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
            for ($i = count($lines) - 1; $i >= max(0, count($lines) - 120); $i--) {
                $line = $lines[$i];
                if (str_contains($line, $event->ref_id)) {
                    $row = json_decode($line, true);
                    if (is_array($row) && isset($row['data'])) {
                        $payload = $row['data']['draft'] ?? $row['data'];
                        $extractedText = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                        break;
                    }
                }
            }
        }

        $content = $extractedText ?: ("Workflow: {$event->workflow}\nTarget: {$event->ref_id}\nStatus: {$event->status}\nLatency: {$event->latency_ms} ms\nTokens: " . ((int) $event->input_tokens + (int) $event->output_tokens));

        if (! $draft) {
            $draft = AiDraft::create([
                'draft_type'    => $draftType,
                'department'    => 'digital',
                'platform'      => $platform,
                'source_ref'    => $event->ref_id,
                'ai_event_id'   => $event->id,
                'subject'       => "{$prefix} {$event->ref_id}",
                'status'        => $event->qc_passed === false ? 'escalated' : 'ai_draft',
                'reasons'       => $event->qc_passed === false ? 'Flagged by AI QC' : 'Generated live by n8n + Gemini 3.5 Flash Lite (QC Passed).',
                'draft_content' => $content,
            ]);
        } else {
            $updates = [];
            if (! $draft->ai_event_id) {
                $updates['ai_event_id'] = $event->id;
            }
            if ($extractedText && str_starts_with((string) $draft->draft_content, 'Workflow:')) {
                $updates['draft_content'] = $extractedText;
            }
            if (! empty($updates)) {
                $draft->update($updates);
            }
        }
    }

    /**
     * GET /n8n/drafts/{draft}/doc — Clean Document Viewer (like Google Docs / Word) for Blogs & Content
     */
    public function viewDraftDoc(AiDraft $draft): View
    {
        [$docTitle, $metaDescription, $renderedHtml] = $this->formatDraftAsDocument($draft);

        return view('n8n.draft-doc', [
            'draft'           => $draft,
            'docTitle'        => $docTitle,
            'metaDescription' => $metaDescription,
            'renderedHtml'    => $renderedHtml,
        ]);
    }

    /**
     * GET /n8n/drafts/{draft}/docx — Real downloadable Microsoft Word (.docx) document
     */
    public function downloadDraftDocx(AiDraft $draft)
    {
        [$docTitle, $metaDescription, $renderedHtml] = $this->formatDraftAsDocument($draft);
        $plainLines = [];
        $plainLines[] = ['style' => 'Title', 'text' => $docTitle];
        if ($metaDescription) {
            $plainLines[] = ['style' => 'Meta', 'text' => 'SEO Meta Description: ' . $metaDescription];
        }

        // Parse headings and paragraphs from rendered HTML cleanly
        $normalized = preg_replace('/<\/(h[1-6]|p|li|div|br)>/i', "\n", $renderedHtml);
        $normalized = preg_replace('/<(h2|h3)[^>]*>/i', "\n## ", (string) $normalized);
        $normalized = preg_replace('/<li[^>]*>/i', "\n• ", (string) $normalized);
        $text = html_entity_decode(strip_tags((string) $normalized), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        foreach (preg_split('/\r?\n/', $text) ?: [] as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }
            if (str_starts_with($trimmed, '## ')) {
                $plainLines[] = ['style' => 'Heading', 'text' => trim(substr($trimmed, 3))];
            } else {
                $plainLines[] = ['style' => 'Body', 'text' => $trimmed];
            }
        }

        $xmlParagraphs = '';
        foreach ($plainLines as $item) {
            $esc = htmlspecialchars($item['text'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            if ($item['style'] === 'Title') {
                $xmlParagraphs .= "<w:p><w:pPr><w:spacing w:after=\"200\"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val=\"36\"/></w:rPr><w:t xml:space=\"preserve\">{$esc}</w:t></w:r></w:p>";
            } elseif ($item['style'] === 'Heading') {
                $xmlParagraphs .= "<w:p><w:pPr><w:spacing w:before=\"240\" w:after=\"100\"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val=\"28\"/><w:color w:val=\"1D4ED8\"/></w:rPr><w:t xml:space=\"preserve\">{$esc}</w:t></w:r></w:p>";
            } elseif ($item['style'] === 'Meta') {
                $xmlParagraphs .= "<w:p><w:pPr><w:spacing w:after=\"180\"/></w:pPr><w:r><w:rPr><w:i/><w:color w:val=\"475569\"/></w:rPr><w:t xml:space=\"preserve\">{$esc}</w:t></w:r></w:p>";
            } else {
                $xmlParagraphs .= "<w:p><w:pPr><w:spacing w:after=\"120\"/></w:pPr><w:r><w:rPr><w:sz w:val=\"22\"/></w:rPr><w:t xml:space=\"preserve\">{$esc}</w:t></w:r></w:p>";
            }
        }

        $documentXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body>'
            . $xmlParagraphs
            . '<w:sectPr><w:pgSz w:w="12240" w:h="15840"/><w:pgMar w:top="1440" w:right="1440" w:bottom="1440" w:left="1440"/></w:sectPr>'
            . '</w:body></w:document>';

        $tmpFile = tempnam(sys_get_temp_dir(), 'kiuq_doc_') . '.docx';
        $zip = new \ZipArchive();
        $zip->open($tmpFile, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>');
        $zip->addFromString('word/document.xml', $documentXml);
        $zip->close();

        $filename = Str::slug(mb_substr($docTitle, 0, 60)) . '.docx';
        return response()->download($tmpFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Format any AI Draft (JSON blog/SMM or plain text) into clean document title, meta, and safe HTML.
     */
    private function formatDraftAsDocument(AiDraft $draft): array
    {
        $raw = (string) ($draft->final_content ?: $draft->draft_content ?: '');
        $title = (string) ($draft->subject ?: $draft->source_ref ?: 'KIUQ AI Document');
        $meta = null;

        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            $title = (string) ($decoded['seo_title'] ?? $decoded['week_theme'] ?? $decoded['ebay_title'] ?? $title);
            $meta = isset($decoded['meta_description']) ? (string) $decoded['meta_description'] : null;

            if (! empty($decoded['article_html'])) {
                return [$title, $meta, (string) $decoded['article_html']];
            }
            if (! empty($decoded['description_html'])) {
                return [$title, $meta, (string) $decoded['description_html']];
            }
            if (! empty($decoded['posts']) && is_array($decoded['posts'])) {
                $html = '<h2>7-Platform Social Media Calendar</h2>';
                foreach ($decoded['posts'] as $p) {
                    $plat = e((string) ($p['platform'] ?? 'Social'));
                    $dt = e((string) ($p['publish_date'] ?? ''));
                    $hook = e((string) ($p['hook'] ?? ''));
                    $cap = e((string) ($p['caption'] ?? ''));
                    $tags = is_array($p['hashtags'] ?? null) ? e(implode(' ', $p['hashtags'])) : '';
                    $html .= "<h3>{$plat} ({$dt})</h3><p><strong>Hook:</strong> {$hook}</p><p>{$cap}</p>";
                    if ($tags !== '') {
                        $html .= "<p><em>{$tags}</em></p>";
                    }
                }
                return [$title, $meta, $html];
            }
        }

        // Convert plain text with headings/bullets into clean HTML paragraphs
        $html = '';
        foreach (preg_split('/\r?\n/', $raw) ?: [] as $line) {
            $t = trim($line);
            if ($t === '') {
                continue;
            }
            if (preg_match('/^(Outline|Section|Day \d+|SEO Title|Meta Description):/i', $t)) {
                $html .= '<h3>' . e($t) . '</h3>';
            } else {
                $html .= '<p>' . e($t) . '</p>';
            }
        }

        return [$title, $meta, $html ?: '<p>No content available.</p>'];
    }

    /**
     * POST /n8n/reviews/{draft}/decide
     */
    public function decideDraft(Request $request, AiDraft $draft): RedirectResponse
    {
        $user = $request->user();
        $requiredPerm = $draft->department === 'crm' ? 'crm.reply.approve' : 'digital.listing.approve';

        if (! $this->perms->can($user, $requiredPerm)) {
            $this->perms->logDenial($user, $requiredPerm, 'ai_draft:' . $draft->id);
            abort(403, 'You do not have permission (' . $requiredPerm . ') to approve or reject this draft.');
        }

        $cross = $this->perms->canReviewWork($user, $draft->author_user_id, $draft->department);
        if (! $cross['allowed']) {
            $this->perms->logDenial($user, 'cross_review_policy', 'ai_draft:' . $draft->id);
            return back()->with('error', $cross['reason']);
        }

        $validated = $request->validate([
            'decision'      => ['required', 'in:approved,edited,rejected'],
            'final_content' => ['nullable', 'string', 'max:20000'],
            'reason'        => ['nullable', 'string', 'max:2000'],
        ]);

        if ($validated['decision'] === 'rejected' && trim((string) ($validated['reason'] ?? '')) === '') {
            return back()->with('error', 'Please provide a reason when rejecting an AI draft.');
        }

        $finalContent = $validated['decision'] === 'edited'
            ? trim((string) ($validated['final_content'] ?? $draft->draft_content))
            : ($validated['decision'] === 'approved' ? $draft->draft_content : null);

        $newStatus = match ($validated['decision']) {
            'approved' => 'approved',
            'edited'   => 'edited_approved',
            'rejected' => 'rejected',
        };

        DB::transaction(function () use ($draft, $user, $validated, $newStatus, $finalContent) {
            $draft->update([
                'status'        => $newStatus,
                'final_content' => $finalContent,
                'reviewed_by'   => (string) $user->id,
                'reviewed_at'   => now(),
            ]);

            AiReview::create([
                'event_id'    => $draft->ai_event_id,
                'draft_id'    => $draft->id,
                'reviewer_id' => (string) $user->id,
                'decision'    => $validated['decision'],
                'reason'      => $validated['reason'] ?? null,
                'reviewed_at' => now(),
            ]);

            AiAuditLog::record(
                (string) $user->id,
                'ai.draft.' . $validated['decision'],
                'ai_draft',
                (string) $draft->id,
                [
                    'department' => $draft->department,
                    'draft_type' => $draft->draft_type,
                    'source_ref' => $draft->source_ref,
                    'reason'     => $validated['reason'] ?? null,
                ],
                implode(',', $this->perms->rolesFor($user))
            );
        });

        return back()->with('success', 'Review recorded (' . ucfirst($validated['decision']) . ') and logged to audit trail.');
    }

    /**
     * 3. n8n -> Workflows (Studio link, live health, and manual test trigger)
     */
    public function workflows(Request $request): View
    {
        $baseUrl = rtrim((string) (AiSetting::getValue('n8n_base_url') ?: config('services.n8n.base_url', 'http://localhost:5678')), '/');
        $editorUrl = rtrim((string) (AiSetting::getValue('n8n_editor_url') ?: config('services.n8n.editor_url', $baseUrl)), '/');

        $n8nHealthy = \Illuminate\Support\Facades\Cache::remember('n8n_healthz_' . md5($baseUrl), 30, static function () use ($baseUrl): bool {
            try {
                return Http::timeout(1)->get($baseUrl . '/healthz')->ok();
            } catch (\Throwable) {
                return false;
            }
        });

        $catalog = [
            ['id' => 'kiuqWf13WebBld01', 'name' => 'KIUQ - Digital: Website Auto-Builder & Ecwid Clean-URL', 'path' => '/webhook/website-builder', 'dept' => 'digital', 'team' => 'Website Auto-Build', 'desc' => 'Auto-creates e-commerce websites with homepage, About, Contact, Ecwid cleanUrls:true + .htaccess (#!-free) config, and initial SEO blog topics.'],
            ['id' => 'kiuqWf08WebQc001', 'name' => 'KIUQ - Digital: Website & Ecwid QC Checker', 'path' => '/webhook/website-qc', 'dept' => 'digital', 'team' => 'Website QC Check', 'desc' => 'Fetches live site HTML, checks HTTP 200, <title>, meta description, no Lorem Ipsum, Ecwid checkout, and flags any #! hashbang URLs.'],
            ['id' => 'kiuqWf05SeoBlog1', 'name' => 'KIUQ - Digital: Content & SEO Blog Pipeline', 'path' => '/webhook/blog-brief', 'dept' => 'digital', 'team' => 'Blogs Writing & Posting', 'desc' => 'Multi-class (9 classes / 45+ sites) SEO blog writer & poster with internal/external links + QC check enforcing KIUQ server-hosted images only.'],
            ['id' => 'kiuqWf06SmmCal01', 'name' => 'KIUQ - Digital: SMM Weekly Social Calendar', 'path' => '/webhook/smm-calendar', 'dept' => 'digital', 'team' => 'Social Media Content', 'desc' => 'Weekly Monday 08:30 cron + webhook: auto-generates 1-week-ahead product content across all 7 platforms (FB, IG, X, Tumblr, YouTube, Pinterest, TikTok).'],
            ['id' => 'kiuqWf07Creatv01', 'name' => 'KIUQ - Digital: Graphic & Video Creative Brief', 'path' => '/webhook/creative-brief', 'dept' => 'digital', 'team' => 'Graphic & Video', 'desc' => 'Product posters, eBay Store Renovation pack (logo, banner, banner video), and 15s vertical Reels shot list split into Graphic + Video tasks.'],
            ['id' => '1B8bBJT64i0SIJkD', 'name' => 'KIUQ - New Product Launch Pipeline', 'path' => '/webhook/new-product', 'dept' => 'digital', 'team' => 'Product Content Launch', 'desc' => 'Generates eBay/Amazon/Walmart/Shopify/Website product content drafts, runs QC checks, and creates 4 team tasks (Graphic, Video, Listing, Content).'],
            ['id' => 'kiuqWf10OptList1', 'name' => 'KIUQ - Digital: Marketplace Listing Optimizer', 'path' => '/webhook/optimize-listing', 'dept' => 'digital', 'team' => 'Product Listings', 'desc' => 'Audits existing eBay/Amazon/Walmart/Shopify/Website product listings for SEO keywords, <=80-char title, compliance warnings, and bullets.'],
            ['id' => 'kiuqWf09CrossQc1', 'name' => 'KIUQ - Digital: Cross-Squad QC Router (Team A <-> B)', 'path' => '/webhook/cross-qc', 'dept' => 'qc', 'team' => 'Production A <-> B QC', 'desc' => 'Queries v_cross_reviewers to auto-assign a QC reviewer from the opposite Production squad (enforcing maker != checker).'],
        ];

        return view('n8n.workflows', [
            'baseUrl'           => $baseUrl,
            'editorUrl'         => $editorUrl,
            'n8nHealthy'        => $n8nHealthy,
            'automationEnabled' => AiSetting::isAutomationEnabled(),
            'catalog'           => $catalog,
            'userPerms'         => $this->perms->permissionsFor($request->user()),
        ]);
    }

    /**
     * POST /n8n/workflows/test
     */
    public function triggerTest(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'preset' => ['required', 'in:new-product,blog-brief,smm-calendar,website-qc'],
        ]);

        if (! AiSetting::isAutomationEnabled()) {
            return back()->with('error', 'AI_AUTOMATION_ENABLED is currently OFF. Enable it in Tokens & Settings first.');
        }

        [$path, $payload] = match ($validated['preset']) {
            'new-product' => ['new-product', [
                'model'    => 'TY-100 (sample)',
                'category' => 'Mini Excavator',
                'specs'    => ['operating_weight_kg' => 1800, 'engine_power_hp' => 25, 'bucket_capacity_m3' => 0.04],
                'images'   => ['https://img.yourserver.com/ty100-1.jpg'],
            ]],
            'blog-brief' => ['blog-brief', [
                'topic'         => 'Best Mini Excavator Guide ' . now()->format('M d'),
                'keyword'       => 'mini excavator',
                'website_class' => 'Class 1',
                'website'       => 'typhonmachinery.com',
            ]],
            'smm-calendar' => ['smm-calendar', [
                'campaign'  => 'Weekly Heavy Equipment Promo',
                'models'    => ['TY-100 Mini Excavator', 'Skid Steer'],
                'platforms' => ['Facebook', 'Instagram', 'X', 'Tumblr', 'YouTube', 'Pinterest', 'TikTok'],
            ]],
            'website-qc' => ['website-qc', [
                'url'       => 'https://typhonmachinery.com',
                'site_name' => 'Typhon Machinery',
            ]],
        };

        DispatchN8nWebhookJob::dispatchSync($path, $payload, (string) $request->user()->id);

        return back()->with('success', "Dispatched test webhook ({$validated['preset']}) to n8n.");
    }

    /**
     * 4. n8n -> Access & Roles (Searchable & Paginated for 200+ Company Members)
     */
    public function access(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $usersQuery = User::where('is_active', true)->orderBy('name');
        if ($search !== '') {
            $usersQuery->where(function ($uq) use ($search) {
                $uq->where('name', 'like', '%' . $search . '%')
                   ->orWhere('email', 'like', '%' . $search . '%')
                   ->orWhere('username', 'like', '%' . $search . '%');
            });
        }

        $users = $usersQuery->paginate(25, ['id', 'name', 'username', 'email'])->withQueryString();
        $allUsersForSelect = User::where('is_active', true)->orderBy('name')->get(['id', 'name', 'email']);
        $roles = DB::table('ai_roles')->orderBy('department')->orderBy('name')->get();
        $userIds = $users->pluck('id')->map(fn ($id) => (string) $id)->all();

        $assignments = DB::table('ai_user_roles as ur')
            ->join('ai_roles as r', 'r.id', '=', 'ur.role_id')
            ->whereIn('ur.user_id', $userIds)
            ->select('ur.user_id', 'ur.role_id', 'r.name as role_name', 'r.department', 'ur.granted_by', 'ur.granted_at', 'ur.expires_at')
            ->orderBy('ur.user_id')
            ->get()
            ->groupBy('user_id');
        $staffByUser = DB::table('ai_staff')->whereIn('user_id', $userIds)->get()->keyBy('user_id');

        return view('n8n.access', [
            'users'             => $users,
            'allUsersForSelect' => $allUsersForSelect,
            'search'            => $search,
            'roles'             => $roles,
            'assignments'       => $assignments,
            'staffByUser'       => $staffByUser,
            'userPerms'         => $this->perms->permissionsFor($request->user()),
        ]);
    }

    public function grantRole(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id'    => ['required', 'integer', 'exists:users,id'],
            'role_id'    => ['required', 'integer', 'exists:ai_roles,id'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        $actor = $request->user();
        $role = DB::table('ai_roles')->where('id', $validated['role_id'])->first();

        DB::table('ai_user_roles')->updateOrInsert(
            ['user_id' => (string) $validated['user_id'], 'role_id' => (int) $validated['role_id']],
            [
                'granted_by' => (string) $actor->id,
                'granted_at' => now(),
                'expires_at' => $validated['expires_at'] ?? null,
            ]
        );

        AiAuditLog::record(
            (string) $actor->id,
            'role.grant',
            'ai_user_roles',
            (string) $validated['user_id'],
            ['role' => $role?->name, 'expires_at' => $validated['expires_at'] ?? null],
            implode(',', $this->perms->rolesFor($actor))
        );

        return back()->with('success', "Granted role {$role?->name} to user #{$validated['user_id']}.");
    }

    public function revokeRole(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'string', 'max:64'],
            'role_id' => ['required', 'integer', 'exists:ai_roles,id'],
        ]);

        $actor = $request->user();
        $role = DB::table('ai_roles')->where('id', $validated['role_id'])->first();

        DB::table('ai_user_roles')
            ->where('user_id', $validated['user_id'])
            ->where('role_id', (int) $validated['role_id'])
            ->delete();

        AiAuditLog::record(
            (string) $actor->id,
            'role.revoke',
            'ai_user_roles',
            $validated['user_id'],
            ['role' => $role?->name],
            implode(',', $this->perms->rolesFor($actor))
        );

        return back()->with('success', "Revoked role {$role?->name}.");
    }

    public function updateStaff(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id'    => ['required', 'integer', 'exists:users,id'],
            'department' => ['required', 'in:exec,crm,digital,admin'],
            'team'       => ['nullable', 'string', 'max:80'],
            'squad'      => ['nullable', 'string', 'max:40'],
        ]);

        $target = User::findOrFail($validated['user_id']);
        $actor = $request->user();

        DB::table('ai_staff')->updateOrInsert(
            ['user_id' => (string) $target->id],
            [
                'display_name' => $target->name,
                'department'   => $validated['department'],
                'team'         => $validated['team'] ?: null,
                'squad'        => $validated['squad'] ?: null,
            ]
        );

        AiAuditLog::record(
            (string) $actor->id,
            'staff.updated',
            'ai_staff',
            (string) $target->id,
            $validated,
            implode(',', $this->perms->rolesFor($actor))
        );

        return back()->with('success', "Updated team mapping for {$target->name}.");
    }

    /**
     * 5. n8n -> Service Tokens & AI Settings
     */
    public function settings(Request $request): View
    {
        $tokens = AiServiceToken::orderByDesc('id')->get();
        $boards = Board::where('is_archived', false)->orderBy('name')->get(['id', 'name']);

        return view('n8n.settings', [
            'tokens'            => $tokens,
            'boards'            => $boards,
            'automationEnabled' => AiSetting::isAutomationEnabled(),
            'n8nBaseUrl'        => AiSetting::getValue('n8n_base_url') ?: config('services.n8n.base_url', 'http://localhost:5678'),
            'n8nEditorUrl'      => AiSetting::getValue('n8n_editor_url') ?: config('services.n8n.editor_url', 'http://localhost:5678'),
            'targetBoardId'     => AiSetting::getValue('n8n_target_board_id', ''),
            'agyStatus'         => app(\App\Services\N8n\AgyCliService::class)->status(),
            'agyCliPath'        => AiSetting::getValue('agy_cli_path', ''),
            'userPerms'         => $this->perms->permissionsFor($request->user()),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ai_automation_enabled' => ['nullable', 'boolean'],
            'n8n_base_url'          => ['required', 'url', 'max:255'],
            'n8n_editor_url'        => ['required', 'url', 'max:255'],
            'n8n_target_board_id'   => ['nullable', 'integer', 'exists:boards,id'],
            'agy_code_engine'       => ['nullable', 'in:auto_fallback,always_agy,gemini_only'],
            'agy_cli_path'          => ['nullable', 'string', 'max:255'],
        ]);

        $actor = $request->user();
        $enabled = $request->boolean('ai_automation_enabled') ? 'true' : 'false';

        AiSetting::setValue('ai_automation_enabled', $enabled, (string) $actor->id);
        AiSetting::setValue('n8n_base_url', rtrim($validated['n8n_base_url'], '/'), (string) $actor->id);
        AiSetting::setValue('n8n_editor_url', rtrim($validated['n8n_editor_url'], '/'), (string) $actor->id);
        AiSetting::setValue('n8n_target_board_id', (string) ($validated['n8n_target_board_id'] ?? ''), (string) $actor->id);
        if (! empty($validated['agy_code_engine'])) {
            AiSetting::setValue('agy_code_engine', $validated['agy_code_engine'], (string) $actor->id);
        }
        AiSetting::setValue('agy_cli_path', trim((string) ($validated['agy_cli_path'] ?? '')), (string) $actor->id);

        AiAuditLog::record(
            (string) $actor->id,
            'ai.settings.updated',
            'ai_settings',
            'global',
            ['ai_automation_enabled' => $enabled, 'n8n_base_url' => $validated['n8n_base_url'], 'n8n_target_board_id' => $validated['n8n_target_board_id'] ?? null],
            implode(',', $this->perms->rolesFor($actor))
        );

        return back()->with('success', 'n8n AI automation settings updated.');
    }

    public function createToken(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'   => ['required', 'string', 'max:100', 'unique:ai_service_tokens,name'],
            'scopes' => ['required', 'array', 'min:1'],
            'scopes.*' => ['string', 'in:products:read,tasks:write,messages:write,events:write,*'],
        ]);

        $actor = $request->user();
        $plain = 'kiuq_n8n_' . Str::random(40);

        $token = AiServiceToken::create([
            'name'       => trim($validated['name']),
            'token_hash' => AiServiceToken::hashPlaintext($plain),
            'scopes'     => array_values(array_unique($validated['scopes'])),
            'revoked'    => false,
            'created_by' => (string) $actor->id,
            'created_at' => now(),
        ]);

        AiAuditLog::record(
            (string) $actor->id,
            'service_token.created',
            'ai_service_tokens',
            (string) $token->id,
            ['name' => $token->name, 'scopes' => $token->scopes],
            implode(',', $this->perms->rolesFor($actor))
        );

        return back()
            ->with('success', "Service token \"{$token->name}\" created. Copy it now — it will not be shown again.")
            ->with('new_service_token_plaintext', $plain);
    }

    public function revokeToken(Request $request, AiServiceToken $token): RedirectResponse
    {
        $actor = $request->user();
        $token->forceFill(['revoked' => true])->save();

        AiAuditLog::record(
            (string) $actor->id,
            'service_token.revoked',
            'ai_service_tokens',
            (string) $token->id,
            ['name' => $token->name],
            implode(',', $this->perms->rolesFor($actor))
        );

        return back()->with('success', "Revoked service token \"{$token->name}\".");
    }

    /**
     * 6. n8n -> Audit Log Viewer (read-only)
     */
    public function auditLog(Request $request): View
    {
        $actionFilter = trim((string) $request->query('action', ''));
        $query = AiAuditLog::orderByDesc('id');
        if ($actionFilter !== '') {
            $query->where('action', 'like', '%' . $actionFilter . '%');
        }

        $logs = $query->limit(150)->get();
        $usersById = User::pluck('name', 'id');

        return view('n8n.audit-log', [
            'logs'         => $logs,
            'actionFilter' => $actionFilter,
            'usersById'    => $usersById,
            'userPerms'    => $this->perms->permissionsFor($request->user()),
        ]);
    }
}
