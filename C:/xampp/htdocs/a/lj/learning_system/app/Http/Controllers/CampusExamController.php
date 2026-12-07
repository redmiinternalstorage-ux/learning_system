<?php

namespace App\Http\Controllers;

use App\Models\CollegeExam;
use App\Models\CollegeExamAnswer;
use App\Models\CollegeExamAttempt;
use App\Models\CollegeExamQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CampusExamController extends Controller
{
    private function student()
    {
        return Auth::guard('campus')->user();
    }

    // ── Student: All exams of my college ────────────────────────────────
    public function index()
    {
        $student = $this->student();

        $collegeAdminId = $student->college_admin_id;
        if (!$collegeAdminId) {
            // legacy: find college admin by college_name
            $admin = \App\Models\CollegeAdmin::whereRaw('LOWER(college_name) = LOWER(?)', [$student->college_name ?? ''])->first();
            $collegeAdminId = $admin?->id;
        }

        CollegeExam::syncStatuses($collegeAdminId);

        $exams = $collegeAdminId
            ? CollegeExam::where('college_admin_id', $collegeAdminId)->withCount('attempts')->latest('exam_date')->get()
            : collect();

        // My attempts keyed by exam
        $myAttempts = CollegeExamAttempt::where('campus_student_id', $student->id)
            ->get()->keyBy('exam_id');

        return view('campus.exams', compact('student', 'exams', 'myAttempts'));
    }

    // ── Student: Take exam (only when live) ─────────────────────────────
    public function take(CollegeExam $exam)
    {
        $student = $this->student();
        CollegeExam::syncStatuses();

        abort_if($exam->status !== 'live', 403, 'This exam is not live right now.');
        abort_if($this->studentCollege($student) !== $exam->college_admin_id, 403);

        // Existing attempt?
        $attempt = CollegeExamAttempt::where('exam_id', $exam->id)
            ->where('campus_student_id', $student->id)
            ->first();

        $now = now();
        $end = $exam->endAt();

        if (!$attempt) {
            $attempt = CollegeExamAttempt::create([
                'exam_id'           => $exam->id,
                'campus_student_id' => $student->id,
                'started_at'        => $now,
                'status'            => 'in_progress',
            ]);
        } else {
            abort_if($attempt->status === 'submitted', 403, 'You have already submitted this exam.');
            // Resume — if time is over, auto-submit
            if ($now->gte($end)) {
                $this->gradeAttempt($attempt, true);
                return redirect()->route('campus.exams')->with('info', 'Time was over — your exam was auto-submitted.');
            }
        }

        $exam->load('questions');

        $answered = CollegeExamAnswer::where('attempt_id', $attempt->id)->get()->keyBy('question_id');

        $secondsLeft = max(0, $now->diffInSeconds($end));

        return view('campus.exam-take', compact('exam', 'attempt', 'answered', 'secondsLeft'));
    }

    // ── Student: Save one answer (AJAX, keep-alive) ────────────────────
    public function saveAnswer(Request $request, CollegeExam $exam)
    {
        $student = $this->student();
        $attempt = CollegeExamAttempt::where('exam_id', $exam->id)
            ->where('campus_student_id', $student->id)
            ->where('status', 'in_progress')
            ->firstOrFail();

        $request->validate([
            'question_id' => 'required|exists:college_exam_questions,id',
            'selected_option' => 'nullable|in:a,b,c,d',
            'answer_text' => 'nullable|string|max:5000',
        ]);

        CollegeExamAnswer::updateOrCreate(
            ['attempt_id' => $attempt->id, 'question_id' => $request->question_id],
            [
                'selected_option' => $request->selected_option,
                'answer_text'     => $request->answer_text,
            ]
        );

        return response()->json(['ok' => true]);
    }

    // ── Student: Submit exam ────────────────────────────────────────────
    public function submit(CollegeExam $exam)
    {
        $student = $this->student();
        $attempt = CollegeExamAttempt::where('exam_id', $exam->id)
            ->where('campus_student_id', $student->id)
            ->where('status', 'in_progress')
            ->firstOrFail();

        $this->gradeAttempt($attempt, now()->gte($exam->endAt()));

        return redirect()->route('campus.exams')
            ->with('success', 'Exam submitted! Your answers have been recorded. Results will appear once your college publishes them.');
    }

    // ── Student: View result (only when published) ───────────────────────
    public function result(CollegeExam $exam)
    {
        $student = $this->student();
        abort_if($exam->status !== 'results_published', 403, 'Results are not published yet.');

        $attempt = CollegeExamAttempt::where('exam_id', $exam->id)
            ->where('campus_student_id', $student->id)
            ->firstOrFail();

        $attempt->load(['answers.question', 'exam']);

        $rank = $attempt->rank();

        $top5 = CollegeExamAttempt::where('exam_id', $exam->id)
            ->where('status', 'submitted')
            ->with('student')
            ->get()
            ->sortByDesc(fn($a) => [$a->total_score, -$a->submitted_at?->timestamp])
            ->take(5);

        $totalStudents = CollegeExamAttempt::where('exam_id', $exam->id)->where('status', 'submitted')->count();

        $college = $exam->college;

        return view('campus.exam-result', compact('exam', 'attempt', 'rank', 'top5', 'totalStudents', 'college'));
    }

    // ── Grading engine (auto results) ───────────────────────────────────
    private function gradeAttempt(CollegeExamAttempt $attempt, bool $auto): int
    {
        $questions = CollegeExamQuestion::where('exam_id', $attempt->exam_id)->get();
        $score = 0;

        foreach ($questions as $q) {
            $ans = CollegeExamAnswer::where('attempt_id', $attempt->id)
                ->where('question_id', $q->id)->first();

            $correct = false;
            $awarded = 0;

            if ($ans) {
                if ($q->isMcq()) {
                    $correct = $ans->selected_option === trim((string)$q->correct_answer);
                } elseif ($q->isBlank()) {
                    $correct = $ans->answer_text !== null
                        && trim(mb_strtolower($ans->answer_text)) === trim(mb_strtolower((string)$q->correct_answer));
                }
                // Descriptive: awarded full marks are entered; auto-award model marks if matches
                elseif ($q->isDescriptive()) {
                    if ($ans->answer_text !== null && trim(mb_strtolower($ans->answer_text)) === trim(mb_strtolower((string)($q->correct_answer ?? '')))) {
                        $correct = true;
                    } else {
                        // Pending manual review — award zero for now, college can later adjust
                        $correct = false;
                    }
                }
                if ($correct) $awarded = (int) $q->marks;
            }

            if ($ans) {
                $ans->update(['is_correct' => $correct, 'marks_awarded' => $awarded]);
            } else {
                $ans = CollegeExamAnswer::create([
                    'attempt_id'  => $attempt->id,
                    'question_id' => $q->id,
                    'is_correct'  => false,
                    'marks_awarded' => 0,
                ]);
            }
            $score += $awarded;
        }

        $attempt->update([
            'total_score'  => $score,
            'status'       => 'submitted',
            'submitted_at' => $attempt->submitted_at ?? now(),
            'auto_submitted' => $auto,
        ]);

        return $score;
    }

    private function studentCollege($student): ?int
    {
        if ($student->college_admin_id) return $student->college_admin_id;
        $admin = \App\Models\CollegeAdmin::whereRaw('LOWER(college_name) = LOWER(?)', [$student->college_name ?? ''])->first();
        return $admin?->id;
    }
}
