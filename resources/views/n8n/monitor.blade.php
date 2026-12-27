@extends('layouts.app')
@section('title', 'n8n — Live Workflow Canvas & Monitor')
@section('page_title', 'Live Workflow Canvas & Monitor')

@section('content')
<div class="max-w-[1540px] mx-auto px-4 sm:px-6 py-5"
     x-data="{
        runs: [],
        workflowFilter: 'all',
        statusFilter: 'all',
        selectedRunId: null,
        selectedNodeIdx: null,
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
                    { code: '01', icon: '🚀', title: 'Start Website Build', sub: 'Brand, Domain, Class & Mode', detail: 'Validates brand name, target domain, site mode (Full-Menu E-Commerce or 1-Page Landing), and Ecwid / custom store script.' },
                    { code: '02', icon: '✨', title: 'Gemini AI / agy Engine', sub: 'Hero, Copy, Guides & FAQs', detail: 'Generates bespoke contractor-focused headlines, About Us, 3 Buying Guides, FAQs, and design palette tokens in seconds.' },
                    { code: '03', icon: '🚜', title: 'Front Products & Store', sub: '5-Photo Cards + See More → Script', detail: 'Attaches 5-photo featured front products with Quick Inspect modal and wires every See More button straight to the live store script.' },
                    { code: '04', icon: '🗂️', title: 'Multi-Page & Clean URL', sub: 'Home, Shop, Blog, About, .htaccess', detail: 'Renders full navigation pages (index.html, shop.html, blog.html, about.html, contact.html) and cleanUrls:true .htaccess rules.' },
                    { code: '05', icon: '🛡️', title: 'ZIP Package & QC', sub: 'Zero #!, Clean HTML & Archive', detail: 'Packages deployable WordPress theme or HTML/React .zip and verifies clean URLs, metadata, and zero script errors.' },
                    { code: '06', icon: '✅', title: 'Live Preview Ready', sub: 'Websites Gallery & Review Queue', detail: 'Publishes instant Live Preview URL, Shop Page URL, and downloadable .zip to Digital AI Hub.' }
                ]
            },
            blog: {
                label: 'SEO Blog & Google Docs Pipeline',
                icon: '📝',
                accent: '#8b5cf6',
                nodes: [
                    { code: '01', icon: '📋', title: 'Topic & SKU Specs', sub: 'Idempotency Key + Verified Specs', detail: 'Validates webhook secret, computes SHA-256 idempotency key, and fetches verified machinery specs from catalog.' },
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
                    // Auto-focus any currently running run if user hasn't pinned another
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
            const list = this.categoryRuns();
            if (this.statusFilter === 'running') return list.filter(r => r.running);
            if (this.statusFilter === 'done') return list.filter(r => r.done);
            if (this.statusFilter === 'failed') return list.filter(r => r.failed);
            return list;
        },

        activeRun() {
            const list = this.categoryRuns();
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

        nodeState(idx) {
            // 1-indexed step state: 'done' | 'active' | 'failed' | 'pending'
            const stepNum = idx + 1;
            const total = this.activeBlueprint().nodes.length;
            if (this.replaying) {
                if (this.replayStep > stepNum) return 'done';
                if (this.replayStep === stepNum) return 'active';
                return 'pending';
            }
            const r = this.activeRun();
            if (!r) return stepNum === 1 ? 'pending' : 'pending';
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

        edgeState(idx) {
            const left = this.nodeState(idx);
            const right = this.nodeState(idx + 1);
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
            if (this.workflowFilter !== 'all' && run.category && run.category !== this.workflowFilter) {
                this.workflowFilter = run.category;
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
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
            }, 950);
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
     }">
    @include('n8n.partials.nav')

    <!-- 1. WORKFLOW FILTER BAR (Choose Website Building, SEO Blogs, Social Media, QC, Creative, Product) -->
    <div class="n8n-card p-3.5 mb-4 flex flex-wrap items-center justify-between gap-3 im-card-enter">
        <div class="flex flex-wrap items-center gap-1.5">
            <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 mr-1.5">Canvas Filter:</span>
            @foreach([
                ['key' => 'all',      'icon' => '⚡', 'label' => 'All Work'],
                ['key' => 'website',  'icon' => '🌐', 'label' => 'Website Building'],
                ['key' => 'blog',     'icon' => '📝', 'label' => 'SEO Blogs'],
                ['key' => 'smm',      'icon' => '📣', 'label' => 'Social Media (7-Ch)'],
                ['key' => 'qc',       'icon' => '🔍', 'label' => 'Website QC'],
                ['key' => 'creative', 'icon' => '🎨', 'label' => 'Graphic & Video'],
                ['key' => 'product',  'icon' => '📦', 'label' => 'Product Launch'],
            ] as $wf)
                <button type="button"
                        @click="selectWorkflowFilter('{{ $wf['key'] }}')"
                        :style="workflowFilter === '{{ $wf['key'] }}'
                            ? 'background:linear-gradient(135deg,#ff6d5a,#ea4b71);color:#ffffff;box-shadow:0 6px 16px -4px rgba(234,75,113,0.45);border:1px solid transparent;'
                            : 'background:#f8fafc;color:#334155;border:1px solid #e2e8f0;'"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer">
                    <span>{{ $wf['icon'] }}</span>
                    <span>{{ $wf['label'] }}</span>
                    <span :style="workflowFilter === '{{ $wf['key'] }}' ? 'background:rgba(255,255,255,0.22);color:#fff;' : 'background:#e2e8f0;color:#475569;'"
                          class="px-1.5 py-0.5 rounded-full text-[10px] font-black"
                          x-text="countByCategory('{{ $wf['key'] }}')">0</span>
                </button>
            @endforeach
        </div>

        <div class="flex items-center gap-2">
            <button type="button" @click="replaying ? stopReplay() : startReplay()" class="n8n-btn-secondary text-xs">
                <span x-text="replaying ? '⏹ Stop Preview' : '▶ Animate Steps'"></span>
            </button>
            <button type="button" @click="autoRefresh = !autoRefresh" class="n8n-btn-secondary text-xs">
                <span x-text="autoRefresh ? '⏸ Pause (3s)' : '▶ Resume'"></span>
            </button>
            <button type="button" @click="fetchStatus()" class="n8n-btn-secondary text-xs">
                <span x-text="loading ? '↻...' : '↻ Sync'"></span>
            </button>
        </div>
    </div>

    <!-- 2. LIVE INTERACTIVE WORKFLOW CANVAS (n8n Studio Dotted Grid + Curved Animated Bezier Wires + Glowing Nodes) -->
    <div class="rounded-2xl overflow-hidden border border-slate-800 shadow-xl mb-5 im-card-enter im-canvas-grid text-white">
        <!-- Canvas Top HUD -->
        <div class="px-5 py-3.5 border-b border-white/10 flex flex-wrap items-center justify-between gap-3" style="background:rgba(9,14,28,0.72);backdrop-filter:blur(10px);">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg shrink-0"
                     :style="'background:' + activeBlueprint().accent + '25;border:1px solid ' + activeBlueprint().accent + '70;'"
                     x-text="activeBlueprint().icon">🌐</div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h2 class="text-sm sm:text-base font-extrabold tracking-tight text-white" x-text="activeBlueprint().label">Website Building Pipeline</h2>
                        <template x-if="replaying">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase" style="background:rgba(245,158,11,0.2);color:#fcd34d;border:1px solid rgba(245,158,11,0.45);">
                                <span class="im-radar-amber" style="width:6px;height:6px;border-radius:999px;background:#f59e0b;display:inline-block;"></span>
                                SIMULATING STEP <span x-text="replayStep"></span> / <span x-text="activeBlueprint().nodes.length"></span>
                            </span>
                        </template>
                        <template x-if="!replaying && activeRun() && activeRun().running">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase" style="background:rgba(245,158,11,0.2);color:#fcd34d;border:1px solid rgba(245,158,11,0.45);">
                                <span class="im-radar-amber" style="width:6px;height:6px;border-radius:999px;background:#f59e0b;display:inline-block;"></span>
                                LIVE RUNNING · <span x-text="activeRun().progress + '%'"></span> · <span x-text="liveSeconds(activeRun())"></span>
                            </span>
                        </template>
                        <template x-if="!replaying && activeRun() && activeRun().done">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase" style="background:rgba(16,185,129,0.2);color:#6ee7b7;border:1px solid rgba(16,185,129,0.45);">
                                <span class="im-radar-green" style="width:6px;height:6px;border-radius:999px;background:#10b981;display:inline-block;"></span>
                                COMPLETED · <span x-text="liveSeconds(activeRun())"></span>
                            </span>
                        </template>
                        <template x-if="!replaying && activeRun() && activeRun().failed">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase" style="background:rgba(244,63,94,0.2);color:#fda4af;border:1px solid rgba(244,63,94,0.45);">
                                ✕ QC FLAG / ERROR
                            </span>
                        </template>
                        <template x-if="!replaying && !activeRun()">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase" style="background:rgba(148,163,184,0.18);color:#cbd5e1;">
                                READY · NO RUNS IN THIS FILTER YET
                            </span>
                        </template>
                    </div>
                    <div class="text-[11px] text-slate-300 mt-0.5 flex flex-wrap items-center gap-2">
                        <span x-show="activeRun()">Target: <strong class="font-mono text-white" x-text="activeRun()?.ref_id || '—'"></strong></span>
                        <span x-show="activeRun()">· Stage: <strong class="text-sky-300" x-text="activeRun()?.stage || 'Ready'"></strong></span>
                        <span>· Sync: <span class="font-mono text-emerald-300" x-text="checkedAt"></span></span>
                    </div>
                </div>
            </div>

            <!-- Quick Action Links for the Currently Selected Canvas Run -->
            <div class="flex flex-wrap items-center gap-2">
                <template x-if="activeRun() && activeRun().preview_url">
                    <a :href="activeRun().preview_url" target="_blank" rel="noopener"
                       style="background:#059669;color:#fff;text-decoration:none;"
                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold shadow-sm">
                        🌐 Live Preview ↗
                    </a>
                </template>
                <template x-if="activeRun() && activeRun().shop_url && activeRun().site_mode === 'ecommerce'">
                    <a :href="activeRun().shop_url" target="_blank" rel="noopener"
                       style="background:#2563eb;color:#fff;text-decoration:none;"
                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold shadow-sm">
                        🛒 Shop Store ↗
                    </a>
                </template>
                <template x-if="activeRun() && activeRun().download_url">
                    <a :href="activeRun().download_url"
                       style="background:rgba(139,92,246,0.22);color:#ddd6fe;border:1px solid rgba(167,139,250,0.45);text-decoration:none;"
                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold">
                        ⬇ .zip
                    </a>
                </template>
                <template x-if="activeRun() && activeRun().doc_url">
                    <a :href="activeRun().doc_url" target="_blank" rel="noopener"
                       style="background:rgba(255,255,255,0.12);color:#fff;border:1px solid rgba(255,255,255,0.2);text-decoration:none;"
                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold">
                        📄 View Doc ↗
                    </a>
                </template>
            </div>
        </div>

        <!-- Visual Node-Graph Canvas Area -->
        <div class="px-5 py-8 overflow-x-auto">
            <div class="flex items-center justify-between min-w-[980px] gap-0">
                <template x-for="(node, idx) in activeBlueprint().nodes" :key="activeBlueprintKey() + '-' + idx">
                    <div class="flex items-center flex-1 last:flex-none">
                        <!-- Workflow Node Card -->
                        <div @click="selectedNodeIdx = (selectedNodeIdx === idx ? null : idx)"
                             :class="[
                                nodeState(idx) === 'active' ? 'im-node-active' : '',
                                selectedNodeIdx === idx ? 'ring-2 ring-sky-400' : ''
                             ]"
                             :style="nodeState(idx) === 'done'
                                ? 'background:linear-gradient(160deg,rgba(16,185,129,0.16),rgba(15,23,42,0.92));border:1.5px solid rgba(16,185,129,0.65);'
                                : (nodeState(idx) === 'active'
                                    ? 'background:linear-gradient(160deg,rgba(245,158,11,0.22),rgba(15,23,42,0.95));border:1.5px solid #f59e0b;'
                                    : (nodeState(idx) === 'failed'
                                        ? 'background:linear-gradient(160deg,rgba(244,63,94,0.22),rgba(15,23,42,0.95));border:1.5px solid #f43f5e;'
                                        : 'background:rgba(15,23,42,0.78);border:1.5px solid rgba(148,163,184,0.22);opacity:0.74;'))"
                             class="relative w-[178px] shrink-0 rounded-2xl p-3.5 transition-all duration-300 cursor-pointer hover:-translate-y-1">

                            <!-- Left Input Port -->
                            <span x-show="idx > 0"
                                  :style="nodeState(idx) === 'done' ? 'background:#10b981;border-color:#ecfdf5;' : (nodeState(idx) === 'active' ? 'background:#f59e0b;border-color:#fef3c7;' : 'background:#475569;border-color:#0f172a;')"
                                  style="position:absolute;left:-6px;top:50%;transform:translateY(-50%);width:11px;height:11px;border-radius:999px;border:2px solid;"></span>

                            <!-- Right Output Port -->
                            <span x-show="idx < activeBlueprint().nodes.length - 1"
                                  :style="nodeState(idx) === 'done' ? 'background:#10b981;border-color:#ecfdf5;' : (nodeState(idx) === 'active' ? 'background:#f59e0b;border-color:#fef3c7;' : 'background:#475569;border-color:#0f172a;')"
                                  style="position:absolute;right:-6px;top:50%;transform:translateY(-50%);width:11px;height:11px;border-radius:999px;border:2px solid;"></span>

                            <!-- Node Header Row -->
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-base leading-none" x-text="node.icon"></span>
                                    <span class="font-mono text-[10px] font-bold text-slate-400" x-text="'STEP ' + node.code"></span>
                                </div>
                                <!-- State Badge -->
                                <span x-show="nodeState(idx) === 'done'" style="background:#10b981;color:#052e16;" class="w-5 h-5 rounded-full inline-flex items-center justify-center text-[11px] font-black">✓</span>
                                <span x-show="nodeState(idx) === 'active'" class="inline-flex items-center justify-center w-5 h-5 rounded-full" style="background:rgba(245,158,11,0.25);color:#fbbf24;">
                                    <svg class="w-3.5 h-3.5 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" stroke-opacity="0.25"/><path d="M12 3a9 9 0 0 1 9 9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                                </span>
                                <span x-show="nodeState(idx) === 'failed'" style="background:#f43f5e;color:#fff;" class="w-5 h-5 rounded-full inline-flex items-center justify-center text-[11px] font-black">✕</span>
                                <span x-show="nodeState(idx) === 'pending'" style="background:rgba(148,163,184,0.2);color:#94a3b8;" class="w-5 h-5 rounded-full inline-flex items-center justify-center text-[10px] font-bold">•</span>
                            </div>

                            <!-- Node Title & Subtitle -->
                            <div class="text-xs font-extrabold text-white leading-snug" x-text="node.title"></div>
                            <div class="text-[10.5px] text-slate-300 mt-1 leading-snug line-clamp-2" x-text="node.sub"></div>

                            <!-- Node Mini Progress Footer -->
                            <div class="mt-2.5 pt-2 border-t border-white/10 flex items-center justify-between text-[10px] font-bold">
                                <span :style="nodeState(idx) === 'done' ? 'color:#34d399;' : (nodeState(idx) === 'active' ? 'color:#fbbf24;' : (nodeState(idx) === 'failed' ? 'color:#fb7185;' : 'color:#64748b;'))"
                                      x-text="nodeState(idx) === 'done' ? 'Completed' : (nodeState(idx) === 'active' ? 'Working now...' : (nodeState(idx) === 'failed' ? 'QC Flagged' : 'Waiting'))"></span>
                                <span class="font-mono text-slate-400" x-show="nodeState(idx) === 'active'" x-text="replaying ? 'sim' : liveSeconds(activeRun())"></span>
                            </div>
                        </div>

                        <!-- Animated SVG Wire Connector to Next Node -->
                        <div x-show="idx < activeBlueprint().nodes.length - 1" class="flex-1 min-w-[38px] px-0.5 flex items-center">
                            <svg class="w-full h-10 overflow-visible" viewBox="0 0 80 40" preserveAspectRatio="none">
                                <!-- Base Wire -->
                                <path d="M 0 20 C 26 20, 54 20, 80 20"
                                      fill="none"
                                      :stroke="edgeState(idx) === 'done' ? '#10b981' : (edgeState(idx) === 'active' ? '#f59e0b' : (edgeState(idx) === 'failed' ? '#f43f5e' : 'rgba(148,163,184,0.32)'))"
                                      :stroke-width="edgeState(idx) === 'pending' ? '2' : '3'"
                                      :class="edgeState(idx) === 'active' ? 'im-flow-dash' : ''"/>
                                <!-- Glowing Traveling Data Orb on Active or Done Flow -->
                                <circle x-show="edgeState(idx) === 'active'" r="4.5" fill="#fcd34d" filter="drop-shadow(0 0 6px #f59e0b)">
                                    <animateMotion dur="1.05s" repeatCount="indefinite" path="M 0 20 C 26 20, 54 20, 80 20" />
                                </circle>
                                <circle x-show="edgeState(idx) === 'done' && !replaying && runningCount > 0" r="3" fill="#34d399">
                                    <animateMotion dur="2.2s" repeatCount="indefinite" path="M 0 20 C 26 20, 54 20, 80 20" />
                                </circle>
                                <!-- Arrow Head -->
                                <polygon points="74,15 80,20 74,25"
                                         :fill="edgeState(idx) === 'done' ? '#10b981' : (edgeState(idx) === 'active' ? '#f59e0b' : (edgeState(idx) === 'failed' ? '#f43f5e' : 'rgba(148,163,184,0.45)'))"/>
                            </svg>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Canvas Bottom Step Inspector & Quick Launcher -->
        <div class="px-5 py-3 border-t border-white/10 flex flex-wrap items-center justify-between gap-3 text-xs" style="background:rgba(15,23,42,0.86);">
            <div class="flex items-center gap-2.5 min-w-0 flex-1">
                <span class="px-2 py-0.5 rounded-md text-[10px] font-black uppercase shrink-0" style="background:rgba(56,189,248,0.18);color:#7dd3fc;">
                    <span x-text="selectedNodeIdx !== null ? ('Step ' + activeBlueprint().nodes[selectedNodeIdx].code + ' Inspector') : 'Tip'"></span>
                </span>
                <span class="text-slate-300 truncate"
                      x-text="selectedNodeIdx !== null
                        ? (activeBlueprint().nodes[selectedNodeIdx].title + ' — ' + activeBlueprint().nodes[selectedNodeIdx].detail)
                        : 'Click any node on the canvas to inspect its step details, or click any run below to watch its live progress here.'"></span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline" @submit="launching = true; workflowFilter = 'website'; startReplay()">
                    @csrf
                    <input type="hidden" name="action_type" value="website_build">
                    <input type="hidden" name="site_mode" value="ecommerce">
                    <input type="hidden" name="build_engine" value="gemini_fast">
                    <button type="submit" class="n8n-btn-primary text-[11px] !py-1.5">⚡ Launch Full E-Com Site</button>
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
                    <button type="submit" style="background:rgba(255,255,255,0.1);color:#fff;border:1px solid rgba(255,255,255,0.2);" class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold cursor-pointer">📝 Run SEO Blog</button>
                </form>
                <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline" @submit="launching = true; workflowFilter = 'smm'; startReplay()">
                    @csrf
                    <input type="hidden" name="action_type" value="smm">
                    <input type="hidden" name="topic" value="7-Platform Heavy Equipment Promo {{ now()->format('M d H:i') }}">
                    <input type="hidden" name="model" value="IM-SC400 Stone Crusher">
                    <button type="submit" style="background:rgba(255,255,255,0.1);color:#fff;border:1px solid rgba(255,255,255,0.2);" class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold cursor-pointer">📣 Run 7-Ch SMM</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Animated Launch Toast -->
    <div x-show="launching" x-cloak class="mb-4 px-4 py-3 rounded-xl flex items-center gap-3 text-xs font-bold im-card-enter" style="background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;">
        <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" stroke-opacity="0.25"/><path d="M12 2a10 10 0 0 1 10 10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
        <span>Workflow started! Watch the canvas steps illuminate in real time above...</span>
    </div>

    <!-- 3. Compact Live KPI Strip -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mb-5">
        <div class="n8n-kpi-tile" style="background:#fffbeb;border-color:#fde68a;">
            <div class="text-[11px] font-bold flex items-center gap-1.5" style="color:#b45309;">
                <span :class="runningCount > 0 ? 'im-radar-amber' : ''" style="width:7px;height:7px;border-radius:999px;background:#f59e0b;display:inline-block;"></span>
                Running Now
            </div>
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
            <div class="text-[10px] text-indigo-600 font-semibold"><a href="{{ route('n8n.digital', ['tab' => 'queue']) }}" style="text-decoration:none;color:inherit;">Open Review Queue →</a></div>
        </div>
        <div class="n8n-kpi-tile">
            <div class="text-[11px] font-bold text-slate-500">Schedule (Cambodia)</div>
            <div class="text-lg font-black text-indigo-600 mt-1">19:00 UTC+7</div>
            <div class="text-[10px] font-mono text-slate-400">Site Factory · Social Hub</div>
        </div>
    </div>

    <!-- 4. Filtered Live Runs History (Click any row to load it onto the Workflow Canvas above!) -->
    <div class="n8n-card overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <h3 class="text-sm font-extrabold text-slate-900 dark:text-white mr-2">
                    Recent Runs <span class="text-slate-400 font-semibold" x-text="workflowFilter === 'all' ? '(All Work)' : '(' + activeBlueprint().label + ')'"></span>
                </h3>
                <div class="n8n-seg-bar">
                    <button type="button" @click="statusFilter = 'all'" :class="statusFilter === 'all' ? 'is-active' : ''" class="n8n-seg-btn">All (<span x-text="categoryRuns().length"></span>)</button>
                    <button type="button" @click="statusFilter = 'running'" :class="statusFilter === 'running' ? 'is-active' : ''" class="n8n-seg-btn">⏳ Running</button>
                    <button type="button" @click="statusFilter = 'done'" :class="statusFilter === 'done' ? 'is-active' : ''" class="n8n-seg-btn">✓ Done</button>
                    <button type="button" @click="statusFilter = 'failed'" :class="statusFilter === 'failed' ? 'is-active' : ''" class="n8n-seg-btn">✕ Failed</button>
                </div>
            </div>
            <a href="{{ $n8nStudioUrl }}/home/executions" target="_blank" rel="noopener" class="n8n-btn-secondary text-xs" style="text-decoration:none;">
                Open n8n Studio Executions ↗
            </a>
        </div>

        <div class="divide-y divide-slate-100 dark:divide-slate-800">
            <template x-for="run in filteredRuns()" :key="run.id">
                <div @click="selectRun(run)"
                     :style="activeRun() && activeRun().id === run.id ? 'background:rgba(244,63,94,0.05);border-left:4px solid #ea4b71;' : 'border-left:4px solid transparent;'"
                     class="p-4 sm:px-5 hover:bg-slate-50/80 dark:hover:bg-slate-900/50 transition cursor-pointer">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span x-show="run.done" style="background:#d1fae5;color:#047857;" class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase">✓ DONE</span>
                            <span x-show="run.running" style="background:#fef3c7;color:#b45309;" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase">
                                <span class="im-radar-amber" style="width:6px;height:6px;border-radius:999px;background:#d97706;display:inline-block;"></span>
                                RUNNING
                            </span>
                            <span x-show="run.failed" style="background:#ffe4e6;color:#be123c;" class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase">✕ FAILED</span>

                            <span style="background:#f1f5f9;color:#334155;" class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase" x-text="run.category || 'digital'"></span>
                            <span x-show="run.site_mode" style="background:#ede9fe;color:#6d28d9;" class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase" x-text="run.site_mode === 'landing' ? 'Landing' : 'Full E-Com'"></span>
                            <span class="text-xs font-extrabold text-slate-900 dark:text-white" x-text="run.workflow"></span>
                            <span class="text-xs font-mono text-slate-500" x-text="run.ref_id"></span>
                        </div>
                        <div class="flex items-center gap-3 text-[11px] font-mono text-slate-500">
                            <span x-show="activeRun() && activeRun().id === run.id" class="px-2 py-0.5 rounded-full text-[10px] font-sans font-bold" style="background:#fff1f2;color:#be123c;">● Viewing in Canvas</span>
                            <span x-text="run.time"></span>
                            <span class="font-bold text-slate-700 dark:text-slate-200" x-text="liveSeconds(run)"></span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex-1 h-2 rounded-full overflow-hidden" style="background:#e2e8f0;">
                            <div class="h-full rounded-full transition-all duration-500"
                                 :class="run.running ? 'im-bar-shimmer' : ''"
                                 :style="'width:' + run.progress + '%;background-color:' + (run.done ? '#10b981' : (run.failed ? '#e11d48' : '#f59e0b'))"></div>
                        </div>
                        <span class="text-[11px] font-black w-10 text-right"
                              :style="'color:' + (run.done ? '#047857' : (run.failed ? '#be123c' : '#b45309'))"
                              x-text="run.progress + '%'"></span>
                        <span class="text-[11px] font-semibold text-slate-500 min-w-[160px] text-right truncate" x-text="run.stage"></span>
                    </div>

                    <div x-show="run.done || run.failed" class="mt-2.5 flex flex-wrap items-center gap-2" @click.stop>
                        <a x-show="run.preview_url" :href="run.preview_url" target="_blank" rel="noopener" style="background:#059669;color:#fff;text-decoration:none;" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold">🌐 Live Preview ↗</a>
                        <a x-show="run.shop_url && run.site_mode === 'ecommerce'" :href="run.shop_url" target="_blank" rel="noopener" style="background:#2563eb;color:#fff;text-decoration:none;" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold">🛒 Shop ↗</a>
                        <a x-show="run.download_url" :href="run.download_url" style="background:#f5f3ff;color:#6d28d9;border:1px solid #ddd6fe;text-decoration:none;" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold">⬇ .zip</a>
                        <a x-show="run.doc_url" :href="run.doc_url" target="_blank" rel="noopener" style="background:#0f172a;color:#fff;text-decoration:none;" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold">📄 Doc ↗</a>
                        <a x-show="run.result_url" :href="run.result_url" style="background:#f8fafc;color:#334155;border:1px solid #cbd5e1;text-decoration:none;" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold">Review →</a>
                    </div>
                </div>
            </template>

            <div x-show="filteredRuns().length === 0" class="p-10 text-center text-sm text-slate-400">
                No runs in this workflow filter yet. Use the quick-launch buttons in the canvas bar above or click <strong>▶ Animate Steps</strong> to preview the workflow flow!
            </div>
        </div>
    </div>
</div>
@endsection
