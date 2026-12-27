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
        0%, 100% { box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.5), 0 18px 42px -10px rgba(56, 189, 248, 0.45); }
        50% { box-shadow: 0 0 0 10px rgba(56, 189, 248, 0), 0 22px 48px -8px rgba(245, 158, 11, 0.55); }
    }
    .im-radar-green { animation: im-radar 1.8s infinite; }
    .im-radar-amber { animation: im-radar-amber 1.35s infinite; }
    .im-node-active { animation: im-node-pulse 1.6s ease-in-out infinite; }
    .im-bar-shimmer {
        background-image: linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.45) 50%, rgba(255,255,255,0) 100%);
        background-size: 240px 100%;
        animation: im-shimmer 1.25s linear infinite;
    }

    /* Sleek Glass Liquid Rope / Pipe Connectors (Box-to-Box, Zero Arrows!) */
    .im-rope-h {
        position: relative;
        height: 12px;
        width: 100%;
        border-radius: 999px;
        background: linear-gradient(180deg, rgba(15,23,42,0.95), rgba(30,41,59,0.9));
        border: 1px solid rgba(148,163,184,0.22);
        box-shadow: inset 0 2px 5px rgba(0,0,0,0.7);
        overflow: hidden;
    }
    .im-rope-v {
        position: relative;
        width: 12px;
        height: 52px;
        border-radius: 999px;
        background: linear-gradient(90deg, rgba(15,23,42,0.95), rgba(30,41,59,0.9));
        border: 1px solid rgba(148,163,184,0.22);
        box-shadow: inset 2px 0 5px rgba(0,0,0,0.7);
        overflow: hidden;
    }
    .im-liquid-h {
        position: absolute;
        inset: 2px 0;
        border-radius: 999px;
        background-size: 200% 100%;
    }
    .im-liquid-v {
        position: absolute;
        inset: 0 2px;
        border-radius: 999px;
        background-size: 100% 200%;
    }
    .im-liquid-done-h {
        background-image: linear-gradient(90deg, #0891b2 0%, #22d3ee 28%, #34d399 55%, #06b6d4 80%, #0891b2 100%);
        box-shadow: 0 0 12px rgba(34,211,238,0.65);
    }
    .im-liquid-active-h {
        background-image: linear-gradient(90deg, #0284c7 0%, #38bdf8 25%, #fde047 52%, #f59e0b 76%, #0284c7 100%);
        box-shadow: 0 0 14px rgba(251,191,36,0.75);
    }
    .im-liquid-failed-h {
        background: linear-gradient(90deg, #e11d48, #fb7185);
    }
    .im-liquid-done-v {
        background-image: linear-gradient(180deg, #0891b2 0%, #22d3ee 28%, #34d399 55%, #06b6d4 80%, #0891b2 100%);
        box-shadow: 0 0 12px rgba(34,211,238,0.65);
    }
    .im-liquid-active-v {
        background-image: linear-gradient(180deg, #0284c7 0%, #38bdf8 25%, #fde047 52%, #f59e0b 76%, #0284c7 100%);
        box-shadow: 0 0 14px rgba(251,191,36,0.75);
    }
    .im-flow-ltr { animation: im-water-ltr 1.45s linear infinite; }
    .im-flow-ltr-fast { animation: im-water-ltr 0.72s linear infinite; }
    .im-flow-rtl { animation: im-water-rtl 1.45s linear infinite; }
    .im-flow-rtl-fast { animation: im-water-rtl 0.72s linear infinite; }
    .im-flow-ttb { animation: im-water-ttb 1.35s linear infinite; }
    .im-flow-ttb-fast { animation: im-water-ttb 0.68s linear infinite; }

    .im-bead-h {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 14px;
        height: 6px;
        border-radius: 999px;
        background: radial-gradient(circle, #ffffff 15%, #a5f3fc 65%, transparent 100%);
        box-shadow: 0 0 10px #67e8f9;
        pointer-events: none;
    }
    .im-bead-v {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        width: 6px;
        height: 14px;
        border-radius: 999px;
        background: radial-gradient(circle, #ffffff 15%, #a5f3fc 65%, transparent 100%);
        box-shadow: 0 0 10px #67e8f9;
        pointer-events: none;
    }
    .im-bead-ltr { animation: im-drop-ltr 1.35s linear infinite; }
    .im-bead-ltr-fast { animation: im-drop-ltr 0.68s linear infinite; }
    .im-bead-rtl { animation: im-drop-rtl 1.35s linear infinite; }
    .im-bead-rtl-fast { animation: im-drop-rtl 0.68s linear infinite; }
    .im-bead-ttb { animation: im-drop-ttb 1.15s linear infinite; }
    .im-bead-ttb-fast { animation: im-drop-ttb 0.6s linear infinite; }

    /* Cable Socket Ports on Box Edges */
    .im-socket {
        position: absolute;
        width: 14px;
        height: 14px;
        border-radius: 999px;
        border: 2.5px solid #060a14;
        z-index: 5;
        transition: background 250ms ease, box-shadow 250ms ease;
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
        fullscreen: false,
        showRunsRail: localStorage.getItem('im-monitor-runs-rail') === '1',
        waterFlowOn: localStorage.getItem('im-monitor-water-flow') !== '0',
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
                label: 'SEO Blog & Google Docs Pipeline (9 Stages)',
                icon: '📝',
                accent: '#8b5cf6',
                nodes: [
                    { code: '01', icon: '🔑', title: 'Topic & Idempotency', sub: 'SHA-256 Key + Deduplication', detail: 'Validates webhook secret and generates deterministic idempotency key to prevent duplicate Docs/drafts.' },
                    { code: '02', icon: '⚙️', title: 'Fetch Verified SKU Specs', sub: 'Load Catalog Model Data', detail: 'Pulls verified operating weight, engine, and attachments so AI never invents technical claims.' },
                    { code: '03', icon: '✍️', title: 'Contractor H2 Sections', sub: 'Practical Prose + Bulleted Specs', detail: 'Writes field-tested contractor guide matching the Stone Crusher editorial style with zero hype.' },
                    { code: '04', icon: '📌', title: 'Key Takeaways & FAQs', sub: 'Callouts, Conclusion & 4-6 Q&As', detail: 'Adds Key Takeaway: callouts in every section, Conclusion summary, and practical FAQ answers.' },
                    { code: '05', icon: '🖼️', title: '3 Product Image Prompts', sub: 'Hero SKU, Jobsite & Detail Shot', detail: 'Generates 3 exact product-attached image prompts and injects inline [[IMAGE_*]] placeholders.' },
                    { code: '06', icon: '🛡️', title: 'Strict JSON & HTML QC', sub: 'Schema Check + No Unsafe Script', detail: 'Validates against blog-with-images.schema.json, title <=65 chars, meta 80-160 chars, and clean HTML.' },
                    { code: '07', icon: '📄', title: 'Google Docs & Drive', sub: 'Single Doc or Multi-Tab Batch', detail: 'Archives formatted blog + 3 image prompts appendix into Google Drive folder / multi-tab Google Doc.' },
                    { code: '08', icon: '🌐', title: 'WordPress Draft Adapter', sub: 'Upload Media + Status: Draft First', detail: 'Prepares WordPress REST draft post with featured/inline media (never auto-publishes without review).' },
                    { code: '09', icon: '✅', title: 'Review Queue & .docx', sub: 'Human Approve / Edit Ready', detail: 'Delivers formatted Doc viewer + downloadable .docx to Digital AI Hub Review Queue.' }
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
            if (state === 'done') return 'background:#22d3ee;box-shadow:0 0 10px rgba(34,211,238,0.85);';
            if (state === 'active') return 'background:#fbbf24;box-shadow:0 0 12px rgba(251,191,36,0.95);';
            if (state === 'failed') return 'background:#f43f5e;box-shadow:0 0 10px rgba(244,63,94,0.85);';
            return 'background:#334155;';
        },

        overallPercent() {
            const total = this.activeBlueprint().nodes.length;
            if (this.replaying) {
                return Math.min(100, Math.round(((this.replayStep - 0.25) / total) * 100));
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
            if (st === 'done' || st === 'failed') return 100;
            if (st === 'pending') return 0;
            if (this.replaying) return 70;
            const r = this.activeRun();
            if (!r) return 0;
            const total = this.activeBlueprint().nodes.length;
            const slice = 100 / total;
            return Math.max(18, Math.min(95, Math.round((((r.progress || 0) - idx * slice) / slice) * 100)));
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
            }, 850);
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
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden && this.autoRefresh) this.fetchStatus(false);
                else if (document.hidden && this.pollTimer) clearTimeout(this.pollTimer);
            });
            this.fetchStatus(true);
            setInterval(() => { if (this.runningCount > 0) this.tickOffset++; }, 1000);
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
            <!-- Toggle Water-Flow Cable Animation ON/OFF -->
            <button type="button" @click="toggleWaterFlow()"
                    :style="waterFlowOn ? 'background:rgba(6,182,212,0.22);color:#67e8f9;border:1px solid rgba(34,211,238,0.45);' : 'background:rgba(255,255,255,0.08);color:#94a3b8;border:1px solid rgba(255,255,255,0.14);'"
                    class="px-2.5 py-1.5 rounded-lg text-xs font-bold cursor-pointer transition">
                <span x-text="waterFlowOn ? '💧 Water Flow: ON' : '💧 Water Flow: OFF'"></span>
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

    <!-- 2. ALL FILTERS BAR INSIDE CANVAS -->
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
                            ? 'background:linear-gradient(135deg,#06b6d4,#2563eb);color:#ffffff;border:1px solid transparent;box-shadow:0 4px 14px -3px rgba(6,182,212,0.55);'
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
                   class="w-44 sm:w-52 rounded-lg px-2.5 py-1 text-xs placeholder-slate-400 focus:outline-none focus:border-cyan-400">
        </div>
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

        <!-- RIGHT: Full-Width Long Serpentine Liquid-Flow Workflow Canvas -->
        <div class="flex-1 min-w-0 flex flex-col overflow-hidden">
            <!-- Overall Progress & Percentage HUD Bar -->
            <div class="shrink-0 px-5 py-3 border-b border-white/10 flex flex-wrap items-center justify-between gap-4"
                 style="background:rgba(15,23,42,0.58);">
                <div class="flex items-center gap-4 min-w-0 flex-1">
                    <div class="px-3.5 py-2 rounded-xl shrink-0 text-center"
                         :style="overallPercent() >= 100
                            ? 'background:rgba(16,185,129,0.16);border:1px solid rgba(16,185,129,0.45);'
                            : 'background:rgba(6,182,212,0.16);border:1px solid rgba(34,211,238,0.45);'">
                        <div class="text-xl sm:text-2xl font-black font-mono leading-none"
                             :style="overallPercent() >= 100 ? 'color:#34d399;' : 'color:#67e8f9;'"
                             x-text="overallPercent() + '%'">0%</div>
                        <div class="text-[9px] font-extrabold uppercase tracking-wider text-slate-300 mt-0.5">Overall</div>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <div class="text-xs sm:text-sm font-extrabold text-white truncate">
                                <span x-text="activeRun() ? activeRun().ref_id : activeBlueprint().label"></span>
                                <span class="text-slate-400 font-normal text-xs ml-1.5" x-text="replaying ? '· Live Water-Flow Step Replay' : (activeRun() ? ('· ' + activeRun().stage) : '· Ready to launch')"></span>
                            </div>
                            <span class="text-xs font-mono text-slate-300 shrink-0" x-show="activeRun()" x-text="liveSeconds(activeRun()) + (activeRun()?.tokens ? ' · ' + Number(activeRun().tokens).toLocaleString() + ' tok' : '')"></span>
                        </div>
                        <div class="h-2.5 rounded-full overflow-hidden" style="background:rgba(255,255,255,0.1);">
                            <div class="h-full rounded-full transition-all duration-500"
                                 :class="waterFlowOn ? 'im-bar-shimmer' : ''"
                                 :style="'width:' + overallPercent() + '%;background:linear-gradient(90deg,#06b6d4,#10b981);'"></div>
                        </div>
                    </div>
                </div>

                <!-- Output Action Buttons -->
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
                </div>
            </div>

            <!-- SERPENTINE BOX-TO-BOX LIQUID WATER-FLOW PIPELINE CANVAS -->
            <div class="flex-1 min-h-0 overflow-y-auto im-dark-scroll px-5 sm:px-8 py-6">
                <div class="max-w-[1440px] mx-auto">
                    <template x-for="(row, rIdx) in nodeRows()" :key="activeBlueprintKey() + '-row-' + rIdx">
                        <div>
                            <!-- Row of 3 Sleek Boxes Connected by Glowing Liquid Ropes (Serpentine S-Flow!) -->
                            <div class="grid items-center gap-0" style="grid-template-columns: 1fr 78px 1fr 78px 1fr;">
                                <template x-for="(cell, cIdx) in row.cells" :key="activeBlueprintKey() + '-n-' + cell.idx">
                                    <div class="contents" x-data="{ get idx() { return cell.idx; }, get node() { return cell.node; } }">
                                        <!-- Sleek Glass Workflow Box -->
                                        <div @click="selectedNodeIdx = (selectedNodeIdx === idx ? null : idx)"
                                             :class="[nodeState(idx) === 'active' ? 'im-node-active scale-[1.02] z-10' : '', selectedNodeIdx === idx ? 'ring-2 ring-cyan-400/90' : '']"
                                             :style="nodeState(idx) === 'done'
                                                ? 'background:linear-gradient(160deg,rgba(8,145,178,0.18) 0%,rgba(16,185,129,0.12) 45%,rgba(15,23,42,0.94) 100%);border:1.5px solid rgba(34,211,238,0.58);box-shadow:0 12px 30px -12px rgba(6,182,212,0.28);'
                                                : (nodeState(idx) === 'active'
                                                    ? 'background:linear-gradient(155deg,rgba(56,189,248,0.26) 0%,rgba(245,158,11,0.22) 52%,rgba(15,23,42,0.97) 100%);border:2px solid #38bdf8;'
                                                    : (nodeState(idx) === 'failed'
                                                        ? 'background:linear-gradient(155deg,rgba(244,63,94,0.24),rgba(15,23,42,0.96));border:1.5px solid #f43f5e;'
                                                        : 'background:linear-gradient(160deg,rgba(30,41,59,0.55),rgba(15,23,42,0.82));border:1px solid rgba(148,163,184,0.2);opacity:0.72;'))"
                                             class="relative rounded-2xl p-4 sm:p-5 transition-all duration-300 cursor-pointer hover:-translate-y-0.5 backdrop-blur-md">

                                            <!-- Floating "HERE NOW" Live Beacon on the Active Box -->
                                            <div x-show="nodeState(idx) === 'active'"
                                                 class="absolute -top-3 left-1/2 -translate-x-1/2 px-3 py-0.5 rounded-full text-[10px] font-black tracking-wider uppercase inline-flex items-center gap-1.5 whitespace-nowrap shadow-lg"
                                                 style="background:linear-gradient(90deg,#0284c7,#f59e0b);color:#ffffff;box-shadow:0 4px 14px rgba(56,189,248,0.55);">
                                                <span class="w-1.5 h-1.5 rounded-full bg-white animate-ping"></span>
                                                <span>Working Here Now</span>
                                            </div>

                                            <!-- Rope Socket Ports (Left / Right / Top / Bottom) -->
                                            <span x-show="cIdx > 0" class="im-socket"
                                                  :style="socketColor(hEdgeState(row, cIdx - 1)) + 'left:-8px;top:50%;transform:translateY(-50%);'"></span>
                                            <span x-show="cIdx < row.cells.length - 1" class="im-socket"
                                                  :style="socketColor(hEdgeState(row, cIdx)) + 'right:-8px;top:50%;transform:translateY(-50%);'"></span>
                                            <span x-show="rIdx > 0 && ((row.reversed && cIdx === 2) || (!row.reversed && cIdx === 0))" class="im-socket"
                                                  :style="socketColor(edgeState(idx - 1, idx)) + 'top:-8px;left:50%;transform:translateX(-50%);'"></span>
                                            <span x-show="rIdx < nodeRows().length - 1 && ((!row.reversed && cIdx === 2) || (row.reversed && cIdx === 0))" class="im-socket"
                                                  :style="socketColor(vEdgeState(row)) + 'bottom:-8px;left:50%;transform:translateX(-50%);'"></span>

                                            <!-- Top Row: Icon Badge + Step Number + Status Pill -->
                                            <div class="flex items-start justify-between gap-2 mb-3">
                                                <div class="flex items-center gap-2.5 min-w-0">
                                                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-base shrink-0"
                                                         :style="nodeState(idx) === 'active'
                                                            ? 'background:rgba(56,189,248,0.22);border:1px solid rgba(125,211,252,0.55);'
                                                            : (nodeState(idx) === 'done'
                                                                ? 'background:rgba(16,185,129,0.16);border:1px solid rgba(52,211,153,0.4);'
                                                                : 'background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);')"
                                                         x-text="node.icon"></div>
                                                    <div class="min-w-0">
                                                        <div class="font-mono text-[10px] font-extrabold tracking-widest uppercase"
                                                             :style="nodeState(idx) === 'active' ? 'color:#7dd3fc;' : (nodeState(idx) === 'done' ? 'color:#5eead4;' : 'color:#64748b;')"
                                                             x-text="'STEP ' + node.code"></div>
                                                        <div class="text-sm font-extrabold text-white leading-tight truncate" x-text="node.title"></div>
                                                    </div>
                                                </div>

                                                <div class="flex items-center gap-1.5 shrink-0">
                                                    <span x-show="nodeState(idx) === 'done'"
                                                          style="background:rgba(16,185,129,0.18);color:#6ee7b7;border:1px solid rgba(52,211,153,0.4);"
                                                          class="px-2 py-0.5 rounded-full text-[10px] font-black">✓ 100%</span>
                                                    <span x-show="nodeState(idx) === 'active'"
                                                          style="background:rgba(245,158,11,0.22);color:#fde047;border:1px solid rgba(251,191,36,0.5);"
                                                          class="px-2 py-0.5 rounded-full text-[10px] font-black font-mono inline-flex items-center gap-1">
                                                        <svg class="w-3 h-3 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" stroke-opacity="0.25"/><path d="M12 3a9 9 0 0 1 9 9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                                                        <span x-text="nodePercent(idx) + '%'"></span>
                                                    </span>
                                                    <span x-show="nodeState(idx) === 'failed'"
                                                          style="background:rgba(244,63,94,0.22);color:#fda4af;border:1px solid rgba(244,63,94,0.5);"
                                                          class="px-2 py-0.5 rounded-full text-[10px] font-black">✕ QC</span>
                                                    <span x-show="nodeState(idx) === 'pending'"
                                                          style="background:rgba(148,163,184,0.1);color:#64748b;border:1px solid rgba(148,163,184,0.18);"
                                                          class="px-2 py-0.5 rounded-full text-[10px] font-bold">WAIT</span>
                                                </div>
                                            </div>

                                            <!-- Subtitle -->
                                            <div class="text-[11.5px] text-slate-300/90 leading-snug" x-text="node.sub"></div>

                                            <!-- Liquid Progress Gauge inside Box -->
                                            <div class="mt-3 pt-2.5 border-t border-white/10">
                                                <div class="h-1.5 rounded-full overflow-hidden mb-1.5" style="background:rgba(255,255,255,0.08);">
                                                    <div class="h-full rounded-full transition-all duration-500"
                                                         :class="(nodeState(idx) === 'active' && waterFlowOn) ? 'im-bar-shimmer' : ''"
                                                         :style="'width:' + nodePercent(idx) + '%;background:' + (nodeState(idx) === 'done' ? 'linear-gradient(90deg,#06b6d4,#10b981)' : (nodeState(idx) === 'failed' ? '#f43f5e' : 'linear-gradient(90deg,#38bdf8,#f59e0b)'))"></div>
                                                </div>
                                                <div class="flex items-center justify-between text-[10px] font-bold">
                                                    <span :style="nodeState(idx) === 'done' ? 'color:#5eead4;' : (nodeState(idx) === 'active' ? 'color:#fde047;' : (nodeState(idx) === 'failed' ? 'color:#fda4af;' : 'color:#64748b;'))"
                                                          x-text="nodeState(idx) === 'done' ? 'Flow Passed' : (nodeState(idx) === 'active' ? '● Active Box · Processing...' : (nodeState(idx) === 'failed' ? 'Stopped at QC' : 'Waiting for flow'))"></span>
                                                    <span class="font-mono text-slate-400" x-show="nodeState(idx) === 'active'" x-text="replaying ? 'live' : liveSeconds(activeRun())"></span>
                                                </div>
                                            </div>

                                            <!-- Expandable Step Detail on Click -->
                                            <div x-show="selectedNodeIdx === idx" x-cloak class="mt-2.5 pt-2 border-t border-cyan-400/25 text-[11px] text-cyan-100/90 leading-relaxed" x-text="node.detail"></div>
                                        </div>

                                        <!-- HORIZONTAL LIQUID ROPE / PIPE CONNECTOR (Box-to-Box, Zero Arrows!) -->
                                        <div x-show="cIdx < row.cells.length - 1" class="flex items-center px-0">
                                            <div class="im-rope-h">
                                                <!-- Flowing Liquid Stream inside the Rope -->
                                                <div x-show="hEdgeState(row, cIdx) !== 'pending'"
                                                     class="im-liquid-h"
                                                     :class="[
                                                        hEdgeState(row, cIdx) === 'failed' ? 'im-liquid-failed-h' : (hEdgeState(row, cIdx) === 'active' ? 'im-liquid-active-h' : 'im-liquid-done-h'),
                                                        waterFlowOn && hEdgeState(row, cIdx) !== 'failed'
                                                            ? (row.reversed
                                                                ? (hEdgeState(row, cIdx) === 'active' ? 'im-flow-rtl-fast' : 'im-flow-rtl')
                                                                : (hEdgeState(row, cIdx) === 'active' ? 'im-flow-ltr-fast' : 'im-flow-ltr'))
                                                            : ''
                                                     ]"></div>
                                                <!-- Luminous Gliding Water Droplets Flowing Directionally -->
                                                <template x-if="waterFlowOn && (hEdgeState(row, cIdx) === 'done' || hEdgeState(row, cIdx) === 'active')">
                                                    <div>
                                                        <span class="im-bead-h"
                                                              :class="row.reversed ? (hEdgeState(row, cIdx) === 'active' ? 'im-bead-rtl-fast' : 'im-bead-rtl') : (hEdgeState(row, cIdx) === 'active' ? 'im-bead-ltr-fast' : 'im-bead-ltr')"></span>
                                                        <span class="im-bead-h" style="animation-delay:0.45s;"
                                                              :class="row.reversed ? (hEdgeState(row, cIdx) === 'active' ? 'im-bead-rtl-fast' : 'im-bead-rtl') : (hEdgeState(row, cIdx) === 'active' ? 'im-bead-ltr-fast' : 'im-bead-ltr')"></span>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <!-- STRAIGHT VERTICAL LIQUID ROPE CONNECTING ROW TURN TO NEXT BOX BELOW (No Diagonal Backwards Line!) -->
                            <div x-show="rIdx < nodeRows().length - 1"
                                 class="grid items-center gap-0"
                                 style="grid-template-columns: 1fr 78px 1fr 78px 1fr;">
                                <!-- Left Column Vertical Rope (when reversed row turns down to next row's left box: 06 -> 07) -->
                                <div class="flex justify-center">
                                    <div x-show="row.reversed" class="im-rope-v">
                                        <div x-show="vEdgeState(row) !== 'pending'"
                                             class="im-liquid-v"
                                             :class="[
                                                vEdgeState(row) === 'failed' ? 'im-liquid-failed-h' : (vEdgeState(row) === 'active' ? 'im-liquid-active-v' : 'im-liquid-done-v'),
                                                waterFlowOn && vEdgeState(row) !== 'failed'
                                                    ? (vEdgeState(row) === 'active' ? 'im-flow-ttb-fast' : 'im-flow-ttb')
                                                    : ''
                                             ]"></div>
                                        <template x-if="waterFlowOn && (vEdgeState(row) === 'done' || vEdgeState(row) === 'active')">
                                            <div>
                                                <span class="im-bead-v" :class="vEdgeState(row) === 'active' ? 'im-bead-ttb-fast' : 'im-bead-ttb'"></span>
                                                <span class="im-bead-v" style="animation-delay:0.4s;" :class="vEdgeState(row) === 'active' ? 'im-bead-ttb-fast' : 'im-bead-ttb'"></span>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                                <div></div>
                                <div></div>
                                <div></div>
                                <!-- Right Column Vertical Rope (when normal row turns down to next row's right box: 03 -> 04) -->
                                <div class="flex justify-center">
                                    <div x-show="!row.reversed" class="im-rope-v">
                                        <div x-show="vEdgeState(row) !== 'pending'"
                                             class="im-liquid-v"
                                             :class="[
                                                vEdgeState(row) === 'failed' ? 'im-liquid-failed-h' : (vEdgeState(row) === 'active' ? 'im-liquid-active-v' : 'im-liquid-done-v'),
                                                waterFlowOn && vEdgeState(row) !== 'failed'
                                                    ? (vEdgeState(row) === 'active' ? 'im-flow-ttb-fast' : 'im-flow-ttb')
                                                    : ''
                                             ]"></div>
                                        <template x-if="waterFlowOn && (vEdgeState(row) === 'done' || vEdgeState(row) === 'active')">
                                            <div>
                                                <span class="im-bead-v" :class="vEdgeState(row) === 'active' ? 'im-bead-ttb-fast' : 'im-bead-ttb'"></span>
                                                <span class="im-bead-v" style="animation-delay:0.4s;" :class="vEdgeState(row) === 'active' ? 'im-bead-ttb-fast' : 'im-bead-ttb'"></span>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
