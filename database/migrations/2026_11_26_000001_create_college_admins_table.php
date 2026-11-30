<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public bool $withinTransaction = false;

    public function up(): void
    {
        // College Admin accounts — one per college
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
                $table->enum('status', ['active', 'inactive', 'pending'])->default('pending');
                $table->text('notes')->nullable();
                $table->rememberToken();
                $table->timestamps();
            });
        }

        // Add college_admin_id to campus_students — only if not already there
        if (Schema::hasTable('campus_students') && !Schema::hasColumn('campus_students', 'college_admin_id')) {
            Schema::table('campus_students', function (Blueprint $table) {
                $table->foreignId('college_admin_id')->nullable()->after('approved_by')
                      ->constrained('college_admins')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('campus_students') && Schema::hasColumn('campus_students', 'college_admin_id')) {
            Schema::table('campus_students', function (Blueprint $table) {
                try { $table->dropForeign(['college_admin_id']); } catch(\Throwable $e) {}
                $table->dropColumn('college_admin_id');
            });
        }
        Schema::dropIfExists('college_admins');
    }
};
