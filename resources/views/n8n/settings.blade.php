@extends('layouts.app')
@section('title', 'Tokens & Settings — kiuQ Automation')
@section('page_title', 'Tokens & Settings')

@section('content')
<div class="max-w-[1440px] mx-auto px-3 sm:px-5 py-4">
    @include('n8n.partials.nav')

    @if(session('new_service_token_plaintext'))
        <div class="mb-5 p-4 rounded-2xl bg-amber-50 border border-amber-300 dark:bg-amber-950/40 dark:border-amber-700">
            <div class="text-xs font-bold text-amber-800 dark:text-amber-200 mb-1">Copy Your New Service Token Now (shown once — only SHA-256 hash is stored):</div>
            <code class="block p-2.5 rounded-lg bg-white dark:bg-slate-950 border border-amber-200 dark:border-amber-800 text-xs font-mono break-all select-all">{{ session('new_service_token_plaintext') }}</code>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">AI Automation Settings &amp; Kill Switch</h3>
            <form method="POST" action="{{ route('n8n.settings.update') }}" class="space-y-3">
                @csrf
                <label class="flex items-center gap-2.5 p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 cursor-pointer">
                    <input type="checkbox" name="ai_automation_enabled" value="1" {{ $automationEnabled ? 'checked' : '' }} class="w-4 h-4 rounded accent-orange-600">
                    <div>
                        <div class="text-xs font-bold text-slate-900 dark:text-white">Enable Outbound n8n Automation (`AI_AUTOMATION_ENABLED`)</div>
                        <div class="text-[11px] text-slate-500">Turn OFF to immediately stop all outbound webhooks with zero UI errors.</div>
                    </div>
                </label>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">n8n Base URL (Webhooks)</label>
                    <input type="url" name="n8n_base_url" value="{{ $n8nBaseUrl }}" required class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">n8n Studio Editor URL</label>
                    <input type="url" name="n8n_editor_url" value="{{ $n8nEditorUrl }}" required class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Target Kanban Board for New Product Tasks</label>
                    <select name="n8n_target_board_id" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                        <option value="">Auto (First Active Board)</option>
                        @foreach($boards as $b)
                            <option value="{{ $b->id }}" {{ (string) $targetBoardId === (string) $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="p-3.5 rounded-xl border border-indigo-200 dark:border-indigo-800 bg-indigo-50/50 dark:bg-indigo-950/30 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div class="text-xs font-extrabold text-slate-900 dark:text-white">🤖 Antigravity (`agy` CLI) Full-Access Auto-Run Engine</div>
                        @if(!empty($agyStatus['installed']))
                            <span style="background:#d1fae5;color:#047857;" class="px-2 py-0.5 rounded-full text-[10px] font-black">● Connected &amp; Ready</span>
                        @else
                            <span style="background:#fee2e2;color:#b91c1c;" class="px-2 py-0.5 rounded-full text-[10px] font-black">Not Installed</span>
                        @endif
                    </div>
                    <div class="text-[11px] text-slate-600 dark:text-slate-300">
                        Runs Antigravity (`agy`) non-interactively in a detached background worker so websites are built from scratch with product-accurate imagery, custom UI, SQL DB &amp; Search-in-Script while streaming live on Live Monitor.
                        @if(!empty($agyStatus['binary']))
                            <div class="font-mono text-[10px] text-slate-500 mt-0.5">Binary: {{ $agyStatus['binary'] }}</div>
                        @endif
                    </div>

                    <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 cursor-pointer">
                        <input type="checkbox" name="agy_full_access" value="1" {{ ($agyStatus['full_access'] ?? true) ? 'checked' : '' }} class="w-4 h-4 rounded accent-indigo-600">
                        <div>
                            <div class="text-xs font-bold text-slate-900 dark:text-white">Full-Access Auto-Run (`--mode auto --dangerously-skip-permissions`)</div>
                            <div class="text-[10.5px] text-slate-500">Auto-approves file creation, asset linking &amp; scaffold steps without pausing for interactive prompts.</div>
                        </div>
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 dark:text-slate-300 mb-1">Default Engine</label>
                            <select name="agy_code_engine" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-2.5 py-1.5 text-xs">
                                <option value="always_agy" {{ ($agyStatus['mode'] ?? 'always_agy') === 'always_agy' ? 'selected' : '' }}>🤖 Antigravity Auto-Run (Default)</option>
                                <option value="auto_fallback" {{ ($agyStatus['mode'] ?? '') === 'auto_fallback' ? 'selected' : '' }}>⚡ Smart Auto + agy Fallback</option>
                                <option value="gemini_only" {{ ($agyStatus['mode'] ?? '') === 'gemini_only' ? 'selected' : '' }}>Fast Template / Gemini Only</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 dark:text-slate-300 mb-1">Speed / Reasoning Effort</label>
                            <select name="agy_effort" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-2.5 py-1.5 text-xs">
                                <option value="low" {{ ($agyStatus['effort'] ?? 'medium') === 'low' ? 'selected' : '' }}>Fast (~30-60s · low)</option>
                                <option value="medium" {{ ($agyStatus['effort'] ?? 'medium') === 'medium' ? 'selected' : '' }}>Balanced Smart (~1-2m · medium)</option>
                                <option value="high" {{ ($agyStatus['effort'] ?? 'medium') === 'high' ? 'selected' : '' }}>Deep Agency (~2-4m · high)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 dark:text-slate-300 mb-1">Custom `agy` Path</label>
                            <input type="text" name="agy_cli_path" value="{{ $agyCliPath ?? '' }}" placeholder="Auto (~/.local/bin/agy)" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-2.5 py-1.5 text-xs font-mono">
                        </div>
                    </div>
                </div>
                <button type="submit" class="n8n-btn-primary">Save Settings</button>
            </form>
        </div>

        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Create Inbound Service Token (for n8n)</h3>
            <form method="POST" action="{{ route('n8n.tokens.create') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Token Name</label>
                    <input type="text" name="name" required placeholder="e.g. n8n-localhost or n8n-hostinger-prod" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Allowed Scopes</label>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        @foreach(['products:read', 'tasks:write', 'events:write'] as $sc)
                            <label class="flex items-center gap-2 p-2 rounded-lg border border-slate-200 dark:border-slate-700">
                                <input type="checkbox" name="scopes[]" value="{{ $sc }}" checked class="rounded accent-blue-600">
                                <span class="font-mono">{{ $sc }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold cursor-pointer">Generate Hashed Token</button>
            </form>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 dark:border-slate-800">
            <h3 class="text-sm font-bold text-slate-800 dark:text-white">Active &amp; Revoked Service Tokens</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 uppercase">
                    <tr>
                        <th class="px-4 py-2.5">Name</th>
                        <th class="px-4 py-2.5">Scopes</th>
                        <th class="px-4 py-2.5">Status</th>
                        <th class="px-4 py-2.5">Last Used</th>
                        <th class="px-4 py-2.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($tokens as $tk)
                        <tr>
                            <td class="px-4 py-2.5 font-bold text-slate-900 dark:text-white">{{ $tk->name }}</td>
                            <td class="px-4 py-2.5 font-mono text-[11px] text-slate-500">{{ implode(', ', $tk->scopes ?? []) }}</td>
                            <td class="px-4 py-2.5">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $tk->revoked ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $tk->revoked ? 'Revoked' : 'Active' }}
                                </span>
                            </td>
                            <td class="px-4 py-2.5 text-slate-500">{{ $tk->last_used_at?->diffForHumans() ?? 'Never' }}</td>
                            <td class="px-4 py-2.5 text-right">
                                @if(!$tk->revoked)
                                    <form method="POST" action="{{ route('n8n.tokens.revoke', $tk) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold cursor-pointer">Revoke</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">No service tokens created yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
