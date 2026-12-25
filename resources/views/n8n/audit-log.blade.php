@extends('layouts.app')
@section('title', 'n8n — Audit Log')
@section('page_title', 'n8n Audit Log')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-5">
    @include('n8n.partials.nav')

    <form method="GET" action="{{ route('n8n.audit-log') }}" class="flex items-center gap-2 mb-4">
        <input type="text" name="action" value="{{ $actionFilter }}" placeholder="Filter by action (e.g. role.grant, permission.denied, ai.draft)..." class="w-full max-w-md rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-xs">
        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 dark:bg-white text-white dark:text-slate-900 text-xs font-bold cursor-pointer">Filter</button>
    </form>

    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800 dark:text-white">Append-Only Audit Trail</h3>
            <span class="text-[11px] font-semibold text-emerald-600 dark:text-emerald-400">Protected by DB immutability triggers</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 uppercase">
                    <tr>
                        <th class="px-4 py-2.5">Timestamp</th>
                        <th class="px-4 py-2.5">Actor</th>
                        <th class="px-4 py-2.5">Action</th>
                        <th class="px-4 py-2.5">Resource</th>
                        <th class="px-4 py-2.5">IP</th>
                        <th class="px-4 py-2.5">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($logs as $log)
                        <tr>
                            <td class="px-4 py-2.5 text-slate-500 whitespace-nowrap">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                            <td class="px-4 py-2.5 font-semibold text-slate-800 dark:text-slate-200">
                                {{ is_numeric($log->actor_id) ? ($usersById[(int)$log->actor_id] ?? ('User #' . $log->actor_id)) : $log->actor_id }}
                            </td>
                            <td class="px-4 py-2.5 font-mono {{ str_contains($log->action, 'denied') || str_contains($log->action, 'invalid') ? 'text-rose-600 font-bold' : 'text-blue-600 dark:text-sky-400' }}">
                                {{ $log->action }}
                            </td>
                            <td class="px-4 py-2.5 text-slate-500">{{ $log->resource }}{{ $log->resource_id ? ' #' . $log->resource_id : '' }}</td>
                            <td class="px-4 py-2.5 font-mono text-slate-400">{{ $log->ip ?: '—' }}</td>
                            <td class="px-4 py-2.5 font-mono text-[11px] text-slate-500 max-w-md truncate">{{ json_encode($log->detail) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">No audit entries found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
