@extends('layouts.app')
@section('title', 'n8n — Full-Screen Live Workflow Canvas')
@section('page_title', 'Live Workflow Canvas')
@section('main_class', 'p-2 sm:p-3 max-w-none')

@push('styles')
<style>
    @keyframes im-radar {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }
    @keyframes im-radar-amber {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.75); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(245, 158, 11, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
    }
    @keyframes im-shimmer {
        0% { background-position: -240px 0; }
        100% { background-position: 240px 0; }
    }
    @keyframes im-flow-dash {
        to { stroke-dashoffset: -28; }
    }
    @keyframes im-node-pulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.45), 0 14px 32px -8px rgba(245, 158, 11, 0.35); }
        50% { box-shadow: 0 0 0 9px rgba(245, 158, 11, 0), 0 16px 38px -6px rgba(245, 158, 11, 0.6); }
    }
    .im-radar-green { animation: im-radar 1.8s infinite; }
    .im-radar-amber { animation: im-radar-amber 1.4s infinite; }
    .im-node-active { animation: im-node-pulse 1.5s ease-in-out infinite; }
    .im-bar-shimmer {
        background-image: linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.45) 50%, rgba(255,255,255,0) 100%);
        background-size: 240px 100%;
        animation: im-shimmer 1.25s linear infinite;
    }
    .im-flow-dash {
        stroke-dasharray: 7 7;
        animation: im-flow-dash 1.05s linear infinite;
    }
    .im-canvas-bg {
        background-color: #070b16;
        background-image:
            radial-gradient(rgba(148, 163, 184, 0.2) 1px, transparent 1px),
            radial-gradient(circle at 15% 18%, rgba(234, 75, 113, 0.14), transparent 40%),
            radial-gradient(circle at 86% 80%, rgba(56, 189, 248, 0.13), transparent 44%);
        background-size: 24px 24px, 100% 100%, 100% 100%;
    }
    .im-dark-scroll {
        scrollbar-width: thin;
        scrollbar-color: rgba(148, 163, 184, 0.28) transparent;
    }
    .im-dark-scroll::-webkit-scrollbar { width: 5px; height: 5px; }
    .im-dark-scroll::-webkit-scrollbar-track { background: transparent; }
    .im-dark-scroll::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.26); border-radius: 999px; }
</style>
@endpush

