<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update opening balance to ₹2,00,000 for the main bank account
        DB::table('finance_accounts')
            ->where('type', 'bank')
            ->where('account_number', 'ACC-MAIN-1001')
            ->update(['balance' => 200000.00]);
    }

    public function down(): void
    {
        DB::table('finance_accounts')
            ->where('type', 'bank')
            ->where('account_number', 'ACC-MAIN-1001')
            ->update(['balance' => 100000.00]);
    }
};
