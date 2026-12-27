@extends('layouts.app')
@section('title', 'File Manager — ' . $slug)
@section('page_title', 'Website File Manager · ' . $slug)
@section('main_class', 'p-2 sm:p-3 max-w-none')

@section('content')
<div x-data="{
        files: @js($files),
        activePath: @js($initialPath),
        content: @js($initialContent),
        originalContent: @js($initialContent),
        fileFilter: 'all',
        search: '',
        openFolders: { '': true, 'database': true, 'src': true, 'wp-content': true, 'wp-theme': true },
        loadingFile: false,
        saving: false,
        showEditMeta: false,
        toast: '',

        filteredFiles() {
            let list = this.files;
            if (this.fileFilter === 'db') list = list.filter(f => f.ext === 'sql' || f.dir.startsWith('database'));
            else if (this.fileFilter === 'wp') list = list.filter(f => f.dir.includes('wp-') || f.ext === 'php' || f.ext === 'sh');
            else if (this.fileFilter === 'code') list = list.filter(f => ['html','css','js','jsx','ts','tsx','php','json','htaccess'].includes(f.ext) || f.name === '.htaccess');
            const q = this.search.trim().toLowerCase();
            if (q) list = list.filter(f => f.path.toLowerCase().includes(q));
            return list;
        },

        groupedFolders() {
            const map = {};
            for (const f of this.filteredFiles()) {
                const folder = f.dir || '';
                if (!map[folder]) map[folder] = [];
                map[folder].push(f);
            }
            return Object.keys(map).sort().map(folder => ({ folder, items: map[folder] }));
        },

        isFolderOpen(folder) {
            return this.openFolders[folder] !== false;
        },

        toggleFolder(folder) {
            this.openFolders[folder] = !this.isFolderOpen(folder);
        },

        extColor(ext) {
            const m = {
                html: '#fb923c', css: '#38bdf8', js: '#facc15', jsx: '#60a5fa',
                php: '#a78bfa', sql: '#34d399', json: '#f472b6', sh: '#4ade80', md: '#cbd5e1'
            };
            return m[ext] || '#94a3b8';
        },

        formatSize(bytes) {
            if (bytes < 1024) return bytes + ' B';
            return (bytes / 1024).toFixed(1) + ' KB';
        },

        lineCount() {
            return Math.max(1, String(this.content || '').split('\n').length);
        },

        dirty() {
            return this.content !== this.originalContent;
        },

        async openFile(path) {
            this.loadingFile = true;
            this.activePath = path;
            try {
                const res = await fetch('{{ route('n8n.websites.file.read', $slug) }}?path=' + encodeURIComponent(path), {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.ok) {
                    this.content = data.content;
                    this.originalContent = data.content;
                }
            } catch (e) {}
            this.loadingFile = false;
        },

        async saveFile() {
            if (!this.activePath) return;
            this.saving = true;
            try {
                const res = await fetch('{{ route('n8n.websites.file.save', $slug) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: JSON.stringify({ path: this.activePath, content: this.content })
                });
                const data = await res.json();
                if (data.ok) {
                    this.originalContent = this.content;
                    this.flash(data.message || 'Saved and rebuilt ZIP!');
                } else {
                    this.flash(data.message || 'Save failed');
                }
            } catch (e) {
                this.flash('Network error while saving');
            }
            this.saving = false;
        },

        copyCode() {
            navigator.clipboard.writeText(this.content || '');
            this.flash('Copied ' + this.activePath + ' to clipboard');
        },

        downloadCurrentFile() {
            const blob = new Blob([this.content || ''], { type: 'text/plain;charset=utf-8' });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = (this.activePath || 'file.txt').split('/').pop();
            a.click();
            URL.revokeObjectURL(a.href);
        },

        flash(msg) {
            this.toast = msg;
            setTimeout(() => { if (this.toast === msg) this.toast = ''; }, 3500);
        }
     }"
     class="rounded-2xl border border-slate-800 bg-[#0b1020] text-white shadow-2xl h-[calc(100dvh-88px)] min-h-[680px] flex flex-col overflow-hidden">

    <!-- Top File Manager Toolbar -->
    <div class="shrink-0 px-4 py-3 border-b border-white/10 flex flex-wrap items-center justify-between gap-3 bg-[#080c18]">
        <div class="flex items-center gap-3 min-w-0 flex-wrap">
            <a href="{{ route('n8n.digital', ['tab' => 'websites']) }}"
               style="background:rgba(255,255,255,0.08);color:#e2e8f0;border:1px solid rgba(255,255,255,0.14);text-decoration:none;"
               class="px-2.5 py-1.5 rounded-lg text-xs font-bold hover:bg-white/15 transition">← Websites</a>
            <span style="background:linear-gradient(135deg,#ff6d5a,#ea4b71);color:#fff;" class="px-2.5 py-1 rounded-lg text-xs font-black uppercase">{{ $slug }}</span>
            <div class="min-w-0">
                <div class="text-sm font-extrabold text-white truncate flex items-center gap-2">
                    <span>{{ $manifest['brand_name'] ?? $slug }}</span>
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase"
                          style="{{ ($manifest['stack'] ?? 'framework') === 'wordpress' ? 'background:rgba(59,130,246,0.22);color:#93c5fd;' : 'background:rgba(16,185,129,0.2);color:#6ee7b7;' }}">
                        {{ ($manifest['stack'] ?? 'framework') === 'wordpress' ? 'WordPress + Plugins' : 'Framework' }}
                    </span>
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase" style="background:rgba(168,85,247,0.2);color:#d8b4fe;">Code + SQL DB</span>
                </div>
                <div class="text-[11px] font-mono text-slate-400">{{ $manifest['domain'] ?? ($slug . '.local') }} · {{ count($files) }} files · Ecwid #{{ $manifest['ecwid_store_id'] ?? '80100025' }}</div>
            </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <button type="button" @click="showEditMeta = !showEditMeta"
                    style="background:rgba(245,158,11,0.18);color:#fcd34d;border:1px solid rgba(245,158,11,0.4);"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold cursor-pointer">
                ✏️ Edit Domain &amp; Info
            </button>
            <a href="{{ $manifest['preview_url'] ?? url('/generated-websites/' . $slug . '/index.html') }}" target="_blank" rel="noopener"
               style="background:#059669;color:#fff;text-decoration:none;" class="px-3 py-1.5 rounded-lg text-xs font-bold">🌐 Live Preview ↗</a>
            @if(!empty($manifest['shop_url']) && ($manifest['site_mode'] ?? 'ecommerce') === 'ecommerce')
                <a href="{{ $manifest['shop_url'] }}" target="_blank" rel="noopener"
                   style="background:#2563eb;color:#fff;text-decoration:none;" class="px-3 py-1.5 rounded-lg text-xs font-bold">🛒 Shop ↗</a>
            @endif
            <a href="{{ route('n8n.websites.download', $slug) }}"
               style="background:linear-gradient(135deg,#ff6d5a,#ea4b71);color:#fff;text-decoration:none;"
               class="px-3.5 py-1.5 rounded-lg text-xs font-extrabold shadow-md">⬇ Download Code + DB (.zip)</a>
        </div>
    </div>

    <!-- Collapsible Post-Creation Edit Domain / Brand / Store Panel -->
    <div x-show="showEditMeta" x-cloak class="shrink-0 px-4 py-3 border-b border-white/10 bg-[#10172b]">
        <form method="POST" action="{{ route('n8n.websites.meta.update', $slug) }}" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end">
            @csrf
            <div class="sm:col-span-3">
                <label class="block text-[11px] font-bold text-slate-300 mb-1">Brand Name</label>
                <input type="text" name="brand_name" required value="{{ $manifest['brand_name'] ?? '' }}"
                       style="background:#080c18;border:1px solid rgba(255,255,255,0.16);color:#fff;" class="w-full rounded-lg px-2.5 py-1.5 text-xs">
            </div>
            <div class="sm:col-span-3">
                <label class="block text-[11px] font-bold text-slate-300 mb-1">Live Domain (e.g. stonekrusher.com)</label>
                <input type="text" name="domain" required value="{{ $manifest['domain'] ?? '' }}"
                       style="background:#080c18;border:1px solid rgba(255,255,255,0.16);color:#fff;" class="w-full rounded-lg px-2.5 py-1.5 text-xs font-mono">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-[11px] font-bold text-slate-300 mb-1">Class</label>
                <select name="website_class" style="background:#080c18;border:1px solid rgba(255,255,255,0.16);color:#fff;" class="w-full rounded-lg px-2.5 py-1.5 text-xs">
                    @for($i = 1; $i <= 9; $i++)
                        @php $c = 'Class ' . $i; @endphp
                        <option value="{{ $c }}" {{ ($manifest['website_class'] ?? 'Class 1') === $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endfor
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-[11px] font-bold text-slate-300 mb-1">Ecwid Store ID</label>
                <input type="text" name="ecwid_store_id" value="{{ $manifest['ecwid_store_id'] ?? '80100025' }}"
                       style="background:#080c18;border:1px solid rgba(255,255,255,0.16);color:#fff;" class="w-full rounded-lg px-2.5 py-1.5 text-xs font-mono">
            </div>
            <div class="sm:col-span-2">
                <button type="submit" style="background:#10b981;color:#052e16;border:0;" class="w-full py-1.5 rounded-lg text-xs font-black cursor-pointer">Save &amp; Rebuild ZIP</button>
            </div>
        </form>
    </div>

    <!-- Split IDE File Tree + Live Code Editor -->
    <div class="flex-1 min-h-0 flex flex-col md:flex-row overflow-hidden">
        <!-- LEFT: Folder & File Explorer -->
        <aside class="w-full md:w-[290px] lg:w-[310px] shrink-0 border-b md:border-b-0 md:border-r border-white/10 bg-[#090d1a] flex flex-col max-h-[240px] md:max-h-none">
            <div class="shrink-0 p-3 border-b border-white/10 space-y-2">
                <input type="text" x-model="search" placeholder="Search files (index.html, schema.sql, .php)..."
                       style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.12);color:#fff;"
                       class="w-full rounded-lg px-2.5 py-1.5 text-xs placeholder-slate-400 focus:outline-none focus:border-rose-400">
                <div class="flex items-center gap-1 text-[10px] font-bold">
                    @foreach(['all' => 'All', 'code' => 'Code', 'db' => 'SQL DB', 'wp' => 'WP / PHP'] as $fk => $fl)
                        <button type="button" @click="fileFilter = '{{ $fk }}'"
                                :style="fileFilter === '{{ $fk }}' ? 'background:#f43f5e;color:#fff;' : 'background:rgba(255,255,255,0.06);color:#cbd5e1;'"
                                class="flex-1 py-1 rounded-md cursor-pointer border-0 transition">{{ $fl }}</button>
                    @endforeach
                </div>
            </div>

            <div class="flex-1 min-h-0 overflow-y-auto p-2 space-y-1.5" style="scrollbar-width:thin;scrollbar-color:rgba(148,163,184,0.28) transparent;">
                <template x-for="group in groupedFolders()" :key="group.folder">
                    <div>
                        <button type="button" @click="toggleFolder(group.folder)"
                                class="w-full flex items-center gap-1.5 px-2 py-1 rounded-md text-[11px] font-bold text-slate-300 hover:bg-white/5 cursor-pointer border-0 bg-transparent text-left">
                            <span class="text-[10px] text-slate-500" x-text="isFolderOpen(group.folder) ? '▾' : '▸'"></span>
                            <span>📁</span>
                            <span class="truncate font-mono" x-text="group.folder ? (group.folder + '/') : ('{{ $slug }}/')"></span>
                            <span class="ml-auto text-[10px] text-slate-500" x-text="group.items.length"></span>
                        </button>
                        <div x-show="isFolderOpen(group.folder)" class="pl-3 mt-0.5 space-y-0.5">
                            <template x-for="f in group.items" :key="f.path">
                                <button type="button" @click="openFile(f.path)"
                                        :style="activePath === f.path ? 'background:rgba(244,63,94,0.18);color:#fff;border:1px solid rgba(244,63,94,0.45);' : 'background:transparent;color:#cbd5e1;border:1px solid transparent;'"
                                        class="w-full flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-lg text-xs hover:bg-white/5 transition cursor-pointer text-left">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase shrink-0"
                                              :style="'background:' + extColor(f.ext) + '22;color:' + extColor(f.ext)"
                                              x-text="f.ext.slice(0, 4)"></span>
                                        <span class="truncate font-mono text-[11.5px]" x-text="f.name"></span>
                                    </div>
                                    <span class="text-[10px] font-mono text-slate-500 shrink-0" x-text="formatSize(f.size)"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </aside>

        <!-- RIGHT: Code Viewer & Live Editor -->
        <div class="flex-1 min-w-0 flex flex-col overflow-hidden bg-[#0d1224]">
            <!-- File Header Bar -->
            <div class="shrink-0 px-4 py-2.5 border-b border-white/10 flex flex-wrap items-center justify-between gap-2 bg-[#0a0f1f]">
                <div class="flex items-center gap-2 min-w-0 font-mono text-xs">
                    <span class="text-slate-500">{{ $slug }} /</span>
                    <span class="font-bold text-sky-300 truncate" x-text="activePath || 'Select a file'"></span>
                    <span x-show="dirty()" class="px-1.5 py-0.5 rounded bg-amber-500/20 text-amber-300 text-[10px] font-sans font-bold">Unsaved</span>
                    <span class="text-[11px] text-slate-500" x-text="'(' + lineCount() + ' lines)'"></span>
                </div>
                <div class="flex items-center gap-2">
                    <span x-show="toast" x-cloak class="text-xs font-bold text-emerald-300 mr-2" x-text="toast"></span>
                    <button type="button" @click="copyCode()"
                            style="background:rgba(255,255,255,0.08);color:#e2e8f0;border:1px solid rgba(255,255,255,0.14);"
                            class="px-2.5 py-1 rounded-lg text-xs font-bold cursor-pointer">📋 Copy</button>
                    <button type="button" @click="downloadCurrentFile()"
                            style="background:rgba(255,255,255,0.08);color:#e2e8f0;border:1px solid rgba(255,255,255,0.14);"
                            class="px-2.5 py-1 rounded-lg text-xs font-bold cursor-pointer">⬇ File</button>
                    <button type="button" @click="saveFile()" :disabled="saving || !dirty()"
                            :style="dirty() ? 'background:#10b981;color:#052e16;' : 'background:rgba(255,255,255,0.06);color:#64748b;'"
                            class="px-3 py-1 rounded-lg text-xs font-black cursor-pointer border-0 transition">
                        <span x-text="saving ? 'Saving...' : '💾 Save & Rebuild ZIP'"></span>
                    </button>
                </div>
            </div>

            <!-- Code Textarea with Line Numbers -->
            <div class="flex-1 min-h-0 relative flex overflow-hidden">
                <div x-show="loadingFile" x-cloak class="absolute inset-0 z-10 flex items-center justify-center bg-slate-950/70 text-xs font-bold text-sky-300">
                    Loading file...
                </div>
                <textarea x-model="content"
                          spellcheck="false"
                          class="flex-1 w-full h-full p-4 bg-[#0d1224] text-slate-100 font-mono text-[12.5px] leading-relaxed resize-none focus:outline-none"
                          style="tab-size: 4;"></textarea>
            </div>
        </div>
    </div>
</div>
@endsection
