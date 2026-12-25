@extends('layouts.app')
@section('title', 'n8n — Studio & Workflows')
@section('page_title', 'n8n Studio & Workflows')

@section('content')
<div x-data="{
        editorBase: @js($editorUrl),
        currentPath: '/home/workflows',
        fullscreen: false,
        showCatalog: false,
        showChannels: false,
        teamFilter: 'all',
        init() {
            // Keep iframe host same-site with current browser host on localhost/127.0.0.1 so n8n login cookie works inside iframe!
            try {
                const u = new URL(this.editorBase);
                const curHost = window.location.hostname;
                if ((curHost === 'localhost' || curHost === '127.0.0.1') && (u.hostname === 'localhost' || u.hostname === '127.0.0.1')) {
                    u.hostname = curHost;
                    this.editorBase = u.origin;
                }
            } catch (e) {}
        },
        openInFrame(path) {
            this.currentPath = path;
            this.showCatalog = false;
            this.showChannels = false;
        },
        get iframeSrc() {
            return this.editorBase + this.currentPath;
        }
     }"
     :style="fullscreen ? 'position:fixed;inset:0;z-index:95;background:#f8fafc;padding:12px;display:flex;flex-direction:column;' : ''"
     :class="fullscreen ? '' : 'max-w-[1600px] mx-auto px-4 sm:px-6 py-4'">

    <div x-show="!fullscreen">
        @include('n8n.partials.nav')
    </div>

    <!-- Top Studio Control Bar -->
    <div style="border-radius:14px;" class="border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-3.5 py-2.5 mb-3 flex flex-wrap items-center justify-between gap-2 shadow-xs">
        <div class="flex items-center gap-2.5 flex-wrap">
            <span style="{{ $n8nHealthy ? 'background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;' : 'background:#fff1f2;color:#be123c;border:1px solid #fecdd3;' }}"
                  class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold">
                <span style="width:7px;height:7px;border-radius:999px;background:{{ $n8nHealthy ? '#10b981' : '#e11d48' }};display:inline-block;"></span>
                {{ $n8nHealthy ? 'n8n Live · ' . count($catalog) . ' Workflows' : 'n8n Offline' }}
            </span>

            <div class="n8n-seg-bar">
                <button type="button" @click="openInFrame('/home/workflows')" :class="currentPath === '/home/workflows' ? 'is-active' : ''" class="n8n-seg-btn">Workflows</button>
                <button type="button" @click="openInFrame('/home/executions')" :class="currentPath === '/home/executions' ? 'is-active' : ''" class="n8n-seg-btn">Executions</button>
                <button type="button" @click="openInFrame('/home/credentials')" :class="currentPath === '/home/credentials' ? 'is-active' : ''" class="n8n-seg-btn">Credentials</button>
                <button type="button" @click="openInFrame('/home/variables')" :class="currentPath === '/home/variables' ? 'is-active' : ''" class="n8n-seg-btn">Variables</button>
                <button type="button" @click="openInFrame('/workflow/new')" :class="currentPath === '/workflow/new' ? 'is-active' : ''" class="n8n-seg-btn">+ New</button>
            </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <button type="button" @click="showCatalog = !showCatalog; if(showCatalog) showChannels = false" class="n8n-btn-secondary">
                <span x-text="showCatalog ? 'Hide Team Workflows' : 'Team Workflows ({{ count($catalog) }})'"></span>
            </button>
            <button type="button" @click="showChannels = !showChannels; if(showChannels) showCatalog = false" class="n8n-btn-secondary">
                <span x-text="showChannels ? 'Hide Connectors' : 'Connect Sites / Social / Marketplaces'"></span>
            </button>
            <button type="button" @click="fullscreen = !fullscreen" class="n8n-btn-secondary">
                <span x-text="fullscreen ? 'Exit Fullscreen' : 'Fullscreen'"></span>
            </button>
            <a :href="iframeSrc" target="_blank" rel="noopener" class="n8n-btn-primary">
                Open Standalone ↗
            </a>
        </div>
    </div>

    <!-- Collapsible Channel Connectors Hub (eBay, Email, Websites, Ecwid, Amazon/Walmart, SMM) -->
    <div x-show="showChannels" x-cloak class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 mb-3 shadow-sm">
        <div class="flex items-center justify-between gap-2 mb-3">
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Connect Company Channels to n8n</h3>
                <p class="text-xs text-slate-500">Click any channel to open n8n Credentials directly inside Studio and link your API / OAuth account.</p>
            </div>
            <button type="button" @click="openInFrame('/home/credentials')" class="n8n-btn-primary">Open Credentials Tab</button>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach([
                ['title' => 'Websites & WordPress + Ecwid', 'badge' => 'Web & Blogs', 'color' => '#7c3aed', 'desc' => 'Add WordPress App Password & Ecwid Token to auto-build clean-URL websites, publish SEO blogs & run automated Website QC checks.'],
                ['title' => 'Social Media (FB / IG / TikTok / YT)', 'badge' => 'SMM Content', 'color' => '#db2777', 'desc' => 'Link Meta Graph API or Buffer/Metricool to auto-schedule the 7-day product social calendar & creative briefs.'],
                ['title' => 'eBay Seller API', 'badge' => 'Product Listings', 'color' => '#2563eb', 'desc' => 'Connect eBay OAuth2 to push human-approved product listings and SEO optimizations from Digital workflows.'],
                ['title' => 'Amazon SP-API & Walmart', 'badge' => 'Marketplaces', 'color' => '#d97706', 'desc' => 'Connect LWA (Amazon) or Walmart Developer OAuth2 to push approved product listing drafts for Listing Specialists.'],
                ['title' => 'KIUQ Service Token', 'badge' => 'Core Bridge', 'color' => '#ea4b71', 'desc' => 'Generate a hashed Bearer token in Tokens & Settings so n8n securely reads /api/products and writes Kanban tasks & drafts.'],
            ] as $ch)
                <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 p-3 flex flex-col justify-between gap-2">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <span class="text-xs font-extrabold text-slate-900 dark:text-white">{{ $ch['title'] }}</span>
                            <span style="background:{{ $ch['color'] }}18;color:{{ $ch['color'] }};" class="px-2 py-0.5 rounded-full text-[10px] font-bold">{{ $ch['badge'] }}</span>
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed">{{ $ch['desc'] }}</p>
                    </div>
                    <button type="button" @click="openInFrame('/home/credentials')" class="n8n-btn-secondary w-full justify-center text-[11px]">
                        Configure Credential in Studio
                    </button>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Collapsible 12-Workflow Team Catalog + Quick Webhook Test Bar -->
    <div x-show="showCatalog" x-cloak class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 mb-3 space-y-3 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-1.5 flex-wrap text-xs font-bold">
                <span class="text-slate-500 mr-1">Filter Team:</span>
                @foreach(['all' => 'All (' . count($catalog) . ')', 'digital' => 'Digital Media (7)', 'qc' => 'Cross-QC (1)'] as $fk => $fl)
                    <button type="button" @click="teamFilter = '{{ $fk }}'"
                            :style="teamFilter === '{{ $fk }}' ? 'background:#0f172a;color:#ffffff;' : 'background:#f1f5f9;color:#475569;'"
                            class="px-2.5 py-1 rounded-lg transition cursor-pointer border-0 text-xs font-bold">{{ $fl }}</button>
                @endforeach
            </div>
            <div class="flex flex-wrap items-center gap-1.5">
                @foreach(['new-product' => 'Test Product', 'blog-brief' => 'Test SEO Blog', 'smm-calendar' => 'Test SMM', 'website-qc' => 'Test Site QC'] as $preset => $label)
                    <form method="POST" action="{{ route('n8n.workflows.test') }}" class="inline">
                        @csrf
                        <input type="hidden" name="preset" value="{{ $preset }}">
                        <button type="submit" style="background:#fff7ed;color:#c2410c;border:1px solid #fed7aa;" class="px-2.5 py-1 rounded-lg text-[11px] font-bold cursor-pointer">
                            ▶ {{ $label }}
                        </button>
                    </form>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3" style="max-height:340px;overflow-y:auto;">
            @foreach($catalog as $wf)
                <div x-show="teamFilter === 'all' || teamFilter === '{{ $wf['dept'] }}'"
                     class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 p-3 flex flex-col justify-between gap-2">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <span style="background:{{ $wf['dept'] === 'crm' ? '#dbeafe' : ($wf['dept'] === 'digital' ? '#f3e8ff' : ($wf['dept'] === 'qc' ? '#d1fae5' : '#fef3c7')) }};color:{{ $wf['dept'] === 'crm' ? '#1d4ed8' : ($wf['dept'] === 'digital' ? '#7e22ce' : ($wf['dept'] === 'qc' ? '#047857' : '#b45309')) }};"
                                  class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase">
                                {{ $wf['team'] }}
                            </span>
                            <span class="text-[10px] font-mono text-slate-400">{{ $wf['path'] }}</span>
                        </div>
                        <h4 class="text-xs font-bold text-slate-900 dark:text-white leading-snug">{{ $wf['name'] }}</h4>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">{{ $wf['desc'] }}</p>
                    </div>
                    <div class="flex items-center gap-2 pt-1">
                        <button type="button" @click="openInFrame('/workflow/{{ $wf['id'] }}')"
                                style="background:#0f172a;color:#ffffff;"
                                class="flex-1 px-2.5 py-1.5 rounded-lg text-[11px] font-bold cursor-pointer border-0">
                            Open Canvas Here
                        </button>
                        <a :href="editorBase + '/workflow/{{ $wf['id'] }}'" target="_blank" rel="noopener" class="n8n-btn-secondary !py-1 !px-2.5 text-[11px]">
                            ↗
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Full-Height Interactive Embedded n8n Studio (Workflows, Visual Canvas, Credentials, Executions, Variables) -->
    <div class="n8n-studio-frame-wrap" :class="fullscreen ? 'is-fullscreen' : ''">
        <iframe :src="iframeSrc"
                title="KIUQ n8n Studio"
                style="width:100%;height:100%;border:0;display:block;"
                allow="clipboard-read; clipboard-write; fullscreen"></iframe>
    </div>
</div>
@endsection