@section('content')
<div x-data="{
        runs: [],
        workflowFilter: 'all',
        statusFilter: 'all',
        searchQuery: '',
        selectedRunId: null,
        selectedNodeIdx: null,
        fullscreen: false,
        showRunsRail: true,
        replaying: false,
        replayStep: 0,
        replayTimer: null,
        runningCount: 0,
        doneToday: 0,
        failedToday: 0,
        queuedJobs: 0,
        pendingDrafts: 0,
        checkedAt: '--:--:--',
        tickOffset: 0,
        loading: false,
        launching: false,
        autoRefresh: true,

        blueprints: {
            website: {
                label: 'Website Building Pipeline',
                icon: '🌐',
                accent: '#f43f5e',
                nodes: [
                    { code: '01', icon: '🚀', title: 'Start Website Build', sub: 'Brand, Domain, Class & Site Mode', detail: 'Validates brand name, domain, mode (Full-Menu E-Commerce or 1-Page Landing), and Ecwid / custom store script.' },
                    { code: '02', icon: '✨', title: 'Gemini AI / agy Engine', sub: 'Hero, Copy, Guides & FAQs', detail: 'Generates bespoke contractor-focused headlines, About Us, 3 Buying Guides, FAQs, and design palette tokens.' },
                    { code: '03', icon: '🚜', title: 'Front Products & Store', sub: '5-Photo Cards + See More → Script', detail: 'Attaches 5-photo featured front products with Quick Inspect modal and wires every See More button straight to your store script.' },
                    { code: '04', icon: '🗂️', title: 'Multi-Page & Clean URL', sub: 'Home, Shop, Blog, About, .htaccess', detail: 'Renders cohesive navigation pages (index.html, shop.html, blog.html, about.html, contact.html) and cleanUrls:true .htaccess rules.' },
                    { code: '05', icon: '🛡️', title: 'ZIP Package & QC', sub: 'Zero #!, Clean HTML & Archive', detail: 'Packages deployable WordPress theme or HTML/React .zip and verifies clean URLs, metadata, and zero script errors.' },
                    { code: '06', icon: '✅', title: 'Live Preview Ready', sub: 'Websites Gallery & Review Queue', detail: 'Publishes instant Live Preview URL, Shop Store URL, and downloadable .zip to Digital AI Hub.' }
                ]
            },
            blog: {
                label: 'SEO Blog & Google Docs Pipeline',
                icon: '📝',
                accent: '#8b5cf6',
                nodes: [
                    { code: '01', icon: '📋', title: 'Topic & SKU Specs', sub: 'Idempotency Key + Verified Specs', detail: 'Validates webhook secret, computes SHA-256 idempotency key, and fetches verified machinery specs.' },
                    { code: '02', icon: '✍️', title: 'Gemini Blog Writer', sub: 'H2s, Key Takeaways & FAQs', detail: 'Writes practical, hype-free contractor guide with H2 sections, bulleted specs, Key Takeaway callouts, Conclusion & FAQs.' },
                    { code: '03', icon: '🖼️', title: '3 Image Prompts', sub: 'Hero SKU, Jobsite & Detail Shot', detail: 'Generates 3 structured product-attached image prompts and injects inline placeholders into Markdown & HTML.' },
                    { code: '04', icon: '🛡️', title: 'Schema & Style QC', sub: 'Strict JSON & No Unsafe HTML', detail: 'Checks seo_title <=65 chars, >=4 H2 sections, Key Takeaway prefixes, 3 image slots, and zero <script> tags.' },
                    { code: '05', icon: '📄', title: 'Google Docs & Drive', sub: 'Single Doc or Multi-Tab Batch', detail: 'Archives blog + 3 image prompts appendix into Google Drive folder / multi-tab Google Doc before publishing.' },
                    { code: '06', icon: '✅', title: 'Draft Ready to Publish', sub: 'Review Queue & WP Draft Adapter', detail: 'Creates human review draft (.docx / Doc viewer) ready for draft-first WordPress or Git PR publishing.' }
                ]
            },
            smm: {
                label: '7-Channel Social Hub (19:00 ICT)',
                icon: '📣',
                accent: '#ec4899',
                nodes: [
                    { code: '01', icon: '🕖', title: '19:00 ICT Trigger', sub: 'Asia/Phnom_Penh + Campaign SKU', detail: 'Pins schedule strictly to 19:00 UTC+7 and loads modular enabled-channel API list (zero browser macros).' },
                    { code: '02', icon: '✨', title: 'Gemini 7-Ch Fan-Out', sub: 'FB, IG, X, Pin, YT, TikTok, Tumblr', detail: 'Generates tailored hooks, captions, hashtags, CTAs, and media prompts across all 7 social channels.' },
                    { code: '03', icon: '🔀', title: 'Modular API Router', sub: 'Configured API vs Manual Pack', detail: 'Separates API/scheduler-ready channels from uncovered channels under strict no-macro policy.' },
                    { code: '04', icon: '📡', title: 'API / Scheduler Post', sub: 'Schedule Configured Channels', detail: 'Schedules configured channels at 19:00 Asia/Phnom_Penh with idempotency header.' },
                    { code: '05', icon: '💬', title: 'Telegram & Slack Pack', sub: 'Ready-to-Post Captions + Drive', detail: 'Delivers clean Ready-to-Post pack with caption, hashtags, Drive asset link, and media prompt for uncovered channels.' },
                    { code: '06', icon: '✅', title: 'Calendar Logged', sub: 'Review Queue & AI Events', detail: 'Records execution tokens, latency, and review draft in Digital AI Hub.' }
                ]
            },
            qc: {
                label: 'Website & Ecwid QC Checker',
                icon: '🔍',
                accent: '#10b981',
                nodes: [
                    { code: '01', icon: '🔗', title: 'Validate Target URL', sub: 'Check http(s) Live Domain', detail: 'Validates live target website URL and initializes latency stopwatch.' },
                    { code: '02', icon: '🌐', title: 'Fetch Live HTML', sub: 'HTTP 200 Status & Body', detail: 'Requests live storefront HTML and verifies fast HTTP 200 response.' },
                    { code: '03', icon: '🔎', title: 'SEO & Content Audit', sub: 'Title, Meta & No Lorem Ipsum', detail: 'Audits <title>, meta description presence, and flags placeholder Lorem Ipsum copy.' },
                    { code: '04', icon: '🛒', title: 'Ecwid Clean-URL Check', sub: 'Detect Storefront & Zero #!', detail: 'Confirms Ecwid storefront script is loaded and flags any #! hashbang URLs.' },
                    { code: '05', icon: '✅', title: 'QC Verdict Logged', sub: 'PASS or [QC FIX] Task', detail: 'Creates PASS confirmation or actionable [QC FIX Website] review task.' }
                ]
            },
            creative: {
                label: 'Graphic & Video Creative Brief',
                icon: '🎨',
                accent: '#f59e0b',
                nodes: [
                    { code: '01', icon: '🚜', title: 'Model / Store Brief', sub: 'SKU & eBay Store Target', detail: 'Receives machine model or store renovation brief.' },
                    { code: '02', icon: '✨', title: 'Gemini Creative AI', sub: 'Banners + 15s Vertical Script', detail: 'Produces poster headlines, 4 callouts, store banner direction, and 5-shot vertical video script.' },
                    { code: '03', icon: '✂️', title: 'Split Team Tasks', sub: 'Graphic Pack + Video Shot List', detail: 'Splits deliverables cleanly into separate Graphic and Video team cards.' },
                    { code: '04', icon: '✅', title: 'Ready in Queue', sub: 'Logged to Digital AI Hub', detail: 'Saves brief document (.docx) and notifies squad leads.' }
                ]
            },
            product: {
                label: 'Product Content & Listing Pipeline',
                icon: '📦',
                accent: '#3b82f6',
                nodes: [
                    { code: '01', icon: '⚙️', title: 'Product Specs Input', sub: 'Verified Model & Images', detail: 'Loads verified weight, engine power, category, and server-hosted photos.' },
                    { code: '02', icon: '✨', title: 'Gemini Listing Copy', sub: '≤80-Char Title, 5 Bullets, HTML', detail: 'Drafts SEO-optimized marketplace title, bullet points, and clean HTML description.' },
                    { code: '03', icon: '🛡️', title: 'Compliance & Spec QC', sub: 'No Invented Numbers / Scripts', detail: 'Verifies title length <=80 chars, no banned claims, and zero unsafe HTML.' },
                    { code: '04', icon: '✅', title: 'Squad Tasks Ready', sub: 'Listing, Graphic, Video, Content', detail: 'Dispatches tasks and saves listing draft for cross-squad human review.' }
                ]
            }
        },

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
                    const activeRun = this.runs.find(r => r.running);
                    if (activeRun && !this.selectedRunId) {
                        this.selectedRunId = activeRun.id;
                    }
                }
            } catch (e) {}
            this.loading = false;
        },

        categoryRuns() {
            if (this.workflowFilter === 'all') return this.runs;
            return this.runs.filter(r => (r.category || 'product') === this.workflowFilter);
        },

        filteredRuns() {
            let list = this.categoryRuns();
            if (this.statusFilter === 'running') list = list.filter(r => r.running);
            else if (this.statusFilter === 'done') list = list.filter(r => r.done);
            else if (this.statusFilter === 'failed') list = list.filter(r => r.failed);
            const q = this.searchQuery.trim().toLowerCase();
            if (q) {
                list = list.filter(r =>
                    String(r.ref_id || '').toLowerCase().includes(q) ||
                    String(r.workflow || '').toLowerCase().includes(q) ||
                    String(r.stage || '').toLowerCase().includes(q)
                );
            }
            return list;
        },

        activeRun() {
            const list = this.filteredRuns();
            if (this.selectedRunId) {
                const found = list.find(r => r.id === this.selectedRunId);
                if (found) return found;
            }
            const running = list.find(r => r.running);
            if (running) return running;
            return list[0] || null;
        },

        activeBlueprintKey() {
            if (this.workflowFilter !== 'all') return this.workflowFilter;
            const r = this.activeRun();
            return (r && r.category && this.blueprints[r.category]) ? r.category : 'website';
        },

        activeBlueprint() {
            return this.blueprints[this.activeBlueprintKey()] || this.blueprints.website;
        },

        row1Nodes() {
            const nodes = this.activeBlueprint().nodes;
            return nodes.length > 4 ? nodes.slice(0, 3) : nodes;
        },

        row2Nodes() {
            const nodes = this.activeBlueprint().nodes;
            return nodes.length > 4 ? nodes.slice(3) : [];
        },

        overallPercent() {
            const total = this.activeBlueprint().nodes.length;
            if (this.replaying) {
                return Math.min(100, Math.round(((this.replayStep - 0.35) / total) * 100));
            }
            const r = this.activeRun();
            if (!r) return 0;
            return r.progress ?? (r.done ? 100 : 0);
        },

        nodeState(idx) {
            const stepNum = idx + 1;
            const total = this.activeBlueprint().nodes.length;
            if (this.replaying) {
                if (this.replayStep > stepNum) return 'done';
                if (this.replayStep === stepNum) return 'active';
                return 'pending';
            }
            const r = this.activeRun();
            if (!r) return 'pending';
            if (r.done) return 'done';
            if (r.failed) {
                const failAt = Math.min(total, Math.max(2, r.active_step || (total - 1)));
                if (stepNum < failAt) return 'done';
                if (stepNum === failAt) return 'failed';
                return 'pending';
            }
            const cur = Math.min(total, Math.max(1, r.active_step || 1));
            if (stepNum < cur) return 'done';
            if (stepNum === cur) return 'active';
            return 'pending';
        },

        nodePercent(idx) {
            const st = this.nodeState(idx);
            if (st === 'done') return 100;
            if (st === 'failed') return 100;
            if (st === 'pending') return 0;
            if (this.replaying) return 65;
            const r = this.activeRun();
            if (!r) return 0;
            const total = this.activeBlueprint().nodes.length;
            const slice = 100 / total;
            const within = Math.max(15, Math.min(94, Math.round((((r.progress || 0) - idx * slice) / slice) * 100)));
            return within;
        },

        edgeState(leftIdx, rightIdx) {
            const left = this.nodeState(leftIdx);
            const right = this.nodeState(rightIdx);
            if (right === 'failed') return 'failed';
            if (left === 'done' && right === 'done') return 'done';
            if (left === 'done' && right === 'active') return 'active';
            if (left === 'active') return 'active';
            return 'pending';
        },

        selectWorkflowFilter(key) {
            this.stopReplay();
            this.workflowFilter = key;
            this.selectedRunId = null;
            this.selectedNodeIdx = null;
        },

        selectRun(run) {
            this.stopReplay();
            this.selectedRunId = run.id;
            this.selectedNodeIdx = null;
        },

        startReplay() {
            this.stopReplay();
            const total = this.activeBlueprint().nodes.length;
            this.replaying = true;
            this.replayStep = 1;
            this.replayTimer = setInterval(() => {
                if (this.replayStep <= total) {
                    this.replayStep++;
                } else {
                    this.stopReplay();
                }
            }, 900);
        },

        stopReplay() {
            if (this.replayTimer) clearInterval(this.replayTimer);
            this.replayTimer = null;
            this.replaying = false;
            this.replayStep = 0;
        },

        liveSeconds(run) {
            if (!run) return '0s';
            if (!run.running) return run.latency_ms ? (run.latency_ms / 1000).toFixed(1) + 's' : 'done';
            return ((run.age_seconds || 0) + this.tickOffset) + 's';
        },

        countByCategory(key) {
            if (key === 'all') return this.runs.length;
            return this.runs.filter(r => (r.category || 'product') === key).length;
        },

        init() {
            this.fetchStatus();
            setInterval(() => { if (this.autoRefresh) this.fetchStatus(); }, 3000);
            setInterval(() => { if (this.runningCount > 0) this.tickOffset++; }, 1000);
        }
     }"
     @keydown.escape.window="fullscreen = false"
     :class="fullscreen ? 'fixed inset-0 z-[95] rounded-none border-0' : 'rounded-2xl border border-slate-800 h-[calc(100dvh-88px)] min-h-[720px]'"
     class="im-canvas-bg text-white shadow-2xl flex flex-col overflow-hidden transition-all duration-200">

    <!-- ===================================================================== -->
    <!-- 1. TOP MISSION CONTROL BAR (Live Status + KPIs + Controls INSIDE Canvas) -->
    <!-- ===================================================================== -->
    <div class="shrink-0 px-4 py-3 border-b border-white/10 flex flex-wrap items-center justify-between gap-3"
         style="background:rgba(7,11,22,0.88);backdrop-filter:blur(12px);">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg shrink-0"
                 :style="'background:' + activeBlueprint().accent + '28;border:1px solid ' + activeBlueprint().accent + '75;'"
                 x-text="activeBlueprint().icon">🌐</div>
            <div class="min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                    <h2 class="text-sm sm:text-base font-extrabold tracking-tight text-white" x-text="activeBlueprint().label">Website Building Pipeline</h2>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold" style="background:rgba(255,255,255,0.1);color:#cbd5e1;">Asia/Phnom_Penh · 19:00</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-black"
                          :style="runningCount > 0 ? 'background:rgba(245,158,11,0.2);color:#fcd34d;border:1px solid rgba(245,158,11,0.45);' : 'background:rgba(16,185,129,0.18);color:#6ee7b7;border:1px solid rgba(16,185,129,0.4);'">
                        <span :class="runningCount > 0 ? 'im-radar-amber' : 'im-radar-green'"
                              :style="runningCount > 0 ? 'background:#f59e0b;' : 'background:#10b981;'"
                              style="width:6px;height:6px;border-radius:999px;display:inline-block;"></span>
                        <span x-text="runningCount > 0 ? (runningCount + ' RUNNING LIVE') : ('LIVE · ' + checkedAt)"></span>
                    </span>
                </div>
                <div class="text-[11px] text-slate-400 mt-0.5 flex flex-wrap items-center gap-2.5">
                    <span>Running: <strong class="text-amber-300" x-text="runningCount">0</strong></span>
                    <span>· Done Today: <strong class="text-emerald-300" x-text="doneToday">0</strong></span>
                    <span>· QC Flags: <strong class="text-rose-300" x-text="failedToday">0</strong></span>
                    <span>· Review Queue: <a href="{{ route('n8n.digital', ['tab' => 'queue']) }}" class="text-sky-300 hover:underline font-bold" x-text="pendingDrafts">0</a></span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <button type="button" @click="showRunsRail = !showRunsRail"
                    style="background:rgba(255,255,255,0.08);color:#e2e8f0;border:1px solid rgba(255,255,255,0.14);"
                    class="px-2.5 py-1.5 rounded-lg text-xs font-bold cursor-pointer hover:bg-white/15 transition">
                <span x-text="showRunsRail ? '◧ Hide Runs' : '◧ Show Runs'"></span>
            </button>
            <button type="button" @click="replaying ? stopReplay() : startReplay()"
                    style="background:rgba(245,158,11,0.18);color:#fcd34d;border:1px solid rgba(245,158,11,0.4);"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold cursor-pointer hover:opacity-90 transition">
                <span x-text="replaying ? '⏹ Stop Animation' : '▶ Animate Steps'"></span>
            </button>
            <button type="button" @click="autoRefresh = !autoRefresh"
                    style="background:rgba(255,255,255,0.08);color:#e2e8f0;border:1px solid rgba(255,255,255,0.14);"
                    class="px-2.5 py-1.5 rounded-lg text-xs font-bold cursor-pointer">
                <span x-text="autoRefresh ? '⏸ Pause' : '▶ Live'"></span>
            </button>
            <button type="button" @click="fetchStatus()"
                    style="background:rgba(255,255,255,0.08);color:#e2e8f0;border:1px solid rgba(255,255,255,0.14);"
                    class="px-2.5 py-1.5 rounded-lg text-xs font-bold cursor-pointer">
                <span x-text="loading ? '↻...' : '↻ Sync'"></span>
            </button>
            <button type="button" @click="fullscreen = !fullscreen"
                    style="background:linear-gradient(135deg,#ff6d5a,#ea4b71);color:#fff;border:0;"
                    class="px-3 py-1.5 rounded-lg text-xs font-extrabold cursor-pointer shadow-md">
                <span x-text="fullscreen ? '✕ Exit Fullscreen' : '⛶ Fullscreen'"></span>
            </button>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 2. ALL FILTERS BAR (Workflow Types + Status + Search — ALL INSIDE!)   -->
    <!-- ===================================================================== -->
    <div class="shrink-0 px-4 py-2.5 border-b border-white/10 flex flex-wrap items-center justify-between gap-2.5"
         style="background:rgba(15,23,42,0.72);">
        <div class="flex flex-wrap items-center gap-1.5">
            @foreach([
                ['key' => 'all',      'icon' => '⚡', 'label' => 'All'],
                ['key' => 'website',  'icon' => '🌐', 'label' => 'Website Building'],
                ['key' => 'blog',     'icon' => '📝', 'label' => 'SEO Blogs'],
                ['key' => 'smm',      'icon' => '📣', 'label' => 'Social 7-Ch'],
                ['key' => 'qc',       'icon' => '🔍', 'label' => 'Website QC'],
                ['key' => 'creative', 'icon' => '🎨', 'label' => 'Graphic & Video'],
                ['key' => 'product',  'icon' => '📦', 'label' => 'Product Launch'],
            ] as $wf)
                <button type="button"
                        @click="selectWorkflowFilter('{{ $wf['key'] }}')"
                        :style="workflowFilter === '{{ $wf['key'] }}'
                            ? 'background:linear-gradient(135deg,#ff6d5a,#ea4b71);color:#ffffff;border:1px solid transparent;box-shadow:0 4px 14px -3px rgba(234,75,113,0.55);'
                            : 'background:rgba(255,255,255,0.06);color:#cbd5e1;border:1px solid rgba(255,255,255,0.1);'"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold transition cursor-pointer">
                    <span>{{ $wf['icon'] }}</span>
                    <span>{{ $wf['label'] }}</span>
                    <span :style="workflowFilter === '{{ $wf['key'] }}' ? 'background:rgba(255,255,255,0.22);color:#fff;' : 'background:rgba(255,255,255,0.1);color:#94a3b8;'"
                          class="px-1.5 py-0.2 rounded-full text-[10px] font-black"
                          x-text="countByCategory('{{ $wf['key'] }}')">0</span>
                </button>
            @endforeach
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <div class="inline-flex items-center rounded-lg p-0.5" style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);">
                @foreach(['all' => 'All', 'running' => '⏳ Running', 'done' => '✓ Done', 'failed' => '✕ Failed'] as $sk => $sl)
                    <button type="button" @click="statusFilter = '{{ $sk }}'"
                            :style="statusFilter === '{{ $sk }}' ? 'background:#ffffff;color:#0f172a;' : 'background:transparent;color:#cbd5e1;'"
                            class="px-2.5 py-1 rounded-md text-[11px] font-bold transition cursor-pointer border-0">{{ $sl }}</button>
                @endforeach
            </div>
            <input type="text" x-model="searchQuery" placeholder="Filter domain, topic, SKU..."
                   style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.14);color:#fff;"
                   class="w-44 sm:w-52 rounded-lg px-2.5 py-1 text-xs placeholder-slate-400 focus:outline-none focus:border-rose-400">
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 3. MAIN FULL-SCREEN SPLIT BODY (Runs Sidebar + Spacious 2-Row Canvas) -->
    <!-- ===================================================================== -->
    <div class="flex-1 min-h-0 flex flex-col lg:flex-row overflow-hidden">

        <!-- LEFT: Independently Scrollable Runs Rail (All Runs + % + Filter Matches) -->
        <aside x-show="showRunsRail" x-cloak
               class="w-full lg:w-[310px] xl:w-[330px] shrink-0 border-b lg:border-b-0 lg:border-r border-white/10 flex flex-col max-h-[220px] lg:max-h-none"
               style="background:rgba(9,14,28,0.82);">
            <div class="shrink-0 px-3.5 py-2.5 border-b border-white/10 flex items-center justify-between text-[11px] font-bold text-slate-300">
                <span>Active &amp; Recent Runs (<span x-text="filteredRuns().length">0</span>)</span>
                <a href="{{ $n8nStudioUrl }}/home/executions" target="_blank" rel="noopener" class="text-sky-300 hover:underline">Studio ↗</a>
            </div>
            <div class="flex-1 min-h-0 overflow-y-auto im-dark-scroll divide-y divide-white/5">
                <template x-for="run in filteredRuns()" :key="run.id">
                    <div @click="selectRun(run)"
                         :style="activeRun() && activeRun().id === run.id
                            ? 'background:linear-gradient(90deg,rgba(244,63,94,0.18),rgba(244,63,94,0.03));border-left:3px solid #f43f5e;'
                            : 'border-left:3px solid transparent;'"
                         class="px-3.5 py-3 hover:bg-white/5 transition cursor-pointer">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <div class="flex items-center gap-1.5 min-w-0">
                                <span x-show="run.done" class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                                <span x-show="run.running" class="w-2 h-2 rounded-full bg-amber-400 im-radar-amber shrink-0"></span>
                                <span x-show="run.failed" class="w-2 h-2 rounded-full bg-rose-500 shrink-0"></span>
                                <span class="text-xs font-extrabold text-white truncate" x-text="run.ref_id"></span>
                            </div>
                            <span class="text-xs font-black font-mono shrink-0"
                                  :style="run.done ? 'color:#34d399;' : (run.failed ? 'color:#fb7185;' : 'color:#fcd34d;')"
                                  x-text="run.progress + '%'"></span>
                        </div>
                        <div class="flex items-center justify-between gap-2 text-[10.5px] text-slate-400 mb-1.5">
                            <span class="truncate" x-text="(run.category || 'digital').toUpperCase() + ' · ' + run.workflow"></span>
                            <span class="font-mono shrink-0" x-text="liveSeconds(run)"></span>
                        </div>
                        <div class="h-1.5 rounded-full overflow-hidden" style="background:rgba(255,255,255,0.1);">
                            <div class="h-full rounded-full transition-all duration-500"
                                 :class="run.running ? 'im-bar-shimmer' : ''"
                                 :style="'width:' + run.progress + '%;background-color:' + (run.done ? '#10b981' : (run.failed ? '#f43f5e' : '#f59e0b'))"></div>
                        </div>
                    </div>
                </template>
                <div x-show="filteredRuns().length === 0" class="p-6 text-center text-xs text-slate-400">
                    No matching runs. Launch one below or click <strong>▶ Animate Steps</strong>.
                </div>
            </div>
        </aside>

        <!-- RIGHT: Spacious Full-Screen Interactive Workflow Canvas + Overall Percentage HUD -->
        <div class="flex-1 min-w-0 flex flex-col overflow-hidden">
            <!-- Overall Live Progress & Percentage HUD Bar inside the Canvas -->
            <div class="shrink-0 px-5 py-3.5 border-b border-white/10 flex flex-wrap items-center justify-between gap-4"
                 style="background:rgba(15,23,42,0.58);">
                <div class="flex items-center gap-4 min-w-0 flex-1">
                    <!-- Big Percentage Readout -->
                    <div class="px-3.5 py-2 rounded-xl shrink-0 text-center"
                         :style="overallPercent() >= 100
                            ? 'background:rgba(16,185,129,0.16);border:1px solid rgba(16,185,129,0.45);'
                            : 'background:rgba(245,158,11,0.16);border:1px solid rgba(245,158,11,0.45);'">
                        <div class="text-xl sm:text-2xl font-black font-mono leading-none"
                             :style="overallPercent() >= 100 ? 'color:#34d399;' : 'color:#fcd34d;'"
                             x-text="overallPercent() + '%'">0%</div>
                        <div class="text-[9px] font-extrabold uppercase tracking-wider text-slate-300 mt-0.5">Progress</div>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <div class="text-xs sm:text-sm font-extrabold text-white truncate">
                                <span x-text="activeRun() ? activeRun().ref_id : activeBlueprint().label"></span>
                                <span class="text-slate-400 font-normal text-xs ml-1.5" x-text="replaying ? '· Live Step Animation' : (activeRun() ? ('· ' + activeRun().stage) : '· Ready to launch')"></span>
                            </div>
                            <span class="text-xs font-mono text-slate-300 shrink-0" x-show="activeRun()" x-text="liveSeconds(activeRun()) + (activeRun()?.tokens ? ' · ' + Number(activeRun().tokens).toLocaleString() + ' tok' : '')"></span>
                        </div>
                        <div class="h-2.5 rounded-full overflow-hidden" style="background:rgba(255,255,255,0.1);">
                            <div class="h-full rounded-full transition-all duration-500"
                                 :class="(replaying || activeRun()?.running) ? 'im-bar-shimmer' : ''"
                                 :style="'width:' + overallPercent() + '%;background-color:' + (activeRun()?.failed ? '#f43f5e' : (overallPercent() >= 100 ? '#10b981' : '#f59e0b'))"></div>
                        </div>
                    </div>
                </div>

                <!-- Output Action Buttons for Active Run -->
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <template x-if="activeRun() && activeRun().preview_url">
                        <a :href="activeRun().preview_url" target="_blank" rel="noopener" style="background:#059669;color:#fff;text-decoration:none;" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold shadow-md">🌐 Live Preview ↗</a>
                    </template>
                    <template x-if="activeRun() && activeRun().manager_url">
                        <a :href="activeRun().manager_url" style="background:rgba(255,255,255,0.14);color:#fff;border:1px solid rgba(255,255,255,0.22);text-decoration:none;" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold">📁 File Manager</a>
                    </template>
                    <template x-if="activeRun() && activeRun().shop_url && activeRun().site_mode === 'ecommerce'">
                        <a :href="activeRun().shop_url" target="_blank" rel="noopener" style="background:#2563eb;color:#fff;text-decoration:none;" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold shadow-md">🛒 Shop ↗</a>
                    </template>
                    <template x-if="activeRun() && activeRun().download_url">
                        <a :href="activeRun().download_url" style="background:rgba(139,92,246,0.28);color:#ede9fe;border:1px solid rgba(167,139,250,0.45);text-decoration:none;" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold">⬇ .zip</a>
                    </template>
                    <template x-if="activeRun() && activeRun().doc_url">
                        <a :href="activeRun().doc_url" target="_blank" rel="noopener" style="background:rgba(255,255,255,0.12);color:#fff;border:1px solid rgba(255,255,255,0.22);text-decoration:none;" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold">📄 View Doc ↗</a>
                    </template>
                    <template x-if="activeRun() && activeRun().docx_url">
                        <a :href="activeRun().docx_url" style="background:rgba(56,189,248,0.18);color:#bae6fd;border:1px solid rgba(56,189,248,0.35);text-decoration:none;" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl text-xs font-bold">⬇ .docx</a>
                    </template>
                </div>
            </div>

            <!-- SPACIOUS 2-ROW INTERACTIVE WORKFLOW CANVAS (ALL 6 STEPS 100% VISIBLE, ZERO CUT-OFF!) -->
            <div class="flex-1 min-h-0 overflow-y-auto im-dark-scroll px-5 sm:px-8 py-6 flex flex-col justify-center gap-4">

                <!-- ROW 1: Steps 01 -> 02 -> 03 (or 01..04 for 4-step workflows) -->
                <div class="grid gap-4 items-center"
                     :style="row1Nodes().length === 4 ? 'grid-template-columns: 1fr 48px 1fr 48px 1fr 48px 1fr;' : 'grid-template-columns: 1fr 64px 1fr 64px 1fr;'">
                    <template x-for="(node, i) in row1Nodes()" :key="activeBlueprintKey() + '-r1-' + i">
                        <div class="contents">
                            <!-- Node Card -->
                            <div @click="selectedNodeIdx = (selectedNodeIdx === i ? null : i)"
                                 :class="[nodeState(i) === 'active' ? 'im-node-active' : '', selectedNodeIdx === i ? 'ring-2 ring-sky-400' : '']"
                                 :style="nodeState(i) === 'done'
                                    ? 'background:linear-gradient(155deg,rgba(16,185,129,0.18),rgba(15,23,42,0.92));border:1.5px solid rgba(16,185,129,0.7);'
                                    : (nodeState(i) === 'active'
                                        ? 'background:linear-gradient(155deg,rgba(245,158,11,0.24),rgba(15,23,42,0.95));border:1.5px solid #f59e0b;'
                                        : (nodeState(i) === 'failed'
                                            ? 'background:linear-gradient(155deg,rgba(244,63,94,0.24),rgba(15,23,42,0.95));border:1.5px solid #f43f5e;'
                                            : 'background:rgba(15,23,42,0.78);border:1.5px solid rgba(148,163,184,0.22);opacity:0.75;'))"
                                 class="relative rounded-2xl p-4 sm:p-5 transition-all duration-300 cursor-pointer hover:-translate-y-1">
                                <!-- Left/Right Ports -->
                                <span x-show="i > 0"
                                      :style="nodeState(i) === 'done' ? 'background:#10b981;' : (nodeState(i) === 'active' ? 'background:#f59e0b;' : 'background:#475569;')"
                                      style="position:absolute;left:-6px;top:50%;transform:translateY(-50%);width:12px;height:12px;border-radius:999px;border:2px solid #070b16;"></span>
                                <span x-show="i < row1Nodes().length - 1"
                                      :style="nodeState(i) === 'done' ? 'background:#10b981;' : (nodeState(i) === 'active' ? 'background:#f59e0b;' : 'background:#475569;')"
                                      style="position:absolute;right:-6px;top:50%;transform:translateY(-50%);width:12px;height:12px;border-radius:999px;border:2px solid #070b16;"></span>

                                <div class="flex items-center justify-between gap-2 mb-2.5">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xl leading-none" x-text="node.icon"></span>
                                        <span class="font-mono text-[11px] font-bold text-slate-400" x-text="'STEP ' + node.code"></span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-mono text-[11px] font-black"
                                              :style="nodeState(i) === 'done' ? 'color:#34d399;' : (nodeState(i) === 'active' ? 'color:#fcd34d;' : (nodeState(i) === 'failed' ? 'color:#fb7185;' : 'color:#64748b;'))"
                                              x-text="nodePercent(i) + '%'"></span>
                                        <span x-show="nodeState(i) === 'done'" style="background:#10b981;color:#052e16;" class="w-5 h-5 rounded-full inline-flex items-center justify-center text-[11px] font-black">✓</span>
                                        <span x-show="nodeState(i) === 'active'" class="inline-flex items-center justify-center w-5 h-5 rounded-full" style="background:rgba(245,158,11,0.25);color:#fbbf24;">
                                            <svg class="w-3.5 h-3.5 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" stroke-opacity="0.25"/><path d="M12 3a9 9 0 0 1 9 9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                                        </span>
                                        <span x-show="nodeState(i) === 'failed'" style="background:#f43f5e;color:#fff;" class="w-5 h-5 rounded-full inline-flex items-center justify-center text-[11px] font-black">✕</span>
                                    </div>
                                </div>

                                <div class="text-sm font-extrabold text-white" x-text="node.title"></div>
                                <div class="text-xs text-slate-300 mt-1 leading-relaxed" x-text="node.sub"></div>

                                <div class="mt-3 pt-2.5 border-t border-white/10">
                                    <div class="h-1.5 rounded-full overflow-hidden mb-1.5" style="background:rgba(255,255,255,0.1);">
                                        <div class="h-full rounded-full transition-all duration-500"
                                             :class="nodeState(i) === 'active' ? 'im-bar-shimmer' : ''"
                                             :style="'width:' + nodePercent(i) + '%;background-color:' + (nodeState(i) === 'done' ? '#10b981' : (nodeState(i) === 'failed' ? '#f43f5e' : '#f59e0b'))"></div>
                                    </div>
                                    <div class="flex items-center justify-between text-[10.5px] font-bold">
                                        <span :style="nodeState(i) === 'done' ? 'color:#34d399;' : (nodeState(i) === 'active' ? 'color:#fcd34d;' : (nodeState(i) === 'failed' ? 'color:#fb7185;' : 'color:#64748b;'))"
                                              x-text="nodeState(i) === 'done' ? 'Completed' : (nodeState(i) === 'active' ? 'Working now...' : (nodeState(i) === 'failed' ? 'QC Flagged' : 'Waiting'))"></span>
                                        <span class="font-mono text-slate-400" x-show="nodeState(i) === 'active'" x-text="replaying ? 'live' : liveSeconds(activeRun())"></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Animated Horizontal Wire between Row 1 Nodes -->
                            <div x-show="i < row1Nodes().length - 1" class="flex items-center">
                                <svg class="w-full h-10 overflow-visible" viewBox="0 0 80 40" preserveAspectRatio="none">
                                    <path d="M 0 20 C 26 20, 54 20, 80 20" fill="none"
                                          :stroke="edgeState(i, i + 1) === 'done' ? '#10b981' : (edgeState(i, i + 1) === 'active' ? '#f59e0b' : (edgeState(i, i + 1) === 'failed' ? '#f43f5e' : 'rgba(148,163,184,0.3)'))"
                                          :stroke-width="edgeState(i, i + 1) === 'pending' ? '2' : '3'"
                                          :class="edgeState(i, i + 1) === 'active' ? 'im-flow-dash' : ''"/>
                                    <circle x-show="edgeState(i, i + 1) === 'active'" r="4.5" fill="#fcd34d" filter="drop-shadow(0 0 6px #f59e0b)">
                                        <animateMotion dur="0.95s" repeatCount="indefinite" path="M 0 20 C 26 20, 54 20, 80 20" />
                                    </circle>
                                    <polygon points="73,14 80,20 73,26"
                                             :fill="edgeState(i, i + 1) === 'done' ? '#10b981' : (edgeState(i, i + 1) === 'active' ? '#f59e0b' : (edgeState(i, i + 1) === 'failed' ? '#f43f5e' : 'rgba(148,163,184,0.45)'))"/>
                                </svg>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- VERTICAL BRIDGE CONNECTOR (Row 1 Step 03 -> Row 2 Step 04) -->
                <div x-show="row2Nodes().length > 0" class="w-full h-10 flex items-center justify-center px-6">
                    <svg class="w-full h-10 overflow-visible" viewBox="0 0 1000 44" preserveAspectRatio="none">
                        <path d="M 840 0 C 840 24, 160 20, 160 44" fill="none"
                              :stroke="edgeState(2, 3) === 'done' ? '#10b981' : (edgeState(2, 3) === 'active' ? '#f59e0b' : (edgeState(2, 3) === 'failed' ? '#f43f5e' : 'rgba(148,163,184,0.28)'))"
                              :stroke-width="edgeState(2, 3) === 'pending' ? '2' : '3'"
                              :class="edgeState(2, 3) === 'active' ? 'im-flow-dash' : ''"/>
                        <circle x-show="edgeState(2, 3) === 'active'" r="5" fill="#fcd34d" filter="drop-shadow(0 0 8px #f59e0b)">
                            <animateMotion dur="1.3s" repeatCount="indefinite" path="M 840 0 C 840 24, 160 20, 160 44" />
                        </circle>
                        <polygon points="154,36 160,44 166,36"
                                 :fill="edgeState(2, 3) === 'done' ? '#10b981' : (edgeState(2, 3) === 'active' ? '#f59e0b' : (edgeState(2, 3) === 'failed' ? '#f43f5e' : 'rgba(148,163,184,0.45)'))"/>
                    </svg>
                </div>

                <!-- ROW 2: Steps 04 -> 05 -> 06 (100% visible, zero horizontal cutoff!) -->
                <div x-show="row2Nodes().length > 0"
                     class="grid gap-4 items-center"
                     :style="row2Nodes().length === 2 ? 'grid-template-columns: 1fr 64px 1fr;' : 'grid-template-columns: 1fr 64px 1fr 64px 1fr;'">
                    <template x-for="(node, j) in row2Nodes()" :key="activeBlueprintKey() + '-r2-' + j">
                        <div class="contents" x-data="{ get idx() { return j + 3; } }">
                            <!-- Node Card -->
                            <div @click="selectedNodeIdx = (selectedNodeIdx === idx ? null : idx)"
                                 :class="[nodeState(idx) === 'active' ? 'im-node-active' : '', selectedNodeIdx === idx ? 'ring-2 ring-sky-400' : '']"
                                 :style="nodeState(idx) === 'done'
                                    ? 'background:linear-gradient(155deg,rgba(16,185,129,0.18),rgba(15,23,42,0.92));border:1.5px solid rgba(16,185,129,0.7);'
                                    : (nodeState(idx) === 'active'
                                        ? 'background:linear-gradient(155deg,rgba(245,158,11,0.24),rgba(15,23,42,0.95));border:1.5px solid #f59e0b;'
                                        : (nodeState(idx) === 'failed'
                                            ? 'background:linear-gradient(155deg,rgba(244,63,94,0.24),rgba(15,23,42,0.95));border:1.5px solid #f43f5e;'
                                            : 'background:rgba(15,23,42,0.78);border:1.5px solid rgba(148,163,184,0.22);opacity:0.75;'))"
                                 class="relative rounded-2xl p-4 sm:p-5 transition-all duration-300 cursor-pointer hover:-translate-y-1">
                                <span x-show="j > 0"
                                      :style="nodeState(idx) === 'done' ? 'background:#10b981;' : (nodeState(idx) === 'active' ? 'background:#f59e0b;' : 'background:#475569;')"
                                      style="position:absolute;left:-6px;top:50%;transform:translateY(-50%);width:12px;height:12px;border-radius:999px;border:2px solid #070b16;"></span>
                                <span x-show="j < row2Nodes().length - 1"
                                      :style="nodeState(idx) === 'done' ? 'background:#10b981;' : (nodeState(idx) === 'active' ? 'background:#f59e0b;' : 'background:#475569;')"
                                      style="position:absolute;right:-6px;top:50%;transform:translateY(-50%);width:12px;height:12px;border-radius:999px;border:2px solid #070b16;"></span>

                                <div class="flex items-center justify-between gap-2 mb-2.5">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xl leading-none" x-text="node.icon"></span>
                                        <span class="font-mono text-[11px] font-bold text-slate-400" x-text="'STEP ' + node.code"></span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-mono text-[11px] font-black"
                                              :style="nodeState(idx) === 'done' ? 'color:#34d399;' : (nodeState(idx) === 'active' ? 'color:#fcd34d;' : (nodeState(idx) === 'failed' ? 'color:#fb7185;' : 'color:#64748b;'))"
                                              x-text="nodePercent(idx) + '%'"></span>
                                        <span x-show="nodeState(idx) === 'done'" style="background:#10b981;color:#052e16;" class="w-5 h-5 rounded-full inline-flex items-center justify-center text-[11px] font-black">✓</span>
                                        <span x-show="nodeState(idx) === 'active'" class="inline-flex items-center justify-center w-5 h-5 rounded-full" style="background:rgba(245,158,11,0.25);color:#fbbf24;">
                                            <svg class="w-3.5 h-3.5 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" stroke-opacity="0.25"/><path d="M12 3a9 9 0 0 1 9 9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                                        </span>
                                        <span x-show="nodeState(idx) === 'failed'" style="background:#f43f5e;color:#fff;" class="w-5 h-5 rounded-full inline-flex items-center justify-center text-[11px] font-black">✕</span>
                                    </div>
                                </div>

                                <div class="text-sm font-extrabold text-white" x-text="node.title"></div>
                                <div class="text-xs text-slate-300 mt-1 leading-relaxed" x-text="node.sub"></div>

                                <div class="mt-3 pt-2.5 border-t border-white/10">
                                    <div class="h-1.5 rounded-full overflow-hidden mb-1.5" style="background:rgba(255,255,255,0.1);">
                                        <div class="h-full rounded-full transition-all duration-500"
                                             :class="nodeState(idx) === 'active' ? 'im-bar-shimmer' : ''"
                                             :style="'width:' + nodePercent(idx) + '%;background-color:' + (nodeState(idx) === 'done' ? '#10b981' : (nodeState(idx) === 'failed' ? '#f43f5e' : '#f59e0b'))"></div>
                                    </div>
                                    <div class="flex items-center justify-between text-[10.5px] font-bold">
                                        <span :style="nodeState(idx) === 'done' ? 'color:#34d399;' : (nodeState(idx) === 'active' ? 'color:#fcd34d;' : (nodeState(idx) === 'failed' ? 'color:#fb7185;' : 'color:#64748b;'))"
                                              x-text="nodeState(idx) === 'done' ? 'Completed' : (nodeState(idx) === 'active' ? 'Working now...' : (nodeState(idx) === 'failed' ? 'QC Flagged' : 'Waiting'))"></span>
                                        <span class="font-mono text-slate-400" x-show="nodeState(idx) === 'active'" x-text="replaying ? 'live' : liveSeconds(activeRun())"></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Animated Horizontal Wire between Row 2 Nodes -->
                            <div x-show="j < row2Nodes().length - 1" class="flex items-center">
                                <svg class="w-full h-10 overflow-visible" viewBox="0 0 80 40" preserveAspectRatio="none">
                                    <path d="M 0 20 C 26 20, 54 20, 80 20" fill="none"
                                          :stroke="edgeState(idx, idx + 1) === 'done' ? '#10b981' : (edgeState(idx, idx + 1) === 'active' ? '#f59e0b' : (edgeState(idx, idx + 1) === 'failed' ? '#f43f5e' : 'rgba(148,163,184,0.3)'))"
                                          :stroke-width="edgeState(idx, idx + 1) === 'pending' ? '2' : '3'"
                                          :class="edgeState(idx, idx + 1) === 'active' ? 'im-flow-dash' : ''"/>
                                    <circle x-show="edgeState(idx, idx + 1) === 'active'" r="4.5" fill="#fcd34d" filter="drop-shadow(0 0 6px #f59e0b)">
                                        <animateMotion dur="0.95s" repeatCount="indefinite" path="M 0 20 C 26 20, 54 20, 80 20" />
                                    </circle>
                                    <polygon points="73,14 80,20 73,26"
                                             :fill="edgeState(idx, idx + 1) === 'done' ? '#10b981' : (edgeState(idx, idx + 1) === 'active' ? '#f59e0b' : (edgeState(idx, idx + 1) === 'failed' ? '#f43f5e' : 'rgba(148,163,184,0.45)'))"/>
                                </svg>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- ============================================================= -->
            <!-- 4. BOTTOM INSPECTOR & 1-CLICK LAUNCHER DOCK (INSIDE CANVAS!)  -->
            <!-- ============================================================= -->
            <div class="shrink-0 px-4 py-3 border-t border-white/10 flex flex-wrap items-center justify-between gap-3 text-xs"
                 style="background:rgba(7,11,22,0.92);">
                <div class="flex items-center gap-2.5 min-w-0 flex-1">
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black uppercase shrink-0" style="background:rgba(56,189,248,0.18);color:#7dd3fc;">
                        <span x-text="selectedNodeIdx !== null ? ('Step ' + activeBlueprint().nodes[selectedNodeIdx].code) : (launching ? 'Starting' : 'Inspector')"></span>
                    </span>
                    <span class="text-slate-300 truncate"
                          x-text="launching
                            ? 'Launching workflow — watching live steps illuminate across the canvas...'
                            : (selectedNodeIdx !== null
                                ? (activeBlueprint().nodes[selectedNodeIdx].title + ': ' + activeBlueprint().nodes[selectedNodeIdx].detail)
                                : 'Click any step node to inspect details, or pick any run on the left to load its live progress.')"></span>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline" @submit="launching = true; workflowFilter = 'website'; startReplay()">
                        @csrf
                        <input type="hidden" name="action_type" value="website_build">
                        <input type="hidden" name="site_mode" value="ecommerce">
                        <input type="hidden" name="build_engine" value="gemini_fast">
                        <button type="submit" style="background:linear-gradient(135deg,#ff6d5a,#ea4b71);color:#fff;border:0;" class="px-3 py-1.5 rounded-lg text-[11px] font-extrabold cursor-pointer shadow-sm">⚡ Launch Full E-Com</button>
                    </form>
                    <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline" @submit="launching = true; workflowFilter = 'website'; startReplay()">
                        @csrf
                        <input type="hidden" name="action_type" value="website_build">
                        <input type="hidden" name="site_mode" value="landing">
                        <input type="hidden" name="build_engine" value="gemini_fast">
                        <button type="submit" style="background:rgba(255,255,255,0.1);color:#fff;border:1px solid rgba(255,255,255,0.2);" class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold cursor-pointer">🎯 Launch Landing</button>
                    </form>
                    <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline" @submit="launching = true; workflowFilter = 'blog'; startReplay()">
                        @csrf
                        <input type="hidden" name="action_type" value="blog">
                        <input type="hidden" name="website_class" value="{{ $contentSchedule['class'] ?? 'Class 1' }}">
                        <input type="hidden" name="topic" value="What Contractors Should Know Before Buying a Stone Crusher ({{ now()->format('M d H:i') }})">
                        <input type="hidden" name="website" value="impossiblemachinery.com">
                        <button type="submit" style="background:rgba(255,255,255,0.1);color:#fff;border:1px solid rgba(255,255,255,0.2);" class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold cursor-pointer">📝 SEO Blog</button>
                    </form>
                    <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline" @submit="launching = true; workflowFilter = 'smm'; startReplay()">
                        @csrf
                        <input type="hidden" name="action_type" value="smm">
                        <input type="hidden" name="topic" value="7-Platform Heavy Equipment Promo {{ now()->format('M d H:i') }}">
                        <input type="hidden" name="model" value="IM-SC400 Stone Crusher">
                        <button type="submit" style="background:rgba(255,255,255,0.1);color:#fff;border:1px solid rgba(255,255,255,0.2);" class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold cursor-pointer">📣 7-Ch SMM</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
