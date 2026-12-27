<!DOCTYPE html>
<html lang="en"
      x-data="{
          dark: localStorage.getItem('n8n-theme') === 'dark',
          sidebarOpen: false,
          collapsed: localStorage.getItem('n8n-sidebar-collapsed') === '1',
          openGroups: { workspace: true, pipelines: true, admin: true },
          toggleCollapse() {
              this.collapsed = !this.collapsed;
              localStorage.setItem('n8n-sidebar-collapsed', this.collapsed ? '1' : '0');
          }
      }"
      :class="{ 'dark': dark }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KIUQ n8n AI Automation')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' };
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; }
        [x-cloak] { display: none !important; }

        /* Fixed Viewport Sidebar Shell — outer sidebar NEVER scrolls; only inner <nav> scrolls */
        .app-sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            height: 100dvh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            z-index: 50;
        }
        .sidebar-scroll {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            overscroll-behavior: contain;
            scrollbar-width: thin;
            scrollbar-color: rgba(148, 163, 184, 0.25) transparent;
        }
        .sidebar-scroll::-webkit-scrollbar { width: 5px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.2);
            border-radius: 999px;
        }
        .sidebar-scroll:hover::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.42);
        }

        .nav-pill {
            position: relative;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 9.5px 12px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            color: #cbd5e1;
            transition: background 150ms ease, color 150ms ease, transform 150ms ease;
            white-space: nowrap;
        }
        .nav-pill:hover {
            background: rgba(255,255,255,0.08);
            color: #ffffff;
        }
        .nav-pill.active {
            background: linear-gradient(135deg, rgba(244,63,94,0.94), rgba(249,115,22,0.9));
            color: #ffffff;
            box-shadow: 0 8px 20px -4px rgba(244,63,94,0.38);
        }
        .nav-group-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 6px 10px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #64748b;
            background: transparent;
            border: 0;
            cursor: pointer;
            transition: color 150ms ease;
        }
        .nav-group-btn:hover { color: #94a3b8; }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 min-h-screen antialiased">
@php
    $permSvc = app(\App\Services\N8n\AiPermissionService::class);
    $userPerms = auth()->check() ? $permSvc->permissionsFor(auth()->user()) : [];
    $hasPerm = fn(string ...$codes) => count(array_intersect($codes, $userPerms)) > 0;
    $pendingCount = \App\Models\Ai\AiDraft::where('department', 'digital')->whereIn('status', ['ai_draft', 'escalated'])->count();
    $automationOn = \App\Models\Ai\AiSetting::isAutomationEnabled();
@endphp

<div class="min-h-screen">
    <!-- Mobile backdrop -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-sm lg:hidden"></div>

    <!-- FIXED Viewport-Locked Sidebar (Never scrolls with page; inner <nav> scrolls smoothly) -->
    <aside :class="[
               sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
               collapsed ? 'lg:w-[76px]' : 'lg:w-64'
           ]"
           class="app-sidebar w-64 bg-gradient-to-b from-slate-950 via-slate-900 to-indigo-950 border-r border-slate-800/80 transition-all duration-200 select-none">

        <!-- Pinned Top Brand Header -->
        <div class="shrink-0 px-4 py-4 border-b border-slate-800/80 flex items-center justify-between gap-2">
            <a href="{{ route('n8n.dashboard') }}" class="flex items-center gap-3 min-w-0" style="text-decoration:none;">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-rose-500 via-pink-500 to-orange-500 flex items-center justify-center text-white font-black text-sm shadow-lg shadow-rose-500/30 shrink-0">
                    n8n
                </div>
                <div x-show="!collapsed" x-cloak class="min-w-0">
                    <div class="text-sm font-extrabold text-white tracking-tight truncate">KIUQ Automation</div>
                    <div class="text-[11px] text-slate-400 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full {{ $automationOn ? 'bg-emerald-400 animate-pulse' : 'bg-slate-500' }}"></span>
                        <span>{{ $automationOn ? 'Automation Active' : 'Automation Paused' }}</span>
                    </div>
                </div>
            </a>

            <!-- Desktop Collapse / Expand Rail Button -->
            <button type="button" @click="toggleCollapse()"
                    class="hidden lg:inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 transition cursor-pointer shrink-0"
                    :title="collapsed ? 'Expand sidebar' : 'Collapse sidebar'">
                <svg class="w-4 h-4 transition-transform duration-200" :class="collapsed ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
            </button>
        </div>

        <!-- Independently Scrollable Middle Navigation Menu -->
        <nav class="sidebar-scroll px-3 py-3.5 space-y-4">
            <!-- GROUP 1: WORKSPACE -->
            <div class="space-y-1">
                <button x-show="!collapsed" type="button" @click="openGroups.workspace = !openGroups.workspace" class="nav-group-btn">
                    <span>Workspace</span>
                    <svg class="w-3 h-3 transition-transform" :class="openGroups.workspace ? '' : '-rotate-90'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                </button>

                <div x-show="collapsed || openGroups.workspace" class="space-y-1">
                    @if($hasPerm('digital.stats.view', 'admin.audit.read', 'admin.ai.configure'))
                    <a href="{{ route('n8n.dashboard') }}" title="Dashboard"
                       :class="collapsed ? 'justify-center px-0' : ''"
                       class="nav-pill {{ request()->routeIs('n8n.dashboard') ? 'active' : '' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>
                        <span x-show="!collapsed">Dashboard</span>
                    </a>
                    @endif

                    @if($hasPerm('digital.ai.view', 'digital.listing.approve', 'digital.content.approve', 'digital.stats.view', 'qc.review', 'admin.ai.configure'))
                    <a href="{{ route('n8n.digital') }}" title="Digital AI Hub"
                       :class="collapsed ? 'justify-center px-0' : ''"
                       class="nav-pill {{ request()->routeIs('n8n.digital') && !in_array(request()->query('tab'), ['websites', 'schedules'], true) ? 'active' : '' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                        <span x-show="!collapsed">Digital AI Hub</span>
                    </a>
                    @endif

                    @if($hasPerm('digital.ai.view', 'digital.listing.approve', 'digital.content.approve', 'digital.stats.view', 'qc.review', 'admin.ai.configure'))
                    <a href="{{ route('n8n.monitor') }}" title="Live Workflow Canvas & Monitor"
                       :class="collapsed ? 'justify-center px-0' : ''"
                       class="nav-pill {{ request()->routeIs('n8n.monitor') ? 'active' : '' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                        <span x-show="!collapsed">Live Monitor</span>
                        <span x-show="!collapsed" class="ml-auto px-1.5 py-0.5 text-[9px] font-extrabold rounded bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">LIVE</span>
                    </a>
                    @endif

                    @if($hasPerm('digital.ai.view', 'digital.listing.approve', 'digital.content.approve', 'qc.review', 'admin.ai.configure'))
                    <a href="{{ route('n8n.reviews') }}" title="Review Queue"
                       :class="collapsed ? 'justify-center px-0' : ''"
                       class="nav-pill {{ request()->routeIs('n8n.reviews') ? 'active' : '' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        <span x-show="!collapsed">Review Queue</span>
                        @if($pendingCount > 0)
                            <span x-show="!collapsed" class="ml-auto px-2 py-0.5 text-[10px] font-bold rounded-full bg-orange-500/20 text-orange-300 border border-orange-500/30">{{ $pendingCount }}</span>
                        @endif
                    </a>
                    @endif
                </div>
            </div>

            <!-- GROUP 2: QUICK PIPELINES -->
            @if($hasPerm('digital.ai.view', 'digital.listing.approve', 'digital.content.approve', 'digital.stats.view', 'qc.review', 'admin.ai.configure'))
            <div class="space-y-1">
                <button x-show="!collapsed" type="button" @click="openGroups.pipelines = !openGroups.pipelines" class="nav-group-btn">
                    <span>Production</span>
                    <svg class="w-3 h-3 transition-transform" :class="openGroups.pipelines ? '' : '-rotate-90'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div x-show="collapsed || openGroups.pipelines" class="space-y-1">
                    <a href="{{ route('n8n.file-manager') }}" title="File Manager (All Websites / framework / wordpress)"
                       :class="collapsed ? 'justify-center px-0' : ''"
                       class="nav-pill {{ request()->routeIs('n8n.file-manager', 'n8n.websites.manager') ? 'active' : '' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                        <span x-show="!collapsed">File Manager</span>
                    </a>
                    <a href="{{ route('n8n.digital', ['tab' => 'websites']) }}" title="Auto-Built Websites"
                       :class="collapsed ? 'justify-center px-0' : ''"
                       class="nav-pill {{ request()->routeIs('n8n.digital') && request()->query('tab') === 'websites' ? 'active' : '' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                        <span x-show="!collapsed">Websites Gallery</span>
                    </a>
                    <a href="{{ route('n8n.digital', ['tab' => 'schedules']) }}" title="19:00 ICT Schedules"
                       :class="collapsed ? 'justify-center px-0' : ''"
                       class="nav-pill {{ request()->routeIs('n8n.digital') && request()->query('tab') === 'schedules' ? 'active' : '' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span x-show="!collapsed">19:00 ICT Schedules</span>
                    </a>
                </div>
            </div>
            @endif

            <!-- GROUP 3: ADMINISTRATION -->
            <div class="space-y-1">
                <button x-show="!collapsed" type="button" @click="openGroups.admin = !openGroups.admin" class="nav-group-btn">
                    <span>Administration</span>
                    <svg class="w-3 h-3 transition-transform" :class="openGroups.admin ? '' : '-rotate-90'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                </button>

                <div x-show="collapsed || openGroups.admin" class="space-y-1">
                    @if($hasPerm('admin.ai.configure'))
                    <a href="{{ route('n8n.workflows') }}" title="Workflows & Studio"
                       :class="collapsed ? 'justify-center px-0' : ''"
                       class="nav-pill {{ request()->routeIs('n8n.workflows') ? 'active' : '' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="6" cy="6" r="3"/><circle cx="18" cy="18" r="3"/><path d="M8.59 8.59L15.42 15.42"/><circle cx="18" cy="6" r="3"/><path d="M8.59 6H15"/></svg>
                        <span x-show="!collapsed">Workflows &amp; Studio</span>
                    </a>
                    @endif

                    @if($hasPerm('admin.users.manage'))
                    <a href="{{ route('n8n.access') }}" title="Access & Roles"
                       :class="collapsed ? 'justify-center px-0' : ''"
                       class="nav-pill {{ request()->routeIs('n8n.access') ? 'active' : '' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        <span x-show="!collapsed">Access &amp; Roles</span>
                    </a>
                    @endif

                    @if($hasPerm('admin.tokens.manage', 'admin.ai.configure'))
                    <a href="{{ route('n8n.settings') }}" title="Tokens & Settings"
                       :class="collapsed ? 'justify-center px-0' : ''"
                       class="nav-pill {{ request()->routeIs('n8n.settings') ? 'active' : '' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.604.852.997 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                        <span x-show="!collapsed">Tokens &amp; Settings</span>
                    </a>
                    @endif

                    @if($hasPerm('admin.audit.read'))
                    <a href="{{ route('n8n.audit-log') }}" title="Audit Log"
                       :class="collapsed ? 'justify-center px-0' : ''"
                       class="nav-pill {{ request()->routeIs('n8n.audit-log') ? 'active' : '' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                        <span x-show="!collapsed">Audit Log</span>
                    </a>
                    @endif
                </div>
            </div>
        </nav>

        <!-- Pinned Bottom User Footer -->
        @auth
        <div class="shrink-0 p-3.5 border-t border-slate-800/80 bg-slate-950/80 backdrop-blur-sm">
            <div class="flex items-center gap-2.5" :class="collapsed ? 'justify-center' : ''">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-sm"
                     title="{{ auth()->user()->name }} ({{ auth()->user()->email }})">
                    {{ auth()->user()->initials }}
                </div>
                <div x-show="!collapsed" class="min-w-0 flex-1">
                    <div class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</div>
                    <div class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email }}</div>
                </div>
                <form x-show="!collapsed" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Sign out" class="p-2 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-slate-800/80 transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    </button>
                </form>
            </div>
        </div>
        @endauth
    </aside>

    <!-- Independently Scrollable Main Area (Offsets smoothly to match fixed sidebar width) -->
    <div :class="collapsed ? 'lg:pl-[76px]' : 'lg:pl-64'" class="min-h-screen flex flex-col min-w-0 transition-[padding] duration-200">
        <!-- Sticky Top Header -->
        <header class="sticky top-0 z-30 h-16 bg-white/85 dark:bg-slate-900/85 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800 px-4 sm:px-6 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <h1 class="text-base sm:text-lg font-extrabold tracking-tight text-slate-900 dark:text-white truncate">
                    @yield('page_title', 'n8n AI Automation')
                </h1>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ config('services.n8n.studio_url', 'http://localhost:5679') }}" target="_blank"
                   class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 transition">
                    <span>Open n8n Studio</span>
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                </a>

                <button type="button"
                        @click="dark = !dark; localStorage.setItem('n8n-theme', dark ? 'dark' : 'light')"
                        class="p-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition cursor-pointer"
                        title="Toggle dark/light mode">
                    <svg x-show="!dark" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <svg x-show="dark" x-cloak class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                </button>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 w-full @yield('main_class', 'p-4 sm:p-6 lg:p-8 max-w-[1600px] mx-auto')">
            @if(session('success'))
                <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-5 px-4 py-3 rounded-xl bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
