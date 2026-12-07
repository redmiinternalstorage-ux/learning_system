<?php

namespace App\Http\Controllers;

use App\Helpers\GoogleMailHelper;
use App\Models\CollegeExam;
use App\Models\CollegeExamAnswer;
use App\Models\CollegeExamAttempt;
use App\Models\CollegeExamQuestion;
use App\Models\MailLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CollegeExamController extends Controller
{
    private function college()
    {
        return Auth::guard('college')->user();
    }

    private function authorizeExam(CollegeExam $exam): void
    {
        abort_unless($exam->college_admin_id === $this->college()->id, 403);
    }

    // ── Exams list (all statuses) ────────────────────────────────────────
    public function index()
    {
        $college = $this->college();
        CollegeExam::syncStatuses($college->id);

        $exams = CollegeExam::where('college_admin_id', $college->id)
            ->withCount('attempts')
            ->latest('exam_date')
            ->get()
            ->groupBy('status');

        $counts = [
            'scheduled'         => $exams->get('scheduled', collect())->count(),
            'live'              => $exams->get('live', collect())->count(),
            'closed'            => $exams->get('closed', collect())->count(),
            'results_progress'  => $exams->get('results_progress', collect())->count(),
            'results_published' => $exams->get('results_published', collect())->count(),
        ];

        return view('college.exams', compact('college', 'exams', 'counts'));
    }

    // ── Create exam form ────────────────────────────────────────────────
    public function create()
    {
        $college = $this->college();
        return view('college.exam-create', compact('college'));
    }

    // ── Store exam + questions ──────────────────────────────────────────
    public function store(Request $request)
    {
        $college = $this->college();

        $request->validate([
            'title'            => 'required|string|max:200',
            'subject'          => 'nullable|string|max:100',
            'description'      => 'nullable|string|max:2000',
            'exam_date'        => 'required|date|after_or_equal:today',
            'start_time'       => 'required|date_format:H:i',
            'duration_minutes' => 'required|integer|min:5|max:600',
            'faculty_name'     => 'required|string|max:255',
            'principal_name'   => 'required|string|max:255',
            'questions'        => 'required|array|min:1',
            'questions.*.type' => 'required|in:mcq,blank,descriptive',
            'questions.*.question' => 'required|string|max:2000',
            'questions.*.marks'    => 'required|integer|min:1|max:100',
        ]);

        $exam = CollegeExam::create([
            'college_admin_id'  => $college->id,
            'title'            => $request->title,
            'subject'          => $request->subject,
            'description'      => $request->description,
            'exam_date'        => $request->exam_date,
            'start_time'       => $request->start_time,
            'duration_minutes' => $request->duration_minutes,
            'status'           => 'scheduled',
            'faculty_name'     => $request->faculty_name,
            'principal_name'   => $request->principal_name,
        ]);

        $total = 0;
        foreach ($request->questions as $i => $q) {
            $correct = match ($q['type']) {
                'mcq'  => $q['correct_option'] ?? null,
                'blank' => $q['correct_text'] ?? null,
                default => $q['model_answer'] ?? null,
            };
            CollegeExamQuestion::create([
                'exam_id'       => $exam->id,
                'type'          => $q['type'],
                'question'      => $q['question'],
                'option_a'      => $q['option_a'] ?? null,
                'option_b'      => $q['option_b'] ?? null,
                'option_c'      => $q['option_c'] ?? null,
                'option_d'      => $q['option_d'] ?? null,
                'correct_answer' => $correct,
                'marks'         => (int) $q['marks'],
                'order'         => $i,
            ]);
            $total += (int) $q['marks'];
        }

        $exam->update(['total_marks' => $total]);

        // ── Email all approved students: Upcoming Exam notification ──
        $this->mailStudents(
            $college, $exam,
            '[ALERT] Upcoming Exam: ' . $exam->title . ' — ' . $exam->exam_date->format('d M Y'),
            'exam_upcoming',
            'Your college has scheduled a new exam. Log in to your Campus Portal to view full details and be ready on time.'
        );

        return redirect()->route('college.exams.show', $exam)
            ->with('success', 'Exam created! ' . $total . ' marks total. All students notified by email.');
    }

    // ── Exam detail: questions + attempts + rankings ────────────────────
    public function show(CollegeExam $exam)
    {
        $this->authorizeExam($exam);
        CollegeExam::syncStatuses($this->college()->id);

        $exam->load(['questions']);
        $attempts = CollegeExamAttempt::where('exam_id', $exam->id)
            ->with('student')
            ->get()
            ->sortByDesc(fn($a) => [$a->total_score, -$a->submitted_at?->timestamp]);

        $submitted = $attempts->where('status', 'submitted')->values();

        return view('college.exam-show', compact('exam', 'attempts', 'submitted'));
    }

    // ── Publish results ─────────────────────────────────────────────────
    public function publishResults(CollegeExam $exam)
    {
        $this->authorizeExam($exam);
        abort_unless(in_array($exam->status, ['results_progress', 'closed']), 403, 'Results can only be published after the exam is closed.');

        $exam->update([
            'status' => 'results_published',
            'results_published_at' => now(),
        ]);

        // ── Email all students: Result announcement ──
        $college = $this->college();
        $this->mailStudents(
            $college, $exam,
            '[SUCCESS] Results Published: ' . $exam->title . ' — Check Your Rank!',
            'exam_result_published',
            'Your college has officially published the results. Log in to your Campus Portal to see your marks, rank, and the Top 5 leaderboard.'
        );

        return back()->with('success', 'Results published! All students notified by email.');
    }

    // ── Delete exam (only before live) ──────────────────────────────────
    public function destroy(CollegeExam $exam)
    {
        $this->authorizeExam($exam);
        abort_unless($exam->status === 'scheduled', 403, 'Only upcoming exams can be deleted.');
        $exam->delete();
        return redirect()->route('college.exams')->with('success', 'Exam deleted.');
    }

    // ── Helper: email all approved students of the college ───────────────
    private function mailStudents($college, $exam, $subject, $mailType, $message): void
    {
        try {
            $students = $college->allStudents()->where('status', 'approved')->get(['name', 'college_email']);
            $link = url('/campus/exams');
            $date = $exam->exam_date->format('d M Y');
            $time = \Carbon\Carbon::parse($exam->start_time)->format('h:i A');
            $mins = $exam->duration_minutes;

            foreach ($students as $stu) {
                try {
                    $html = "
                    <div style='font-family:sans-serif;max-width:560px;margin:auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.08);'>
                        <div style='background:linear-gradient(135deg,#4f46e5,#7c3aed);padding:30px;text-align:center;'>
                            <div style='font-size:40px;'>📝</div>
                            <h1 style='color:#fff;font-size:19px;font-weight:900;margin:8px 0 4px;'>{$exam->title}</h1>
                            <p style='color:#ddd6fe;font-size:12px;margin:0;'>{$college->college_name}</p>
                        </div>
                        <div style='padding:26px;'>
                            <p style='color:#374151;'>Hi <strong>{$stu->name}</strong>,</p>
                            <p style='color:#374151;margin:10px 0;'>{$message}</p>
                            <div style='background:#f5f3ff;border:1px solid #ddd6fe;border-radius:10px;padding:14px;margin:14px 0;'>
                                <p style='color:#312e81;font-size:13px;margin:4px 0;'><strong>📅 Date:</strong> {$date}</p>
                                <p style='color:#312e81;font-size:13px;margin:4px 0;'><strong>⏰ Start Time:</strong> {$time} IST</p>
                                <p style='color:#312e81;font-size:13px;margin:4px 0;'><strong>⌛ Duration:</strong> {$mins} minutes</p>
                                <p style='color:#312e81;font-size:13px;margin:4px 0;'><strong>⭐ Total Marks:</strong> {$exam->total_marks}</p>
                            </div>
                            <div style='text-align:center;margin:18px 0;'>
                                <a href='{$link}' style='display:inline-block;padding:12px 26px;background:linear-gradient(135deg,#4f46e5,#7c3aed);color:#fff;border-radius:10px;text-decoration:none;font-weight:800;font-size:13px;'>Open Campus Portal →</a>
                            </div>
                            <p style='color:#9ca3af;font-size:11px;text-align:center;'>Learning Curve &bull; {$college->college_name}</p>
                        </div>
                    </div>";
                    GoogleMailHelper::sendRaw($stu->college_email, $subject, $html);

                    MailLog::create([
                        'mail_type'       => $mailType,
                        'recipient_email' => $stu->college_email,
                        'recipient_name'  => $stu->name,
                        'user_id'         => null,
                        'triggered_by'    => 'college_exam:' . $exam->id,
                        'success'         => true,
                        'error_message'   => null,
                    ]);
                } catch (\Throwable $e) {
                    try {
                        MailLog::create([
                            'mail_type'       => $mailType,
                            'recipient_email' => $stu->college_email,
                            'recipient_name'  => $stu->name,
                            'user_id'         => null,
                            'triggered_by'    => 'college_exam:' . $exam->id,
                            'success'         => false,
                            'error_message'   => substr($e->getMessage(), 0, 500),
                        ]);
                    } catch (\Throwable $e2) {}
                }
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Exam mail failed: ' . $e->getMessage());
        }
    }
}
