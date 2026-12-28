@php
    $isAutoOn = \App\Models\Ai\AiSetting::isAutomationEnabled();
    $pageMeta = match (true) {
        request()->routeIs('n8n.digital')   => ['title' => 'Website Builder & Digital AI Hub', 'sub' => 'Fast Framework & WordPress + Plugins Builder, Website QC & Schedules · Team A ↔ Team B Cross-Review'],
        request()->routeIs('n8n.blogs')     => ['title' => 'SEO Blogs & Google Docs Engine', 'sub' => 'Contractor-grade buying guides (Stone Crusher standard) + 3 SKU image prompts + WordPress Drafts + .docx'],
        request()->routeIs('n8n.social')    => ['title' => '7-Channel Social Media Hub (19:00 ICT)', 'sub' => 'Asia/Phnom_Penh · Modular API Auto-Post + Telegram/Slack Ready-to-Post Packs across all 7 platforms'],
        request()->routeIs('n8n.monitor')   => ['title' => 'Live Workflow Canvas & Monitor', 'sub' => 'Real-time red-flow pipeline progress across Websites, SEO Blogs, Social Media & QC'],
        request()->routeIs('n8n.reviews')   => ['title' => 'AI Drafts & Reviews', 'sub' => 'Human-in-the-loop approval queue · Maker ≠ Checker enforced'],
        request()->routeIs('n8n.workflows') => ['title' => 'n8n Studio & Workflows', 'sub' => 'Live visual workflow canvas for Website, QC, Blog, SMM & Product Content automations'],
        request()->routeIs('n8n.access')    => ['title' => 'Users, Login & Security', 'sub' => 'Create accounts, reset passwords, lockout control, rate limiting & RBAC cross-QC roles'],
        request()->routeIs('n8n.settings')  => ['title' => 'Tokens & Settings', 'sub' => 'Hashed service tokens, kill switch & webhook endpoints'],
        request()->routeIs('n8n.audit-log') => ['title' => 'Audit Log', 'sub' => 'Tamper-proof append-only security & AI decision trail'],
        default                             => ['title' => 'n8n Automation Dashboard', 'sub' => 'Real-time Digital Media AI quality, latency, and token analytics (Websites, QC, Blogs & Social Content)'],
    };
@endphp

