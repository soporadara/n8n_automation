<?php

namespace App\Services\N8n;

use App\Models\Ai\AiAuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AiPermissionService
{
    /** @var array<string, array<int, string>> */
    private array $permCache = [];

    /**
     * Deny-by-default permission check backed by v_ai_user_permissions.
     */
    public function can(?User $user, string $permission): bool
    {
        return in_array($permission, $this->permissionsFor($user), true);
    }

    /**
     * Check whether user has at least one of the listed permissions.
     */
    public function canAny(?User $user, array $permissions): bool
    {
        if (empty($permissions)) {
            return false;
        }
        return count(array_intersect($permissions, $this->permissionsFor($user))) > 0;
    }

    /**
     * Return all active permission codes for a user (memoized per request).
     */
    public function permissionsFor(?User $user): array
    {
        if (! $user || ! $user->is_active) {
            return [];
        }

        $key = (string) $user->id;
        if (array_key_exists($key, $this->permCache)) {
            return $this->permCache[$key];
        }

        try {
            $perms = DB::table('v_ai_user_permissions')
                ->where('user_id', $key)
                ->distinct()
                ->pluck('permission')
                ->all();
            return $this->permCache[$key] = $perms;
        } catch (\Throwable $e) {
            return $this->permCache[$key] = [];
        }
    }

    /**
     * Return active role names for a user.
     */
    public function rolesFor(?User $user): array
    {
        if (! $user || ! $user->is_active) {
            return [];
        }

        try {
            if (! Schema::hasTable('ai_user_roles')) {
                return [];
            }

            return DB::table('ai_user_roles as ur')
                ->join('ai_roles as r', 'r.id', '=', 'ur.role_id')
                ->where('ur.user_id', (string) $user->id)
                ->where(function ($q) {
                    $q->whereNull('ur.expires_at')->orWhere('ur.expires_at', '>', now());
                })
                ->pluck('r.name')
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Whether a user can see the main "n8n" sidebar menu at all.
     */
    public function canAccessN8nMenu(?User $user): bool
    {
        return ! empty($this->permissionsFor($user));
    }

    /**
     * Maker != checker rule:
     * - A user must NEVER approve their own work.
     * - For Digital Media Production A / B staff, cross-review enforces v_ai_cross_reviewers (Team A <-> Team B)
     *   unless the reviewer is super_admin or digital_supervisor outside Production A/B (e.g. Somalika).
     */
    public function canReviewWork(User $reviewer, ?string $authorUserId, string $department = 'digital'): array
    {
        $reviewerId = (string) $reviewer->id;

        if ($authorUserId !== null && $authorUserId !== '' && $authorUserId === $reviewerId) {
            return ['allowed' => false, 'reason' => 'You cannot approve or review your own work (maker != checker policy).'];
        }

        if ($department === 'digital' && $authorUserId !== null && $authorUserId !== '') {
            $authorStaff = DB::table('ai_staff')->where('user_id', $authorUserId)->first();
            $reviewerStaff = DB::table('ai_staff')->where('user_id', $reviewerId)->first();

            if (
                $authorStaff
                && $reviewerStaff
                && in_array($authorStaff->team, ['Production A', 'Production B'], true)
                && in_array($reviewerStaff->team, ['Production A', 'Production B'], true)
            ) {
                $isCross = DB::table('v_ai_cross_reviewers')
                    ->where('author', $authorUserId)
                    ->where('reviewer', $reviewerId)
                    ->exists();

                if (! $isCross) {
                    return ['allowed' => false, 'reason' => 'Cross-squad QC required: Production A and Production B must review each other\'s work.'];
                }
            }
        }

        return ['allowed' => true, 'reason' => null];
    }

    /**
     * Record a permission denial in ai_audit_log.
     */
    public function logDenial(?User $user, string $permission, string $resource = 'route'): void
    {
        try {
            if (! Schema::hasTable('ai_audit_log')) {
                return;
            }
            $roles = $user ? implode(',', $this->rolesFor($user)) : 'guest';
            AiAuditLog::record(
                $user ? (string) $user->id : 'guest',
                'permission.denied',
                $resource,
                request()?->path(),
                ['required_permission' => $permission, 'method' => request()?->method()],
                $roles ?: null
            );
        } catch (\Throwable $e) {
            // Do not mask 403 response if audit log fails
        }
    }
}
