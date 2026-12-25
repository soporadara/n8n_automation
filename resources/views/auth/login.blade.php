<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — KIUQ n8n AI Automation</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 flex items-center justify-center p-4 relative overflow-hidden">
    <!-- Subtle ambient mesh gradients -->
    <div class="pointer-events-none absolute -top-32 -left-32 w-96 h-96 rounded-full bg-rose-600/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-indigo-600/25 blur-3xl"></div>

    <div class="relative w-full max-w-md">
        <div class="bg-slate-900/80 backdrop-blur-xl border border-slate-800/90 rounded-3xl shadow-2xl p-8">
            <div class="flex items-center gap-3.5 mb-7">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-rose-500 via-pink-500 to-orange-500 flex items-center justify-center shadow-lg shadow-rose-500/30 text-white font-black text-lg tracking-tight">
                    n8n
                </div>
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight text-white">KIUQ n8n Automation</h1>
                    <p class="text-xs text-slate-400">Standalone AI Workflows · Digital Media Hub</p>
                </div>
            </div>

            @if($errors->any())
                <div class="mb-5 px-4 py-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Work Email</label>
                    <input type="email" name="email" value="{{ old('email', 'soporadara@kiuq.com') }}" required autofocus
                           class="w-full px-4 py-3 rounded-xl bg-slate-950/80 border border-slate-700/80 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition"
                           placeholder="you@kiuq.com">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Password</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-3 rounded-xl bg-slate-950/80 border border-slate-700/80 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition"
                           placeholder="••••••••••">
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-400 cursor-pointer">
                        <input type="checkbox" name="remember" checked class="rounded border-slate-700 bg-slate-900 text-rose-500 focus:ring-rose-500">
                        <span>Keep me signed in</span>
                    </label>
                    <span class="text-[11px] text-emerald-400 font-semibold flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        Standalone Engine
                    </span>
                </div>

                <button type="submit"
                        class="w-full mt-2 py-3 px-4 rounded-xl bg-gradient-to-r from-rose-500 via-pink-500 to-orange-500 hover:from-rose-600 hover:to-orange-600 text-white font-bold text-sm shadow-lg shadow-rose-500/25 transition-all cursor-pointer">
                    Sign In to Automation Hub &rarr;
                </button>
            </form>
        </div>
        <p class="text-center text-[11px] text-slate-500 mt-5">
            KIUQ.COM CO., LTD &middot; Independent n8n Automation Workspace
        </p>
    </div>
</body>
</html>