<style>
    @keyframes kiuqAuraShift {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }
    @keyframes kiuqFadeUp {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .kiuq-fade-up {
        animation: kiuqFadeUp 380ms cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .n8n-hero {
        position: relative; overflow: hidden;
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;
        padding: 16px 22px; border-radius: 20px; margin-bottom: 18px;
        background: linear-gradient(125deg, #0b1120 0%, #161d31 45%, #311020 75%, #0f172a 100%);
        background-size: 220% 220%;
        animation: kiuqAuraShift 12s ease infinite;
        color: #ffffff; box-shadow: 0 14px 32px -12px rgba(15, 23, 42, 0.55);
        border: 1px solid rgba(255, 255, 255, 0.09);
    }
    .n8n-status-pill {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 6px 13px; border-radius: 999px; font-size: 12px; font-weight: 700;
        text-decoration: none; transition: opacity 0.15s;
    }
    .n8n-status-pill:hover { opacity: 0.88; }
    .n8n-status-pill.is-on {
        background: rgba(16, 185, 129, 0.16); color: #6ee7b7; border: 1px solid rgba(52, 211, 153, 0.35);
    }
    .n8n-status-pill.is-off {
        background: rgba(148, 163, 184, 0.16); color: #e2e8f0; border: 1px solid rgba(148, 163, 184, 0.3);
    }
    .n8n-btn-primary {
        position: relative; overflow: hidden;
        display: inline-flex; align-items: center; gap: 6px;
        padding: 8px 16px; border-radius: 11px; font-size: 12.5px; font-weight: 700;
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 55%, #e11d48 100%);
        color: #ffffff !important; border: none; cursor: pointer; text-decoration: none;
        box-shadow: 0 6px 16px -3px rgba(225, 29, 72, 0.48); transition: transform 0.16s cubic-bezier(0.22,1,0.36,1), box-shadow 0.16s, filter 0.16s;
    }
    .n8n-btn-primary::after {
        content: ""; position: absolute; inset: 0;
        background: linear-gradient(110deg, transparent 25%, rgba(255,255,255,0.28) 50%, transparent 75%);
        transform: translateX(-120%); transition: transform 520ms ease;
        pointer-events: none;
    }
    .n8n-btn-primary:hover::after { transform: translateX(120%); }
    .n8n-btn-primary:hover { transform: translateY(-2px); filter: brightness(1.06); box-shadow: 0 12px 24px -5px rgba(225, 29, 72, 0.65); }
    .n8n-btn-secondary {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 7px 13px; border-radius: 10px; font-size: 12px; font-weight: 700;
        background: #ffffff; color: #1e293b !important; border: 1px solid #cbd5e1;
        cursor: pointer; text-decoration: none; transition: transform 0.14s, background 0.14s, border-color 0.14s;
    }
    .n8n-btn-secondary:hover { transform: translateY(-1px); background: #f8fafc; border-color: #94a3b8; }
    html.dark .n8n-btn-secondary { background: #1e293b; color: #f1f5f9 !important; border-color: #334155; }
    html.dark .n8n-btn-secondary:hover { background: #334155; border-color: #475569; }
    .n8n-card {
        border-radius: 18px; border: 1px solid #e2e8f0; background: #ffffff;
        box-shadow: 0 4px 18px -6px rgba(15, 23, 42, 0.08);
        transition: border-color 180ms ease, box-shadow 200ms ease, transform 180ms ease;
    }
    .n8n-card:hover {
        box-shadow: 0 12px 28px -10px rgba(15, 23, 42, 0.14);
    }
    html.dark .n8n-card { border-color: #1e293b; background: #0f172a; }
    html.dark .n8n-card:hover { border-color: rgba(244, 63, 94, 0.25); box-shadow: 0 16px 34px -12px rgba(0, 0, 0, 0.55); }
    .n8n-kpi-tile {
        padding: 14px 16px; border-radius: 14px; border: 1px solid #e2e8f0; background: #f8fafc;
        transition: transform 0.12s, border-color 0.12s;
    }
    .n8n-kpi-tile:hover { transform: translateY(-1px); border-color: #cbd5e1; }
    html.dark .n8n-kpi-tile { background: #1e293b; border-color: #334155; }
    .n8n-studio-frame-wrap {
        width: 100%; height: calc(100vh - 205px); min-height: 720px;
        border-radius: 16px; border: 1px solid #e2e8f0; background: #ffffff;
        overflow: hidden; box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.14);
    }
    .n8n-studio-frame-wrap.is-fullscreen {
        height: calc(100vh - 76px) !important; min-height: 0 !important; border-radius: 12px;
    }
    html.dark .n8n-studio-frame-wrap { border-color: #1e293b; background: #0f172a; }
    .n8n-seg-bar {
        display: inline-flex; align-items: center; gap: 2px; padding: 3px;
        border-radius: 11px; background: #f1f5f9; border: 1px solid #e2e8f0;
    }
    html.dark .n8n-seg-bar { background: #1e293b; border-color: #334155; }
    .n8n-seg-btn {
        padding: 5px 11px; border-radius: 8px; font-size: 12px; font-weight: 600;
        color: #475569; background: transparent; border: none; cursor: pointer; transition: all 0.12s;
    }
    .n8n-seg-btn:hover { color: #0f172a; }
    .n8n-seg-btn.is-active {
        background: #ffffff; color: #ea4b71; box-shadow: 0 1px 4px rgba(15,23,42,0.1);
    }
    html.dark .n8n-seg-btn { color: #cbd5e1; }
    html.dark .n8n-seg-btn.is-active { background: #0f172a; color: #ff7e98; }

    /* Real-time UI animations for live process monitoring */
    @keyframes im-radar {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.65); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }
    @keyframes im-radar-amber {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(245, 158, 11, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
    }
    @keyframes im-shimmer {
        0% { background-position: -220px 0; }
        100% { background-position: 220px 0; }
    }
    @keyframes im-flow-dash {
        to { stroke-dashoffset: -28; }
    }
    @keyframes im-rise {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .im-radar-green { animation: im-radar 1.8s infinite; }
    .im-radar-amber { animation: im-radar-amber 1.4s infinite; }
    .im-card-enter { animation: im-rise 280ms cubic-bezier(0.22, 1, 0.36, 1) both; }
    .im-bar-shimmer {
        background-image: linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.42) 50%, rgba(255,255,255,0) 100%);
        background-size: 220px 100%;
        animation: im-shimmer 1.3s linear infinite;
    }
    .im-flow-dash {
        stroke-dasharray: 7 7;
        animation: im-flow-dash 1.1s linear infinite;
    }
    @keyframes im-node-pulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.45), 0 12px 28px -8px rgba(245, 158, 11, 0.35); }
        50% { box-shadow: 0 0 0 8px rgba(245, 158, 11, 0), 0 14px 34px -6px rgba(245, 158, 11, 0.55); }
    }
    .im-node-active {
        animation: im-node-pulse 1.6s ease-in-out infinite;
    }
    .im-canvas-grid {
        background-color: #090e1c;
        background-image:
            radial-gradient(rgba(148, 163, 184, 0.22) 1px, transparent 1px),
            radial-gradient(circle at 18% 20%, rgba(234, 75, 113, 0.14), transparent 42%),
            radial-gradient(circle at 82% 75%, rgba(56, 189, 248, 0.12), transparent 45%);
        background-size: 22px 22px, 100% 100%, 100% 100%;
    }
</style>

<div class="n8n-hero">
    <div class="flex items-center gap-3.5">
        <img src="{{ asset('favicon.svg') }}?v=4" alt="kiuQ Automation" class="w-11 h-11 rounded-xl shadow-lg shadow-red-600/35 ring-1 ring-white/15 shrink-0">
        <div>
            <h1 style="font-size:18px;font-weight:800;line-height:1.2;color:#ffffff;margin:0;">{{ $pageMeta['title'] }}</h1>
            <p style="font-size:12px;color:#cbd5e1;margin:2px 0 0 0;">{{ $pageMeta['sub'] }}</p>
        </div>
    </div>
    <div class="flex items-center gap-2.5">
        @if($isAutoOn)
            <a href="{{ route('n8n.settings') }}" class="n8n-status-pill is-on">
                <span style="width:8px;height:8px;border-radius:999px;background:#34d399;display:inline-block;"></span>
                Automation ON
            </a>
        @else
            <a href="{{ route('n8n.settings') }}" class="n8n-status-pill is-off">
                <span style="width:8px;height:8px;border-radius:999px;background:#94a3b8;display:inline-block;"></span>
                Automation OFF · Enable
            </a>
        @endif
    </div>
</div>

@if(session('success'))
    <div style="background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;" class="mb-4 px-4 py-3 rounded-xl text-xs font-semibold shadow-xs">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div style="background:#fff1f2;border:1px solid #fecdd3;color:#9f1239;" class="mb-4 px-4 py-3 rounded-xl text-xs font-semibold shadow-xs">
        {{ session('error') }}
    </div>
@endif
