<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TechnicalReport extends Model
{
    protected $table = 'technical_reports';

    protected $fillable = [
        'user_id', 'title', 'description', 'screenshot_path', 'page_url',
        'browser', 'device_type', 'status', 'priority', 'admin_notes',
        'assigned_to', 'started_at', 'solved_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'solved_at'  => 'datetime',
    ];

    /** Status config — label, color classes, icon */
    public static array $statuses = [
        'pending'       => ['label' => 'Pending',        'color' => 'amber',   'icon' => 'fa-hourglass-half',        'badge' => 'bg-amber-50 text-amber-800 border-amber-200'],
        'in_progress'   => ['label' => 'In Progress',    'color' => 'blue',    'icon' => 'fa-spinner',               'badge' => 'bg-blue-50 text-blue-800 border-blue-200'],
        'under_working' => ['label' => 'Under Working',  'color' => 'violet', 'icon' => 'fa-screwdriver-wrench',    'badge' => 'bg-violet-50 text-violet-800 border-violet-200'],
        'solved'        => ['label' => 'Solved',         'color' => 'emerald', 'icon' => 'fa-circle-check',          'badge' => 'bg-emerald-50 text-emerald-800 border-emerald-200'],
        'rejected'      => ['label' => 'Rejected',       'color' => 'rose',   'icon' => 'fa-circle-xmark',          'badge' => 'bg-rose-50 text-rose-800 border-rose-200'],
    ];

    public static array $priorities = [
        'low'    => ['label' => 'Low',    'badge' => 'bg-slate-50 text-slate-700 border-slate-200'],
        'medium' => ['label' => 'Medium',  'badge' => 'bg-sky-50 text-sky-700 border-sky-200'],
        'high'   => ['label' => 'High',    'badge' => 'bg-orange-50 text-orange-700 border-orange-200'],
        'urgent' => ['label' => 'Urgent',  'badge' => 'bg-rose-50 text-rose-700 border-rose-200'],
    ];

    public function user()        { return $this->belongsTo(User::class); }
    public function assignee()    { return $this->belongsTo(User::class, 'assigned_to'); }
    public function updatesLog()  { return $this->hasMany(TechnicalReportUpdate::class, 'report_id')->latest(); }

    public function statusLabel(): string
    {
        return static::$statuses[$this->status]['label'] ?? ucfirst($this->status);
    }

    public static function canTransition(string $from, string $to): bool
    {
        $allowed = [
            'pending'       => ['in_progress', 'under_working', 'rejected', 'solved'],
            'in_progress'   => ['under_working', 'solved', 'rejected', 'pending'],
            'under_working' => ['solved', 'rejected', 'in_progress'],
            'solved'        => ['under_working'],   // reopen
            'rejected'      => ['in_progress', 'under_working'],
        ];
        return in_array($to, $allowed[$from] ?? array_keys(static::$statuses));
    }
}
