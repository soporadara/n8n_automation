@extends('layouts.app')
@section('title', 'Website Builder & Studio — kiuQ Automation')
@section('page_title', 'Website Builder & Digital Studio')

@push('styles')
<style>
    .studio-card {
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        transition: border-color 150ms ease, background 150ms ease, box-shadow 150ms ease, transform 150ms ease;
    }
    html.dark .studio-card {
        border-color: rgba(148, 163, 184, 0.16);
        background: rgba(15, 23, 42, 0.72);
    }
    .studio-option {
        position: relative;
        border-radius: 15px;
        padding: 14px 15px;
        text-align: left;
        cursor: pointer;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        transition: all 160ms ease;
    }
    .studio-option:hover {
        border-color: #94a3b8;
        transform: translateY(-1px);
    }
    html.dark .studio-option {
        border-color: rgba(148, 163, 184, 0.18);
        background: rgba(15, 23, 42, 0.85);
    }
    html.dark .studio-option:hover {
        border-color: rgba(148, 163, 184, 0.42);
        background: rgba(30, 41, 59, 0.88);
    }
    .studio-option.active-emerald {
        border-color: #10b981;
        background: rgba(16, 185, 129, 0.1);
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.14), 0 10px 24px -10px rgba(16, 185, 129, 0.35);
    }
    .studio-option.active-blue {
        border-color: #3b82f6;
        background: rgba(59, 130, 246, 0.11);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15), 0 10px 24px -10px rgba(59, 130, 246, 0.35);
    }
    .studio-option.active-red {
        border-color: #ef4444;
        background: rgba(239, 68, 68, 0.11);
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15), 0 10px 24px -10px rgba(239, 68, 68, 0.35);
    }
    .studio-input {
        width: 100%;
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #0f172a;
        padding: 10px 13px;
        font-size: 13px;
        outline: none;
        transition: border-color 140ms ease, box-shadow 140ms ease;
    }
    .studio-input:focus {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.18);
    }
    html.dark .studio-input {
        border-color: rgba(148, 163, 184, 0.22);
        background: rgba(2, 6, 23, 0.72);
        color: #f8fafc;
    }
    html.dark .studio-input::placeholder {
        color: #64748b;
    }
    html.dark .studio-input:focus {
        border-color: #f43f5e;
        box-shadow: 0 0 0 3px rgba(244, 63, 94, 0.22);
    }
    .preset-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #334155;
        cursor: pointer;
        transition: all 130ms ease;
    }
    .preset-chip:hover {
        border-color: #ef4444;
        color: #dc2626;
        background: rgba(239, 68, 68, 0.08);
    }
    html.dark .preset-chip {
        border-color: rgba(148, 163, 184, 0.2);
        background: rgba(30, 41, 59, 0.7);
        color: #cbd5e1;
    }
    html.dark .preset-chip:hover {
        border-color: rgba(244, 63, 94, 0.65);
        color: #fecdd3;
        background: rgba(239, 68, 68, 0.18);
    }
</style>
@endpush

@section('content')
@php
    $initialTab = request()->query('tab');
    if (! in_array($initialTab, ['queue', 'create', 'websites', 'schedules'], true)) {
        $initialTab = (request()->has('squad') || request()->has('status') || request()->has('q')) ? 'queue' : 'create';
    }
    $shift = app(\App\Services\N8n\ShiftScheduleService::class)->status();
    $nextWebNum = count($generatedWebsites) + 1;
