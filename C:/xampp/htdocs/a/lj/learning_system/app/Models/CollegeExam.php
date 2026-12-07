<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class CollegeExam extends Model
{
    protected $table = 'college_exams';

    protected $fillable = [
        'college_admin_id', 'title', 'subject', 'description', 'exam_date',
        'start_time', 'duration_minutes', 'total_marks', 'status',
        'faculty_name', 'principal_name', 'live_at', 'closed_at', 'results_published_at',
    ];

    protected $casts = [
        'exam_date' => 'date',
        'live_at'   => 'datetime',
        'closed_at' => 'datetime',
        'results_published_at' => 'datetime',
    ];

    public static array $statuses = [
        'scheduled'         => ['label' => 'Upcoming',        'badge' => 'bg-amber-50 text-amber-800 border-amber-200',    'icon' => 'fa-calendar-plus'],
        'live'              => ['label' => 'Live Now',        'badge' => 'bg-emerald-50 text-emerald-800 border-emerald-200','icon' => 'fa-tower-broadcast'],
        'closed'            => ['label' => 'Closed',          'badge' => 'bg-slate-50 text-slate-700 border-slate-200',   'icon' => 'fa-lock'],
        'results_progress'  => ['label' => 'Results In Progress', 'badge' => 'bg-blue-50 text-blue-800 border-blue-200',   'icon' => 'fa-spinner'],
        'results_published' => ['label' => 'Results Published','badge' => 'bg-violet-50 text-violet-800 border-violet-200','icon' => 'fa-trophy'],
    ];

    public function college()   { return $this->belongsTo(CollegeAdmin::class, 'college_admin_id'); }
    public function questions() { return $this->hasMany(CollegeExamQuestion::class, 'exam_id')->orderBy('order'); }
    public function attempts() { return $this->hasMany(CollegeExamAttempt::class, 'exam_id'); }

    /** Exam start & end timestamps (IST-aware via server tz config) */
    public function startAt(): Carbon
    {
        $s = Carbon::parse($this->exam_date->format('Y-m-d') . ' ' . $this->start_time);
        return $s;
    }

    public function endAt(): Carbon
    {
        return $this->startAt()->copy()->addMinutes((int)$this->duration_minutes);
    }

    public function isLive(): bool
    {
        $now = now();
        return $now->gte($this->startAt()) && $now->lt($this->endAt());
    }

    /**
     * Automatic status engine — call on any exam listing.
     * scheduled → live (when start time arrives)
     * live → closed (when duration over)
     * closed → results_progress (auto, ready for college publish)
     */
    public static function syncStatuses(?int $collegeAdminId = null): void
    {
        try {
            $q = static::query()->whereIn('status', ['scheduled', 'live', 'closed']);
            if ($collegeAdminId) $q->where('college_admin_id', $collegeAdminId);
            $exams = $q->get();
            $now = now();

            foreach ($exams as $exam) {
                $start = $exam->startAt();
                $end   = $exam->endAt();

                if ($exam->status === 'scheduled' && $now->gte($start) && $now->lt($end)) {
                    $exam->update(['status' => 'live', 'live_at' => $now]);
                } elseif (in_array($exam->status, ['scheduled', 'live']) && $now->gte($end)) {
                    $exam->update(['status' => 'closed', 'closed_at' => $now]);
                    // Auto-submit any hanging attempts
                    $exam->attempts()->where('status', 'in_progress')->update([
                        'status' => 'submitted', 'auto_submitted' => true, 'submitted_at' => $now,
                    ]);
                } elseif ($exam->status === 'closed') {
                    // Give a grace: auto-grade is instant, so move to results_progress
                    $exam->update(['status' => 'results_progress']);
                }
            }
        } catch (\Throwable $e) {
            // never block page on status sync
        }
    }
}
