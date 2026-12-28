@extends('layouts.app')
@section('title', 'n8n — Real-Time Dashboard')
@section('page_title', 'Real-Time AI Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-5"
     x-data="{
        days: {{ (int) $days }},
        data: @js($telemetry),
        liveOn: true,
        syncing: false,
        etag: '',
        clientMs: {{ (float) ($telemetry['server_ms'] ?? 5) }},
        cacheHit: false,
        statusFilter: 'all',
        search: '',
        pollTimer: null,
        clockTimer: null,
        tickOffset: 0,

        st() {
            return (this.data && this.data.dept_stats && this.data.dept_stats.digital)
                ? this.data.dept_stats.digital
                : { ai_outputs: 0, running_now: 0, done_today: 0, failed_today: 0, escalated: 0, qc_failed: 0, approved: 0, edited: 0, rejected: 0, approval_rate: null, avg_latency_ms: 0, tokens: 0 };
        },

        websites() {
            return (this.data && this.data.websites_summary) ? this.data.websites_summary : { framework: 0, wordpress: 0, total: 0 };
        },

        series() {
            return (this.data && Array.isArray(this.data.throughput_series)) ? this.data.throughput_series : [];
        },

        maxSeriesCount() {
            const list = this.series();
            let m = 1;
            for (const p of list) { if ((p.count || 0) > m) m = p.count; }
            return m;
        },

        filteredEvents() {
            const list = (this.data && Array.isArray(this.data.recent_events)) ? this.data.recent_events : [];
            const q = this.search.trim().toLowerCase();
            return list.filter(ev => {
                if (this.statusFilter === 'running' && !ev.running) return false;
                if (this.statusFilter === 'done' && !ev.done) return false;
                if (this.statusFilter === 'alert' && !ev.alert) return false;
                if (q && !(`${ev.workflow} ${ev.ref_id} ${ev.model} ${ev.status}`).toLowerCase().includes(q)) return false;
                return true;
            });
        },

        nextDelayMs() {
            if ((this.data && this.data.running_now > 0) || (this.data && this.data.active_runs && this.data.active_runs.length > 0)) {
                return 1500;
            }
            return 3000;
        },

        scheduleNext() {
            if (this.pollTimer) clearTimeout(this.pollTimer);
            if (!this.liveOn || document.hidden) return;
            this.pollTimer = setTimeout(() => this.syncLive(false), this.nextDelayMs());
        },

        async syncLive(force = false) {
            if (this.syncing) return;
            this.syncing = true;
            const t0 = performance.now();
            try {
                const headers = { 'Accept': 'application/json' };
                if (this.etag && !force) headers['If-None-Match'] = this.etag;
                const url = '{{ route('n8n.dashboard.live') }}?days=' + this.days + (force ? '&force=1' : '');
                const res = await fetch(url, { headers, cache: 'no-store' });
                const elapsed = Math.max(1, Math.round(performance.now() - t0));
                const newEtag = res.headers.get('ETag');
                if (newEtag) this.etag = newEtag;

                if (res.status === 304) {
                    this.cacheHit = true;
                    this.clientMs = elapsed;
                    const now = new Date();
                    this.data.checked_at = now.toLocaleTimeString('en-GB', { timeZone: 'Asia/Phnom_Penh', hour12: false });
                } else if (res.ok) {
                    const json = await res.json();
                    this.data = json;
                    this.cacheHit = false;
                    this.clientMs = elapsed;
                    this.tickOffset = 0;
                }
            } catch (e) {
                // Keep last good state silently
            } finally {
                this.syncing = false;
                this.scheduleNext();
            }
        },

        switchDays(d) {
            if (this.days === d) return;
            this.days = d;
            this.etag = '';
            this.syncLive(true);
        },

        toggleLive() {
            this.liveOn = !this.liveOn;
            if (this.liveOn) this.syncLive(true);
            else if (this.pollTimer) clearTimeout(this.pollTimer);
        },

        init() {
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden && this.liveOn) this.syncLive(false);
                else if (document.hidden && this.pollTimer) clearTimeout(this.pollTimer);
            });
            this.clockTimer = setInterval(() => {
                if (this.data && this.data.running_now > 0) this.tickOffset++;
            }, 1000);
            this.scheduleNext();
        }
     }">

    @include('n8n.partials.nav')

    <!-- Real-Time Telemetry Control Bar -->
    <div class="n8n-card px-4 py-3 mb-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2.5">
            <!-- Live Pulse & Speed Indicator -->
            <button type="button" @click="toggleLive()"
                    :style="liveOn ? 'background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;' : 'background:#f1f5f9;color:#475569;border:1px solid #cbd5e1;'"
                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-extrabold cursor-pointer transition">
                <span :class="liveOn ? ((data.running_now > 0) ? 'im-radar-amber' : 'im-radar-green') : ''"
                      :style="liveOn ? ((data.running_now > 0) ? 'background:#f59e0b;' : 'background:#10b981;') : 'background:#94a3b8;'"
                      style="width:8px;height:8px;border-radius:999px;display:inline-block;"></span>
                <span x-text="liveOn ? (data.running_now > 0 ? 'LIVE · 1.5s FAST SYNC' : 'LIVE · REAL-TIME') : 'PAUSED'"></span>
            </button>

            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-mono">
                <span>⚡ <span x-text="clientMs"></span>ms</span>
                <span class="text-slate-400">·</span>
                <span x-text="cacheHit ? '304 0B' : 'SQLite WAL'"></span>
                <span class="text-slate-400">·</span>
                <span x-text="(data.checked_at || '--:--:--') + ' ICT'"></span>
            </span>

            <button type="button" @click="syncLive(true)" :disabled="syncing"
                    class="n8n-btn-secondary py-1 px-2.5 text-[11px]">
                <span x-text="syncing ? 'Syncing…' : '↻ Sync'"></span>
            </button>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Instant 7d / 30d Toggle (Zero Full-Page Reload!) -->
            <div class="n8n-seg-bar">
                <button type="button" @click="switchDays(7)" :class="days === 7 ? 'is-active' : ''" class="n8n-seg-btn">Last 7 Days</button>
                <button type="button" @click="switchDays(30)" :class="days === 30 ? 'is-active' : ''" class="n8n-seg-btn">Last 30 Days</button>
            </div>

            <a href="{{ route('n8n.monitor') }}" class="n8n-btn-secondary" style="text-decoration:none;">⚡ Live Canvas</a>
            <a href="{{ route('n8n.file-manager') }}" class="n8n-btn-secondary" style="text-decoration:none;">📁 File Manager</a>
            <a href="{{ route('n8n.digital') }}" class="n8n-btn-primary" style="text-decoration:none;">+ New Automation →</a>
        </div>
    </div>

    <!-- 24-Hour Autonomous Shift & Background Antigravity Control Strip -->
    <div class="n8n-card p-4 mb-5 border-indigo-500/20"
         style="background:linear-gradient(135deg,rgba(15,23,42,0.96) 0%,rgba(30,27,75,0.92) 60%,rgba(17,24,39,0.96) 100%);color:#f8fafc;">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider"
                      :style="(data.shift && data.shift.active) ? 'background:rgba(16,185,129,0.18);color:#6ee7b7;border:1px solid rgba(52,211,153,0.4);' : 'background:rgba(245,158,11,0.18);color:#fcd34d;border:1px solid rgba(251,191,36,0.4);'">
                    <span :style="(data.shift && data.shift.active) ? 'background:#10b981;' : 'background:#f59e0b;'"
                          style="width:7px;height:7px;border-radius:999px;display:inline-block;"></span>
                    <span x-text="(data.shift && data.shift.label) ? data.shift.label : 'Checking Shift...'"></span>
                </span>
                <span class="text-[11px] text-slate-300 font-mono">
                    Next Change: <strong class="text-white" x-text="(data.shift && data.shift.next_change) || '—'"></strong>
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <form method="POST" action="{{ route('n8n.autonomous.trigger') }}" class="inline">
                    @csrf
                    <input type="hidden" name="action" value="tick">
                    <button type="submit" class="px-3 py-1.5 rounded-lg text-[11.5px] font-extrabold bg-emerald-500 hover:bg-emerald-400 text-slate-950 transition cursor-pointer">
                        ▶ Run Shift Cycle Now
                    </button>
                </form>
                <form method="POST" action="{{ route('n8n.autonomous.trigger') }}" class="inline">
                    @csrf
                    <input type="hidden" name="action" value="build-website">
                    <button type="submit" class="px-3 py-1.5 rounded-lg text-[11.5px] font-extrabold bg-indigo-500 hover:bg-indigo-400 text-white transition cursor-pointer">
                        🌐 Build Next Website (BG)
                    </button>
                </form>
                <form method="POST" action="{{ route('n8n.autonomous.trigger') }}" class="inline">
                    @csrf
                    <input type="hidden" name="action" value="write-blog">
                    <button type="submit" class="px-3 py-1.5 rounded-lg text-[11.5px] font-extrabold bg-white/10 hover:bg-white/20 text-white border border-white/15 transition cursor-pointer">
                        ✍ Write Next Pro Blog (BG)
                    </button>
                </form>
                <form method="POST" action="{{ route('n8n.autonomous.trigger') }}" class="inline">
                    @csrf
                    <input type="hidden" name="action" value="qc-all">
                    <button type="submit" class="px-3 py-1.5 rounded-lg text-[11.5px] font-extrabold bg-amber-400/20 hover:bg-amber-400/30 text-amber-200 border border-amber-400/40 transition cursor-pointer">
                        🔍 Auto-QC &amp; Fix All Sites
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center font-mono text-[11px]">
            <div class="rounded-xl py-2 px-2.5 border transition"
                 :class="(data.shift && data.shift.phase === 'day_shift') ? 'bg-emerald-500/20 border-emerald-400/60 text-emerald-200 font-bold' : 'bg-white/[0.04] border-white/10 text-slate-400'">
                <div>☀ DAY SHIFT</div>
                <div class="text-[10px] opacity-80">07:30 – 19:30 ICT · ACTIVE</div>
            </div>
            <div class="rounded-xl py-2 px-2.5 border transition"
                 :class="(data.shift && data.shift.phase === 'break_2h') ? 'bg-amber-500/20 border-amber-400/60 text-amber-200 font-bold' : 'bg-white/[0.04] border-white/10 text-slate-400'">
                <div>⏸ 2-HR STOP</div>
                <div class="text-[10px] opacity-80">19:30 – 21:30 ICT · PAUSED</div>
            </div>
            <div class="rounded-xl py-2 px-2.5 border transition"
                 :class="(data.shift && data.shift.phase === 'night_shift') ? 'bg-indigo-500/25 border-indigo-400/70 text-indigo-200 font-bold' : 'bg-white/[0.04] border-white/10 text-slate-400'">
                <div>🌙 NIGHT SHIFT</div>
                <div class="text-[10px] opacity-80">21:30 – 06:00 ICT · ACTIVE</div>
            </div>
            <div class="rounded-xl py-2 px-2.5 border transition"
                 :class="(data.shift && data.shift.phase === 'morning_rest') ? 'bg-slate-700/50 border-slate-500/60 text-slate-200 font-bold' : 'bg-white/[0.04] border-white/10 text-slate-400'">
                <div>🛠 REST WINDOW</div>
                <div class="text-[10px] opacity-80">06:00 – 07:30 ICT · PAUSED</div>
            </div>
        </div>
    </div>

    <!-- Live Running Jobs Banner (Auto-appears whenever any automation is running) -->
    <template x-if="data.active_runs && data.active_runs.length > 0">
        <div class="mb-5 rounded-2xl p-4 text-white border border-amber-400/40 shadow-lg im-card-enter"
             style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 55%,#7c2d12 100%);">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <div class="flex items-center gap-2">
                    <span class="im-radar-amber" style="width:9px;height:9px;border-radius:999px;background:#f59e0b;display:inline-block;"></span>
                    <span class="text-xs font-black uppercase tracking-wider text-amber-300"
                          x-text="data.active_runs.length + ' Automation Process Running Live'"></span>
                </div>
                <a href="{{ route('n8n.monitor') }}" class="px-3 py-1 rounded-lg text-xs font-extrabold bg-amber-400 text-slate-950 hover:bg-amber-300 transition" style="text-decoration:none;">
                    Watch Live Water-Flow Canvas →
                </a>
            </div>
            <div class="space-y-2.5">
                <template x-for="run in data.active_runs" :key="run.id">
                    <div class="rounded-xl px-3.5 py-2.5 bg-slate-950/45 border border-white/10">
                        <div class="flex items-center justify-between gap-2 text-xs mb-1.5">
                            <div class="font-bold truncate">
                                <span class="text-amber-300" x-text="run.workflow"></span>
                                <span class="text-slate-400 mx-1.5">·</span>
                                <span class="font-mono text-white" x-text="run.ref_id"></span>
                            </div>
                            <div class="font-mono text-amber-200 shrink-0"
                                 x-text="run.progress + '% · ' + ((run.age_seconds || 0) + tickOffset) + 's'"></div>
                        </div>
                        <div class="w-full h-2 rounded-full bg-white/10 overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500"
                                 :style="'width:' + run.progress + '%;background:linear-gradient(90deg,#f59e0b,#ec4899,#38bdf8);'"></div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </template>

    <!-- Primary Real-Time KPI Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3.5 mb-5">
        <a href="{{ route('n8n.monitor') }}" class="n8n-card p-4 hover:border-amber-400 transition block" style="text-decoration:none;">
            <div class="flex items-center justify-between text-[11px] font-bold text-slate-500">
                <span>Running Now</span>
                <span :class="data.running_now > 0 ? 'text-amber-500' : 'text-emerald-500'">●</span>
            </div>
            <div class="text-2xl font-black mt-1" :class="data.running_now > 0 ? 'text-amber-500' : 'text-slate-900 dark:text-white'" x-text="data.running_now || 0"></div>
            <div class="text-[10px] font-semibold text-slate-400 mt-0.5" x-text="(data.done_today || 0) + ' done today'"></div>
        </a>

        <div class="n8n-card p-4">
            <div class="text-[11px] font-bold text-slate-500">AI Outputs (<span x-text="days"></span>d)</div>
            <div class="text-2xl font-black text-slate-900 dark:text-white mt-1" x-text="st().ai_outputs"></div>
            <div class="text-[10px] font-semibold text-emerald-600 mt-0.5">Websites · Blogs · SMM</div>
        </div>

        <a href="{{ route('n8n.file-manager') }}" class="n8n-card p-4 hover:border-indigo-400 transition block" style="text-decoration:none;">
            <div class="text-[11px] font-bold text-slate-500">Websites Built</div>
            <div class="text-2xl font-black text-indigo-600 dark:text-indigo-400 mt-1" x-text="websites().total"></div>
            <div class="text-[10px] font-semibold text-slate-400 mt-0.5"
                 x-text="websites().framework + ' /framework · ' + websites().wordpress + ' /wordpress'"></div>
        </a>

        <a href="{{ route('n8n.reviews') }}" class="n8n-card p-4 hover:border-amber-400 transition block" style="text-decoration:none;">
            <div class="text-[11px] font-bold text-slate-500">Pending Reviews</div>
            <div class="text-2xl font-black mt-1" :class="(data.pending_drafts || 0) > 0 ? 'text-amber-600' : 'text-emerald-600'" x-text="data.pending_drafts || 0"></div>
            <div class="text-[10px] font-semibold text-slate-400 mt-0.5">Maker ≠ Checker</div>
        </a>

        <div class="n8n-card p-4" style="background:linear-gradient(180deg,rgba(16,185,129,0.06),transparent);">
            <div class="text-[11px] font-bold text-emerald-700 dark:text-emerald-400">Approved As-Is</div>
            <div class="text-2xl font-black text-emerald-700 dark:text-emerald-300 mt-1"
                 x-text="st().approval_rate !== null ? (st().approval_rate + '%') : '—'"></div>
            <div class="text-[10px] font-semibold text-emerald-600/80 mt-0.5"
                 x-text="'Ed ' + st().edited + ' · Rej ' + st().rejected + ' · QC ' + st().qc_failed"></div>
        </div>

        <div class="n8n-card p-4">
            <div class="text-[11px] font-bold text-slate-500">Avg AI Latency</div>
            <div class="text-2xl font-black text-slate-900 dark:text-white mt-1"
                 x-text="st().avg_latency_ms ? (st().avg_latency_ms >= 1000 ? (st().avg_latency_ms / 1000).toFixed(1) + 's' : st().avg_latency_ms + 'ms') : '—'"></div>
            <div class="text-[10px] font-semibold text-slate-400 mt-0.5"
                 x-text="Number(st().tokens || 0).toLocaleString() + ' tokens'"></div>
        </div>
    </div>

    <!-- Real-Time Throughput Sparkline + System Quick Launchers -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
        <div class="n8n-card p-5 lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 dark:text-white">Live Automation Throughput</h2>
                    <div class="text-[11px] text-slate-500">Daily AI runs across Website Builder, SEO Blogs, 7-Channel SMM &amp; Website QC</div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-800"
                      x-text="'Last ' + days + ' Days'"></span>
            </div>

            <div class="h-32 flex items-end gap-2 pt-4">
                <template x-for="(pt, i) in series()" :key="i">
                    <div class="flex-1 flex flex-col items-center gap-1.5 group min-w-0">
                        <div class="text-[10px] font-bold text-slate-500 opacity-80 group-hover:opacity-100" x-text="pt.count > 0 ? pt.count : ''"></div>
                        <div class="w-full rounded-t-lg transition-all duration-300 relative"
                             :title="pt.label + ': ' + pt.count + ' runs' + (pt.avg_ms ? (' · avg ' + pt.avg_ms + 'ms') : '')"
                             :style="'height:' + Math.max(6, Math.round((pt.count / maxSeriesCount()) * 86)) + 'px;background:' + (pt.count > 0 ? 'linear-gradient(180deg,#ec4899 0%,#6366f1 100%)' : 'rgba(148,163,184,0.22)') + ';'">
                        </div>
                        <div class="text-[9px] font-semibold text-slate-400 truncate w-full text-center" x-text="pt.label"></div>
                    </div>
                </template>
            </div>
        </div>

        <!-- System Speed & Quick Jump Card -->
        <div class="n8n-card p-5 flex flex-col justify-between gap-4">
            <div>
                <h2 class="text-sm font-extrabold text-slate-900 dark:text-white mb-2">Engine Status &amp; Shortcuts</h2>
                <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-100 dark:border-slate-800">
                        <span class="text-slate-500">Automation Engine</span>
                        <span class="font-bold" :class="data.automation_enabled ? 'text-emerald-600' : 'text-slate-400'"
                              x-text="data.automation_enabled ? '● ACTIVE (19:00 ICT)' : '○ PAUSED'"></span>
                    </div>
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-100 dark:border-slate-800">
                        <span class="text-slate-500">Database Mode</span>
                        <span class="font-mono font-bold text-indigo-600 dark:text-indigo-400">SQLite WAL · Zero-Lock</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5">
                        <span class="text-slate-500">Live Sync Protocol</span>
                        <span class="font-mono font-bold text-emerald-600 dark:text-emerald-400">ETag 304 · Adaptive</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('n8n.digital') }}" class="n8n-btn-secondary justify-center text-xs" style="text-decoration:none;">⚡ Build Site</a>
                <a href="{{ route('n8n.file-manager') }}" class="n8n-btn-secondary justify-center text-xs" style="text-decoration:none;">📦 All ZIPs</a>
                <a href="{{ route('n8n.monitor') }}" class="n8n-btn-secondary justify-center text-xs" style="text-decoration:none;">💧 Live Flow</a>
                <a href="{{ route('n8n.workflows') }}" class="n8n-btn-secondary justify-center text-xs" style="text-decoration:none;">🔗 n8n Studio</a>
            </div>
        </div>
    </div>

    <!-- Real-Time Filterable AI Execution Log -->
    <div class="n8n-card overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Real-Time AI Execution Stream</h3>
                <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500"
                      x-text="filteredEvents().length + ' shown'"></span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <div class="n8n-seg-bar">
                    <button type="button" @click="statusFilter = 'all'" :class="statusFilter === 'all' ? 'is-active' : ''" class="n8n-seg-btn">All</button>
                    <button type="button" @click="statusFilter = 'running'" :class="statusFilter === 'running' ? 'is-active' : ''" class="n8n-seg-btn">Running</button>
                    <button type="button" @click="statusFilter = 'done'" :class="statusFilter === 'done' ? 'is-active' : ''" class="n8n-seg-btn">Passed</button>
                    <button type="button" @click="statusFilter = 'alert'" :class="statusFilter === 'alert' ? 'is-active' : ''" class="n8n-seg-btn">Alerts</button>
                </div>
                <input type="text" x-model="search" placeholder="Filter workflow, domain, model..."
                       class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-1.5 text-xs w-52 focus:outline-none focus:ring-2 focus:ring-rose-500/40">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 uppercase text-[11px]">
                    <tr>
                        <th class="px-4 py-3">Time</th>
                        <th class="px-4 py-3">Workflow</th>
                        <th class="px-4 py-3">Reference</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Model</th>
                        <th class="px-4 py-3">Latency</th>
                        <th class="px-4 py-3 text-right">Tokens</th>
                        <th class="px-4 py-3 text-right">Quick Open</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    <template x-for="ev in filteredEvents()" :key="ev.id">
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-4 py-3 text-slate-500 whitespace-nowrap font-mono text-[11px]" x-text="ev.time"></td>
                            <td class="px-4 py-3 font-semibold text-slate-800 dark:text-slate-200" x-text="ev.workflow"></td>
                            <td class="px-4 py-3 font-mono text-slate-600 dark:text-slate-300" x-text="ev.ref_id"></td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase"
                                      :style="ev.running ? 'background:#fef3c7;color:#b45309;' : (ev.alert ? 'background:#ffe4e6;color:#be123c;' : 'background:#d1fae5;color:#047857;')">
                                    <span x-show="ev.running" class="im-radar-amber" style="width:6px;height:6px;border-radius:999px;background:#f59e0b;display:inline-block;"></span>
                                    <span x-text="ev.running ? ('RUNNING ' + ev.progress + '%') : ev.status"></span>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-500 font-mono text-[11px]" x-text="ev.model"></td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300 font-semibold whitespace-nowrap"
                                x-text="ev.latency_ms ? (ev.latency_ms >= 1000 ? (ev.latency_ms / 1000).toFixed(1) + 's' : ev.latency_ms + ' ms') : (ev.running ? ((ev.age_seconds || 0) + tickOffset) + 's' : '—')"></td>
                            <td class="px-4 py-3 text-slate-500 text-right font-mono" x-text="Number(ev.tokens || 0).toLocaleString()"></td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <template x-if="ev.preview_url">
                                        <a :href="ev.preview_url" target="_blank" rel="noopener"
                                           class="px-2 py-1 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 hover:bg-emerald-100" style="text-decoration:none;">🌐 Live</a>
                                    </template>
                                    <template x-if="ev.manager_url">
                                        <a :href="ev.manager_url"
                                           class="px-2 py-1 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 hover:bg-slate-200" style="text-decoration:none;">📁 Code</a>
                                    </template>
                                    <template x-if="ev.doc_url">
                                        <a :href="ev.doc_url"
                                           class="px-2 py-1 rounded-md text-[10px] font-bold bg-indigo-50 text-indigo-700 hover:bg-indigo-100" style="text-decoration:none;">📄 Doc</a>
                                    </template>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <template x-if="filteredEvents().length === 0">
                        <tr><td colspan="8" class="px-4 py-10 text-center text-slate-400">No matching AI events recorded yet.</td></tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
