@extends('layouts.app')
@section('title', 'n8n — Access & Roles')
@section('page_title', 'n8n Access & Roles')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-5">
    @include('n8n.partials.nav')

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Grant Role (Optional Expiry)</h3>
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
                <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold cursor-pointer">Grant Role</button>
            </form>
        </div>

        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Staff Team Mapping (Cross-Squad QC)</h3>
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
                        <input type="text" name="team" placeholder="Production A / Production B" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                    </div>
                </div>
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 dark:bg-white text-white dark:text-slate-900 text-xs font-bold cursor-pointer">Save Mapping</button>
            </form>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
            <h3 class="text-sm font-bold text-slate-800 dark:text-white">Current Role Assignments ({{ $users->total() }} active members)</h3>
            <form method="GET" action="{{ route('n8n.access') }}" class="flex items-center gap-2">
                <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Search 200+ members by name, email, username..." class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-1.5 text-xs w-64">
                <button type="submit" class="n8n-btn-secondary text-xs">Search</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 uppercase">
                    <tr>
                        <th class="px-4 py-2.5">User</th>
                        <th class="px-4 py-2.5">Team</th>
                        <th class="px-4 py-2.5">Assigned Roles</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($users as $u)
                        @php
                            $uRoles = $assignments->get((string) $u->id, collect());
                            $st = $staffByUser->get((string) $u->id);
                        @endphp
                        <tr>
                            <td class="px-4 py-2.5 font-semibold text-slate-900 dark:text-white">{{ $u->name }} <span class="text-slate-400 font-normal">(#{{ $u->id }})</span></td>
                            <td class="px-4 py-2.5 text-slate-500">{{ $st ? ($st->department . ($st->team ? ' · ' . $st->team : '')) : '—' }}</td>
                            <td class="px-4 py-2.5">
                                <div class="flex flex-wrap gap-1.5">
                                    @forelse($uRoles as $ur)
                                        <form method="POST" action="{{ route('n8n.access.revoke') }}" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-[11px] font-semibold">
                                            @csrf
                                            <input type="hidden" name="user_id" value="{{ $u->id }}">
                                            <input type="hidden" name="role_id" value="{{ $ur->role_id }}">
                                            <span>{{ $ur->role_name }}</span>
                                            @if($ur->expires_at)
                                                <span class="text-[10px] text-amber-600">(exp {{ \Carbon\Carbon::parse($ur->expires_at)->format('M d') }})</span>
                                            @endif
                                            <button type="submit" class="text-rose-500 hover:text-rose-700 font-black ml-0.5 cursor-pointer" title="Revoke">&times;</button>
                                        </form>
                                    @empty
                                        <span class="text-slate-400">No n8n roles (deny by default)</span>
                                    @endforelse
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
@endsection
