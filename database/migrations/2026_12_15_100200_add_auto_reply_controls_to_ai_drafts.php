<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ai_drafts')) {
            Schema::table('ai_drafts', function (Blueprint $table) {
                if (! Schema::hasColumn('ai_drafts', 'auto_reply_paused')) {
                    $table->boolean('auto_reply_paused')->default(false)->after('needs_human');
                }
                if (! Schema::hasColumn('ai_drafts', 'customer_email')) {
                    $table->string('customer_email', 190)->nullable()->after('customer_name');
                }
                if (! Schema::hasColumn('ai_drafts', 'subject')) {
                    $table->string('subject', 255)->nullable()->after('customer_email');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('ai_drafts')) {
            Schema::table('ai_drafts', function (Blueprint $table) {
                $cols = array_filter(['auto_reply_paused', 'customer_email', 'subject'], fn ($c) => Schema::hasColumn('ai_drafts', $c));
                if (! empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
