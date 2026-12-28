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
     * 1. n8n -> Dashboard (Real-Time Digital Media Command Center)
     */
    public function dashboard(Request $request): View
    {
        $days = in_array((int) $request->query('days', 7), [7, 30], true) ? (int) $request->query('days', 7) : 7;
        $telemetry = $this->buildDashboardTelemetry($request, $days);

        return view('n8n.dashboard', [
            'days'               => $days,
            'telemetry'          => $telemetry,
            'deptStats'          => $telemetry['dept_stats'],
            'recentEvents'       => $telemetry['recent_events'],
            'pendingDraftsCount' => $telemetry['pending_drafts'],
            'automationEnabled'  => $telemetry['automation_enabled'],
            'userPerms'          => $this->perms->permissionsFor($request->user()),
        ]);
    }

    /**
     * 1B. GET /n8n/dashboard/live — Ultra-Fast ETag-cached Real-Time Telemetry JSON (<5ms 304 when unchanged)
     */
    public function dashboardLive(Request $request)
    {
        $t0 = microtime(true);
        $days = in_array((int) $request->query('days', 7), [7, 30], true) ? (int) $request->query('days', 7) : 7;

        $this->syncLocalN8nControlEvents($request->boolean('force'));

        // Fast O(1) SQLite fingerprint before running full aggregation
        $fp = $this->computeDigitalStateFingerprint($days);
        $etag = '"' . md5($fp['hash']) . '"';

        if (! $request->boolean('force') && $fp['running'] === 0 && $request->header('If-None-Match') === $etag) {
            return response('', 304, [
                'ETag' => $etag,
                'Cache-Control' => 'no-cache, private',
                'X-Response-Ms' => (string) round((microtime(true) - $t0) * 1000, 1),
            ]);
        }

        $telemetry = $this->buildDashboardTelemetry($request, $days, $t0);

        return response()->json($telemetry, 200, [
            'ETag' => $etag,
            'Cache-Control' => 'no-cache, private',
            'X-Response-Ms' => (string) $telemetry['server_ms'],
        ]);
    }

    /**
     * Lightweight O(1) state fingerprint for ETag / 304 Not Modified checks.
     */
    private function computeDigitalStateFingerprint(int $days = 7): array
    {
        $evRow = DB::table('ai_events')
            ->where('department', 'digital')
            ->selectRaw("COUNT(*) as c, COALESCE(MAX(id), 0) as max_id, COALESCE(SUM(CASE WHEN status = 'running' THEN 1 ELSE 0 END), 0) as running_cnt")
            ->first();

        $draftRow = DB::table('ai_drafts')
            ->where('department', 'digital')
            ->selectRaw("COUNT(*) as c, COALESCE(MAX(id), 0) as max_id, COALESCE(SUM(CASE WHEN status IN ('ai_draft','escalated') THEN 1 ELSE 0 END), 0) as pending_cnt")
            ->first();

        $revCount = (int) DB::table('ai_reviews')->count();
        $auto = AiSetting::isAutomationEnabled() ? '1' : '0';

        $hash = implode('|', [
            'd' . $days,
            $evRow->c ?? 0,
            $evRow->max_id ?? 0,
            $evRow->running_cnt ?? 0,
            $draftRow->c ?? 0,
            $draftRow->max_id ?? 0,
            $draftRow->pending_cnt ?? 0,
            $revCount,
            $auto,
        ]);

        return [
            'hash'    => $hash,
            'running' => (int) ($evRow->running_cnt ?? 0),
        ];
    }

    /**
     * Build complete real-time Dashboard telemetry using single-pass SQL aggregates (zero N+1 queries).
     */
    private function buildDashboardTelemetry(Request $request, int $days, ?float $t0 = null): array
    {
        $t0 = $t0 ?? microtime(true);
        $user = $request->user();
        $since = now()->subDays($days);
        $todayStart = now()->startOfDay();

        $canDigital = $this->perms->can($user, 'digital.stats.view')
            || $this->perms->can($user, 'admin.audit.read')
            || $this->perms->can($user, 'admin.ai.configure');

        $allowedDepts = $canDigital ? ['digital'] : [];
        $deptStats = [];
        $recentFormatted = [];
        $activeRuns = [];
        $throughputSeries = [];
        $runningNow = 0;
        $doneToday = 0;
        $failedToday = 0;

        if (! empty($allowedDepts)) {
            // 1. Single aggregate query for all KPI counters (replaces loading 100 full models)
            $agg = DB::table('ai_events')
                ->where('department', 'digital')
                ->where('created_at', '>=', $since)
                ->selectRaw("
                    COUNT(*) as ai_outputs,
                    COALESCE(SUM(CASE WHEN status = 'running' THEN 1 ELSE 0 END), 0) as running_now,
                    COALESCE(SUM(CASE WHEN status = 'escalated' THEN 1 ELSE 0 END), 0) as escalated,
                    COALESCE(SUM(CASE WHEN qc_passed = 0 THEN 1 ELSE 0 END), 0) as qc_failed,
                    COALESCE(AVG(CASE WHEN latency_ms IS NOT NULL AND latency_ms > 0 THEN latency_ms END), 0) as avg_latency_ms,
                    COALESCE(SUM(COALESCE(input_tokens, 0) + COALESCE(output_tokens, 0)), 0) as total_tokens
                ")
                ->first();

            // 2. Today's live pulse aggregate
            $todayAgg = DB::table('ai_events')
                ->where('department', 'digital')
                ->where('created_at', '>=', $todayStart)
                ->selectRaw("
                    COALESCE(SUM(CASE WHEN status = 'running' THEN 1 ELSE 0 END), 0) as running_today,
                    COALESCE(SUM(CASE WHEN status IN ('drafted','completed','approved') THEN 1 ELSE 0 END), 0) as done_today,
                    COALESCE(SUM(CASE WHEN qc_passed = 0 OR status IN ('qc_failed','error','failed') THEN 1 ELSE 0 END), 0) as failed_today
                ")
                ->first();

            $runningNow = (int) ($agg->running_now ?? 0);
            $doneToday = (int) ($todayAgg->done_today ?? 0);
            $failedToday = (int) ($todayAgg->failed_today ?? 0);

            // 3. Single aggregate query for human review decisions in period
            $revAgg = DB::table('ai_reviews')
                ->where('reviewed_at', '>=', $since)
                ->selectRaw("
                    COALESCE(SUM(CASE WHEN decision = 'approved' THEN 1 ELSE 0 END), 0) as approved,
                    COALESCE(SUM(CASE WHEN decision = 'edited' THEN 1 ELSE 0 END), 0) as edited,
                    COALESCE(SUM(CASE WHEN decision = 'rejected' THEN 1 ELSE 0 END), 0) as rejected
                ")
                ->first();

            $approved = (int) ($revAgg->approved ?? 0);
            $edited = (int) ($revAgg->edited ?? 0);
            $rejected = (int) ($revAgg->rejected ?? 0);
            $reviewedTotal = $approved + $edited + $rejected;

            $deptStats['digital'] = [
                'ai_outputs'     => (int) ($agg->ai_outputs ?? 0),
                'running_now'    => $runningNow,
                'done_today'     => $doneToday,
                'failed_today'   => $failedToday,
                'escalated'      => (int) ($agg->escalated ?? 0),
                'qc_failed'      => (int) ($agg->qc_failed ?? 0),
                'approved'       => $approved,
                'edited'         => $edited,
                'rejected'       => $rejected,
                'approval_rate'  => $reviewedTotal > 0 ? (int) round(($approved / $reviewedTotal) * 100) : null,
                'avg_latency_ms' => (int) round((float) ($agg->avg_latency_ms ?? 0)),
                'tokens'         => (int) ($agg->total_tokens ?? 0),
            ];

            // 4. Recent 25 events + 1 bulk draft lookup (zero N+1!)
            $recentRows = AiEvent::where('department', 'digital')
                ->orderByDesc('id')
                ->limit(25)
                ->get();

            $eventIds = $recentRows->pluck('id')->all();
            $refIds = $recentRows->pluck('ref_id')->filter()->unique()->values()->all();

            $draftsByEvent = [];
            $draftsByRef = [];
            if (! empty($eventIds) || ! empty($refIds)) {
                $bulkDrafts = AiDraft::where('department', 'digital')
                    ->where(function ($q) use ($eventIds, $refIds) {
                        if (! empty($eventIds)) {
                            $q->whereIn('ai_event_id', $eventIds);
                        }
                        if (! empty($refIds)) {
                            $q->orWhereIn('source_ref', $refIds);
                        }
                    })
                    ->orderByDesc('id')
                    ->get(['id', 'ai_event_id', 'source_ref', 'payload']);

                foreach ($bulkDrafts as $d) {
                    if ($d->ai_event_id && ! isset($draftsByEvent[$d->ai_event_id])) {
                        $draftsByEvent[$d->ai_event_id] = $d;
                    }
                    if ($d->source_ref && ! isset($draftsByRef[$d->source_ref])) {
                        $draftsByRef[$d->source_ref] = $d;
                    }
                }
            }

            $builder = app(\App\Services\N8n\AiWebsiteBuilderService::class);
            $manifestMemo = [];

            foreach ($recentRows as $ev) {
                $isDone = in_array($ev->status, ['drafted', 'completed', 'approved'], true) && $ev->qc_passed !== false;
                $isAlert = $ev->qc_passed === false || in_array($ev->status, ['escalated', 'qc_failed', 'error', 'failed'], true);
                $isRunning = ! $isDone && ! $isAlert;
                $ageSeconds = $ev->created_at ? max(0, (int) $ev->created_at->diffInSeconds(now())) : 0;

                $draft = $draftsByEvent[$ev->id] ?? ($ev->ref_id ? ($draftsByRef[$ev->ref_id] ?? null) : null);
                $previewUrl = null;
                $managerUrl = null;
                if ($ev->workflow === 'digital-website-auto-builder' && $draft && is_array($draft->payload) && ! empty($draft->payload['slug'])) {
                    $wSlug = (string) $draft->payload['slug'];
                    if (! array_key_exists($wSlug, $manifestMemo)) {
                        $manifestMemo[$wSlug] = $builder->getSiteManifest($wSlug);
                    }
                    $m = $manifestMemo[$wSlug];
                    if ($m) {
                        $previewUrl = $m['preview_url'] ?? null;
                        $managerUrl = route('n8n.file-manager', ['site' => $wSlug, 'folder' => $m['folder_group'] ?? 'framework']);
                    }
                }

                $item = [
                    'id'          => $ev->id,
                    'time'        => $ev->created_at?->format('M d, H:i:s') ?? '—',
                    'department'  => $ev->department ?: 'digital',
                    'workflow'    => $ev->workflow,
                    'ref_id'      => $ev->ref_id ?: '—',
                    'status'      => $ev->status,
                    'done'        => $isDone,
                    'alert'       => $isAlert,
                    'running'     => $isRunning,
                    'progress'    => $isDone ? 100 : ($isAlert ? 78 : min(92, 25 + (int) floor($ageSeconds * 4))),
                    'age_seconds' => $ageSeconds,
                    'model'       => $ev->model ?: 'gemini-2.5-flash',
                    'latency_ms'  => (int) ($ev->latency_ms ?? 0),
                    'tokens'      => (int) ($ev->input_tokens ?? 0) + (int) ($ev->output_tokens ?? 0),
                    'preview_url' => $previewUrl,
                    'manager_url' => $managerUrl,
                    'doc_url'     => $draft ? route('n8n.drafts.doc', $draft) : null,
                ];
                $recentFormatted[] = $item;
                if ($isRunning) {
                    $activeRuns[] = $item;
                }
            }

            // 5. Lightweight daily throughput sparkline (last 7 or 14 buckets via 1 SQL query)
            $bucketCount = $days === 30 ? 14 : 7;
            $sparkSince = now()->subDays($bucketCount - 1)->startOfDay();
            $dailyRows = DB::table('ai_events')
                ->where('department', 'digital')
                ->where('created_at', '>=', $sparkSince)
                ->selectRaw("SUBSTR(created_at, 1, 10) as day_key, COUNT(*) as total, COALESCE(AVG(CASE WHEN latency_ms > 0 THEN latency_ms END), 0) as avg_ms")
                ->groupBy('day_key')
                ->get()
                ->keyBy('day_key');

            for ($i = $bucketCount - 1; $i >= 0; $i--) {
                $d = now()->subDays($i);
                $k = $d->format('Y-m-d');
                $row = $dailyRows->get($k);
                $throughputSeries[] = [
                    'label'  => $d->format('M d'),
                    'count'  => (int) ($row->total ?? 0),
                    'avg_ms' => (int) round((float) ($row->avg_ms ?? 0)),
                ];
            }
        }

        $pendingDraftsCount = AiDraft::whereIn('status', ['ai_draft', 'escalated'])
            ->when(! empty($allowedDepts), fn ($q) => $q->whereIn('department', $allowedDepts))
            ->count();

        // Fast cached website folder counts (5s TTL so polling never scans directories repeatedly)
        $websitesSummary = \Illuminate\Support\Facades\Cache::remember('im_websites_folder_summary', 5, function () {
            $base = public_path('generated-websites');
            $fw = is_dir($base . '/framework') ? count(glob($base . '/framework/*', GLOB_ONLYDIR) ?: []) : 0;
            $wp = is_dir($base . '/wordpress') ? count(glob($base . '/wordpress/*', GLOB_ONLYDIR) ?: []) : 0;
            return ['framework' => $fw, 'wordpress' => $wp, 'total' => $fw + $wp];
        });

        return [
            'ok'                 => true,
            'days'               => $days,
            'checked_at'         => now('Asia/Phnom_Penh')->format('H:i:s'),
            'server_ms'          => round((microtime(true) - $t0) * 1000, 1),
            'automation_enabled' => AiSetting::isAutomationEnabled(),
            'shift'              => app(\App\Services\N8n\ShiftScheduleService::class)->status(),
            'pending_drafts'     => $pendingDraftsCount,
            'running_now'        => $runningNow,
            'done_today'         => $doneToday,
            'failed_today'       => $failedToday,
            'dept_stats'         => $deptStats,
            'websites_summary'   => $websitesSummary,
            'throughput_series'  => $throughputSeries,
            'active_runs'        => $activeRuns,
            'recent_events'      => $recentFormatted,
        ];
    }

    /**
     * POST /n8n/autonomous/trigger — Immediately dispatch a background Antigravity (`agy` CLI) shift task
     */
    public function triggerAutonomousShift(Request $request): RedirectResponse
    {
        $action = (string) $request->input('action', 'tick');
        if ($action === 'qc-all') {
            $results = app(\App\Services\N8n\WebsiteQcAutoFixService::class)->auditAndAutoFixAll((string) ($request->user()?->id ?? '1'));
            $fixedCount = collect($results)->sum(fn ($r) => count($r['fixes_applied'] ?? []));
            $passedCount = collect($results)->where('ok', true)->count();
            return redirect()->route('n8n.monitor')
                ->with('status', "Auto-QC checked " . count($results) . " websites ({$passedCount} passed · {$fixedCount} auto-fixes applied & re-zipped).");
        }
        if (! in_array($action, ['tick', 'write-blog', 'build-website'], true)) {
            $action = 'tick';
        }
        $topic = trim((string) $request->input('topic', ''));
        $runner = base_path('scripts/kiuq-autonomous-runner.sh');

        if (! is_executable($runner)) {
            return back()->with('error', 'Autonomous runner script is missing or not executable.');
        }

        $cmd = [$runner, $action];
        if ($topic !== '') {
            $cmd[] = $topic;
        }

        $home = getenv('HOME') ?: '/Users/soporadararin';
        $proc = new \Symfony\Component\Process\Process($cmd, base_path(), [
            'HOME'           => $home,
            'PATH'           => $home . '/.local/bin:/opt/homebrew/bin:/usr/local/bin:/usr/bin:/bin',
            'TZ'             => 'Asia/Phnom_Penh',
            'KIUQ_FORCE_RUN' => '1',
        ]);
        $proc->setTimeout(20);
        $proc->run();

        $out = trim($proc->getOutput());
        $json = json_decode((string) (collect(explode("\n", $out))->last() ?: '{}'), true);
        $status = is_array($json) ? ($json['status'] ?? 'dispatched') : 'dispatched';
        $detail = is_array($json) && ! empty($json['topic']) ? (' · ' . $json['topic']) : '';

        return redirect()->route('n8n.monitor')
            ->with('status', "Autonomous shift dispatched ({$action} → {$status}{$detail}). Watching live progress below!");
    }

    /**
     * GET /n8n/notifications/live — Real-Time Alerts, AI Limit Guard & Shift Pause State
     */
    public function notificationsLive(Request $request)
    {
        $sinceId = max(0, (int) $request->query('since_id', 0));
        $notif = app(\App\Services\N8n\RealtimeNotificationService::class);
        $shift = app(\App\Services\N8n\ShiftScheduleService::class)->status();
        $data = $notif->latest(25, $sinceId);

        $pendingReviews = AiDraft::where('department', 'digital')
            ->whereIn('status', ['ai_draft', 'escalated'])
            ->count();

        return response()->json([
            'ok'              => true,
            'unread_count'    => $data['unread_count'],
            'latest_id'       => $data['latest_id'],
            'items'           => $data['items'],
            'new_items'       => $data['new_items'],
            'pending_reviews' => $pendingReviews,
            'ai_limit_paused' => (bool) ($shift['ai_limit_paused'] ?? false),
            'ai_limit_reason' => (string) ($shift['ai_limit_reason'] ?? ''),
            'manual_paused'   => (bool) ($shift['manual_paused'] ?? false),
            'paused_job'      => $shift['paused_job'] ?? null,
            'shift'           => $shift,
        ]);
    }

    /**
     * POST /n8n/notifications/read-all — Mark all real-time alerts as read
     */
    public function markNotificationsRead(Request $request)
    {
        $updated = app(\App\Services\N8n\RealtimeNotificationService::class)->markAllRead();
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'marked' => $updated]);
        }
        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * POST /n8n/autonomous/resume-limit — Clear AI Quota Limit pause and resume continuous production
     */
    public function resumeFromAiLimit(Request $request)
    {
        app(\App\Services\N8n\RealtimeNotificationService::class)->clearAiLimitPause((string) ($request->user()?->email ?? 'user'));
        AiSetting::setValue('autonomous_manual_paused', 'false', (string) ($request->user()?->email ?? 'user'));

        $runner = base_path('scripts/kiuq-autonomous-runner.sh');
        if (is_executable($runner)) {
            $proc = new \Symfony\Component\Process\Process([$runner, 'resume'], base_path(), [
                'HOME' => getenv('HOME') ?: '/Users/soporadararin',
                'PATH' => (getenv('HOME') ?: '/Users/soporadararin') . '/.local/bin:/opt/homebrew/bin:/usr/local/bin:/usr/bin:/bin',
                'TZ'   => 'Asia/Phnom_Penh',
            ]);
            $proc->setTimeout(15);
            $proc->run();
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => 'AI limit cleared and shift resumed.']);
        }
        return back()->with('success', 'AI limit cleared — continuous autonomous shift has resumed!');
    }

    /**
     * POST /n8n/autonomous/pause-toggle — Gracefully pause (SIGSTOP) or resume current shift
     */
    public function toggleShiftPause(Request $request)
    {
        $currentlyPaused = AiSetting::getValue('autonomous_manual_paused', 'false') === 'true';
        $cmdAction = $currentlyPaused ? 'resume' : 'pause';

        $runner = base_path('scripts/kiuq-autonomous-runner.sh');
        if (is_executable($runner)) {
            $proc = new \Symfony\Component\Process\Process([$runner, $cmdAction], base_path(), [
                'HOME' => getenv('HOME') ?: '/Users/soporadararin',
                'PATH' => (getenv('HOME') ?: '/Users/soporadararin') . '/.local/bin:/opt/homebrew/bin:/usr/local/bin:/usr/bin:/bin',
                'TZ'   => 'Asia/Phnom_Penh',
            ]);
            $proc->setTimeout(15);
            $proc->run();
        }

        $msg = $currentlyPaused
            ? 'Autonomous shift resumed — continuing paused work and continuous builds!'
            : 'Autonomous shift paused cleanly — in-progress work frozen and ready to continue anytime.';

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'paused' => ! $currentlyPaused, 'message' => $msg]);
        }
        return back()->with('success', $msg);
    }

    /**
     * POST /n8n/reviews/clear — Clear all pending items in the Review Queue
     */
    public function clearReviews(Request $request)
    {
        $cleared = AiDraft::where('department', 'digital')
            ->whereIn('status', ['ai_draft', 'escalated'])
            ->update([
                'status'      => 'approved',
                'needs_human' => false,
                'reviewed_at' => now(),
                'reviewed_by' => $request->user()?->id,
            ]);

        app(\App\Services\N8n\RealtimeNotificationService::class)->notify(
            'info',
            'system',
            '🧹 Review Queue Cleared',
            "Cleared {$cleared} pending review items. All generated websites & blogs remain saved in File Manager and SEO Blogs.",
            '/n8n/reviews',
            'View Queue'
        );

        return redirect()->route('n8n.reviews')
            ->with('success', "Cleared {$cleared} pending items from Review Queue.");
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
            'agyStatus'              => app(\App\Services\N8n\AgyCliService::class)->status(),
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
                    'ref_id'     => $domainInput ?: ($nicheInput ?: ($brandInput ?: 'agy-' . $stackInput . '-build')),
                    'status'     => 'running',
                    'model'      => 'antigravity-agy-cli-' . $stackInput,
                    'created_at' => now(),
                ]);

                // Spawn detached non-blocking background worker so php artisan serve never stalls
                $jobPayload = [
                    'actor_id' => $actorId,
                    'event_id' => $runningEvent->id,
                    'options'  => [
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
                    ],
                ];
                $jobFile = storage_path('app/agy-job-' . $runningEvent->id . '.json');
                \Illuminate\Support\Facades\File::ensureDirectoryExists(dirname($jobFile));
                \Illuminate\Support\Facades\File::put($jobFile, json_encode($jobPayload, JSON_UNESCAPED_SLASHES));

                $logFile = storage_path('logs/agy-build-' . $runningEvent->id . '.log');
                $phpBin = PHP_BINARY ?: '/opt/homebrew/bin/php';
                $script = base_path('scripts/run-agy-website-build.php');
                $cmd = sprintf(
                    'nohup %s %s %s > %s 2>&1 &',
                    escapeshellarg($phpBin),
                    escapeshellarg($script),
                    escapeshellarg($jobFile),
                    escapeshellarg($logFile)
                );
                @exec($cmd);

                return redirect()->route('n8n.monitor')
                    ->with('success', 'Started Antigravity (agy CLI Full-Access Auto-Run) ' . strtoupper($stackInput) . ' Website Build! Watching live progress until 100% DONE.');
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

        // Route Blog launches straight into our Standard 9-Step Editorial Blog Writer (Find Content -> Keyword Idea -> Clean Link-Free Blog)
        if ($validated['action_type'] === 'blog') {
            $blogTopic = $topic !== '' ? $topic : 'TYPHON TERROR XVII PRO Contractor Buying & Jobsite Guide';
            $classDigit = preg_replace('/[^0-9]/', '', $websiteClass) ?: '1';
            $phpBin = PHP_BINARY ?: '/opt/homebrew/bin/php';
            $scriptPath = base_path('scripts/run-agy-blog-writer.php');
            $logDir = storage_path('logs/autonomous');
            if (! is_dir($logDir)) {
                @mkdir($logDir, 0775, true);
            }
            $logFile = $logDir . '/agy-blog-' . now('Asia/Phnom_Penh')->format('Ymd-His') . '.log';
            $home = getenv('HOME') ?: '/Users/soporadararin';
            $cmd = sprintf(
                'HOME=%s PATH=%s nohup %s %s %s %s %s %s %s > %s 2>&1 &',
                escapeshellarg($home),
                escapeshellarg($home . '/.local/bin:/opt/homebrew/bin:/usr/local/bin:/usr/bin:/bin'),
                escapeshellarg($phpBin),
                escapeshellarg($scriptPath),
                escapeshellarg($blogTopic),
                escapeshellarg($website),
                escapeshellarg('pillar'),
                escapeshellarg($keyword),
                escapeshellarg($classDigit),
                escapeshellarg($logFile)
            );
            @shell_exec($cmd);

            return redirect()->route('n8n.monitor')
                ->with('status', "✍️ Launched Standard 9-Step Blog Pipeline (Find Content → Keyword Idea → Write): \"{$blogTopic}\". Watch live progress below!");
        }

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
        $fs = app(\App\Services\N8n\FileManagerService::class);
        $initialSite = trim((string) $request->query('site', ''));
        $initialFolder = trim((string) $request->query('folder', 'all'));

        return view('n8n.file-manager-hub', [
            'sites'         => $fs->listSitesTree(),
            'initialSite'   => $initialSite,
            'initialFolder' => in_array($initialFolder, ['all', 'framework', 'wordpress'], true) ? $initialFolder : 'all',
        ]);
    }

    public function fileManagerTree(): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'ok'    => true,
            'sites' => app(\App\Services\N8n\FileManagerService::class)->listSitesTree(),
        ]);
    }

    public function fileManagerMkdir(Request $request): \Illuminate\Http\JsonResponse
    {
        $v = $request->validate([
            'group'          => ['nullable', 'string', 'max:30'],
            'site_slug'      => ['nullable', 'string', 'max:140'],
            'folder_name'    => ['required', 'string', 'max:140'],
            'current_subdir' => ['nullable', 'string', 'max:240'],
        ]);
        $fs = app(\App\Services\N8n\FileManagerService::class);
        $res = $fs->createFolder(
            (string) ($v['group'] ?? 'framework'),
            $v['site_slug'] ?: null,
            (string) $v['folder_name'],
            (string) ($v['current_subdir'] ?? '')
        );
        return response()->json($res + ['sites' => $fs->listSitesTree()], $res['ok'] ? 200 : 422);
    }

    public function fileManagerCreateFile(Request $request): \Illuminate\Http\JsonResponse
    {
        $v = $request->validate([
            'site_slug'      => ['required', 'string', 'max:140'],
            'file_name'      => ['required', 'string', 'max:200'],
            'current_subdir' => ['nullable', 'string', 'max:240'],
            'content'        => ['nullable', 'string', 'max:500000'],
        ]);
        $fs = app(\App\Services\N8n\FileManagerService::class);
        $res = $fs->createFile(
            (string) $v['site_slug'],
            (string) $v['file_name'],
            (string) ($v['current_subdir'] ?? ''),
            (string) ($v['content'] ?? '')
        );
        return response()->json($res + ['sites' => $fs->listSitesTree()], $res['ok'] ? 200 : 422);
    }

    public function fileManagerRename(Request $request): \Illuminate\Http\JsonResponse
    {
        $v = $request->validate([
            'kind'      => ['required', 'in:site,subdir,file'],
            'group'     => ['nullable', 'string', 'max:30'],
            'site_slug' => ['required', 'string', 'max:140'],
            'old_path'  => ['nullable', 'string', 'max:300'],
            'new_name'  => ['required', 'string', 'max:160'],
        ]);
        $fs = app(\App\Services\N8n\FileManagerService::class);
        $res = $fs->renamePath(
            (string) $v['kind'],
            (string) ($v['group'] ?? 'framework'),
            (string) $v['site_slug'],
            (string) ($v['old_path'] ?? ''),
            (string) $v['new_name']
        );
        return response()->json($res + ['sites' => $fs->listSitesTree()], $res['ok'] ? 200 : 422);
    }

    public function fileManagerCopy(Request $request): \Illuminate\Http\JsonResponse
    {
        $v = $request->validate([
            'src_kind'     => ['required', 'in:site,subdir,file'],
            'src_group'    => ['nullable', 'string', 'max:30'],
            'src_site'     => ['required', 'string', 'max:140'],
            'src_path'     => ['nullable', 'string', 'max:300'],
            'dest_group'   => ['nullable', 'string', 'max:30'],
            'dest_site'    => ['nullable', 'string', 'max:140'],
            'dest_dir'     => ['nullable', 'string', 'max:260'],
            'is_duplicate' => ['nullable', 'boolean'],
        ]);
        $fs = app(\App\Services\N8n\FileManagerService::class);
        $res = $fs->copyPath(
            (string) $v['src_kind'],
            (string) ($v['src_group'] ?? 'framework'),
            (string) $v['src_site'],
            (string) ($v['src_path'] ?? ''),
            (string) ($v['dest_group'] ?? ($v['src_group'] ?? 'framework')),
            $v['dest_site'] ?: null,
            (string) ($v['dest_dir'] ?? ''),
            (bool) ($v['is_duplicate'] ?? false)
        );
        return response()->json($res + ['sites' => $fs->listSitesTree()], $res['ok'] ? 200 : 422);
    }

    public function fileManagerMove(Request $request): \Illuminate\Http\JsonResponse
    {
        $v = $request->validate([
            'src_kind'   => ['required', 'in:site,subdir,file'],
            'src_group'  => ['nullable', 'string', 'max:30'],
            'src_site'   => ['required', 'string', 'max:140'],
            'src_path'   => ['nullable', 'string', 'max:300'],
            'dest_group' => ['nullable', 'string', 'max:30'],
            'dest_site'  => ['nullable', 'string', 'max:140'],
            'dest_dir'   => ['nullable', 'string', 'max:260'],
        ]);
        $fs = app(\App\Services\N8n\FileManagerService::class);
        $res = $fs->movePath(
            (string) $v['src_kind'],
            (string) ($v['src_group'] ?? 'framework'),
            (string) $v['src_site'],
            (string) ($v['src_path'] ?? ''),
            (string) ($v['dest_group'] ?? ($v['src_group'] ?? 'framework')),
            $v['dest_site'] ?: null,
            (string) ($v['dest_dir'] ?? '')
        );
        return response()->json($res + ['sites' => $fs->listSitesTree()], $res['ok'] ? 200 : 422);
    }

    public function fileManagerDelete(Request $request): \Illuminate\Http\JsonResponse
    {
        $v = $request->validate([
            'kind'      => ['required', 'in:site,subdir,file'],
            'group'     => ['nullable', 'string', 'max:30'],
            'site_slug' => ['required', 'string', 'max:140'],
            'path'      => ['nullable', 'string', 'max:300'],
        ]);
        $fs = app(\App\Services\N8n\FileManagerService::class);
        $res = $fs->deletePath(
            (string) $v['kind'],
            (string) ($v['group'] ?? 'framework'),
            (string) $v['site_slug'],
            (string) ($v['path'] ?? '')
        );
        return response()->json($res + ['sites' => $fs->listSitesTree()], $res['ok'] ? 200 : 422);
    }

    public function fileManagerUpload(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'site_slug' => ['required', 'string', 'max:140'],
            'dest_dir'  => ['nullable', 'string', 'max:260'],
            'files'     => ['required', 'array'],
            'files.*'   => ['file', 'max:25600'],
        ]);
        $fs = app(\App\Services\N8n\FileManagerService::class);
        $res = $fs->uploadFiles(
            (string) $request->input('site_slug'),
            (string) $request->input('dest_dir', ''),
            (array) $request->file('files', [])
        );
        return response()->json($res + ['sites' => $fs->listSitesTree()], $res['ok'] ? 200 : 422);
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
     * GET /n8n/digital/monitor-status — Ultra-Fast ETag-cached Live JSON polling endpoint (zero N+1 queries)
     */
    public function digitalMonitorStatus(Request $request)
    {
        $t0 = microtime(true);
        $this->syncLocalN8nControlEvents($request->boolean('force'));

        // Fast O(1) ETag check: return 0-byte 304 Not Modified when nothing changed & nothing is running
        $fp = $this->computeDigitalStateFingerprint(7);
        $etag = '"' . md5('mon|' . $fp['hash']) . '"';
        if (! $request->boolean('force') && $fp['running'] === 0 && $request->header('If-None-Match') === $etag) {
            return response('', 304, [
                'ETag' => $etag,
                'Cache-Control' => 'no-cache, private',
                'X-Response-Ms' => (string) round((microtime(true) - $t0) * 1000, 1),
            ]);
        }

        $events = AiEvent::where('department', 'digital')->orderByDesc('id')->limit(25)->get();

        // Bulk-load matching drafts in 1 single query (eliminates 25 N+1 queries per poll!)
        $eventIds = $events->pluck('id')->all();
        $refIds = $events->pluck('ref_id')->filter()->unique()->values()->all();
        $draftsByEvent = [];
        $draftsByRef = [];
        if (! empty($eventIds) || ! empty($refIds)) {
            $bulkDrafts = AiDraft::where('department', 'digital')
                ->where(function ($q) use ($eventIds, $refIds) {
                    if (! empty($eventIds)) {
                        $q->whereIn('ai_event_id', $eventIds);
                    }
                    if (! empty($refIds)) {
                        $q->orWhereIn('source_ref', $refIds);
                    }
                })
                ->orderByDesc('id')
                ->get(['id', 'ai_event_id', 'source_ref', 'payload']);

            foreach ($bulkDrafts as $d) {
                if ($d->ai_event_id && ! isset($draftsByEvent[$d->ai_event_id])) {
                    $draftsByEvent[$d->ai_event_id] = $d;
                }
                if ($d->source_ref && ! isset($draftsByRef[$d->source_ref])) {
                    $draftsByRef[$d->source_ref] = $d;
                }
            }
        }

        $builder = app(\App\Services\N8n\AiWebsiteBuilderService::class);
        $manifestMemo = [];

        $runs = $events
            ->map(function (AiEvent $e) use ($draftsByEvent, $draftsByRef, $builder, &$manifestMemo) {
                $done = in_array($e->status, ['drafted', 'completed', 'approved'], true) && $e->qc_passed !== false;
                $pausedBreak = $e->status === 'paused_break';
                $failed = ! $pausedBreak && ($e->qc_passed === false || in_array($e->status, ['qc_failed', 'error', 'failed', 'escalated'], true));
                $ageSeconds = $e->created_at ? max(0, (int) $e->created_at->diffInSeconds(now())) : 0;
                $isAgy = str_contains((string) $e->model, 'agy');

                if ($done) {
                    $progress = 100;
                    $stage = 'Completed & QC Passed';
                } elseif ($pausedBreak) {
                    $progress = min(90, max(15, (int) floor(($ageSeconds / 180) * 90)));
                    $stage = '⏸ Paused for Break — Auto-Continues Next Shift';
                } elseif ($failed) {
                    $progress = 100;
                    $stage = $e->status === 'escalated' ? 'Escalated to Human' : 'QC Flag / Error';
                } elseif ($isAgy) {
                    $progress = min(99, max(1, (int) floor(($ageSeconds / 180) * 99)));
                    $stage = match (true) {
                        $ageSeconds < 6   => "Queued → Starting Antigravity agy CLI ({$ageSeconds}s)...",
                        $ageSeconds < 35  => "Scaffolding & Designing UI ({$ageSeconds}s)...",
                        $ageSeconds < 110 => "Antigravity agy CLI Writing Code ({$ageSeconds}s)...",
                        default           => "Finalizing Ecwid & QC Checks ({$ageSeconds}s)...",
                    };
                } else {
                    $progress = min(99, max(1, (int) floor(($ageSeconds / 18) * 99)));
                    $stage = $ageSeconds >= 4
                        ? "AI Generating (n8n + Gemini · {$ageSeconds}s)..."
                        : "Queued → Starting n8n ({$ageSeconds}s)...";
                }

                $draft = $draftsByEvent[$e->id] ?? ($e->ref_id ? ($draftsByRef[$e->ref_id] ?? null) : null);

                $previewUrl = null;
                $shopUrl = null;
                $downloadUrl = null;
                $managerUrl = null;
                $siteMode = null;
                if ($e->workflow === 'digital-website-auto-builder' && $draft && is_array($draft->payload) && ! empty($draft->payload['slug'])) {
                    $wSlug = (string) $draft->payload['slug'];
                    if (! array_key_exists($wSlug, $manifestMemo)) {
                        $manifestMemo[$wSlug] = $builder->getSiteManifest($wSlug);
                    }
                    $m = $manifestMemo[$wSlug];
                    if ($m) {
                        $previewUrl = $m['preview_url'] ?? null;
                        $shopUrl = $m['shop_url'] ?? null;
                        $downloadUrl = $m['download_url'] ?? route('n8n.websites.download', $wSlug);
                        $managerUrl = route('n8n.file-manager', ['site' => $wSlug, 'folder' => $m['folder_group'] ?? 'framework']);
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
                    $activeStep = $totalSteps + 1;
                    $progress = 100;
                } elseif ($failed) {
                    $activeStep = max(2, $totalSteps - 1);
                    $progress = (int) round((($activeStep - 1) / $totalSteps) * 100);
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

                $errorSummary = null;
                if ($failed) {
                    $rawIssues = is_array($e->qc_issues) ? implode(' ', array_map('strval', $e->qc_issues)) : (string) ($e->qc_issues ?? '');
                    if (preg_match('/exceeded the timeout of (\d+) seconds/i', $rawIssues, $tm)) {
                        $errorSummary = "Timed out at {$tm[1]}s (limit raised to 360s — click Retry)";
                    } elseif (trim($rawIssues) !== '') {
                        $cleanErr = trim(preg_replace('/\s+/', ' ', strip_tags($rawIssues)));
                        $errorSummary = mb_strlen($cleanErr) > 120 ? mb_substr($cleanErr, 0, 117) . '...' : $cleanErr;
                    } else {
                        $errorSummary = 'Stopped at QC / adapter step — click Retry';
                    }
                }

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
                    'error_summary' => $errorSummary,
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

        // Single aggregate query for running / done today / failed today (replaces 3 separate queries)
        $todayStart = now()->startOfDay()->toDateTimeString();
        $countsAgg = DB::table('ai_events')
            ->where('department', 'digital')
            ->selectRaw("
                COALESCE(SUM(CASE WHEN status = 'running' THEN 1 ELSE 0 END), 0) as running_count,
                COALESCE(SUM(CASE WHEN created_at >= ? AND status IN ('drafted','completed','approved') THEN 1 ELSE 0 END), 0) as done_today,
                COALESCE(SUM(CASE WHEN created_at >= ? AND (qc_passed = 0 OR status IN ('qc_failed','error','failed')) THEN 1 ELSE 0 END), 0) as failed_today
            ", [$todayStart, $todayStart])
            ->first();

        $serverMs = round((microtime(true) - $t0) * 1000, 1);

        return response()->json([
            'ok'               => true,
            'checked_at'       => now('Asia/Phnom_Penh')->format('H:i:s'),
            'server_ms'        => $serverMs,
            'running_count'    => (int) ($countsAgg->running_count ?? 0),
            'done_today'       => (int) ($countsAgg->done_today ?? 0),
            'failed_today'     => (int) ($countsAgg->failed_today ?? 0),
            'pending_drafts'   => AiDraft::where('department', 'digital')->whereIn('status', ['ai_draft', 'escalated'])->count(),
            'queued_jobs'      => 0,
            'runs'             => $runs,
        ], 200, [
            'ETag' => $etag,
            'Cache-Control' => 'no-cache, private',
            'X-Response-Ms' => (string) $serverMs,
        ]);
    }

    /**
     * Pull latest completed n8n events from local Postgres kiuq_control (throttled to at most once every 2s)
     * so any running job in the Live Process Monitor automatically flips from RUNNING -> DONE without slowing polls.
     */
    private function syncLocalN8nControlEvents(bool $force = false): void
    {
        if (app()->runningUnitTests() || ! extension_loaded('pdo_pgsql')) {
            return;
        }
        if (! $force && \Illuminate\Support\Facades\Cache::has('n8n_pg_sync_cooldown')) {
            return;
        }
        \Illuminate\Support\Facades\Cache::put('n8n_pg_sync_cooldown', 1, now()->addSeconds(2));

        $envPath = base_path('All_update/kiuq-n8n/.env.local');
        if (! is_file($envPath)) {
            return;
        }

        try {
            $creds = \Illuminate\Support\Facades\Cache::remember('n8n_pg_local_creds', 60, function () use ($envPath) {
                $env = [];
                foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
                    if (str_starts_with(trim($line), '#') || ! str_contains($line, '=')) {
                        continue;
                    }
                    [$k, $v] = explode('=', $line, 2);
                    $env[trim($k)] = trim($v, " \t\n\r\0\x0B\"'");
                }
                return ['user' => $env['DB_USER'] ?? '', 'pass' => $env['DB_PASSWORD'] ?? ''];
            });
            $user = $creds['user'] ?? '';
            $pass = $creds['pass'] ?? '';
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
        $raw = (string) ($draft->final_content ?: $draft->draft_content ?: '');
        $blogMeta = json_decode($raw, true);
        if (! is_array($blogMeta)) {
            $blogMeta = [];
        }

        return view('n8n.draft-doc', [
            'draft'           => $draft,
            'docTitle'        => $docTitle,
            'metaDescription' => $metaDescription,
            'renderedHtml'    => $renderedHtml,
            'blogMeta'        => $blogMeta,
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
     * 4. n8n -> Users, Login Security & Access Roles (Create Users, Password Reset, Lockout Control, RBAC)
     */
    public function access(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', 'all'));

        $usersQuery = User::orderByDesc('is_active')->orderBy('name');
        if ($statusFilter === 'active') {
            $usersQuery->where('is_active', true);
        } elseif ($statusFilter === 'suspended') {
            $usersQuery->where('is_active', false);
        }
        if ($search !== '') {
            $usersQuery->where(function ($uq) use ($search) {
                $uq->where('name', 'like', '%' . $search . '%')
                   ->orWhere('email', 'like', '%' . $search . '%')
                   ->orWhere('username', 'like', '%' . $search . '%');
            });
        }

        $users = $usersQuery->paginate(25, [
            'id', 'name', 'username', 'email', 'is_active', 'last_login_at', 'last_login_ip', 'failed_login_count', 'locked_until', 'created_at',
        ])->withQueryString();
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

        $securitySummary = [
            'total_users'     => User::count(),
            'active_users'    => User::where('is_active', true)->count(),
            'suspended_users' => User::where('is_active', false)->count(),
            'locked_users'    => User::whereNotNull('locked_until')->where('locked_until', '>', now())->count(),
            'recent_auth'     => AiAuditLog::where('action', 'like', 'auth.%')->orWhere('action', 'like', 'user.%')->orderByDesc('id')->limit(10)->get(),
        ];

        return view('n8n.access', [
            'users'             => $users,
            'allUsersForSelect' => $allUsersForSelect,
            'search'            => $search,
            'statusFilter'      => $statusFilter,
            'roles'             => $roles,
            'assignments'       => $assignments,
            'staffByUser'       => $staffByUser,
            'securitySummary'   => $securitySummary,
            'userPerms'         => $this->perms->permissionsFor($request->user()),
        ]);
    }

    /**
     * POST /n8n/access/users — Create a new workspace user with bcrypt password, squad mapping & role
     */
    public function createUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:120'],
            'email'      => ['required', 'email', 'max:180', 'unique:users,email'],
            'username'   => ['nullable', 'string', 'max:60', 'alpha_dash'],
            'password'   => ['required', 'string', 'min:8', 'max:100'],
            'department' => ['required', 'in:digital,admin,exec'],
            'team'       => ['nullable', 'string', 'max:80'],
            'role_id'    => ['nullable', 'integer', 'exists:ai_roles,id'],
        ]);

        $actor = $request->user();
        $username = trim((string) ($validated['username'] ?? ''));
        if ($username === '') {
            $username = Str::slug(Str::before($validated['email'], '@'), '_') . '_' . random_int(10, 99);
        }

        $newUser = DB::transaction(function () use ($validated, $username, $actor) {
            $u = User::create([
                'name'       => trim($validated['name']),
                'email'      => strtolower(trim($validated['email'])),
                'username'   => $username,
                'password'   => \Illuminate\Support\Facades\Hash::make($validated['password']),
                'is_active'  => true,
                'team'       => $validated['team'] ?: null,
            ]);

            DB::table('ai_staff')->updateOrInsert(
                ['user_id' => (string) $u->id],
                [
                    'display_name' => $u->name,
                    'department'   => $validated['department'],
                    'team'         => $validated['team'] ?: null,
                ]
            );

            if (! empty($validated['role_id'])) {
                DB::table('ai_user_roles')->updateOrInsert(
                    ['user_id' => (string) $u->id, 'role_id' => (int) $validated['role_id']],
                    ['granted_by' => (string) $actor->id, 'granted_at' => now(), 'expires_at' => null]
                );
            }

            AiAuditLog::record(
                (string) $actor->id,
                'user.created',
                'user',
                (string) $u->id,
                ['email' => $u->email, 'department' => $validated['department'], 'team' => $validated['team'] ?: null, 'role_id' => $validated['role_id'] ?? null],
                implode(',', $this->perms->rolesFor($actor))
            );

            return $u;
        });

        return back()->with('success', "Created user {$newUser->name} ({$newUser->email}). They can now log in at /login.");
    }

    /**
     * POST /n8n/access/users/{user}/toggle — Activate or Suspend a user account (prevents self-suspend)
     */
    public function toggleUserStatus(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        if ((int) $user->id === (int) $actor->id) {
            return back()->with('error', 'You cannot suspend your own currently signed-in admin account.');
        }

        $next = ! (bool) $user->is_active;
        $updates = ['is_active' => $next];
        if ($next) {
            $updates['failed_login_count'] = 0;
            $updates['locked_until'] = null;
        }
        $user->forceFill($updates)->save();

        AiAuditLog::record(
            (string) $actor->id,
            $next ? 'user.activated' : 'user.suspended',
            'user',
            (string) $user->id,
            ['email' => $user->email, 'is_active' => $next],
            implode(',', $this->perms->rolesFor($actor))
        );

        return back()->with('success', $next ? "Activated account for {$user->name}." : "Suspended account for {$user->name} (login blocked immediately).");
    }

    /**
     * POST /n8n/access/users/{user}/reset-password — Admin password reset + unlock
     */
    public function resetUserPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'new_password' => ['required', 'string', 'min:8', 'max:100'],
        ]);

        $actor = $request->user();
        $user->forceFill([
            'password'           => \Illuminate\Support\Facades\Hash::make($validated['new_password']),
            'failed_login_count' => 0,
            'locked_until'       => null,
        ])->save();

        AiAuditLog::record(
            (string) $actor->id,
            'user.password_reset',
            'user',
            (string) $user->id,
            ['email' => $user->email],
            implode(',', $this->perms->rolesFor($actor))
        );

        return back()->with('success', "Password reset & login lock cleared for {$user->name} ({$user->email}).");
    }

    /**
     * POST /n8n/access/users/{user}/unlock — Clear failed login lockout immediately
     */
    public function unlockUser(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        $user->forceFill(['failed_login_count' => 0, 'locked_until' => null])->save();
        \Illuminate\Support\Facades\RateLimiter::clear('login:' . sha1(strtolower($user->email) . '|' . $request->ip()));

        AiAuditLog::record(
            (string) $actor->id,
            'user.unlocked',
            'user',
            (string) $user->id,
            ['email' => $user->email],
            implode(',', $this->perms->rolesFor($actor))
        );

        return back()->with('success', "Unlocked login for {$user->name}.");
    }

    /**
     * POST /n8n/access/invalidate-sessions — Rotate remember token & terminate other active sessions
     */
    public function invalidateOtherSessions(Request $request): RedirectResponse
    {
        $actor = $request->user();
        $currentSessionId = $request->session()->getId();

        $actor->forceFill(['remember_token' => \Illuminate\Support\Str::random(60)])->save();
        if (\Illuminate\Support\Facades\Schema::hasTable('sessions')) {
            DB::table('sessions')
                ->where('user_id', $actor->id)
                ->where('id', '!=', $currentSessionId)
                ->delete();
        }
        $request->session()->regenerate();

        AiAuditLog::record(
            (string) $actor->id,
            'auth.sessions_invalidated',
            'user',
            (string) $actor->id,
            ['ip' => $request->ip()],
            implode(',', $this->perms->rolesFor($actor))
        );

        app(\App\Services\N8n\RealtimeNotificationService::class)->notify(
            'success',
            'security',
            '🔒 Other Sessions Signed Out',
            "Rotated security token and invalidated all other sessions for {$actor->email}.",
            '/n8n/access',
            'Security Panel'
        );

        return back()->with('success', 'All other active sessions and remember tokens have been invalidated.');
    }

    /**
     * GET /n8n/blogs — Dedicated SEO Blogs & Google Docs Production Studio
     */
    public function blogsHub(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $query = AiDraft::where('department', 'digital')
            ->where(function ($q) {
                $q->where('platform', 'blog')->orWhere('draft_type', 'blog');
            })
            ->orderByDesc('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', '%' . $search . '%')
                  ->orWhere('source_ref', 'like', '%' . $search . '%')
                  ->orWhere('draft_content', 'like', '%' . $search . '%');
            });
        }

        $blogs = $query->paginate(15)->withQueryString();
        $stats = [
            'total'    => AiDraft::where('department', 'digital')->where(fn ($q) => $q->where('platform', 'blog')->orWhere('draft_type', 'blog'))->count(),
            'pending'  => AiDraft::where('department', 'digital')->where(fn ($q) => $q->where('platform', 'blog')->orWhere('draft_type', 'blog'))->whereIn('status', ['ai_draft', 'escalated'])->count(),
            'approved' => AiDraft::where('department', 'digital')->where(fn ($q) => $q->where('platform', 'blog')->orWhere('draft_type', 'blog'))->whereIn('status', ['approved', 'edited_approved'])->count(),
        ];

        return view('n8n.blogs-hub', [
            'blogs'             => $blogs,
            'stats'             => $stats,
            'search'            => $search,
            'automationEnabled' => AiSetting::isAutomationEnabled(),
        ]);
    }

    /**
     * GET /n8n/social — Dedicated 7-Channel Social Media Hub (19:00 Asia/Phnom_Penh + Connection Guide & Config)
     */
    public function socialHub(Request $request): View
    {
        $channelsMeta = [
            'facebook'  => ['label' => 'Facebook Page',   'icon' => '📘', 'api_type' => 'Meta Graph API (Page Token)',    'format' => 'Carousel / Photo + CTA Link', 'env' => 'IM_FB_PAGE_ID + Meta OAuth'],
            'instagram' => ['label' => 'Instagram',       'icon' => '📸', 'api_type' => 'Meta Graph API (IG Business)',   'format' => '4:5 Carousel / 9:16 Reel',    'env' => 'IM_IG_USER_ID + Meta OAuth'],
            'x'         => ['label' => 'X (Twitter)',     'icon' => '𝕏',  'api_type' => 'X API v2 / Scheduler Webhook',   'format' => 'Short Spec Thread + Photo',   'env' => 'X_OAUTH2_TOKEN or Buffer'],
            'pinterest' => ['label' => 'Pinterest',       'icon' => '📌', 'api_type' => 'Pinterest API v5 (Board Pin)',   'format' => '2:3 Vertical Spec Pin',       'env' => 'PINTEREST_TOKEN + BOARD_ID'],
            'youtube'   => ['label' => 'YouTube Shorts',  'icon' => '▶️', 'api_type' => 'YouTube Data API v3',            'format' => '15-45s Jobsite Short + Desc', 'env' => 'GOOGLE_YOUTUBE_OAUTH2'],
            'tiktok'    => ['label' => 'TikTok',          'icon' => '🎵', 'api_type' => 'TikTok Content Posting API',     'format' => '15-30s Walkaround Clip',      'env' => 'TIKTOK_ACCESS_TOKEN (or Ready Pack)'],
            'tumblr'    => ['label' => 'Tumblr',          'icon' => '📝', 'api_type' => 'Tumblr API v2 / Ready Pack',     'format' => 'Photo + Spec Summary + Tags', 'env' => 'TUMBLR_OAUTH (or Ready Pack)'],
        ];

        $savedEnabled = json_decode((string) (AiSetting::getValue('im_social_api_channels') ?: '["facebook","instagram","pinterest"]'), true);
        if (! is_array($savedEnabled)) {
            $savedEnabled = ['facebook', 'instagram', 'pinterest'];
        }

        $socialConfig = [
            'api_channels'     => $savedEnabled,
            'publish_time'     => AiSetting::getValue('im_social_publish_time', '19:00') ?: '19:00',
            'timezone'         => 'Asia/Phnom_Penh',
            'ready_pack_dest'  => AiSetting::getValue('im_social_ready_dest', 'telegram_slack') ?: 'telegram_slack',
            'telegram_chat_id' => AiSetting::getValue('im_telegram_chat_id', ''),
            'slack_channel'    => AiSetting::getValue('im_slack_channel', '#impossible-machinery-social'),
            'drive_folder_url' => AiSetting::getValue('im_drive_media_folder', ''),
        ];

        $posts = AiDraft::where('department', 'digital')
            ->where(function ($q) {
                $q->where('platform', 'social')->orWhere('draft_type', 'social');
            })
            ->orderByDesc('id')
            ->paginate(12);

        return view('n8n.social-hub', [
            'channelsMeta'      => $channelsMeta,
            'socialConfig'      => $socialConfig,
            'posts'             => $posts,
            'automationEnabled' => AiSetting::isAutomationEnabled(),
        ]);
    }

    /**
     * POST /n8n/social/channels — Save Modular 7-Channel API vs Ready-to-Post Routing & 19:00 ICT Settings
     */
    public function saveSocialChannelSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'api_channels'     => ['nullable', 'array'],
            'api_channels.*'   => ['in:facebook,instagram,x,pinterest,youtube,tiktok,tumblr'],
            'publish_time'     => ['required', 'regex:/^\d{2}:\d{2}$/'],
            'ready_pack_dest'  => ['required', 'in:telegram_slack,telegram,slack'],
            'telegram_chat_id' => ['nullable', 'string', 'max:120'],
            'slack_channel'    => ['nullable', 'string', 'max:120'],
            'drive_folder_url' => ['nullable', 'string', 'max:300'],
        ]);

        $actorId = (string) $request->user()->id;
        $channels = array_values(array_unique($validated['api_channels'] ?? []));

        AiSetting::setValue('im_social_api_channels', json_encode($channels), $actorId);
        AiSetting::setValue('im_social_publish_time', $validated['publish_time'], $actorId);
        AiSetting::setValue('im_social_ready_dest', $validated['ready_pack_dest'], $actorId);
        AiSetting::setValue('im_telegram_chat_id', trim((string) ($validated['telegram_chat_id'] ?? '')), $actorId);
        AiSetting::setValue('im_slack_channel', trim((string) ($validated['slack_channel'] ?? '#impossible-machinery-social')), $actorId);
        AiSetting::setValue('im_drive_media_folder', trim((string) ($validated['drive_folder_url'] ?? '')), $actorId);

        AiAuditLog::record(
            $actorId,
            'social.channels.updated',
            'ai_settings',
            'im_social_hub',
            ['api_channels' => $channels, 'publish_time' => $validated['publish_time'], 'timezone' => 'Asia/Phnom_Penh'],
            implode(',', $this->perms->rolesFor($request->user()))
        );

        return back()->with('success', 'Saved 7-Channel Social Hub routing (' . count($channels) . ' API Auto-Post · ' . (7 - count($channels)) . ' Ready-to-Post Pack · ' . $validated['publish_time'] . ' Asia/Phnom_Penh).');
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
            'agy_full_access'       => ['nullable', 'boolean'],
            'agy_effort'            => ['nullable', 'in:low,medium,high'],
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
        AiSetting::setValue('agy_full_access', $request->boolean('agy_full_access') ? 'true' : 'false', (string) $actor->id);
        if (! empty($validated['agy_effort'])) {
            AiSetting::setValue('agy_effort', $validated['agy_effort'], (string) $actor->id);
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
