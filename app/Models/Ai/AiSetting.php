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

    /** @var array<string, ?string> */
    private static array $requestCache = [];
    private static ?bool $tableExists = null;

    public static function getValue(string $key, ?string $default = null): ?string
    {
        if (array_key_exists($key, self::$requestCache)) {
            return self::$requestCache[$key] ?? $default;
        }

        try {
            if (self::$tableExists === null) {
                self::$tableExists = Schema::hasTable('ai_settings');
            }
            if (! self::$tableExists) {
                return $default;
            }
            $row = static::find($key);
            self::$requestCache[$key] = $row ? $row->value : null;
            return self::$requestCache[$key] ?? $default;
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
        self::$requestCache[$key] = $value;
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
