@extends('layouts.app')
@section('title', 'SEO Blogs & Content Pipeline — kiuQ Automation')
@section('page_title', 'SEO Blogs & Content Studio')

@section('content')
<div class="max-w-[1440px] mx-auto px-3 sm:px-5 py-4 space-y-5">
    @include('n8n.partials.nav')

    <!-- KPI & Editorial Standard Bar -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="n8n-card p-4 kiuq-fade-up">
            <div class="text-[11px] font-bold text-slate-500 dark:text-slate-400">Total Official Blogs</div>
            <div class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ $stats['total'] }}</div>
            <div class="text-[10.5px] text-slate-400 mt-0.5">Clean link-free contractor guides</div>
        </div>
        <div class="n8n-card p-4 kiuq-fade-up" style="animation-delay:60ms;">
            <div class="text-[11px] font-bold text-amber-500">Pending Review</div>
            <div class="text-2xl font-black text-amber-500 mt-1">{{ $stats['pending'] }}</div>
            <div class="text-[10.5px] text-slate-400 mt-0.5">Draft-first safety gate</div>
        </div>
        <div class="n8n-card p-4 kiuq-fade-up" style="animation-delay:120ms;">
            <div class="text-[11px] font-bold text-emerald-500">Approved &amp; Ready</div>
            <div class="text-2xl font-black text-emerald-500 mt-1">{{ $stats['approved'] }}</div>
            <div class="text-[10.5px] text-slate-400 mt-0.5">Formatted Doc + .docx export</div>
        </div>
        <div class="n8n-card p-4 kiuq-fade-up" style="animation-delay:180ms;background:linear-gradient(135deg,#2a1019,#450a18);border-color:rgba(244,63,94,0.35);color:#fff;">
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-rose-200">Editorial Standard</div>
            <div class="text-xs font-extrabold mt-1">Find Content → Keyword Idea → Write</div>
            <div class="text-[10.5px] text-rose-100/80 mt-1">No unwanted links · 3 Image Prompts · FAQs</div>
        </div>
    </div>

    <!-- Standard 9-Step Blog Workflow Preview Strip (Synced with Live Monitor Canvas) -->
    <div class="n8n-card p-4 sm:p-5">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3.5">
            <div>
                <h2 class="text-xs sm:text-sm font-extrabold text-slate-900 dark:text-white">Standard 9-Step Editorial Blog Workflow</h2>
                <p class="text-[11px] text-slate-500 dark:text-slate-400">Every blog automatically progresses step-by-step and streams live in the Workflow Canvas for your team.</p>
            </div>
            <a href="{{ route('n8n.monitor') }}" class="n8n-btn-secondary text-xs" style="text-decoration:none;">
                <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse inline-block"></span>
                Watch Live Canvas ↗
            </a>
        </div>
        <div class="grid grid-cols-3 sm:grid-cols-5 lg:grid-cols-9 gap-2">
            @foreach([
                ['01', '🔎', 'Find Content'],
                ['02', '💡', 'Idea & Keyword'],
                ['03', '🗂️', 'H2 Outline'],
                ['04', '⚙️', 'SKU Specs'],
                ['05', '✍️', 'Write Blog'],
                ['06', '🖼️', '3 Image Prompts'],
                ['07', '🛡️', 'Clean QC'],
                ['08', '📄', 'Doc & .docx'],
                ['09', '✅', 'Team Ready'],
            ] as $st)
                <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/70 p-2.5 text-center hover:border-red-500/50 transition">
                    <div class="text-base leading-none mb-1">{{ $st[1] }}</div>
                    <div class="text-[9px] font-mono font-bold text-red-500">STEP {{ $st[0] }}</div>
                    <div class="text-[11px] font-bold text-slate-800 dark:text-slate-100 leading-tight mt-0.5">{{ $st[2] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Clean Link-Free Blog Generator (Find Content + Keyword Idea -> Official Blog) -->
    <div class="n8n-card p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white">Create Standard Official Blog (No Unwanted Links)</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Step 1 finds content angles &amp; target keywords, then writes a complete contractor-grade guide with 3 copyable image prompts and clean link-free text.</p>
            </div>
            <form method="POST" action="{{ route('n8n.autonomous.trigger') }}" class="inline">
                @csrf
                <input type="hidden" name="action" value="write-blog">
                <button type="submit" class="n8n-btn-secondary text-xs">🤖 Auto-Find Idea &amp; Write Next Blog</button>
            </form>
        </div>

        <form method="POST" action="{{ route('n8n.digital.launch') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3.5 items-end">
            @csrf
            <input type="hidden" name="action_type" value="blog">
            <div class="md:col-span-5">
                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Blog Topic / Equipment Focus *</label>
                <input type="text" name="topic" required placeholder="e.g. TYPHON TERROR XVII PRO Hydraulic Flow & Jobsite Buying Guide"
                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 px-3.5 py-2.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-red-500">
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Target Keyword <span class="text-slate-400 font-normal">(optional · auto-discovered)</span></label>
                <input type="text" name="keyword" placeholder="e.g. compact mini excavator USA"
                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 px-3.5 py-2.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-red-500">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Equipment Class</label>
                <select name="website_class" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2.5 text-xs text-slate-900 dark:text-white">
                    @for($i = 1; $i <= 9; $i++)
                        <option value="Class {{ $i }}">Class {{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="n8n-btn-primary w-full justify-center py-2.5 text-xs">✍️ Create Blog →</button>
            </div>
        </form>
    </div>

    <!-- Generated SEO Blogs Library -->
    <div class="n8n-card overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Generated Blogs &amp; Buying Guides ({{ $blogs->total() }})</h3>
            <form method="GET" action="{{ route('n8n.blogs') }}" class="flex items-center gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Search blog title or keyword..."
                       class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-1.5 text-xs text-slate-900 dark:text-white w-56">
                <button type="submit" class="n8n-btn-secondary text-xs">Search</button>
            </form>
        </div>

        <div class="divide-y divide-slate-100 dark:divide-slate-800/80">
            @forelse($blogs as $blog)
                @php
                    $payload = is_array($blog->payload) ? $blog->payload : [];
                    $kw = $payload['primary_keyword'] ?? null;
                    $wc = $payload['word_count'] ?? null;
                @endphp
                <div class="px-5 py-4 flex flex-wrap items-center justify-between gap-4 hover:bg-slate-50/70 dark:hover:bg-slate-800/35 transition">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2 flex-wrap mb-1">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ in_array($blog->status, ['approved','edited_approved'], true) ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-300' : ($blog->status === 'rejected' ? 'bg-rose-500/15 text-rose-500' : 'bg-amber-500/15 text-amber-600 dark:text-amber-300') }}">
                                {{ $blog->status }}
                            </span>
                            @if($kw)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-indigo-500/15 text-indigo-600 dark:text-indigo-300">🔑 {{ $kw }}</span>
                            @endif
                            @if($wc)
                                <span class="text-[10.5px] font-mono text-slate-400">{{ number_format($wc) }} words</span>
                            @endif
                            <span class="text-[11px] font-mono text-slate-400">{{ $blog->created_at?->format('M d, Y H:i') }}</span>
                        </div>
                        <div class="text-sm font-extrabold text-slate-900 dark:text-white truncate">{{ $blog->subject ?: $blog->source_ref }}</div>
                        <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 line-clamp-1">{{ $blog->reasons ?: 'Standard contractor guide · H2 sections · Key Takeaways · 3 Image Prompts · FAQs' }}</div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('n8n.drafts.doc', $blog) }}" target="_blank" class="n8n-btn-secondary text-xs" style="text-decoration:none;">📄 View Doc ↗</a>
                        <a href="{{ route('n8n.drafts.docx', $blog) }}" class="n8n-btn-primary text-xs" style="text-decoration:none;">⬇ .docx</a>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center text-sm text-slate-400">No SEO blogs generated yet. Click Create Blog above to launch!</div>
            @endforelse
        </div>
        @if($blogs->hasPages())
            <div class="px-5 py-3 border-t border-slate-200 dark:border-slate-800">{{ $blogs->links() }}</div>
        @endif
    </div>
</div>
@endsection
