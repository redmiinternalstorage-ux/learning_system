<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('technical_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('screenshot_path')->nullable();
            $table->string('page_url')->nullable();
            $table->string('browser')->nullable();
            $table->string('device_type')->nullable();
            $table->string('status', 30)->default('pending');
            $table->string('priority', 20)->default('medium');
            $table->text('admin_notes')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('solved_at')->nullable();
            $table->timestamps();
            $table->index(['status']);
            $table->index(['user_id']);
        });

        Schema::create('technical_report_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('technical_reports')->cascadeOnDelete();
            $table->string('old_status', 30)->nullable();
            $table->string('new_status', 30);
            $table->text('note')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['report_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('technical_report_updates');
        Schema::dropIfExists('technical_reports');
    }
};
