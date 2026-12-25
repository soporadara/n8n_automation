@extends('layouts.app')
@section('title', 'n8n — Dashboard')
@section('page_title', 'n8n AI Automation')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-5">
    @include('n8n.partials.nav')

    <!-- Quick Action & Timeframe Bar -->
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div class="flex items-center gap-3">
            <a href="{{ route('n8n.reviews') }}" class="n8n-card px-4 py-2.5 inline-flex items-center gap-2.5 hover:opacity-90 transition" style="text-decoration:none;">
                <span style="width:10px;height:10px;border-radius:999px;background:{{ $pendingDraftsCount > 0 ? '#f59e0b' : '#10b981' }};display:inline-block;"></span>
                <span class="text-xs font-bold text-slate-700 dark:text-slate-200">Pending Human Reviews</span>
                <span style="background:#fef3c7;color:#b45309;" class="px-2.5 py-0.5 rounded-full text-xs font-black">{{ $pendingDraftsCount }}</span>
            </a>
            <a href="{{ route('n8n.workflows') }}" class="n8n-btn-primary">Open n8n Studio →</a>
        </div>
        <div class="n8n-seg-bar">
            <a href="{{ route('n8n.dashboard', ['days' => 7]) }}" class="n8n-seg-btn {{ $days === 7 ? 'is-active' : '' }}" style="text-decoration:none;">Last 7 Days</a>
            <a href="{{ route('n8n.dashboard', ['days' => 30]) }}" class="n8n-seg-btn {{ $days === 30 ? 'is-active' : '' }}" style="text-decoration:none;">Last 30 Days</a>
        </div>
    </div>

    <!-- Digital Media Supervisor Card -->
    <div class="grid grid-cols-1 gap-5 mb-6">
        @forelse($deptStats as $dept => $st)
            <div class="n8n-card p-5">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2.5">
                        <span style="width:10px;height:10px;border-radius:999px;background:#9333ea;display:inline-block;"></span>
                        <h2 class="text-sm font-extrabold tracking-tight text-slate-900 dark:text-white">
                            Digital Media AI Quality (Websites, QC, Blogs &amp; Social Content)
                        </h2>
                    </div>
                    <span style="background:#faf5ff;color:#7e22ce;border:1px solid #e9d5ff;"
                          class="text-[11px] font-bold px-2.5 py-0.5 rounded-full">
                        Last {{ $days }} Days
                    </span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="n8n-kpi-tile">
                        <div class="text-[11px] font-semibold text-slate-500">AI Outputs</div>
                        <div class="text-2xl font-black text-slate-900 dark:text-white mt-0.5">{{ $st['ai_outputs'] }}</div>
                    </div>
                    <div class="n8n-kpi-tile" style="background:#fff1f2;border-color:#fecdd3;">
                        <div class="text-[11px] font-semibold" style="color:#be123c;">Escalated / QC</div>
                        <div class="text-2xl font-black mt-0.5" style="color:#9f1239;">{{ $st['escalated'] }} / {{ $st['qc_failed'] }}</div>
                    </div>
                    <div class="n8n-kpi-tile" style="background:#ecfdf5;border-color:#a7f3d0;">
                        <div class="text-[11px] font-semibold" style="color:#047857;">Approved As-Is</div>
                        <div class="text-2xl font-black mt-0.5" style="color:#065f46;">{{ $st['approval_rate'] !== null ? $st['approval_rate'] . '%' : '—' }}</div>
                        <div class="text-[10px] font-semibold" style="color:#059669;">Edited {{ $st['edited'] }} · Rej {{ $st['rejected'] }}</div>
                    </div>
                    <div class="n8n-kpi-tile">
                        <div class="text-[11px] font-semibold text-slate-500">Avg Latency</div>
                        <div class="text-xl font-black text-slate-900 dark:text-white mt-0.5">{{ $st['avg_latency_ms'] }}ms</div>
                        <div class="text-[10px] font-semibold text-slate-400">{{ number_format($st['tokens']) }} tokens</div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-2 n8n-card p-8 text-center text-sm text-slate-500">
                No department stats assigned to your role yet.
            </div>
        @endforelse
    </div>

    <!-- Recent AI Events Table -->
    <div class="n8n-card overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Recent AI Execution Log</h3>
            <span class="text-xs font-semibold text-slate-400">Latest 25 runs</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 uppercase text-[11px]">
                    <tr>
                        <th class="px-4 py-3">Time</th>
                        <th class="px-4 py-3">Dept</th>
                        <th class="px-4 py-3">Workflow</th>
                        <th class="px-4 py-3">Reference</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Model</th>
                        <th class="px-4 py-3">Latency</th>
                        <th class="px-4 py-3 text-right">Tokens</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($recentEvents as $ev)
                        @php $isAlert = in_array($ev->status, ['escalated','qc_failed','error'], true); @endphp
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-4 py-3 text-slate-500 whitespace-nowrap">{{ $ev->created_at?->format('M d, H:i') }}</td>
                            <td class="px-4 py-3">
                                <span style="background:{{ $ev->department === 'crm' ? '#dbeafe' : '#f3e8ff' }};color:{{ $ev->department === 'crm' ? '#1d4ed8' : '#7e22ce' }};"
                                      class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase">{{ $ev->department }}</span>
                            </td>
                            <td class="px-4 py-3 font-semibold text-slate-800 dark:text-slate-200">{{ $ev->workflow }}</td>
                            <td class="px-4 py-3 font-mono text-slate-600 dark:text-slate-300">{{ $ev->ref_id ?: '—' }}</td>
                            <td class="px-4 py-3">
                                <span style="background:{{ $isAlert ? '#ffe4e6' : '#d1fae5' }};color:{{ $isAlert ? '#be123c' : '#047857' }};"
                                      class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase">{{ $ev->status }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-500 font-mono text-[11px]">{{ $ev->model ?: '—' }}</td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300 font-semibold">{{ $ev->latency_ms ? $ev->latency_ms . ' ms' : '—' }}</td>
                            <td class="px-4 py-3 text-slate-500 text-right font-mono">{{ number_format((int)($ev->input_tokens ?? 0) + (int)($ev->output_tokens ?? 0)) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-8 text-center text-slate-400">No AI events recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
