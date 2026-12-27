@extends('layouts.app')
@section('title', 'n8n — Live Progress Monitor')
@section('page_title', 'Live Progress Monitor')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-5"
     x-data="{
        runs: [],
        filter: 'all',
        runningCount: 0,
        doneToday: 0,
        failedToday: 0,
        queuedJobs: 0,
        pendingDrafts: 0,
        checkedAt: '--:--:--',
        tickOffset: 0,
        expandedId: null,
        loading: false,
        launching: false,
        autoRefresh: true,
        async fetchStatus() {
            this.loading = true;
            try {
                const res = await fetch('{{ route('n8n.digital.monitor-status') }}?scope=digital', { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();
                if (data.ok) {
                    this.runs = data.runs || [];
                    this.runningCount = data.running_count ?? 0;
                    this.doneToday = data.done_today ?? 0;
                    this.failedToday = data.failed_today ?? 0;
                    this.queuedJobs = data.queued_jobs ?? 0;
                    this.pendingDrafts = data.pending_drafts ?? 0;
                    this.checkedAt = data.checked_at || this.checkedAt;
                    this.tickOffset = 0;
                }
            } catch (e) {}
            this.loading = false;
        },
        filteredRuns() {
            if (this.filter === 'running') return this.runs.filter(r => r.running);
            if (this.filter === 'done') return this.runs.filter(r => r.done);
            if (this.filter === 'failed') return this.runs.filter(r => r.failed);
            return this.runs;
        },
        liveSeconds(run) {
            if (!run.running) return run.latency_ms ? (run.latency_ms / 1000).toFixed(1) + 's' : 'done';
            return ((run.age_seconds || 0) + this.tickOffset) + 's';
        },
        init() {
            this.fetchStatus();
            setInterval(() => { if (this.autoRefresh) this.fetchStatus(); }, 3000);
            setInterval(() => { if (this.runningCount > 0) this.tickOffset++; }, 1000);
        }
     }">
    @include('n8n.partials.nav')

    <!-- 1. Animated Live Pipeline Flow Banner -->
    <div class="n8n-card p-5 mb-5 im-card-enter" style="background:linear-gradient(135deg,#0f172a 0%,#1e1b4b 55%,#1f2937 100%);color:#fff;border-color:rgba(255,255,255,0.08);">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
            <div class="flex items-center gap-3">
                <span :class="runningCount > 0 ? 'im-radar-amber' : 'im-radar-green'"
                      :style="runningCount > 0 ? 'background:#f59e0b;' : 'background:#10b981;'"
                      style="width:12px;height:12px;border-radius:999px;display:inline-block;flex-shrink:0;"></span>
                <div>
                    <div class="text-sm font-extrabold tracking-tight flex items-center gap-2">
                        <span x-text="runningCount > 0 ? (runningCount + ' Automation Pipeline Running Live') : 'All Automation Engines Standing By'"></span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold" style="background:rgba(255,255,255,0.12);color:#e2e8f0;">Asia/Phnom_Penh · 19:00</span>
                    </div>
                    <div class="text-xs text-slate-300 mt-0.5">Real-time 4-stage telemetry · Auto-polling every 3s · Last sync <span class="font-mono text-emerald-300" x-text="checkedAt"></span></div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" @click="autoRefresh = !autoRefresh" style="background:rgba(255,255,255,0.1);color:#fff;border:1px solid rgba(255,255,255,0.2);" class="px-3 py-1.5 rounded-xl text-xs font-bold cursor-pointer">
                    <span x-text="autoRefresh ? '⏸ Pause Live Feed' : '▶ Resume Live Feed'"></span>
                </button>
                <button type="button" @click="fetchStatus()" style="background:rgba(255,255,255,0.14);color:#fff;border:1px solid rgba(255,255,255,0.2);" class="px-3 py-1.5 rounded-xl text-xs font-bold cursor-pointer">
                    <span x-text="loading ? '↻ Syncing...' : '↻ Sync Now'"></span>
                </button>
            </div>
        </div>

        <!-- Animated 4-Node Pipeline Topology -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 relative">
            @foreach([
                ['num' => '01', 'title' => 'Trigger & Queue', 'sub' => 'Webhook / 19:00 ICT Cron', 'color' => '#38bdf8'],
                ['num' => '02', 'title' => 'AI Engine (Gemini / n8n)', 'sub' => 'Fast Copy, Blogs & Sites', 'color' => '#a78bfa'],
                ['num' => '03', 'title' => 'QC & Safety Gate', 'sub' => 'Schema, Clean-URL & Escaping', 'color' => '#fbbf24'],
                ['num' => '04', 'title' => 'Ready for Review', 'sub' => 'Preview, Docs, Store & ZIP', 'color' => '#34d399'],
            ] as $idx => $stage)
                <div style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);" class="rounded-xl p-3 flex items-center gap-3">
                    <div style="width:32px;height:32px;border-radius:10px;background:{{ $stage['color'] }}22;border:1px solid {{ $stage['color'] }}66;color:{{ $stage['color'] }};display:flex;align-items:center;justify-content:center;font-weight:900;font-size:11px;flex-shrink:0;">
                        {{ $stage['num'] }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs font-bold text-white truncate">{{ $stage['title'] }}</div>
                        <div class="text-[10px] text-slate-300 truncate">{{ $stage['sub'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 2. Real-Time KPI Bar -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mb-5">
        <div class="n8n-kpi-tile im-card-enter" style="background:#fffbeb;border-color:#fde68a;">
            <div class="text-[11px] font-bold flex items-center gap-1.5" style="color:#b45309;">
                <span :class="runningCount > 0 ? 'im-radar-amber' : ''" style="width:7px;height:7px;border-radius:999px;background:#f59e0b;display:inline-block;"></span>
                Running Now
            </div>
            <div class="text-2xl font-black mt-0.5" style="color:#92400e;" x-text="runningCount">0</div>
            <div class="text-[10px] font-semibold" style="color:#b45309;">Queued: <span x-text="queuedJobs">0</span></div>
        </div>
        <div class="n8n-kpi-tile im-card-enter" style="background:#ecfdf5;border-color:#a7f3d0;">
            <div class="text-[11px] font-bold" style="color:#047857;">✓ Completed Today</div>
            <div class="text-2xl font-black mt-0.5" style="color:#065f46;" x-text="doneToday">0</div>
            <div class="text-[10px] font-semibold" style="color:#059669;">Passed QC</div>
        </div>
        <div class="n8n-kpi-tile im-card-enter" style="background:#fff1f2;border-color:#fecdd3;">
            <div class="text-[11px] font-bold" style="color:#be123c;">✕ Failed / QC Flags</div>
            <div class="text-2xl font-black mt-0.5" style="color:#9f1239;" x-text="failedToday">0</div>
            <div class="text-[10px] font-semibold" style="color:#be123c;">Needs Review</div>
        </div>
        <div class="n8n-kpi-tile im-card-enter">
            <div class="text-[11px] font-bold text-slate-500">Pending Human Review</div>
            <div class="text-2xl font-black text-slate-900 dark:text-white mt-0.5" x-text="pendingDrafts">0</div>
            <div class="text-[10px] text-indigo-600 font-semibold"><a href="{{ route('n8n.digital', ['tab' => 'queue']) }}" style="text-decoration:none;color:inherit;">Open Review Queue →</a></div>
        </div>
        <div class="n8n-kpi-tile im-card-enter">
            <div class="text-[11px] font-bold text-slate-500">Website Factory</div>
            <div class="text-lg font-black text-indigo-600 mt-1">⚡ &lt;30s Fast AI</div>
            <div class="text-[10px] font-mono text-slate-400">19:00 ICT · Last: {{ $websiteFactoryLastDate ?: 'Ready' }}</div>
        </div>
    </div>

    <!-- 3. Quick 1-Click Live Launch Bar -->
    <div class="n8n-card p-4 mb-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <span style="background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;" class="px-2.5 py-1 rounded-full font-bold">
                🌐 Daily Site Factory: 19:00 ICT
            </span>
            <span style="background:{{ !empty($contentSchedule['enabled']) ? '#ecfdf5' : '#f1f5f9' }};color:{{ !empty($contentSchedule['enabled']) ? '#047857' : '#475569' }};border:1px solid {{ !empty($contentSchedule['enabled']) ? '#a7f3d0' : '#cbd5e1' }};" class="px-2.5 py-1 rounded-full font-bold">
                📅 Auto-Content: {{ !empty($contentSchedule['enabled']) ? implode(', ', $contentSchedule['days']) . ' @ ' . $contentSchedule['time'] : 'OFF' }}
            </span>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline" @submit="launching = true">
                @csrf
                <input type="hidden" name="action_type" value="website_build">
                <input type="hidden" name="site_mode" value="ecommerce">
                <input type="hidden" name="build_engine" value="gemini_fast">
                <button type="submit" class="n8n-btn-primary text-xs">⚡ Fast Full E-Commerce Site</button>
            </form>
            <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline" @submit="launching = true">
                @csrf
                <input type="hidden" name="action_type" value="website_build">
                <input type="hidden" name="site_mode" value="landing">
                <input type="hidden" name="build_engine" value="gemini_fast">
                <button type="submit" class="n8n-btn-secondary text-xs">⚡ Fast 1-Page Landing</button>
            </form>
            <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline" @submit="launching = true">
                @csrf
                <input type="hidden" name="action_type" value="blog">
                <input type="hidden" name="website_class" value="{{ $contentSchedule['class'] ?? 'Class 1' }}">
                <input type="hidden" name="topic" value="What Contractors Should Know Before Buying a Stone Crusher ({{ now()->format('M d H:i') }})">
                <input type="hidden" name="website" value="impossiblemachinery.com">
                <button type="submit" class="n8n-btn-secondary text-xs">▶ SEO Blog</button>
            </form>
            <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline" @submit="launching = true">
                @csrf
                <input type="hidden" name="action_type" value="smm">
                <input type="hidden" name="topic" value="7-Platform Heavy Equipment Promo {{ now()->format('M d H:i') }}">
                <input type="hidden" name="model" value="IM-SC400 Stone Crusher">
                <button type="submit" class="n8n-btn-secondary text-xs">▶ 7-Platform SMM</button>
            </form>
            <a href="{{ $n8nStudioUrl }}/home/executions" target="_blank" rel="noopener" class="n8n-btn-secondary text-xs" style="text-decoration:none;">
                n8n Executions ↗
            </a>
        </div>
    </div>

    <!-- Animated Launch Banner when user clicks a quick-run button -->
    <div x-show="launching" x-cloak class="mb-4 px-4 py-3 rounded-xl flex items-center gap-3 text-xs font-bold im-card-enter" style="background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;">
        <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" stroke-opacity="0.25"/><path d="M12 2a10 10 0 0 1 10 10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
        <span>Launching AI automation job — generating with Gemini AI &amp; running QC checks...</span>
    </div>

    <!-- 4. Animated Process Run List -->
    <div class="n8n-card overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-sm font-extrabold text-slate-900 dark:text-white mr-2">Live Automation Progress Tracker</h2>
                <div class="n8n-seg-bar">
                    <button type="button" @click="filter = 'all'" :class="filter === 'all' ? 'is-active' : ''" class="n8n-seg-btn">All (<span x-text="runs.length"></span>)</button>
                    <button type="button" @click="filter = 'running'" :class="filter === 'running' ? 'is-active' : ''" class="n8n-seg-btn">⏳ Running (<span x-text="runningCount"></span>)</button>
                    <button type="button" @click="filter = 'done'" :class="filter === 'done' ? 'is-active' : ''" class="n8n-seg-btn">✓ Done</button>
                    <button type="button" @click="filter = 'failed'" :class="filter === 'failed' ? 'is-active' : ''" class="n8n-seg-btn">✕ Failed / QC</button>
                </div>
            </div>
            <span class="text-[11px] font-semibold text-slate-400">Click any run to inspect model, timing &amp; links</span>
        </div>

        <div class="divide-y divide-slate-100 dark:divide-slate-800">
            <template x-for="run in filteredRuns()" :key="run.id">
                <div class="p-4 sm:px-5 hover:bg-slate-50/70 dark:hover:bg-slate-900/40 transition cursor-pointer" @click="expandedId = (expandedId === run.id ? null : run.id)">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span x-show="run.done" style="background:#d1fae5;color:#047857;" class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase">✓ DONE</span>
                            <span x-show="run.running" style="background:#fef3c7;color:#b45309;" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase">
                                <span class="im-radar-amber" style="width:6px;height:6px;border-radius:999px;background:#d97706;display:inline-block;"></span>
                                RUNNING
                            </span>
                            <span x-show="run.failed" style="background:#ffe4e6;color:#be123c;" class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase">✕ FAILED / QC</span>

                            <span x-show="run.site_mode" style="background:#ede9fe;color:#6d28d9;" class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase" x-text="run.site_mode === 'landing' ? 'Landing Page' : 'Full E-Commerce'"></span>
                            <span class="text-xs font-extrabold text-slate-900 dark:text-white" x-text="run.workflow"></span>
                            <span class="text-xs font-mono text-slate-500" x-text="run.ref_id"></span>
                        </div>
                        <div class="flex items-center gap-3 text-[11px] font-mono text-slate-500">
                            <span x-text="run.time"></span>
                            <span class="font-bold text-slate-700 dark:text-slate-200" x-text="liveSeconds(run)"></span>
                            <span x-show="run.tokens > 0" x-text="Number(run.tokens).toLocaleString() + ' tok'"></span>
                        </div>
                    </div>

                    <!-- 4-Step Visual Stepper + Animated Shimmer Progress Bar -->
                    <div class="grid grid-cols-4 gap-1.5 mb-2 text-[10px] font-bold">
                        <template x-for="(label, idx) in ['1. Triggered', '2. AI Generating', '3. QC Check', '4. Ready']" :key="idx">
                            <div class="flex items-center gap-1.5 px-2 py-1 rounded-lg transition-all"
                                 :style="(run.step_index || 1) > (idx + 1) || run.done
                                    ? 'background:#ecfdf5;color:#047857;'
                                    : ((run.step_index || 1) === (idx + 1) && run.running
                                        ? 'background:#fef3c7;color:#b45309;border:1px solid #fcd34d;'
                                        : 'background:#f8fafc;color:#94a3b8;')">
                                <span x-text="(run.step_index || 1) > (idx + 1) || run.done ? '✓' : ((run.step_index || 1) === (idx + 1) && run.running ? '●' : '○')"></span>
                                <span class="truncate" x-text="label"></span>
                            </div>
                        </template>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex-1 h-2.5 rounded-full overflow-hidden" style="background:#e2e8f0;">
                            <div class="h-full rounded-full transition-all duration-500"
                                 :class="run.running ? 'im-bar-shimmer' : ''"
                                 :style="'width:' + run.progress + '%;background-color:' + (run.done ? '#10b981' : (run.failed ? '#e11d48' : '#f59e0b'))"></div>
                        </div>
                        <span class="text-[11px] font-black w-10 text-right"
                              :style="'color:' + (run.done ? '#047857' : (run.failed ? '#be123c' : '#b45309'))"
                              x-text="run.progress + '%'"></span>
                        <span class="text-[11px] font-semibold text-slate-600 dark:text-slate-300 min-w-[180px] text-right truncate" x-text="run.stage"></span>
                    </div>

                    <!-- Expandable Run Metadata -->
                    <div x-show="expandedId === run.id" x-cloak class="mt-3 pt-2.5 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500">
                        <div>Engine/Model: <strong class="font-mono text-slate-700 dark:text-slate-200" x-text="run.model || 'gemini-2.5-flash'"></strong> · Status: <strong x-text="run.status"></strong></div>
                        <div>Run ID: <strong class="font-mono" x-text="'#' + run.id"></strong></div>
                    </div>

                    <!-- Direct Action Links -->
                    <div x-show="run.done || run.failed" class="mt-2.5 flex flex-wrap items-center gap-2" @click.stop>
                        <a x-show="run.preview_url" :href="run.preview_url" target="_blank" rel="noopener"
                           style="background:#059669;color:#ffffff;text-decoration:none;"
                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold">
                            🌐 Live Preview ↗
                        </a>
                        <a x-show="run.shop_url && run.site_mode === 'ecommerce'" :href="run.shop_url" target="_blank" rel="noopener"
                           style="background:#2563eb;color:#ffffff;text-decoration:none;"
                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold">
                            🛒 Shop Store Page ↗
                        </a>
                        <a x-show="run.download_url" :href="run.download_url"
                           style="background:#f5f3ff;color:#6d28d9;border:1px solid #ddd6fe;text-decoration:none;"
                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold">
                            ⬇ Download .zip
                        </a>
                        <a x-show="run.doc_url" :href="run.doc_url" target="_blank" rel="noopener"
                           style="background:#0f172a;color:#ffffff;text-decoration:none;"
                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold">
                            📄 View Document ↗
                        </a>
                        <a x-show="run.docx_url" :href="run.docx_url"
                           style="background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;text-decoration:none;"
                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold">
                            ⬇ .docx
                        </a>
                        <a x-show="run.result_url" :href="run.result_url"
                           style="background:#f8fafc;color:#334155;border:1px solid #cbd5e1;text-decoration:none;"
                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold">
                            Review Queue →
                        </a>
                    </div>
                </div>
            </template>

            <div x-show="filteredRuns().length === 0" class="p-10 text-center text-sm text-slate-400">
                No automation runs in this view yet. Click <strong>⚡ Fast Full E-Commerce Site</strong> or <strong>▶ SEO Blog</strong> above to watch the animated pipeline live.
            </div>
        </div>
    </div>
</div>
@endsection
