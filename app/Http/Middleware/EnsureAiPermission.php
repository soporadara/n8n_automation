<?php

namespace App\Http\Middleware;

use App\Services\N8n\AiPermissionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAiPermission
{
    public function __construct(private readonly AiPermissionService $permissions)
    {
    }

    /**
     * Accept one or more pipe-separated permissions (OR logic):
     * e.g. ->middleware('ai.perm:crm.stats.view|digital.stats.view')
     */
    public function handle(Request $request, Closure $next, string $permissionList): Response
    {
        $user = $request->user();
        $required = array_values(array_filter(array_map('trim', explode('|', $permissionList))));

        if (! $this->permissions->canAny($user, $required)) {
            $this->permissions->logDenial($user, $permissionList, 'n8n_ui');
            abort(403, 'Access denied: missing required n8n AI permission (' . $permissionList . ').');
        }

        return $next($request);
    }
}
