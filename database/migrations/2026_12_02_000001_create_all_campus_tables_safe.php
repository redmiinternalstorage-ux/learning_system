<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Safe idempotent migration — creates ALL campus/college tables if missing.
 * Uses IF NOT EXISTS logic so it is 100% safe to run on any environment
 * regardless of what previous migrations did or didn't do.
 * No $withinTransaction flag — standard Laravel migration.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── 1. campus_domains ─────────────────────────────────────
        if (!Schema::hasTable('campus_domains')) {
            Schema::create('campus_domains', function (Blueprint $table) {
                $table->id();
                $table->string('domain')->unique();
                $table->string('college_name');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
            Log::info('[migration] Created table: campus_domains');
        }

        // ── 2. college_admins ─────────────────────────────────────
        if (!Schema::hasTable('college_admins')) {
            Schema::create('college_admins', function (Blueprint $table) {
                $table->id();
                $table->string('college_name');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('phone')->nullable();
                $table->string('address')->nullable();
                $table->string('website')->nullable();
                $table->string('logo')->nullable();
                $table->string('contact_person')->nullable();
                $table->string('domain')->nullable();
                $table->string('status')->default('pending'); // active / inactive / pending
                $table->text('notes')->nullable();
                $table->rememberToken();
                $table->timestamps();
            });
            Log::info('[migration] Created table: college_admins');
        }

        // ── 3. campus_students ────────────────────────────────────
        if (!Schema::hasTable('campus_students')) {
            Schema::create('campus_students', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('college_email')->unique();
                $table->string('password');
                $table->string('college_name')->nullable();
                $table->string('student_id')->nullable();
                $table->string('department')->nullable();
                $table->string('semester')->nullable();
                $table->string('phone')->nullable();
                $table->string('status')->default('pending'); // pending / approved / rejected
                $table->text('rejection_reason')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->string('otp')->nullable();
                $table->timestamp('otp_expires_at')->nullable();
                $table->boolean('email_verified')->default(false);
                $table->unsignedBigInteger('college_admin_id')->nullable();
                $table->rememberToken();
                $table->timestamps();
            });
            Log::info('[migration] Created table: campus_students');
        }

        // ── 3a. Add college_admin_id if campus_students already existed without it
        if (Schema::hasTable('campus_students') && !Schema::hasColumn('campus_students', 'college_admin_id')) {
            Schema::table('campus_students', function (Blueprint $table) {
                $table->unsignedBigInteger('college_admin_id')->nullable()->after('approved_by');
            });
            Log::info('[migration] Added column: campus_students.college_admin_id');
        }

        // ── 3b. Add approved_by if missing (some envs may not have it)
        if (Schema::hasTable('campus_students') && !Schema::hasColumn('campus_students', 'approved_by')) {
            Schema::table('campus_students', function (Blueprint $table) {
                $table->unsignedBigInteger('approved_by')->nullable()->after('approved_at');
            });
            Log::info('[migration] Added column: campus_students.approved_by');
        }

        // ── 4. campus_enrollments ─────────────────────────────────
        if (!Schema::hasTable('campus_enrollments')) {
            Schema::create('campus_enrollments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('campus_student_id');
                $table->unsignedBigInteger('course_id');
                $table->integer('progress')->default(0);
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
                $table->unique(['campus_student_id', 'course_id']);
            });
            Log::info('[migration] Created table: campus_enrollments');
        }

        // ── 5. user_notifications ─────────────────────────────────
        if (!Schema::hasTable('user_notifications')) {
            Schema::create('user_notifications', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->string('type')->default('info');
                $table->string('title');
                $table->text('message');
                $table->string('icon')->default('fa-bell');
                $table->string('color')->default('emerald');
                $table->string('link')->nullable();
                $table->boolean('is_read')->default(false);
                $table->timestamp('read_at')->nullable();
                $table->unsignedBigInteger('sent_by')->nullable();
                $table->timestamps();
                $table->index(['user_id', 'is_read']);
            });
            Log::info('[migration] Created table: user_notifications');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('campus_enrollments');
        Schema::dropIfExists('campus_students');
        Schema::dropIfExists('campus_domains');
        Schema::dropIfExists('college_admins');
        Schema::dropIfExists('user_notifications');
    }
};
