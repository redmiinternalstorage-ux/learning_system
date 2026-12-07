<?php

namespace App\Http\Controllers;

use App\Models\CampusDomain;
use App\Models\CampusEnrollment;
use App\Models\CampusStudent;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Helpers\GoogleMailHelper;
use Illuminate\Support\Str;

class CampusController extends Controller
{
    // ── Landing / Register ─────────────────────────────────────
    public function landing()
    {
        if (Auth::guard('campus')->check()) {
            return redirect()->route('campus.dashboard');
        }
        return view('campus.auth.index');
    }

    public function showRegister()
    {
        if (Auth::guard('campus')->check()) {
            return redirect()->route('campus.dashboard');
        }
        return view('campus.auth.index', ['mode' => 'register']);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'college_email' => 'required|email|unique:campus_students,college_email',
            'password'      => 'required|min:8|confirmed',
        ], [
            'college_email.unique' => 'This college email is already registered.',
        ]);

        // Check if domain is allowed — only enforce if domains are actually configured
        try {
            $domainCount = CampusDomain::where('is_active', true)->count();
            if ($domainCount > 0 && !CampusDomain::isAllowed($request->college_email)) {
                return back()->withErrors(['college_email' => 'Your college email domain is not registered. Please contact admin to add your institution.'])->withInput();
            }
            $domain = CampusDomain::findByEmail($request->college_email);
        } catch (\Throwable $e) {
            $domain = null;
        }

        // Generate OTP
        $otp = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        try {
            $student = CampusStudent::create([
                'name'          => $request->name,
                'college_email' => strtolower($request->college_email),
                'password'      => Hash::make($request->password),
                'college_name'  => $domain?->college_name,
                'student_id'    => null,
                'department'    => null,
                'semester'      => null,
                'phone'         => null,
                'status'        => 'pending',
                'otp'           => $otp,
                'otp_expires_at'=> now()->addMinutes(10),
                'email_verified'=> false,
            ]);
        } catch (\Throwable $e) {
            Log::error('CampusStudent create failed: ' . $e->getMessage());
            return back()->withErrors(['college_email' => 'Registration failed: ' . $e->getMessage()])->withInput();
        }

        // Send verification OTP
        $this->sendOtpMail($student->college_email, $student->name, $otp);

        session(['campus_otp_email' => $student->college_email]);

        return redirect()->route('campus.verify-email')
            ->with('success', 'OTP sent to ' . $student->college_email . '. Please verify your email.');
    }

    // ── Email Verification ─────────────────────────────────────
    public function showVerifyEmail()
    {
        if (!session('campus_otp_email')) {
            return redirect()->route('campus.login');
        }
        return view('campus.auth.verify-email', ['email' => session('campus_otp_email')]);
    }

    public function verifyEmail(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);
        $email = session('campus_otp_email');

        if (!$email) {
            return redirect()->route('campus.login');
        }

        $student = CampusStudent::where('college_email', $email)->first();

        if (!$student || $student->otp !== $request->otp || now()->isAfter($student->otp_expires_at)) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
        }

        $student->update([
            'email_verified' => true,
            'otp'            => null,
            'otp_expires_at' => null,
        ]);

        session()->forget('campus_otp_email');

        return redirect()->route('campus.login')
            ->with('success', '✅ Email verified! Your application is pending admin approval. You will be notified once approved.');
    }

    public function resendOtp(Request $request)
    {
        $email = session('campus_otp_email');
        if (!$email) return redirect()->route('campus.login');

        $student = CampusStudent::where('college_email', $email)->first();
        if (!$student) return redirect()->route('campus.login');

        $otp = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $student->update(['otp' => $otp, 'otp_expires_at' => now()->addMinutes(10)]);
        $this->sendOtpMail($student->college_email, $student->name, $otp);

        return back()->with('success', 'New OTP sent!');
    }

    // ── Login ──────────────────────────────────────────────────
    public function showLogin()
    {
        if (Auth::guard('campus')->check()) {
            return redirect()->route('campus.dashboard');
        }
        return view('campus.auth.index', ['mode' => 'login']);
    }

    public function login(Request $request)
    {
        $request->validate([
            'college_email' => 'required|email',
            'password'      => 'required',
        ]);

        $student = CampusStudent::where('college_email', strtolower($request->college_email))->first();

        if (!$student || !Hash::check($request->password, $student->password)) {
            return back()->withErrors(['college_email' => 'Invalid email or password.'])->onlyInput('college_email');
        }

        if (!$student->email_verified) {
            session(['campus_otp_email' => $student->college_email]);
            $otp = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
            $student->update(['otp' => $otp, 'otp_expires_at' => now()->addMinutes(10)]);
            $this->sendOtpMail($student->college_email, $student->name, $otp);
            return redirect()->route('campus.verify-email')->with('info', 'Please verify your email first.');
        }

        if ($student->status === 'pending') {
            return back()->withErrors(['college_email' => 'Your application is pending admin approval. Please wait.']);
        }

        if ($student->status === 'rejected') {
            return back()->withErrors(['college_email' => 'Your application was rejected. Reason: ' . ($student->rejection_reason ?? 'Contact admin.')]);
        }

        Auth::guard('campus')->login($student, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->route('campus.dashboard')
            ->with('welcome', 'Welcome back, ' . $student->name . '! 🎓');
    }

    public function logout(Request $request)
    {
        Auth::guard('campus')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('campus.login');
    }

    // ── Dashboard ──────────────────────────────────────────────
    public function dashboard()
    {
        $student     = Auth::guard('campus')->user();
        try {
            $enrollments = CampusEnrollment::with('course')
                ->where('campus_student_id', $student->id)
                ->latest()->get();
        } catch (\Throwable $e) {
            $enrollments = collect();
        }

        $totalCourses    = $enrollments->count();
        $completed       = $enrollments->where('progress', 100)->count();
        $inProgress      = $enrollments->where('progress', '>', 0)->where('progress', '<', 100)->count();
        $totalProgress   = $totalCourses > 0 ? round($enrollments->avg('progress')) : 0;

        try {
            $availableCourses = Course::where('is_published', true)
                ->whereNotIn('id', $enrollments->pluck('course_id'))
                ->latest()->take(6)->get();
        } catch (\Throwable $e) {
            $availableCourses = collect();
        }

        return view('campus.dashboard', compact(
            'student', 'enrollments', 'totalCourses', 'completed',
            'inProgress', 'totalProgress', 'availableCourses'
        ));
    }

    // ── Courses ────────────────────────────────────────────────
    public function courses()
    {
        $student     = Auth::guard('campus')->user();
        try {
            $enrolledIds = CampusEnrollment::where('campus_student_id', $student->id)->pluck('course_id');
            $courses     = Course::where('is_published', true)->latest()->paginate(12);
        } catch (\Throwable $e) {
            $enrolledIds = collect();
            $courses     = new \Illuminate\Pagination\LengthAwarePaginator(collect(), 0, 12);
        }

        return view('campus.courses', compact('student', 'courses', 'enrolledIds'));
    }

    public function enroll(Request $request, Course $course)
    {
        $student = Auth::guard('campus')->user();

        try {
            $exists = CampusEnrollment::where('campus_student_id', $student->id)
                ->where('course_id', $course->id)->exists();

            if ($exists) {
                return back()->with('info', 'Already enrolled in this course.');
            }

            CampusEnrollment::create([
                'campus_student_id' => $student->id,
                'course_id'         => $course->id,
                'progress'          => 0,
            ]);
        } catch (\Throwable $e) {
            return back()->with('error', 'Enrollment failed. Please try again.');
        }

        return back()->with('success', '✅ Enrolled in "' . $course->title . '" successfully!');
    }

    public function courseDetail(Course $course)
    {
        $student    = Auth::guard('campus')->user();
        try {
            $enrollment = CampusEnrollment::where('campus_student_id', $student->id)
                ->where('course_id', $course->id)->first();

            if (!$enrollment) {
                return redirect()->route('campus.courses')->with('error', 'Please enroll first.');
            }

            $tasks = $course->tasks()->latest()->get();
        } catch (\Throwable $e) {
            return redirect()->route('campus.courses')->with('error', 'Could not load course. Please try again.');
        }

        return view('campus.course-detail', compact('student', 'course', 'enrollment', 'tasks'));
    }

    public function updateProgress(Request $request, Course $course)
    {
        $request->validate(['progress' => 'required|integer|min:0|max:100']);
        $student = Auth::guard('campus')->user();

        $enrollment = CampusEnrollment::where('campus_student_id', $student->id)
            ->where('course_id', $course->id)->firstOrFail();

        $wasComplete = $enrollment->progress >= 100;

        $data = ['progress' => $request->progress];
        if ($request->progress >= 100) {
            $data['completed_at'] = $enrollment->completed_at ?? now();
        }

        $enrollment->update($data);

        // Send certificate email only once — when it first reaches 100%
        if ($request->progress >= 100 && !$wasComplete) {
            $this->sendCertificateEmail($student, $course, $enrollment);
        }

        return response()->json([
            'success'   => true,
            'progress'  => $request->progress,
            'completed' => $request->progress >= 100,
        ]);
    }

    // ── Certificate: View (stream PDF) ────────────────────────
    public function certificate(Course $course)
    {
        $student    = Auth::guard('campus')->user();
        $enrollment = CampusEnrollment::where('campus_student_id', $student->id)
            ->where('course_id', $course->id)->first();

        if (!$enrollment || $enrollment->progress < 100) {
            return redirect()->route('campus.course-detail', $course)
                ->with('error', 'Complete the full course to get your certificate.');
        }

        try {
            $completedDate = $enrollment->completed_at
                ? \Carbon\Carbon::parse($enrollment->completed_at)->format('d F Y')
                : now()->format('d F Y');

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('certificates.campus_certificate', [
                'student'       => $student,
                'course'        => $course,
                'completedDate' => $completedDate,
            ]);
            $pdf->setPaper('A4', 'landscape');
            return $pdf->stream('certificate-' . \Illuminate\Support\Str::slug($course->title) . '.pdf');
        } catch (\Throwable $e) {
            return redirect()->route('campus.course-detail', $course)
                ->with('error', 'Certificate generation failed. Please try again.');
        }
    }

    // ── Certificate: Download ──────────────────────────────────
    public function downloadCertificate(Course $course)
    {
        $student    = Auth::guard('campus')->user();
        $enrollment = CampusEnrollment::where('campus_student_id', $student->id)
            ->where('course_id', $course->id)->first();

        if (!$enrollment || $enrollment->progress < 100) {
            return redirect()->route('campus.course-detail', $course)
                ->with('error', 'Complete the full course to download your certificate.');
        }

        try {
            $completedDate = $enrollment->completed_at
                ? \Carbon\Carbon::parse($enrollment->completed_at)->format('d F Y')
                : now()->format('d F Y');

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('certificates.campus_certificate', [
                'student'       => $student,
                'course'        => $course,
                'completedDate' => $completedDate,
            ]);
            $pdf->setPaper('A4', 'landscape');
            return $pdf->download('certificate-' . \Illuminate\Support\Str::slug($course->title) . '.pdf');
        } catch (\Throwable $e) {
            return redirect()->route('campus.course-detail', $course)
                ->with('error', 'Certificate download failed. Please try again.');
        }
    }

    // ── Helper: Send Certificate Email ────────────────────────
    private function sendCertificateEmail(CampusStudent $student, Course $course, CampusEnrollment $enrollment): void
    {
        try {
            $completedDate = $enrollment->completed_at
                ? \Carbon\Carbon::parse($enrollment->completed_at)->format('d F Y')
                : now()->format('d F Y');

            $collegeBadge = $student->college_name
                ? "<span style='background:#f0fdf4;color:#065f46;padding:3px 10px;border-radius:20px;font-size:12px;border:1px solid #a7f3d0;'>{$student->college_name}</span>"
                : '';

            $html = "
            <div style='font-family:sans-serif;max-width:560px;margin:auto;padding:0;background:#f8fafc;border-radius:16px;overflow:hidden;'>
                <div style='background:linear-gradient(135deg,#059669,#0d9488);padding:36px 32px;text-align:center;'>
                    <div style='font-size:48px;'>🎓</div>
                    <h1 style='color:#fff;font-size:22px;font-weight:900;margin:12px 0 4px;'>Congratulations!</h1>
                    <p style='color:#a7f3d0;font-size:14px;margin:0;'>You've successfully completed a course</p>
                </div>
                <div style='padding:32px;'>
                    <p style='color:#374151;font-size:15px;'>Hi <strong>{$student->name}</strong>,</p>
                    {$collegeBadge}
                    <p style='color:#374151;margin-top:12px;'>You have successfully completed:</p>
                    <div style='background:#f0fdf4;border:2px solid #a7f3d0;border-radius:12px;padding:20px;margin:16px 0;text-align:center;'>
                        <h2 style='color:#065f46;font-size:18px;font-weight:900;margin:0 0 6px;'>{$course->title}</h2>
                        <p style='color:#6b7280;font-size:12px;margin:0;'>{$course->category} • {$course->duration_hours} hours • Completed on {$completedDate}</p>
                    </div>
                    <p style='color:#374151;font-size:14px;'>Your certificate is ready to download from your Campus Portal.</p>
                    <div style='text-align:center;margin:24px 0;'>
                        <a href='" . url('/campus/courses/' . $course->id . '/certificate') . "' 
                           style='display:inline-block;padding:14px 32px;background:linear-gradient(135deg,#059669,#0d9488);color:#fff;border-radius:12px;text-decoration:none;font-weight:800;font-size:14px;'>
                            🏆 View &amp; Download Certificate
                        </a>
                    </div>
                    <p style='color:#9ca3af;font-size:11px;text-align:center;'>Keep learning! More courses are available on Learning Curve.</p>
                </div>
            </div>";

            \App\Helpers\GoogleMailHelper::sendRaw(
                $student->college_email,
                '🎓 Certificate Earned: ' . $course->title . ' — Learning Curve',
                $html
            );

            // Log the mail
            try {
                \App\Models\MailLog::create([
                    'mail_type'       => 'campus_certificate',
                    'recipient_email' => $student->college_email,
                    'recipient_name'  => $student->name,
                    'user_id'         => null,
                    'triggered_by'    => 'campus:course_complete',
                    'success'         => true,
                    'error_message'   => null,
                ]);
            } catch (\Throwable $e) {}

        } catch (\Throwable $e) {
            Log::warning("Campus certificate mail failed for {$student->college_email}: " . $e->getMessage());
            try {
                \App\Models\MailLog::create([
                    'mail_type'       => 'campus_certificate',
                    'recipient_email' => $student->college_email,
                    'recipient_name'  => $student->name,
                    'user_id'         => null,
                    'triggered_by'    => 'campus:course_complete',
                    'success'         => false,
                    'error_message'   => $e->getMessage(),
                ]);
            } catch (\Throwable $e2) {}
        }
    }

    // ── Profile ────────────────────────────────────────────────
    public function profile()
    {
        $student = Auth::guard('campus')->user();
        return view('campus.profile', compact('student'));
    }

    public function updateProfile(Request $request)
    {
        $student = Auth::guard('campus')->user();
        $request->validate([
            'name'       => 'required|string|max:255',
            'student_id' => 'nullable|string|max:50',
            'department' => 'nullable|string|max:100',
            'semester'   => 'nullable|string|max:20',
            'phone'      => 'nullable|string|max:20',
        ]);

        $student->update($request->only('name', 'student_id', 'department', 'semester', 'phone'));

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8|confirmed']);
            $student->update(['password' => Hash::make($request->password)]);
        }

        return back()->with('success', 'Profile updated successfully!');
    }

    // ── Progress ───────────────────────────────────────────────
    public function progress()
    {
        $student     = Auth::guard('campus')->user();
        try {
            $enrollments = CampusEnrollment::with('course')
                ->where('campus_student_id', $student->id)
                ->latest()->get();
        } catch (\Throwable $e) {
            $enrollments = collect();
        }

        return view('campus.progress', compact('student', 'enrollments'));
    }

    // ── Leaderboard ────────────────────────────────────────────
    public function leaderboard()
    {
        $student = Auth::guard('campus')->user();

        try {
            $leaders = CampusStudent::where('status', 'approved')
                ->withCount(['enrollments as completed_count' => fn($q) => $q->where('progress', 100)])
                ->withCount('enrollments as total_enrollments')
                ->orderByDesc('completed_count')
                ->take(20)->get();
        } catch (\Throwable $e) {
            $leaders = collect();
        }

        return view('campus.leaderboard', compact('student', 'leaders'));
    }

    // ── Exams: List ────────────────────────────────────────────
    public function exams()
    {
        $student = Auth::guard('campus')->user();

        // Find this student's college admin
        $college = \App\Models\CollegeAdmin::where('college_name', $student->college_name)->first();
        if (!$college && $student->college_admin_id) {
            $college = \App\Models\CollegeAdmin::find($student->college_admin_id);
        }

        $exams = collect();
        $attempts = collect();

        if ($college) {
            // Sync statuses so live/closed are auto-updated
            \App\Models\CollegeExam::syncStatuses($college->id);

            $examList = \App\Models\CollegeExam::where('college_admin_id', $college->id)
                ->latest('exam_date')->get();

            $exams = $examList->groupBy('status');

            // Get this student's attempts
            $examIds = $examList->pluck('id');
            $attemptList = \App\Models\CollegeExamAttempt::where('campus_student_id', $student->id)
                ->whereIn('exam_id', $examIds)->get()->keyBy('exam_id');
            $attempts = $attemptList;
        }

        return view('campus.exams', compact('student', 'exams', 'attempts'));
    }

    // ── Exams: Take (GET — load exam form) ─────────────────────
    public function takeExam(\App\Models\CollegeExam $exam)
    {
        $student = Auth::guard('campus')->user();

        // Verify this exam belongs to the student's college
        $college = \App\Models\CollegeAdmin::where('college_name', $student->college_name)->first();
        if (!$college) $college = \App\Models\CollegeAdmin::find($student->college_admin_id);
        abort_unless($college && $exam->college_admin_id === $college->id, 403);

        // Sync status
        \App\Models\CollegeExam::syncStatuses($college->id);
        $exam->refresh();

        if ($exam->status !== 'live') {
            return redirect()->route('campus.exams')->with('error', 'This exam is not currently live.');
        }

        // Create or resume attempt
        $attempt = \App\Models\CollegeExamAttempt::firstOrCreate(
            ['exam_id' => $exam->id, 'campus_student_id' => $student->id],
            ['started_at' => now(), 'status' => 'in_progress']
        );

        if ($attempt->status === 'submitted') {
            return redirect()->route('campus.exams')->with('info', 'You have already submitted this exam.');
        }

        $exam->load('questions');
        $savedAnswers = \App\Models\CollegeExamAnswer::where('attempt_id', $attempt->id)
            ->get()->keyBy('question_id');

        $endAt = $exam->endAt();

        return view('campus.exam-take', compact('student', 'exam', 'attempt', 'savedAnswers', 'endAt'));
    }

    // ── Exams: Submit ──────────────────────────────────────────
    public function submitExam(Request $request, \App\Models\CollegeExam $exam)
    {
        $student = Auth::guard('campus')->user();

        $attempt = \App\Models\CollegeExamAttempt::where('exam_id', $exam->id)
            ->where('campus_student_id', $student->id)
            ->where('status', 'in_progress')
            ->first();

        if (!$attempt) {
            return redirect()->route('campus.exams')->with('error', 'No active attempt found.');
        }

        $exam->load('questions');
        $answers = $request->input('answers', []);
        $totalScore = 0;

        foreach ($exam->questions as $q) {
            $input = $answers[$q->id] ?? [];
            $selectedOpt  = isset($input['selected']) ? strtolower(trim($input['selected'])) : null;
            $answerText   = isset($input['text']) ? trim($input['text']) : null;
            $isCorrect    = false;
            $marksAwarded = 0;

            if ($q->type === 'mcq' && $selectedOpt) {
                $isCorrect = (strtolower($q->correct_answer) === $selectedOpt);
                $marksAwarded = $isCorrect ? $q->marks : 0;
            } elseif ($q->type === 'blank' && $answerText) {
                $isCorrect = (strtolower(trim($q->correct_answer ?? '')) === strtolower($answerText));
                $marksAwarded = $isCorrect ? $q->marks : 0;
            } elseif ($q->type === 'descriptive') {
                // Descriptive: award full marks if answered (manual review can be added later)
                $isCorrect    = !empty($answerText);
                $marksAwarded = $isCorrect ? $q->marks : 0;
            }

            $totalScore += $marksAwarded;

            \App\Models\CollegeExamAnswer::updateOrCreate(
                ['attempt_id' => $attempt->id, 'question_id' => $q->id],
                [
                    'selected_option' => $selectedOpt,
                    'answer_text'     => $answerText,
                    'is_correct'      => $isCorrect,
                    'marks_awarded'   => $marksAwarded,
                ]
            );
        }

        $attempt->update([
            'total_score'  => $totalScore,
            'submitted_at' => now(),
            'status'       => 'submitted',
        ]);

        return redirect()->route('campus.exams')->with('success', '✅ Exam submitted successfully! Results will be published by your college.');
    }

    // ── Exams: Result (view after publish) ─────────────────────
    public function examResult(\App\Models\CollegeExam $exam)
    {
        $student = Auth::guard('campus')->user();

        // Verify student's college
        $college = \App\Models\CollegeAdmin::where('college_name', $student->college_name)->first();
        if (!$college) $college = \App\Models\CollegeAdmin::find($student->college_admin_id);
        abort_unless($college && $exam->college_admin_id === $college->id, 403);

        if ($exam->status !== 'results_published') {
            return redirect()->route('campus.exams')->with('error', 'Results have not been published yet.');
        }

        $attempt = \App\Models\CollegeExamAttempt::where('exam_id', $exam->id)
            ->where('campus_student_id', $student->id)
            ->first();

        $answers = collect();
        if ($attempt) {
            $answers = \App\Models\CollegeExamAnswer::where('attempt_id', $attempt->id)->get();
        }

        // Rankings
        $allSubmitted = \App\Models\CollegeExamAttempt::where('exam_id', $exam->id)
            ->where('status', 'submitted')
            ->with('student')
            ->get()
            ->sortByDesc(fn($a) => [$a->total_score, -($a->submitted_at?->timestamp ?? 0)])
            ->values();

        $top5 = $allSubmitted->take(5);
        $totalAppeared = $allSubmitted->count();
        $rank = 1;
        $percent = 0;

        if ($attempt && $attempt->status === 'submitted') {
            $percent = $exam->total_marks > 0 ? round($attempt->total_score / $exam->total_marks * 100) : 0;
            foreach ($allSubmitted as $i => $att) {
                if ($att->campus_student_id === $student->id) {
                    $rank = $i + 1;
                    break;
                }
            }
        }

        $exam->load('questions', 'college');

        return view('campus.exam-result', compact(
            'student', 'exam', 'attempt', 'answers',
            'top5', 'totalAppeared', 'rank', 'percent'
        ));
    }

    // ── Helper: Send OTP Mail ──────────────────────────────────
    private function sendOtpMail(string $to, string $name, string $otp): void
    {
        try {
            $html = "
            <div style='font-family:sans-serif;max-width:480px;margin:auto;padding:32px;background:#f0fdf4;border-radius:16px;'>
                <h2 style='color:#065f46;'>🎓 Campus Learning — Email Verification</h2>
                <p style='color:#374151;'>Hi <strong>{$name}</strong>,</p>
                <p style='color:#374151;'>Your OTP for email verification is:</p>
                <div style='font-size:36px;font-weight:900;color:#059669;letter-spacing:8px;text-align:center;padding:16px;background:#fff;border-radius:12px;border:2px solid #a7f3d0;margin:16px 0;'>{$otp}</div>
                <p style='color:#6b7280;font-size:13px;'>This OTP expires in 10 minutes. Do not share it.</p>
                <p style='color:#6b7280;font-size:12px;margin-top:24px;'>— Learning Curve Campus Program</p>
            </div>";

            GoogleMailHelper::sendRaw($to, '🎓 Campus OTP Verification — Learning Curve', $html);
        } catch (\Throwable $e) {
            Log::warning("Campus OTP mail failed to {$to}: " . $e->getMessage());
        }
    }
}
