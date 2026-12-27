@extends('layouts.app')
@section('title', 'File Manager — All Websites (/framework & /wordpress)')
@section('page_title', 'File Manager · All Websites')
@section('main_class', 'p-2 sm:p-3 max-w-none')

@section('content')
<div x-data="{
        sites: @js($sites),
        selectedFolder: @js($initialFolder),
        viewMode: 'table',
        openGroups: { all: true, framework: true, wordpress: true },
        openSites: {},
        search: '',
        activeSlug: @js($initialSite),
        activeFilePath: '',
        codeContent: '',
        originalContent: '',
        loadingFile: false,
        savingFile: false,
        savingRowSlug: '',
        showNewFile: false,
        newFilePath: '',
        toast: '',

        frameworkSites() {
            return this.sites.filter(s => (s.folder_group || 'framework') === 'framework');
        },
        wordpressSites() {
            return this.sites.filter(s => (s.folder_group || 'framework') === 'wordpress');
        },
        visibleTableSites() {
            let list = this.selectedFolder === 'framework'
                ? this.frameworkSites()
                : (this.selectedFolder === 'wordpress' ? this.wordpressSites() : this.sites);
            const q = this.search.trim().toLowerCase();
            if (q) {
                list = list.filter(s =>
                    String(s.slug || '').toLowerCase().includes(q) ||
                    String(s.brand_name || '').toLowerCase().includes(q) ||
                    String(s.domain || '').toLowerCase().includes(q)
                );
            }
            return list;
        },
        activeSiteObj() {
            return this.sites.find(s => s.slug === this.activeSlug) || null;
        },
        selectFolder(folder) {
            this.selectedFolder = folder;
            this.viewMode = 'table';
        },
        toggleSite(slug) {
            this.openSites[slug] = !this.openSites[slug];
        },
        extColor(ext) {
            const m = { html:'#fb923c', css:'#38bdf8', js:'#facc15', jsx:'#60a5fa', php:'#a78bfa', sql:'#34d399', json:'#f472b6', sh:'#4ade80' };
            return m[ext] || '#94a3b8';
        },
        dirty() {
            return this.codeContent !== this.originalContent;
        },
        lineCount() {
            return Math.max(1, String(this.codeContent || '').split('\n').length);
        },
        async openSiteCode(site, filePath = null) {
            this.activeSlug = site.slug;
            this.openSites[site.slug] = true;
            this.viewMode = 'editor';
            const files = site.files || [];
            const pick = filePath || (files.find(f => f.path === 'index.html')?.path) || (files[0]?.path) || '';
            if (pick) await this.openFile(site.slug, pick);
        },
        async openFile(slug, path) {
            this.activeSlug = slug;
            this.activeFilePath = path;
            this.viewMode = 'editor';
            this.loadingFile = true;
            try {
                const res = await fetch('/n8n/websites/' + encodeURIComponent(slug) + '/file?path=' + encodeURIComponent(path), {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.ok) {
                    this.codeContent = data.content;
                    this.originalContent = data.content;
                }
            } catch (e) {}
            this.loadingFile = false;
        },
        async saveActiveFile() {
            if (!this.activeSlug || !this.activeFilePath) return;
            this.savingFile = true;
            try {
                const res = await fetch('/n8n/websites/' + encodeURIComponent(this.activeSlug) + '/file', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: JSON.stringify({ path: this.activeFilePath, content: this.codeContent })
                });
                const data = await res.json();
                if (data.ok) {
                    this.originalContent = this.codeContent;
                    this.flash(data.message || 'Saved & rebuilt ZIP!');
                } else {
                    this.flash(data.message || 'Save failed');
                }
            } catch (e) { this.flash('Save failed'); }
            this.savingFile = false;
        },
        async createNewFile() {
            if (!this.activeSlug || !this.newFilePath.trim()) return;
            try {
                const res = await fetch('/n8n/websites/' + encodeURIComponent(this.activeSlug) + '/file-create', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: JSON.stringify({ path: this.newFilePath.trim(), content: '' })
                });
                const data = await res.json();
                if (data.ok) {
                    const s = this.activeSiteObj();
                    if (s && data.files) s.files = data.files;
                    const created = this.newFilePath.trim();
                    this.newFilePath = '';
                    this.showNewFile = false;
                    this.flash(data.message || 'File created!');
                    await this.openFile(this.activeSlug, created);
                } else {
                    this.flash(data.message || 'Invalid file path');
                }
            } catch (e) {}
        },
        async saveTableRow(site) {
            this.savingRowSlug = site.slug;
            try {
                const res = await fetch('/n8n/websites/' + encodeURIComponent(site.slug) + '/meta', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: JSON.stringify({
                        brand_name: site.brand_name,
                        domain: site.domain,
                        website_class: site.website_class || 'Class 1',
                        ecwid_store_id: site.ecwid_store_id || '80100025'
                    })
                });
                const data = await res.json();
                if (data.ok) {
                    this.flash(data.message || ('Saved ' + site.slug));
                } else {
                    this.flash(data.message || 'Error saving row');
                }
            } catch (e) { this.flash('Network error saving row'); }
            this.savingRowSlug = '';
        },
        copyCode() {
            navigator.clipboard.writeText(this.codeContent || '');
            this.flash('Copied ' + this.activeFilePath);
        },
        downloadSingleFile() {
            const blob = new Blob([this.codeContent || ''], { type: 'text/plain;charset=utf-8' });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = (this.activeFilePath || 'file.txt').split('/').pop();
            a.click();
            URL.revokeObjectURL(a.href);
        },
        flash(msg) {
            this.toast = msg;
            setTimeout(() => { if (this.toast === msg) this.toast = ''; }, 3600);
        }
     }"
     class="rounded-2xl border border-slate-800 bg-[#080d1a] text-white shadow-2xl h-[calc(100dvh-88px)] min-h-[700px] flex flex-col overflow-hidden">

    <!-- 1. TOP FILE MANAGER HEADER & FOLDER ZIP BAR -->
    <div class="shrink-0 px-4 py-3 border-b border-white/10 flex flex-wrap items-center justify-between gap-3 bg-[#060a14]">
        <div class="flex items-center gap-3 flex-wrap">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center text-base" style="background:linear-gradient(135deg,#06b6d4,#2563eb);">📁</div>
            <div>
                <div class="text-sm font-extrabold text-white flex items-center gap-2">
                    <span>All Websites File Manager</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold" style="background:rgba(6,182,212,0.18);color:#67e8f9;" x-text="sites.length + ' Sites'"></span>
                </div>
                <div class="text-[11px] font-mono text-slate-400">
                    All Websites / <span class="text-cyan-300" x-text="selectedFolder === 'all' ? '(framework + wordpress)' : selectedFolder"></span>
                    <span x-show="viewMode === 'editor' && activeSlug" x-text="' / ' + activeSlug + (activeFilePath ? (' / ' + activeFilePath) : '')"></span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <span x-show="toast" x-cloak class="px-2.5 py-1 rounded-lg text-xs font-bold" style="background:rgba(16,185,129,0.2);color:#6ee7b7;border:1px solid rgba(16,185,129,0.4);" x-text="toast"></span>

            <!-- Switch Editable Table vs Code Editor -->
            <div class="inline-flex rounded-lg p-0.5" style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.12);">
                <button type="button" @click="viewMode = 'table'"
                        :style="viewMode === 'table' ? 'background:#fff;color:#0f172a;' : 'background:transparent;color:#cbd5e1;'"
                        class="px-2.5 py-1 rounded-md text-xs font-bold cursor-pointer border-0">📊 Editable Table</button>
                <button type="button" @click="viewMode = 'editor'"
                        :style="viewMode === 'editor' ? 'background:#fff;color:#0f172a;' : 'background:transparent;color:#cbd5e1;'"
                        class="px-2.5 py-1 rounded-md text-xs font-bold cursor-pointer border-0">💻 Code &amp; SQL</button>
            </div>

            <!-- Full Folder ZIP Downloads -->
            <a href="{{ route('n8n.file-manager.download-folder', 'framework') }}" style="background:rgba(16,185,129,0.18);color:#6ee7b7;border:1px solid rgba(16,185,129,0.4);text-decoration:none;" class="px-2.5 py-1.5 rounded-lg text-xs font-bold">⬇ /framework .zip</a>
            <a href="{{ route('n8n.file-manager.download-folder', 'wordpress') }}" style="background:rgba(59,130,246,0.2);color:#93c5fd;border:1px solid rgba(59,130,246,0.4);text-decoration:none;" class="px-2.5 py-1.5 rounded-lg text-xs font-bold">⬇ /wordpress .zip</a>
            <a href="{{ route('n8n.file-manager.download-folder', 'all') }}" style="background:linear-gradient(135deg,#ff6d5a,#ea4b71);color:#fff;text-decoration:none;" class="px-3 py-1.5 rounded-lg text-xs font-extrabold shadow-md">⬇ Download All (.zip)</a>
        </div>
    </div>

    <!-- 2. MAIN SPLIT WORKSPACE (Folder Tree + Editable Table / Code Editor) -->
    <div class="flex-1 min-h-0 flex flex-col lg:flex-row overflow-hidden">

        <!-- LEFT: REAL FOLDER TREE (All Websites -> /framework -> /web1, /wordpress -> /web2 -> files) -->
        <aside class="w-full lg:w-[300px] xl:w-[320px] shrink-0 border-b lg:border-b-0 lg:border-r border-white/10 bg-[#090e1c] flex flex-col max-h-[260px] lg:max-h-none">
            <div class="shrink-0 p-3 border-b border-white/10 space-y-2">
                <input type="text" x-model="search" placeholder="Search web1, domain, brand..."
                       style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.12);color:#fff;"
                       class="w-full rounded-lg px-2.5 py-1.5 text-xs placeholder-slate-400 focus:outline-none focus:border-cyan-400">
                <div class="grid grid-cols-2 gap-1.5">
                    <form method="POST" action="{{ route('n8n.digital.launch') }}">
                        @csrf
                        <input type="hidden" name="action_type" value="website_build">
                        <input type="hidden" name="stack" value="framework">
                        <input type="hidden" name="site_mode" value="ecommerce">
                        <input type="hidden" name="build_engine" value="gemini_fast">
                        <button type="submit" style="background:rgba(16,185,129,0.2);color:#6ee7b7;border:1px solid rgba(16,185,129,0.4);" class="w-full py-1.5 rounded-lg text-[11px] font-bold cursor-pointer">⚡ + Framework</button>
                    </form>
                    <form method="POST" action="{{ route('n8n.digital.launch') }}">
                        @csrf
                        <input type="hidden" name="action_type" value="website_build">
                        <input type="hidden" name="stack" value="wordpress">
                        <input type="hidden" name="site_mode" value="ecommerce">
                        <input type="hidden" name="build_engine" value="gemini_fast">
                        <button type="submit" style="background:rgba(59,130,246,0.2);color:#93c5fd;border:1px solid rgba(59,130,246,0.4);" class="w-full py-1.5 rounded-lg text-[11px] font-bold cursor-pointer">🟦 + WordPress</button>
                    </form>
                </div>
            </div>

            <!-- Scrollable Folder Hierarchy -->
            <div class="flex-1 min-h-0 overflow-y-auto p-2.5 space-y-1 text-xs" style="scrollbar-width:thin;scrollbar-color:rgba(148,163,184,0.28) transparent;">
                <!-- ROOT: All Websites -->
                <button type="button" @click="selectFolder('all')"
                        :style="selectedFolder === 'all' && viewMode === 'table' ? 'background:rgba(6,182,212,0.2);color:#fff;border:1px solid rgba(34,211,238,0.45);' : 'background:transparent;color:#e2e8f0;border:1px solid transparent;'"
                        class="w-full flex items-center gap-2 px-2.5 py-1.5 rounded-lg font-extrabold cursor-pointer text-left">
                    <span>📂</span>
                    <span>All Websites</span>
                    <span class="ml-auto px-1.5 py-0.5 rounded-full text-[10px] bg-white/10 text-slate-300" x-text="sites.length"></span>
                </button>

                <!-- FOLDER: /framework -->
                <div class="pl-3 space-y-1">
                    <div class="flex items-center gap-1">
                        <button type="button" @click="openGroups.framework = !openGroups.framework" class="w-5 h-5 text-slate-400 hover:text-white bg-transparent border-0 cursor-pointer" x-text="openGroups.framework ? '▾' : '▸'"></button>
                        <button type="button" @click="selectFolder('framework')"
                                :style="selectedFolder === 'framework' && viewMode === 'table' ? 'background:rgba(16,185,129,0.2);color:#fff;border:1px solid rgba(16,185,129,0.45);' : 'background:transparent;color:#6ee7b7;border:1px solid transparent;'"
                                class="flex-1 flex items-center gap-2 px-2 py-1.5 rounded-lg font-bold cursor-pointer text-left">
                            <span>📁</span>
                            <span class="font-mono">/framework</span>
                            <span class="ml-auto text-[10px] text-slate-400" x-text="frameworkSites().length"></span>
                        </button>
                    </div>

                    <div x-show="openGroups.framework" class="pl-5 space-y-1">
                        <template x-for="site in frameworkSites()" :key="'fw-' + site.slug">
                            <div>
                                <div class="flex items-center gap-1">
                                    <button type="button" @click="toggleSite(site.slug)" class="w-4 h-5 text-slate-500 hover:text-white bg-transparent border-0 cursor-pointer text-[10px]" x-text="openSites[site.slug] ? '▾' : '▸'"></button>
                                    <button type="button" @click="openSiteCode(site)"
                                            :style="activeSlug === site.slug && viewMode === 'editor' ? 'background:rgba(244,63,94,0.2);color:#fff;' : 'background:transparent;color:#cbd5e1;'"
                                            class="flex-1 flex items-center justify-between gap-1 px-2 py-1 rounded-lg hover:bg-white/5 cursor-pointer border-0 text-left">
                                        <span class="font-mono font-bold truncate" x-text="'📁 /' + site.slug"></span>
                                        <span class="text-[10px] text-slate-500" x-text="(site.files || []).length + 'f'"></span>
                                    </button>
                                </div>
                                <div x-show="openSites[site.slug]" class="pl-5 mt-0.5 space-y-0.5">
                                    <template x-for="f in (site.files || [])" :key="site.slug + '-' + f.path">
                                        <button type="button" @click="openFile(site.slug, f.path)"
                                                :style="activeSlug === site.slug && activeFilePath === f.path ? 'background:rgba(6,182,212,0.22);color:#fff;' : 'background:transparent;color:#94a3b8;'"
                                                class="w-full flex items-center gap-1.5 px-2 py-1 rounded-md hover:bg-white/5 cursor-pointer border-0 text-left">
                                            <span class="text-[9px] font-black uppercase px-1 rounded" :style="'background:' + extColor(f.ext) + '22;color:' + extColor(f.ext)" x-text="f.ext.slice(0,4)"></span>
                                            <span class="font-mono text-[11px] truncate" x-text="f.path"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- FOLDER: /wordpress -->
                    <div class="flex items-center gap-1 pt-1">
                        <button type="button" @click="openGroups.wordpress = !openGroups.wordpress" class="w-5 h-5 text-slate-400 hover:text-white bg-transparent border-0 cursor-pointer" x-text="openGroups.wordpress ? '▾' : '▸'"></button>
                        <button type="button" @click="selectFolder('wordpress')"
                                :style="selectedFolder === 'wordpress' && viewMode === 'table' ? 'background:rgba(59,130,246,0.22);color:#fff;border:1px solid rgba(59,130,246,0.5);' : 'background:transparent;color:#93c5fd;border:1px solid transparent;'"
                                class="flex-1 flex items-center gap-2 px-2 py-1.5 rounded-lg font-bold cursor-pointer text-left">
                            <span>📁</span>
                            <span class="font-mono">/wordpress</span>
                            <span class="ml-auto text-[10px] text-slate-400" x-text="wordpressSites().length"></span>
                        </button>
                    </div>

                    <div x-show="openGroups.wordpress" class="pl-5 space-y-1">
                        <template x-for="site in wordpressSites()" :key="'wp-' + site.slug">
                            <div>
                                <div class="flex items-center gap-1">
                                    <button type="button" @click="toggleSite(site.slug)" class="w-4 h-5 text-slate-500 hover:text-white bg-transparent border-0 cursor-pointer text-[10px]" x-text="openSites[site.slug] ? '▾' : '▸'"></button>
                                    <button type="button" @click="openSiteCode(site)"
                                            :style="activeSlug === site.slug && viewMode === 'editor' ? 'background:rgba(244,63,94,0.2);color:#fff;' : 'background:transparent;color:#cbd5e1;'"
                                            class="flex-1 flex items-center justify-between gap-1 px-2 py-1 rounded-lg hover:bg-white/5 cursor-pointer border-0 text-left">
                                        <span class="font-mono font-bold truncate" x-text="'📁 /' + site.slug"></span>
                                        <span class="text-[10px] text-slate-500" x-text="(site.files || []).length + 'f'"></span>
                                    </button>
                                </div>
                                <div x-show="openSites[site.slug]" class="pl-5 mt-0.5 space-y-0.5">
                                    <template x-for="f in (site.files || [])" :key="site.slug + '-' + f.path">
                                        <button type="button" @click="openFile(site.slug, f.path)"
                                                :style="activeSlug === site.slug && activeFilePath === f.path ? 'background:rgba(6,182,212,0.22);color:#fff;' : 'background:transparent;color:#94a3b8;'"
                                                class="w-full flex items-center gap-1.5 px-2 py-1 rounded-md hover:bg-white/5 cursor-pointer border-0 text-left">
                                            <span class="text-[9px] font-black uppercase px-1 rounded" :style="'background:' + extColor(f.ext) + '22;color:' + extColor(f.ext)" x-text="f.ext.slice(0,4)"></span>
                                            <span class="font-mono text-[11px] truncate" x-text="f.path"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </aside>

        <!-- RIGHT PANE A: EDITABLE WEBSITES TABLE -->
        <div x-show="viewMode === 'table'" class="flex-1 min-w-0 flex flex-col overflow-hidden bg-[#0c1224]">
            <div class="shrink-0 px-4 py-3 border-b border-white/10 flex flex-wrap items-center justify-between gap-2 bg-[#0a0f1f]">
                <div class="text-xs font-extrabold text-white">
                    Editable Websites Table — <span class="font-mono text-cyan-300" x-text="selectedFolder === 'all' ? 'All Websites' : ('/' + selectedFolder)"></span>
                    <span class="text-slate-400 font-normal ml-1">(Edit Brand, Domain, Class, or Ecwid ID inline and click Save)</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <button type="button" @click="selectFolder('all')" :style="selectedFolder === 'all' ? 'background:#06b6d4;color:#052e16;' : 'background:rgba(255,255,255,0.07);color:#cbd5e1;'" class="px-2.5 py-1 rounded-md text-[11px] font-bold cursor-pointer border-0">All (<span x-text="sites.length"></span>)</button>
                    <button type="button" @click="selectFolder('framework')" :style="selectedFolder === 'framework' ? 'background:#10b981;color:#052e16;' : 'background:rgba(255,255,255,0.07);color:#cbd5e1;'" class="px-2.5 py-1 rounded-md text-[11px] font-bold cursor-pointer border-0">/framework (<span x-text="frameworkSites().length"></span>)</button>
                    <button type="button" @click="selectFolder('wordpress')" :style="selectedFolder === 'wordpress' ? 'background:#3b82f6;color:#fff;' : 'background:rgba(255,255,255,0.07);color:#cbd5e1;'" class="px-2.5 py-1 rounded-md text-[11px] font-bold cursor-pointer border-0">/wordpress (<span x-text="wordpressSites().length"></span>)</button>
                </div>
            </div>

            <div class="flex-1 min-h-0 overflow-auto" style="scrollbar-width:thin;scrollbar-color:rgba(148,163,184,0.28) transparent;">
                <table class="w-full text-left text-xs border-collapse min-w-[920px]">
                    <thead class="sticky top-0 z-10 bg-[#080d1a] text-slate-400 uppercase text-[10.5px] border-b border-white/10">
                        <tr>
                            <th class="px-3.5 py-3">Folder / Name</th>
                            <th class="px-3 py-3">Brand Name (Editable)</th>
                            <th class="px-3 py-3">Domain (Editable)</th>
                            <th class="px-3 py-3">Class</th>
                            <th class="px-3 py-3">Ecwid ID</th>
                            <th class="px-3 py-3">Contents</th>
                            <th class="px-3.5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <template x-for="site in visibleTableSites()" :key="'row-' + site.slug">
                            <tr class="hover:bg-white/[0.03] transition">
                                <td class="px-3.5 py-2.5 whitespace-nowrap">
                                    <div class="flex items-center gap-1.5">
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-black font-mono"
                                              :style="(site.folder_group || 'framework') === 'wordpress' ? 'background:rgba(59,130,246,0.22);color:#93c5fd;' : 'background:rgba(16,185,129,0.2);color:#6ee7b7;'"
                                              x-text="'/' + (site.folder_group || 'framework') + '/' + site.slug"></span>
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-0.5" x-text="(site.site_mode === 'landing' ? 'Landing' : 'Full E-Com') + (site.build_seconds ? ' · ⚡' + site.build_seconds + 's' : '')"></div>
                                </td>
                                <td class="px-3 py-2.5">
                                    <input type="text" x-model="site.brand_name"
                                           style="background:#060a14;border:1px solid rgba(255,255,255,0.14);color:#fff;"
                                           class="w-full min-w-[160px] rounded-lg px-2.5 py-1.5 text-xs focus:outline-none focus:border-cyan-400">
                                </td>
                                <td class="px-3 py-2.5">
                                    <input type="text" x-model="site.domain"
                                           style="background:#060a14;border:1px solid rgba(255,255,255,0.14);color:#7dd3fc;"
                                           class="w-full min-w-[160px] rounded-lg px-2.5 py-1.5 text-xs font-mono focus:outline-none focus:border-cyan-400">
                                </td>
                                <td class="px-3 py-2.5">
                                    <select x-model="site.website_class"
                                            style="background:#060a14;border:1px solid rgba(255,255,255,0.14);color:#fff;"
                                            class="rounded-lg px-2 py-1.5 text-xs">
                                        @for($i = 1; $i <= 9; $i++)
                                            <option value="Class {{ $i }}">Class {{ $i }}</option>
                                        @endfor
                                    </select>
                                </td>
                                <td class="px-3 py-2.5">
                                    <input type="text" x-model="site.ecwid_store_id"
                                           style="background:#060a14;border:1px solid rgba(255,255,255,0.14);color:#e2e8f0;"
                                           class="w-24 rounded-lg px-2 py-1.5 text-xs font-mono focus:outline-none focus:border-cyan-400">
                                </td>
                                <td class="px-3 py-2.5 whitespace-nowrap">
                                    <div class="text-[11px] font-semibold text-slate-200" x-text="(site.files || []).length + ' files'"></div>
                                    <div class="text-[10px] text-emerald-400" x-text="site.has_database_sql ? '✓ Code + SQL DB' : 'Code'"></div>
                                </td>
                                <td class="px-3.5 py-2.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" @click="saveTableRow(site)" :disabled="savingRowSlug === site.slug"
                                                style="background:#10b981;color:#052e16;border:0;"
                                                class="px-2.5 py-1.5 rounded-lg text-[11px] font-black cursor-pointer">
                                            <span x-text="savingRowSlug === site.slug ? '...' : '💾 Save'"></span>
                                        </button>
                                        <button type="button" @click="openSiteCode(site)"
                                                style="background:rgba(255,255,255,0.1);color:#fff;border:1px solid rgba(255,255,255,0.18);"
                                                class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold cursor-pointer">📂 Code</button>
                                        <a :href="site.preview_url" target="_blank" rel="noopener"
                                           style="background:#2563eb;color:#fff;text-decoration:none;"
                                           class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold">🌐</a>
                                        <a :href="site.download_url"
                                           style="background:linear-gradient(135deg,#ff6d5a,#ea4b71);color:#fff;text-decoration:none;"
                                           class="px-2.5 py-1.5 rounded-lg text-[11px] font-extrabold">⬇ .zip</a>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- RIGHT PANE B: LIVE CODE & SQL FILE EDITOR -->
        <div x-show="viewMode === 'editor'" x-cloak class="flex-1 min-w-0 flex flex-col overflow-hidden bg-[#0d1224]">
            <div class="shrink-0 px-4 py-2.5 border-b border-white/10 flex flex-wrap items-center justify-between gap-2 bg-[#0a0f1f]">
                <div class="flex items-center gap-2 min-w-0 font-mono text-xs">
                    <span class="text-slate-500" x-text="'/' + (activeSiteObj()?.folder_group || 'framework') + '/' + (activeSlug || 'select-site') + ' /'"></span>
                    <span class="font-bold text-cyan-300 truncate" x-text="activeFilePath || 'Select a file from the left tree'"></span>
                    <span x-show="dirty()" class="px-1.5 py-0.5 rounded bg-amber-500/20 text-amber-300 text-[10px] font-sans font-bold">Unsaved</span>
                    <span class="text-[11px] text-slate-500" x-show="activeFilePath" x-text="'(' + lineCount() + ' lines)'"></span>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <button x-show="activeSlug" type="button" @click="showNewFile = !showNewFile"
                            style="background:rgba(56,189,248,0.16);color:#7dd3fc;border:1px solid rgba(56,189,248,0.35);"
                            class="px-2.5 py-1 rounded-lg text-xs font-bold cursor-pointer">➕ New File</button>
                    <button x-show="activeFilePath" type="button" @click="copyCode()"
                            style="background:rgba(255,255,255,0.08);color:#e2e8f0;border:1px solid rgba(255,255,255,0.14);"
                            class="px-2.5 py-1 rounded-lg text-xs font-bold cursor-pointer">📋 Copy</button>
                    <button x-show="activeFilePath" type="button" @click="downloadSingleFile()"
                            style="background:rgba(255,255,255,0.08);color:#e2e8f0;border:1px solid rgba(255,255,255,0.14);"
                            class="px-2.5 py-1 rounded-lg text-xs font-bold cursor-pointer">⬇ File</button>
                    <a x-show="activeSiteObj()" :href="activeSiteObj()?.download_url"
                       style="background:rgba(244,63,94,0.2);color:#fda4af;border:1px solid rgba(244,63,94,0.4);text-decoration:none;"
                       class="px-2.5 py-1 rounded-lg text-xs font-bold">⬇ Site .zip</a>
                    <button x-show="activeFilePath" type="button" @click="saveActiveFile()" :disabled="savingFile || !dirty()"
                            :style="dirty() ? 'background:#10b981;color:#052e16;' : 'background:rgba(255,255,255,0.06);color:#64748b;'"
                            class="px-3 py-1 rounded-lg text-xs font-black cursor-pointer border-0">
                        <span x-text="savingFile ? 'Saving...' : '💾 Save & Rebuild ZIP'"></span>
                    </button>
                </div>
            </div>

            <!-- Inline Create New File Bar -->
            <div x-show="showNewFile" x-cloak class="shrink-0 px-4 py-2 border-b border-white/10 bg-[#10172b] flex items-center gap-2">
                <input type="text" x-model="newFilePath" placeholder="e.g. custom.css or database/extra.sql or wp-content/plugins/my-plugin.php"
                       style="background:#060a14;border:1px solid rgba(255,255,255,0.16);color:#fff;"
                       class="flex-1 rounded-lg px-3 py-1.5 text-xs font-mono">
                <button type="button" @click="createNewFile()" style="background:#10b981;color:#052e16;border:0;" class="px-3 py-1.5 rounded-lg text-xs font-black cursor-pointer">Create File</button>
            </div>

            <div class="flex-1 min-h-0 relative flex overflow-hidden">
                <div x-show="loadingFile" x-cloak class="absolute inset-0 z-10 flex items-center justify-center bg-slate-950/70 text-xs font-bold text-cyan-300">Loading file...</div>
                <textarea x-show="activeFilePath" x-model="codeContent" spellcheck="false"
                          class="flex-1 w-full h-full p-4 bg-[#0d1224] text-slate-100 font-mono text-[12.5px] leading-relaxed resize-none focus:outline-none"
                          style="tab-size:4;"></textarea>
                <div x-show="!activeFilePath" class="flex-1 flex items-center justify-center text-sm text-slate-400">
                    Expand <strong class="mx-1 text-white">/framework</strong> or <strong class="mx-1 text-white">/wordpress</strong> on the left and click any file to view &amp; edit its code.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
