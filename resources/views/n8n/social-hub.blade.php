@extends('layouts.app')
@section('title', 'n8n — 7-Channel Social Media Hub (19:00 ICT)')
@section('page_title', '7-Channel Social Media Hub')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-5" x-data="{ tab: 'overview' }">
    @include('n8n.partials.nav')

    <!-- Top Switcher -->
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div class="n8n-seg-bar">
            <button type="button" @click="tab = 'overview'" :class="tab === 'overview' ? 'is-active' : ''" class="n8n-seg-btn">📣 Channels &amp; Launcher</button>
            <button type="button" @click="tab = 'guide'" :class="tab === 'guide' ? 'is-active' : ''" class="n8n-seg-btn">🔌 How It Works &amp; Connection Guide</button>
            <button type="button" @click="tab = 'packs'" :class="tab === 'packs' ? 'is-active' : ''" class="n8n-seg-btn">📦 Generated Social Packs ({{ $posts->total() }})</button>
        </div>

        <div class="flex items-center gap-2 text-xs">
            <span class="px-3 py-1 rounded-full font-bold bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800">
                🕖 Daily Schedule: {{ $socialConfig['publish_time'] }} Asia/Phnom_Penh (UTC+7)
            </span>
            <span class="px-3 py-1 rounded-full font-bold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                🔒 Official APIs + Ready Pack (Zero Login Macros)
            </span>
        </div>
    </div>

    <!-- TAB 1: MODULAR 7-CHANNEL ROUTER + 1-CLICK LAUNCHER -->
    <div x-show="tab === 'overview'" class="space-y-6">
        <!-- 1-Click 7-Channel Campaign Generator -->
        <div class="n8n-card p-5">
            <h2 class="text-sm font-extrabold text-slate-900 dark:text-white mb-1">Generate 7-Platform Machinery Campaign Now</h2>
            <p class="text-xs text-slate-500 mb-4">Creates tailored hooks, captions, hashtags &amp; visual prompts for Facebook, Instagram, X, Pinterest, YouTube Shorts, TikTok &amp; Tumblr in one run.</p>

            <form method="POST" action="{{ route('n8n.digital.launch') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                @csrf
                <input type="hidden" name="action_type" value="smm">
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Campaign Angle / Promo Theme *</label>
                    <input type="text" name="topic" required placeholder="e.g. Compact Stone Crusher Jobsite Demo — Direct USA Warehouse Stock"
                           class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Featured Machine / SKU</label>
                    <input type="text" name="model" value="IM-SC400 Stone Crusher"
                           class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                </div>
                <div>
                    <button type="submit" class="n8n-btn-primary w-full justify-center py-2">📣 Generate 7-Channel Pack →</button>
                </div>
            </form>
        </div>

        <!-- Modular 7-Channel Routing Configurator -->
        <form method="POST" action="{{ route('n8n.social.channels.save') }}" class="n8n-card p-5 space-y-5">
            @csrf
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Modular 7-Channel Routing (API Auto-Post vs Telegram/Slack Ready-to-Post)</h3>
                    <p class="text-xs text-slate-500">Checked channels auto-schedule via official API/scheduler at 19:00 Cambodia Time. Unchecked channels automatically route to your Telegram/Slack Ready-to-Post pack with caption + Drive link.</p>
                </div>
                <button type="button" @click="tab = 'guide'" class="n8n-btn-secondary text-xs">🔌 How to Connect APIs →</button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach($channelsMeta as $key => $ch)
                    @php $isApi = in_array($key, $socialConfig['api_channels'], true); @endphp
                    <label class="rounded-xl border p-3.5 cursor-pointer transition flex flex-col justify-between gap-2 {{ $isApi ? 'border-emerald-300 bg-emerald-50/50 dark:bg-emerald-950/25 dark:border-emerald-800' : 'border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/60' }}">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="text-lg">{{ $ch['icon'] }}</span>
                                <span class="text-xs font-extrabold text-slate-900 dark:text-white">{{ $ch['label'] }}</span>
                            </div>
                            <input type="checkbox" name="api_channels[]" value="{{ $key }}" {{ $isApi ? 'checked' : '' }} class="rounded border-slate-300">
                        </div>
                        <div class="text-[11px] text-slate-500">{{ $ch['format'] }}</div>
                        <div class="flex items-center justify-between text-[10px] font-bold pt-2 border-t border-slate-200/70 dark:border-slate-800">
                            <span class="{{ $isApi ? 'text-emerald-700 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400' }}">
                                {{ $isApi ? '● API Auto-Schedule' : '✈ Telegram/Slack Pack' }}
                            </span>
                            <span class="font-mono text-slate-400">{{ $ch['api_type'] }}</span>
                        </div>
                    </label>
                @endforeach
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-3 pt-4 border-t border-slate-200 dark:border-slate-800 items-end">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Daily Time (Asia/Phnom_Penh)</label>
                    <input type="time" name="publish_time" value="{{ $socialConfig['publish_time'] }}"
                           class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs font-mono">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Ready-to-Post Delivery</label>
                    <select name="ready_pack_dest" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                        <option value="telegram_slack" {{ $socialConfig['ready_pack_dest'] === 'telegram_slack' ? 'selected' : '' }}>Telegram + Slack (Both)</option>
                        <option value="telegram" {{ $socialConfig['ready_pack_dest'] === 'telegram' ? 'selected' : '' }}>Telegram Bot Only</option>
                        <option value="slack" {{ $socialConfig['ready_pack_dest'] === 'slack' ? 'selected' : '' }}>Slack Webhook Only</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Telegram Chat ID / Slack Channel</label>
                    <input type="text" name="telegram_chat_id" value="{{ $socialConfig['telegram_chat_id'] }}" placeholder="e.g. -1001234567890"
                           class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs font-mono">
                </div>
                <div>
                    <button type="submit" class="n8n-btn-primary w-full justify-center py-2">💾 Save Channel Routing</button>
                </div>
            </div>
        </form>
    </div>

    <!-- TAB 2: HOW SOCIAL MEDIA AUTOMATION WORKS & STEP-BY-STEP CONNECTION GUIDE -->
    <div x-show="tab === 'guide'" x-cloak class="space-y-5">
        <div class="n8n-card p-6 space-y-4">
            <h2 class="text-base font-extrabold text-slate-900 dark:text-white">How ImpossibleMachinery 7-Channel Social Posting Works</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3 text-xs">
                <div class="rounded-xl p-4 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
                    <div class="font-black text-rose-600 mb-1">STEP 1 · 19:00 ICT Trigger</div>
                    <p class="text-slate-600 dark:text-slate-300">n8n workflow <code>im-01-social-hub-1900-ict</code> fires daily at <strong>19:00 Asia/Phnom_Penh (UTC+7)</strong> or via 1-click launch above with a deterministic idempotency key (no duplicate posts).</p>
                </div>
                <div class="rounded-xl p-4 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
                    <div class="font-black text-indigo-600 mb-1">STEP 2 · AI 7-Platform Pack</div>
                    <p class="text-slate-600 dark:text-slate-300">Gemini generates tailored hooks, captions, hashtags, CTA links, and media shot prompts for all 7 channels validated against <code>schemas/social-fanout.schema.json</code>.</p>
                </div>
                <div class="rounded-xl p-4 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
                    <div class="font-black text-emerald-600 mb-1">STEP 3 · API Auto-Post</div>
                    <p class="text-slate-600 dark:text-slate-300">Channels with connected official APIs (e.g., Meta Graph API for FB/IG, Pinterest API v5, YouTube Data API, or Buffer/Metricool) are scheduled directly for 19:00 +07:00.</p>
                </div>
                <div class="rounded-xl p-4 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
                    <div class="font-black text-amber-600 mb-1">STEP 4 · Ready-to-Post Pack</div>
                    <p class="text-slate-600 dark:text-slate-300">Any channel without an API token (e.g. TikTok/Tumblr/X) is sent to your <strong>Telegram &amp; Slack</strong> with copy-paste caption + Google Drive media link. <strong>Zero browser macros</strong> (accounts stay 100% safe).</p>
                </div>
            </div>
        </div>

        <div class="n8n-card p-6">
            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white mb-4">Step-by-Step: How to Connect Each Platform in n8n Studio (<a href="{{ config('services.n8n.studio_url', 'http://localhost:5679') }}" target="_blank" class="text-indigo-600 underline">Open n8n Studio ↗</a>)</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 uppercase text-[10.5px]">
                        <tr>
                            <th class="px-3 py-2.5">Platform</th>
                            <th class="px-3 py-2.5">Recommended Official Method</th>
                            <th class="px-3 py-2.5">What You Need to Connect</th>
                            <th class="px-3 py-2.5">Where to Add in n8n / Env</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr>
                            <td class="px-3 py-3 font-bold">📘 Facebook + 📸 Instagram</td>
                            <td class="px-3 py-3">Meta Graph API (1 app covers both!)</td>
                            <td class="px-3 py-3 text-slate-600 dark:text-slate-300">Meta Business App → Permanent System User Token (`pages_manage_posts`, `instagram_content_publish`) + Page ID &amp; IG Business ID</td>
                            <td class="px-3 py-3 font-mono text-[11px]">n8n Credentials → Facebook Graph API + <code>IM_FB_PAGE_ID</code>, <code>IM_IG_USER_ID</code></td>
                        </tr>
                        <tr>
                            <td class="px-3 py-3 font-bold">📌 Pinterest</td>
                            <td class="px-3 py-3">Pinterest API v5</td>
                            <td class="px-3 py-3 text-slate-600 dark:text-slate-300">Pinterest Developer App → OAuth Token (`pins:write`, `boards:read`) + Target Board ID</td>
                            <td class="px-3 py-3 font-mono text-[11px]">n8n HTTP Header Auth + <code>IM_PINTEREST_BOARD_ID</code></td>
                        </tr>
                        <tr>
                            <td class="px-3 py-3 font-bold">▶️ YouTube Shorts</td>
                            <td class="px-3 py-3">Google YouTube Data API v3</td>
                            <td class="px-3 py-3 text-slate-600 dark:text-slate-300">Google Cloud OAuth2 Client (same project as Google Docs/Drive!) → enable YouTube Data API v3</td>
                            <td class="px-3 py-3 font-mono text-[11px]">n8n Credentials → YouTube OAuth2 API</td>
                        </tr>
                        <tr>
                            <td class="px-3 py-3 font-bold">𝕏 X (Twitter)</td>
                            <td class="px-3 py-3">X API v2 Free/Basic or Buffer/Metricool</td>
                            <td class="px-3 py-3 text-slate-600 dark:text-slate-300">X Developer Portal OAuth 2.0 Client ID + Secret (or 1 single Buffer/Metricool API key for all 7!)</td>
                            <td class="px-3 py-3 font-mono text-[11px]">n8n Credentials → X OAuth2 API or <code>IM_SOCIAL_SCHEDULER_WEBHOOK</code></td>
                        </tr>
                        <tr>
                            <td class="px-3 py-3 font-bold">🎵 TikTok &amp; 📝 Tumblr</td>
                            <td class="px-3 py-3">Official API OR Telegram/Slack Ready Pack</td>
                            <td class="px-3 py-3 text-slate-600 dark:text-slate-300">TikTok Content Posting API (requires app audit) — until approved, leave unchecked so Telegram/Slack delivers the Ready Pack with Drive video link at 19:00 ICT!</td>
                            <td class="px-3 py-3 font-mono text-[11px]">Uncheck above → auto-routed to Telegram/Slack</td>
                        </tr>
                        <tr>
                            <td class="px-3 py-3 font-bold">✈️ Telegram &amp; 💬 Slack (Fallback)</td>
                            <td class="px-3 py-3">Telegram Bot API / Slack Webhook (2 min setup!)</td>
                            <td class="px-3 py-3 text-slate-600 dark:text-slate-300">Message <code>@BotFather</code> → <code>/newbot</code> → copy Bot Token + add bot to your team group → copy Chat ID</td>
                            <td class="px-3 py-3 font-mono text-[11px]"><code>IM_TELEGRAM_BOT_TOKEN</code> + <code>IM_TELEGRAM_CHAT_ID</code> + <code>IM_SLACK_WEBHOOK_URL</code></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="mt-4 p-3.5 rounded-xl bg-indigo-50 dark:bg-indigo-950/50 border border-indigo-200 dark:border-indigo-800 text-xs text-indigo-900 dark:text-indigo-200">
                <strong>Pro Tip (Fastest 1-Key Setup):</strong> Connect <strong>1 single Scheduler API</strong> (such as <strong>Buffer, Metricool, or Postiz</strong>) to `IM_SOCIAL_SCHEDULER_WEBHOOK` in `im-01-social-hub-1900-ict` — then one webhook automatically publishes to Facebook, Instagram, X, Pinterest, YouTube, TikTok &amp; Tumblr with zero separate OAuth approvals! Full documentation saved in <code>docs/SOCIAL_MEDIA_CONNECTION_GUIDE.md</code>.
            </div>
        </div>
    </div>

    <!-- TAB 3: GENERATED SOCIAL PACKS -->
    <div x-show="tab === 'packs'" x-cloak class="n8n-card overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Generated 7-Platform Social Packs ({{ $posts->total() }})</h3>
            <span class="text-xs text-slate-400">Ready for API dispatch or copy-paste</span>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($posts as $post)
                <div class="px-5 py-4 flex flex-wrap items-center justify-between gap-4 hover:bg-slate-50/70 dark:hover:bg-slate-800/30">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-pink-100 text-pink-700">7-Channel Pack</span>
                            <span class="text-[11px] font-mono text-slate-400">{{ $post->created_at?->format('M d, Y H:i') }}</span>
                        </div>
                        <div class="text-sm font-extrabold text-slate-900 dark:text-white truncate">{{ $post->subject ?: $post->source_ref }}</div>
                        <div class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $post->reasons ?: 'Facebook, Instagram, X, Pinterest, YouTube, TikTok & Tumblr captions ready.' }}</div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('n8n.drafts.doc', $post) }}" target="_blank" class="n8n-btn-secondary text-xs" style="text-decoration:none;">📄 View Pack ↗</a>
                        <a href="{{ route('n8n.drafts.docx', $post) }}" class="n8n-btn-primary text-xs" style="text-decoration:none;">⬇ .docx</a>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center text-sm text-slate-400">No social packs generated yet. Click "Generate 7-Channel Pack" above!</div>
            @endforelse
        </div>
        @if($posts->hasPages())
            <div class="px-5 py-3 border-t border-slate-200 dark:border-slate-800">{{ $posts->links() }}</div>
        @endif
    </div>
</div>
@endsection
