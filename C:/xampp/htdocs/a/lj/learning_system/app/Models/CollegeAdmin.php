<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class CollegeAdmin extends Authenticatable
{
    use Notifiable;

    protected $guard = 'college';

    protected $fillable = [
        'college_name', 'email', 'password', 'phone', 'address',
        'website', 'logo', 'contact_person', 'domain', 'status', 'notes',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function students()
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasColumn('campus_students', 'college_admin_id')) {
                // Column not yet migrated — return empty collection safely
                return $this->hasMany(CampusStudent::class, 'college_admin_id')->whereRaw('1=0');
            }
        } catch (\Throwable $e) {
            return $this->hasMany(CampusStudent::class, 'college_admin_id')->whereRaw('1=0');
        }
        return $this->hasMany(CampusStudent::class, 'college_admin_id');
    }

    /**
     * FIXED student counting — matches by college_admin_id OR
     * legacy students that were self-registered by college_name only.
     */
    public function allStudents()
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('campus_students')) {
                return CampusStudent::query()->whereRaw('1=0');
            }
            $hasIdCol = \Illuminate\Support\Facades\Schema::hasColumn('campus_students', 'college_admin_id');
            return CampusStudent::where(function ($q) use ($hasIdCol) {
                if ($hasIdCol) {
                    $q->where('college_admin_id', $this->id);
                    $q->orWhere(function ($q2) {
                        $q2->whereNull('college_admin_id')
                           ->whereRaw('LOWER(TRIM(college_name)) = LOWER(TRIM(?))', [$this->college_name]);
                    });
                } else {
                    $q->whereRaw('LOWER(TRIM(college_name)) = LOWER(TRIM(?))', [$this->college_name]);
                }
            });
        } catch (\Throwable $e) {
            return CampusStudent::query()->whereRaw('1=0');
        }
    }

    /**
     * One-time backfill: link legacy students (matched by college_name)
     * to this college_admin_id so future counts are direct.
     */
    public function backfillStudents(): int
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('campus_students')
                || !\Illuminate\Support\Facades\Schema::hasColumn('campus_students', 'college_admin_id')) return 0;
            return \Illuminate\Support\Facades\DB::update(
                'UPDATE campus_students SET college_admin_id = ? WHERE college_admin_id IS NULL AND LOWER(college_name) = LOWER(?)',
                [$this->id, $this->college_name]
            );
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public function exams()
    {
        return $this->hasMany(CollegeExam::class);
    }

    public function isActive(): bool { return $this->status === 'active'; }
    public function isPending(): bool { return $this->status === 'pending'; }

    /** Count students by status */
    public function studentsCount(string $status = null): int
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('campus_students')) return 0;
            if (!\Illuminate\Support\Facades\Schema::hasColumn('campus_students', 'college_admin_id')) return 0;
            $q = $this->students();
            if ($status) $q->where('status', $status);
            return $q->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }
}
