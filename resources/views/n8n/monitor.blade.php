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
    @keyframes im-water-ltr {
        from { background-position: 0% 50%; }
        to { background-position: 200% 50%; }
    }
    @keyframes im-water-rtl {
        from { background-position: 200% 50%; }
        to { background-position: 0% 50%; }
    }
    @keyframes im-water-ttb {
        from { background-position: 50% 0%; }
        to { background-position: 50% 200%; }
    }
    @keyframes im-drop-ltr {
        0% { left: -10px; opacity: 0; }
        15% { opacity: 1; }
        85% { opacity: 1; }
        100% { left: calc(100% + 4px); opacity: 0; }
    }
    @keyframes im-drop-rtl {
        0% { left: calc(100% + 4px); opacity: 0; }
        15% { opacity: 1; }
        85% { opacity: 1; }
        100% { left: -10px; opacity: 0; }
    }
    @keyframes im-drop-ttb {
        0% { top: -8px; opacity: 0; }
        15% { opacity: 1; }
        85% { opacity: 1; }
        100% { top: calc(100% + 4px); opacity: 0; }
    }
    @keyframes im-node-pulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.52), 0 14px 36px -10px rgba(239, 68, 68, 0.45); }
        50% { box-shadow: 0 0 0 8px rgba(239, 68, 68, 0), 0 18px 42px -8px rgba(244, 63, 94, 0.6); }
    }
    .im-radar-green { animation: im-radar 1.8s infinite; }
    .im-radar-amber { animation: im-radar-amber 1.35s infinite; }
    .im-node-active { animation: im-node-pulse 1.6s ease-in-out infinite; }
    .im-bar-shimmer {
        background-image: linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.45) 50%, rgba(255,255,255,0) 100%);
        background-size: 240px 100%;
        animation: im-shimmer 1.25s linear infinite;
    }

    /* Sleek Glass Flow Ropes (Red Flow Path Strictly Up To Last Progress · Static When Settled!) */
    .im-rope-h {
        position: relative;
        height: 8px;
        width: 100%;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.92);
        border: 1px solid rgba(148, 163, 184, 0.2);
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.7);
        overflow: hidden;
    }
    .im-rope-v {
        position: relative;
        width: 8px;
        height: 28px;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.92);
        border: 1px solid rgba(148, 163, 184, 0.2);
        box-shadow: inset 1px 0 3px rgba(0, 0, 0, 0.7);
        overflow: hidden;
    }
    .im-liquid-h {
        position: absolute;
        inset: 1px 0;
        border-radius: 999px;
        background-size: 200% 100%;
    }
    .im-liquid-v {
        position: absolute;
        inset: 0 1px;
        border-radius: 999px;
        background-size: 100% 200%;
    }
    /* Solid Calm Red Flow Path (Reached / Passed — NO endless animation!) */
    .im-liquid-done-h {
        background: linear-gradient(90deg, #b91c1c 0%, #ef4444 50%, #f43f5e 100%);
        box-shadow: 0 0 8px rgba(239, 68, 68, 0.48);
    }
    .im-liquid-done-v {
        background: linear-gradient(180deg, #b91c1c 0%, #ef4444 50%, #f43f5e 100%);
        box-shadow: 0 0 8px rgba(239, 68, 68, 0.48);
    }
    /* Active Frontier Red Flow (ONLY animates when actively running or replaying!) */
    .im-liquid-active-h {
        background-image: linear-gradient(90deg, #dc2626 0%, #ef4444 25%, #ff8a7a 50%, #f43f5e 75%, #dc2626 100%);
        box-shadow: 0 0 12px rgba(244, 63, 94, 0.8);
    }
    .im-liquid-active-v {
        background-image: linear-gradient(180deg, #dc2626 0%, #ef4444 25%, #ff8a7a 50%, #f43f5e 75%, #dc2626 100%);
        box-shadow: 0 0 12px rgba(244, 63, 94, 0.8);
    }
    .im-liquid-failed-h {
        background: linear-gradient(90deg, #991b1b, #ef4444);
        box-shadow: 0 0 10px rgba(239, 68, 68, 0.65);
    }
    .im-flow-ltr-fast { animation: im-water-ltr 0.78s linear infinite; }
    .im-flow-rtl-fast { animation: im-water-rtl 0.78s linear infinite; }
    .im-flow-ttb-fast { animation: im-water-ttb 0.72s linear infinite; }

    .im-bead-h {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 14px;
        height: 4px;
        border-radius: 999px;
        background: radial-gradient(circle, #ffffff 20%, #fecdd3 70%, transparent 100%);
        box-shadow: 0 0 8px #fb7185;
        pointer-events: none;
    }
    .im-bead-v {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        width: 4px;
        height: 12px;
        border-radius: 999px;
        background: radial-gradient(circle, #ffffff 20%, #fecdd3 70%, transparent 100%);
        box-shadow: 0 0 8px #fb7185;
        pointer-events: none;
    }
    .im-bead-ltr-fast { animation: im-drop-ltr 0.72s linear infinite; }
    .im-bead-rtl-fast { animation: im-drop-rtl 0.72s linear infinite; }
    .im-bead-ttb-fast { animation: im-drop-ttb 0.65s linear infinite; }

    /* Cable Socket Ports (Strictly rendered ONLY on connected box edges via x-if!) */
    .im-socket {
        position: absolute;
        width: 11px;
        height: 11px;
        border-radius: 999px;
        border: 2px solid #060a14;
        z-index: 5;
        transition: background 200ms ease, box-shadow 200ms ease;
    }
    .im-canvas-bg {
        background-color: #060a14;
        background-image:
            radial-gradient(rgba(148, 163, 184, 0.19) 1px, transparent 1px),
            radial-gradient(circle at 14% 16%, rgba(56, 189, 248, 0.14), transparent 38%),
            radial-gradient(circle at 86% 82%, rgba(16, 185, 129, 0.12), transparent 44%);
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
        selectedByPart: {},
        selectedNodeKey: null,
        fullscreen: false,
        showRunsRail: localStorage.getItem('im-monitor-runs-rail') === '1',
        waterFlowOn: localStorage.getItem('im-monitor-water-flow') !== '0',
        replaying: false,
        replayStep: 0,
        replayPct: 0,
        replayTimer: null,
        runningCount: 0,
        doneToday: 0,
        failedToday: 0,
        queuedJobs: 0,
        pendingDrafts: 0,
        checkedAt: '--:--:--',
        tickOffset: 0,
        liveFrac: 0,
        loading: false,
        launching: false,
        autoRefresh: true,
        etag: '',
        clientMs: 0,
        cacheHit: false,
        pollTimer: null,

        blueprints: {
            website: {
                label: 'Website Building Pipeline (9 Stages)',
                icon: '🌐',
                accent: '#06b6d4',
                nodes: [
                    { code: '01', icon: '🚀', title: 'Start & Allocate webN', sub: 'Assign web1, web2... + Lock Config', detail: 'Allocates next sequential folder name (web1, web2, web3...) and initializes website workspace.' },
                    { code: '02', icon: '🧩', title: 'Select Platform & Mode', sub: 'Framework or WP · E-Com / Landing', detail: 'Configures Framework vs WordPress + Plugins architecture and Full-Menu E-Commerce vs 1-Page Landing mode.' },
                    { code: '03', icon: '✨', title: 'Gemini AI Copy & SEO', sub: 'Hero, About, Buying Guides & FAQs', detail: 'Calls Gemini 2.5 Flash API to generate contractor-focused headlines, guides, and metadata in seconds.' },
                    { code: '04', icon: '🎨', title: 'Design Theme & Motion', sub: 'Archetype Palette, Fonts & Animations', detail: 'Applies chosen industrial design archetype, typography, glass navigation, and smooth UI animations.' },
                    { code: '05', icon: '🚜', title: 'Front Products Gallery', sub: '5-Photo Cards + Quick Inspect Modal', detail: 'Builds featured front-page product cards with 5 interactive angles, verified specs, and modal preview.' },
                    { code: '06', icon: '🛒', title: 'Wire See More → Store', sub: 'Ecwid Clean-URL or Custom Script', detail: 'Connects every See More button directly to shop.html or inline store script with cleanUrls:true (zero #!).' },
                    { code: '07', icon: '🔌', title: 'Multi-Page & WP Plugins', sub: 'Shop/Blog/About + Bundled Plugins', detail: 'Generates all menu pages plus WordPress theme, custom im-machinery-showcase plugin & plugin manifest.' },
                    { code: '08', icon: '🗄️', title: 'SQL Database & QC Check', sub: 'schema.sql + Clean-URL & HTML Audit', detail: 'Generates database/schema.sql (+ wordpress_seed.sql), validates HTML/escaping, and writes .htaccess rules.' },
                    { code: '09', icon: '✅', title: 'ZIP & File Manager Ready', sub: 'Code+DB .zip + Live Preview URL', detail: 'Packages full Code + SQL Database .zip and publishes live preview + interactive File Manager.' }
                ]
            },
            blog: {
                label: 'Standard SEO Blog Pipeline (9 Stages)',
                icon: '📝',
                accent: '#8b5cf6',
                nodes: [
                    { code: '01', icon: '🔎', title: 'Find Content & Angles', sub: 'Research Catalog & Industry Topics', detail: 'Scans live machinery catalog, contractor pain points, and recent topics to pick high-value content angles.' },
                    { code: '02', icon: '💡', title: 'Idea & Keyword Discovery', sub: 'Primary Keyword + Search Intent', detail: 'Selects primary keyword, secondary long-tail terms, search intent, and Pillar vs Support blog role.' },
                    { code: '03', icon: '🗂️', title: 'Standard Blog Outline', sub: '6–7 H2 Sections + Contractor Story', detail: 'Structures H1 title, 3-paragraph jobsite intro, 6–7 practical H2 sections, scenario, conclusion, and 4–5 FAQs.' },
                    { code: '04', icon: '⚙️', title: 'Verified SKU & Specs', sub: 'Pull Live Ecwid #80100025 Data', detail: 'Loads verified operating weight, engine model, hydraulics, and pricing so technical facts are 100% accurate.' },
                    { code: '05', icon: '✍️', title: 'Write Official Prose', sub: '1,500–2,200 Words + Key Takeaways', detail: 'Writes practical, safety-aware contractor prose with bold Key takeaway: callouts at the end of every H2.' },
                    { code: '06', icon: '🖼️', title: '3 Product Image Prompts', sub: 'Hero, Jobsite In-Use & Detail Shot', detail: 'Generates 3 copyable photorealistic image prompts positioned under H1, H2 #2, and H2 #5.' },
                    { code: '07', icon: '🛡️', title: 'Clean Quality Check', sub: 'No Unwanted Links · Zero Hype', detail: 'Strips unwanted links/URLs, validates clean HTML structure, checks word count and FAQ completeness.' },
                    { code: '08', icon: '📄', title: 'Save Doc & .docx Pack', sub: 'Google Docs + Downloadable .docx', detail: 'Saves formatted Editorial Doc with research brief, copyable prompts, and instant WordPress/.docx export.' },
                    { code: '09', icon: '✅', title: 'Team Ready & Alert', sub: 'Live in Blogs Hub + Notification', detail: 'Publishes cleanly into SEO Blogs Studio and fires a real-time team notification alert.' }
                ]
            },
            smm: {
                label: '7-Channel Social Hub · 19:00 ICT (9 Stages)',
                icon: '📣',
                accent: '#ec4899',
                nodes: [
                    { code: '01', icon: '🕖', title: '19:00 ICT Trigger', sub: 'Asia/Phnom_Penh (UTC+7)', detail: 'Fires at 19:00 Cambodia time or via webhook with deterministic daily idempotency key.' },
                    { code: '02', icon: '📦', title: 'Load SKU & Drive Links', sub: 'Product Context + Asset Folder', detail: 'Attaches product SKU, blog CTA link, Google Doc link, and Google Drive media folder.' },
                    { code: '03', icon: '✨', title: 'Gemini 7-Ch Fan-Out', sub: 'FB, IG, X, Pin, YT, TikTok, Tumblr', detail: 'Generates tailored hooks, captions, hashtags, formats, and media prompts across all 7 platforms.' },
                    { code: '04', icon: '🔒', title: 'No-Macro Policy Gate', sub: 'Zero Browser / OS Login Macros', detail: 'Hard-enforces allow_browser_macro:false and validates strict social-fanout.schema.json.' },
                    { code: '05', icon: '🔀', title: 'Modular Channel Router', sub: 'API-Enabled vs Ready-to-Post', detail: 'Checks IM_SOCIAL_ENABLED_CHANNELS to split configured APIs from manual Ready-to-Post channels.' },
                    { code: '06', icon: '📡', title: 'API / Scheduler Dispatch', sub: 'Schedule Configured Channels', detail: 'Schedules configured channels for 19:00 +07:00 via official API or scheduler with idempotency header.' },
                    { code: '07', icon: '✈️', title: 'Telegram Ready Pack', sub: 'Caption + Hashtags + Drive Link', detail: 'Sends clean copy-paste Ready-to-Post pack to Telegram for every uncovered channel.' },
                    { code: '08', icon: '💬', title: 'Slack Ready Pack', sub: 'Team Channel Backup Delivery', detail: 'Mirrors Ready-to-Post social pack to Slack channel with Drive asset links.' },
                    { code: '09', icon: '✅', title: 'Logged & Audited', sub: 'AI Events + Review Queue', detail: 'Logs token usage, latency, and saves 7-platform calendar draft in Digital AI Hub.' }
                ]
            },
            qc: {
                label: 'Website & Ecwid QC Checker (6 Stages)',
                icon: '🔍',
                accent: '#10b981',
                nodes: [
                    { code: '01', icon: '🔗', title: 'Validate Target URL', sub: 'Verify Live http(s) Endpoint', detail: 'Validates live target website URL and starts latency timer.' },
                    { code: '02', icon: '🌐', title: 'Fetch Live HTML', sub: 'HTTP 200 Status & Speed', detail: 'Downloads rendered storefront HTML and checks HTTP 200 availability.' },
                    { code: '03', icon: '🏷️', title: 'SEO Meta Audit', sub: 'Title Tag & Meta Description', detail: 'Confirms <title> and meta description meet SEO length standards.' },
                    { code: '04', icon: '🧹', title: 'Placeholder Scan', sub: 'Detect Lorem Ipsum / Broken Copy', detail: 'Flags any leftover placeholder text or broken markup.' },
                    { code: '05', icon: '🛒', title: 'Ecwid Clean-URL Check', sub: 'Detect Storefront & Zero #!', detail: 'Checks Ecwid storefront script presence and ensures zero #! hashbang URLs.' },
                    { code: '06', icon: '✅', title: 'QC Verdict Logged', sub: 'PASS or [QC FIX] Task', detail: 'Records PASS status or creates actionable [QC FIX Website] review card.' }
                ]
            },
            creative: {
                label: 'Graphic & Video Creative Brief (6 Stages)',
                icon: '🎨',
                accent: '#f59e0b',
                nodes: [
                    { code: '01', icon: '🚜', title: 'Model / Store Input', sub: 'Machine SKU & Brand Target', detail: 'Receives machine model or storefront renovation brief.' },
                    { code: '02', icon: '✨', title: 'Gemini Creative AI', sub: 'Banner Headlines & Callouts', detail: 'Generates poster headlines, 4 feature callouts, and color direction.' },
                    { code: '03', icon: '🎬', title: '15s Vertical Video Script', sub: '3s Hook + 5-Shot Reels List', detail: 'Writes 3-second hook, 5 camera shots, and contractor voiceover script.' },
                    { code: '04', icon: '🖼️', title: 'Store Renovation Pack', sub: 'Logo, Banner & Video Concept', detail: 'Produces cohesive store banner copy and visual refresh specs.' },
                    { code: '05', icon: '✂️', title: 'Split Squad Deliverables', sub: 'Graphic Card + Video Card', detail: 'Separates deliverables cleanly for Graphic Design and Video Production.' },
                    { code: '06', icon: '✅', title: 'Ready in Queue', sub: 'Download .docx & Assign', detail: 'Saves brief to Digital AI Hub and logs AI execution metrics.' }
                ]
            },
            product: {
                label: 'Product Content & Listing Pipeline (6 Stages)',
                icon: '📦',
                accent: '#3b82f6',
                nodes: [
                    { code: '01', icon: '⚙️', title: 'Fetch Product Specs', sub: 'Verified Weight, HP & Images', detail: 'Loads verified specs and server-hosted photos from product catalog.' },
                    { code: '02', icon: '✨', title: 'Gemini Listing Copy', sub: '≤80-Char Title + 5 Bullets', detail: 'Generates SEO marketplace title, 5 benefit bullets, and clean HTML.' },
                    { code: '03', icon: '🔑', title: 'Keyword Optimization', sub: 'eBay, Amazon & Storefront SEO', detail: 'Injects buyer search terms without stuffing or unsupported claims.' },
                    { code: '04', icon: '🛡️', title: 'Compliance & Spec QC', sub: 'No Invented Numbers / Scripts', detail: 'Verifies title <=80 chars, zero banned phrases, and clean HTML.' },
                    { code: '05', icon: '📋', title: 'Create 4 Squad Tasks', sub: 'Listing, Graphic, Video, Content', detail: 'Creates parallel tasks across Digital Media production squads.' },
                    { code: '06', icon: '✅', title: 'Cross-Squad QC Ready', sub: 'Team A ↔ Team B Approval', detail: 'Queues listing draft for maker != checker human sign-off.' }
                ]
            }
        },

        toggleRunsRail() {
            this.showRunsRail = !this.showRunsRail;
            localStorage.setItem('im-monitor-runs-rail', this.showRunsRail ? '1' : '0');
        },

        toggleWaterFlow() {
            this.waterFlowOn = !this.waterFlowOn;
            localStorage.setItem('im-monitor-water-flow', this.waterFlowOn ? '1' : '0');
        },

        scheduleNextPoll() {
            if (this.pollTimer) clearTimeout(this.pollTimer);
            if (!this.autoRefresh || document.hidden) return;
            const delay = this.runningCount > 0 ? 1500 : 3000;
            this.pollTimer = setTimeout(() => this.fetchStatus(false), delay);
        },

        async fetchStatus(force = false) {
            if (this.loading) return;
            this.loading = true;
            const t0 = performance.now();
            try {
                const headers = { 'Accept': 'application/json' };
                if (this.etag && !force) headers['If-None-Match'] = this.etag;
                const url = '{{ route('n8n.digital.monitor-status') }}?scope=digital' + (force ? '&force=1' : '');
                const res = await fetch(url, { headers, cache: 'no-store' });
                const elapsed = Math.max(1, Math.round(performance.now() - t0));
                const newEtag = res.headers.get('ETag');
                if (newEtag) this.etag = newEtag;

                if (res.status === 304) {
                    this.cacheHit = true;
                    this.clientMs = elapsed;
                    this.checkedAt = new Date().toLocaleTimeString('en-GB', { timeZone: 'Asia/Phnom_Penh', hour12: false });
                } else if (res.ok) {
                    const data = await res.json();
                    if (data.ok) {
                        this.runs = data.runs || [];
                        this.runningCount = data.running_count ?? 0;
                        this.doneToday = data.done_today ?? 0;
                        this.failedToday = data.failed_today ?? 0;
                        this.queuedJobs = data.queued_jobs ?? 0;
                        this.pendingDrafts = data.pending_drafts ?? 0;
                        this.checkedAt = data.checked_at || this.checkedAt;
                        this.clientMs = elapsed;
                        this.cacheHit = false;
                        this.tickOffset = 0;
                        this.liveFrac = 0;
                        const activeRun = this.runs.find(r => r.running);
                        if (activeRun && !this.selectedRunId) {
                            this.selectedRunId = activeRun.id;
                        }
                    }
                }
            } catch (e) {}
            this.loading = false;
            this.scheduleNextPoll();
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

        partRuns(key) {
            let list = this.runs.filter(r => (r.category || 'product') === key);
            if (this.statusFilter === 'running') list = list.filter(r => r.running);
            else if (this.statusFilter === 'done') list = list.filter(r => r.done);
            else if (this.statusFilter === 'failed') list = list.filter(r => r.failed);
            return list;
        },

        partRun(key) {
            const list = this.partRuns(key);
            const chosenId = this.selectedByPart[key];
            if (chosenId) {
                const found = list.find(r => String(r.id) === String(chosenId));
                if (found) return found;
            }
            const running = list.find(r => r.running);
            if (running) return running;
            return list[0] || null;
        },

        visibleParts() {
            const order = ['website', 'qc', 'blog', 'smm', 'creative', 'product'];
            const keys = this.workflowFilter === 'all'
                ? order.slice().sort((a, b) => {
                    const ra = this.partRuns(a), rb = this.partRuns(b);
                    const aRun = ra.some(r => r.running) ? 2 : (ra.length > 0 ? 1 : 0);
                    const bRun = rb.some(r => r.running) ? 2 : (rb.length > 0 ? 1 : 0);
                    return bRun - aRun;
                })
                : [this.workflowFilter];
            return keys.filter(k => !!this.blueprints[k]).map((key, idx) => ({
                num: String(idx + 1).padStart(2, '0'),
                key,
                bp: this.blueprints[key],
                runs: this.partRuns(key),
                run: this.partRun(key),
            }));
        },

        partRows(bp) {
            const nodes = bp.nodes;
            const rows = [];
            for (let i = 0; i < nodes.length; i += 3) {
                const rIdx = rows.length;
                const reversed = (rIdx % 2 === 1);
                const slice = nodes.slice(i, i + 3).map((node, offset) => ({ node, idx: i + offset }));
                if (reversed) slice.reverse();
                rows.push({ rIdx, startIndex: i, endIndex: i + slice.length - 1, reversed, cells: slice });
            }
            return rows;
        },

        partLiveAnimating(r) {
            if (!this.waterFlowOn) return false;
            if (this.replaying) return true;
            return !!(r && r.running);
        },

        partOverallPercent(bp, r) {
            const total = bp.nodes.length;
            if (this.replaying) return Math.min(100, Math.max(0, Math.round(this.replayPct)));
            if (!r) return 0;
            if (r.done && !r.failed) return 100;
            if (r.failed) {
                const failAt = Math.min(total, Math.max(2, r.active_step || (total - 1)));
                return Math.max(1, Math.min(95, Math.round(((failAt - 1) / total) * 100)));
            }
            const isAgy = String(r.model || '').includes('agy');
            const expectedSec = isAgy ? 180 : 18;
            const elapsed = Math.max(0, Number(r.age_seconds || 0) + this.liveFrac);
            const smoothPct = Math.min(99, Math.max(1, Math.floor((elapsed / expectedSec) * 99)));
            return Math.max(Number(r.progress || 1), smoothPct);
        },

        partLastProgressIdx(bp, r) {
            const total = bp.nodes.length;
            if (this.replaying) return Math.min(total - 1, Math.max(0, Math.floor((this.replayPct / 100) * total)));
            if (!r) return -1;
            if (r.done && !r.failed) return total - 1;
            if (r.failed) return Math.min(total - 1, Math.max(1, (r.active_step || total - 1) - 1));
            const pct = this.partOverallPercent(bp, r);
            return Math.min(total - 1, Math.max(0, Math.floor((pct / 100) * total)));
        },

        partNodeState(bp, r, idx) {
            const stepNum = idx + 1;
            const total = bp.nodes.length;
            if (this.replaying) {
                if (this.replayPct >= 100) return 'done';
                const curIdx = Math.min(total - 1, Math.floor((this.replayPct / 100) * total));
                if (idx < curIdx) return 'done';
                if (idx === curIdx) return 'active';
                return 'pending';
            }
            if (!r) return 'pending';
            if (r.done && !r.failed) return 'done';
            if (r.failed) {
                const failAt = Math.min(total, Math.max(2, r.active_step || (total - 1)));
                if (stepNum < failAt) return 'done';
                if (stepNum === failAt) return 'failed';
                return 'pending';
            }
            const pct = this.partOverallPercent(bp, r);
            const curIdx = Math.min(total - 1, Math.floor((pct / 100) * total));
            if (idx < curIdx) return 'done';
            if (idx === curIdx) return 'active';
            return 'pending';
        },

        partNodePercent(bp, r, idx) {
            const st = this.partNodeState(bp, r, idx);
            if (st === 'done') return 100;
            if (st === 'failed' || st === 'pending') return 0;
            const total = bp.nodes.length;
            const slice = 100 / total;
            const pct = this.replaying ? this.replayPct : this.partOverallPercent(bp, r);
            return Math.max(1, Math.min(99, Math.round(((pct - idx * slice) / slice) * 100)));
        },

        partEdgeState(bp, r, leftIdx, rightIdx) {
            const left = this.partNodeState(bp, r, leftIdx);
            const right = this.partNodeState(bp, r, rightIdx);
            if (left === 'done' && right === 'done') return 'done';
            if (left === 'done' && right === 'active') return 'active';
            if (left === 'done' && right === 'failed') return 'failed';
            return 'pending';
        },

        partHEdgeState(bp, r, row, cIdx) {
            const leftIdx = row.cells[cIdx].idx;
            const rightIdx = row.cells[cIdx + 1].idx;
            return this.partEdgeState(bp, r, Math.min(leftIdx, rightIdx), Math.max(leftIdx, rightIdx));
        },

        partVEdgeState(bp, r, row) {
            return this.partEdgeState(bp, r, row.endIndex, row.endIndex + 1);
        },

        nodeRows() {
            const nodes = this.activeBlueprint().nodes;
            const rows = [];
            for (let i = 0; i < nodes.length; i += 3) {
                const rIdx = rows.length;
                const reversed = (rIdx % 2 === 1);
                const slice = nodes.slice(i, i + 3).map((node, offset) => ({
                    node,
                    idx: i + offset,
                }));
                if (reversed) slice.reverse();
                rows.push({
                    rIdx,
                    startIndex: i,
                    endIndex: i + slice.length - 1,
                    reversed,
                    cells: slice,
                });
            }
            return rows;
        },

        hEdgeState(row, cIdx) {
            // Horizontal rope between visual column cIdx and cIdx + 1
            const leftIdx = row.cells[cIdx].idx;
            const rightIdx = row.cells[cIdx + 1].idx;
            const fromIdx = Math.min(leftIdx, rightIdx);
            const toIdx = Math.max(leftIdx, rightIdx);
            return this.edgeState(fromIdx, toIdx);
        },

        vEdgeState(row) {
            return this.edgeState(row.endIndex, row.endIndex + 1);
        },

        socketColor(state) {
            if (state === 'done') return 'background:#ef4444;box-shadow:0 0 8px rgba(239,68,68,0.75);';
            if (state === 'active') return 'background:#fb7185;box-shadow:0 0 12px rgba(244,63,94,0.95);';
            if (state === 'failed') return 'background:#dc2626;box-shadow:0 0 10px rgba(220,38,38,0.9);';
            return 'background:#334155;';
        },

        isLiveAnimating() {
            if (!this.waterFlowOn) return false;
            if (this.replaying) return true;
            const r = this.activeRun();
            return !!(r && r.running);
        },

        lastProgressIdx() {
            const total = this.activeBlueprint().nodes.length;
            if (this.replaying) return Math.min(total - 1, Math.max(0, Math.floor((this.replayPct / 100) * total)));
            const r = this.activeRun();
            if (!r) return -1;
            if (r.done && !r.failed) return total - 1;
            if (r.failed) return Math.min(total - 1, Math.max(1, (r.active_step || total - 1) - 1));
            const pct = this.overallPercent();
            return Math.min(total - 1, Math.max(0, Math.floor((pct / 100) * total)));
        },

        overallPercent() {
            const total = this.activeBlueprint().nodes.length;
            if (this.replaying) {
                return Math.min(100, Math.max(0, Math.round(this.replayPct)));
            }
            const r = this.activeRun();
            if (!r) return 0;
            if (r.done && !r.failed) return 100;
            if (r.failed) {
                const failAt = Math.min(total, Math.max(2, r.active_step || (total - 1)));
                return Math.max(1, Math.min(95, Math.round(((failAt - 1) / total) * 100)));
            }
            // Smooth real-time +1% progression synced with elapsed seconds while running
            const isAgy = String(r.model || '').includes('agy');
            const expectedSec = isAgy ? 180 : 18;
            const elapsed = Math.max(0, Number(r.age_seconds || 0) + this.liveFrac);
            const smoothPct = Math.min(99, Math.max(1, Math.floor((elapsed / expectedSec) * 99)));
            return Math.max(Number(r.progress || 1), smoothPct);
        },

        nodeState(idx) {
            const stepNum = idx + 1;
            const total = this.activeBlueprint().nodes.length;
            if (this.replaying) {
                if (this.replayPct >= 100) return 'done';
                const curIdx = Math.min(total - 1, Math.floor((this.replayPct / 100) * total));
                if (idx < curIdx) return 'done';
                if (idx === curIdx) return 'active';
                return 'pending';
            }
            const r = this.activeRun();
            if (!r) return 'pending';
            if (r.done && !r.failed) return 'done';
            if (r.failed) {
                const failAt = Math.min(total, Math.max(2, r.active_step || (total - 1)));
                if (stepNum < failAt) return 'done';
                if (stepNum === failAt) return 'failed';
                return 'pending';
            }
            const pct = this.overallPercent();
            const curIdx = Math.min(total - 1, Math.floor((pct / 100) * total));
            if (idx < curIdx) return 'done';
            if (idx === curIdx) return 'active';
            return 'pending';
        },

        nodePercent(idx) {
            const st = this.nodeState(idx);
            if (st === 'done') return 100;
            if (st === 'failed' || st === 'pending') return 0;
            const total = this.activeBlueprint().nodes.length;
            const slice = 100 / total;
            const pct = this.replaying ? this.replayPct : this.overallPercent();
            const localPct = Math.round(((pct - idx * slice) / slice) * 100);
            return Math.max(1, Math.min(99, localPct));
        },

        edgeState(leftIdx, rightIdx) {
            // Flow stops strictly at the current / last progress box — never lights up unreached cables!
            const left = this.nodeState(leftIdx);
            const right = this.nodeState(rightIdx);
            if (left === 'done' && right === 'done') return 'done';
            if (left === 'done' && right === 'active') return 'active';
            if (left === 'done' && right === 'failed') return 'failed';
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
            if (run && run.category) {
                this.selectedByPart[run.category] = run.id;
            }
            this.selectedNodeIdx = null;
        },

        startReplay() {
            this.stopReplay();
            this.replaying = true;
            this.replayPct = 0;
            this.replayTimer = setInterval(() => {
                if (this.replayPct < 100) {
                    this.replayPct += 1;
                } else {
                    setTimeout(() => this.stopReplay(), 700);
                    clearInterval(this.replayTimer);
                    this.replayTimer = null;
                }
            }, 65);
        },

        stopReplay() {
            if (this.replayTimer) clearInterval(this.replayTimer);
            this.replayTimer = null;
            this.replaying = false;
            this.replayStep = 0;
            this.replayPct = 0;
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
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden && this.autoRefresh) this.fetchStatus(false);
                else if (document.hidden && this.pollTimer) clearTimeout(this.pollTimer);
            });
            this.fetchStatus(true);
            setInterval(() => {
                if (this.runningCount > 0 || this.runs.some(r => r.running)) {
                    this.liveFrac = +(this.liveFrac + 0.25).toFixed(2);
                    this.tickOffset = Math.floor(this.liveFrac);
                }
            }, 250);
        }
     }"
     @keydown.escape.window="fullscreen = false"
     :class="fullscreen ? 'fixed inset-0 z-[95] rounded-none border-0' : 'rounded-2xl border border-slate-800 h-[calc(100dvh-88px)] min-h-[720px]'"
     class="im-canvas-bg text-white shadow-2xl flex flex-col overflow-hidden transition-all duration-200">

    <!-- 1. TOP MISSION CONTROL BAR -->
    <div class="shrink-0 px-4 py-3 border-b border-white/10 flex flex-wrap items-center justify-between gap-3"
         style="background:rgba(6,10,20,0.9);backdrop-filter:blur(12px);">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg shrink-0"
                 :style="'background:' + activeBlueprint().accent + '28;border:1px solid ' + activeBlueprint().accent + '75;'"
                 x-text="activeBlueprint().icon">🌐</div>
            <div class="min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                    <h2 class="text-sm sm:text-base font-extrabold tracking-tight text-white" x-text="activeBlueprint().label">Website Building Pipeline (9 Stages)</h2>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold" style="background:rgba(255,255,255,0.1);color:#cbd5e1;">Asia/Phnom_Penh · 19:00</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-black"
                          :style="runningCount > 0 ? 'background:rgba(245,158,11,0.2);color:#fcd34d;border:1px solid rgba(245,158,11,0.45);' : 'background:rgba(16,185,129,0.18);color:#6ee7b7;border:1px solid rgba(16,185,129,0.4);'">
                        <span :class="runningCount > 0 ? 'im-radar-amber' : 'im-radar-green'"
                              :style="runningCount > 0 ? 'background:#f59e0b;' : 'background:#10b981;'"
                              style="width:6px;height:6px;border-radius:999px;display:inline-block;"></span>
                        <span x-text="runningCount > 0 ? (runningCount + ' RUNNING · 1.5s') : ('LIVE · ' + checkedAt + (clientMs ? (' · ⚡' + clientMs + 'ms' + (cacheHit ? ' 304' : '')) : ''))"></span>
                    </span>
                </div>
                <div class="text-[11px] text-slate-400 mt-0.5 flex flex-wrap items-center gap-2.5">
                    <span>Running: <strong class="text-amber-300" x-text="runningCount">0</strong></span>
                    <span>· Done Today: <strong class="text-emerald-300" x-text="doneToday">0</strong></span>
                    <span>· QC Flags: <strong class="text-rose-300" x-text="failedToday">0</strong></span>
                    <span>· Queue: <a href="{{ route('n8n.digital', ['tab' => 'queue']) }}" class="text-sky-300 hover:underline font-bold" x-text="pendingDrafts">0</a></span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <!-- Toggle Runs Panel ON/OFF -->
            <button type="button" @click="toggleRunsRail()"
                    :style="showRunsRail ? 'background:rgba(56,189,248,0.2);color:#7dd3fc;border:1px solid rgba(56,189,248,0.45);' : 'background:rgba(255,255,255,0.08);color:#e2e8f0;border:1px solid rgba(255,255,255,0.14);'"
                    class="px-2.5 py-1.5 rounded-lg text-xs font-bold cursor-pointer transition">
                <span x-text="showRunsRail ? '◧ Runs List: ON' : '◧ Runs List: OFF (' + filteredRuns().length + ')'"></span>
            </button>
            <!-- Toggle Live Flow Animation ON/OFF (Only animates while a run is actively running!) -->
            <button type="button" @click="toggleWaterFlow()"
                    :style="waterFlowOn ? 'background:rgba(239,68,68,0.22);color:#fecdd3;border:1px solid rgba(248,113,113,0.45);' : 'background:rgba(255,255,255,0.08);color:#94a3b8;border:1px solid rgba(255,255,255,0.14);'"
                    class="px-2.5 py-1.5 rounded-lg text-xs font-bold cursor-pointer transition">
                <span x-text="waterFlowOn ? '🔴 Live Motion: ON' : '⚪ Live Motion: OFF'"></span>
            </button>
            <button type="button" @click="replaying ? stopReplay() : startReplay()"
                    style="background:rgba(245,158,11,0.18);color:#fcd34d;border:1px solid rgba(245,158,11,0.4);"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold cursor-pointer">
                <span x-text="replaying ? '⏹ Stop Replay' : '▶ Animate Steps'"></span>
            </button>
            <button type="button" @click="autoRefresh = !autoRefresh"
                    style="background:rgba(255,255,255,0.08);color:#e2e8f0;border:1px solid rgba(255,255,255,0.14);"
                    class="px-2.5 py-1.5 rounded-lg text-xs font-bold cursor-pointer">
                <span x-text="autoRefresh ? '⏸ Pause' : '▶ Live'"></span>
            </button>
            <button type="button" @click="fullscreen = !fullscreen"
                    style="background:linear-gradient(135deg,#ff6d5a,#ea4b71);color:#fff;border:0;"
                    class="px-3 py-1.5 rounded-lg text-xs font-extrabold cursor-pointer shadow-md">
                <span x-text="fullscreen ? '✕ Exit Fullscreen' : '⛶ Fullscreen'"></span>
            </button>
        </div>
    </div>

    <!-- 2. COMPACT DROPDOWN FILTER BAR (Clean · No Messy Pills · No Search Box) -->
    <div class="shrink-0 px-4 py-2 border-b border-white/10 flex flex-wrap items-center justify-between gap-2.5"
         style="background:rgba(15,23,42,0.72);">
        <div class="flex flex-wrap items-center gap-2">
            <label class="inline-flex items-center gap-1.5 text-[11px] font-bold text-slate-400">
                <span>Workflow</span>
                <select x-model="workflowFilter" @change="stopReplay(); selectedRunId = null; selectedNodeIdx = null"
                        style="background:#0f172a;border:1px solid rgba(255,255,255,0.16);color:#f8fafc;"
                        class="rounded-lg px-2.5 py-1 text-xs font-semibold focus:outline-none focus:border-rose-400 cursor-pointer">
                    <option value="all" x-text="'All Workflows (' + countByCategory('all') + ')'"></option>
                    <option value="website" x-text="'Website Building (' + countByCategory('website') + ')'"></option>
                    <option value="blog" x-text="'SEO Blogs (' + countByCategory('blog') + ')'"></option>
                    <option value="smm" x-text="'Social 7-Ch (' + countByCategory('smm') + ')'"></option>
                    <option value="qc" x-text="'Website QC (' + countByCategory('qc') + ')'"></option>
                    <option value="creative" x-text="'Graphic & Video (' + countByCategory('creative') + ')'"></option>
                    <option value="product" x-text="'Product Launch (' + countByCategory('product') + ')'"></option>
                </select>
            </label>

            <label class="inline-flex items-center gap-1.5 text-[11px] font-bold text-slate-400">
                <span>Status</span>
                <select x-model="statusFilter" @change="selectedRunId = null"
                        style="background:#0f172a;border:1px solid rgba(255,255,255,0.16);color:#f8fafc;"
                        class="rounded-lg px-2.5 py-1 text-xs font-semibold focus:outline-none focus:border-rose-400 cursor-pointer">
                    <option value="all">All Status</option>
                    <option value="running">Running</option>
                    <option value="done">Done</option>
                    <option value="failed">Failed / QC</option>
                </select>
            </label>

            <label class="inline-flex items-center gap-1.5 text-[11px] font-bold text-slate-400" x-show="workflowFilter !== 'all' && filteredRuns().length > 0">
                <span>Run</span>
                <select :value="activeRun() ? activeRun().id : ''"
                        @change="stopReplay(); selectedRunId = Number($event.target.value) || null; selectedNodeIdx = null"
                        style="background:#0f172a;border:1px solid rgba(255,255,255,0.16);color:#f8fafc;"
                        class="rounded-lg px-2.5 py-1 text-xs font-mono font-semibold max-w-[220px] focus:outline-none focus:border-rose-400 cursor-pointer">
                    <template x-for="r in filteredRuns()" :key="'opt-' + r.id">
                        <option :value="r.id" x-text="r.ref_id + ' (' + r.progress + '%)'"></option>
                    </template>
                </select>
            </label>
        </div>

        <div class="text-[11px] font-mono text-slate-400" x-text="filteredRuns().length + ' matching runs'"></div>
    </div>

    <!-- 3. MAIN FULL-SCREEN SPLIT BODY (Optional Runs Drawer + Full-Width Long Liquid-Flow Canvas) -->
    <div class="flex-1 min-h-0 flex flex-col lg:flex-row overflow-hidden">

        <!-- LEFT: Collapsible / Hideable Runs Drawer (Default OFF for max canvas room; toggle ON/OFF anytime) -->
        <aside x-show="showRunsRail" x-cloak
               x-transition:enter="transition ease-out duration-200"
               x-transition:enter-start="opacity-0 -translate-x-4"
               x-transition:enter-end="opacity-100 translate-x-0"
               class="w-full lg:w-[300px] xl:w-[320px] shrink-0 border-b lg:border-b-0 lg:border-r border-white/10 flex flex-col max-h-[220px] lg:max-h-none"
               style="background:rgba(9,14,28,0.88);">
            <div class="shrink-0 px-3.5 py-2.5 border-b border-white/10 flex items-center justify-between text-[11px] font-bold text-slate-300">
                <span>Active &amp; Recent Runs (<span x-text="filteredRuns().length">0</span>)</span>
                <div class="flex items-center gap-2">
                    <a href="{{ $n8nStudioUrl }}/home/executions" target="_blank" rel="noopener" class="text-sky-300 hover:underline">Studio ↗</a>
                    <button type="button" @click="toggleRunsRail()" title="Hide Runs List"
                            class="w-5 h-5 rounded-md bg-white/10 hover:bg-white/20 text-slate-300 text-xs font-bold flex items-center justify-center cursor-pointer border-0">✕</button>
                </div>
            </div>
            <div class="flex-1 min-h-0 overflow-y-auto im-dark-scroll divide-y divide-white/5">
                <template x-for="run in filteredRuns()" :key="run.id">
                    <div @click="selectRun(run)"
                         :style="activeRun() && activeRun().id === run.id
                            ? 'background:linear-gradient(90deg,rgba(6,182,212,0.22),rgba(6,182,212,0.03));border-left:3px solid #22d3ee;'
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

        <!-- RIGHT: Scrollable Multi-Part Workflow Canvas (All Workflows shows every pipeline part vertically!) -->
        <div class="flex-1 min-w-0 flex flex-col overflow-hidden">
            <div class="flex-1 min-h-0 overflow-y-auto im-dark-scroll px-5 sm:px-7 py-5">
                <div class="max-w-[1440px] mx-auto space-y-7">
                    <template x-for="part in visibleParts()" :key="'part-' + part.key">
                        <section class="rounded-2xl border border-white/10 overflow-hidden shadow-xl"
                                 style="background:rgba(15,23,42,0.48);">
                            <!-- Part Header + Per-Part Run Selector + Overall 0-100% HUD + Action Buttons -->
                            <div class="px-5 py-3 border-b border-white/10 flex flex-wrap items-center justify-between gap-3.5"
                                 style="background:rgba(15,23,42,0.72);">
                                <div class="flex items-center gap-3 min-w-0 flex-1">
                                    <!-- Overall 0-100% Badge for this Part -->
                                    <div class="px-3.5 py-1.5 rounded-xl shrink-0 text-center"
                                         :style="!part.run && !replaying
                                            ? 'background:rgba(148,163,184,0.12);border:1px solid rgba(148,163,184,0.3);'
                                            : ((partOverallPercent(part.bp, part.run) >= 100 && !part.run?.failed)
                                                ? 'background:rgba(16,185,129,0.14);border:1px solid rgba(16,185,129,0.45);'
                                                : 'background:rgba(239,68,68,0.16);border:1px solid rgba(239,68,68,0.5);')">
                                        <div class="text-lg font-black font-mono leading-none"
                                             :style="!part.run && !replaying ? 'color:#94a3b8;' : ((partOverallPercent(part.bp, part.run) >= 100 && !part.run?.failed) ? 'color:#34d399;' : 'color:#fb7185;')"
                                             x-text="partOverallPercent(part.bp, part.run) + '%'">0%</div>
                                        <div class="text-[8.5px] font-extrabold uppercase tracking-wider mt-0.5"
                                             :style="!part.run && !replaying ? 'color:#94a3b8;' : ((partOverallPercent(part.bp, part.run) >= 100 && !part.run?.failed) ? 'color:#6ee7b7;' : 'color:#fda4af;')"
                                             x-text="!part.run && !replaying ? 'Ready' : (part.run?.failed ? 'Stopped' : (partOverallPercent(part.bp, part.run) >= 100 ? 'Finished' : 'Working'))">Ready</div>
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                                            <div class="flex items-center gap-2 min-w-0">
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-mono font-black uppercase bg-white/10 text-slate-200 shrink-0"
                                                      x-show="workflowFilter === 'all'"
                                                      x-text="'PART ' + part.num"></span>
                                                <span class="text-sm" x-text="part.bp.icon"></span>
                                                <span class="text-xs sm:text-sm font-extrabold text-white truncate" x-text="part.bp.label"></span>
                                                <span class="text-[11px] font-mono text-slate-400 shrink-0" x-text="'(' + part.runs.length + ' runs)'"></span>
                                            </div>
                                            <div class="flex items-center gap-2 shrink-0">
                                                <select x-show="part.runs.length > 0"
                                                        :value="part.run ? part.run.id : ''"
                                                        @change="selectedByPart[part.key] = $event.target.value"
                                                        class="text-[11px] font-semibold bg-slate-900 text-slate-100 border border-white/15 rounded-lg px-2.5 py-1 max-w-[230px] focus:outline-none focus:border-rose-400">
                                                    <template x-for="r in part.runs.slice(0, 15)" :key="'opt-' + part.key + '-' + r.id">
                                                        <option :value="r.id" x-text="r.ref_id + ' (' + partOverallPercent(part.bp, r) + '%)'"></option>
                                                    </template>
                                                </select>
                                                <span class="text-[11px] font-mono text-slate-300" x-show="part.run" x-text="liveSeconds(part.run)"></span>
                                            </div>
                                        </div>
                                        <div class="h-1.5 rounded-full overflow-hidden" style="background:rgba(255,255,255,0.09);">
                                            <div class="h-full rounded-full transition-all duration-300"
                                                 :class="partLiveAnimating(part.run) ? 'im-bar-shimmer' : ''"
                                                 :style="'width:' + partOverallPercent(part.bp, part.run) + '%;background:' + (part.run?.failed ? '#dc2626' : (partOverallPercent(part.bp, part.run) >= 100 ? 'linear-gradient(90deg,#ef4444,#10b981)' : 'linear-gradient(90deg,#dc2626,#fb7185)')) + ';'"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Per-Part Output Action Buttons -->
                                <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                                    <template x-if="part.run && part.run.preview_url">
                                        <a :href="part.run.preview_url" target="_blank" rel="noopener" style="background:#059669;color:#fff;text-decoration:none;" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-bold">🌐 Live Preview ↗</a>
                                    </template>
                                    <template x-if="part.run && part.run.manager_url">
                                        <a :href="part.run.manager_url" style="background:rgba(255,255,255,0.14);color:#fff;border:1px solid rgba(255,255,255,0.22);text-decoration:none;" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-bold">📁 Files</a>
                                    </template>
                                    <template x-if="part.run && part.run.download_url">
                                        <a :href="part.run.download_url" style="background:rgba(139,92,246,0.28);color:#ede9fe;border:1px solid rgba(167,139,250,0.45);text-decoration:none;" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-bold">⬇ .zip</a>
                                    </template>
                                    <template x-if="part.run && part.run.doc_url">
                                        <a :href="part.run.doc_url" target="_blank" rel="noopener" style="background:rgba(255,255,255,0.12);color:#fff;border:1px solid rgba(255,255,255,0.22);text-decoration:none;" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-bold">📄 View Doc ↗</a>
                                    </template>
                                    <template x-if="part.run && part.run.failed">
                                        <form method="POST" action="{{ route('n8n.autonomous.trigger') }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="action" :value="part.key === 'website' ? 'build-website' : (part.key === 'qc' ? 'qc-all' : 'write-blog')">
                                            <button type="submit"
                                                    style="background:linear-gradient(135deg,#dc2626,#f43f5e);color:#fff;border:0;"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-extrabold cursor-pointer shadow">
                                                ↻ Retry Now
                                            </button>
                                        </form>
                                    </template>
                                    <button type="button" x-show="workflowFilter === 'all'" @click="selectWorkflowFilter(part.key)"
                                            style="background:rgba(255,255,255,0.08);color:#cbd5e1;border:1px solid rgba(255,255,255,0.14);"
                                            class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold cursor-pointer hover:text-white">Focus ↗</button>
                                </div>
                            </div>

                            <!-- Serpentine Red-Rope Boxes for This Part -->
                            <div class="p-4 sm:p-5">
                                <template x-for="(row, rIdx) in partRows(part.bp)" :key="part.key + '-row-' + rIdx">
                                    <div>
                                        <div class="grid items-center gap-0" style="grid-template-columns: 1fr 56px 1fr 56px 1fr;">
                                            <template x-for="(cell, cIdx) in row.cells" :key="part.key + '-n-' + cell.idx">
                                                <div class="contents" x-data="{ get idx() { return cell.idx; }, get node() { return cell.node; } }">
                                                    <div @click="selectedNodeKey = (selectedNodeKey === (part.key + '-' + idx) ? null : (part.key + '-' + idx))"
                                                         :class="[partNodeState(part.bp, part.run, idx) === 'active' && partLiveAnimating(part.run) ? 'im-node-active z-10' : '', selectedNodeKey === (part.key + '-' + idx) ? 'ring-2 ring-rose-400/90' : '']"
                                                         :style="partNodeState(part.bp, part.run, idx) === 'active'
                                                            ? 'background:linear-gradient(155deg,rgba(239,68,68,0.26) 0%,rgba(244,63,94,0.14) 55%,rgba(15,23,42,0.97) 100%);border:2px solid #ef4444;'
                                                            : (partNodeState(part.bp, part.run, idx) === 'failed'
                                                                ? 'background:linear-gradient(155deg,rgba(220,38,38,0.28),rgba(15,23,42,0.96));border:2px solid #ef4444;'
                                                                : (partNodeState(part.bp, part.run, idx) === 'done' && idx === partLastProgressIdx(part.bp, part.run)
                                                                    ? 'background:linear-gradient(160deg,rgba(16,185,129,0.18) 0%,rgba(239,68,68,0.1) 50%,rgba(15,23,42,0.96) 100%);border:1.5px solid #10b981;box-shadow:0 8px 24px -10px rgba(16,185,129,0.35);'
                                                                    : (partNodeState(part.bp, part.run, idx) === 'done'
                                                                        ? 'background:linear-gradient(160deg,rgba(239,68,68,0.09) 0%,rgba(15,23,42,0.94) 100%);border:1.25px solid rgba(239,68,68,0.45);'
                                                                        : 'background:rgba(15,23,42,0.72);border:1px solid rgba(148,163,184,0.16);opacity:0.55;')))"
                                                         class="relative rounded-xl p-3.5 transition-colors duration-200 cursor-pointer hover:border-rose-400/70">

                                                        <!-- Frontier Badges -->
                                                        <template x-if="partNodeState(part.bp, part.run, idx) === 'active'">
                                                            <div class="absolute -top-2.5 left-1/2 -translate-x-1/2 px-2.5 py-0.5 rounded-full text-[9.5px] font-black tracking-wider uppercase inline-flex items-center gap-1.5 whitespace-nowrap shadow-md"
                                                                 style="background:linear-gradient(90deg,#dc2626,#f43f5e);color:#ffffff;">
                                                                <span x-show="partLiveAnimating(part.run)" class="w-1.5 h-1.5 rounded-full bg-white animate-ping"></span>
                                                                <span>Current Progress</span>
                                                            </div>
                                                        </template>
                                                        <template x-if="partNodeState(part.bp, part.run, idx) === 'failed'">
                                                            <div class="absolute -top-2.5 left-1/2 -translate-x-1/2 px-2.5 py-0.5 rounded-full text-[9.5px] font-black tracking-wider uppercase whitespace-nowrap shadow-md"
                                                                 style="background:#dc2626;color:#ffffff;">
                                                                ✕ Stopped Here
                                                            </div>
                                                        </template>
                                                        <template x-if="partNodeState(part.bp, part.run, idx) === 'done' && idx === partLastProgressIdx(part.bp, part.run)">
                                                            <div class="absolute -top-2.5 left-1/2 -translate-x-1/2 px-2.5 py-0.5 rounded-full text-[9.5px] font-black tracking-wider uppercase whitespace-nowrap shadow-md"
                                                                 style="background:#059669;color:#ffffff;">
                                                                ✓ Last Progress · Done
                                                            </div>
                                                        </template>

                                                        <!-- Rope Sockets -->
                                                        <template x-if="cIdx > 0">
                                                            <span class="im-socket" :style="socketColor(partHEdgeState(part.bp, part.run, row, cIdx - 1)) + 'left:-6px;top:50%;transform:translateY(-50%);'"></span>
                                                        </template>
                                                        <template x-if="cIdx < row.cells.length - 1">
                                                            <span class="im-socket" :style="socketColor(partHEdgeState(part.bp, part.run, row, cIdx)) + 'right:-6px;top:50%;transform:translateY(-50%);'"></span>
                                                        </template>
                                                        <template x-if="rIdx > 0 && ((row.reversed && cIdx === 2) || (!row.reversed && cIdx === 0))">
                                                            <span class="im-socket" :style="socketColor(partEdgeState(part.bp, part.run, idx - 1, idx)) + 'top:-6px;left:50%;transform:translateX(-50%);'"></span>
                                                        </template>
                                                        <template x-if="rIdx < partRows(part.bp).length - 1 && ((!row.reversed && cIdx === 2) || (row.reversed && cIdx === 0))">
                                                            <span class="im-socket" :style="socketColor(partVEdgeState(part.bp, part.run, row)) + 'bottom:-6px;left:50%;transform:translateX(-50%);'"></span>
                                                        </template>

                                                        <!-- Box Header -->
                                                        <div class="flex items-start justify-between gap-2 mb-2">
                                                            <div class="flex items-center gap-2 min-w-0">
                                                                <div class="w-8 h-8 rounded-lg flex items-center justify-center text-sm shrink-0"
                                                                     :style="partNodeState(part.bp, part.run, idx) === 'active' || partNodeState(part.bp, part.run, idx) === 'failed'
                                                                        ? 'background:rgba(239,68,68,0.22);border:1px solid rgba(248,113,113,0.55);'
                                                                        : (partNodeState(part.bp, part.run, idx) === 'done'
                                                                            ? 'background:rgba(239,68,68,0.12);border:1px solid rgba(239,68,68,0.35);'
                                                                            : 'background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.08);')"
                                                                     x-text="node.icon"></div>
                                                                <div class="min-w-0">
                                                                    <div class="font-mono text-[9.5px] font-extrabold tracking-widest uppercase"
                                                                         :style="partNodeState(part.bp, part.run, idx) === 'active' || partNodeState(part.bp, part.run, idx) === 'failed' ? 'color:#fda4af;' : (partNodeState(part.bp, part.run, idx) === 'done' ? 'color:#f87171;' : 'color:#64748b;')"
                                                                         x-text="'STEP ' + node.code"></div>
                                                                    <div class="text-[13px] font-extrabold text-white leading-tight truncate" x-text="node.title"></div>
                                                                </div>
                                                            </div>
                                                            <div class="flex items-center shrink-0">
                                                                <span x-show="partNodeState(part.bp, part.run, idx) === 'done'"
                                                                      style="background:rgba(16,185,129,0.16);color:#6ee7b7;border:1px solid rgba(52,211,153,0.35);"
                                                                      class="px-2 py-0.5 rounded-full text-[9.5px] font-black font-mono">✓ 100%</span>
                                                                <span x-show="partNodeState(part.bp, part.run, idx) === 'active'"
                                                                      style="background:rgba(239,68,68,0.24);color:#fecdd3;border:1px solid rgba(248,113,113,0.55);"
                                                                      class="px-2 py-0.5 rounded-full text-[9.5px] font-black font-mono inline-flex items-center gap-1">
                                                                    <svg x-show="partLiveAnimating(part.run)" class="w-2.5 h-2.5 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" stroke-opacity="0.25"/><path d="M12 3a9 9 0 0 1 9 9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                                                                    <span x-text="partNodePercent(part.bp, part.run, idx) + '%'"></span>
                                                                </span>
                                                                <span x-show="partNodeState(part.bp, part.run, idx) === 'failed'"
                                                                      style="background:rgba(220,38,38,0.25);color:#fecaca;border:1px solid rgba(239,68,68,0.55);"
                                                                      class="px-2 py-0.5 rounded-full text-[9.5px] font-black font-mono">✕ FAILED</span>
                                                                <span x-show="partNodeState(part.bp, part.run, idx) === 'pending'"
                                                                      style="background:rgba(148,163,184,0.1);color:#94a3b8;border:1px solid rgba(148,163,184,0.2);"
                                                                      class="px-2 py-0.5 rounded-full text-[9.5px] font-black font-mono"
                                                                      x-text="part.run?.failed ? 'SKIPPED' : '0%'"></span>
                                                            </div>
                                                        </div>

                                                        <div class="text-[11px] text-slate-300/85 leading-snug truncate" x-text="node.sub"></div>
                                                        <div x-show="partNodeState(part.bp, part.run, idx) === 'failed' && part.run?.error_summary"
                                                             class="mt-1.5 px-2 py-1 rounded-md text-[10px] font-semibold text-rose-200 leading-snug"
                                                             style="background:rgba(220,38,38,0.22);border:1px solid rgba(239,68,68,0.4);"
                                                             x-text="part.run?.error_summary"></div>

                                                        <!-- 0-100% Box Progress Footer -->
                                                        <div class="mt-2.5 pt-2 border-t border-white/10">
                                                            <div class="h-1.5 rounded-full overflow-hidden mb-1" style="background:rgba(255,255,255,0.08);">
                                                                <div class="h-full rounded-full transition-all duration-300"
                                                                     :class="(partNodeState(part.bp, part.run, idx) === 'active' && partLiveAnimating(part.run)) ? 'im-bar-shimmer' : ''"
                                                                     :style="'width:' + (partNodeState(part.bp, part.run, idx) === 'failed' ? 100 : partNodePercent(part.bp, part.run, idx)) + '%;background:' + (partNodeState(part.bp, part.run, idx) === 'done' ? '#10b981' : (partNodeState(part.bp, part.run, idx) === 'failed' ? '#dc2626' : 'linear-gradient(90deg,#dc2626,#fb7185)'))"></div>
                                                            </div>
                                                            <div class="flex items-center justify-between text-[9.5px] font-bold">
                                                                <span :style="partNodeState(part.bp, part.run, idx) === 'done' ? 'color:#6ee7b7;' : (partNodeState(part.bp, part.run, idx) === 'active' ? 'color:#fda4af;' : (partNodeState(part.bp, part.run, idx) === 'failed' ? 'color:#f87171;' : 'color:#64748b;'))"
                                                                      x-text="partNodeState(part.bp, part.run, idx) === 'done' ? (idx === partLastProgressIdx(part.bp, part.run) ? 'Finished' : 'Done') : (partNodeState(part.bp, part.run, idx) === 'active' ? '● Running...' : (partNodeState(part.bp, part.run, idx) === 'failed' ? 'Stopped / Error' : (part.run?.failed ? 'Skipped' : 'Waiting')))"></span>
                                                                <span class="font-mono"
                                                                      :style="partNodeState(part.bp, part.run, idx) === 'done' ? 'color:#6ee7b7;' : (partNodeState(part.bp, part.run, idx) === 'active' ? 'color:#fda4af;' : (partNodeState(part.bp, part.run, idx) === 'failed' ? 'color:#f87171;' : 'color:#64748b;'))"
                                                                      x-text="partNodeState(part.bp, part.run, idx) === 'failed' ? 'STOPPED' : (partNodeState(part.bp, part.run, idx) === 'pending' && part.run?.failed ? '—' : (partNodePercent(part.bp, part.run, idx) + '%'))"></span>
                                                            </div>
                                                        </div>

                                                        <div x-show="selectedNodeKey === (part.key + '-' + idx)" x-cloak class="mt-2 pt-2 border-t border-rose-400/25 text-[10.5px] text-slate-200 leading-relaxed" x-text="node.detail"></div>
                                                    </div>

                                                    <!-- Horizontal Red Rope -->
                                                    <div x-show="cIdx < row.cells.length - 1" class="flex items-center">
                                                        <div class="im-rope-h">
                                                            <div x-show="partHEdgeState(part.bp, part.run, row, cIdx) !== 'pending'"
                                                                 class="im-liquid-h"
                                                                 :class="[
                                                                    partHEdgeState(part.bp, part.run, row, cIdx) === 'failed' ? 'im-liquid-failed-h' : (partHEdgeState(part.bp, part.run, row, cIdx) === 'active' ? 'im-liquid-active-h' : 'im-liquid-done-h'),
                                                                    (partHEdgeState(part.bp, part.run, row, cIdx) === 'active' && partLiveAnimating(part.run))
                                                                        ? (row.reversed ? 'im-flow-rtl-fast' : 'im-flow-ltr-fast')
                                                                        : ''
                                                                 ]"></div>
                                                            <template x-if="partHEdgeState(part.bp, part.run, row, cIdx) === 'active' && partLiveAnimating(part.run)">
                                                                <div>
                                                                    <span class="im-bead-h" :class="row.reversed ? 'im-bead-rtl-fast' : 'im-bead-ltr-fast'"></span>
                                                                    <span class="im-bead-h" style="animation-delay:0.36s;" :class="row.reversed ? 'im-bead-rtl-fast' : 'im-bead-ltr-fast'"></span>
                                                                </div>
                                                            </template>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>

                                        <!-- Vertical Red Rope -->
                                        <div x-show="rIdx < partRows(part.bp).length - 1"
                                             class="grid items-center gap-0"
                                             style="grid-template-columns: 1fr 56px 1fr 56px 1fr;">
                                            <div class="flex justify-center">
                                                <template x-if="row.reversed">
                                                    <div class="im-rope-v">
                                                        <div x-show="partVEdgeState(part.bp, part.run, row) !== 'pending'"
                                                             class="im-liquid-v"
                                                             :class="[
                                                                partVEdgeState(part.bp, part.run, row) === 'failed' ? 'im-liquid-failed-h' : (partVEdgeState(part.bp, part.run, row) === 'active' ? 'im-liquid-active-v' : 'im-liquid-done-v'),
                                                                (partVEdgeState(part.bp, part.run, row) === 'active' && partLiveAnimating(part.run)) ? 'im-flow-ttb-fast' : ''
                                                             ]"></div>
                                                        <template x-if="partVEdgeState(part.bp, part.run, row) === 'active' && partLiveAnimating(part.run)">
                                                            <div>
                                                                <span class="im-bead-v im-bead-ttb-fast"></span>
                                                                <span class="im-bead-v im-bead-ttb-fast" style="animation-delay:0.32s;"></span>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </template>
                                            </div>
                                            <div></div><div></div><div></div>
                                            <div class="flex justify-center">
                                                <template x-if="!row.reversed">
                                                    <div class="im-rope-v">
                                                        <div x-show="partVEdgeState(part.bp, part.run, row) !== 'pending'"
                                                             class="im-liquid-v"
                                                             :class="[
                                                                partVEdgeState(part.bp, part.run, row) === 'failed' ? 'im-liquid-failed-h' : (partVEdgeState(part.bp, part.run, row) === 'active' ? 'im-liquid-active-v' : 'im-liquid-done-v'),
                                                                (partVEdgeState(part.bp, part.run, row) === 'active' && partLiveAnimating(part.run)) ? 'im-flow-ttb-fast' : ''
                                                             ]"></div>
                                                        <template x-if="partVEdgeState(part.bp, part.run, row) === 'active' && partLiveAnimating(part.run)">
                                                            <div>
                                                                <span class="im-bead-v im-bead-ttb-fast"></span>
                                                                <span class="im-bead-v im-bead-ttb-fast" style="animation-delay:0.32s;"></span>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </section>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
