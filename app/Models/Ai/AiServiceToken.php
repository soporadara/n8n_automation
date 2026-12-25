<?php

namespace App\Models\Ai;

use Illuminate\Database\Eloquent\Model;

class AiServiceToken extends Model
{
    protected $table = 'ai_service_tokens';
    public $timestamps = false;

    protected $fillable = [
        'name', 'token_hash', 'scopes', 'revoked', 'created_by', 'last_used_at', 'created_at',
    ];

    protected $casts = [
        'scopes'       => 'array',
        'revoked'      => 'boolean',
        'last_used_at' => 'datetime',
        'created_at'   => 'datetime',
    ];

    public static function hashPlaintext(string $plain): string
    {
        return hash('sha256', $plain);
    }

    public function hasScope(string $scope): bool
    {
        $scopes = is_array($this->scopes) ? $this->scopes : [];
        return in_array('*', $scopes, true) || in_array($scope, $scopes, true);
    }
}
