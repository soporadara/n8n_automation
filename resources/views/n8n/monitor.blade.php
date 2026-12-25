@extends('layouts.app')
@section('title', 'n8n — Live Progress Monitor')
@section('page_title', 'Live Progress Monitor')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-5"
     x-data="{
        runs: [],
        filter: 'all',
        scope: 'digital',
        runningCount: 0,
        doneToday: 0,
        failedToday: 0,
        queuedJobs: 0,
        pendingDrafts: 0,
        checkedAt: '--:--:--',
        loading: false,
        autoRefresh: true,
        async fetchStatus() {
            this.loading = true;
            try {
                const res = await fetch('{{ route('n8n.digital.monitor-status') }}?scope=' + this.scope, { headers: { 'Accept': 'application/json' } });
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
        init() {
            this.fetchStatus();
            setInterval(() => { if (this.autoRefresh) this.fetchStatus(); }, 3000);
        }
     }">
    @include('n8n.partials.nav')

    <!-- 1. Live Real-Time KPI Bar -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mb-5">
        <div class="n8n-kpi-tile" style="background:#fffbeb;border-color:#fde68a;">
            <div class="text-[11px] font-bold" style="color:#b45309;">⏳ Running Now</div>
            <div class="text-2xl font-black mt-0.5" style="color:#92400e;" x-text="runningCount">0</div>
            <div class="text-[10px] font-semibold" style="color:#b45309;">Queued: <span x-text="queuedJobs">0</span></div>
        </div>
        <div class="n8n-kpi-tile" style="background:#ecfdf5;border-color:#a7f3d0;">
            <div class="text-[11px] font-bold" style="color:#047857;">✓ Completed Today</div>
            <div class="text-2xl font-black mt-0.5" style="color:#065f46;" x-text="doneToday">0</div>
            <div class="text-[10px] font-semibold" style="color:#059669;">Passed QC</div>
        </div>
        <div class="n8n-kpi-tile" style="background:#fff1f2;border-color:#fecdd3;">
            <div class="text-[11px] font-bold" style="color:#be123c;">✕ Failed / QC Flags</div>
            <div class="text-2xl font-black mt-0.5" style="color:#9f1239;" x-text="failedToday">0</div>
            <div class="text-[10px] font-semibold" style="color:#be123c;">Needs Review</div>
        </div>
        <div class="n8n-kpi-tile">
            <div class="text-[11px] font-bold text-slate-500">Pending Human Review</div>
            <div class="text-2xl font-black text-slate-900 dark:text-white mt-0.5" x-text="pendingDrafts">0</div>
            <div class="text-[10px] text-indigo-600 font-semibold"><a href="{{ route('n8n.digital') }}" style="text-decoration:none;color:inherit;">Open Digital Hub →</a></div>
        </div>
        <div class="n8n-kpi-tile">
            <div class="text-[11px] font-bold text-slate-500">Live Polling</div>
            <div class="text-lg font-black text-emerald-600 mt-1" x-text="autoRefresh ? '● ON (3s)' : '○ PAUSED'">● ON (3s)</div>
            <div class="text-[10px] font-mono text-slate-400">Checked: <span x-text="checkedAt">--:--:--</span></div>
        </div>
    </div>

    <!-- 2. Active Auto-Schedules + Quick 1-Click Live Test Bar -->
    <div class="n8n-card p-4 mb-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <span style="background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;" class="px-2.5 py-1 rounded-full font-bold">
                🌐 Daily Website Factory: 07:30 AM · Last: {{ $websiteFactoryLastDate ?: 'Ready' }}
            </span>
            <span style="background:{{ !empty($contentSchedule['enabled']) ? '#ecfdf5' : '#f1f5f9' }};color:{{ !empty($contentSchedule['enabled']) ? '#047857' : '#475569' }};border:1px solid {{ !empty($contentSchedule['enabled']) ? '#a7f3d0' : '#cbd5e1' }};" class="px-2.5 py-1 rounded-full font-bold">
                📅 Auto-Content: {{ !empty($contentSchedule['enabled']) ? implode(', ', $contentSchedule['days']) . ' @ ' . $contentSchedule['time'] : 'OFF' }}
            </span>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline">
                @csrf
                <input type="hidden" name="action_type" value="blog">
                <input type="hidden" name="website_class" value="{{ $contentSchedule['class'] ?? 'Class 1' }}">
                <input type="hidden" name="topic" value="Best Mini Excavator Buying Guide {{ now()->format('M d H:i') }}">
                <input type="hidden" name="website" value="typhonmachinery.com">
                <button type="submit" class="n8n-btn-primary text-xs">▶ Run Test SEO Blog</button>
            </form>
            <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline">
                @csrf
                <input type="hidden" name="action_type" value="smm">
                <input type="hidden" name="topic" value="7-Platform Heavy Equipment Promo {{ now()->format('M d H:i') }}">
                <input type="hidden" name="model" value="TY-100 Mini Excavator">
                <button type="submit" class="n8n-btn-secondary text-xs">▶ Run Test 7-Platform SMM</button>
            </form>
            <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline">
                @csrf
                <input type="hidden" name="action_type" value="website_build">
                <button type="submit" class="n8n-btn-secondary text-xs">▶ Auto-Build 1 Website</button>
            </form>
            <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline">
                @csrf
                <input type="hidden" name="action_type" value="website_build">
                <input type="hidden" name="use_agy" value="1">
                <button type="submit" class="n8n-btn-secondary text-xs">⚡ Build Site (agy CLI)</button>
            </form>
            <a href="{{ $n8nStudioUrl }}/home/executions" target="_blank" rel="noopener" class="n8n-btn-secondary text-xs" style="text-decoration:none;">
                n8n Executions ↗
            </a>
        </div>
    </div>

    <!-- 3. Filter & Controls Toolbar -->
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

            <div class="flex items-center gap-2">
                <button type="button" @click="autoRefresh = !autoRefresh" class="n8n-btn-secondary text-xs">
                    <span x-text="autoRefresh ? '⏸ Pause' : '▶ Resume'"></span>
                </button>
                <button type="button" @click="fetchStatus()" class="n8n-btn-secondary text-xs">↻ Refresh</button>
            </div>
        </div>

        <!-- Visual Progress List -->
        <div class="divide-y divide-slate-100 dark:divide-slate-800">
            <template x-for="run in filteredRuns()" :key="run.id">
                <div class="p-4 sm:px-5 hover:bg-slate-50/70 dark:hover:bg-slate-900/40 transition">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span x-show="run.done" style="background:#d1fae5;color:#047857;" class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase">✓ DONE</span>
                            <span x-show="run.running" style="background:#fef3c7;color:#b45309;" class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase">⏳ RUNNING</span>
                            <span x-show="run.failed" style="background:#ffe4e6;color:#be123c;" class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase">✕ FAILED / QC</span>

                            <span style="background:#f1f5f9;color:#334155;" class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase" x-text="run.department"></span>
                            <span class="text-xs font-extrabold text-slate-900 dark:text-white" x-text="run.workflow"></span>
                            <span class="text-xs font-mono text-slate-500" x-text="run.ref_id"></span>
                        </div>
                        <div class="flex items-center gap-3 text-[11px] font-mono text-slate-500">
                            <span x-text="run.time"></span>
                            <span x-show="run.latency_ms" x-text="(run.latency_ms / 1000).toFixed(1) + 's'"></span>
                            <span x-show="run.tokens > 0" x-text="Number(run.tokens).toLocaleString() + ' tok'"></span>
                        </div>
                    </div>

                    <!-- Progress Bar + Stage Label -->
                    <div class="flex items-center gap-3">
                        <div class="flex-1 h-2.5 rounded-full overflow-hidden" style="background:#e2e8f0;">
                            <div class="h-full rounded-full transition-all duration-500"
                                 :style="'width:' + run.progress + '%;background:' + (run.done ? '#10b981' : (run.failed ? '#e11d48' : '#f59e0b'))"></div>
                        </div>
                        <span class="text-[11px] font-bold w-10 text-right"
                              :style="'color:' + (run.done ? '#047857' : (run.failed ? '#be123c' : '#b45309'))"
                              x-text="run.progress + '%'"></span>
                        <span class="text-[11px] font-semibold text-slate-600 dark:text-slate-300 min-w-[180px] text-right" x-text="run.stage"></span>
                    </div>

                    <!-- Direct Action Links to View Result & Preview -->
                    <div x-show="run.done || run.failed" class="mt-2.5 flex flex-wrap items-center gap-2">
                        <a x-show="run.preview_url" :href="run.preview_url" target="_blank" rel="noopener"
                           style="background:#059669;color:#ffffff;text-decoration:none;"
                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold">
                            🌐 Live Preview Website ↗
                        </a>
                        <a x-show="run.doc_url" :href="run.doc_url" target="_blank" rel="noopener"
                           style="background:#0f172a;color:#ffffff;text-decoration:none;"
                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold">
                            📄 View Document ↗
                        </a>
                        <a x-show="run.docx_url" :href="run.docx_url"
                           style="background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;text-decoration:none;"
                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold">
                            ⬇ Download .docx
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
                No automation runs in this view yet. Click <strong>▶ Run Test SEO Blog</strong> above to watch a live progress bar from 35% → 68% → 100% DONE!
            </div>
        </div>
    </div>
</div>
@endsection
