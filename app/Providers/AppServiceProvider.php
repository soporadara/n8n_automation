<?php

namespace App\Providers;

use App\Services\N8n\AiPermissionService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Singleton so user RBAC permissions are queried at most once per HTTP request
        $this->app->singleton(AiPermissionService::class);
    }

    public function boot(): void
    {
        // High-concurrency SQLite tuning for real-time dashboard & concurrent n8n writes
        if (config('database.default') === 'sqlite') {
            try {
                DB::statement('PRAGMA journal_mode = WAL;');
                DB::statement('PRAGMA synchronous = NORMAL;');
                DB::statement('PRAGMA temp_store = MEMORY;');
                DB::statement('PRAGMA cache_size = -16000;');
                DB::statement('PRAGMA busy_timeout = 5000;');
            } catch (\Throwable) {
                // Ignore during early artisan boot or read-only environments
            }
        }
    }
}
