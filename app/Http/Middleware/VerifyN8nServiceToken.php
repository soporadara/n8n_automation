<?php

namespace App\Http\Middleware;

use App\Models\Ai\AiAuditLog;
use App\Models\Ai\AiServiceToken;
use App\Services\N8n\RealtimeNotificationService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class VerifyN8nServiceToken
{
    public function handle(Request $request, Closure $next, ?string $requiredScope = null): Response
    {
        $rateKey = 'api-token-fail:' . sha1((string) $request->ip());
        if (RateLimiter::tooManyAttempts($rateKey, 25)) {
            $retry = RateLimiter::availableIn($rateKey);
            return response()->json([
                'success' => false,
                'message' => "Too many invalid API token attempts. Retry in {$retry}s.",
            ], 429);
        }

        $plain = $request->bearerToken() ?: (string) $request->header('X-Service-Token', '');

        if ($plain === '') {
            RateLimiter::hit($rateKey, 60);
            AiAuditLog::record('anonymous', 'service_token.missing', 'api', $request->path(), ['scope' => $requiredScope, 'ip' => $request->ip()]);
            return response()->json(['success' => false, 'message' => 'Missing service token.'], 401);
        }

        $hash = AiServiceToken::hashPlaintext($plain);
        $token = AiServiceToken::where('token_hash', $hash)->where('revoked', false)->first();

        if (! $token || ! hash_equals((string) $token->token_hash, $hash)) {
            RateLimiter::hit($rateKey, 60);
            AiAuditLog::record('anonymous', 'service_token.invalid', 'api', $request->path(), ['scope' => $requiredScope, 'ip' => $request->ip()]);
            if (RateLimiter::attempts($rateKey) === 10) {
                app(RealtimeNotificationService::class)->notify(
                    'warning',
                    'security',
                    '🛡️ Repeated Invalid API Token Attempts',
                    "Detected 10 invalid n8n API token requests from IP {$request->ip()} on /{$request->path()}.",
                    '/n8n/audit-log',
                    'Inspect Audit Log'
                );
            }
            return response()->json(['success' => false, 'message' => 'Invalid or revoked service token.'], 401);
        }

        if ($requiredScope !== null && $requiredScope !== '' && ! $token->hasScope($requiredScope)) {
            AiAuditLog::record('token:' . $token->name, 'service_token.scope_denied', 'api', $request->path(), ['required_scope' => $requiredScope, 'ip' => $request->ip()]);
            return response()->json(['success' => false, 'message' => 'Service token lacks required scope: ' . $requiredScope], 403);
        }

        RateLimiter::clear($rateKey);
        $token->forceFill(['last_used_at' => now()])->save();
        $request->attributes->set('n8n_service_token', $token);

        return $next($request);
    }
}
