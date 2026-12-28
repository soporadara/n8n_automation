@extends('layouts.app')
@section('title', 'n8n — AI Drafts & Reviews')
@section('page_title', 'n8n AI Drafts & Reviews')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-5">
    @include('n8n.partials.nav')

    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div class="flex flex-wrap items-center gap-2">
            @foreach(['pending' => 'Pending / Escalated', 'approved' => 'Approved', 'edited_approved' => 'Edited', 'rejected' => 'Rejected', 'all' => 'All'] as $key => $label)
                <a href="{{ route('n8n.reviews', ['status' => $key]) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition {{ $statusFilter === $key ? 'bg-slate-900 text-white border-slate-900 dark:bg-white dark:text-slate-900' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
        @if($statusFilter === 'pending' && $drafts->count() > 0)
            <form method="POST" action="{{ route('n8n.reviews.clear') }}" onsubmit="return confirm('Clear all pending review items now? (Generated websites & blogs stay saved in File Manager and Blogs Hub.)')">
                @csrf
                <button type="submit" class="px-3.5 py-1.5 rounded-lg text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white cursor-pointer shadow-xs transition">
                    🗑 Clear All Pending ({{ $drafts->count() }})
                </button>
            </form>
        @endif
    </div>

    <div class="space-y-4">
        @forelse($drafts as $draft)
            @php
                $cross = $permsService->canReviewWork(auth()->user(), $draft->author_user_id, $draft->department);
                $canApproveThis = in_array('digital.listing.approve', $userPerms, true) || in_array('digital.content.approve', $userPerms, true);
            @endphp
            <div class="rounded-2xl border {{ $draft->status === 'escalated' ? 'border-rose-300 dark:border-rose-800' : 'border-slate-200 dark:border-slate-800' }} bg-white dark:bg-slate-900 p-5 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase bg-purple-100 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300">
                            {{ $draft->platform ?: $draft->draft_type }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $draft->status === 'escalated' ? 'bg-rose-100 text-rose-700' : ($draft->status === 'rejected' ? 'bg-slate-200 text-slate-700' : 'bg-amber-100 text-amber-800') }}">
                            {{ strtoupper($draft->status) }}
                        </span>
                        <span class="text-xs font-mono text-slate-400">Ref: {{ $draft->source_ref }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('n8n.drafts.doc', $draft) }}" target="_blank" rel="noopener" class="n8n-btn-secondary text-[11px]" style="text-decoration:none;padding:4px 10px;">View Doc ↗</a>
                        <a href="{{ route('n8n.drafts.docx', $draft) }}" class="n8n-btn-secondary text-[11px]" style="text-decoration:none;padding:4px 10px;color:#1d4ed8;">⬇ .docx</a>
                        <span class="text-xs text-slate-400">{{ $draft->created_at?->diffForHumans() }}</span>
                    </div>
                </div>

                @if($draft->reasons)
                    <div class="mb-3 px-3 py-2 rounded-lg bg-rose-50 dark:bg-rose-950/40 text-xs text-rose-700 dark:text-rose-300 font-medium">
                        <strong>Reason / Escalation:</strong> {{ $draft->reasons }}
                    </div>
                @endif

                <form method="POST" action="{{ route('n8n.reviews.decide', $draft) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">AI Draft Content (Editable before Approve)</label>
                        <textarea name="final_content" rows="4" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs text-slate-800 dark:text-slate-100">{{ $draft->final_content ?: $draft->draft_content }}</textarea>
                    </div>

                    @if(in_array($draft->status, ['ai_draft', 'escalated'], true))
                        @if(!$cross['allowed'])
                            <div class="text-xs font-semibold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/40 px-3 py-2 rounded-lg">
                                {{ $cross['reason'] }}
                            </div>
                        @elseif($canApproveThis)
                            <div class="flex flex-wrap items-center gap-2">
                                <button type="submit" name="decision" value="approved" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold cursor-pointer">
                                    Approve
                                </button>
                                <button type="submit" name="decision" value="edited" class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold cursor-pointer">
                                    Edit &amp; Approve
                                </button>
                                <input type="text" name="reason" placeholder="Rejection reason (required to reject)..." class="flex-1 min-w-[200px] rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-1.5 text-xs">
                                <button type="submit" name="decision" value="rejected" class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold cursor-pointer">
                                    Reject
                                </button>
                            </div>
                        @else
                            <div class="text-xs text-slate-400">Read-only preview (missing approve permission).</div>
                        @endif
                    @else
                        <div class="text-xs text-slate-500">Reviewed {{ $draft->reviewed_at?->diffForHumans() }} by User #{{ $draft->reviewed_by }}</div>
                    @endif
                </form>
            </div>
        @empty
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-10 text-center text-sm text-slate-400">
                No AI drafts in this queue yet.
            </div>
        @endforelse
    </div>
</div>
@endsection
