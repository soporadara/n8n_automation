@extends('layouts.app')
@section('title', 'Finder — All Websites (/framework & /wordpress)')
@section('page_title', 'File Manager · Finder')
@section('main_class', 'p-2 sm:p-3 max-w-none')

@push('styles')
<style>
    /* Authentic macOS Finder Dark Sequoia Aesthetic */
    .mac-window {
        background: #1e1f24;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 14px;
        box-shadow: 0 28px 70px -16px rgba(0, 0, 0, 0.72), inset 0 1px 0 rgba(255, 255, 255, 0.08);
        font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Inter", system-ui, sans-serif;
    }
    .mac-toolbar {
        background: linear-gradient(180deg, #2d2f36 0%, #26282e 100%);
        border-bottom: 1px solid rgba(0, 0, 0, 0.45);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.07);
    }
    .mac-actionbar {
        background: #23252c;
        border-bottom: 1px solid rgba(0, 0, 0, 0.45);
    }
    .mac-sidebar {
        background: rgba(34, 36, 43, 0.94);
        backdrop-filter: blur(22px);
        border-right: 1px solid rgba(0, 0, 0, 0.42);
    }
    .mac-inspector {
        background: #23252c;
        border-left: 1px solid rgba(0, 0, 0, 0.42);
    }
    .mac-statusbar {
        background: #25272d;
        border-top: 1px solid rgba(0, 0, 0, 0.42);
    }
    .mac-traffic {
        width: 12px;
        height: 12px;
        border-radius: 999px;
        display: inline-block;
        box-shadow: inset 0 0 0 0.5px rgba(0, 0, 0, 0.25);
    }
    .mac-seg {
        display: inline-flex;
        align-items: center;
        background: rgba(0, 0, 0, 0.28);
        border: 1px solid rgba(255, 255, 255, 0.09);
        border-radius: 8px;
        padding: 2px;
        gap: 1px;
    }
    .mac-seg button {
        border: 0;
        background: transparent;
        color: #b8bcc8;
        font-size: 11.5px;
        font-weight: 600;
        padding: 4px 9px;
        border-radius: 6px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: background 120ms ease, color 120ms ease;
    }
    .mac-seg button:hover { color: #ffffff; }
    .mac-seg button.is-active {
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.35);
    }
    .mac-nav-btn {
        width: 28px;
        height: 26px;
        border-radius: 6px;
        border: 1px solid rgba(255, 255, 255, 0.09);
        background: rgba(255, 255, 255, 0.05);
        color: #e2e8f0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 120ms ease;
    }
    .mac-nav-btn:hover:not(:disabled) { background: rgba(255, 255, 255, 0.12); }
    .mac-nav-btn:disabled { opacity: 0.32; cursor: default; }
    .mac-act-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4.5px 9px;
        border-radius: 7px;
        font-size: 11.5px;
        font-weight: 600;
        color: #e2e8f0;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.1);
        cursor: pointer;
        transition: background 120ms ease, color 120ms ease, border-color 120ms ease;
        white-space: nowrap;
    }
    .mac-act-btn:hover:not(:disabled) {
        background: rgba(255, 255, 255, 0.13);
        color: #ffffff;
    }
    .mac-act-btn:disabled {
        opacity: 0.34;
        cursor: not-allowed;
    }
    .mac-act-btn.is-primary {
        background: rgba(10, 132, 255, 0.28);
        border-color: rgba(10, 132, 255, 0.6);
        color: #93c5fd;
    }
    .mac-act-btn.is-primary:hover:not(:disabled) {
        background: #0a84ff;
        color: #ffffff;
    }
    .mac-act-btn.is-danger {
        color: #fda4af;
        border-color: rgba(244, 63, 94, 0.28);
    }
    .mac-act-btn.is-danger:hover:not(:disabled) {
        background: rgba(225, 29, 72, 0.25);
        color: #ffffff;
        border-color: rgba(244, 63, 94, 0.6);
    }
    .mac-side-item {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 5.5px 9px;
        border-radius: 7px;
        font-size: 12.5px;
        font-weight: 500;
        color: #d6d9e2;
        background: transparent;
        border: 0;
        cursor: pointer;
        text-align: left;
        transition: background 110ms ease;
        text-decoration: none;
    }
    .mac-side-item:hover { background: rgba(255, 255, 255, 0.07); }
    .mac-side-item.is-selected {
        background: rgba(10, 132, 255, 0.28);
        color: #ffffff;
        font-weight: 600;
    }
    .mac-icon-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 12px 10px 10px;
        border-radius: 10px;
        cursor: pointer;
        user-select: none;
        transition: background 110ms ease, opacity 120ms ease;
        border: 1px solid transparent;
    }
    .mac-icon-card:hover { background: rgba(255, 255, 255, 0.05); }
    .mac-icon-card.is-selected {
        background: rgba(10, 132, 255, 0.22);
        border-color: rgba(10, 132, 255, 0.55);
    }
    .mac-icon-card.is-cut { opacity: 0.48; }
    .mac-icon-card.is-selected .mac-icon-label {
        background: #0a84ff;
        color: #ffffff;
        border-radius: 5px;
        padding: 1px 6px;
    }
    .mac-list-row {
        display: grid;
        align-items: center;
        padding: 6px 14px;
        font-size: 12.5px;
        cursor: pointer;
        user-select: none;
        border-radius: 6px;
    }
    .mac-list-row:nth-child(even) { background: rgba(255, 255, 255, 0.025); }
    .mac-list-row:hover { background: rgba(255, 255, 255, 0.06); }
    .mac-list-row.is-selected {
        background: #0a84ff !important;
        color: #ffffff !important;
    }
    .mac-list-row.is-cut { opacity: 0.48; }
    .mac-col-item {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 5.5px 10px;
        border-radius: 6px;
        font-size: 12.5px;
        color: #e2e6ef;
        cursor: pointer;
        border: 0;
        background: transparent;
        text-align: left;
    }
    .mac-col-item:hover { background: rgba(255, 255, 255, 0.07); }
    .mac-col-item.is-selected { background: #0a84ff; color: #ffffff; font-weight: 600; }
    .mac-ctx-menu {
        position: fixed;
        z-index: 120;
        min-width: 215px;
        background: rgba(34, 36, 44, 0.96);
        backdrop-filter: blur(24px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 10px;
        padding: 5px;
        box-shadow: 0 22px 50px -10px rgba(0, 0, 0, 0.8);
    }
    .mac-ctx-item {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 500;
        color: #e2e8f0;
        background: transparent;
        border: 0;
        cursor: pointer;
        text-align: left;
    }
    .mac-ctx-item:hover:not(:disabled) {
        background: #0a84ff;
        color: #ffffff;
    }
    .mac-ctx-item.is-danger { color: #fda4af; }
    .mac-ctx-item.is-danger:hover:not(:disabled) { background: #e11d48; color: #ffffff; }
    .mac-ctx-item:disabled { opacity: 0.35; cursor: not-allowed; }
    .mac-ctx-sep {
        height: 1px;
        background: rgba(255, 255, 255, 0.1);
        margin: 4px 6px;
    }
    .mac-scroll {
        scrollbar-width: thin;
        scrollbar-color: rgba(255, 255, 255, 0.18) transparent;
    }
    .mac-scroll::-webkit-scrollbar { width: 6px; height: 6px; }
    .mac-scroll::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.18); border-radius: 999px; }
    .mac-input {
        background: rgba(0, 0, 0, 0.28);
        border: 1px solid rgba(255, 255, 255, 0.14);
        color: #f8fafc;
        border-radius: 7px;
        font-size: 12px;
        padding: 6px 9px;
        outline: none;
    }
    .mac-input:focus {
        border-color: #0a84ff;
        box-shadow: 0 0 0 2.5px rgba(10, 132, 255, 0.28);
    }
</style>
@endpush

@section('content')
<div x-data="{
        sites: @js($sites),
        viewMode: 'icons', // icons | list | columns | table
        tagFilter: 'all',  // all | framework | wordpress | ecommerce | landing
        search: '',
        showInspector: true,
        cwd: @js($initialSite ? [($initialFolder === 'wordpress' ? 'wordpress' : 'framework'), $initialSite] : ($initialFolder && $initialFolder !== 'all' ? [$initialFolder] : [])),
        history: [],
        historyIdx: 0,
        selectedItem: null,

        // Column view selection state
        colGroup: @js($initialFolder === 'wordpress' ? 'wordpress' : 'framework'),
        colSlug: @js($initialSite ?: ''),

        // Real OS Clipboard (Copy / Cut / Paste across folders & sites!)
        clipboard: null, // { mode: 'copy'|'cut', item }

        // Context Menu state
        ctx: { open: false, x: 0, y: 0, item: null },

        // Clean macOS Modals (mkdir | newfile | rename | delete | quicklook)
        modal: null,
        modalValue: '',
        modalTarget: null,
        quickLookContent: '',
        quickLookLoading: false,
        dragActive: false,
        busyOp: false,

        // Inline Code & SQL Editor state
        editorOpen: false,
        activeSlug: @js($initialSite ?: ''),
        activeFilePath: '',
        codeContent: '',
        originalContent: '',
        loadingFile: false,
        savingFile: false,
        savingRowSlug: '',
        toast: '',
        toastErr: false,

        csrf() {
            return document.querySelector('meta[name=csrf-token]')?.content || '';
        },

        init() {
            this.history = [JSON.stringify(this.cwd)];
            this.historyIdx = 0;
            if (!this.colSlug) {
                const first = this.sitesByGroup(this.colGroup)[0] || this.sites[0];
                if (first) this.colSlug = first.slug;
            }
            if (this.cwd.length >= 2) {
                const s = this.findSite(this.cwd[1]);
                if (s) {
                    this.selectedItem = this.makeSiteItem(s);
                    this.colGroup = s.folder_group || 'framework';
                    this.colSlug = s.slug;
                }
            }
        },

        sitesByGroup(group) {
            return this.sites.filter(s => (s.folder_group || 'framework') === group);
        },

        findSite(slug) {
            return this.sites.find(s => s.slug === slug) || null;
        },

        currentSite() {
            if (this.cwd.length >= 2) return this.findSite(this.cwd[1]);
            if (this.selectedItem && this.selectedItem.siteSlug) return this.findSite(this.selectedItem.siteSlug);
            if (this.activeSlug) return this.findSite(this.activeSlug);
            return null;
        },

        currentSubdir() {
            return this.cwd.length > 2 ? this.cwd.slice(2).join('/') : '';
        },

        currentGroup() {
            if (this.cwd.length >= 1 && (this.cwd[0] === 'framework' || this.cwd[0] === 'wordpress')) return this.cwd[0];
            return this.colGroup || 'framework';
        },

        currentTitle() {
            if (this.editorOpen && this.activeFilePath) return this.activeFilePath.split('/').pop();
            if (this.viewMode === 'table') return 'Editable Websites Table';
            if (this.cwd.length === 0) return 'All Websites';
            return this.cwd[this.cwd.length - 1];
        },

        canMutateSelected() {
            return !!(this.selectedItem && ['site', 'subdir', 'file'].includes(this.selectedItem.kind));
        },

        canPasteHere() {
            if (!this.clipboard || !this.clipboard.item) return false;
            const kind = this.clipboard.item.kind;
            if (kind === 'site') return this.cwd.length === 1; // paste site inside /framework or /wordpress
            return this.cwd.length >= 2; // paste file/subdir inside any website or subfolder
        },

        isCutItem(item) {
            return !!(this.clipboard && this.clipboard.mode === 'cut' && this.clipboard.item && this.clipboard.item.key === item.key);
        },

        navigate(newPath) {
            this.closeCtx();
            const snap = JSON.stringify(newPath);
            if (this.history[this.historyIdx] !== snap) {
                this.history = this.history.slice(0, this.historyIdx + 1);
                this.history.push(snap);
                this.historyIdx = this.history.length - 1;
            }
            this.cwd = [...newPath];
            this.editorOpen = false;
            this.selectedItem = null;
            if (this.viewMode === 'table') this.viewMode = 'icons';
            if (newPath.length >= 1 && (newPath[0] === 'framework' || newPath[0] === 'wordpress')) {
                this.colGroup = newPath[0];
            }
            if (newPath.length >= 2) {
                this.colSlug = newPath[1];
                this.activeSlug = newPath[1];
            }
        },

        goBack() {
            this.closeCtx();
            if (this.editorOpen) { this.editorOpen = false; return; }
            if (this.historyIdx <= 0) return;
            this.historyIdx--;
            this.cwd = JSON.parse(this.history[this.historyIdx]);
            this.selectedItem = null;
        },

        goForward() {
            this.closeCtx();
            if (this.historyIdx >= this.history.length - 1) return;
            this.historyIdx++;
            this.cwd = JSON.parse(this.history[this.historyIdx]);
            this.editorOpen = false;
            this.selectedItem = null;
        },

        makeSiteItem(s) {
            return {
                key: 'site:' + s.slug,
                kind: 'site',
                name: s.slug,
                path: '',
                subtitle: s.domain || (s.slug + '.local'),
                kindLabel: (s.folder_group === 'wordpress' ? 'WordPress Site' : 'Framework Site'),
                sizeLabel: (s.files_count || (s.files || []).length) + ' files',
                modified: s.built_at ? String(s.built_at).slice(0, 10) : 'Today',
                siteSlug: s.slug,
                group: s.folder_group || 'framework',
                site: s,
            };
        },

        // Compute Finder items for current working directory (INCLUDING EMPTY FOLDERS!)
        currentItems() {
            const q = this.search.trim().toLowerCase();

            if (q && this.cwd.length < 2) {
                return this.filteredSites().map(s => this.makeSiteItem(s));
            }

            if (this.cwd.length === 0) {
                if (this.tagFilter !== 'all') {
                    return this.filteredSites().map(s => this.makeSiteItem(s));
                }
                const fwCount = this.sitesByGroup('framework').length;
                const wpCount = this.sitesByGroup('wordpress').length;
                return [
                    { key: 'dir:framework', kind: 'group', name: 'framework', path: '', subtitle: fwCount + ' websites', kindLabel: 'Folder · Framework', sizeLabel: fwCount + ' items', modified: 'Prepared', group: 'framework' },
                    { key: 'dir:wordpress', kind: 'group', name: 'wordpress', path: '', subtitle: wpCount + ' websites', kindLabel: 'Folder · WordPress', sizeLabel: wpCount + ' items', modified: 'Prepared', group: 'wordpress' },
                ];
            }

            if (this.cwd.length === 1) {
                return this.sitesByGroup(this.cwd[0]).map(s => this.makeSiteItem(s));
            }

            const slug = this.cwd[1];
            const site = this.findSite(slug);
            if (!site) return [];
            const prefix = this.cwd.slice(2).join('/');
            const files = site.files || [];
            const allDirs = site.dirs || [];
            const dirs = new Map();
            const entries = [];

            // Register empty & non-empty immediate subdirectories
            for (const d of allDirs) {
                const dp = String(d || '');
                if (prefix && !dp.startsWith(prefix + '/')) continue;
                const rest = prefix ? dp.slice(prefix.length + 1) : dp;
                if (!rest) continue;
                const dirName = rest.includes('/') ? rest.slice(0, rest.indexOf('/')) : rest;
                if (q && !dirName.toLowerCase().includes(q)) continue;
                if (!dirs.has(dirName)) dirs.set(dirName, 0);
            }

            for (const f of files) {
                const p = String(f.path || '');
                if (prefix && !p.startsWith(prefix + '/')) continue;
                const rest = prefix ? p.slice(prefix.length + 1) : p;
                if (!rest) continue;
                if (q && !p.toLowerCase().includes(q)) continue;

                const slash = rest.indexOf('/');
                if (slash !== -1) {
                    const dirName = rest.slice(0, slash);
                    dirs.set(dirName, (dirs.get(dirName) || 0) + 1);
                } else {
                    entries.push({
                        key: 'file:' + slug + ':' + p,
                        kind: 'file',
                        name: rest,
                        path: p,
                        ext: f.ext || (rest.includes('.') ? rest.split('.').pop().toLowerCase() : 'txt'),
                        is_image: !!f.is_image,
                        url: f.url || ('/generated-websites/' + (site.folder_group || 'framework') + '/' + slug + '/' + p),
                        subtitle: f.size_human || '',
                        kindLabel: (f.ext || 'file').toUpperCase() + ' Document',
                        sizeLabel: f.size_human || '—',
                        modified: site.built_at ? String(site.built_at).slice(0, 10) : 'Today',
                        siteSlug: slug,
                        group: site.folder_group || 'framework',
                        site,
                    });
                }
            }

            const folderEntries = Array.from(dirs.entries()).sort((a, b) => a[0].localeCompare(b[0])).map(([dirName, count]) => {
                const relDir = prefix ? (prefix + '/' + dirName) : dirName;
                return {
                    key: 'subdir:' + slug + ':' + relDir,
                    kind: 'subdir',
                    name: dirName,
                    path: relDir,
                    subtitle: count === 0 ? 'Empty folder' : (count + ' items'),
                    kindLabel: 'Folder',
                    sizeLabel: count + ' items',
                    modified: site.built_at ? String(site.built_at).slice(0, 10) : 'Today',
                    siteSlug: slug,
                    group: site.folder_group || 'framework',
                    site,
                };
            });

            entries.sort((a, b) => a.name.localeCompare(b.name));
            return [...folderEntries, ...entries];
        },

        filteredSites() {
            let list = this.sites;
            if (this.cwd.length >= 1 && (this.cwd[0] === 'framework' || this.cwd[0] === 'wordpress')) {
                list = list.filter(s => (s.folder_group || 'framework') === this.cwd[0]);
            }
            if (this.tagFilter === 'framework') list = list.filter(s => (s.folder_group || 'framework') === 'framework');
            else if (this.tagFilter === 'wordpress') list = list.filter(s => (s.folder_group || 'framework') === 'wordpress');
            else if (this.tagFilter === 'ecommerce') list = list.filter(s => (s.site_mode || 'ecommerce') === 'ecommerce');
            else if (this.tagFilter === 'landing') list = list.filter(s => (s.site_mode || 'ecommerce') === 'landing');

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

        selectItem(item) {
            this.closeCtx();
            this.selectedItem = item;
            if (item && item.siteSlug) this.activeSlug = item.siteSlug;
        },

        async openItem(item) {
            if (!item) return;
            this.closeCtx();
            this.selectedItem = item;
            if (item.kind === 'group') {
                this.tagFilter = 'all';
                this.navigate([item.group]);
            } else if (item.kind === 'site') {
                this.navigate([item.group, item.siteSlug]);
            } else if (item.kind === 'subdir') {
                this.navigate([...this.cwd, item.name]);
            } else if (item.kind === 'file') {
                if (item.is_image) {
                    this.openQuickLook(item);
                } else {
                    await this.openFile(item.siteSlug, item.path);
                }
            }
        },

        // ============================================================
        // REAL OS CONTEXT MENU & KEYBOARD SHORTCUTS
        // ============================================================
        openCtx(event, item = null) {
            event.preventDefault();
            event.stopPropagation();
            if (item) this.selectItem(item);
            const x = Math.min(event.clientX, window.innerWidth - 235);
            const y = Math.min(event.clientY, window.innerHeight - 310);
            this.ctx = { open: true, x: Math.max(8, x), y: Math.max(8, y), item };
        },

        closeCtx() {
            this.ctx.open = false;
        },

        handleKeydown(e) {
            const tag = (e.target?.tagName || '').toLowerCase();
            const isTyping = tag === 'input' || tag === 'textarea' || tag === 'select';

            if (e.key === 'Escape') {
                this.closeCtx();
                if (this.modal) { this.modal = null; return; }
                return;
            }
            if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 's' && this.editorOpen) {
                e.preventDefault();
                this.saveActiveFile();
                return;
            }
            if (isTyping || this.editorOpen || this.modal) return;

            const mod = e.metaKey || e.ctrlKey;
            if (mod && e.key.toLowerCase() === 'c' && this.canMutateSelected()) {
                e.preventDefault();
                this.copySelected('copy');
            } else if (mod && e.key.toLowerCase() === 'x' && this.canMutateSelected()) {
                e.preventDefault();
                this.copySelected('cut');
            } else if (mod && e.key.toLowerCase() === 'v' && this.canPasteHere()) {
                e.preventDefault();
                this.pasteHere();
            } else if (mod && e.key.toLowerCase() === 'd' && this.canMutateSelected()) {
                e.preventDefault();
                this.duplicateItem(this.selectedItem);
            } else if ((e.key === 'F2' || e.key === 'Enter') && this.canMutateSelected()) {
                e.preventDefault();
                this.openRenameModal(this.selectedItem);
            } else if ((e.key === 'Delete' || (mod && e.key === 'Backspace')) && this.canMutateSelected()) {
                e.preventDefault();
                this.openDeleteModal(this.selectedItem);
            } else if (e.key === ' ' && this.selectedItem && this.selectedItem.kind === 'file') {
                e.preventDefault();
                this.openQuickLook(this.selectedItem);
            }
        },

        // ============================================================
        // REAL FILESYSTEM ACTIONS (Create Folder, File, Rename, Copy, Cut, Paste, Duplicate, Delete, Upload)
        // ============================================================
        async refreshTree() {
            try {
                const res = await fetch('{{ route('n8n.file-manager.fs.tree') }}', { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                if (data.ok && data.sites) {
                    this.sites = data.sites;
                    this.flash('Refreshed Finder');
                }
            } catch (e) {}
        },

        async fsPost(url, payload) {
            this.busyOp = true;
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrf(),
                    },
                    body: JSON.stringify(payload),
                });
                const data = await res.json();
                if (data.sites) this.sites = data.sites;
                this.flash(data.message || (data.ok ? 'Done' : 'Action failed'), !data.ok);
                return data;
            } catch (e) {
                this.flash('Network error performing file action', true);
                return { ok: false };
            } finally {
                this.busyOp = false;
            }
        },

        openMkdirModal() {
            this.closeCtx();
            this.modal = 'mkdir';
            this.modalValue = '';
            this.modalTarget = null;
            this.$nextTick(() => this.$refs.modalInput?.focus());
        },

        openNewFileModal() {
            this.closeCtx();
            if (this.cwd.length < 2 && !(this.selectedItem && this.selectedItem.siteSlug)) {
                this.flash('Open a website folder first (e.g. web1) to create a file inside it', true);
                return;
            }
            this.modal = 'newfile';
            this.modalValue = '';
            this.modalTarget = this.cwd.length >= 2 ? this.cwd[1] : this.selectedItem.siteSlug;
            this.$nextTick(() => this.$refs.modalInput?.focus());
        },

        openRenameModal(item) {
            this.closeCtx();
            const target = item || this.selectedItem;
            if (!target || !['site', 'subdir', 'file'].includes(target.kind)) return;
            this.modal = 'rename';
            this.modalTarget = target;
            this.modalValue = target.name;
            this.$nextTick(() => {
                this.$refs.modalInput?.focus();
                this.$refs.modalInput?.select();
            });
        },

        openDeleteModal(item) {
            this.closeCtx();
            const target = item || this.selectedItem;
            if (!target || !['site', 'subdir', 'file'].includes(target.kind)) return;
            this.modal = 'delete';
            this.modalTarget = target;
        },

        async openQuickLook(item) {
            this.closeCtx();
            const target = item || this.selectedItem;
            if (!target || target.kind !== 'file') return;
            this.modal = 'quicklook';
            this.modalTarget = target;
            this.quickLookContent = '';
            if (!target.is_image) {
                this.quickLookLoading = true;
                try {
                    const res = await fetch('/n8n/websites/' + encodeURIComponent(target.siteSlug) + '/file?path=' + encodeURIComponent(target.path), {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    this.quickLookContent = data.ok ? (data.content || '') : 'Unable to preview file.';
                } catch (e) {
                    this.quickLookContent = 'Unable to preview file.';
                }
                this.quickLookLoading = false;
            }
        },

        async submitMkdir() {
            const name = this.modalValue.trim();
            if (!name) return;
            const group = this.currentGroup();
            const siteSlug = this.cwd.length >= 2 ? this.cwd[1] : '';
            const res = await this.fsPost('{{ route('n8n.file-manager.fs.mkdir') }}', {
                group,
                site_slug: siteSlug || null,
                folder_name: name,
                current_subdir: this.currentSubdir(),
            });
            if (res.ok) {
                this.modal = null;
                if (!siteSlug && this.cwd.length === 0) {
                    this.navigate([group]);
                }
            }
        },

        async submitNewFile() {
            const name = this.modalValue.trim();
            const targetSlug = this.modalTarget || (this.cwd.length >= 2 ? this.cwd[1] : '');
            if (!name || !targetSlug) return;
            const res = await this.fsPost('{{ route('n8n.file-manager.fs.create-file') }}', {
                site_slug: targetSlug,
                file_name: name,
                current_subdir: this.cwd.length > 2 && this.cwd[1] === targetSlug ? this.currentSubdir() : '',
            });
            if (res.ok) {
                this.modal = null;
                if (res.path) {
                    await this.openFile(targetSlug, res.path);
                }
            }
        },

        async submitRename() {
            const target = this.modalTarget;
            const newName = this.modalValue.trim();
            if (!target || !newName || newName === target.name) { this.modal = null; return; }
            const res = await this.fsPost('{{ route('n8n.file-manager.fs.rename') }}', {
                kind: target.kind,
                group: target.group || this.currentGroup(),
                site_slug: target.siteSlug,
                old_path: target.path || '',
                new_name: newName,
            });
            if (res.ok) {
                this.modal = null;
                this.selectedItem = null;
                if (target.kind === 'site' && this.cwd.length >= 2 && this.cwd[1] === target.siteSlug && res.new_slug) {
                    this.cwd = [this.cwd[0], res.new_slug, ...this.cwd.slice(2)];
                }
            }
        },

        async confirmDelete() {
            const target = this.modalTarget;
            if (!target) return;
            const res = await this.fsPost('{{ route('n8n.file-manager.fs.delete') }}', {
                kind: target.kind,
                group: target.group || this.currentGroup(),
                site_slug: target.siteSlug,
                path: target.path || '',
            });
            if (res.ok) {
                this.modal = null;
                this.selectedItem = null;
                if (target.kind === 'site' && this.cwd.length >= 2 && this.cwd[1] === target.siteSlug) {
                    this.navigate([this.cwd[0]]);
                }
            }
        },

        copySelected(mode = 'copy', explicitItem = null) {
            this.closeCtx();
            const item = explicitItem || this.selectedItem;
            if (!item || !['site', 'subdir', 'file'].includes(item.kind)) return;
            this.clipboard = { mode, item: { ...item, site: null } };
            this.flash((mode === 'cut' ? '✂ Cut ' : '⧉ Copied ') + item.name + ' — navigate to destination & click Paste (⌘V)');
        },

        async duplicateItem(explicitItem = null) {
            this.closeCtx();
            const item = explicitItem || this.selectedItem;
            if (!item || !['site', 'subdir', 'file'].includes(item.kind)) return;
            await this.fsPost('{{ route('n8n.file-manager.fs.copy') }}', {
                src_kind: item.kind,
                src_group: item.group || this.currentGroup(),
                src_site: item.siteSlug,
                src_path: item.path || '',
                dest_group: item.group || this.currentGroup(),
                dest_site: item.siteSlug,
                dest_dir: '',
                is_duplicate: true,
            });
        },

        async pasteHere(explicitDestItem = null) {
            this.closeCtx();
            if (!this.clipboard || !this.clipboard.item) return;
            const src = this.clipboard.item;
            let destGroup = this.currentGroup();
            let destSite = this.cwd.length >= 2 ? this.cwd[1] : null;
            let destDir = this.currentSubdir();

            if (explicitDestItem) {
                if (explicitDestItem.kind === 'group') {
                    destGroup = explicitDestItem.group;
                    destSite = null;
                    destDir = '';
                } else if (explicitDestItem.kind === 'site') {
                    destGroup = explicitDestItem.group;
                    destSite = explicitDestItem.siteSlug;
                    destDir = '';
                } else if (explicitDestItem.kind === 'subdir') {
                    destGroup = explicitDestItem.group;
                    destSite = explicitDestItem.siteSlug;
                    destDir = explicitDestItem.path;
                }
            }

            const url = this.clipboard.mode === 'cut'
                ? '{{ route('n8n.file-manager.fs.move') }}'
                : '{{ route('n8n.file-manager.fs.copy') }}';

            const res = await this.fsPost(url, {
                src_kind: src.kind,
                src_group: src.group || 'framework',
                src_site: src.siteSlug,
                src_path: src.path || '',
                dest_group: destGroup,
                dest_site: destSite,
                dest_dir: destDir,
                is_duplicate: false,
            });

            if (res.ok && this.clipboard.mode === 'cut') {
                this.clipboard = null;
            }
        },

        triggerUpload() {
            this.closeCtx();
            if (this.cwd.length < 2) {
                this.flash('Open a website folder first (e.g. web1) to upload files into it', true);
                return;
            }
            this.$refs.fileUploader?.click();
        },

        async handleFilesUpload(fileList) {
            if (!fileList || fileList.length === 0) return;
            if (this.cwd.length < 2) {
                this.flash('Open a website folder first to drop/upload files', true);
                return;
            }
            const fd = new FormData();
            fd.append('site_slug', this.cwd[1]);
            fd.append('dest_dir', this.currentSubdir());
            for (const f of fileList) {
                fd.append('files[]', f);
            }
            this.busyOp = true;
            try {
                const res = await fetch('{{ route('n8n.file-manager.fs.upload') }}', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': this.csrf(), 'Accept': 'application/json' },
                    body: fd,
                });
                const data = await res.json();
                if (data.sites) this.sites = data.sites;
                this.flash(data.message || 'Uploaded!', !data.ok);
            } catch (e) {
                this.flash('Upload failed', true);
            }
            this.busyOp = false;
            if (this.$refs.fileUploader) this.$refs.fileUploader.value = '';
        },

        // ============================================================
        // ZIP & CODE EDITOR HELPERS
        // ============================================================
        currentZipUrl() {
            if (this.cwd.length >= 2) return '/n8n/websites/' + encodeURIComponent(this.cwd[1]) + '/download';
            if (this.cwd.length === 1 && (this.cwd[0] === 'framework' || this.cwd[0] === 'wordpress')) return '/n8n/file-manager/download/' + this.cwd[0];
            return '{{ route('n8n.file-manager.download-folder', 'all') }}';
        },

        currentZipLabel() {
            if (this.cwd.length >= 2) return this.cwd[1] + '.zip';
            if (this.cwd.length === 1) return this.cwd[0] + '.zip';
            return 'All Websites.zip';
        },

        extBadgeColor(ext) {
            const map = { html: '#f97316', css: '#38bdf8', js: '#eab308', jsx: '#60a5fa', php: '#a855f7', sql: '#10b981', json: '#ec4899', sh: '#22c55e', jpg: '#f43f5e', jpeg: '#f43f5e', png: '#ec4899', webp: '#8b5cf6', svg: '#14b8a6' };
            return map[ext] || '#64748b';
        },

        dirty() { return this.codeContent !== this.originalContent; },
        lineCount() { return Math.max(1, String(this.codeContent || '').split('\n').length); },

        async openFile(slug, path) {
            this.closeCtx();
            this.activeSlug = slug;
            this.activeFilePath = path;
            this.editorOpen = true;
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
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf() },
                    body: JSON.stringify({ path: this.activeFilePath, content: this.codeContent })
                });
                const data = await res.json();
                if (data.ok) {
                    this.originalContent = this.codeContent;
                    this.flash(data.message || 'Saved & rebuilt ZIP!');
                } else {
                    this.flash(data.message || 'Save failed', true);
                }
            } catch (e) { this.flash('Save failed', true); }
            this.savingFile = false;
        },

        async saveTableRow(site) {
            if (!site) return;
            this.savingRowSlug = site.slug;
            try {
                const res = await fetch('/n8n/websites/' + encodeURIComponent(site.slug) + '/meta', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf() },
                    body: JSON.stringify({
                        brand_name: site.brand_name,
                        domain: site.domain,
                        website_class: site.website_class || 'Class 1',
                        ecwid_store_id: site.ecwid_store_id || '80100025'
                    })
                });
                const data = await res.json();
                this.flash(data.message || (data.ok ? ('Saved ' + site.slug + ' & rebuilt ZIP') : 'Error saving'), !data.ok);
            } catch (e) { this.flash('Network error saving', true); }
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

        flash(msg, isErr = false) {
            this.toast = msg;
            this.toastErr = isErr;
            setTimeout(() => { if (this.toast === msg) this.toast = ''; }, 4200);
        }
     }"
     @keydown.window="handleKeydown($event)"
     @click="closeCtx()"
     class="mac-window text-slate-100 h-[calc(100dvh-86px)] min-h-[680px] flex flex-col overflow-hidden relative">

    <!-- Hidden Multi-File Uploader -->
    <input type="file" x-ref="fileUploader" multiple class="hidden" @change="handleFilesUpload($event.target.files)">

    <!-- 1. AUTHENTIC macOS FINDER UNIFIED TOOLBAR -->
    <div class="mac-toolbar shrink-0 px-3.5 py-2 flex flex-wrap items-center justify-between gap-3">
        <!-- Left: Traffic Lights + Back/Forward + Folder Title -->
        <div class="flex items-center gap-3 min-w-0">
            <div class="flex items-center gap-2 pr-1">
                <span class="mac-traffic" style="background:#ff5f57;"></span>
                <span class="mac-traffic" style="background:#febc2e;"></span>
                <span class="mac-traffic" style="background:#28c840;"></span>
            </div>

            <div class="flex items-center gap-1">
                <button type="button" @click="goBack()" :disabled="!editorOpen && historyIdx <= 0" class="mac-nav-btn" title="Back">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                </button>
                <button type="button" @click="goForward()" :disabled="historyIdx >= history.length - 1" class="mac-nav-btn" title="Forward">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
            </div>

            <div class="text-[14px] font-bold text-white tracking-tight truncate max-w-[180px] sm:max-w-[240px]" x-text="currentTitle()"></div>

            <span x-show="toast" x-cloak
                  :class="toastErr ? 'bg-rose-500/25 text-rose-200 border-rose-400/45' : 'bg-emerald-500/20 text-emerald-300 border-emerald-400/35'"
                  class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold border truncate max-w-[300px]" x-text="toast"></span>
        </div>

        <!-- Center: Authentic macOS 4-Way View Switcher -->
        <div class="mac-seg">
            <button type="button" @click="viewMode = 'icons'; editorOpen = false" :class="viewMode === 'icons' && !editorOpen ? 'is-active' : ''" title="Icon View">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                <span>Icons</span>
            </button>
            <button type="button" @click="viewMode = 'list'; editorOpen = false" :class="viewMode === 'list' && !editorOpen ? 'is-active' : ''" title="List View">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><circle cx="4" cy="6" r="1"/><circle cx="4" cy="12" r="1"/><circle cx="4" cy="18" r="1"/></svg>
                <span>List</span>
            </button>
            <button type="button" @click="viewMode = 'columns'; editorOpen = false" :class="viewMode === 'columns' && !editorOpen ? 'is-active' : ''" title="Column View">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="9" y1="4" x2="9" y2="20"/><line x1="15" y1="4" x2="15" y2="20"/></svg>
                <span>Columns</span>
            </button>
            <button type="button" @click="viewMode = 'table'; editorOpen = false" :class="viewMode === 'table' && !editorOpen ? 'is-active' : ''" title="Editable Websites Table">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                <span>Edit Table</span>
            </button>
        </div>

        <!-- Right: Download ZIP + Inspector Toggle + Search -->
        <div class="flex items-center gap-2 flex-wrap">
            <a :href="currentZipUrl()"
               style="background:#0a84ff;color:#fff;text-decoration:none;"
               class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11.5px] font-semibold shadow-sm hover:opacity-90 transition">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                <span x-text="currentZipLabel()"></span>
            </a>

            <button type="button" @click="showInspector = !showInspector"
                    :style="showInspector ? 'background:rgba(255,255,255,0.14);color:#fff;' : 'background:rgba(255,255,255,0.05);color:#9ca3af;'"
                    class="mac-nav-btn w-auto px-2 gap-1 text-[11px] font-semibold" title="Toggle Preview Inspector">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="15" y1="4" x2="15" y2="20"/></svg>
            </button>

            <div class="relative">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" x-model="search" placeholder="Search"
                       class="mac-input pl-7 pr-2.5 py-1 w-32 sm:w-44 text-[12px] rounded-full">
            </div>
        </div>
    </div>

    <!-- 1B. REAL OS FILE MANAGER ACTION BAR (New Folder, New File, Upload, Edit, Rename, Copy, Cut, Paste, Duplicate, Delete) -->
    <div x-show="!editorOpen && viewMode !== 'table'" class="mac-actionbar shrink-0 px-3.5 py-1.5 flex flex-wrap items-center justify-between gap-2">
        <div class="flex flex-wrap items-center gap-1.5">
            <button type="button" @click="openMkdirModal()" :disabled="busyOp" class="mac-act-btn" title="Create new folder (website or subfolder)">
                <span>📁+</span><span>New Folder</span>
            </button>
            <button type="button" @click="openNewFileModal()" :disabled="busyOp || (cwd.length < 2 && !(selectedItem && selectedItem.siteSlug))" class="mac-act-btn" title="Create new file with starter template">
                <span>📄+</span><span>New File</span>
            </button>
            <button type="button" @click="triggerUpload()" :disabled="busyOp || cwd.length < 2" class="mac-act-btn" title="Upload files into current folder">
                <span>↑</span><span>Upload</span>
            </button>

            <span class="w-px h-4 bg-white/10 mx-0.5"></span>

            <button type="button" @click="openItem(selectedItem)" :disabled="!selectedItem" class="mac-act-btn" title="Open folder or edit file">
                <span>✎</span><span x-text="selectedItem?.kind === 'file' ? 'Edit' : 'Open'"></span>
            </button>
            <button type="button" @click="openRenameModal(selectedItem)" :disabled="!canMutateSelected() || busyOp" class="mac-act-btn" title="Rename selected item (F2 / Enter)">
                <span>Aa</span><span>Rename</span>
            </button>
            <button type="button" @click="copySelected('copy')" :disabled="!canMutateSelected()" class="mac-act-btn" title="Copy selected item (⌘C)">
                <span>⧉</span><span>Copy</span>
            </button>
            <button type="button" @click="copySelected('cut')" :disabled="!canMutateSelected()" class="mac-act-btn" title="Cut selected item (⌘X)">
                <span>✂</span><span>Cut</span>
            </button>
            <button type="button" @click="pasteHere()" :disabled="!canPasteHere() || busyOp"
                    :class="canPasteHere() ? 'is-primary' : ''"
                    class="mac-act-btn" title="Paste into current folder (⌘V)">
                <span>📋</span>
                <span x-text="clipboard ? ('Paste ' + clipboard.item.name.slice(0, 14)) : 'Paste'"></span>
            </button>
            <button type="button" @click="duplicateItem(selectedItem)" :disabled="!canMutateSelected() || busyOp" class="mac-act-btn" title="Duplicate in place (⌘D)">
                <span>⎘</span><span>Duplicate</span>
            </button>
            <button type="button" @click="openQuickLook(selectedItem)" :disabled="!selectedItem || selectedItem.kind !== 'file'" class="mac-act-btn" title="Quick Look preview (Space)">
                <span>👁</span><span>Preview</span>
            </button>
            <button type="button" @click="openDeleteModal(selectedItem)" :disabled="!canMutateSelected() || busyOp" class="mac-act-btn is-danger" title="Delete selected item">
                <span>🗑</span><span>Delete</span>
            </button>
        </div>

        <div class="flex items-center gap-1.5">
            <template x-if="clipboard">
                <button type="button" @click="clipboard = null"
                        class="px-2 py-0.5 rounded-full text-[10.5px] font-semibold bg-sky-500/20 text-sky-300 border border-sky-400/35 cursor-pointer"
                        x-text="(clipboard.mode === 'cut' ? '✂ Cut: ' : '⧉ Copied: ') + clipboard.item.name + ' ✕'"></button>
            </template>
            <button type="button" @click="refreshTree()" class="mac-act-btn" title="Refresh folder contents">↻</button>
        </div>
    </div>

    <!-- 2. MAIN FINDER BODY -->
    <div class="flex-1 min-h-0 flex overflow-hidden">

        <!-- LEFT: macOS FROSTED FINDER SIDEBAR -->
        <aside class="mac-sidebar hidden md:flex w-[215px] shrink-0 flex-col overflow-hidden">
            <div class="flex-1 min-h-0 overflow-y-auto mac-scroll px-2.5 py-3 space-y-4">
                <!-- FAVORITES -->
                <div>
                    <div class="px-2 mb-1 text-[10.5px] font-bold tracking-wide text-slate-400/90 uppercase">Favorites</div>
                    <div class="space-y-0.5">
                        <button type="button" @click="tagFilter = 'all'; navigate([])"
                                :class="cwd.length === 0 && tagFilter === 'all' && viewMode !== 'table' ? 'is-selected' : ''"
                                class="mac-side-item">
                            <span class="flex items-center gap-2 min-w-0">
                                <svg class="w-4 h-4 text-[#0a84ff] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V20h14V9.5"/></svg>
                                <span class="truncate">All Websites</span>
                            </span>
                            <span class="text-[10.5px] text-slate-400 font-mono" x-text="sites.length"></span>
                        </button>

                        <button type="button" @click="tagFilter = 'all'; navigate(['framework'])"
                                :class="cwd.length === 1 && cwd[0] === 'framework' ? 'is-selected' : ''"
                                class="mac-side-item">
                            <span class="flex items-center gap-2 min-w-0">
                                <svg class="w-4 h-4 text-[#38bdf8] shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M10 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-8l-2-2z"/></svg>
                                <span class="truncate">framework</span>
                            </span>
                            <span class="text-[10.5px] text-slate-400 font-mono" x-text="sitesByGroup('framework').length"></span>
                        </button>

                        <button type="button" @click="tagFilter = 'all'; navigate(['wordpress'])"
                                :class="cwd.length === 1 && cwd[0] === 'wordpress' ? 'is-selected' : ''"
                                class="mac-side-item">
                            <span class="flex items-center gap-2 min-w-0">
                                <svg class="w-4 h-4 text-[#60a5fa] shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M10 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-8l-2-2z"/></svg>
                                <span class="truncate">wordpress</span>
                            </span>
                            <span class="text-[10.5px] text-slate-400 font-mono" x-text="sitesByGroup('wordpress').length"></span>
                        </button>

                        <button type="button" @click="viewMode = 'table'; editorOpen = false"
                                :class="viewMode === 'table' ? 'is-selected' : ''"
                                class="mac-side-item">
                            <span class="flex items-center gap-2 min-w-0">
                                <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                                <span class="truncate">Editable Table</span>
                            </span>
                        </button>
                    </div>
                </div>

                <!-- WEBSITES (Direct Jump) -->
                <div>
                    <div class="px-2 mb-1 text-[10.5px] font-bold tracking-wide text-slate-400/90 uppercase">Websites</div>
                    <div class="space-y-0.5">
                        <template x-for="s in sites" :key="'side-' + s.slug">
                            <button type="button" @click="navigate([s.folder_group || 'framework', s.slug])"
                                    @contextmenu="openCtx($event, makeSiteItem(s))"
                                    :class="cwd.length >= 2 && cwd[1] === s.slug ? 'is-selected' : ''"
                                    class="mac-side-item">
                                <span class="flex items-center gap-2 min-w-0">
                                    <svg class="w-3.5 h-3.5 shrink-0" :style="'color:' + (s.folder_group === 'wordpress' ? '#60a5fa' : '#34d399')" viewBox="0 0 24 24" fill="currentColor"><path d="M10 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-8l-2-2z"/></svg>
                                    <span class="truncate" x-text="s.slug"></span>
                                </span>
                                <span class="text-[10px] text-slate-400 font-mono" x-text="(s.files_count || (s.files||[]).length) + 'f'"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- FULL ZIP EXPORTS -->
                <div>
                    <div class="px-2 mb-1 text-[10.5px] font-bold tracking-wide text-slate-400/90 uppercase">Full ZIP Exports</div>
                    <div class="space-y-0.5">
                        <a href="{{ route('n8n.file-manager.download-folder', 'all') }}" class="mac-side-item">
                            <span class="flex items-center gap-2"><span class="text-rose-400">⬇</span><span>All Websites.zip</span></span>
                        </a>
                        <a href="{{ route('n8n.file-manager.download-folder', 'framework') }}" class="mac-side-item">
                            <span class="flex items-center gap-2"><span class="text-emerald-400">⬇</span><span>framework.zip</span></span>
                        </a>
                        <a href="{{ route('n8n.file-manager.download-folder', 'wordpress') }}" class="mac-side-item">
                            <span class="flex items-center gap-2"><span class="text-sky-400">⬇</span><span>wordpress.zip</span></span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bottom Quick Create Website Buttons -->
            <div class="shrink-0 p-2.5 border-t border-white/10 grid grid-cols-2 gap-1.5">
                <form method="POST" action="{{ route('n8n.digital.launch') }}">
                    @csrf
                    <input type="hidden" name="action_type" value="website_build">
                    <input type="hidden" name="stack" value="framework">
                    <input type="hidden" name="site_mode" value="ecommerce">
                    <input type="hidden" name="build_engine" value="agy_cli">
                    <button type="submit" style="background:rgba(16,185,129,0.18);color:#6ee7b7;border:1px solid rgba(16,185,129,0.35);" class="w-full py-1.5 rounded-md text-[11px] font-semibold cursor-pointer">+ Framework</button>
                </form>
                <form method="POST" action="{{ route('n8n.digital.launch') }}">
                    @csrf
                    <input type="hidden" name="action_type" value="website_build">
                    <input type="hidden" name="stack" value="wordpress">
                    <input type="hidden" name="site_mode" value="ecommerce">
                    <input type="hidden" name="build_engine" value="agy_cli">
                    <button type="submit" style="background:rgba(10,132,255,0.2);color:#93c5fd;border:1px solid rgba(10,132,255,0.4);" class="w-full py-1.5 rounded-md text-[11px] font-semibold cursor-pointer">+ WordPress</button>
                </form>
            </div>
        </aside>

        <!-- CENTER: FINDER CONTENT AREA (Drag & Drop Upload + Right-Click Context Menu!) -->
        <main class="flex-1 min-w-0 flex flex-col overflow-hidden bg-[#1b1c21] relative"
              @dragover.prevent="if (cwd.length >= 2) dragActive = true"
              @dragleave.prevent="dragActive = false"
              @drop.prevent="dragActive = false; handleFilesUpload($event.dataTransfer.files)"
              @contextmenu="openCtx($event, null)">

            <!-- Drag-and-Drop Overlay -->
            <div x-show="dragActive" x-cloak
                 class="absolute inset-3 z-40 rounded-2xl border-2 border-dashed border-[#0a84ff] bg-[#0a84ff]/15 backdrop-blur-xs flex flex-col items-center justify-center pointer-events-none">
                <div class="text-3xl mb-2">📂</div>
                <div class="text-sm font-extrabold text-white">Drop files to upload into <span class="font-mono text-sky-300" x-text="'/' + cwd.join('/')"></span></div>
            </div>

            <!-- MODE 1: macOS FINDER ICON VIEW -->
            <div x-show="viewMode === 'icons' && !editorOpen" class="flex-1 min-h-0 overflow-y-auto mac-scroll p-5">
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 gap-3">
                    <template x-for="item in currentItems()" :key="item.key">
                        <div @click.stop="selectItem(item)"
                             @dblclick.stop="openItem(item)"
                             @contextmenu.stop="openCtx($event, item)"
                             :class="[selectedItem && selectedItem.key === item.key ? 'is-selected' : '', isCutItem(item) ? 'is-cut' : '']"
                             class="mac-icon-card">
                            <template x-if="item.kind !== 'file'">
                                <div class="relative mb-2">
                                    <svg class="w-16 h-14 drop-shadow-md" viewBox="0 0 80 64" fill="none">
                                        <path d="M4 12C4 8.686 6.686 6 10 6H28.5C30.8 6 32.9 7.1 34.2 9L36.8 12.6C37.6 13.7 38.9 14.4 40.3 14.4H70C73.314 14.4 76 17.086 76 20.4V52C76 55.314 73.314 58 70 58H10C6.686 58 4 55.314 4 52V12Z"
                                              :fill="item.group === 'wordpress' && item.kind !== 'subdir' ? '#3b82f6' : (item.kind === 'subdir' ? '#5ea8e6' : '#38bdf8')"/>
                                        <rect x="4" y="18" width="72" height="40" rx="6"
                                              :fill="item.group === 'wordpress' && item.kind !== 'subdir' ? '#2563eb' : '#3ba3f8'"/>
                                        <rect x="4" y="18" width="72" height="2" rx="1" fill="rgba(255,255,255,0.35)"/>
                                    </svg>
                                    <span x-show="item.kind === 'group'" class="absolute bottom-2 left-1/2 -translate-x-1/2 text-[9px] font-black uppercase tracking-wider text-sky-950/75" x-text="item.name === 'wordpress' ? 'WP' : 'CODE'"></span>
                                    <span x-show="item.kind === 'site'" class="absolute bottom-2 left-1/2 -translate-x-1/2 text-[9px] font-black uppercase tracking-wider text-sky-950/75" x-text="item.group === 'wordpress' ? 'WP+DB' : 'WEB+DB'"></span>
                                </div>
                            </template>

                            <template x-if="item.kind === 'file' && item.is_image">
                                <div class="relative mb-2 w-16 h-14 rounded-lg overflow-hidden border border-white/15 bg-black/40 flex items-center justify-center">
                                    <img :src="item.url" :alt="item.name" class="w-full h-full object-cover" loading="lazy">
                                </div>
                            </template>

                            <template x-if="item.kind === 'file' && !item.is_image">
                                <div class="relative mb-2">
                                    <svg class="w-14 h-14 drop-shadow" viewBox="0 0 64 64" fill="none">
                                        <path d="M14 6H40L52 18V56C52 57.657 50.657 59 49 59H15C13.343 59 12 57.657 12 56V9C12 7.343 13.343 6 15 6H14Z" fill="#f1f5f9"/>
                                        <path d="M40 6L52 18H43C41.343 18 40 16.657 40 15V6Z" fill="#cbd5e1"/>
                                        <rect x="18" y="25" width="24" height="2.5" rx="1.2" fill="#cbd5e1"/>
                                        <rect x="18" y="31" width="28" height="2.5" rx="1.2" fill="#cbd5e1"/>
                                        <rect x="18" y="37" width="18" height="2.5" rx="1.2" fill="#cbd5e1"/>
                                    </svg>
                                    <span class="absolute bottom-1.5 left-1/2 -translate-x-1/2 px-1.5 py-0.5 rounded text-[8.5px] font-black uppercase text-white shadow"
                                          :style="'background:' + extBadgeColor(item.ext)" x-text="item.ext"></span>
                                </div>
                            </template>

                            <div class="mac-icon-label text-[12.5px] font-medium text-slate-100 leading-tight break-all line-clamp-2 max-w-full" x-text="item.name"></div>
                            <div class="text-[10.5px] text-slate-400 mt-0.5 truncate max-w-full" x-text="item.subtitle"></div>
                        </div>
                    </template>
                </div>

                <div x-show="currentItems().length === 0" class="py-16 text-center space-y-2">
                    <div class="text-sm text-slate-400">Empty folder.</div>
                    <div class="text-xs text-slate-500">Right-click anywhere or use <strong>+ New Folder</strong>, <strong>+ New File</strong>, or drag files here to upload.</div>
                </div>
            </div>

            <!-- MODE 2: macOS FINDER LIST VIEW -->
            <div x-show="viewMode === 'list' && !editorOpen" x-cloak class="flex-1 min-h-0 flex flex-col overflow-hidden">
                <div class="shrink-0 grid px-4 py-1.5 text-[11px] font-semibold text-slate-400 border-b border-white/10 bg-[#23252b]"
                     style="grid-template-columns: 1fr 140px 90px 105px;">
                    <span>Name</span><span>Kind</span><span>Size</span><span class="text-right">Date Modified</span>
                </div>
                <div class="flex-1 min-h-0 overflow-y-auto mac-scroll p-2 space-y-0.5">
                    <template x-for="item in currentItems()" :key="'list-' + item.key">
                        <div @click.stop="selectItem(item)"
                             @dblclick.stop="openItem(item)"
                             @contextmenu.stop="openCtx($event, item)"
                             :class="[selectedItem && selectedItem.key === item.key ? 'is-selected' : '', isCutItem(item) ? 'is-cut' : '']"
                             class="mac-list-row" style="grid-template-columns: 1fr 140px 90px 105px;">
                            <div class="flex items-center gap-2.5 min-w-0 pr-3">
                                <template x-if="item.kind !== 'file'">
                                    <svg class="w-4 h-4 text-[#58b4ff] shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M10 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-8l-2-2z"/></svg>
                                </template>
                                <template x-if="item.kind === 'file'">
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase text-white shrink-0" :style="'background:' + extBadgeColor(item.ext)" x-text="item.ext"></span>
                                </template>
                                <span class="truncate font-medium" x-text="item.name"></span>
                            </div>
                            <span class="text-slate-400 truncate text-[11.5px]" :class="selectedItem && selectedItem.key === item.key ? '!text-white/90' : ''" x-text="item.kindLabel"></span>
                            <span class="text-slate-400 font-mono text-[11.5px]" :class="selectedItem && selectedItem.key === item.key ? '!text-white/90' : ''" x-text="item.sizeLabel"></span>
                            <span class="text-slate-400 text-right font-mono text-[11.5px]" :class="selectedItem && selectedItem.key === item.key ? '!text-white/90' : ''" x-text="item.modified"></span>
                        </div>
                    </template>
                </div>
            </div>

            <!-- MODE 3: macOS FINDER MILLER COLUMNS VIEW -->
            <div x-show="viewMode === 'columns' && !editorOpen" x-cloak class="flex-1 min-h-0 grid grid-cols-3 divide-x divide-black/40 overflow-hidden">
                <div class="overflow-y-auto mac-scroll p-2 space-y-1">
                    <div class="px-2 py-1 text-[10px] font-bold uppercase text-slate-400">Folders</div>
                    <button type="button" @click="colGroup = 'framework'; colSlug = (sitesByGroup('framework')[0]?.slug || ''); cwd = ['framework']" :class="colGroup === 'framework' ? 'is-selected' : ''" class="mac-col-item">
                        <span class="flex items-center gap-2"><svg class="w-4 h-4 text-[#58b4ff]" viewBox="0 0 24 24" fill="currentColor"><path d="M10 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-8l-2-2z"/></svg><span>framework</span></span>
                        <span class="opacity-60">›</span>
                    </button>
                    <button type="button" @click="colGroup = 'wordpress'; colSlug = (sitesByGroup('wordpress')[0]?.slug || ''); cwd = ['wordpress']" :class="colGroup === 'wordpress' ? 'is-selected' : ''" class="mac-col-item">
                        <span class="flex items-center gap-2"><svg class="w-4 h-4 text-[#60a5fa]" viewBox="0 0 24 24" fill="currentColor"><path d="M10 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-8l-2-2z"/></svg><span>wordpress</span></span>
                        <span class="opacity-60">›</span>
                    </button>
                </div>

                <div class="overflow-y-auto mac-scroll p-2 space-y-1">
                    <div class="px-2 py-1 text-[10px] font-bold uppercase text-slate-400" x-text="'/' + colGroup"></div>
                    <template x-for="s in sitesByGroup(colGroup)" :key="'col-' + s.slug">
                        <button type="button" @click="colSlug = s.slug; activeSlug = s.slug; cwd = [colGroup, s.slug]; selectedItem = makeSiteItem(s)"
                                @contextmenu.stop="openCtx($event, makeSiteItem(s))"
                                :class="colSlug === s.slug ? 'is-selected' : ''" class="mac-col-item">
                            <span class="flex items-center gap-2 min-w-0">
                                <svg class="w-4 h-4 text-[#58b4ff] shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M10 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-8l-2-2z"/></svg>
                                <span class="truncate" x-text="s.slug"></span>
                            </span>
                            <span class="opacity-60">›</span>
                        </button>
                    </template>
                </div>

                <div class="overflow-y-auto mac-scroll p-2 space-y-0.5">
                    <div class="px-2 py-1 text-[10px] font-bold uppercase text-slate-400 flex items-center justify-between">
                        <span x-text="colSlug ? ('/' + colSlug) : 'Files'"></span>
                        <button x-show="colSlug" type="button" @click="cwd = [colGroup, colSlug]; openNewFileModal()" class="text-sky-400 hover:underline bg-transparent border-0 cursor-pointer text-[10px] font-bold">+ File</button>
                    </div>
                    <template x-for="f in (findSite(colSlug)?.files || [])" :key="'colf-' + f.path">
                        <button type="button" @click="openFile(colSlug, f.path)"
                                class="mac-col-item">
                            <span class="flex items-center gap-2 min-w-0">
                                <span class="px-1 py-0.5 rounded text-[8.5px] font-black uppercase text-white shrink-0" :style="'background:' + extBadgeColor(f.ext)" x-text="f.ext"></span>
                                <span class="truncate font-mono text-[11.5px]" x-text="f.path"></span>
                            </span>
                            <span class="text-[10px] opacity-60 font-mono shrink-0" x-text="f.size_human"></span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- MODE 4: EDITABLE WEBSITES TABLE -->
            <div x-show="viewMode === 'table' && !editorOpen" x-cloak class="flex-1 min-h-0 flex flex-col overflow-hidden">
                <div class="shrink-0 px-4 py-2.5 border-b border-white/10 bg-[#23252b] flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div class="font-semibold text-slate-200">Editable Websites Table <span class="text-slate-400 font-normal">· Edit Brand, Domain, Class or Ecwid ID inline</span></div>
                    <div class="flex items-center gap-1.5">
                        <button type="button" @click="tagFilter = 'all'; cwd = []" :class="tagFilter === 'all' && cwd.length === 0 ? 'bg-[#0a84ff] text-white' : 'bg-white/10 text-slate-300'" class="px-2.5 py-1 rounded-md text-[11px] font-semibold border-0 cursor-pointer">All (<span x-text="sites.length"></span>)</button>
                        <button type="button" @click="tagFilter = 'framework'; cwd = []" :class="tagFilter === 'framework' ? 'bg-emerald-600 text-white' : 'bg-white/10 text-slate-300'" class="px-2.5 py-1 rounded-md text-[11px] font-semibold border-0 cursor-pointer">/framework (<span x-text="sitesByGroup('framework').length"></span>)</button>
                        <button type="button" @click="tagFilter = 'wordpress'; cwd = []" :class="tagFilter === 'wordpress' ? 'bg-sky-600 text-white' : 'bg-white/10 text-slate-300'" class="px-2.5 py-1 rounded-md text-[11px] font-semibold border-0 cursor-pointer">/wordpress (<span x-text="sitesByGroup('wordpress').length"></span>)</button>
                    </div>
                </div>

                <div class="flex-1 min-h-0 overflow-auto mac-scroll">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead class="sticky top-0 z-10 bg-[#25272e] text-[10.5px] uppercase text-slate-400 border-b border-white/10">
                            <tr>
                                <th class="px-3 py-2.5">Folder</th><th class="px-2 py-2.5">Brand Name</th><th class="px-2 py-2.5">Domain</th><th class="px-2 py-2.5">Class</th><th class="px-2 py-2.5">Ecwid ID</th><th class="px-3 py-2.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            <template x-for="site in filteredSites()" :key="'tbl-' + site.slug">
                                <tr class="hover:bg-white/[0.04]">
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <button type="button" @click="navigate([site.folder_group || 'framework', site.slug])" class="inline-flex items-center gap-1.5 text-left bg-transparent border-0 cursor-pointer group">
                                            <svg class="w-4 h-4 text-[#58b4ff] shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M10 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-8l-2-2z"/></svg>
                                            <span class="font-mono font-bold text-slate-100 group-hover:text-sky-400 max-w-[140px] truncate" x-text="'/' + (site.folder_group || 'framework') + '/' + site.slug"></span>
                                        </button>
                                    </td>
                                    <td class="px-2 py-2"><input type="text" x-model="site.brand_name" class="mac-input w-full min-w-[120px] max-w-[175px]"></td>
                                    <td class="px-2 py-2"><input type="text" x-model="site.domain" class="mac-input w-full min-w-[115px] max-w-[165px] font-mono text-sky-300"></td>
                                    <td class="px-2 py-2">
                                        <select x-model="site.website_class" class="mac-input w-[84px]">
                                            <option value="Class 1">Class 1</option><option value="Class 2">Class 2</option><option value="Class 3">Class 3</option><option value="Class 4">Class 4</option><option value="Class 5">Class 5</option>
                                        </select>
                                    </td>
                                    <td class="px-2 py-2"><input type="text" x-model="site.ecwid_store_id" class="mac-input w-[84px] font-mono"></td>
                                    <td class="px-3 py-2 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1">
                                            <button type="button" @click="saveTableRow(site)" :disabled="savingRowSlug === site.slug" style="background:#10b981;color:#fff;border:0;" class="px-2.5 py-1 rounded-md text-[11px] font-bold cursor-pointer"><span x-text="savingRowSlug === site.slug ? '...' : 'Save'"></span></button>
                                            <button type="button" @click="duplicateItem(makeSiteItem(site))" class="px-2 py-1 rounded-md text-[11px] font-semibold bg-white/10 text-slate-200 hover:bg-white/15 border-0 cursor-pointer" title="Duplicate site">⎘</button>
                                            <button type="button" @click="openDeleteModal(makeSiteItem(site))" class="px-2 py-1 rounded-md text-[11px] font-semibold bg-rose-500/20 text-rose-300 hover:bg-rose-500/35 border-0 cursor-pointer" title="Delete site">🗑</button>
                                            <a :href="site.preview_url" target="_blank" rel="noopener" class="px-2 py-1 rounded-md text-[11px] font-semibold bg-sky-500/20 text-sky-300 hover:bg-sky-500/30" style="text-decoration:none;">🌐</a>
                                            <a :href="site.download_url" class="px-2 py-1 rounded-md text-[11px] font-semibold bg-purple-500/25 text-purple-200 hover:bg-purple-500/35" style="text-decoration:none;">⬇ .zip</a>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- INLINE CODE & SQL EDITOR -->
            <div x-show="editorOpen" x-cloak class="flex-1 min-h-0 flex flex-col overflow-hidden bg-[#17181d]">
                <div class="shrink-0 px-3.5 py-2 border-b border-white/10 bg-[#23252b] flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <button type="button" @click="editorOpen = false" class="px-2.5 py-1 rounded-md text-xs font-semibold bg-white/10 text-slate-200 hover:bg-white/15 border-0 cursor-pointer">← Folder</button>
                        <span class="font-mono text-xs text-sky-300 truncate" x-text="activeSlug + ' / ' + activeFilePath"></span>
                        <span class="text-[11px] text-slate-400 font-mono" x-text="'(' + lineCount() + ' lines)'"></span>
                        <span x-show="dirty()" class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300">Unsaved · ⌘S</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button type="button" @click="copyCode()" class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-white/10 text-slate-200 hover:bg-white/15 border-0 cursor-pointer">Copy Code</button>
                        <button type="button" @click="downloadSingleFile()" class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-white/10 text-slate-200 hover:bg-white/15 border-0 cursor-pointer">⬇ File</button>
                        <button type="button" @click="saveActiveFile()" :disabled="savingFile || !dirty()"
                                :style="dirty() ? 'background:#0a84ff;color:#fff;' : 'background:rgba(255,255,255,0.08);color:#64748b;'"
                                class="px-3 py-1 rounded-md text-[11px] font-bold border-0 cursor-pointer">
                            <span x-text="savingFile ? 'Saving...' : 'Save & Rebuild ZIP (⌘S)'"></span>
                        </button>
                    </div>
                </div>
                <textarea x-model="codeContent"
                          spellcheck="false"
                          :disabled="loadingFile"
                          class="flex-1 w-full bg-[#17181d] text-slate-100 font-mono text-[12.5px] leading-relaxed p-4 border-0 focus:outline-none resize-none mac-scroll"></textarea>
            </div>
        </main>

        <!-- RIGHT: macOS QUICK LOOK & FILE ACTIONS INSPECTOR -->
        <aside x-show="showInspector && !editorOpen" x-cloak
               class="mac-inspector hidden xl:flex w-[280px] shrink-0 flex-col overflow-y-auto mac-scroll p-4">

            <!-- Nothing selected -->
            <template x-if="!selectedItem">
                <div class="flex flex-col items-center text-center pt-5">
                    <svg class="w-20 h-16 mb-3 drop-shadow-lg" viewBox="0 0 80 64" fill="none">
                        <path d="M4 12C4 8.686 6.686 6 10 6H28.5C30.8 6 32.9 7.1 34.2 9L36.8 12.6C37.6 13.7 38.9 14.4 40.3 14.4H70C73.314 14.4 76 17.086 76 20.4V52C76 55.314 73.314 58 70 58H10C6.686 58 4 55.314 4 52V12Z" fill="#38bdf8"/>
                        <rect x="4" y="18" width="72" height="40" rx="6" fill="#46aef7"/>
                    </svg>
                    <div class="text-sm font-bold text-white" x-text="currentTitle()"></div>
                    <div class="text-[11.5px] text-slate-400 mt-0.5" x-text="currentItems().length + ' items'"></div>
                    <div class="w-full mt-4 pt-4 border-t border-white/10 text-left space-y-2 text-[11.5px]">
                        <div class="flex justify-between"><span class="text-slate-400">Framework Sites</span><span class="font-mono text-white" x-text="sitesByGroup('framework').length"></span></div>
                        <div class="flex justify-between"><span class="text-slate-400">WordPress Sites</span><span class="font-mono text-white" x-text="sitesByGroup('wordpress').length"></span></div>
                        <div class="flex justify-between"><span class="text-slate-400">Shortcuts</span><span class="font-mono text-sky-300">⌘C ⌘X ⌘V ⌘D F2</span></div>
                    </div>
                    <div class="w-full mt-4 space-y-2">
                        <button type="button" @click="openMkdirModal()" class="w-full py-1.5 rounded-lg text-xs font-semibold bg-white/10 text-white hover:bg-white/15 border-0 cursor-pointer">📁+ New Folder Here</button>
                        <a :href="currentZipUrl()" style="background:#0a84ff;color:#fff;text-decoration:none;" class="block w-full py-2 rounded-lg text-xs font-semibold text-center">⬇ Download <span x-text="currentZipLabel()"></span></a>
                        <div class="text-[10.5px] text-slate-400">Right-click any item or space for full OS menu</div>
                    </div>
                </div>
            </template>

            <!-- Group Folder Selected -->
            <template x-if="selectedItem && selectedItem.kind === 'group'">
                <div class="flex flex-col items-center text-center pt-4">
                    <svg class="w-20 h-16 mb-3 drop-shadow-lg" viewBox="0 0 80 64" fill="none">
                        <path d="M4 12C4 8.686 6.686 6 10 6H28.5C30.8 6 32.9 7.1 34.2 9L36.8 12.6C37.6 13.7 38.9 14.4 40.3 14.4H70C73.314 14.4 76 17.086 76 20.4V52C76 55.314 73.314 58 70 58H10C6.686 58 4 55.314 4 52V12Z" fill="#38bdf8"/>
                        <rect x="4" y="18" width="72" height="40" rx="6" fill="#46aef7"/>
                    </svg>
                    <div class="text-sm font-bold text-white" x-text="'/' + selectedItem.name"></div>
                    <div class="text-[11.5px] text-slate-400" x-text="selectedItem.kindLabel + ' · ' + selectedItem.sizeLabel"></div>
                    <div class="w-full mt-5 space-y-2">
                        <button type="button" @click="openItem(selectedItem)" class="w-full py-2 rounded-lg text-xs font-semibold bg-white/10 text-white hover:bg-white/15 border-0 cursor-pointer">Open Folder →</button>
                        <a :href="'/n8n/file-manager/download/' + selectedItem.group" style="background:#0a84ff;color:#fff;text-decoration:none;" class="block w-full py-2 rounded-lg text-xs font-semibold text-center">⬇ Download /<span x-text="selectedItem.name"></span>.zip</a>
                    </div>
                </div>
            </template>

            <!-- Website Folder Selected -->
            <template x-if="selectedItem && selectedItem.kind === 'site' && selectedItem.site">
                <div class="space-y-4">
                    <div class="flex flex-col items-center text-center pt-1">
                        <svg class="w-16 h-14 mb-2 drop-shadow-lg" viewBox="0 0 80 64" fill="none">
                            <path d="M4 12C4 8.686 6.686 6 10 6H28.5C30.8 6 32.9 7.1 34.2 9L36.8 12.6C37.6 13.7 38.9 14.4 40.3 14.4H70C73.314 14.4 76 17.086 76 20.4V52C76 55.314 73.314 58 70 58H10C6.686 58 4 55.314 4 52V12Z" fill="#38bdf8"/>
                            <rect x="4" y="18" width="72" height="40" rx="6" fill="#3b82f6"/>
                        </svg>
                        <div class="text-sm font-bold text-white" x-text="selectedItem.site.slug"></div>
                        <div class="text-[11px] text-slate-400" x-text="selectedItem.kindLabel + ' · ' + selectedItem.sizeLabel"></div>
                    </div>

                    <div class="grid grid-cols-2 gap-1.5">
                        <button type="button" @click="openItem(selectedItem)" class="py-1.5 rounded-md text-[11px] font-semibold bg-white/10 text-white hover:bg-white/15 border-0 cursor-pointer">Open Folder</button>
                        <a :href="selectedItem.site.preview_url" target="_blank" rel="noopener" class="py-1.5 rounded-md text-[11px] font-semibold bg-emerald-600 text-white text-center hover:bg-emerald-500" style="text-decoration:none;">🌐 Preview ↗</a>
                        <button type="button" @click="openRenameModal(selectedItem)" class="py-1.5 rounded-md text-[11px] font-semibold bg-white/10 text-slate-200 hover:bg-white/15 border-0 cursor-pointer">Aa Rename</button>
                        <button type="button" @click="duplicateItem(selectedItem)" class="py-1.5 rounded-md text-[11px] font-semibold bg-white/10 text-slate-200 hover:bg-white/15 border-0 cursor-pointer">⎘ Duplicate</button>
                        <button type="button" @click="copySelected('copy')" class="py-1.5 rounded-md text-[11px] font-semibold bg-white/10 text-slate-200 hover:bg-white/15 border-0 cursor-pointer">⧉ Copy</button>
                        <button type="button" @click="openDeleteModal(selectedItem)" class="py-1.5 rounded-md text-[11px] font-semibold bg-rose-500/20 text-rose-300 hover:bg-rose-500/35 border-0 cursor-pointer">🗑 Delete</button>
                        <a :href="selectedItem.site.download_url" style="background:#0a84ff;color:#fff;text-decoration:none;" class="col-span-2 py-1.5 rounded-md text-[11px] font-semibold text-center">⬇ Download Code+DB (.zip)</a>
                    </div>

                    <!-- Editable Metadata -->
                    <div class="pt-3 border-t border-white/10 space-y-2.5 text-xs">
                        <div class="text-[10.5px] font-bold uppercase tracking-wide text-slate-400">Website Info (Editable)</div>
                        <div>
                            <label class="block text-[10.5px] text-slate-400 mb-1">Brand Name</label>
                            <input type="text" x-model="selectedItem.site.brand_name" class="mac-input w-full">
                        </div>
                        <div>
                            <label class="block text-[10.5px] text-slate-400 mb-1">Custom Domain</label>
                            <input type="text" x-model="selectedItem.site.domain" class="mac-input w-full font-mono text-sky-300">
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[10.5px] text-slate-400 mb-1">Class</label>
                                <select x-model="selectedItem.site.website_class" class="mac-input w-full">
                                    <option value="Class 1">Class 1</option><option value="Class 2">Class 2</option><option value="Class 3">Class 3</option><option value="Class 4">Class 4</option><option value="Class 5">Class 5</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10.5px] text-slate-400 mb-1">Ecwid ID</label>
                                <input type="text" x-model="selectedItem.site.ecwid_store_id" class="mac-input w-full font-mono">
                            </div>
                        </div>
                        <button type="button" @click="saveTableRow(selectedItem.site)" :disabled="savingRowSlug === selectedItem.site.slug"
                                style="background:#10b981;color:#fff;border:0;" class="w-full py-2 rounded-lg text-xs font-bold cursor-pointer">
                            <span x-text="savingRowSlug === selectedItem.site.slug ? 'Saving...' : 'Save Changes & Rebuild ZIP'"></span>
                        </button>
                    </div>
                </div>
            </template>

            <!-- Subfolder or File Selected -->
            <template x-if="selectedItem && (selectedItem.kind === 'subdir' || selectedItem.kind === 'file')">
                <div class="flex flex-col items-center text-center pt-3 space-y-3">
                    <template x-if="selectedItem.kind === 'file' && selectedItem.is_image">
                        <div class="w-full h-36 rounded-xl overflow-hidden border border-white/15 bg-black/40">
                            <img :src="selectedItem.url" :alt="selectedItem.name" class="w-full h-full object-contain">
                        </div>
                    </template>
                    <template x-if="!(selectedItem.kind === 'file' && selectedItem.is_image)">
                        <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center text-lg font-black uppercase text-white"
                             :style="selectedItem.kind === 'file' ? ('background:' + extBadgeColor(selectedItem.ext)) : 'background:#38bdf8'"
                             x-text="selectedItem.kind === 'file' ? selectedItem.ext : 'DIR'"></div>
                    </template>
                    <div>
                        <div class="text-sm font-bold text-white break-all" x-text="selectedItem.name"></div>
                        <div class="text-[11px] text-slate-400 mt-0.5" x-text="selectedItem.kindLabel + ' · ' + selectedItem.sizeLabel"></div>
                    </div>
                    <div class="w-full grid grid-cols-2 gap-1.5">
                        <button type="button" @click="openItem(selectedItem)" style="background:#0a84ff;color:#fff;border:0;" class="col-span-2 py-2 rounded-lg text-xs font-semibold cursor-pointer">
                            <span x-text="selectedItem.kind === 'file' ? (selectedItem.is_image ? '👁 Quick Look Image' : '✎ Open in Code Editor') : 'Open Folder →'"></span>
                        </button>
                        <button type="button" @click="openRenameModal(selectedItem)" class="py-1.5 rounded-md text-[11px] font-semibold bg-white/10 text-slate-200 hover:bg-white/15 border-0 cursor-pointer">Aa Rename</button>
                        <button type="button" @click="duplicateItem(selectedItem)" class="py-1.5 rounded-md text-[11px] font-semibold bg-white/10 text-slate-200 hover:bg-white/15 border-0 cursor-pointer">⎘ Duplicate</button>
                        <button type="button" @click="copySelected('copy')" class="py-1.5 rounded-md text-[11px] font-semibold bg-white/10 text-slate-200 hover:bg-white/15 border-0 cursor-pointer">⧉ Copy</button>
                        <button type="button" @click="copySelected('cut')" class="py-1.5 rounded-md text-[11px] font-semibold bg-white/10 text-slate-200 hover:bg-white/15 border-0 cursor-pointer">✂ Cut</button>
                        <button type="button" @click="openDeleteModal(selectedItem)" class="col-span-2 py-1.5 rounded-md text-[11px] font-semibold bg-rose-500/20 text-rose-300 hover:bg-rose-500/35 border-0 cursor-pointer">🗑 Delete</button>
                    </div>
                </div>
            </template>
        </aside>
    </div>

    <!-- 3. AUTHENTIC macOS FINDER PATH BAR & STATUS BAR -->
    <div class="mac-statusbar shrink-0 px-3.5 py-1.5 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-400">
        <div class="flex items-center gap-1.5 flex-wrap min-w-0">
            <button type="button" @click="tagFilter = 'all'; navigate([])" class="inline-flex items-center gap-1 text-slate-300 hover:text-white bg-transparent border-0 cursor-pointer p-0">
                <span>💻</span><span class="font-medium">All Websites</span>
            </button>
            <template x-for="(seg, sIdx) in cwd" :key="'bc-' + sIdx">
                <span class="inline-flex items-center gap-1.5">
                    <span class="text-slate-500">›</span>
                    <button type="button" @click="navigate(cwd.slice(0, sIdx + 1))" class="inline-flex items-center gap-1 text-slate-300 hover:text-white bg-transparent border-0 cursor-pointer p-0">
                        <span class="text-[#58b4ff]">📁</span><span class="font-medium" x-text="seg"></span>
                    </button>
                </span>
            </template>
            <template x-if="editorOpen && activeFilePath">
                <span class="inline-flex items-center gap-1.5">
                    <span class="text-slate-500">›</span><span class="text-sky-300 font-mono" x-text="activeFilePath"></span>
                </span>
            </template>
        </div>

        <div class="font-mono text-[10.5px] text-slate-400 shrink-0">
            <span x-text="viewMode === 'table' ? (filteredSites().length + ' websites') : (currentItems().length + ' items')"></span>
            <span class="mx-1.5">·</span>
            <span>Right-click for menu · ⌘C / ⌘X / ⌘V / ⌘D / F2</span>
        </div>
    </div>

    <!-- ====================================================================== -->
    <!-- REAL macOS RIGHT-CLICK CONTEXT MENU                                    -->
    <!-- ====================================================================== -->
    <div x-show="ctx.open" x-cloak @click.stop
         :style="'left:' + ctx.x + 'px; top:' + ctx.y + 'px;'"
         class="mac-ctx-menu">
        <template x-if="ctx.item">
            <div>
                <button type="button" @click="openItem(ctx.item)" class="mac-ctx-item">
                    <span x-text="ctx.item.kind === 'file' ? '✎ Open / Edit' : '📂 Open Folder'"></span>
                    <span class="text-[10px] opacity-60">↵</span>
                </button>
                <template x-if="ctx.item.kind === 'file'">
                    <button type="button" @click="openQuickLook(ctx.item)" class="mac-ctx-item">
                        <span>👁 Quick Look</span><span class="text-[10px] opacity-60">Space</span>
                    </button>
                </template>
                <div class="mac-ctx-sep"></div>
                <template x-if="['site','subdir','file'].includes(ctx.item.kind)">
                    <div>
                        <button type="button" @click="openRenameModal(ctx.item)" class="mac-ctx-item">
                            <span>Aa Rename</span><span class="text-[10px] opacity-60">F2</span>
                        </button>
                        <button type="button" @click="duplicateItem(ctx.item)" class="mac-ctx-item">
                            <span>⎘ Duplicate</span><span class="text-[10px] opacity-60">⌘D</span>
                        </button>
                        <button type="button" @click="copySelected('copy', ctx.item)" class="mac-ctx-item">
                            <span>⧉ Copy</span><span class="text-[10px] opacity-60">⌘C</span>
                        </button>
                        <button type="button" @click="copySelected('cut', ctx.item)" class="mac-ctx-item">
                            <span>✂ Cut</span><span class="text-[10px] opacity-60">⌘X</span>
                        </button>
                    </div>
                </template>
                <template x-if="clipboard && ['group','site','subdir'].includes(ctx.item.kind)">
                    <button type="button" @click="pasteHere(ctx.item)" class="mac-ctx-item">
                        <span x-text="'📋 Paste into ' + ctx.item.name"></span><span class="text-[10px] opacity-60">⌘V</span>
                    </button>
                </template>
                <template x-if="ctx.item.kind === 'site'">
                    <div>
                        <div class="mac-ctx-sep"></div>
                        <a :href="ctx.item.site.preview_url" target="_blank" rel="noopener" class="mac-ctx-item" style="text-decoration:none;">
                            <span>🌐 Live Preview</span><span class="text-[10px] opacity-60">↗</span>
                        </a>
                        <a :href="ctx.item.site.download_url" class="mac-ctx-item" style="text-decoration:none;">
                            <span>⬇ Download .zip</span>
                        </a>
                    </div>
                </template>
                <template x-if="['site','subdir','file'].includes(ctx.item.kind)">
                    <div>
                        <div class="mac-ctx-sep"></div>
                        <button type="button" @click="openDeleteModal(ctx.item)" class="mac-ctx-item is-danger">
                            <span>🗑 Move to Trash / Delete</span><span class="text-[10px] opacity-70">⌘⌫</span>
                        </button>
                    </div>
                </template>
            </div>
        </template>

        <!-- Empty Canvas Context Menu -->
        <template x-if="!ctx.item">
            <div>
                <button type="button" @click="openMkdirModal()" class="mac-ctx-item"><span>📁+ New Folder</span></button>
                <button type="button" @click="openNewFileModal()" :disabled="cwd.length < 2" class="mac-ctx-item"><span>📄+ New File</span></button>
                <button type="button" @click="triggerUpload()" :disabled="cwd.length < 2" class="mac-ctx-item"><span>↑ Upload Files...</span></button>
                <div class="mac-ctx-sep"></div>
                <button type="button" @click="pasteHere()" :disabled="!canPasteHere()" class="mac-ctx-item">
                    <span>📋 Paste Item Here</span><span class="text-[10px] opacity-60">⌘V</span>
                </button>
                <button type="button" @click="closeCtx(); refreshTree()" class="mac-ctx-item"><span>↻ Refresh Folder</span></button>
            </div>
        </template>
    </div>

    <!-- ====================================================================== -->
    <!-- CLEAN macOS DIALOG MODALS (New Folder / New File / Rename / Delete / Quick Look) -->
    <!-- ====================================================================== -->
    <div x-show="modal" x-cloak @click.self="modal = null"
         class="fixed inset-0 z-[130] bg-black/65 backdrop-blur-xs flex items-center justify-center p-4">

        <!-- New Folder Modal -->
        <div x-show="modal === 'mkdir'" class="w-full max-w-md rounded-2xl border border-white/15 bg-[#262831] p-5 shadow-2xl space-y-4">
            <div class="flex items-center gap-2.5">
                <span class="text-xl">📁</span>
                <div>
                    <div class="text-sm font-extrabold text-white" x-text="cwd.length >= 2 ? 'New Subfolder' : 'New Website Folder'"></div>
                    <div class="text-[11px] text-slate-400 font-mono" x-text="'Location: /' + (cwd.length ? cwd.join('/') : currentGroup())"></div>
                </div>
            </div>
            <input type="text" x-ref="modalInput" x-model="modalValue" @keydown.enter="submitMkdir()"
                   :placeholder="cwd.length >= 2 ? 'e.g. components or assets' : 'e.g. web8 or typhon-promo'"
                   class="mac-input w-full py-2 text-sm font-mono">
            <div class="flex justify-end gap-2">
                <button type="button" @click="modal = null" class="mac-act-btn">Cancel</button>
                <button type="button" @click="submitMkdir()" :disabled="busyOp" style="background:#0a84ff;color:#fff;border:0;" class="px-4 py-1.5 rounded-lg text-xs font-bold cursor-pointer">Create Folder</button>
            </div>
        </div>

        <!-- New File Modal -->
        <div x-show="modal === 'newfile'" class="w-full max-w-md rounded-2xl border border-white/15 bg-[#262831] p-5 shadow-2xl space-y-4">
            <div class="flex items-center gap-2.5">
                <span class="text-xl">📄</span>
                <div>
                    <div class="text-sm font-extrabold text-white">Create New File</div>
                    <div class="text-[11px] text-slate-400">Auto-fills starter boilerplate for .html, .css, .js, .php, .sql, .json</div>
                </div>
            </div>
            <input type="text" x-ref="modalInput" x-model="modalValue" @keydown.enter="submitNewFile()"
                   placeholder="e.g. about.html, styles/custom.css, database/seed.sql"
                   class="mac-input w-full py-2 text-sm font-mono">
            <div class="flex justify-end gap-2">
                <button type="button" @click="modal = null" class="mac-act-btn">Cancel</button>
                <button type="button" @click="submitNewFile()" :disabled="busyOp" style="background:#0a84ff;color:#fff;border:0;" class="px-4 py-1.5 rounded-lg text-xs font-bold cursor-pointer">Create &amp; Edit</button>
            </div>
        </div>

        <!-- Rename Modal -->
        <div x-show="modal === 'rename'" class="w-full max-w-md rounded-2xl border border-white/15 bg-[#262831] p-5 shadow-2xl space-y-4">
            <div class="flex items-center gap-2.5">
                <span class="text-xl">✏️</span>
                <div>
                    <div class="text-sm font-extrabold text-white">Rename <span class="text-sky-300" x-text="modalTarget?.name"></span></div>
                    <div class="text-[11px] text-slate-400">Automatically updates manifest &amp; ZIP bundle</div>
                </div>
            </div>
            <input type="text" x-ref="modalInput" x-model="modalValue" @keydown.enter="submitRename()"
                   class="mac-input w-full py-2 text-sm font-mono">
            <div class="flex justify-end gap-2">
                <button type="button" @click="modal = null" class="mac-act-btn">Cancel</button>
                <button type="button" @click="submitRename()" :disabled="busyOp" style="background:#0a84ff;color:#fff;border:0;" class="px-4 py-1.5 rounded-lg text-xs font-bold cursor-pointer">Rename</button>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div x-show="modal === 'delete'" class="w-full max-w-md rounded-2xl border border-rose-500/40 bg-[#262831] p-5 shadow-2xl space-y-4">
            <div class="flex items-start gap-3">
                <span class="text-2xl">🗑️</span>
                <div>
                    <div class="text-sm font-extrabold text-white">Delete "<span class="text-rose-300" x-text="modalTarget?.name"></span>"?</div>
                    <div class="text-xs text-slate-300 mt-1 leading-relaxed"
                         x-text="modalTarget?.kind === 'site' ? 'This permanently deletes this entire website folder and its files from generated-websites.' : 'This permanently removes this item and updates the website ZIP archive.'"></div>
                </div>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" @click="modal = null" class="mac-act-btn">Cancel</button>
                <button type="button" @click="confirmDelete()" :disabled="busyOp" style="background:#e11d48;color:#fff;border:0;" class="px-4 py-1.5 rounded-lg text-xs font-bold cursor-pointer">Delete Permanently</button>
            </div>
        </div>

        <!-- Quick Look Preview Modal -->
        <div x-show="modal === 'quicklook'" class="w-full max-w-3xl max-h-[82vh] flex flex-col rounded-2xl border border-white/15 bg-[#1e2028] shadow-2xl overflow-hidden">
            <div class="shrink-0 px-4 py-3 border-b border-white/10 bg-[#272933] flex items-center justify-between gap-2">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="text-sm">👁</span>
                    <span class="text-xs font-bold text-white truncate font-mono" x-text="modalTarget?.path || modalTarget?.name"></span>
                </div>
                <div class="flex items-center gap-2">
                    <button x-show="modalTarget && !modalTarget.is_image" type="button" @click="const t = modalTarget; modal = null; openFile(t.siteSlug, t.path)"
                            style="background:#0a84ff;color:#fff;border:0;" class="px-3 py-1 rounded-md text-xs font-bold cursor-pointer">Edit Code</button>
                    <button type="button" @click="modal = null" class="mac-act-btn">✕ Close</button>
                </div>
            </div>
            <div class="flex-1 min-h-0 overflow-auto mac-scroll p-4">
                <template x-if="modalTarget && modalTarget.is_image">
                    <div class="flex justify-center">
                        <img :src="modalTarget.url" :alt="modalTarget.name" class="max-h-[65vh] rounded-lg border border-white/10">
                    </div>
                </template>
                <template x-if="modalTarget && !modalTarget.is_image">
                    <pre class="text-xs font-mono text-slate-200 whitespace-pre-wrap leading-relaxed" x-text="quickLookLoading ? 'Loading preview...' : quickLookContent"></pre>
                </template>
            </div>
        </div>
    </div>
</div>
@endsection
