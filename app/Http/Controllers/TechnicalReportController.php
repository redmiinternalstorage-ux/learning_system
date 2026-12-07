<?php

namespace App\Http\Controllers;

use App\Models\TechnicalReport;
use App\Models\TechnicalReportUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TechnicalReportController extends Controller
{
    // ── My Reports (list + new report form) ──────────────────────────────
    public function index()
    {
        $reports = TechnicalReport::where('user_id', Auth::id())
            ->with('updatesLog.changedBy')
            ->latest()
            ->paginate(10);

        $stats = [
            'total'     => TechnicalReport::where('user_id', Auth::id())->count(),
            'pending'   => TechnicalReport::where('user_id', Auth::id())->where('status', 'pending')->count(),
            'active'    => TechnicalReport::where('user_id', Auth::id())->whereIn('status', ['in_progress', 'under_working'])->count(),
            'solved'    => TechnicalReport::where('user_id', Auth::id())->where('status', 'solved')->count(),
        ];

        return view('tech-reports.index', compact('reports', 'stats'));
    }

    // ── Submit new technical report ─────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:200',
            'description' => 'required|string|max:5000',
            'page_url'    => 'nullable|url|max:500',
            'browser'     => 'nullable|string|max:100',
            'device_type' => 'nullable|in:desktop,mobile,tablet',
            'priority'    => 'required|in:low,medium,high,urgent',
            'screenshot'  => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:5120', // 5MB
        ], [
            'screenshot.image' => 'The screenshot must be an image file.',
            'screenshot.max'    => 'Screenshot must be smaller than 5MB.',
        ]);

        $data = [
            'user_id'     => Auth::id(),
            'title'       => $request->title,
            'description' => $request->description,
            'page_url'    => $request->page_url,
            'browser'     => $request->browser,
            'device_type' => $request->device_type,
            'priority'    => $request->priority,
            'status'      => 'pending',
        ];

        if ($request->hasFile('screenshot')) {
            $path = $request->file('screenshot')->store('tech-screenshots', 'public');
            $data['screenshot_path'] = $path;
        }

        $report = TechnicalReport::create($data);

        // Initial history entry
        TechnicalReportUpdate::create([
            'report_id'  => $report->id,
            'old_status' => null,
            'new_status' => 'pending',
            'note'       => 'Report submitted by user and is awaiting Technical Team review.',
            'changed_by'  => Auth::id(),
        ]);

        // Notify admins (blue-tick notification)
        try {
            $admins = \App\Models\User::where('role', 'admin')->where('is_blocked', false)->get();
            foreach ($admins as $admin) {
                \App\Models\UserNotification::send(
                    $admin->id,
                    '🛠 New Tech Report #' . $report->id,
                    Auth::user()->name . ' reported: "' . \Illuminate\Support\Str::limit($report->title, 60) . '"',
                    'info',
                    route('admin.tech.show', $report)
                );
            }
        } catch (\Throwable $e) {}

        return redirect()->route('tech-reports.show', $report)
            ->with('success', '✅ Report #' . $report->id . ' submitted! The Technical Team will review it soon.');
    }

    // ── View single report (user side) ──────────────────────────────────
    public function show(TechnicalReport $report)
    {
        abort_if($report->user_id !== Auth::id(), 403);
        $report->load('updatesLog.changedBy');
        return view('tech-reports.show', compact('report'));
    }

    // ── User adds extra info to own report ──────────────────────────────
    public function addNote(Request $request, TechnicalReport $report)
    {
        abort_if($report->user_id !== Auth::id(), 403);
        abort_if(in_array($report->status, ['solved', 'rejected']), 403);

        $request->validate(['note' => 'required|string|max:2000']);

        TechnicalReportUpdate::create([
            'report_id'  => $report->id,
            'old_status' => $report->status,
            'new_status' => $report->status,
            'note'       => '[User] ' . $request->note,
            'changed_by' => Auth::id(),
        ]);

        return back()->with('success', 'Additional information added to the report.');
    }
}
