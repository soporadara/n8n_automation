<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('ai_roles')) {
            Schema::create('ai_roles', function (Blueprint $table) {
                $table->id();
                $table->string('name', 80)->unique();
                $table->string('department', 20); // admin | crm | digital | qc
                $table->text('description')->nullable();
            });
        }

        if (! Schema::hasTable('ai_permissions')) {
            Schema::create('ai_permissions', function (Blueprint $table) {
                $table->id();
                $table->string('code', 100)->unique();
                $table->text('description')->nullable();
            });
        }

        if (! Schema::hasTable('ai_role_permissions')) {
            Schema::create('ai_role_permissions', function (Blueprint $table) {
                $table->foreignId('role_id')->constrained('ai_roles')->cascadeOnDelete();
                $table->foreignId('permission_id')->constrained('ai_permissions')->cascadeOnDelete();
                $table->primary(['role_id', 'permission_id']);
            });
        }

        if (! Schema::hasTable('ai_user_roles')) {
            Schema::create('ai_user_roles', function (Blueprint $table) {
                $table->string('user_id', 64);
                $table->foreignId('role_id')->constrained('ai_roles')->cascadeOnDelete();
                $table->string('granted_by', 64);
                $table->timestamp('granted_at')->useCurrent();
                $table->timestamp('expires_at')->nullable();
                $table->primary(['user_id', 'role_id']);
                $table->index(['user_id', 'expires_at']);
            });
        }

        if (! Schema::hasTable('ai_staff')) {
            Schema::create('ai_staff', function (Blueprint $table) {
                $table->string('user_id', 64)->primary();
                $table->string('staff_key', 64)->nullable()->unique();
                $table->string('display_name', 120);
                $table->string('department', 20); // exec | crm | digital | admin
                $table->string('team', 80)->nullable();
                $table->string('squad', 40)->nullable();
                $table->string('reports_to', 64)->nullable();
                $table->json('platform_owner')->nullable();
                $table->json('skills')->nullable();
            });
        }

        if (! Schema::hasTable('ai_service_tokens')) {
            Schema::create('ai_service_tokens', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100)->unique();
                $table->string('token_hash', 128)->index();
                $table->json('scopes')->nullable();
                $table->boolean('revoked')->default(false);
                $table->string('created_by', 64)->nullable();
                $table->timestamp('last_used_at')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }

        // Cross-DB compatible views matching All_update/kiuq-n8n/db/schema.sql
        $driver = DB::getDriverName();
        DB::statement('DROP VIEW IF EXISTS v_ai_user_permissions');
        if ($driver === 'sqlite') {
            DB::statement("
                CREATE VIEW v_ai_user_permissions AS
                SELECT ur.user_id, p.code AS permission
                FROM ai_user_roles ur
                JOIN ai_role_permissions rp ON rp.role_id = ur.role_id
                JOIN ai_permissions p ON p.id = rp.permission_id
                WHERE ur.expires_at IS NULL OR ur.expires_at > CURRENT_TIMESTAMP
            ");
        } else {
            DB::statement("
                CREATE VIEW v_ai_user_permissions AS
                SELECT ur.user_id, p.code AS permission
                FROM ai_user_roles ur
                JOIN ai_role_permissions rp ON rp.role_id = ur.role_id
                JOIN ai_permissions p ON p.id = rp.permission_id
                WHERE ur.expires_at IS NULL OR ur.expires_at > NOW()
            ");
        }

        DB::statement('DROP VIEW IF EXISTS v_ai_cross_reviewers');
        DB::statement("
            CREATE VIEW v_ai_cross_reviewers AS
            SELECT a.user_id AS author, b.user_id AS reviewer
            FROM ai_staff a
            JOIN ai_staff b
              ON a.department = 'digital' AND b.department = 'digital'
             AND a.team IN ('Production A', 'Production B')
             AND b.team IN ('Production A', 'Production B')
             AND a.team <> b.team
        ");
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_ai_cross_reviewers');
        DB::statement('DROP VIEW IF EXISTS v_ai_user_permissions');
        Schema::dropIfExists('ai_service_tokens');
        Schema::dropIfExists('ai_staff');
        Schema::dropIfExists('ai_user_roles');
        Schema::dropIfExists('ai_role_permissions');
        Schema::dropIfExists('ai_permissions');
        Schema::dropIfExists('ai_roles');
    }
};
