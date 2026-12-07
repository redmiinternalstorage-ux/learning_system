<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollegeExamQuestion extends Model
{
    protected $table = 'college_exam_questions';

    protected $fillable = [
        'exam_id', 'type', 'question', 'option_a', 'option_b', 'option_c',
        'option_d', 'correct_answer', 'marks', 'order',
    ];

    public function exam() { return $this->belongsTo(CollegeExam::class, 'exam_id'); }

    public function isMcq(): bool       { return $this->type === 'mcq'; }
    public function isBlank(): bool     { return $this->type === 'blank'; }
    public function isDescriptive(): bool { return $this->type === 'descriptive'; }
}
