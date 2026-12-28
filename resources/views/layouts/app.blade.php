<!DOCTYPE html>
<html lang="en"
      x-data="{
          dark: localStorage.getItem('n8n-theme') === 'dark',
          sidebarOpen: false,
          collapsed: localStorage.getItem('n8n-sidebar-collapsed') === '1',
          openGroups: { workspace: true, pipelines: true, admin: true },
          cmdOpen: false,
          cmdQuery: '',
          cmdItems: [
              { title: 'Real-Time Dashboard', sub: 'Overview, KPIs & 24h Shift Control', url: '{{ route('n8n.dashboard') }}', icon: '📊', group: 'Pages' },
              { title: 'Live Workflow Canvas', sub: 'Monitor live website & blog pipelines', url: '{{ route('n8n.monitor') }}', icon: '⚡', group: 'Pages' },
              { title: 'Website Builder Studio', sub: 'Create Framework or WordPress sites', url: '{{ route('n8n.digital', ['tab' => 'create']) }}', icon: '🌐', group: 'Pages' },
              { title: 'macOS Finder File Manager', sub: 'Copy, rename, edit, upload & ZIP sites', url: '{{ route('n8n.file-manager') }}', icon: '📁', group: 'Pages' },
              { title: 'SEO Blogs & Content Studio', sub: '9-step standard link-free blog pipeline', url: '{{ route('n8n.blogs') }}', icon: '✍️', group: 'Pages' },
              { title: '7-Channel Social Media Hub', sub: '19:00 ICT campaign packs', url: '{{ route('n8n.social') }}', icon: '📣', group: 'Pages' },
              { title: 'Review Queue', sub: 'Pending approvals & drafts', url: '{{ route('n8n.reviews') }}', icon: '✅', group: 'Pages' },
              { title: 'Users, Login & Security', sub: 'RBAC, lockout, sessions & hardening', url: '{{ route('n8n.access') }}', icon: '🛡️', group: 'Admin' },
              { title: 'Tokens & Settings', sub: 'API tokens, kill switch & Antigravity CLI', url: '{{ route('n8n.settings') }}', icon: '⚙️', group: 'Admin' },
              { title: 'Audit Log', sub: 'Immutable security & AI event trail', url: '{{ route('n8n.audit-log') }}', icon: '📜', group: 'Admin' },
              { title: 'Open n8n Studio', sub: 'Visual workflow editor (:5679)', url: '{{ config('services.n8n.studio_url', 'http://localhost:5679') }}', icon: '🔗', group: 'Tools', external: true },
          ],
          filteredCmds() {
              const q = this.cmdQuery.trim().toLowerCase();
              if (!q) return this.cmdItems;
              return this.cmdItems.filter(i => i.title.toLowerCase().includes(q) || i.sub.toLowerCase().includes(q));
          },
          openCmd() {
              this.cmdOpen = true;
              this.cmdQuery = '';
              this.$nextTick(() => this.$refs.cmdInput?.focus());
          },
          notifOpen: false,
          notifItems: [],
          unreadCount: 0,
          latestNotifId: Number(localStorage.getItem('kiuq-last-notif-id') || 0),
          pendingReviews: {{ (int) \App\Models\Ai\AiDraft::where('department', 'digital')->whereIn('status', ['ai_draft', 'escalated'])->count() }},
          aiLimitPaused: false,
          aiLimitReason: '',
          manualPaused: false,
          pausedJob: null,
          shiftLabel: '',
          shiftActive: true,
          toasts: [],
          desktopAlerts: (typeof Notification !== 'undefined' && Notification.permission === 'granted' && localStorage.getItem('kiuq-desktop-alerts') !== '0'),
          toggleCollapse() {
              this.collapsed = !this.collapsed;
              localStorage.setItem('n8n-sidebar-collapsed', this.collapsed ? '1' : '0');
          },
          enableDesktopAlerts() {
              if (typeof Notification === 'undefined') return;
              Notification.requestPermission().then(p => {
                  this.desktopAlerts = (p === 'granted');
                  localStorage.setItem('kiuq-desktop-alerts', this.desktopAlerts ? '1' : '0');
                  if (this.desktopAlerts) {
                      new Notification('KIUQ Real-Time Alerts Enabled', { body: 'You will receive instant alerts for websites, blogs, break pauses, and AI limits.' });
                  }
              });
          },
          pushToast(item) {
              if (this.toasts.some(t => t.id === item.id)) return;
              this.toasts.unshift(item);
              if (this.toasts.length > 4) this.toasts.pop();
              if (item.severity !== 'critical') {
                  setTimeout(() => {
                      this.toasts = this.toasts.filter(t => t.id !== item.id);
                  }, 8000);
              }
              if (this.desktopAlerts && typeof Notification !== 'undefined' && Notification.permission === 'granted') {
                  try { new Notification(item.title, { body: item.message }); } catch (e) {}
              }
          },
          dismissToast(id) {
              this.toasts = this.toasts.filter(t => t.id !== id);
          },
          async pollNotifications(first = false) {
              try {
                  const res = await fetch('{{ route('n8n.notifications.live') }}?since_id=' + this.latestNotifId, {
                      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                      cache: 'no-store'
                  });
                  if (!res.ok) return;
                  const data = await res.json();
                  if (!data.ok) return;
                  this.notifItems = data.items || [];
                  this.unreadCount = data.unread_count || 0;
                  this.pendingReviews = data.pending_reviews ?? this.pendingReviews;
                  this.aiLimitPaused = !!data.ai_limit_paused;
                  this.aiLimitReason = data.ai_limit_reason || '';
                  this.manualPaused = !!data.manual_paused;
                  this.pausedJob = data.paused_job || null;
                  this.shiftLabel = data.shift?.label || '';
                  this.shiftActive = !!(data.shift?.active);

                  if (!first && Array.isArray(data.new_items) && data.new_items.length > 0) {
                      data.new_items.slice().reverse().forEach(it => this.pushToast(it));
                  }
                  if ((data.latest_id || 0) > this.latestNotifId) {
                      this.latestNotifId = data.latest_id;
                      localStorage.setItem('kiuq-last-notif-id', String(this.latestNotifId));
                  }
              } catch (e) {}
          },
          async markAllRead() {
              try {
                  const token = document.querySelector('meta[name=csrf-token]')?.content || '';
                  await fetch('{{ route('n8n.notifications.read-all') }}', {
                      method: 'POST',
                      headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }
                  });
                  this.unreadCount = 0;
                  this.notifItems = this.notifItems.map(i => ({ ...i, is_read: true }));
              } catch (e) {}
          },
          initShell() {
              this.pollNotifications(true);
              setInterval(() => {
                  if (!document.hidden) this.pollNotifications(false);
              }, 4500);
          }
      }"
      x-init="initShell()"
      @keydown.window="if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') { event.preventDefault(); cmdOpen ? (cmdOpen = false) : openCmd(); } else if (event.key === 'Escape' && cmdOpen) { cmdOpen = false; }"
      :class="{ 'dark': dark }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'kiuQ Automation')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=4">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=4">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=4">
    <meta name="theme-color" content="#dc2626">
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
            z-index: 60;
            pointer-events: auto;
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
            z-index: 10;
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
            cursor: pointer;
            pointer-events: auto;
            text-decoration: none;
        }
        .nav-pill:hover {
            background: rgba(255,255,255,0.09);
            color: #ffffff;
            transform: translateX(3px);
        }
        .nav-pill:hover svg {
            transform: scale(1.1);
            transition: transform 160ms cubic-bezier(0.22, 1, 0.36, 1);
        }
        @keyframes kiuqActiveGlow {
            0%, 100% { box-shadow: 0 8px 20px -4px rgba(239, 68, 68, 0.45); }
            50% { box-shadow: 0 10px 26px -3px rgba(239, 68, 68, 0.72); }
        }
        @keyframes kiuqPageIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .kiuq-page-enter {
            animation: kiuqPageIn 320ms cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .nav-pill.active {
            background: linear-gradient(135deg, rgba(239,68,68,0.96), rgba(225,29,72,0.94));
            color: #ffffff;
            animation: kiuqActiveGlow 2.8s ease-in-out infinite;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: 0.01ms !important; transition-duration: 0.01ms !important; }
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
    $automationOn = \App\Models\Ai\AiSetting::isAutomationEnabled();
@endphp

<div class="min-h-screen">
    <!-- Mobile backdrop (never intercepts clicks on desktop) -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
         class="fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-sm lg:hidden"></div>

    <!-- FIXED Viewport-Locked Sidebar (All menu items guaranteed clickable) -->
    <aside :class="[
               sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
               collapsed ? 'lg:w-[76px]' : 'lg:w-64'
           ]"
           class="app-sidebar w-64 bg-gradient-to-b from-slate-950 via-slate-900 to-indigo-950 border-r border-slate-800/80 transition-all duration-200 select-none">

        <!-- Pinned Top Brand Header (Red kiuQ Automation Brand Logo) -->
        <div class="shrink-0 px-3.5 py-3.5 border-b border-slate-800/80 flex items-center justify-between gap-2">
            <a href="{{ route('n8n.dashboard') }}" class="flex items-center gap-2.5 min-w-0 group" style="text-decoration:none;">
                <img src="{{ asset('favicon.svg') }}?v=4" alt="kiuQ Automation"
                     class="w-10 h-10 rounded-xl shadow-lg shadow-red-600/35 shrink-0 ring-1 ring-white/15 group-hover:scale-105 transition-transform">
                <div x-show="!collapsed" x-cloak class="min-w-0">
                    <div class="text-[15px] font-extrabold tracking-tight leading-none truncate">
                        <span class="text-white">kiu</span><span class="text-red-500">Q</span>
                        <span class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-slate-300 ml-0.5">Automation</span>
                    </div>
                    <div class="text-[10.5px] text-slate-400 flex items-center gap-1.5 mt-1">
                        <span class="w-1.5 h-1.5 rounded-full"
                              :class="aiLimitPaused ? 'bg-rose-500 animate-ping' : (manualPaused ? 'bg-amber-400' : ({{ $automationOn ? 'true' : 'false' }} ? 'bg-emerald-400 animate-pulse' : 'bg-slate-500'))"></span>
                        <span x-text="aiLimitPaused ? 'AI Limit Stopped' : (manualPaused ? 'Paused' : '{{ $automationOn ? 'Continuous Shift' : 'Automation Paused' }}')"></span>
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
                    <a href="{{ route('n8n.dashboard') }}" title="Real-Time Dashboard"
                       :class="collapsed ? 'justify-center px-0' : ''"
                       class="nav-pill {{ request()->routeIs('n8n.dashboard') ? 'active' : '' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>
                        <span x-show="!collapsed">Dashboard</span>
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
                    <a href="{{ route('n8n.reviews') }}" title="Review Queue (Maker != Checker)"
                       :class="collapsed ? 'justify-center px-0' : ''"
                       class="nav-pill {{ request()->routeIs('n8n.reviews') ? 'active' : '' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        <span x-show="!collapsed">Review Queue</span>
                        <span x-show="!collapsed && pendingReviews > 0" x-cloak
                              class="ml-auto px-2 py-0.5 text-[10px] font-bold rounded-full bg-orange-500/20 text-orange-300 border border-orange-500/30"
                              x-text="pendingReviews"></span>
                    </a>
                    @endif
                </div>
            </div>

            <!-- GROUP 2: PRODUCTION STUDIO -->
            @if($hasPerm('digital.ai.view', 'digital.listing.approve', 'digital.content.approve', 'digital.stats.view', 'qc.review', 'admin.ai.configure'))
            <div class="space-y-1">
                <button x-show="!collapsed" type="button" @click="openGroups.pipelines = !openGroups.pipelines" class="nav-group-btn">
                    <span>Production</span>
                    <svg class="w-3 h-3 transition-transform" :class="openGroups.pipelines ? '' : '-rotate-90'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div x-show="collapsed || openGroups.pipelines" class="space-y-1">
                    <a href="{{ route('n8n.digital') }}" title="Website Builder & Digital AI Hub"
                       :class="collapsed ? 'justify-center px-0' : ''"
                       class="nav-pill {{ request()->routeIs('n8n.digital') ? 'active' : '' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                        <span x-show="!collapsed">Website Builder</span>
                    </a>

                    <a href="{{ route('n8n.file-manager') }}" title="macOS Finder File Manager (/framework & /wordpress)"
                       :class="collapsed ? 'justify-center px-0' : ''"
                       class="nav-pill {{ request()->routeIs('n8n.file-manager', 'n8n.websites.manager') ? 'active' : '' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                        <span x-show="!collapsed">File Manager</span>
                    </a>

                    <a href="{{ route('n8n.blogs') }}" title="SEO Blogs & Google Docs Engine"
                       :class="collapsed ? 'justify-center px-0' : ''"
                       class="nav-pill {{ request()->routeIs('n8n.blogs') ? 'active' : '' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                        <span x-show="!collapsed">SEO Blogs &amp; Docs</span>
                    </a>

                    <a href="{{ route('n8n.social') }}" title="7-Channel Social Media Hub (19:00 ICT)"
                       :class="collapsed ? 'justify-center px-0' : ''"
                       class="nav-pill {{ request()->routeIs('n8n.social') ? 'active' : '' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                        <span x-show="!collapsed">Social Media Hub</span>
                        <span x-show="!collapsed" class="ml-auto px-1.5 py-0.5 text-[9px] font-bold rounded bg-rose-500/20 text-rose-300 border border-rose-500/30">7-CH</span>
                    </a>
                </div>
            </div>
            @endif

            <!-- GROUP 3: ADMIN & SECURITY -->
            <div class="space-y-1">
                <button x-show="!collapsed" type="button" @click="openGroups.admin = !openGroups.admin" class="nav-group-btn">
                    <span>Admin &amp; Security</span>
                    <svg class="w-3 h-3 transition-transform" :class="openGroups.admin ? '' : '-rotate-90'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                </button>

                <div x-show="collapsed || openGroups.admin" class="space-y-1">
                    @if($hasPerm('admin.users.manage'))
                    <a href="{{ route('n8n.access') }}" title="Users, Login & Security"
                       :class="collapsed ? 'justify-center px-0' : ''"
                       class="nav-pill {{ request()->routeIs('n8n.access') ? 'active' : '' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        <span x-show="!collapsed">Users &amp; Security</span>
                    </a>
                    @endif

                    @if($hasPerm('admin.ai.configure'))
                    <a href="{{ route('n8n.workflows') }}" title="Workflows & Studio"
                       :class="collapsed ? 'justify-center px-0' : ''"
                       class="nav-pill {{ request()->routeIs('n8n.workflows') ? 'active' : '' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="6" cy="6" r="3"/><circle cx="18" cy="18" r="3"/><path d="M8.59 8.59L15.42 15.42"/><circle cx="18" cy="6" r="3"/><path d="M8.59 6H15"/></svg>
                        <span x-show="!collapsed">Workflows &amp; Studio</span>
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

    <!-- Independently Scrollable Main Area -->
    <div :class="collapsed ? 'lg:pl-[76px]' : 'lg:pl-64'" class="min-h-screen flex flex-col min-w-0 transition-[padding] duration-200">
        <!-- Sticky Top Header -->
        <header class="sticky top-0 z-40 h-16 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800 px-4 sm:px-6 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <h1 class="text-base sm:text-lg font-extrabold tracking-tight text-slate-900 dark:text-white truncate">
                    @yield('page_title', 'n8n AI Automation')
                </h1>
            </div>

            <div class="flex items-center gap-2">
                <!-- Global Quick Command Palette Trigger (⌘K) -->
                <button type="button" @click="openCmd()"
                        class="hidden lg:inline-flex items-center gap-2 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 dark:bg-slate-800/90 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-300 border border-slate-200/80 dark:border-slate-700/80 transition cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <span>Quick Jump...</span>
                    <kbd class="px-1.5 py-0.5 rounded bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-600 text-[10px] font-mono text-slate-600 dark:text-slate-300">⌘K</kbd>
                </button>

                <!-- Quick Shift Pause / Continue Toggle -->
                <form method="POST" action="{{ route('n8n.autonomous.pause-toggle') }}" class="hidden md:inline-flex">
                    @csrf
                    <button type="submit"
                            :class="manualPaused ? 'bg-amber-500 hover:bg-amber-600 text-white' : 'bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200'"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer">
                        <span x-text="manualPaused ? '▶ Resume Shift' : '⏸ Pause Shift'"></span>
                    </button>
                </form>

                <!-- REAL-TIME NOTIFICATION BELL & DROPDOWN -->
                <div class="relative" @click.away="notifOpen = false">
                    <button type="button" @click="notifOpen = !notifOpen"
                            class="relative p-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700 transition cursor-pointer"
                            title="Real-Time Alerts & Notifications">
                        <svg class="w-4 h-4" :class="aiLimitPaused ? 'text-rose-500 animate-bounce' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                        </svg>
                        <span x-show="unreadCount > 0" x-cloak
                              class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-600 text-white text-[10px] font-black flex items-center justify-center shadow"
                              x-text="unreadCount > 99 ? '99+' : unreadCount"></span>
                    </button>

                    <!-- Dropdown Alert Panel -->
                    <div x-show="notifOpen" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute right-0 mt-2 w-[360px] max-w-[92vw] rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-2xl overflow-hidden z-50">
                        <div class="px-4 py-3 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between gap-2 bg-slate-50 dark:bg-slate-950/60">
                            <div>
                                <div class="text-xs font-extrabold text-slate-900 dark:text-white">Real-Time Alerts</div>
                                <div class="text-[10.5px] text-slate-500" x-text="shiftLabel || 'Live ICT Monitor'"></div>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button type="button" @click="enableDesktopAlerts()"
                                        class="px-2 py-1 rounded-lg text-[10px] font-bold cursor-pointer border transition"
                                        :class="desktopAlerts ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-300 border-emerald-500/30' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700'"
                                        x-text="desktopAlerts ? '🔔 Push ON' : '🔕 Enable Push'"></button>
                                <button type="button" @click="markAllRead()" x-show="unreadCount > 0"
                                        class="px-2 py-1 rounded-lg text-[10px] font-bold bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-300 hover:bg-indigo-100 cursor-pointer">
                                    Mark read
                                </button>
                            </div>
                        </div>

                        <div class="max-h-[380px] overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800">
                            <template x-for="item in notifItems" :key="'n-' + item.id">
                                <div class="px-4 py-3 transition"
                                     :class="!item.is_read ? 'bg-rose-50/40 dark:bg-rose-950/20' : 'hover:bg-slate-50 dark:hover:bg-slate-800/40'">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="text-xs font-bold leading-snug"
                                             :class="item.severity === 'critical' ? 'text-rose-600 dark:text-rose-400' : (item.severity === 'warning' ? 'text-amber-600 dark:text-amber-400' : (item.severity === 'success' ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-900 dark:text-white'))"
                                             x-text="item.title"></div>
                                        <span class="text-[10px] font-mono text-slate-400 shrink-0" x-text="(item.created_at || '').slice(11, 16)"></span>
                                    </div>
                                    <p class="text-[11px] text-slate-600 dark:text-slate-300 mt-1 leading-relaxed" x-text="item.message"></p>
                                    <template x-if="item.action_url">
                                        <a :href="item.action_url"
                                           class="inline-flex items-center gap-1 mt-1.5 text-[11px] font-bold text-indigo-600 dark:text-indigo-400 hover:underline"
                                           x-text="item.action_label || 'Open ↗'"></a>
                                    </template>
                                </div>
                            </template>
                            <div x-show="notifItems.length === 0" class="px-4 py-8 text-center text-xs text-slate-400">
                                No alerts yet. Real-time updates appear here as websites, blogs, break pauses, or AI limits occur.
                            </div>
                        </div>
                    </div>
                </div>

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

        <!-- GLOBAL AI LIMIT AUTO-STOP ALERT BANNER -->
        <div x-show="aiLimitPaused" x-cloak
             class="px-4 sm:px-6 py-3 bg-gradient-to-r from-rose-700 via-red-600 to-rose-700 text-white border-b border-rose-500/60 flex flex-wrap items-center justify-between gap-3 shadow-lg">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="text-lg shrink-0">🚨</span>
                <div class="min-w-0">
                    <div class="text-xs sm:text-sm font-extrabold">AI Quota / Rate Limit Reached — Autonomous Production Auto-Stopped</div>
                    <div class="text-[11px] text-rose-100 truncate" x-text="aiLimitReason || 'New website and blog builds are paused until quota resets.'"></div>
                </div>
            </div>
            <form method="POST" action="{{ route('n8n.autonomous.resume-limit') }}">
                @csrf
                <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-white text-rose-700 hover:bg-rose-50 text-xs font-extrabold cursor-pointer shadow">
                    ▶ Reset Limit &amp; Resume
                </button>
            </form>
        </div>

        <!-- GLOBAL BREAK / MANUAL PAUSE CONTINUATION BANNER -->
        <div x-show="!aiLimitPaused && (pausedJob || manualPaused)" x-cloak
             class="px-4 sm:px-6 py-2.5 bg-amber-500/15 dark:bg-amber-950/60 border-b border-amber-400/40 text-amber-900 dark:text-amber-200 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-xs font-bold">
                <span>⏸</span>
                <span x-text="pausedJob ? ('Paused unfinished job: ' + (pausedJob.topic || pausedJob.task) + ' — will auto-continue on next shift.') : 'Autonomous shift is paused by user.'"></span>
            </div>
            <form method="POST" action="{{ route('n8n.autonomous.pause-toggle') }}">
                @csrf
                <button type="submit" class="px-3 py-1 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-extrabold cursor-pointer">
                    ▶ Continue Now
                </button>
            </form>
        </div>

        <!-- Page Content -->
        <main class="flex-1 w-full kiuq-page-enter @yield('main_class', 'p-4 sm:p-6 lg:p-8 max-w-[1600px] mx-auto')">
            @if(session('success'))
                <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('status'))
                <div class="mb-5 px-4 py-3 rounded-xl bg-indigo-50 dark:bg-indigo-950/60 border border-indigo-200 dark:border-indigo-800 text-indigo-800 dark:text-indigo-200 text-sm font-medium">
                    {{ session('status') }}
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

    <!-- GLOBAL QUICK COMMAND PALETTE MODAL (⌘K / Ctrl+K) -->
    <div x-show="cmdOpen" x-cloak @click.self="cmdOpen = false"
         class="fixed inset-0 z-[140] bg-slate-950/70 backdrop-blur-sm flex items-start justify-center pt-[12vh] p-4">
        <div class="w-full max-w-lg rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-2xl overflow-hidden kiuq-page-enter">
            <div class="px-4 py-3 border-b border-slate-200 dark:border-slate-800 flex items-center gap-2.5">
                <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input x-ref="cmdInput" x-model="cmdQuery" type="text" placeholder="Jump to any page or tool (Monitor, Finder, Security, Blogs)..."
                       @keydown.enter="const first = filteredCmds()[0]; if (first) { if (first.external) window.open(first.url, '_blank'); else window.location.href = first.url; }"
                       class="flex-1 bg-transparent border-0 text-sm text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none">
                <kbd class="px-1.5 py-0.5 rounded text-[10px] font-mono bg-slate-100 dark:bg-slate-800 text-slate-500">ESC</kbd>
            </div>
            <div class="max-h-[340px] overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800/80">
                <template x-for="item in filteredCmds()" :key="'cmd-' + item.title">
                    <a :href="item.url" :target="item.external ? '_blank' : '_self'"
                       class="flex items-center justify-between gap-3 px-4 py-2.5 hover:bg-red-500/10 transition" style="text-decoration:none;">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-sm shrink-0" x-text="item.icon"></span>
                            <div class="min-w-0">
                                <div class="text-xs font-extrabold text-slate-900 dark:text-white truncate" x-text="item.title"></div>
                                <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate" x-text="item.sub"></div>
                            </div>
                        </div>
                        <span class="text-[10px] font-mono font-bold uppercase text-slate-400 shrink-0" x-text="item.group"></span>
                    </a>
                </template>
                <div x-show="filteredCmds().length === 0" class="px-4 py-8 text-center text-xs text-slate-400">No matching pages.</div>
            </div>
        </div>
    </div>

    <!-- LIVE REAL-TIME FLOATING TOAST ALERTS (Bottom-Right) -->
    <div class="fixed bottom-5 right-5 z-[110] flex flex-col gap-2.5 w-[350px] max-w-[92vw] pointer-events-none">
        <template x-for="toast in toasts" :key="'toast-' + toast.id">
            <div x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-3"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="pointer-events-auto rounded-2xl border p-3.5 shadow-2xl backdrop-blur-md"
                 :class="toast.severity === 'critical'
                    ? 'bg-rose-950/95 border-rose-500 text-white'
                    : (toast.severity === 'warning'
                        ? 'bg-amber-950/95 border-amber-500 text-amber-50'
                        : (toast.severity === 'success'
                            ? 'bg-emerald-950/95 border-emerald-500 text-emerald-50'
                            : 'bg-slate-900/95 border-slate-700 text-slate-100'))">
                <div class="flex items-start justify-between gap-2">
                    <div class="text-xs font-extrabold leading-snug" x-text="toast.title"></div>
                    <button type="button" @click="dismissToast(toast.id)" class="text-xs opacity-70 hover:opacity-100 cursor-pointer border-0 bg-transparent text-inherit">✕</button>
                </div>
                <p class="text-[11px] opacity-85 mt-1 leading-relaxed" x-text="toast.message"></p>
                <template x-if="toast.action_url">
                    <a :href="toast.action_url" class="inline-flex items-center gap-1 mt-2 text-[11px] font-bold underline" x-text="toast.action_label || 'View ↗'"></a>
                </template>
            </div>
        </template>
    </div>
</div>

@stack('scripts')
</body>
</html>
