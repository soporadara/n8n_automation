<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('ai_notifications')) {
            Schema::create('ai_notifications', function (Blueprint $table) {
                $table->id();
                $table->string('severity', 20)->default('info'); // info | success | warning | critical
                $table->string('category', 32)->default('system'); // website | blog | qc | shift | ai_limit | system
                $table->string('title', 180);
                $table->text('message');
                $table->string('action_url', 500)->nullable();
                $table->string('action_label', 60)->nullable();
                $table->json('meta')->nullable();
                $table->boolean('is_read')->default(false)->index();
                $table->timestamp('created_at')->useCurrent()->index();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_notifications');
    }
};
