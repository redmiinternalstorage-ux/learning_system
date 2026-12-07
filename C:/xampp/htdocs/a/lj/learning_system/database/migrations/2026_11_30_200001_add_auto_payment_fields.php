<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('finance_transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('finance_transactions', 'category')) {
                $table->string('category', 60)->nullable()->after('notes');
            }
            if (!Schema::hasColumn('finance_transactions', 'is_scheduled')) {
                $table->boolean('is_scheduled')->default(false)->after('category');
            }
            if (!Schema::hasColumn('finance_transactions', 'scheduled_at')) {
                $table->timestamp('scheduled_at')->nullable()->after('is_scheduled');
            }
            if (!Schema::hasColumn('finance_transactions', 'schedule_type')) {
                $table->string('schedule_type', 20)->nullable()->after('scheduled_at');
            }
            if (!Schema::hasColumn('finance_transactions', 'receipt_number')) {
                $table->string('receipt_number', 50)->nullable()->after('schedule_type');
            }
        });
    }

    public function down(): void {
        Schema::table('finance_transactions', function (Blueprint $table) {
            foreach (['category','is_scheduled','scheduled_at','schedule_type','receipt_number'] as $col) {
                if (Schema::hasColumn('finance_transactions', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
