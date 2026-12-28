@extends('layouts.app')
@section('title', 'Users, Login & Security — kiuQ Automation')
@section('page_title', 'Users, Login & Security')

@section('content')
<div class="max-w-[1440px] mx-auto px-3 sm:px-5 py-4"
     x-data="{
        tab: 'users',
        resetUserId: null,
        resetUserName: '',
        newPw: '',
        pwScore() {
            const p = this.newPw || '';
            let s = 0;
            if (p.length >= 8) s++;
            if (p.length >= 12) s++;
            if (/[A-Z]/.test(p) && /[a-z]/.test(p)) s++;
            if (/[0-9]/.test(p) && /[^A-Za-z0-9]/.test(p)) s++;
            return s;
        },
        genPassword(targetId) {
            const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%&*';
            let pw = '';
            for (let i = 0; i < 16; i++) pw += chars[Math.floor(Math.random() * chars.length)];
            const el = document.getElementById(targetId);
            if (el) { el.value = pw; el.type = 'text'; }
            if (targetId === 'new_user_pw') this.newPw = pw;
        }
     }">
    @include('n8n.partials.nav')

    @if($errors->any())
        <div class="mb-5 px-4 py-3 rounded-xl bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-xs space-y-1">
            @foreach($errors->all() as $err)
                <div>• {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <!-- 1. Security Posture KPI Strip -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3.5 mb-5">
        <div class="n8n-card p-4">
            <div class="text-[11px] font-bold text-slate-500">Active Users</div>
            <div class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ $securitySummary['active_users'] }}</div>
            <div class="text-[10px] font-semibold text-slate-400">of {{ $securitySummary['total_users'] }} total accounts</div>
        </div>
        <div class="n8n-card p-4">
            <div class="text-[11px] font-bold text-slate-500">Suspended / Locked</div>
            <div class="text-2xl font-black mt-1 {{ ($securitySummary['suspended_users'] + $securitySummary['locked_users']) > 0 ? 'text-amber-600' : 'text-emerald-600' }}">
                {{ $securitySummary['suspended_users'] }} / {{ $securitySummary['locked_users'] }}
            </div>
            <div class="text-[10px] font-semibold text-slate-400">Auto-lock after 5 bad tries</div>
        </div>
        <div class="n8n-card p-4">
            <div class="text-[11px] font-bold text-emerald-700 dark:text-emerald-400">Login Protection</div>
            <div class="text-sm font-black text-emerald-700 dark:text-emerald-300 mt-1.5">● Rate-Limit + Bcrypt</div>
            <div class="text-[10px] font-semibold text-slate-400 mt-0.5">5 attempts/min · 5m lock</div>
        </div>
        <div class="n8n-card p-4">
            <div class="text-[11px] font-bold text-indigo-700 dark:text-indigo-400">QC Policy</div>
            <div class="text-sm font-black text-indigo-700 dark:text-indigo-300 mt-1.5">● Maker ≠ Checker</div>
            <div class="text-[10px] font-semibold text-slate-400 mt-0.5">Team A ↔ Team B enforced</div>
        </div>
        <div class="n8n-card p-4">
            <div class="text-[11px] font-bold text-slate-500">HTTP &amp; Audit</div>
            <div class="text-sm font-black text-emerald-600 dark:text-emerald-300 mt-1.5">● CSP + Headers + Log</div>
            <div class="text-[10px] font-semibold text-slate-400 mt-0.5">CSP · COOP · No-Store · Audit</div>
        </div>
    </div>

    <!-- 1B. Hardened Security Shield Bar + 1-Click Session Rotation -->
    <div class="n8n-card p-4 mb-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
            <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-600 dark:text-emerald-300 border border-emerald-500/30">✓ Content-Security-Policy</span>
            <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-600 dark:text-emerald-300 border border-emerald-500/30">✓ API Token Brute-Force Guard</span>
            <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-600 dark:text-emerald-300 border border-emerald-500/30">✓ Real-Time Lockout Alerts</span>
            <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-600 dark:text-emerald-300 border border-emerald-500/30">✓ Sandboxed File Manager</span>
            <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-600 dark:text-emerald-300 border border-emerald-500/30">✓ AI Quota Auto-Stop</span>
        </div>
        <form method="POST" action="{{ route('n8n.access.invalidate-sessions') }}" onsubmit="return confirm('Sign out all other browsers and devices for your account?')">
            @csrf
            <button type="submit" class="n8n-btn-secondary text-xs">🔒 Sign Out Other Devices</button>
        </form>
    </div>

    <!-- 2. Section Switcher Tabs -->
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div class="n8n-seg-bar">
            <button type="button" @click="tab = 'users'" :class="tab === 'users' ? 'is-active' : ''" class="n8n-seg-btn">👤 Users &amp; Create Account</button>
            <button type="button" @click="tab = 'roles'" :class="tab === 'roles' ? 'is-active' : ''" class="n8n-seg-btn">🔐 Roles &amp; Cross-QC Teams</button>
            <button type="button" @click="tab = 'security'" :class="tab === 'security' ? 'is-active' : ''" class="n8n-seg-btn">🛡️ Login Security Log</button>
        </div>
        <a href="{{ route('n8n.audit-log') }}" class="n8n-btn-secondary text-xs" style="text-decoration:none;">View Full Audit Log →</a>
    </div>

    <!-- TAB A: CREATE USER + MANAGE ACCOUNTS -->
    <div x-show="tab === 'users'" class="space-y-5">
        <!-- Create New User Card -->
        <div class="n8n-card p-5">
            <div class="flex items-center justify-between gap-2 mb-4">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Create New User Account</h3>
                    <p class="text-xs text-slate-500">Creates a login-ready user with hashed password, squad mapping, and initial RBAC role (logged to Audit Trail).</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">Deny-by-Default RBAC</span>
            </div>

            <form method="POST" action="{{ route('n8n.access.users.create') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
                @csrf
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Full Name *</label>
                    <input type="text" name="name" required value="{{ old('name') }}" placeholder="e.g. Sokha (Production B)"
                           class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Login Email *</label>
                    <input type="email" name="email" required value="{{ old('email') }}" placeholder="staff@kiuq.com"
                           class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                </div>
                <div class="lg:col-span-2">
                    <div class="flex items-center justify-between mb-1">
                        <label class="text-[11px] font-bold text-slate-600 dark:text-slate-300">Password (min 8 chars) *</label>
                        <button type="button" @click="genPassword('new_user_pw')" class="text-[10.5px] font-bold text-indigo-600 hover:underline bg-transparent border-0 cursor-pointer">⚡ Generate Strong</button>
                    </div>
                    <input id="new_user_pw" x-model="newPw" type="password" name="password" required minlength="8" placeholder="Min 8 characters"
                           class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs font-mono">
                    <div x-show="newPw.length > 0" x-cloak class="mt-1.5 flex items-center gap-2">
                        <div class="flex-1 h-1.5 rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-200"
                                 :style="'width:' + (pwScore() * 25) + '%;background:' + (pwScore() >= 4 ? '#10b981' : (pwScore() >= 3 ? '#3b82f6' : (pwScore() >= 2 ? '#f59e0b' : '#ef4444')))"></div>
                        </div>
                        <span class="text-[10px] font-extrabold"
                              :class="pwScore() >= 4 ? 'text-emerald-500' : (pwScore() >= 3 ? 'text-blue-500' : (pwScore() >= 2 ? 'text-amber-500' : 'text-rose-500'))"
                              x-text="pwScore() >= 4 ? 'Strong' : (pwScore() >= 3 ? 'Good' : (pwScore() >= 2 ? 'Fair' : 'Weak'))"></span>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Department</label>
                    <select name="department" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                        <option value="digital">Digital Media</option>
                        <option value="admin">Admin</option>
                        <option value="exec">Executive</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Cross-QC Team</label>
                    <select name="team" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                        <option value="Production A">Production A</option>
                        <option value="Production B">Production B</option>
                        <option value="Supervisor">Supervisor</option>
                        <option value="">None</option>
                    </select>
                </div>
                <div class="lg:col-span-3">
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Initial Permission Role</label>
                    <select name="role_id" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                        <option value="">— Assign later (No access by default) —</option>
                        @foreach($roles as $r)
                            <option value="{{ $r->id }}">[{{ strtoupper($r->department) }}] {{ $r->name }} — {{ $r->description }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="submit" class="n8n-btn-primary w-full justify-center py-2">+ Create User</button>
                </div>
            </form>
        </div>

        <!-- Users Directory & Security Controls Table -->
        <div class="n8n-card overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Workspace Accounts ({{ $users->total() }})</h3>
                    <div class="n8n-seg-bar">
                        <a href="{{ route('n8n.access', ['status' => 'all', 'q' => $search]) }}" class="n8n-seg-btn {{ ($statusFilter ?? 'all') === 'all' ? 'is-active' : '' }}" style="text-decoration:none;">All</a>
                        <a href="{{ route('n8n.access', ['status' => 'active', 'q' => $search]) }}" class="n8n-seg-btn {{ ($statusFilter ?? 'all') === 'active' ? 'is-active' : '' }}" style="text-decoration:none;">Active</a>
                        <a href="{{ route('n8n.access', ['status' => 'suspended', 'q' => $search]) }}" class="n8n-seg-btn {{ ($statusFilter ?? 'all') === 'suspended' ? 'is-active' : '' }}" style="text-decoration:none;">Suspended</a>
                    </div>
                </div>
                <form method="GET" action="{{ route('n8n.access') }}" class="flex items-center gap-2">
                    <input type="hidden" name="status" value="{{ $statusFilter ?? 'all' }}">
                    <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Search name, email, username..."
                           class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-1.5 text-xs w-56">
                    <button type="submit" class="n8n-btn-secondary text-xs">Search</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 uppercase text-[10.5px]">
                        <tr>
                            <th class="px-4 py-2.5">User &amp; Login Email</th>
                            <th class="px-4 py-2.5">Status &amp; Last Login</th>
                            <th class="px-4 py-2.5">Squad</th>
                            <th class="px-4 py-2.5">Roles</th>
                            <th class="px-4 py-2.5 text-right">Security Controls</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($users as $u)
                            @php
                                $uRoles = $assignments->get((string) $u->id, collect());
                                $st = $staffByUser->get((string) $u->id);
                                $isLocked = $u->locked_until && now()->lessThan($u->locked_until);
                            @endphp
                            <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/30">
                                <td class="px-4 py-3">
                                    <div class="font-bold text-slate-900 dark:text-white">{{ $u->name }} <span class="text-slate-400 font-normal">#{{ $u->id }}</span></div>
                                    <div class="text-[11px] font-mono text-slate-500">{{ $u->email }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        @if(!$u->is_active)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">Suspended</span>
                                        @elseif($isLocked)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Locked ({{ $u->failed_login_count }} fails)</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Active</span>
                                        @endif
                                    </div>
                                    <div class="text-[10.5px] text-slate-400 mt-0.5 font-mono">
                                        {{ $u->last_login_at ? (\Carbon\Carbon::parse($u->last_login_at)->diffForHumans() . ($u->last_login_ip ? ' · ' . $u->last_login_ip : '')) : 'Never logged in' }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-slate-600 dark:text-slate-300">
                                    {{ $st ? ($st->department . ($st->team ? ' · ' . $st->team : '')) : '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-1">
                                        @forelse($uRoles as $ur)
                                            <form method="POST" action="{{ route('n8n.access.revoke') }}" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-[10.5px] font-semibold">
                                                @csrf
                                                <input type="hidden" name="user_id" value="{{ $u->id }}">
                                                <input type="hidden" name="role_id" value="{{ $ur->role_id }}">
                                                <span>{{ $ur->role_name }}</span>
                                                <button type="submit" class="text-rose-500 hover:text-rose-700 font-black ml-0.5 cursor-pointer bg-transparent border-0" title="Revoke role">&times;</button>
                                            </form>
                                        @empty
                                            <span class="text-slate-400 text-[11px]">No roles</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if($isLocked)
                                            <form method="POST" action="{{ route('n8n.access.users.unlock', $u) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="px-2 py-1 rounded-lg text-[10.5px] font-bold bg-amber-100 text-amber-800 hover:bg-amber-200 border-0 cursor-pointer">🔓 Unlock</button>
                                            </form>
                                        @endif

                                        <button type="button" @click="resetUserId = {{ $u->id }}; resetUserName = @js($u->name)"
                                                class="px-2 py-1 rounded-lg text-[10.5px] font-bold bg-indigo-50 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-300 hover:bg-indigo-100 border-0 cursor-pointer">
                                            🔑 Reset PW
                                        </button>

                                        @if((int) $u->id !== (int) auth()->id())
                                            <form method="POST" action="{{ route('n8n.access.users.toggle', $u) }}" class="inline">
                                                @csrf
                                                <button type="submit"
                                                        class="px-2 py-1 rounded-lg text-[10.5px] font-bold border-0 cursor-pointer {{ $u->is_active ? 'bg-rose-50 text-rose-700 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                                    {{ $u->is_active ? 'Suspend' : 'Activate' }}
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-[10px] text-slate-400 font-semibold px-1.5">You</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($users->hasPages())
                <div class="px-5 py-3 border-t border-slate-200 dark:border-slate-800">{{ $users->links() }}</div>
            @endif
        </div>
    </div>

    <!-- TAB B: GRANT ROLES & CROSS-QC STAFF MAPPING -->
    <div x-show="tab === 'roles'" x-cloak class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="n8n-card p-5">
            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white mb-3">Grant Role (Optional Expiry)</h3>
            <form method="POST" action="{{ route('n8n.access.grant') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">User</label>
                    <select name="user_id" required class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                        @foreach($allUsersForSelect as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} (#{{ $u->id }} · {{ $u->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">n8n Role</label>
                    <select name="role_id" required class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                        @foreach($roles as $r)
                            <option value="{{ $r->id }}">[{{ strtoupper($r->department) }}] {{ $r->name }} — {{ $r->description }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Expires At (Optional)</label>
                    <input type="datetime-local" name="expires_at" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                </div>
                <button type="submit" class="n8n-btn-primary">Grant Role</button>
            </form>
        </div>

        <div class="n8n-card p-5">
            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white mb-3">Staff Team Mapping (Production A ↔ B Cross-QC)</h3>
            <form method="POST" action="{{ route('n8n.access.staff') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">User</label>
                    <select name="user_id" required class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                        @foreach($allUsersForSelect as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} (#{{ $u->id }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Department</label>
                        <select name="department" required class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                            <option value="digital">Digital Media</option>
                            <option value="admin">Admin</option>
                            <option value="exec">Executive</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Team</label>
                        <select name="team" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                            <option value="Production A">Production A</option>
                            <option value="Production B">Production B</option>
                            <option value="Supervisor">Supervisor</option>
                            <option value="">None</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="n8n-btn-primary">Save Team Mapping</button>
            </form>
        </div>
    </div>

    <!-- TAB C: RECENT LOGIN & USER SECURITY EVENTS -->
    <div x-show="tab === 'security'" x-cloak class="n8n-card overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Recent Authentication &amp; Account Security Events</h3>
            <span class="text-xs text-slate-400">Append-only tamper-proof log</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 uppercase text-[10.5px]">
                    <tr>
                        <th class="px-4 py-2.5">Time</th>
                        <th class="px-4 py-2.5">Actor</th>
                        <th class="px-4 py-2.5">Action</th>
                        <th class="px-4 py-2.5">Target</th>
                        <th class="px-4 py-2.5">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($securitySummary['recent_auth'] as $log)
                        <tr>
                            <td class="px-4 py-2.5 font-mono text-slate-500">{{ $log->created_at }}</td>
                            <td class="px-4 py-2.5 font-semibold">#{{ $log->actor_id }}</td>
                            <td class="px-4 py-2.5">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ str_contains($log->action, 'fail') || str_contains($log->action, 'suspend') || str_contains($log->action, 'block') ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="px-4 py-2.5 font-mono text-slate-500">{{ $log->resource }}:{{ $log->resource_id }}</td>
                            <td class="px-4 py-2.5 font-mono text-slate-400">{{ $log->ip ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No authentication events logged yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Admin Reset Password Modal -->
    <div x-show="resetUserId !== null" x-cloak class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.outside="resetUserId = null" class="n8n-card w-full max-w-md p-5 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Reset Password · <span x-text="resetUserName"></span></h3>
                <button type="button" @click="resetUserId = null" class="text-slate-400 hover:text-slate-600 bg-transparent border-0 cursor-pointer text-lg">&times;</button>
            </div>
            <form method="POST" :action="'/n8n/access/users/' + resetUserId + '/reset-password'" class="space-y-3">
                @csrf
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="text-xs font-bold text-slate-600 dark:text-slate-300">New Password (min 8 chars)</label>
                        <button type="button" @click="genPassword('reset_pw_input')" class="text-[11px] font-bold text-indigo-600 hover:underline bg-transparent border-0 cursor-pointer">⚡ Generate Strong</button>
                    </div>
                    <input id="reset_pw_input" type="password" name="new_password" required minlength="8" placeholder="Enter new strong password"
                           class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs font-mono">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="resetUserId = null" class="n8n-btn-secondary">Cancel</button>
                    <button type="submit" class="n8n-btn-primary">Save New Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
