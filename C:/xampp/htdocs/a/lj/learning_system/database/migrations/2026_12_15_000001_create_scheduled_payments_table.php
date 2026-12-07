<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('scheduled_payments')) {
            return;
        }

        Schema::create('scheduled_payments', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);                    // Payment Name
            $table->decimal('amount', 12, 2);               // Amount (INR)
            $table->unsignedTinyInteger('day_of_month');   // Day of month (1-28)
            $table->string('payment_time', 5);             // HH:MM (IST)
            $table->string('recipient', 150);              // Recipient
            $table->string('description', 255)->nullable();// Description
            $table->string('category', 60)->default('general');
            $table->boolean('recurring')->default(true);   // Recurring yes/no
            $table->boolean('is_active')->default(true);
            $table->date('next_run_date')->nullable();
            $table->timestamp('last_run_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['is_active', 'day_of_month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scheduled_payments');
    }
};