@endphp
<div class="max-w-[1440px] mx-auto px-3 sm:px-5 py-4"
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

    <!-- Top Workspace Bar -->
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div class="n8n-seg-bar">
            <button type="button" @click="setTab('create')" :class="tab === 'create' ? 'is-active' : ''" class="n8n-seg-btn">
                ✨ Studio Builder
            </button>
            <button type="button" @click="setTab('websites')" :class="tab === 'websites' ? 'is-active' : ''" class="n8n-seg-btn">
                🌐 Websites
                <span class="ml-1 px-1.5 py-0.5 rounded-full text-[10px] font-black bg-red-500/15 text-red-500 dark:text-rose-300">{{ count($generatedWebsites) }}</span>
            </button>
            <button type="button" @click="setTab('queue')" :class="tab === 'queue' ? 'is-active' : ''" class="n8n-seg-btn">
                ✅ Review Queue
                @if($counts['all'] > 0)
                    <span class="ml-1 px-1.5 py-0.5 rounded-full text-[10px] font-black bg-amber-500/20 text-amber-600 dark:text-amber-300">{{ $counts['all'] }}</span>
                @endif
            </button>
            <button type="button" @click="setTab('schedules')" :class="tab === 'schedules' ? 'is-active' : ''" class="n8n-seg-btn">
                ⏱ 24h Shift Schedule
            </button>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('n8n.file-manager') }}" class="n8n-btn-secondary text-xs" style="text-decoration:none;">
                📁 Finder Manager
            </a>
            <a href="{{ route('n8n.monitor') }}" class="n8n-btn-secondary text-xs" style="text-decoration:none;">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse inline-block"></span>
                Live Monitor
            </a>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- TAB 1: STUDIO BUILDER (2-Column Dark/Light Glass Studio)  -->
    <!-- ========================================================= -->
    <div x-show="tab === 'create'" x-cloak
         x-data="{
            siteMode: 'landing',
            stack: 'framework',
            buildEngine: '{{ (!empty($agyStatus['enabled']) && ($agyStatus['mode'] ?? 'always_agy') === 'always_agy') ? 'agy_cli' : 'gemini_fast' }}',
            brandName: '',
            domain: '',
            websiteClass: 'Class 1',
            niche: '',
            designStyle: 'auto',
            ecwidStoreId: '80100025',
            showScript: false,
            submitting: false,
            applyPreset(brand, niche, cls, mode) {
                this.brandName = brand;
                this.niche = niche;
                this.websiteClass = cls;
                if (mode) this.siteMode = mode;
            }
         }"
         class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">

        <!-- LEFT 8 COLS: Interactive Pipeline & Website Builder -->
        <div class="xl:col-span-8 n8n-card p-5 sm:p-6 space-y-5">
            <!-- Pipeline Mode Selector Header -->
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-200 dark:border-slate-800">
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white tracking-tight">Run Digital Automation</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Choose a pipeline and launch with Antigravity CLI full-access or Instant Smart engine.</p>
                </div>
                <div class="n8n-seg-bar flex-wrap">
                    <button type="button" @click="launchTab = 'website_build'" :class="launchTab === 'website_build' ? 'is-active' : ''" class="n8n-seg-btn">🌐 Website</button>
                    <button type="button" @click="launchTab = 'blog'" :class="launchTab === 'blog' ? 'is-active' : ''" class="n8n-seg-btn">✍️ SEO Blog</button>
                    <button type="button" @click="launchTab = 'smm'" :class="launchTab === 'smm' ? 'is-active' : ''" class="n8n-seg-btn">📣 SMM 7-Ch</button>
                    <button type="button" @click="launchTab = 'creative'" :class="launchTab === 'creative' ? 'is-active' : ''" class="n8n-seg-btn">🎨 Creative</button>
                    <button type="button" @click="launchTab = 'website_qc'" :class="launchTab === 'website_qc' ? 'is-active' : ''" class="n8n-seg-btn">🔍 Site QC</button>
                </div>
            </div>

            <!-- 1. WEBSITE BUILDER FORM -->
            <form x-show="launchTab === 'website_build'" method="POST" action="{{ route('n8n.digital.launch') }}"
                  @submit="submitting = true"
                  class="space-y-5">
                @csrf
                <input type="hidden" name="action_type" value="website_build">
                <input type="hidden" name="site_mode" :value="siteMode">
                <input type="hidden" name="stack" :value="stack">
                <input type="hidden" name="build_engine" :value="buildEngine">

                <!-- Antigravity Engine Status Pill -->
                <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-2.5 rounded-xl border {{ !empty($agyStatus['installed']) ? 'border-emerald-500/30 bg-emerald-500/10' : 'border-amber-500/30 bg-amber-500/10' }} text-xs">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2 h-2 rounded-full {{ !empty($agyStatus['installed']) ? 'bg-emerald-400 animate-pulse' : 'bg-amber-400' }}"></span>
                        <span class="font-bold text-slate-900 dark:text-white">
                            {{ !empty($agyStatus['installed']) ? 'Antigravity (agy CLI) Connected · Full-Access Auto-Run Ready' : 'Antigravity CLI not detected' }}
                        </span>
                        @if(!empty($agyStatus['installed']))
                            <span class="hidden sm:inline font-mono text-[10.5px] text-slate-500 dark:text-slate-400">({{ $agyStatus['effort'] ?? 'medium' }} effort · live non-blocking build)</span>
                        @endif
                    </div>
                    <a href="{{ route('n8n.settings') }}" class="text-[11px] font-bold text-rose-600 dark:text-rose-400 hover:underline" style="text-decoration:none;">Configure →</a>
                </div>

                <!-- Step 1: Platform & Architecture (Dark-Mode Native Glass Cards!) -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">1. Platform &amp; Store Architecture</span>
                        <span class="text-[11px] font-mono text-slate-400" x-text="'Output: /' + stack + '/web{{ $nextWebNum }}'"></span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <!-- Framework Option -->
                        <button type="button" @click="stack = 'framework'"
                                :class="stack === 'framework' ? 'active-emerald' : ''"
                                class="studio-option">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-8 h-8 rounded-lg bg-emerald-500/15 text-emerald-500 dark:text-emerald-400 flex items-center justify-center text-base shrink-0">⚡</span>
                                    <div>
                                        <div class="text-[13px] font-extrabold text-slate-900 dark:text-white">Framework Website</div>
                                        <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">HTML/CSS/JS + React + SQL DB</div>
                                    </div>
                                </div>
                                <span x-show="stack === 'framework'" class="px-2 py-0.5 rounded-full text-[9.5px] font-black bg-emerald-500 text-white shrink-0">✓ Active</span>
                            </div>
                        </button>

                        <!-- WordPress Option -->
                        <button type="button" @click="stack = 'wordpress'"
                                :class="stack === 'wordpress' ? 'active-blue' : ''"
                                class="studio-option">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-8 h-8 rounded-lg bg-blue-500/15 text-blue-500 dark:text-blue-400 flex items-center justify-center text-base shrink-0">🟦</span>
                                    <div>
                                        <div class="text-[13px] font-extrabold text-slate-900 dark:text-white">WordPress + Plugins</div>
                                        <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Theme + Ecwid/Cache Plugin + SQL</div>
                                    </div>
                                </div>
                                <span x-show="stack === 'wordpress'" class="px-2 py-0.5 rounded-full text-[9.5px] font-black bg-blue-500 text-white shrink-0">✓ Active</span>
                            </div>
                        </button>

                        <!-- Full E-Commerce Option -->
                        <button type="button" @click="siteMode = 'ecommerce'"
                                :class="siteMode === 'ecommerce' ? 'active-red' : ''"
                                class="studio-option">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-8 h-8 rounded-lg bg-rose-500/15 text-rose-500 dark:text-rose-400 flex items-center justify-center text-base shrink-0">🛒</span>
                                    <div>
                                        <div class="text-[13px] font-extrabold text-slate-900 dark:text-white">Full-Menu E-Commerce</div>
                                        <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Home, Shop, Guides, About, FAQ + Store</div>
                                    </div>
                                </div>
                                <span x-show="siteMode === 'ecommerce'" class="px-2 py-0.5 rounded-full text-[9.5px] font-black bg-red-500 text-white shrink-0">✓ Active</span>
                            </div>
                        </button>

                        <!-- 1-Page Landing Option -->
                        <button type="button" @click="siteMode = 'landing'"
                                :class="siteMode === 'landing' ? 'active-red' : ''"
                                class="studio-option">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-8 h-8 rounded-lg bg-orange-500/15 text-orange-500 dark:text-orange-400 flex items-center justify-center text-base shrink-0">🎯</span>
                                    <div>
                                        <div class="text-[13px] font-extrabold text-slate-900 dark:text-white">1-Page Landing Site</div>
                                        <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">High-conversion showcase + Live Store</div>
                                    </div>
                                </div>
                                <span x-show="siteMode === 'landing'" class="px-2 py-0.5 rounded-full text-[9.5px] font-black bg-red-500 text-white shrink-0">✓ Active</span>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Step 2: 1-Click TYPHON Product Quick-Fill Presets -->
                <div class="space-y-2">
                    <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">2. Quick-Fill TYPHON Product Focus (Optional 1-Click)</div>
                    <div class="flex flex-wrap gap-1.5">
                        <button type="button" @click="applyPreset('TYPHON TERROR XVII PRO Direct', 'TERROR XVII PRO Mini Excavator', 'Class 1', 'landing')" class="preset-chip">🚜 TERROR XVII PRO</button>
                        <button type="button" @click="applyPreset('TYPHON STOMP V900 Track Loader', 'STOMP V900 Skid Steer Track Loader', 'Class 2', 'landing')" class="preset-chip">⚙️ STOMP V900</button>
                        <button type="button" @click="applyPreset('TYPHON KUVUO 4.0 Mini Excavator', 'KUVUO 4.0 Mini Excavator', 'Class 1', 'ecommerce')" class="preset-chip">🏗️ KUVUO 4.0</button>
                        <button type="button" @click="applyPreset('TYPHON ThunderDump LIFT Hub', 'ThunderDump Tracked Dumper', 'Class 3', 'landing')" class="preset-chip">🚛 ThunderDump LIFT</button>
                        <button type="button" @click="applyPreset('TYPHON StoneKrusher K1 Direct', 'StoneKrusher K1 Mobile Jaw Crusher', 'Class 4', 'ecommerce')" class="preset-chip">🪨 StoneKrusher K1</button>
                        <button type="button" @click="applyPreset('TYPHON SPIDER ONE Walking Excavator', 'SPIDER ONE Walking Excavator', 'Class 1', 'landing')" class="preset-chip">🕷️ SPIDER ONE</button>
                        <button type="button" @click="applyPreset('TYPHON Vigor Forklifts USA', 'Commercial Warehouse Forklift', 'Class 5', 'ecommerce')" class="preset-chip">🏭 Forklifts</button>
                    </div>
                </div>

                <!-- Step 3: Clean Spacious Form Fields (Zero Clipped Inputs!) -->
                <div class="space-y-3.5">
                    <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">3. Brand, Product &amp; Engine Settings</div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Brand Name <span class="text-slate-400 font-normal">(blank → auto webN)</span></label>
                            <input type="text" name="brand_name" x-model="brandName" placeholder="Leave blank → auto web{{ $nextWebNum }}" class="studio-input">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Domain <span class="text-slate-400 font-normal">(editable after build)</span></label>
                            <input type="text" name="domain" x-model="domain" placeholder="Optional — edit anytime in Finder" class="studio-input font-mono">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Machinery Niche / Product SKU Focus</label>
                            <input type="text" name="niche" x-model="niche" placeholder="e.g. TERROR XVII PRO, Stone Crusher, Skid Steer" class="studio-input">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Design Style Archetype</label>
                            <select name="design_style" x-model="designStyle" class="studio-input">
                                <option value="auto">✨ Auto (Unique Non-Repeating Layout)</option>
                                <option value="alpine_white">Alpine White (Swiss Industrial)</option>
                                <option value="caterpillar_bold">Heavy Duty Orange (Construction)</option>
                                <option value="emerald_pro">Editorial Stone &amp; Forest (Direct)</option>
                                <option value="steel_crimson">American Steel &amp; Crimson (Split)</option>
                                <option value="carbon_studio">Carbon Studio &amp; Gold (Dark)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Website Class</label>
                            <select name="website_class" x-model="websiteClass" class="studio-input">
                                @for($i = 1; $i <= 9; $i++)
                                    <option value="Class {{ $i }}">Class {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">AI Build Engine</label>
                            <select x-model="buildEngine" class="studio-input font-semibold">
                                <option value="agy_cli">🤖 Antigravity CLI (~2m)</option>
                                <option value="gemini_fast">⚡ Instant Smart (~5s)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Ecwid Store ID</label>
                            <input type="text" name="ecwid_store_id" x-model="ecwidStoreId" class="studio-input font-mono">
                        </div>
                    </div>

                    <div x-show="showScript" x-cloak class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950/80 p-3.5">
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">Custom Store Embed Script (linked from "See More" buttons)</label>
                        <textarea name="store_script" rows="3" placeholder="Optional: paste custom Ecwid / store embed script. Leave blank to auto-use Store #80100025." class="studio-input font-mono text-xs"></textarea>
                    </div>

                    <!-- Primary Launch Action Bar -->
                    <div class="pt-2 flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 dark:border-slate-800">
                        <button type="button" @click="showScript = !showScript" class="n8n-btn-secondary text-xs">
                            <span x-text="showScript ? 'Hide Store Script' : '+ Custom Store Script'"></span>
                        </button>

                        <button type="submit" :disabled="submitting"
                                class="n8n-btn-primary px-6 py-2.5 text-sm shadow-lg shadow-red-600/35">
                            <span x-show="!submitting">⚡ Create Website Now</span>
                            <span x-show="submitting" x-cloak class="inline-flex items-center gap-2">
                                <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" stroke-opacity="0.25"/><path d="M12 2a10 10 0 0 1 10 10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                                Launching Build...
                            </span>
                        </button>
                    </div>
                </div>
            </form>

            <!-- 2. SEO BLOG FORM -->
            <form x-show="launchTab === 'blog'" x-cloak method="POST" action="{{ route('n8n.digital.launch') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="action_type" value="blog">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Website Class</label>
                        <select name="website_class" class="studio-input">
                            @for($i = 1; $i <= 9; $i++)
                                <option value="Class {{ $i }}">Class {{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Target Website</label>
                        <input type="text" name="website" placeholder="miniexcavator.org" class="studio-input font-mono">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Official Pillar / Support Blog Topic</label>
                    <input type="text" name="topic" required placeholder="e.g. TYPHON TERROR XVII PRO Hydraulic Flow & Attachment Buying Guide" class="studio-input">
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="n8n-btn-primary px-6 py-2.5 text-sm">✍️ Generate Official Blog</button>
                </div>
            </form>

            <!-- 3. 7-PLATFORM SMM FORM -->
            <form x-show="launchTab === 'smm'" x-cloak method="POST" action="{{ route('n8n.digital.launch') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="action_type" value="smm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Next-Week Campaign (+7d · 19:00 ICT)</label>
                        <input type="text" name="topic" required placeholder="e.g. TYPHON Contractor Fleet Promo" class="studio-input">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Featured Machine Model</label>
                        <input type="text" name="model" placeholder="TYPHON TERROR XVII PRO" class="studio-input">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="n8n-btn-primary px-6 py-2.5 text-sm">📣 Generate 7-Channel SMM Pack</button>
                </div>
            </form>

            <!-- 4. GRAPHIC & VIDEO FORM -->
            <form x-show="launchTab === 'creative'" x-cloak method="POST" action="{{ route('n8n.digital.launch') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="action_type" value="creative">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Machine Model</label>
                        <input type="text" name="model" required placeholder="TYPHON TERROR XVII PRO" class="studio-input">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Store / Channel Name</label>
                        <input type="text" name="brand_name" placeholder="TYPHON Machinery Official" class="studio-input">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="n8n-btn-primary px-6 py-2.5 text-sm">🎨 Create Creative Brief</button>
                </div>
            </form>

            <!-- 5. WEBSITE QC FORM -->
            <form x-show="launchTab === 'website_qc'" x-cloak method="POST" action="{{ route('n8n.digital.launch') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="action_type" value="website_qc">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Website URL to Audit</label>
                        <input type="url" name="url" required placeholder="https://miniexcavator.org" class="studio-input font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Site Name</label>
                        <input type="text" name="brand_name" placeholder="MiniExcavator.org" class="studio-input">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="n8n-btn-primary px-6 py-2.5 text-sm">🔍 Run 6-Stage Website QC</button>
                </div>
            </form>
        </div>

        <!-- RIGHT 4 COLS: Live Build Blueprint & Recent Sites Sidebar -->
        <aside class="xl:col-span-4 space-y-4">
            <!-- Live Build Blueprint Summary -->
            <div class="n8n-card p-5 space-y-3.5">
                <div class="flex items-center justify-between gap-2">
                    <div class="text-xs font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">Live Build Blueprint</div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-500/15 text-emerald-500 border border-emerald-500/30">Auto-QC Armed</span>
                </div>

                <div class="rounded-xl bg-slate-100 dark:bg-slate-950/80 border border-slate-200 dark:border-slate-800 p-3.5 space-y-2 text-xs">
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500 dark:text-slate-400">Target Folder</span>
                        <span class="font-mono font-bold text-slate-900 dark:text-sky-300" x-text="'/' + stack + '/web{{ $nextWebNum }}'"></span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500 dark:text-slate-400">Architecture</span>
                        <span class="font-bold text-slate-900 dark:text-white" x-text="siteMode === 'landing' ? '1-Page Landing' : 'Full E-Commerce'"></span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500 dark:text-slate-400">Engine</span>
                        <span class="font-bold text-rose-600 dark:text-rose-400" x-text="buildEngine === 'agy_cli' ? 'Antigravity CLI (Full)' : 'Instant Smart (~5s)'"></span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500 dark:text-slate-400">Live Store Link</span>
                        <span class="font-mono text-emerald-600 dark:text-emerald-400" x-text="'Ecwid #' + (ecwidStoreId || '80100025')"></span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500 dark:text-slate-400">Included Package</span>
                        <span class="font-semibold text-slate-700 dark:text-slate-200">Code + SQL DB + .zip</span>
                    </div>
                </div>

                <!-- Continuous Shift Badge -->
                <div class="rounded-xl border border-slate-200 dark:border-slate-800 px-3.5 py-2.5 flex items-center justify-between gap-2 text-xs">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-2 h-2 rounded-full {{ $shift['active'] ? 'bg-emerald-400 animate-pulse' : 'bg-amber-400' }} shrink-0"></span>
                        <span class="font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $shift['label'] }}</span>
                    </div>
                    <span class="font-mono text-[10.5px] text-slate-400 shrink-0">{{ $shift['now_hm'] }} ICT</span>
                </div>
            </div>

            <!-- Recent Built Websites Mini-List -->
            <div class="n8n-card p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <div class="text-xs font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">Latest Built Sites</div>
                    <button type="button" @click="setTab('websites')" class="text-[11px] font-bold text-rose-500 hover:underline bg-transparent border-0 cursor-pointer">View all ({{ count($generatedWebsites) }}) →</button>
                </div>

                <div class="space-y-2">
                    @foreach(array_slice($generatedWebsites, 0, 4) as $site)
                        @php $sSlug = $site['slug'] ?? ''; @endphp
                        <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 p-3 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="px-1.5 py-0.5 rounded text-[9.5px] font-black font-mono bg-slate-900 dark:bg-white/10 text-white">{{ $site['web_name'] ?? $sSlug }}</span>
                                    <span class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ $site['brand_name'] ?? $sSlug }}</span>
                                </div>
                                <div class="text-[10.5px] text-slate-400 font-mono truncate mt-0.5">/{{ $site['folder_group'] ?? 'framework' }}/{{ $sSlug }}</div>
                            </div>
                            <div class="flex items-center gap-1 shrink-0">
                                <a href="{{ !empty($site['preview_url']) ? $site['preview_url'] : url('/generated-websites/' . ($site['relative_dir'] ?? $sSlug) . '/index.html') }}" target="_blank" rel="noopener"
                                   class="px-2 py-1 rounded-lg text-[10.5px] font-bold bg-emerald-500/15 text-emerald-600 dark:text-emerald-300 hover:bg-emerald-500/25" style="text-decoration:none;">↗</a>
                                <a href="{{ route('n8n.file-manager', ['site' => $sSlug, 'folder' => $site['folder_group'] ?? 'framework']) }}"
                                   class="px-2 py-1 rounded-lg text-[10.5px] font-bold bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:opacity-80" style="text-decoration:none;">📁</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>

    <!-- ========================================================= -->
    <!-- TAB 2: REVIEW QUEUE                                       -->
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
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition border {{ $squad === $sq['key'] ? 'bg-red-600 text-white border-red-600 shadow-sm' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:border-slate-400' }}"
                       style="text-decoration:none;">
                        <span>{{ $sq['label'] }}</span>
                        <span class="opacity-75 text-[10px] font-bold">{{ $sq['count'] }}</span>
                    </a>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" action="{{ route('n8n.digital') }}" class="flex items-center gap-1.5">
                    <input type="hidden" name="tab" value="queue">
                    <input type="hidden" name="squad" value="{{ $squad }}">
                    <input type="hidden" name="status" value="{{ $statusFilter }}">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Search..." class="studio-input py-1.5 w-44 text-xs">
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
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200">{{ $draft->platform ?: $draft->draft_type }}</span>
                        <span class="text-sm font-bold text-slate-900 dark:text-white">{{ $draft->subject ?: $draft->source_ref }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('n8n.drafts.doc', $draft) }}" target="_blank" rel="noopener" class="n8n-btn-secondary text-[11px]" style="text-decoration:none;padding:4px 10px;">View Doc ↗</a>
                        <a href="{{ route('n8n.drafts.docx', $draft) }}" class="n8n-btn-secondary text-[11px]" style="text-decoration:none;padding:4px 10px;">⬇ .docx</a>
                        <span class="text-xs text-slate-400">{{ $draft->created_at?->diffForHumans() }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('n8n.reviews.decide', $draft) }}" class="space-y-3">
                    @csrf
                    <textarea name="final_content" rows="4" class="studio-input text-xs">{{ $draft->final_content ?: $draft->draft_content }}</textarea>

                    @if(in_array($draft->status, ['ai_draft', 'escalated'], true))
                        @if(!$cross['allowed'])
                            <div class="text-xs font-medium text-amber-700 dark:text-amber-300 bg-amber-500/15 px-3 py-2 rounded-lg">{{ $cross['reason'] }}</div>
                        @elseif($canApprove)
                            <div class="flex flex-wrap items-center gap-2">
                                <button type="submit" name="decision" value="approved" class="px-3.5 py-1.5 rounded-lg text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white border-0 cursor-pointer">Approve</button>
                                <button type="submit" name="decision" value="edited" class="n8n-btn-secondary text-xs">Save &amp; Approve</button>
                                <input type="text" name="reason" placeholder="Reject note (optional)" class="studio-input py-1.5 flex-1 min-w-[160px] text-xs">
                                <button type="submit" name="decision" value="rejected" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-rose-500/15 text-rose-600 dark:text-rose-300 border border-rose-500/30 cursor-pointer">Reject</button>
                            </div>
                        @endif
                    @else
                        <div class="text-xs font-semibold text-emerald-500">✓ {{ strtoupper($draft->status) }} · {{ $draft->reviewed_at?->diffForHumans() }}</div>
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
    <!-- TAB 3: WEBSITES GALLERY                                   -->
    <!-- ========================================================= -->
    <div x-show="tab === 'websites'" x-cloak class="space-y-4">
        <div class="n8n-card p-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Auto-Built Websites ({{ count($generatedWebsites) }})</h2>
                <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Continuous 24h Shift Builder (07:30–19:30 &amp; 21:30–06:00 ICT) · Auto-QC Verified</div>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline">
                    @csrf
                    <input type="hidden" name="action_type" value="website_build">
                    <input type="hidden" name="stack" value="framework">
                    <input type="hidden" name="site_mode" value="ecommerce">
                    <input type="hidden" name="build_engine" value="agy_cli">
                    <button type="submit" class="n8n-btn-primary text-xs">⚡ New Framework Site</button>
                </form>
                <form method="POST" action="{{ route('n8n.digital.launch') }}" class="inline">
                    @csrf
                    <input type="hidden" name="action_type" value="website_build">
                    <input type="hidden" name="stack" value="wordpress">
                    <input type="hidden" name="site_mode" value="ecommerce">
                    <input type="hidden" name="build_engine" value="agy_cli">
                    <button type="submit" class="n8n-btn-secondary text-xs">🟦 New WordPress + Plugins</button>
                </form>
            </div>
        </div>

        @if(!empty($generatedWebsites))
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                @foreach($generatedWebsites as $site)
                    @php $sSlug = $site['slug'] ?? ''; @endphp
                    <div x-data="{ editing: false }" class="n8n-card p-5 flex flex-col justify-between gap-4 im-card-enter">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black uppercase bg-slate-900 dark:bg-white/10 text-white">{{ $site['web_name'] ?? $sSlug }}</span>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase {{ ($site['stack'] ?? 'framework') === 'wordpress' ? 'bg-blue-500/15 text-blue-600 dark:text-blue-300' : 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-300' }}">
                                        {{ ($site['stack'] ?? 'framework') === 'wordpress' ? 'WordPress + Plugins' : 'Framework' }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-purple-500/15 text-purple-600 dark:text-purple-300">
                                        {{ ($site['site_mode'] ?? 'ecommerce') === 'landing' ? 'Landing' : 'Full E-Com' }}
                                    </span>
                                </div>
                                <span class="text-[11px] font-semibold text-emerald-500">{{ isset($site['build_seconds']) ? '⚡ ' . $site['build_seconds'] . 's' : 'Code+DB' }}</span>
                            </div>
                            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">{{ $site['brand_name'] ?? $sSlug }}</h3>
                            <div class="flex items-center justify-between gap-2 mt-1">
                                <div class="text-xs font-mono text-slate-500 dark:text-slate-400 truncate">{{ $site['domain'] ?? '' }}</div>
                                <button type="button" @click="editing = !editing" class="text-[11px] font-bold text-rose-500 hover:underline cursor-pointer bg-transparent border-0">✏️ Edit Domain</button>
                            </div>
                            <div class="text-[11px] text-slate-400 mt-2">
                                {{ $site['website_class'] ?? 'Class 1' }} · {{ $site['products_count'] ?? 4 }} Front Products · {{ !empty($site['has_database_sql']) ? 'Code + SQL DB · ' : '' }}{{ isset($site['built_at']) ? \Carbon\Carbon::parse($site['built_at'])->diffForHumans() : 'just now' }}
                            </div>

                            <form x-show="editing" x-cloak method="POST" action="{{ route('n8n.websites.meta.update', $sSlug) }}" class="mt-3 pt-3 border-t border-slate-200 dark:border-slate-800 space-y-2">
                                @csrf
                                <input type="text" name="brand_name" required value="{{ $site['brand_name'] ?? '' }}" placeholder="Brand Name" class="studio-input py-1.5 text-xs">
                                <input type="text" name="domain" required value="{{ $site['domain'] ?? '' }}" placeholder="your-live-domain.com" class="studio-input py-1.5 text-xs font-mono">
                                <div class="flex items-center gap-2">
                                    <input type="text" name="ecwid_store_id" value="{{ $site['ecwid_store_id'] ?? '80100025' }}" placeholder="Ecwid Store ID" class="studio-input py-1.5 w-28 text-xs font-mono">
                                    <button type="submit" class="flex-1 py-1.5 rounded-lg text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white border-0 cursor-pointer">Save Domain</button>
                                </div>
                            </form>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('n8n.file-manager', ['site' => $sSlug, 'folder' => $site['folder_group'] ?? 'framework']) }}"
                               class="inline-flex items-center justify-center gap-1 px-2.5 py-2 rounded-xl text-xs font-bold bg-slate-900 dark:bg-slate-800 hover:bg-slate-700 text-white" style="text-decoration:none;">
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
                               class="n8n-btn-secondary justify-center text-xs" style="text-decoration:none;">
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
    <!-- TAB 4: 24H CONTINUOUS SHIFT SCHEDULE                      -->
    <!-- ========================================================= -->
    <div x-show="tab === 'schedules'" x-cloak class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="n8n-card p-6 flex flex-col justify-between gap-4">
            <div class="space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Continuous 24-Hour Shift Factory</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $shift['active'] ? 'bg-emerald-500/15 text-emerald-500' : 'bg-amber-500/15 text-amber-500' }}">
                        {{ $shift['label'] }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                    Continuously builds unique websites back-to-back (finishes 1 → starts next within 60s) during active Cambodia shifts, with 1 official Pillar/Support blog every hour. If a break arrives mid-build, it freezes cleanly and auto-resumes next shift. AI quota limits auto-stop and fire an instant alert.
                </p>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <div class="rounded-xl bg-emerald-500/10 border border-emerald-500/25 p-3">
                        <div class="font-extrabold text-emerald-600 dark:text-emerald-300">Day Shift (Active)</div>
                        <div class="font-mono text-slate-600 dark:text-slate-300 mt-0.5">07:30 – 19:30 ICT</div>
                    </div>
                    <div class="rounded-xl bg-amber-500/10 border border-amber-500/25 p-3">
                        <div class="font-extrabold text-amber-600 dark:text-amber-300">2-Hour Break</div>
                        <div class="font-mono text-slate-600 dark:text-slate-300 mt-0.5">19:30 – 21:30 ICT</div>
                    </div>
                    <div class="rounded-xl bg-indigo-500/10 border border-indigo-500/25 p-3">
                        <div class="font-extrabold text-indigo-600 dark:text-indigo-300">Night Shift (Active)</div>
                        <div class="font-mono text-slate-600 dark:text-slate-300 mt-0.5">21:30 – 06:00 ICT</div>
                    </div>
                    <div class="rounded-xl bg-slate-500/10 border border-slate-500/25 p-3">
                        <div class="font-extrabold text-slate-600 dark:text-slate-300">Morning Rest</div>
                        <div class="font-mono text-slate-600 dark:text-slate-300 mt-0.5">06:00 – 07:30 ICT</div>
                    </div>
                </div>
            </div>
            <div class="text-xs text-slate-500 dark:text-slate-400 pt-3 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between">
                <span>Next window change: <strong class="text-slate-900 dark:text-white">{{ $shift['next_change'] }}</strong></span>
                <a href="{{ route('n8n.monitor') }}" class="text-rose-500 font-bold hover:underline" style="text-decoration:none;">Live Monitor →</a>
            </div>
        </div>

        <div class="n8n-card p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Daily 19:00 ICT Social &amp; Content Schedule</h3>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ !empty($contentSchedule['enabled']) ? 'bg-emerald-500/15 text-emerald-500' : 'bg-slate-500/15 text-slate-400' }}">
                    {{ !empty($contentSchedule['enabled']) ? 'ON' : 'OFF' }}
                </span>
            </div>

            <form method="POST" action="{{ route('n8n.digital.content-schedule') }}" class="space-y-4">
                @csrf
                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-200 cursor-pointer">
                    <input type="checkbox" name="enabled" value="1" {{ !empty($contentSchedule['enabled']) ? 'checked' : '' }} class="rounded border-slate-400 accent-red-600">
                    Enable scheduled SMM &amp; SEO Blog generation
                </label>

                <div>
                    <div class="text-xs font-semibold text-slate-600 dark:text-slate-300 mb-2">Run Days</div>
                    <div class="flex flex-wrap gap-1.5">
                        @php $selectedDays = $contentSchedule['days'] ?? ['Mon', 'Wed', 'Fri']; @endphp
                        @foreach(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)
                            <label class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-200 cursor-pointer">
                                <input type="checkbox" name="days[]" value="{{ $day }}" {{ in_array($day, $selectedDays, true) ? 'checked' : '' }} class="accent-red-600">
                                <span>{{ $day }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Time (ICT)</label>
                        <input type="time" name="time" value="{{ $contentSchedule['time'] ?? '19:00' }}" required class="studio-input py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Default Class</label>
                        <select name="class" class="studio-input py-2 text-xs">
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
