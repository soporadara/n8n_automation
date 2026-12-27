@extends('layouts.app')
@section('title', 'n8n — SEO Blogs & Google Docs Engine')
@section('page_title', 'SEO Blogs & Google Docs')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-5">
    @include('n8n.partials.nav')

    <!-- KPI & Editorial Quality Bar -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-5">
        <div class="n8n-card p-4">
            <div class="text-[11px] font-bold text-slate-500">Total SEO Blogs</div>
            <div class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ $stats['total'] }}</div>
            <div class="text-[10px] text-slate-400">Contractor-focused guides</div>
        </div>
        <div class="n8n-card p-4">
            <div class="text-[11px] font-bold text-amber-600">Pending QC Review</div>
            <div class="text-2xl font-black text-amber-600 mt-1">{{ $stats['pending'] }}</div>
            <div class="text-[10px] text-slate-400">Draft-first safety gate</div>
        </div>
        <div class="n8n-card p-4">
            <div class="text-[11px] font-bold text-emerald-600">Approved &amp; Ready</div>
            <div class="text-2xl font-black text-emerald-600 mt-1">{{ $stats['approved'] }}</div>
            <div class="text-[10px] text-slate-400">Docs + WordPress Draft</div>
        </div>
        <div class="n8n-card p-4" style="background:linear-gradient(135deg,#1e1b4b,#312e81);color:#fff;">
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-indigo-200">Editorial Standard</div>
            <div class="text-xs font-bold mt-1">Stone Crusher Style + 3 SKU Image Prompts</div>
            <div class="text-[10px] text-indigo-200/85 mt-1">H2 sections · Key Takeaways · Specs · FAQs · Zero Hype</div>
        </div>
    </div>

    <!-- 1-Click Contractor SEO Blog Generator -->
    <div class="n8n-card p-5 mb-6">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="text-sm font-extrabold text-slate-900 dark:text-white">Generate High-Quality Contractor SEO Blog + 3 Product Image Prompts</h2>
                <p class="text-xs text-slate-500">Matches the ImpossibleMachinery contractor editorial standard: practical safety-aware prose, H2 sections, Key Takeaway callouts, verified specs, Conclusion, FAQs, Google Docs archive &amp; WordPress draft-first output.</p>
            </div>
            <span class="px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-800">Draft-First · Never Auto-Publishes</span>
        </div>

        <form method="POST" action="{{ route('n8n.digital.launch') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
            @csrf
            <input type="hidden" name="action_type" value="blog">
            <div class="md:col-span-2">
                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Blog Topic / Equipment Title *</label>
                <input type="text" name="topic" required placeholder="e.g. What Contractors Should Know Before Buying a Stone Crusher"
                       class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Target Keyword</label>
                <input type="text" name="keyword" placeholder="e.g. compact stone crusher USA"
                       class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Target Website</label>
                <input type="text" name="website" value="impossiblemachinery.com"
                       class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs font-mono">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Website Class</label>
                <select name="website_class" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                    <option value="Class 1">Class 1</option>
                    <option value="Class 2">Class 2</option>
                    <option value="Class 5">Class 5</option>
                    <option value="Class 7">Class 7</option>
                    <option value="Class 8">Class 8</option>
                    <option value="Class 9">Class 9</option>
                </select>
            </div>
            <div class="md:col-span-2 text-[11px] text-slate-500 flex flex-wrap items-center gap-2">
                <span>✓ Hero SKU Shot Prompt</span>
                <span>· ✓ Jobsite In-Use Prompt</span>
                <span>· ✓ Detail/Attachment Prompt</span>
                <span>· ✓ .docx Export</span>
            </div>
            <div>
                <button type="submit" class="n8n-btn-primary w-full justify-center py-2">✍️ Generate SEO Blog →</button>
            </div>
        </form>
    </div>

    <!-- Generated SEO Blogs Library -->
    <div class="n8n-card overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Generated Blogs &amp; Buying Guides ({{ $blogs->total() }})</h3>
            <form method="GET" action="{{ route('n8n.blogs') }}" class="flex items-center gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Search blog title or keyword..."
                       class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-1.5 text-xs w-56">
                <button type="submit" class="n8n-btn-secondary text-xs">Search</button>
            </form>
        </div>

        <div class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($blogs as $blog)
                <div class="px-5 py-4 flex flex-wrap items-center justify-between gap-4 hover:bg-slate-50/70 dark:hover:bg-slate-800/30">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ in_array($blog->status, ['approved','edited_approved'], true) ? 'bg-emerald-100 text-emerald-700' : ($blog->status === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800') }}">
                                {{ $blog->status }}
                            </span>
                            <span class="text-[11px] font-mono text-slate-400">{{ $blog->created_at?->format('M d, Y H:i') }}</span>
                        </div>
                        <div class="text-sm font-extrabold text-slate-900 dark:text-white truncate">{{ $blog->subject ?: $blog->source_ref }}</div>
                        <div class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $blog->reasons ?: 'Contractor-focused SEO guide with H2 sections, Key Takeaways & FAQs.' }}</div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('n8n.drafts.doc', $blog) }}" target="_blank" class="n8n-btn-secondary text-xs" style="text-decoration:none;">📄 View Doc ↗</a>
                        <a href="{{ route('n8n.drafts.docx', $blog) }}" class="n8n-btn-primary text-xs" style="text-decoration:none;">⬇ .docx</a>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center text-sm text-slate-400">No SEO blogs generated yet. Launch your first contractor guide above!</div>
            @endforelse
        </div>
        @if($blogs->hasPages())
            <div class="px-5 py-3 border-t border-slate-200 dark:border-slate-800">{{ $blogs->links() }}</div>
        @endif
    </div>
</div>
@endsection
