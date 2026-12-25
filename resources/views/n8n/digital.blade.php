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
        launchTab: 'blog',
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

        <!-- Auto-Build Website -->
        <form x-show="launchTab === 'website_build'" x-cloak method="POST" action="{{ route('n8n.digital.launch') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="action_type" value="website_build">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Brand Name</label>
                    <input type="text" name="brand_name" required placeholder="HeavyEquipmentUSA" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2.5 text-xs">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Domain</label>
                    <input type="text" name="domain" required placeholder="heavyequipmentusa.com" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2.5 text-xs">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Platform</label>
                    <select name="stack" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2.5 text-xs">
                        <option value="react">React + Vite (Real App)</option>
                        <option value="wordpress">WordPress Theme (.zip)</option>
                        <option value="laravel">Laravel Blade Project</option>
                        <option value="html">Multi-Page HTML/CSS/JS</option>
                    </select>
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
                    <button type="submit" class="n8n-btn-primary w-full justify-center py-2.5">Build Site</button>
                </div>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <label class="text-xs font-semibold text-slate-600 dark:text-slate-300">Design Style:</label>
                    <select name="design_style" class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-1.5 text-xs">
                        <option value="auto">Auto (Unique Every Time)</option>
                        <option value="alpine_white">Alpine White (Swiss Clean)</option>
                        <option value="caterpillar_bold">Heavy Duty Orange (Construction)</option>
                        <option value="emerald_pro">Editorial Stone &amp; Forest (Serif)</option>
                        <option value="steel_crimson">American Steel &amp; Crimson (Split)</option>
                        <option value="carbon_studio">Carbon Studio &amp; Gold (Dark)</option>
                    </select>
                </div>
                <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 dark:text-slate-300 cursor-pointer">
                    <input type="checkbox" name="use_agy" value="1" checked class="rounded border-slate-300">
                    Use Antigravity (`agy` CLI) for bespoke AI coding
                </label>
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
                <div class="text-xs text-slate-500 mt-0.5">Daily 07:30 AM · Last build: {{ $websiteFactoryLastDate ?: 'Ready' }}</div>
            </div>
            <div class="flex items-center gap-2">
                <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline">
                    @csrf
                    <input type="hidden" name="action_type" value="website_build">
                    <button type="submit" class="n8n-btn-primary text-xs">Build Website Now</button>
                </form>
                <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline">
                    @csrf
                    <input type="hidden" name="action_type" value="website_build">
                    <input type="hidden" name="use_agy" value="1">
                    <button type="submit" class="n8n-btn-secondary text-xs">Build with agy CLI</button>
                </form>
            </div>
        </div>

        @if(!empty($generatedWebsites))
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($generatedWebsites as $site)
                    <div class="n8n-card p-5 flex flex-col justify-between gap-4">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <div class="flex items-center gap-1.5">
                                    <span style="background:#f1f5f9;color:#334155;" class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase">{{ $site['website_class'] ?? 'Class 1' }}</span>
                                    <span style="background:{{ ($site['stack'] ?? 'framework') === 'wordpress' ? '#eff6ff' : '#f5f3ff' }};color:{{ ($site['stack'] ?? 'framework') === 'wordpress' ? '#1d4ed8' : '#6d28d9' }};" class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase">{{ strtoupper($site['stack'] ?? 'framework') }}</span>
                                </div>
                                <span class="text-[11px] font-semibold text-emerald-600">Ecwid #{{ $site['ecwid_store_id'] ?? '80100025' }}</span>
                            </div>
                            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">{{ $site['brand_name'] ?? $site['slug'] }}</h3>
                            <div class="text-xs font-mono text-slate-500 mt-0.5">{{ $site['domain'] ?? '' }}</div>
                            <div class="text-[11px] text-slate-400 mt-2">
                                {{ $site['products_count'] ?? 4 }} Products · {{ $site['images_per_product'] ?? 5 }} Photos each · {{ isset($site['built_at']) ? \Carbon\Carbon::parse($site['built_at'])->diffForHumans() : 'just now' }}
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ url('/generated-websites/' . ($site['slug'] ?? '') . '/' . ltrim((string) ($site['entry_file'] ?? 'index.html'), '/')) }}" target="_blank" rel="noopener"
                               class="n8n-btn-secondary flex-1 justify-center text-xs" style="text-decoration:none;">
                                Live Preview ↗
                            </a>
                            @if(!empty($site['download_url']))
                                <a href="{{ $site['download_url'] }}" class="n8n-btn-primary text-xs" style="text-decoration:none;">⬇ Download .zip</a>
                            @endif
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
                    <span style="background:#ecfdf5;color:#047857;" class="px-2.5 py-0.5 rounded-full text-[11px] font-bold">Active · 07:30 AM</span>
                </div>
                <p class="text-xs text-slate-500">Builds 1 e-commerce website every morning at 07:30 AM (Phnom Penh) with 5-photo front products and clean-URL Ecwid store.</p>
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
