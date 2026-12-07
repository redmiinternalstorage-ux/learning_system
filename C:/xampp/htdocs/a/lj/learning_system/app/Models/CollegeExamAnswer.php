<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollegeExamAnswer extends Model
{
    protected $table = 'college_exam_answers';

    protected $fillable = [
        'attempt_id', 'question_id', 'answer_text', 'selected_option',
        'is_correct', 'marks_awarded',
    ];

    public function attempt()  { return $this->belongsTo(CollegeExamAttempt::class, 'attempt_id'); }
    public function question() { return $this->belongsTo(CollegeExamQuestion::class, 'question_id'); }
}
