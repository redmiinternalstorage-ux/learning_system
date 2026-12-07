<?php

namespace App\Http\Controllers;

use App\Models\CollegeAdmin;
use App\Models\CampusStudent;
use App\Models\CampusDomain;
use App\Models\CampusEnrollment;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class CollegeAdminController extends Controller
{
    // ── Runtime: ensure college_admin_id exists ────────────────
    private function ensureCollegeAdminIdColumn(): void
    {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('campus_students')
                && !\Illuminate\Support\Facades\Schema::hasColumn('campus_students', 'college_admin_id')) {
                \Illuminate\Support\Facades\Schema::table('campus_students', function ($table) {
                    $table->unsignedBigInteger('college_admin_id')->nullable()->after('id');
                });
            }
        } catch (\Throwable $e) {
            // ignore — column already exists or no permission
        }
    }

    // ── Authorization: safely check student ownership ──────────
    // Uses college_name as a fallback when college_admin_id column does not yet exist.
    private function authorizeStudent(CampusStudent $student, CollegeAdmin $college): void
    {
        // Primary check: college_admin_id column present and ID matches
        try {
            $hasColumn = \Illuminate\Support\Facades\Schema::hasColumn('campus_students', 'college_admin_id');
            if ($hasColumn) {
                $owned = ($student->college_admin_id !== null && $student->college_admin_id === $college->id);
                // Also allow if same college by name when id was never set (legacy row)
                if (!$owned) {
                    $owned = (
                        ($student->college_admin_id === null) &&
                        strcasecmp(trim($student->college_name ?? ''), trim($college->college_name ?? '')) === 0
                    );
                }
                abort_unless($owned, 403);
                return;
            }
        } catch (\Throwable $e) {
            // Schema query failed — fall through to name-based check
        }

        // Fallback when column doesn't exist: match by college_name
        $owned = strcasecmp(trim($student->college_name ?? ''), trim($college->college_name ?? '')) === 0;
        abort_unless($owned, 403);
    }

    // ── Auth: Show Login ───────────────────────────────────────
    public function showLogin()
    {
        if (Auth::guard('college')->check()) {
            return redirect()->route('college.dashboard');
        }
        return view('college.auth.login');
    }

    // ── Auth: Login ────────────────────────────────────────────
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $college = CollegeAdmin::where('email', strtolower($request->email))->first();

        if (!$college || !Hash::check($request->password, $college->password)) {
            return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email');
        }

        if ($college->isPending()) {
            return back()->withErrors(['email' => 'Your college account is pending activation. Please wait for Learning Curve admin approval.']);
        }

        if (!$college->isActive()) {
            return back()->withErrors(['email' => 'Your college account has been deactivated. Contact Learning Curve support.']);
        }

        Auth::guard('college')->login($college, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->route('college.dashboard')
            ->with('welcome', 'Welcome back, ' . $college->college_name . '! 🏛️');
    }

    // ── Auth: Logout ───────────────────────────────────────────
    public function logout(Request $request)
    {
        Auth::guard('college')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('college.login');
    }

    // ── Auth: Register (College applies for access) ────────────
    public function showRegister()
    {
        if (Auth::guard('college')->check()) {
            return redirect()->route('college.dashboard');
        }
        return view('college.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'college_name'   => 'required|string|max:255',
            'email'          => 'required|email|unique:college_admins,email',
            'password'       => 'required|min:8|confirmed',
            'contact_person' => 'nullable|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'address'        => 'nullable|string|max:500',
        ], [
            'email.unique' => 'This email is already registered as a college account.',
        ]);

        CollegeAdmin::create([
            'college_name'   => $request->college_name,
            'email'          => strtolower($request->email),
            'password'       => Hash::make($request->password),
            'contact_person' => $request->contact_person,
            'phone'          => $request->phone,
            'address'        => $request->address,
            'website'        => null,
            'domain'         => null,
            'status'         => 'pending',
        ]);

        return redirect()->route('college.login')
            ->with('success', '✅ College account application submitted! You will be notified once activated by Learning Curve admin.');
    }

    // ── Dashboard ──────────────────────────────────────────────
    public function dashboard()
    {
        $college = Auth::guard('college')->user();

        // ── Backfill legacy students to ensure accurate counting ──
        try { $college->backfillStudents(); } catch (\Throwable $e) {}

        // Use allStudents() so both college_admin_id and legacy college_name matches count
        try {
            $students = $college->allStudents()->latest()->get();
        } catch (\Throwable $e) {
            $students = collect();
        }

        // Newly added this month
        $newThisMonth = $students->filter(fn($s) => $s->created_at && $s->created_at->isCurrentMonth())->count();

        // Completed courses (students who have at least one 100% enrollment)
        try {
            $studentIds = $students->pluck('id');
            $completedCourses = \App\Models\CampusEnrollment::whereIn('campus_student_id', $studentIds)
                ->where('progress', 100)->count();
        } catch (\Throwable $e) {
            $completedCourses = 0;
        }

        // Upcoming exams count
        try {
            \App\Models\CollegeExam::syncStatuses($college->id);
            $upcomingExams = \App\Models\CollegeExam::where('college_admin_id', $college->id)
                ->where('status', 'scheduled')->count();
            $liveExams = \App\Models\CollegeExam::where('college_admin_id', $college->id)
                ->where('status', 'live')->count();
            $totalExams = \App\Models\CollegeExam::where('college_admin_id', $college->id)->count();
        } catch (\Throwable $e) {
            $upcomingExams = 0; $liveExams = 0; $totalExams = 0;
        }

        $stats = [
            'total'           => $students->count(),
            'approved'        => $students->where('status', 'approved')->count(),
            'pending'         => $students->where('status', 'pending')->count(),
            'rejected'        => $students->where('status', 'rejected')->count(),
            'new_this_month'  => $newThisMonth,
            'completed_courses' => $completedCourses,
            'upcoming_exams'  => $upcomingExams,
            'live_exams'      => $liveExams,
            'total_exams'     => $totalExams,
        ];

        // Individual student progress
        try {
            $studentProgress = \App\Models\CampusEnrollment::whereIn('campus_student_id', $students->pluck('id'))
                ->select('campus_student_id',
                    DB::raw('AVG(progress) as avg_progress'),
                    DB::raw('COUNT(*) as course_count'),
                    DB::raw('SUM(CASE WHEN progress=100 THEN 1 ELSE 0 END) as completed'))
                ->groupBy('campus_student_id')
                ->get()->keyBy('campus_student_id');
        } catch (\Throwable $e) {
            $studentProgress = collect();
        }

        $recentStudents = $students->take(5);

        return view('college.dashboard', compact('college', 'stats', 'recentStudents', 'studentProgress'));
    }

    // ── Students: List ─────────────────────────────────────────
    public function students(Request $request)
    {
        $college = Auth::guard('college')->user();

        try {
            $query = $college->students();
        } catch (\Throwable $e) {
            $students    = new \Illuminate\Pagination\LengthAwarePaginator(collect(), 0, 15);
            $departments = collect();
            return view('college.students', compact('college', 'students', 'departments'));
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('college_email', 'like', "%{$s}%")
                  ->orWhere('student_id', 'like', "%{$s}%");
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        $students    = $query->latest()->paginate(15)->withQueryString();
        $departments = $college->students()->distinct()->pluck('department')->filter()->sort();

        return view('college.students', compact('college', 'students', 'departments'));
    }

    // ── Students: Add Manually ─────────────────────────────────
    public function addStudent(Request $request)
    {
        $this->ensureCollegeAdminIdColumn();
        $college = Auth::guard('college')->user();

        $request->validate([
            'name'          => 'required|string|max:255',
            'college_email' => 'required|email|unique:campus_students,college_email',
            'student_id'    => 'nullable|string|max:50',
            'department'    => 'nullable|string|max:100',
            'semester'      => 'nullable|string|max:20',
            'phone'         => 'nullable|string|max:20',
            'password'      => 'required|min:6',
        ], [
            'college_email.unique' => 'This email is already registered.',
        ]);

        $data = [
            'name'           => $request->name,
            'college_email'  => strtolower($request->college_email),
            'password'       => Hash::make($request->password),
            'college_name'   => $college->college_name,
            'student_id'     => $request->student_id,
            'department'     => $request->department,
            'semester'       => $request->semester,
            'phone'          => $request->phone,
            'status'         => 'approved',
            'email_verified' => true,
            'approved_at'    => now(),
        ];

        // Only set college_admin_id if column exists
        if (\Illuminate\Support\Facades\Schema::hasColumn('campus_students', 'college_admin_id')) {
            $data['college_admin_id'] = $college->id;
        }

        CampusStudent::create($data);

        // Send welcome mail to newly added student
        try {
            $plainPwd = $request->password;
            $html = "
            <div style='font-family:sans-serif;max-width:520px;margin:auto;padding:0;background:#f8fafc;border-radius:16px;overflow:hidden;'>
                <div style='background:linear-gradient(135deg,#059669,#0d9488);padding:32px;text-align:center;'>
                    <div style='font-size:40px;'>🎓</div>
                    <h1 style='color:#fff;font-size:20px;font-weight:900;margin:10px 0 4px;'>Welcome to Learning Curve!</h1>
                    <p style='color:#a7f3d0;font-size:13px;'>Campus Program — {$college->college_name}</p>
                </div>
                <div style='padding:28px;'>
                    <p style='color:#374151;'>Hi <strong>{$request->name}</strong>,</p>
                    <p style='color:#374151;margin-top:8px;'>Your campus account has been created. You can now log in and access free courses.</p>
                    <div style='background:#f0fdf4;border:1px solid #a7f3d0;border-radius:10px;padding:16px;margin:16px 0;'>
                        <p style='color:#065f46;font-size:12px;font-weight:bold;margin-bottom:8px;'>Your Login Details:</p>
                        <p style='color:#374151;font-size:13px;'><strong>Email:</strong> " . strtolower($request->college_email) . "</p>
                        <p style='color:#374151;font-size:13px;'><strong>Password:</strong> {$plainPwd}</p>
                    </div>
                    <div style='text-align:center;margin:20px 0;'>
                        <a href='" . url('/campus/login') . "' style='display:inline-block;padding:12px 28px;background:linear-gradient(135deg,#059669,#0d9488);color:#fff;border-radius:10px;text-decoration:none;font-weight:800;font-size:14px;'>Login to Campus Portal →</a>
                    </div>
                    <p style='color:#9ca3af;font-size:11px;text-align:center;'>If you have any issues, contact your college admin.</p>
                </div>
            </div>";
            \App\Helpers\GoogleMailHelper::sendRaw(strtolower($request->college_email), '🎓 Welcome to Learning Curve Campus — ' . $college->college_name, $html);
            // Log the mail
            \App\Models\MailLog::create([
                'mail_type'       => 'campus_welcome',
                'recipient_email' => strtolower($request->college_email),
                'recipient_name'  => $request->name,
                'user_id'         => null,
                'triggered_by'    => 'college_admin:add_student',
                'success'         => true,
                'error_message'   => null,
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Campus welcome mail failed: ' . $e->getMessage());
        }

        return back()->with('success', '✅ Student added and approved successfully! Welcome email sent.');
    }

    // ── Students: Bulk Import (CSV) ────────────────────────────
    public function importStudents(Request $request)
    {
        $this->ensureCollegeAdminIdColumn();
        $college = Auth::guard('college')->user();
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file  = $request->file('csv_file');
        $rows  = array_map('str_getcsv', file($file->getRealPath()));
        $header = array_shift($rows); // remove header row
        $header = array_map('strtolower', array_map('trim', $header));

        $added   = 0;
        $skipped = 0;
        $errors  = [];

        foreach ($rows as $i => $row) {
            if (count($row) < 2) continue;
            $data = array_combine($header, array_pad($row, count($header), ''));

            $email = strtolower(trim($data['email'] ?? $data['college_email'] ?? ''));
            $name  = trim($data['name'] ?? '');

            if (!$email || !$name) { $skipped++; continue; }
            if (CampusStudent::where('college_email', $email)->exists()) { $skipped++; continue; }

            try {
                $rowData = [
                    'name'           => $name,
                    'college_email'  => $email,
                    'password'       => Hash::make($data['password'] ?? 'password123'),
                    'college_name'   => $college->college_name,
                    'student_id'     => trim($data['student_id'] ?? $data['roll_no'] ?? ''),
                    'department'     => trim($data['department'] ?? $data['dept'] ?? ''),
                    'semester'       => trim($data['semester'] ?? $data['sem'] ?? ''),
                    'phone'          => trim($data['phone'] ?? ''),
                    'status'         => 'approved',
                    'email_verified' => true,
                    'approved_at'    => now(),
                ];
                if (\Illuminate\Support\Facades\Schema::hasColumn('campus_students', 'college_admin_id')) {
                    $rowData['college_admin_id'] = $college->id;
                }
                CampusStudent::create($rowData);
                $added++;
            } catch (\Throwable $e) {
                $errors[] = "Row " . ($i + 2) . ": " . $e->getMessage();
            }
        }

        $msg = "Import done: {$added} added, {$skipped} skipped.";
        if ($errors) $msg .= ' Errors: ' . implode(' | ', array_slice($errors, 0, 3));

        return back()->with('success', $msg);
    }

    // ── Students: Edit ─────────────────────────────────────────
    public function editStudent(CampusStudent $student)
    {
        $college = Auth::guard('college')->user();
        $this->authorizeStudent($student, $college);
        return view('college.student-edit', compact('college', 'student'));
    }

    public function updateStudent(Request $request, CampusStudent $student)
    {
        $college = Auth::guard('college')->user();
        $this->authorizeStudent($student, $college);

        $request->validate([
            'name'       => 'required|string|max:255',
            'student_id' => 'nullable|string|max:50',
            'department' => 'nullable|string|max:100',
            'semester'   => 'nullable|string|max:20',
            'phone'      => 'nullable|string|max:20',
            'status'     => 'required|in:pending,approved,rejected',
        ]);

        $student->update($request->only('name', 'student_id', 'department', 'semester', 'phone', 'status'));

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6']);
            $student->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('college.students')
            ->with('success', 'Student updated successfully.');
    }

    // ── Students: Delete ───────────────────────────────────────
    public function deleteStudent(CampusStudent $student)
    {
        $college = Auth::guard('college')->user();
        $this->authorizeStudent($student, $college);
        $student->delete();
        return back()->with('success', 'Student removed.');
    }

    // ── Students: Toggle Approve/Reject ────────────────────────
    public function toggleStudentStatus(Request $request, CampusStudent $student)
    {
        $college = Auth::guard('college')->user();
        $this->authorizeStudent($student, $college);

        $request->validate(['status' => 'required|in:approved,rejected,pending']);
        $student->update([
            'status'      => $request->status,
            'approved_at' => $request->status === 'approved' ? now() : null,
        ]);

        return back()->with('success', 'Student status updated to ' . $request->status . '.');
    }

    // ── Students: Courses Access ───────────────────────────────
    public function studentCourses(CampusStudent $student)
    {
        $college = Auth::guard('college')->user();
        $this->authorizeStudent($student, $college);

        $enrollments   = CampusEnrollment::with('course')->where('campus_student_id', $student->id)->get();
        $allCourses    = Course::where('is_published', true)->get();
        $enrolledIds   = $enrollments->pluck('course_id');

        return view('college.student-courses', compact('college', 'student', 'enrollments', 'allCourses', 'enrolledIds'));
    }

    public function enrollStudentCourse(Request $request, CampusStudent $student)
    {
        $college = Auth::guard('college')->user();
        $this->authorizeStudent($student, $college);

        $request->validate(['course_id' => 'required|exists:courses,id']);

        CampusEnrollment::firstOrCreate([
            'campus_student_id' => $student->id,
            'course_id'         => $request->course_id,
        ], ['progress' => 0]);

        return back()->with('success', 'Student enrolled in course.');
    }

    public function unenrollStudentCourse(Request $request, CampusStudent $student)
    {
        $college = Auth::guard('college')->user();
        $this->authorizeStudent($student, $college);

        CampusEnrollment::where('campus_student_id', $student->id)
            ->where('course_id', $request->course_id)
            ->delete();

        return back()->with('success', 'Student unenrolled from course.');
    }

    // ── Profile: Update College Info ───────────────────────────
    public function profile()
    {
        $college = Auth::guard('college')->user();
        return view('college.profile', compact('college'));
    }

    public function updateProfile(Request $request)
    {
        $college = Auth::guard('college')->user();
        $request->validate([
            'college_name'   => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'address'        => 'nullable|string|max:500',
            'website'        => 'nullable|url|max:255',
            'logo'           => 'nullable|image|max:2048',
        ]);

        $data = $request->only('college_name', 'contact_person', 'phone', 'address', 'website');

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('college-logos', 'public');
            $data['logo'] = $path;
            // Delete old logo
            if ($college->logo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($college->logo);
            }
        }

        $college->update($data);

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8|confirmed']);
            $college->update(['password' => Hash::make($request->password)]);
        }

        return back()->with('success', 'College profile updated successfully.');
    }
}
