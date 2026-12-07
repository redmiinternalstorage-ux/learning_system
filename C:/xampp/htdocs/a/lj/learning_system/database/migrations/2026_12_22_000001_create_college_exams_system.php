<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('college_exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('college_admin_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('subject')->nullable();
            $table->text('description')->nullable();
            $table->date('exam_date');
            $table->time('start_time');
            $table->unsignedSmallInteger('duration_minutes')->default(60);
            $table->unsignedInteger('total_marks')->default(100);
            $table->string('status', 30)->default('scheduled'); // scheduled|live|closed|results_progress|results_published
            $table->string('faculty_name')->nullable();   // Shikshak / Faculty
            $table->string('principal_name')->nullable();
            $table->timestamp('live_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamp('results_published_at')->nullable();
            $table->timestamps();
            $table->index(['college_admin_id', 'status']);
        });

        Schema::create('college_exam_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('college_exams')->cascadeOnDelete();
            $table->string('type', 20); // mcq | blank | descriptive
            $table->text('question');
            $table->string('option_a')->nullable();
            $table->string('option_b')->nullable();
            $table->string('option_c')->nullable();
            $table->string('option_d')->nullable();
            $table->text('correct_answer')->nullable();  // a/b/c/d for mcq, text for blank, model answer for descriptive
            $table->unsignedInteger('marks')->default(1);
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });

        Schema::create('college_exam_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('college_exams')->cascadeOnDelete();
            $table->foreignId('campus_student_id')->constrained('campus_students')->cascadeOnDelete();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->boolean('auto_submitted')->default(false);
            $table->unsignedInteger('total_score')->default(0);
            $table->string('status', 20)->default('in_progress'); // in_progress | submitted
            $table->timestamps();
            $table->unique(['exam_id', 'campus_student_id']);
        });

        Schema::create('college_exam_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('college_exam_attempts')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('college_exam_questions')->cascadeOnDelete();
            $table->text('answer_text')->nullable();     // descriptive answer / blank answer
            $table->string('selected_option', 2)->nullable(); // a/b/c/d
            $table->boolean('is_correct')->default(false);
            $table->unsignedInteger('marks_awarded')->default(0);
            $table->timestamps();
            $table->unique(['attempt_id', 'question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('college_exam_answers');
        Schema::dropIfExists('college_exam_attempts');
        Schema::dropIfExists('college_exam_questions');
        Schema::dropIfExists('college_exams');
    }
};
