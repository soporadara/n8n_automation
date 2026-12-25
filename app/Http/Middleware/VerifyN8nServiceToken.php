<?php

namespace App\Http\Middleware;

use App\Models\Ai\AiAuditLog;
use App\Models\Ai\AiServiceToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyN8nServiceToken
{
    public function handle(Request $request, Closure $next, ?string $requiredScope = null): Response
    {
        $plain = $request->bearerToken() ?: (string) $request->header('X-Service-Token', '');

        if ($plain === '') {
            AiAuditLog::record('anonymous', 'service_token.missing', 'api', $request->path(), ['scope' => $requiredScope]);
            return response()->json(['success' => false, 'message' => 'Missing service token.'], 401);
        }

        $hash = AiServiceToken::hashPlaintext($plain);
        $token = AiServiceToken::where('token_hash', $hash)->where('revoked', false)->first();

        if (! $token) {
            AiAuditLog::record('anonymous', 'service_token.invalid', 'api', $request->path(), ['scope' => $requiredScope]);
            return response()->json(['success' => false, 'message' => 'Invalid or revoked service token.'], 401);
        }

        if ($requiredScope !== null && $requiredScope !== '' && ! $token->hasScope($requiredScope)) {
            AiAuditLog::record('token:' . $token->name, 'service_token.scope_denied', 'api', $request->path(), ['required_scope' => $requiredScope]);
            return response()->json(['success' => false, 'message' => 'Service token lacks required scope: ' . $requiredScope], 403);
        }

        $token->forceFill(['last_used_at' => now()])->save();
        $request->attributes->set('n8n_service_token', $token);

        return $next($request);
    }
}
