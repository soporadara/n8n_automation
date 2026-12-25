<?php

namespace App\Models\Ai;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class AiSetting extends Model
{
    protected $table = 'ai_settings';
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['key', 'value', 'updated_by', 'updated_at'];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        try {
            if (! Schema::hasTable('ai_settings')) {
                return $default;
            }
            $row = static::find($key);
            return $row ? $row->value : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    public static function setValue(string $key, ?string $value, string $actorId = 'system'): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'updated_by' => $actorId, 'updated_at' => now()]
        );
    }

    public static function isAutomationEnabled(): bool
    {
        // Env kill switch has top priority if explicitly false when no DB override is set
        $dbVal = static::getValue('ai_automation_enabled');
        if ($dbVal !== null) {
            return in_array(strtolower(trim($dbVal)), ['1', 'true', 'yes', 'on'], true);
        }

        return (bool) config('services.n8n.enabled', false);
    }
}
