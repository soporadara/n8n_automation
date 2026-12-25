<?php

namespace App\Models\Ai;

use Illuminate\Database\Eloquent\Model;

class AiAuditLog extends Model
{
    protected $table = 'ai_audit_log';
    public $timestamps = false;

    protected $fillable = [
        'created_at', 'actor_id', 'actor_role', 'action',
        'resource', 'resource_id', 'ip', 'detail',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'detail'     => 'array',
    ];

    protected static function booted(): void
    {
        static::updating(function () {
            throw new \RuntimeException('ai_audit_log is append-only');
        });
        static::deleting(function () {
            throw new \RuntimeException('ai_audit_log is append-only');
        });
    }

    public static function record(
        string $actorId,
        string $action,
        ?string $resource = null,
        ?string $resourceId = null,
        array $detail = [],
        ?string $actorRole = null,
        ?string $ip = null
    ): self {
        return self::create([
            'created_at'  => now(),
            'actor_id'    => $actorId,
            'actor_role'  => $actorRole,
            'action'      => $action,
            'resource'    => $resource,
            'resource_id' => $resourceId,
            'ip'          => $ip ?? (request()?->ip()),
            'detail'      => $detail,
        ]);
    }
}
