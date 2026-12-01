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
