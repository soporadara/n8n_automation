<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('ai_events')) {
            Schema::create('ai_events', function (Blueprint $table) {
                $table->id();
                $table->timestamp('created_at')->useCurrent();
                $table->string('workflow', 120);
                $table->string('department', 20); // crm | digital
                $table->string('platform', 60)->nullable();
                $table->string('ref_id', 120)->nullable();
                $table->string('category', 60)->nullable();
                $table->string('sentiment', 30)->nullable();
                $table->string('urgency', 30)->nullable();
                $table->boolean('needs_human')->nullable();
                $table->boolean('qc_passed')->nullable();
                $table->json('qc_issues')->nullable();
                $table->string('status', 40); // drafted | escalated | qc_failed | error
                $table->string('model', 100)->nullable();
                $table->integer('latency_ms')->nullable();
                $table->integer('input_tokens')->nullable();
                $table->integer('output_tokens')->nullable();

                $table->index(['department', 'created_at']);
                $table->index(['status', 'created_at']);
            });
        }

        if (! Schema::hasTable('ai_drafts')) {
            Schema::create('ai_drafts', function (Blueprint $table) {
                $table->id();
                $table->string('draft_type', 30); // crm_reply | listing
                $table->string('department', 20); // crm | digital
                $table->string('platform', 60)->nullable();
                $table->string('source_type', 60)->nullable(); // website_inquiry | email_message | product | external
                $table->string('source_ref', 120)->index();
                $table->unsignedBigInteger('card_id')->nullable()->index();
                $table->unsignedBigInteger('ai_event_id')->nullable()->index();
                $table->string('author_user_id', 64)->nullable();
                $table->string('customer_name', 150)->nullable();
                $table->text('customer_message')->nullable();
                $table->string('status', 30)->default('ai_draft')->index(); // ai_draft | escalated | approved | edited_approved | rejected
                $table->string('category', 60)->nullable();
                $table->string('sentiment', 30)->nullable();
                $table->string('urgency', 30)->nullable();
                $table->boolean('needs_human')->default(false);
                $table->text('reasons')->nullable();
                $table->json('payload')->nullable();
                $table->longText('draft_content')->nullable();
                $table->longText('final_content')->nullable();
                $table->string('reviewed_by', 64)->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('ai_reviews')) {
            Schema::create('ai_reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('event_id')->nullable()->constrained('ai_events')->nullOnDelete();
                $table->foreignId('draft_id')->nullable()->constrained('ai_drafts')->nullOnDelete();
                $table->string('reviewer_id', 64);
                $table->string('decision', 20); // approved | edited | rejected
                $table->text('reason')->nullable();
                $table->timestamp('reviewed_at')->useCurrent();
                $table->index(['decision', 'reviewed_at']);
            });
        }

        if (! Schema::hasTable('ai_audit_log')) {
            Schema::create('ai_audit_log', function (Blueprint $table) {
                $table->id();
                $table->timestamp('created_at')->useCurrent();
                $table->string('actor_id', 64);
                $table->string('actor_role', 80)->nullable();
                $table->string('action', 120);
                $table->string('resource', 80)->nullable();
                $table->string('resource_id', 120)->nullable();
                $table->string('ip', 64)->nullable();
                $table->json('detail')->nullable();
                $table->index(['actor_id', 'created_at']);
                $table->index(['action', 'created_at']);
            });
        }

        if (! Schema::hasTable('ai_settings')) {
            Schema::create('ai_settings', function (Blueprint $table) {
                $table->string('key', 100)->primary();
                $table->text('value')->nullable();
                $table->string('updated_by', 64)->nullable();
                $table->timestamp('updated_at')->useCurrent();
            });
        }

        // Enforce append-only immutability on ai_audit_log at the DB engine level
        $driver = DB::getDriverName();
        if ($driver === 'sqlite') {
            DB::unprepared('DROP TRIGGER IF EXISTS ai_audit_log_no_update');
            DB::unprepared('DROP TRIGGER IF EXISTS ai_audit_log_no_delete');
            DB::unprepared("
                CREATE TRIGGER ai_audit_log_no_update
                BEFORE UPDATE ON ai_audit_log
                BEGIN
                    SELECT RAISE(ABORT, 'ai_audit_log is append-only');
                END;
            ");
            DB::unprepared("
                CREATE TRIGGER ai_audit_log_no_delete
                BEFORE DELETE ON ai_audit_log
                BEGIN
                    SELECT RAISE(ABORT, 'ai_audit_log is append-only');
                END;
            ");
        } elseif ($driver === 'mysql' || $driver === 'mariadb') {
            DB::unprepared('DROP TRIGGER IF EXISTS ai_audit_log_no_update');
            DB::unprepared('DROP TRIGGER IF EXISTS ai_audit_log_no_delete');
            DB::unprepared("
                CREATE TRIGGER ai_audit_log_no_update
                BEFORE UPDATE ON ai_audit_log
                FOR EACH ROW
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'ai_audit_log is append-only';
            ");
            DB::unprepared("
                CREATE TRIGGER ai_audit_log_no_delete
                BEFORE DELETE ON ai_audit_log
                FOR EACH ROW
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'ai_audit_log is append-only';
            ");
        } elseif ($driver === 'pgsql') {
            DB::unprepared("
                CREATE OR REPLACE FUNCTION ai_audit_log_immutable() RETURNS trigger AS \$\$
                BEGIN RAISE EXCEPTION 'ai_audit_log is append-only'; END; \$\$ LANGUAGE plpgsql;
            ");
            DB::unprepared('DROP TRIGGER IF EXISTS ai_audit_log_no_change ON ai_audit_log');
            DB::unprepared("
                CREATE TRIGGER ai_audit_log_no_change
                BEFORE UPDATE OR DELETE ON ai_audit_log
                FOR EACH ROW EXECUTE FUNCTION ai_audit_log_immutable();
            ");
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();
        if ($driver === 'sqlite' || $driver === 'mysql' || $driver === 'mariadb') {
            DB::unprepared('DROP TRIGGER IF EXISTS ai_audit_log_no_update');
            DB::unprepared('DROP TRIGGER IF EXISTS ai_audit_log_no_delete');
        } elseif ($driver === 'pgsql') {
            DB::unprepared('DROP TRIGGER IF EXISTS ai_audit_log_no_change ON ai_audit_log');
            DB::unprepared('DROP FUNCTION IF EXISTS ai_audit_log_immutable()');
        }

        Schema::dropIfExists('ai_settings');
        Schema::dropIfExists('ai_audit_log');
        Schema::dropIfExists('ai_reviews');
        Schema::dropIfExists('ai_drafts');
        Schema::dropIfExists('ai_events');
    }
};
