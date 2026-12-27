<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $guarded = ['id'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return in_array(strtolower((string) ($this->role ?? '')), ['admin', 'super_admin', 'superadmin', 'admin_digital'], true);
    }

    public function getInitialsAttribute(): string
    {
        $clean = preg_replace('/[^A-Za-z0-9\s]+/', ' ', (string) ($this->name ?: 'U'));
        $parts = array_values(array_filter(preg_split('/\s+/', trim((string) $clean)) ?: []));
        if (count($parts) >= 2) {
            return strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
        }
        return strtoupper(substr($parts[0] ?? 'U', 0, 2));
    }
}
