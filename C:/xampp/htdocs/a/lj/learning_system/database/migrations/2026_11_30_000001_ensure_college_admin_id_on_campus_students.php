<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Idempotent migration — safely ensures college_admin_id column exists
 * on campus_students. Safe to run multiple times on any environment.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('campus_students')) {
            return; // campus tables migration hasn't run yet — skip
        }

        if (Schema::hasColumn('campus_students', 'college_admin_id')) {
            return; // already exists — nothing to do
        }

        // college_admins table must exist before adding FK
        if (!Schema::hasTable('college_admins')) {
            // Add without FK constraint as fallback
            Schema::table('campus_students', function (Blueprint $table) {
                $table->unsignedBigInteger('college_admin_id')->nullable()->after('approved_by');
            });
            return;
        }

        Schema::table('campus_students', function (Blueprint $table) {
            $table->foreignId('college_admin_id')->nullable()->after('approved_by')
                  ->constrained('college_admins')->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('campus_students')) {
            return;
        }
        if (!Schema::hasColumn('campus_students', 'college_admin_id')) {
            return;
        }

        Schema::table('campus_students', function (Blueprint $table) {
            try { $table->dropForeign(['college_admin_id']); } catch (\Throwable $e) {}
            $table->dropColumn('college_admin_id');
        });
    }
};
