<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\TaskSubmission;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CertificateController extends Controller
{
    /**
     * Demo Certificates List / Data
     */
    private function getDemoCertificates(): array
    {
        return [
            'web-dev' => [
                'key' => 'web-dev',
                'title' => 'Web Development Masterclass',
                'category' => 'Web Development',
                'level' => 'Beginner to Advanced',
                'hours' => 45,
                'instructor' => 'Alex Morgan',
                'icon' => 'fa-code',
                'gradient' => 'from-emerald-600 to-teal-700',
            ],
            'python-ai' => [
                'key' => 'python-ai',
                'title' => 'Python Data Science & AI',
                'category' => 'Artificial Intelligence',
                'level' => 'Intermediate',
                'hours' => 60,
                'instructor' => 'Dr. Sarah Connor',
                'icon' => 'fa-brain',
                'gradient' => 'from-blue-600 to-indigo-700',
            ],
            'cyber-sec' => [
                'key' => 'cyber-sec',
                'title' => 'Cyber Security & Ethical Hacking',
                'category' => 'Security',
                'level' => 'Advanced',
                'hours' => 50,
                'instructor' => 'Marcus Vance',
                'icon' => 'fa-shield-halved',
                'gradient' => 'from-purple-600 to-indigo-800',
            ],
            'ui-ux' => [
                'key' => 'ui-ux',
                'title' => 'UI/UX Design & Product Architecture',
                'category' => 'Design & UX',
                'level' => 'All Levels',
                'hours' => 35,
                'instructor' => 'Elena Rostova',
                'icon' => 'fa-pen-ruler',
                'gradient' => 'from-rose-600 to-pink-700',
            ],
            'cloud-devops' => [
                'key' => 'cloud-devops',
                'title' => 'Cloud Computing & DevOps Engineer',
                'category' => 'Cloud Infrastructure',
                'level' => 'Advanced',
                'hours' => 55,
                'instructor' => 'David Miller',
                'icon' => 'fa-cloud-arrow-up',
                'gradient' => 'from-teal-600 to-emerald-700',
            ],
        ];
    }

    /**
     * Check if the authenticated student has completed the course.
     * Task-based: all tasks graded. Video-based (no tasks): progress 100%.
     */
    private function checkCompletion(Course $course): bool
    {
        $user = Auth::user();

        if (!$user->courses()->where('course_id', $course->id)->exists()) {
            return false;
        }

        $taskIds = $course->tasks()->pluck('id');

        // Video-only course (no tasks) — completed when progress is 100%
        if ($taskIds->isEmpty()) {
            $progress = (int) $user->courses()
                ->where('course_id', $course->id)
                ->first()?->pivot->progress ?? 0;
            return $progress >= 100;
        }

        $gradedCount = TaskSubmission::where('user_id', $user->id)
            ->whereIn('task_id', $taskIds)
            ->where('status', 'graded')
            ->count();

        return $gradedCount >= $taskIds->count();
    }

    /**
     * View certificate in browser.
     */
    public function view(Course $course)
    {
        $user = Auth::user();

        if (!$this->checkCompletion($course)) {
            return redirect()->route('courses.show', $course)
                ->with('error', 'Complete and pass all assignments to earn your certificate.');
        }

        $taskIds = $course->tasks()->pluck('id');
        $lastGraded = TaskSubmission::where('user_id', $user->id)
            ->whereIn('task_id', $taskIds)
            ->where('status', 'graded')
            ->latest('updated_at')
            ->first();

        $completedDate = $lastGraded
            ? Carbon::parse($lastGraded->updated_at)->format('d F Y')
            : now()->format('d F Y');

        $student = $user;

        $pdf = Pdf::loadView('certificates.certificate', compact('student', 'course', 'completedDate'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('certificate-' . str($course->title)->slug() . '.pdf');
    }

    /**
     * Force-download certificate as PDF.
     */
    public function download(Course $course)
    {
        $user = Auth::user();

        if (!$this->checkCompletion($course)) {
            return redirect()->route('courses.show', $course)
                ->with('error', 'Complete and pass all assignments to earn your certificate.');
        }

        $taskIds = $course->tasks()->pluck('id');
        $lastGraded = TaskSubmission::where('user_id', $user->id)
            ->whereIn('task_id', $taskIds)
            ->where('status', 'graded')
            ->latest('updated_at')
            ->first();

        $completedDate = $lastGraded
            ? Carbon::parse($lastGraded->updated_at)->format('d F Y')
            : now()->format('d F Y');

        $student = $user;

        $pdf = Pdf::loadView('certificates.certificate', compact('student', 'course', 'completedDate'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('certificate-' . str($course->title)->slug() . '.pdf');
    }

    /**
     * My Certificates — all completed courses with view/download actions.
     */
    public function myCertificates()
    {
        $user     = Auth::user();
        $courses  = $user->courses()->get();

        $certificates = collect();
        $inProgress   = collect();

        foreach ($courses as $course) {
            if ($this->checkCompletion($course)) {
                $taskIds  = $course->tasks()->pluck('id');
                $lastGraded = TaskSubmission::where('user_id', $user->id)
                    ->whereIn('task_id', $taskIds)
                    ->where('status', 'graded')
                    ->latest('updated_at')
                    ->first();

                $certificates->push([
                    'course'        => $course,
                    'completed_on'  => $lastGraded
                        ? \Carbon\Carbon::parse($lastGraded->updated_at)->format('d F Y')
                        : now()->format('d F Y'),
                    'hours'        => $course->duration_hours,
                    'instructor'   => $course->instructor_name,
                ]);
            } elseif (($course->pivot->progress ?? 0) > 0) {
                $inProgress->push($course);
            }
        }

        return view('certificates.mine', compact('certificates', 'inProgress'));
    }

    /**
     * Mark a video-based course (no tasks) as completed by the student.
     * Instantly awards the certificate and notifies via email.
     */
    public function completeVideo(Request $request, Course $course)
    {
        $user = Auth::user();

        if (!$user->courses()->where('course_id', $course->id)->exists()) {
            return back()->with('error', 'You must be enrolled in this course first.');
        }

        // Only allow for video-only courses (no tasks)
        if ($course->tasks()->exists()) {
            return back()->with('error', 'This course has assignments — complete and pass all of them to earn your certificate.');
        }

        // Set progress to 100% — completes the course
        $user->courses()->updateExistingPivot($course->id, ['progress' => 100]);

        // Auto-notify: Course completed
        try {
            \App\Models\UserNotification::send(
                $user->id,
                '🏆 Course Completed: ' . $course->title,
                'Congratulations! You have completed "' . $course->title . '". Your certificate is ready to download!',
                'success',
                route('certificates.mine')
            );
        } catch (\Throwable $e) {}

        // Send certificate email instantly
        try {
            \App\Helpers\MailLogger::log(
                'course_certificate',
                $user->email,
                $user->name,
                $user->id,
                fn() => new \App\Mail\CourseCertificateMail(
                    $user,
                    $course,
                    now()->format('d F Y'),
                    route('certificates.download', $course)
                ),
                'system:video_complete'
            );
        } catch (\Throwable $e) {
            // Mail failure should not block the certificate
        }

        return redirect()->route('certificates.mine')
            ->with('success', '🎉 Congratulations! You completed "' . $course->title . '". Your certificate is ready!');
    }

    /**
     * Demo Certificates Index Page
     */
    public function demoIndex()
    {
        $demoCertificates = $this->getDemoCertificates();
        return view('certificates.demo_index', compact('demoCertificates'));
    }

    /**
     * Inline preview for Demo Certificate PDF
     */
    public function demoView(string $type)
    {
        $all = $this->getDemoCertificates();
        abort_if(!isset($all[$type]), 404);

        $cert = $all[$type];
        $pdf = Pdf::loadView('certificates.demo_certificate', compact('cert'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('demo-certificate-' . $type . '.pdf');
    }

    /**
     * Download Demo Certificate PDF
     */
    public function demoDownload(string $type)
    {
        $all = $this->getDemoCertificates();
        abort_if(!isset($all[$type]), 404);

        $cert = $all[$type];
        $pdf = Pdf::loadView('certificates.demo_certificate', compact('cert'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('demo-certificate-' . $type . '.pdf');
    }
}
