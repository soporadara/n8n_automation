@extends('layouts.app')
@section('title', 'n8n — Digital AI Hub')
@section('page_title', 'Digital AI Hub')

@section('content')
@php
    $initialTab = request()->query('tab');
    if (! in_array($initialTab, ['queue', 'create', 'websites', 'schedules'], true)) {
        $initialTab = (request()->has('squad') || request()->has('status') || request()->has('q')) ? 'queue' : 'create';
    }
@endphp
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-5"
     x-data="{
        tab: '{{ $initialTab }}',
        launchTab: 'website_build',
        setTab(t) {
            this.tab = t;
            const url = new URL(window.location.href);
            url.searchParams.set('tab', t);
            window.history.replaceState({}, '', url);
        }
     }">
    @include('n8n.partials.nav')

    <!-- Clean 4-Section Workspace Switcher -->
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div class="n8n-seg-bar">
            <button type="button" @click="setTab('create')" :class="tab === 'create' ? 'is-active' : ''" class="n8n-seg-btn">
                Create
            </button>
            <button type="button" @click="setTab('queue')" :class="tab === 'queue' ? 'is-active' : ''" class="n8n-seg-btn">
                Review Queue
                @if($counts['all'] > 0)
                    <span style="background:#fef3c7;color:#92400e;" class="ml-1 px-1.5 py-0.5 rounded-full text-[10px] font-black">{{ $counts['all'] }}</span>
                @endif
            </button>
            <button type="button" @click="setTab('websites')" :class="tab === 'websites' ? 'is-active' : ''" class="n8n-seg-btn">
                Websites
                <span style="background:#f1f5f9;color:#475569;" class="ml-1 px-1.5 py-0.5 rounded-full text-[10px] font-black">{{ count($generatedWebsites) }}</span>
            </button>
            <button type="button" @click="setTab('schedules')" :class="tab === 'schedules' ? 'is-active' : ''" class="n8n-seg-btn">
                Schedules
            </button>
        </div>

        <a href="{{ route('n8n.monitor') }}" class="n8n-btn-secondary text-xs" style="text-decoration:none;">
            <span style="display:inline-block;width:7px;height:7px;border-radius:999px;background:#10b981;"></span>
            Live Monitor
        </a>
    </div>

    <!-- ========================================================= -->
    <!-- TAB 1: CREATE (Clean, Distraction-Free Automation Runner) -->
    <!-- ========================================================= -->
    <div x-show="tab === 'create'" x-cloak class="n8n-card p-6">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
            <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Run Digital Automation</h2>
            <div class="n8n-seg-bar">
                <button type="button" @click="launchTab = 'blog'" :class="launchTab === 'blog' ? 'is-active' : ''" class="n8n-seg-btn">SEO Blog</button>
                <button type="button" @click="launchTab = 'smm'" :class="launchTab === 'smm' ? 'is-active' : ''" class="n8n-seg-btn">SMM Calendar</button>
                <button type="button" @click="launchTab = 'creative'" :class="launchTab === 'creative' ? 'is-active' : ''" class="n8n-seg-btn">Graphic &amp; Video</button>
                <button type="button" @click="launchTab = 'website_build'" :class="launchTab === 'website_build' ? 'is-active' : ''" class="n8n-seg-btn">Website</button>
                <button type="button" @click="launchTab = 'website_qc'" :class="launchTab === 'website_qc' ? 'is-active' : ''" class="n8n-seg-btn">Site QC</button>
            </div>
        </div>

        <!-- SEO Blog -->
        <form x-show="launchTab === 'blog'" method="POST" action="{{ route('n8n.digital.launch') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            @csrf
            <input type="hidden" name="action_type" value="blog">
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Class</label>
                <select name="website_class" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2.5 text-xs">
                    @for($i = 1; $i <= 9; $i++)
                        <option value="Class {{ $i }}">Class {{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="md:col-span-5">
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Blog Topic</label>
                <input type="text" name="topic" required placeholder="e.g. Best 1.8-Ton Mini Excavator for Landscaping 2026" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2.5 text-xs">
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Target Website</label>
                <input type="text" name="website" placeholder="typhonmachinery.com" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2.5 text-xs">
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="n8n-btn-primary w-full justify-center py-2.5">Generate Blog</button>
            </div>
        </form>

        <!-- 7-Platform SMM -->
        <form x-show="launchTab === 'smm'" x-cloak method="POST" action="{{ route('n8n.digital.launch') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            @csrf
            <input type="hidden" name="action_type" value="smm">
            <div class="md:col-span-6">
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Next-Week Campaign (+7d)</label>
                <input type="text" name="topic" required placeholder="e.g. Winter Heavy Equipment Clearance" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2.5 text-xs">
            </div>
            <div class="md:col-span-4">
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Featured Model</label>
                <input type="text" name="model" placeholder="TY-100 Mini Excavator" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2.5 text-xs">
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="n8n-btn-primary w-full justify-center py-2.5">Generate SMM</button>
            </div>
        </form>

        <!-- Graphic & Video -->
        <form x-show="launchTab === 'creative'" x-cloak method="POST" action="{{ route('n8n.digital.launch') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            @csrf
            <input type="hidden" name="action_type" value="creative">
            <div class="md:col-span-5">
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Machine Model</label>
                <input type="text" name="model" required placeholder="TY-100 Mini Excavator" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2.5 text-xs">
            </div>
            <div class="md:col-span-5">
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">eBay Store Name</label>
                <input type="text" name="brand_name" placeholder="Typhon Machinery Official eBay" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2.5 text-xs">
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="n8n-btn-primary w-full justify-center py-2.5">Create Brief</button>
            </div>
        </form>

        <!-- Auto-Build Website (Sequential web1, web2... · Framework or WordPress + Plugins · Antigravity Full-Access Auto-Run) -->
        <form x-show="launchTab === 'website_build'" x-cloak method="POST" action="{{ route('n8n.digital.launch') }}"
              x-data="{ siteMode: 'landing', stack: 'framework', buildEngine: '{{ (!empty($agyStatus['enabled']) && ($agyStatus['mode'] ?? 'always_agy') === 'always_agy') ? 'agy_cli' : 'gemini_fast' }}', showScript: false, submitting: false }"
              @submit="submitting = true"
              class="space-y-4">
            @csrf
            <input type="hidden" name="action_type" value="website_build">
            <input type="hidden" name="site_mode" :value="siteMode">
            <input type="hidden" name="stack" :value="stack">
            <input type="hidden" name="build_engine" :value="buildEngine">

            <!-- Antigravity Connection Status Banner -->
            <div class="flex flex-wrap items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl border {{ !empty($agyStatus['installed']) ? 'border-emerald-200 bg-emerald-50/70 dark:bg-emerald-950/30 dark:border-emerald-800' : 'border-amber-200 bg-amber-50' }} text-xs">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full {{ !empty($agyStatus['installed']) ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                    <span class="font-extrabold text-slate-900 dark:text-white">
                        {{ !empty($agyStatus['installed']) ? 'Antigravity (agy CLI) Connected · Full-Access Auto-Run Ready' : 'Antigravity CLI not detected' }}
                    </span>
                    @if(!empty($agyStatus['installed']))
                        <span class="font-mono text-[10.5px] text-slate-500">({{ $agyStatus['effort'] ?? 'medium' }} effort · non-blocking live build)</span>
                    @endif
                </div>
                <a href="{{ route('n8n.settings') }}" class="text-[11px] font-bold text-indigo-600 dark:text-indigo-400 hover:underline" style="text-decoration:none;">Configure Antigravity →</a>
            </div>

            <!-- 1. Choose Platform (ONLY Framework vs WordPress + Plugins) + Site Mode -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" @click="stack = 'framework'"
                            :style="stack === 'framework' ? 'border:2px solid #059669;background:#ecfdf5;' : 'border:1px solid #e2e8f0;background:#fff;'"
                            class="rounded-xl p-3 text-left transition cursor-pointer">
                        <div class="text-xs font-extrabold text-slate-900">⚡ Framework Website</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Fast animated UI · HTML/CSS/JS + React + SQL DB</div>
                    </button>
                    <button type="button" @click="stack = 'wordpress'"
                            :style="stack === 'wordpress' ? 'border:2px solid #2563eb;background:#eff6ff;' : 'border:1px solid #e2e8f0;background:#fff;'"
                            class="rounded-xl p-3 text-left transition cursor-pointer">
                        <div class="text-xs font-extrabold text-slate-900">🟦 WordPress + Plugins</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">WP Theme + Custom Plugin + SEO/Cache/Ecwid Pack + SQL</div>
                    </button>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" @click="siteMode = 'ecommerce'"
                            :style="siteMode === 'ecommerce' ? 'border:2px solid #ea4b71;background:#fff1f2;' : 'border:1px solid #e2e8f0;background:#fff;'"
                            class="rounded-xl p-3 text-left transition cursor-pointer">
                        <div class="text-xs font-extrabold text-slate-900">🛒 Full-Menu E-Commerce</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Home, Shop, Guides, About, Contact + Front Products → Store</div>
                    </button>
                    <button type="button" @click="siteMode = 'landing'"
                            :style="siteMode === 'landing' ? 'border:2px solid #ea4b71;background:#fff1f2;' : 'border:1px solid #e2e8f0;background:#fff;'"
                            class="rounded-xl p-3 text-left transition cursor-pointer">
                        <div class="text-xs font-extrabold text-slate-900">🎯 1-Page Landing Site</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Fast conversion page + Front Products → Store Script</div>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Brand Name <span class="text-slate-400 font-normal">(optional, auto webN)</span></label>
                    <input type="text" name="brand_name" placeholder="Leave blank → auto web1, web2..." class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2.5 text-xs">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Domain <span class="text-slate-400 font-normal">(editable after build)</span></label>
                    <input type="text" name="domain" placeholder="Optional — add/edit anytime after" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2.5 text-xs">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Class</label>
                    <select name="website_class" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2.5 text-xs">
                        @for($i = 1; $i <= 9; $i++)
                            <option value="Class {{ $i }}">Class {{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">AI Engine</label>
                    <select x-model="buildEngine" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2.5 text-xs font-semibold">
                        <option value="agy_cli">🤖 Antigravity Auto (~1-2m)</option>
                        <option value="gemini_fast">⚡ Instant Smart (~5s)</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <button type="submit" :disabled="submitting" class="n8n-btn-primary w-full justify-center py-2.5">
                        <span x-show="!submitting">⚡ Create Site</span>
                        <span x-show="submitting" x-cloak>Building...</span>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                <div class="md:col-span-4">
                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Machinery Niche / Focus</label>
                    <input type="text" name="niche" placeholder="e.g. Stone Crushers, Mini Excavators & Skid Steers" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                </div>
                <div class="md:col-span-4">
                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Design Style Archetype</label>
                    <select name="design_style" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                        <option value="auto">Auto (Unique Every Time)</option>
                        <option value="alpine_white">Alpine White (Swiss Industrial)</option>
                        <option value="caterpillar_bold">Heavy Duty Orange (Construction)</option>
                        <option value="emerald_pro">Editorial Stone &amp; Forest (Direct)</option>
                        <option value="steel_crimson">American Steel &amp; Crimson (Split)</option>
                        <option value="carbon_studio">Carbon Studio &amp; Gold (Dark)</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Ecwid Store ID</label>
                    <input type="text" name="ecwid_store_id" value="80100025" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs font-mono">
                </div>
                <div class="md:col-span-2 pt-4">
                    <button type="button" @click="showScript = !showScript" class="n8n-btn-secondary w-full justify-center text-[11px]">
                        <span x-text="showScript ? 'Hide Store Script' : '+ Custom Store Script'"></span>
                    </button>
                </div>
            </div>

            <div x-show="showScript" x-cloak class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 p-3">
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Custom Store Embed Script (used when visitors click "See More" on front products)</label>
                <textarea name="store_script" rows="3" placeholder="Optional: paste your custom Ecwid / store embed <div id=...> + <script> snippet here. Leave blank to auto-use clean-URL Ecwid store script above." class="w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-xs font-mono"></textarea>
            </div>

            <div x-show="submitting" x-cloak class="px-4 py-3 rounded-xl flex items-center gap-3 text-xs font-bold im-card-enter" style="background:#ecfdf5;border:1px solid #a7f3d0;color:#047857;">
                <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" stroke-opacity="0.25"/><path d="M12 2a10 10 0 0 1 10 10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                <span>Creating next webN site with full Code + SQL Database, File Manager &amp; ZIP package...</span>
            </div>
        </form>

        <!-- Website QC -->
        <form x-show="launchTab === 'website_qc'" x-cloak method="POST" action="{{ route('n8n.digital.launch') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            @csrf
            <input type="hidden" name="action_type" value="website_qc">
            <div class="md:col-span-6">
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Website URL</label>
                <input type="url" name="url" required placeholder="https://happymachinery.com" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2.5 text-xs">
            </div>
            <div class="md:col-span-4">
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Site Name</label>
                <input type="text" name="brand_name" placeholder="Happy Machinery" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2.5 text-xs">
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="n8n-btn-primary w-full justify-center py-2.5">Run QC</button>
            </div>
        </form>
    </div>

    <!-- ========================================================= -->
    <!-- TAB 2: REVIEW QUEUE (Clean Drafts & Cross-Squad QC)       -->
    <!-- ========================================================= -->
    <div x-show="tab === 'queue'" x-cloak class="space-y-4">
        <div class="n8n-card p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-1.5">
                @foreach([
                    ['key' => 'all',     'label' => 'All',                 'count' => $counts['all']],
                    ['key' => 'blog',    'label' => 'Blogs',               'count' => $counts['blog']],
                    ['key' => 'listing', 'label' => 'Listings (eBay/Amz)', 'count' => $counts['listing']],
                    ['key' => 'social',  'label' => 'SMM',                 'count' => $counts['social']],
                    ['key' => 'website', 'label' => 'Websites',            'count' => $counts['website']],
                ] as $sq)
                    <a href="{{ route('n8n.digital', ['tab' => 'queue', 'squad' => $sq['key'], 'status' => $statusFilter, 'q' => $search]) }}"
                       style="{{ $squad === $sq['key'] ? 'background:#0f172a;color:#ffffff;border:1px solid #0f172a;' : 'background:#ffffff;color:#334155;border:1px solid #e2e8f0;' }}text-decoration:none;"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                        <span>{{ $sq['label'] }}</span>
                        <span style="opacity:.75;" class="text-[10px] font-bold">{{ $sq['count'] }}</span>
                    </a>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" action="{{ route('n8n.digital') }}" class="flex items-center gap-1.5">
                    <input type="hidden" name="tab" value="queue">
                    <input type="hidden" name="squad" value="{{ $squad }}">
                    <input type="hidden" name="status" value="{{ $statusFilter }}">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Search..." class="w-44 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-1.5 text-xs">
                </form>
                <div class="n8n-seg-bar">
                    @foreach(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'all' => 'All'] as $sk => $sl)
                        <a href="{{ route('n8n.digital', ['tab' => 'queue', 'squad' => $squad, 'status' => $sk, 'q' => $search]) }}"
                           class="n8n-seg-btn {{ $statusFilter === $sk ? 'is-active' : '' }}" style="text-decoration:none;">{{ $sl }}</a>
                    @endforeach
                </div>
            </div>
        </div>

        @forelse($drafts as $draft)
            @php
                $cross = $permsService->canReviewWork(auth()->user(), $draft->author_user_id, 'digital');
                $canApprove = in_array('digital.listing.approve', $userPerms, true) || in_array('digital.content.approve', $userPerms, true);
            @endphp
            <div class="n8n-card p-5">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span style="background:#f1f5f9;color:#334155;" class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase">{{ $draft->platform ?: $draft->draft_type }}</span>
                        <span class="text-sm font-bold text-slate-900 dark:text-white">{{ $draft->subject ?: $draft->source_ref }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('n8n.drafts.doc', $draft) }}" target="_blank" rel="noopener" class="n8n-btn-secondary text-[11px]" style="text-decoration:none;padding:4px 10px;">View Doc ↗</a>
                        <a href="{{ route('n8n.drafts.docx', $draft) }}" class="n8n-btn-secondary text-[11px]" style="text-decoration:none;padding:4px 10px;color:#1d4ed8;">⬇ .docx</a>
                        <span class="text-xs text-slate-400">{{ $draft->created_at?->diffForHumans() }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('n8n.reviews.decide', $draft) }}" class="space-y-3">
                    @csrf
                    <textarea name="final_content" rows="4" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-950 px-3.5 py-2.5 text-xs text-slate-800 dark:text-slate-100">{{ $draft->final_content ?: $draft->draft_content }}</textarea>

                    @if(in_array($draft->status, ['ai_draft', 'escalated'], true))
                        @if(!$cross['allowed'])
                            <div class="text-xs font-medium text-amber-700 bg-amber-50 px-3 py-2 rounded-lg">{{ $cross['reason'] }}</div>
                        @elseif($canApprove)
                            <div class="flex flex-wrap items-center gap-2">
                                <button type="submit" name="decision" value="approved" style="background:#059669;color:#fff;" class="px-3.5 py-1.5 rounded-lg text-xs font-bold border-0 cursor-pointer">Approve</button>
                                <button type="submit" name="decision" value="edited" class="n8n-btn-secondary text-xs">Save &amp; Approve</button>
                                <input type="text" name="reason" placeholder="Reject note (optional)" class="flex-1 min-w-[160px] rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-1.5 text-xs">
                                <button type="submit" name="decision" value="rejected" style="background:#fff1f2;color:#be123c;border:1px solid #fecdd3;" class="px-3 py-1.5 rounded-lg text-xs font-bold cursor-pointer">Reject</button>
                            </div>
                        @endif
                    @else
                        <div class="text-xs font-semibold text-emerald-700">✓ {{ strtoupper($draft->status) }} · {{ $draft->reviewed_at?->diffForHumans() }}</div>
                    @endif
                </form>
            </div>
        @empty
            <div class="n8n-card p-12 text-center text-sm text-slate-400">No drafts in this filter.</div>
        @endforelse

        @if($drafts->hasPages())
            <div>{{ $drafts->links() }}</div>
        @endif
    </div>

    <!-- ========================================================= -->
    <!-- TAB 3: WEBSITES (Clean Auto-Built Websites Gallery)       -->
    <!-- ========================================================= -->
    <div x-show="tab === 'websites'" x-cloak class="space-y-4">
        <div class="n8n-card p-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Auto-Built Websites</h2>
                <div class="text-xs text-slate-500 mt-0.5">Daily 19:00 (Asia/Phnom_Penh) · Last build: {{ $websiteFactoryLastDate ?: 'Ready' }}</div>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline">
                    @csrf
                    <input type="hidden" name="action_type" value="website_build">
                    <input type="hidden" name="stack" value="framework">
                    <input type="hidden" name="site_mode" value="ecommerce">
                    <input type="hidden" name="build_engine" value="gemini_fast">
                    <button type="submit" class="n8n-btn-primary text-xs">⚡ New Framework Site</button>
                </form>
                <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline">
                    @csrf
                    <input type="hidden" name="action_type" value="website_build">
                    <input type="hidden" name="stack" value="wordpress">
                    <input type="hidden" name="site_mode" value="ecommerce">
                    <input type="hidden" name="build_engine" value="gemini_fast">
                    <button type="submit" class="n8n-btn-secondary text-xs">🟦 New WordPress + Plugins</button>
                </form>
            </div>
        </div>

        @if(!empty($generatedWebsites))
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($generatedWebsites as $site)
                    @php $sSlug = $site['slug'] ?? ''; @endphp
                    <div x-data="{ editing: false }" class="n8n-card p-5 flex flex-col justify-between gap-4 im-card-enter">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span style="background:#0f172a;color:#fff;" class="px-2 py-0.5 rounded-md text-[10px] font-black uppercase">{{ $site['web_name'] ?? $sSlug }}</span>
                                    <span style="background:{{ ($site['stack'] ?? 'framework') === 'wordpress' ? '#eff6ff' : '#ecfdf5' }};color:{{ ($site['stack'] ?? 'framework') === 'wordpress' ? '#1d4ed8' : '#047857' }};" class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase">{{ ($site['stack'] ?? 'framework') === 'wordpress' ? 'WordPress + Plugins' : 'Framework' }}</span>
                                    <span style="background:#f5f3ff;color:#6d28d9;" class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase">{{ ($site['site_mode'] ?? 'ecommerce') === 'landing' ? 'Landing' : 'Full E-Com' }}</span>
                                </div>
                                <span class="text-[11px] font-semibold text-emerald-600">{{ isset($site['build_seconds']) ? '⚡ ' . $site['build_seconds'] . 's' : 'Code+DB' }}</span>
                            </div>
                            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">{{ $site['brand_name'] ?? $sSlug }}</h3>
                            <div class="flex items-center justify-between gap-2 mt-0.5">
                                <div class="text-xs font-mono text-slate-500 truncate">{{ $site['domain'] ?? '' }}</div>
                                <button type="button" @click="editing = !editing" class="text-[11px] font-bold text-indigo-600 hover:underline cursor-pointer bg-transparent border-0">✏️ Edit Domain</button>
                            </div>
                            <div class="text-[11px] text-slate-400 mt-2">
                                {{ $site['website_class'] ?? 'Class 1' }} · {{ $site['products_count'] ?? 4 }} Front Products · {{ !empty($site['has_database_sql']) ? 'Code + SQL DB · ' : '' }}{{ isset($site['built_at']) ? \Carbon\Carbon::parse($site['built_at'])->diffForHumans() : 'just now' }}
                            </div>

                            <!-- Inline Edit Domain & Brand Form -->
                            <form x-show="editing" x-cloak method="POST" action="{{ route('n8n.websites.meta.update', $sSlug) }}" class="mt-3 pt-3 border-t border-slate-200 dark:border-slate-800 space-y-2">
                                @csrf
                                <input type="text" name="brand_name" required value="{{ $site['brand_name'] ?? '' }}" placeholder="Brand Name" class="w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-2.5 py-1.5 text-xs">
                                <input type="text" name="domain" required value="{{ $site['domain'] ?? '' }}" placeholder="your-live-domain.com" class="w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-2.5 py-1.5 text-xs font-mono">
                                <div class="flex items-center gap-2">
                                    <input type="text" name="ecwid_store_id" value="{{ $site['ecwid_store_id'] ?? '80100025' }}" placeholder="Ecwid Store ID" class="w-28 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-2.5 py-1.5 text-xs font-mono">
                                    <button type="submit" style="background:#059669;color:#fff;border:0;" class="flex-1 py-1.5 rounded-lg text-xs font-bold cursor-pointer">Save Domain</button>
                                </div>
                            </form>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('n8n.file-manager', ['site' => $sSlug, 'folder' => $site['folder_group'] ?? 'framework']) }}"
                               style="background:#0f172a;color:#fff;text-decoration:none;"
                               class="inline-flex items-center justify-center gap-1 px-2.5 py-2 rounded-xl text-xs font-bold">
                                📁 File Manager
                            </a>
                            <a href="{{ route('n8n.websites.download', $sSlug) }}"
                               class="n8n-btn-primary justify-center text-xs" style="text-decoration:none;">
                                ⬇ Code+DB .zip
                            </a>
                            <a href="{{ !empty($site['preview_url']) ? $site['preview_url'] : url('/generated-websites/' . ($site['relative_dir'] ?? $sSlug) . '/' . ltrim((string) ($site['entry_file'] ?? 'index.html'), '/')) }}" target="_blank" rel="noopener"
                               class="n8n-btn-secondary justify-center text-xs" style="text-decoration:none;">
                                🌐 Preview ↗
                            </a>
                            <a href="{{ !empty($site['shop_url']) ? $site['shop_url'] : url('/generated-websites/' . ($site['relative_dir'] ?? $sSlug) . '/index.html#ecwid-store') }}" target="_blank" rel="noopener"
                               class="n8n-btn-secondary justify-center text-xs" style="text-decoration:none;color:#2563eb;">
                                🛒 Store ↗
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="n8n-card p-12 text-center text-sm text-slate-400">No websites built yet.</div>
        @endif
    </div>

    <!-- ========================================================= -->
    <!-- TAB 4: SCHEDULES (Dedicated Auto-Run Schedule Screen)     -->
    <!-- ========================================================= -->
    <div x-show="tab === 'schedules'" x-cloak class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="n8n-card p-6 flex flex-col justify-between gap-4">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Daily Website Factory</h3>
                    <span style="background:#ecfdf5;color:#047857;" class="px-2.5 py-0.5 rounded-full text-[11px] font-bold">Active · 19:00 ICT</span>
                </div>
                <p class="text-xs text-slate-500">Builds 1 e-commerce website every evening at 19:00 (7:00 PM Asia/Phnom_Penh) with 5-photo front products and clean-URL Ecwid store.</p>
            </div>
            <div class="text-xs text-slate-500 pt-3 border-t border-slate-100 dark:border-slate-800">
                Last auto-build: <strong class="text-slate-800 dark:text-white">{{ $websiteFactoryLastDate ?: 'Pending' }}</strong>
            </div>
        </div>

        <div class="n8n-card p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Content Auto-Production</h3>
                <span style="background:{{ !empty($contentSchedule['enabled']) ? '#ecfdf5' : '#f1f5f9' }};color:{{ !empty($contentSchedule['enabled']) ? '#047857' : '#64748b' }};"
                      class="px-2.5 py-0.5 rounded-full text-[11px] font-bold">
                    {{ !empty($contentSchedule['enabled']) ? 'ON' : 'OFF' }}
                </span>
            </div>

            <form method="POST" action="{{ route('n8n.digital.content-schedule') }}" class="space-y-4">
                @csrf
                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-200 cursor-pointer">
                    <input type="checkbox" name="enabled" value="1" {{ !empty($contentSchedule['enabled']) ? 'checked' : '' }} class="rounded border-slate-300">
                    Enable scheduled SMM &amp; SEO Blog generation
                </label>

                <div>
                    <div class="text-xs font-semibold text-slate-600 dark:text-slate-300 mb-2">Run Days</div>
                    <div class="flex flex-wrap gap-1.5">
                        @php $selectedDays = $contentSchedule['days'] ?? ['Mon', 'Wed', 'Fri']; @endphp
                        @foreach(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)
                            <label style="border:1px solid #e2e8f0;" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-200 cursor-pointer">
                                <input type="checkbox" name="days[]" value="{{ $day }}" {{ in_array($day, $selectedDays, true) ? 'checked' : '' }}>
                                <span>{{ $day }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Time</label>
                        <input type="time" name="time" value="{{ $contentSchedule['time'] ?? '08:00' }}" required class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Default Class</label>
                        <select name="class" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                            @for($i = 1; $i <= 9; $i++)
                                @php $cls = 'Class ' . $i; @endphp
                                <option value="{{ $cls }}" {{ ($contentSchedule['class'] ?? 'Class 1') === $cls ? 'selected' : '' }}>{{ $cls }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <span class="text-[11px] text-slate-400">Last run: {{ $contentSchedule['last_date'] ?: 'Pending' }}</span>
                    <button type="submit" class="n8n-btn-primary text-xs">Save Schedule</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
