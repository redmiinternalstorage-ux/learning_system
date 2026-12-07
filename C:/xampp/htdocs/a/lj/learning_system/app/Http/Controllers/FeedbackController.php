<?php

namespace App\Http\Controllers;

use App\Models\CourseFeedback;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    /**
     * Submit or update feedback for a course.
     */
    public function store(Request $request, Course $course)
    {
        $request->validate([
            'emoji_rating' => ['required', 'integer', 'between:1,5'],
            'comment'      => ['nullable', 'string', 'max:1000'],
        ]);

        $user = Auth::user();

        // Verify user is enrolled in this course
        $enrolled = $user->courses()->where('courses.id', $course->id)->exists();
        if (!$enrolled) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['error' => 'You must be enrolled to leave feedback.'], 403);
            }
            return back()->withErrors(['feedback' => 'You must be enrolled in this course to submit feedback.']);
        }

        CourseFeedback::updateOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id],
            ['emoji_rating' => $request->emoji_rating, 'comment' => $request->comment]
        );

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Feedback submitted! Thank you 🎉']);
        }

        return back()->with('success', 'Feedback submitted! Thank you 🎉');
    }

    /**
     * Admin view: all feedbacks with stats.
     */
    public function adminIndex(Request $request)
    {
        $query = CourseFeedback::with(['user', 'course'])
            ->latest();

        // Filter by rating
        if ($request->filled('rating')) {
            $query->where('emoji_rating', $request->rating);
        }

        // Filter by course
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        // Search by student name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }

        $feedbacks = $query->paginate(20)->withQueryString();

        // Stats
        $stats = [
            'total'   => CourseFeedback::count(),
            'average' => round(CourseFeedback::avg('emoji_rating') ?? 0, 1),
            'by_rating' => CourseFeedback::selectRaw('emoji_rating, count(*) as cnt')
                ->groupBy('emoji_rating')
                ->pluck('cnt', 'emoji_rating')
                ->toArray(),
        ];

        $courses = Course::orderBy('title')->pluck('title', 'id');

        return view('admin.feedbacks.index', compact('feedbacks', 'stats', 'courses'));
    }
}
