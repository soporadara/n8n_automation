<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — KIUQ Autonomous AI Hub</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=3">
    <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=3">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #060913;
            color: #f8fafc;
        }
        h1, h2, .font-display { font-family: 'Space Grotesk', 'Inter', sans-serif; letter-spacing: -0.025em; }
        .font-mono-tech { font-family: 'JetBrains Mono', ui-monospace, monospace; }
        .grid-bg {
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        @keyframes pulseGlow {
            0%, 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.55); }
            50% { box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
        }
        .live-dot { animation: pulseGlow 2.2s infinite; }
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }
        .float-card { animation: floatSlow 6s ease-in-out infinite; }
    </style>
</head>
<body class="min-h-screen grid-bg relative overflow-x-hidden flex items-center justify-center p-4 lg:p-8">
    <!-- Ambient atmospheric glows -->
    <div class="pointer-events-none fixed -top-40 -left-40 w-[520px] h-[520px] rounded-full bg-rose-600/18 blur-[120px]"></div>
    <div class="pointer-events-none fixed -bottom-44 -right-32 w-[540px] h-[540px] rounded-full bg-emerald-600/15 blur-[130px]"></div>
    <div class="pointer-events-none fixed top-1/3 left-1/2 -translate-x-1/2 w-[380px] h-[380px] rounded-full bg-indigo-600/12 blur-[120px]"></div>

    @php
        $shift = app(\App\Services\N8n\ShiftScheduleService::class)->status();
    @endphp

    <div class="relative z-10 w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

        <!-- LEFT: Executive Platform & Live Shift Showcase -->
        <section class="lg:col-span-7 rounded-3xl border border-white/10 bg-gradient-to-br from-slate-900/90 via-slate-900/75 to-slate-950/90 backdrop-blur-2xl p-8 sm:p-10 flex flex-col justify-between shadow-2xl">
            <div>
                <div class="flex items-center justify-between gap-3 flex-wrap mb-8">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-rose-500 via-orange-500 to-amber-500 flex items-center justify-center shadow-lg shadow-rose-500/30 text-white font-black text-lg tracking-tight">
                            n8n
                        </div>
                        <div>
                            <div class="text-base font-extrabold text-white tracking-tight leading-tight">KIUQ Autonomous AI Hub</div>
                            <div class="text-[11px] text-slate-400 font-medium">TYPHON Machinery · Digital Operations</div>
                        </div>
                    </div>

                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[11px] font-bold border {{ $shift['active'] ? 'bg-emerald-500/10 border-emerald-400/30 text-emerald-300' : 'bg-amber-500/10 border-amber-400/30 text-amber-300' }}">
                        <span class="w-2 h-2 rounded-full {{ $shift['active'] ? 'bg-emerald-400 live-dot' : 'bg-amber-400' }}"></span>
                        <span id="ict-live-clock" class="font-mono-tech">{{ $shift['now_hm'] }} ICT</span>
                    </div>
                </div>

                <h1 class="text-3xl sm:text-4xl font-bold text-white leading-[1.12] mb-4">
                    Autonomous Websites, Pillar Blogs &amp; Live AI Pipelines.
                </h1>
                <p class="text-sm text-slate-400 leading-relaxed max-w-xl mb-7">
                    Control Antigravity CLI full-access website builders, official Pillar &amp; Support contractor blog engines, 7-channel social packs, and your macOS Finder code manager from one secure workspace.
                </p>

                <!-- Feature Capabilities Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-7">
                    <div class="rounded-2xl bg-white/[0.03] border border-white/[0.07] p-4">
                        <div class="text-xs font-extrabold text-white mb-1 flex items-center gap-2">
                            <span class="text-rose-400">⚡</span> Live Red-Rope Monitor
                        </div>
                        <p class="text-[12px] text-slate-400 leading-snug">Watch every website build and blog job flow stage-by-stage with instant ETag sync.</p>
                    </div>
                    <div class="rounded-2xl bg-white/[0.03] border border-white/[0.07] p-4">
                        <div class="text-xs font-extrabold text-white mb-1 flex items-center gap-2">
                            <span class="text-amber-400">🤖</span> Antigravity CLI Engine
                        </div>
                        <p class="text-[12px] text-slate-400 leading-snug">Automated terminal &amp; background builds wired directly to live Ecwid #80100025 stock.</p>
                    </div>
                    <div class="rounded-2xl bg-white/[0.03] border border-white/[0.07] p-4">
                        <div class="text-xs font-extrabold text-white mb-1 flex items-center gap-2">
                            <span class="text-emerald-400">📝</span> Pillar &amp; Support Blogs
                        </div>
                        <p class="text-[12px] text-slate-400 leading-snug">Official template format with 3 image prompts, CDN links, WordPress HTML &amp; .docx export.</p>
                    </div>
                    <div class="rounded-2xl bg-white/[0.03] border border-white/[0.07] p-4">
                        <div class="text-xs font-extrabold text-white mb-1 flex items-center gap-2">
                            <span class="text-sky-400">📁</span> macOS Finder Manager
                        </div>
                        <p class="text-[12px] text-slate-400 leading-snug">Browse `/framework` &amp; `/wordpress` code, edit domains inline, and export full ZIPs.</p>
                    </div>
                </div>
            </div>

            <!-- Live 24-Hour Cambodia Shift Schedule Bar -->
            <div class="rounded-2xl bg-slate-950/75 border border-white/10 p-4 float-card">
                <div class="flex items-center justify-between gap-2 mb-2.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 font-mono-tech">24H Autonomous Shift Schedule (Asia/Phnom_Penh)</span>
                    <span class="text-[11px] font-bold {{ $shift['active'] ? 'text-emerald-400' : 'text-amber-400' }}">{{ $shift['label'] }}</span>
                </div>
                <div class="grid grid-cols-4 gap-1.5 text-center text-[10.5px] font-bold font-mono-tech">
                    <div class="rounded-lg py-2 px-1.5 border {{ $shift['phase'] === 'day_shift' ? 'bg-emerald-500/20 border-emerald-400/50 text-emerald-200' : 'bg-white/[0.03] border-white/5 text-slate-400' }}">
                        <div>☀ DAY</div>
                        <div class="text-[9.5px] opacity-80">07:30–19:30</div>
                    </div>
                    <div class="rounded-lg py-2 px-1.5 border {{ $shift['phase'] === 'break_2h' ? 'bg-amber-500/20 border-amber-400/50 text-amber-200' : 'bg-white/[0.03] border-white/5 text-slate-500' }}">
                        <div>⏸ BREAK</div>
                        <div class="text-[9.5px] opacity-80">19:30–21:30</div>
                    </div>
                    <div class="rounded-lg py-2 px-1.5 border {{ $shift['phase'] === 'night_shift' ? 'bg-indigo-500/25 border-indigo-400/60 text-indigo-200' : 'bg-white/[0.03] border-white/5 text-slate-400' }}">
                        <div>🌙 NIGHT</div>
                        <div class="text-[9.5px] opacity-80">21:30–06:00</div>
                    </div>
                    <div class="rounded-lg py-2 px-1.5 border {{ $shift['phase'] === 'morning_rest' ? 'bg-slate-700/40 border-slate-500/50 text-slate-200' : 'bg-white/[0.03] border-white/5 text-slate-500' }}">
                        <div>🛠 REST</div>
                        <div class="text-[9.5px] opacity-80">06:00–07:30</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- RIGHT: Clean Glassmorphic Sign-In Card -->
        <section class="lg:col-span-5 rounded-3xl border border-white/12 bg-slate-900/90 backdrop-blur-2xl p-8 sm:p-9 flex flex-col justify-between shadow-2xl">
            <div>
                <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-white/[0.05] border border-white/10 text-[11px] font-semibold text-slate-300 mb-5">
                    <span>🔒</span> Role-Protected Workspace · Rate Limited
                </div>
                <h2 class="text-2xl font-bold text-white mb-1.5">Welcome back</h2>
                <p class="text-xs text-slate-400 mb-7">Sign in with your KIUQ account to access the live automation studio.</p>

                @if($errors->any())
                    <div class="mb-5 px-4 py-3 rounded-xl bg-rose-500/12 border border-rose-500/35 text-rose-200 text-xs font-semibold flex items-start gap-2.5">
                        <span class="text-rose-400 mt-0.5">⚠</span>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form id="login-form" method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-300 mb-1.5">Work Email</label>
                        <div class="relative">
                            <input id="email" type="email" name="email" value="{{ old('email', 'soporadara@kiuq.com') }}" required autofocus autocomplete="email"
                                   class="w-full px-4 py-3.5 rounded-xl bg-slate-950/90 border border-slate-700/80 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/25 transition"
                                   placeholder="you@kiuq.com">
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-semibold text-slate-300">Password</label>
                            <span id="caps-warn" class="hidden text-[10.5px] font-bold text-amber-400">Caps Lock is ON</span>
                        </div>
                        <div class="relative">
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                   class="w-full pl-4 pr-12 py-3.5 rounded-xl bg-slate-950/90 border border-slate-700/80 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/25 transition"
                                   placeholder="Enter your password">
                            <button type="button" id="toggle-pw" aria-label="Toggle password visibility"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white text-xs font-bold px-2 py-1 rounded-lg hover:bg-white/10 transition cursor-pointer">
                                Show
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 text-xs text-slate-300 cursor-pointer select-none">
                            <input type="checkbox" name="remember" checked class="w-4 h-4 rounded border-slate-600 bg-slate-900 text-rose-500 focus:ring-rose-500">
                            <span>Keep me signed in</span>
                        </label>
                        <span class="text-[11px] text-slate-400 font-mono-tech">v3.2 Engine</span>
                    </div>

                    <button id="login-submit" type="submit"
                            class="w-full mt-3 py-3.5 px-5 rounded-xl bg-gradient-to-r from-rose-500 via-orange-500 to-amber-500 hover:brightness-110 active:scale-[0.99] text-white font-extrabold text-sm shadow-xl shadow-rose-500/25 transition-all cursor-pointer flex items-center justify-center gap-2">
                        <span id="login-btn-text">Sign In to Automation Hub</span>
                        <span id="login-btn-arrow">&rarr;</span>
                    </button>
                </form>
            </div>

            <div class="mt-8 pt-5 border-t border-white/10 flex items-center justify-between text-[11px] text-slate-500">
                <span>KIUQ.COM CO., LTD</span>
                <span class="font-mono-tech text-slate-400">5/min Lockout · Audit Logged</span>
            </div>
        </section>
    </div>

    <script>
        const pwInput = document.getElementById('password');
        const togglePw = document.getElementById('toggle-pw');
        const capsWarn = document.getElementById('caps-warn');

        togglePw.addEventListener('click', () => {
            const show = pwInput.type === 'password';
            pwInput.type = show ? 'text' : 'password';
            togglePw.textContent = show ? 'Hide' : 'Show';
            pwInput.focus();
        });

        pwInput.addEventListener('keyup', (e) => {
            if (e.getModifierState && e.getModifierState('CapsLock')) capsWarn.classList.remove('hidden');
            else capsWarn.classList.add('hidden');
        });

        document.getElementById('login-form').addEventListener('submit', () => {
            const btn = document.getElementById('login-submit');
            btn.disabled = true;
            btn.classList.add('opacity-80');
            document.getElementById('login-btn-text').textContent = 'Authenticating...';
            document.getElementById('login-btn-arrow').textContent = '⏳';
        });

        // Live Cambodia ICT clock tick
        setInterval(() => {
            const el = document.getElementById('ict-live-clock');
            if (!el) return;
            const t = new Date().toLocaleTimeString('en-GB', { timeZone: 'Asia/Phnom_Penh', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false });
            el.textContent = t + ' ICT';
        }, 1000);
    </script>
</body>
</html>
