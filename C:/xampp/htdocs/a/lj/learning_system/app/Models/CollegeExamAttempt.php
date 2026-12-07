<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollegeExamAttempt extends Model
{
    protected $table = 'college_exam_attempts';

    protected $fillable = [
        'exam_id', 'campus_student_id', 'started_at', 'submitted_at',
        'auto_submitted', 'total_score', 'status',
    ];

    protected $casts = [
        'started_at'    => 'datetime',
        'submitted_at'  => 'datetime',
        'auto_submitted' => 'boolean',
    ];

    public function exam()    { return $this->belongsTo(CollegeExam::class, 'exam_id'); }
    public function student() { return $this->belongsTo(CampusStudent::class, 'campus_student_id'); }
    public function answers() { return $this->hasMany(CollegeExamAnswer::class, 'attempt_id'); }

    /** Compute ranking across all attempts of the exam (score desc, submitted asc) */
    public function rank(): int
    {
        $better = static::where('exam_id', $this->exam_id)
            ->where('status', 'submitted')
            ->where(function ($q) {
                $q->where('total_score', '>', $this->total_score)
                  ->orWhere(function ($q2) {
                      $q2->where('total_score', $this->total_score)
                         ->where('submitted_at', '<', $this->submitted_at);
                  });
            })->count();
        return $better + 1;
    }
}
