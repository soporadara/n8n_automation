<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Ai\AiAuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('n8n.dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = strtolower(trim($credentials['email']));
        $throttleKey = 'login:' . sha1($email . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()
                ->withErrors(['email' => "Too many login attempts. Try again in {$seconds} seconds."])
                ->onlyInput('email');
        }

        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if ($user && ! $user->is_active) {
            AiAuditLog::record((string) $user->id, 'auth.login_blocked_suspended', 'user', (string) $user->id, ['email' => $email]);
            return back()
                ->withErrors(['email' => 'This account is suspended. Please contact your administrator.'])
                ->onlyInput('email');
        }

        if ($user && $user->locked_until && now()->lessThan($user->locked_until)) {
            $mins = max(1, (int) now()->diffInMinutes($user->locked_until, false));
            return back()
                ->withErrors(['email' => "Account temporarily locked due to failed logins. Retry in ~{$mins} min or ask admin to unlock."])
                ->onlyInput('email');
        }

        if ($user && Hash::check($credentials['password'], (string) $user->password)) {
            RateLimiter::clear($throttleKey);
            $user->forceFill([
                'failed_login_count' => 0,
                'locked_until'       => null,
                'last_login_at'      => now(),
                'last_login_ip'      => $request->ip(),
            ])->save();

            Auth::login($user, $request->boolean('remember', true));
            $request->session()->regenerate();

            AiAuditLog::record((string) $user->id, 'auth.login_success', 'user', (string) $user->id, ['ip' => $request->ip()]);

            return redirect()->intended(route('n8n.dashboard'));
        }

        RateLimiter::hit($throttleKey, 60);

        if ($user) {
            $fails = ((int) ($user->failed_login_count ?? 0)) + 1;
            $updates = ['failed_login_count' => $fails];
            if ($fails >= 5) {
                $updates['locked_until'] = now()->addMinutes(5);
                app(\App\Services\N8n\RealtimeNotificationService::class)->notify(
                    'warning',
                    'security',
                    '🔒 Account Auto-Locked (5 Failed Logins)',
                    "Account {$user->email} was temporarily locked for 5 minutes after {$fails} failed login attempts from IP {$request->ip()}.",
                    '/n8n/access',
                    'Review Security'
                );
            }
            $user->forceFill($updates)->save();
            AiAuditLog::record((string) $user->id, 'auth.login_failed', 'user', (string) $user->id, ['failed_count' => $fails, 'ip' => $request->ip()]);
        } else {
            AiAuditLog::record('guest', 'auth.login_failed', 'user', $email, ['ip' => $request->ip()]);
        }

        return back()
            ->withErrors(['email' => 'Invalid email or password.'])
            ->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            AiAuditLog::record((string) Auth::id(), 'auth.logout', 'user', (string) Auth::id(), ['ip' => $request->ip()]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
