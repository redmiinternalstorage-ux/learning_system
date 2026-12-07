<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Game sessions — tracks active/finished games between staff members
        if (!Schema::hasTable('staff_games')) {
            Schema::create('staff_games', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('player1_id'); // challenger
                $table->unsignedBigInteger('player2_id'); // challenged
                $table->string('game_type', 20)->default('tictactoe'); // tictactoe | sos | connect4
                $table->string('status', 20)->default('pending'); // pending | active | finished | declined
                $table->text('board_state')->nullable(); // JSON encoded board
                $table->string('current_turn', 10)->default('player1'); // player1 | player2
                $table->string('winner', 20)->nullable(); // player1 | player2 | draw | null
                $table->unsignedBigInteger('winner_id')->nullable();
                $table->timestamp('last_move_at')->nullable();
                $table->timestamps();
            });
        }

        // Staff holidays — admin-controlled per-date flags
        if (!Schema::hasTable('staff_holidays')) {
            Schema::create('staff_holidays', function (Blueprint $table) {
                $table->id();
                $table->date('holiday_date')->unique();
                $table->string('name', 150); // e.g. "Republic Day", "Diwali"
                $table->string('type', 30)->default('national'); // national | company | optional
                $table->string('color', 20)->default('rose'); // tailwind color name for calendar
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_games');
        Schema::dropIfExists('staff_holidays');
    }
};
