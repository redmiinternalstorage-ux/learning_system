<?php

namespace App\Http\Controllers;

use App\Helpers\MailLogger;
use App\Models\TechnicalReport;
use App\Models\TechnicalReportUpdate;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminTechnicalController extends Controller
{
    // ── Panel Dashboard — all reports with filters ───────────────────────
    public function index(Request $request)
    {
        try {
            $query = TechnicalReport::with(['user', 'assignee']);

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            if ($request->filled('priority')) {
                $query->where('priority', $request->priority);
            }
            if ($request->filled('search')) {
                $s = $request->search;
                $query->where(function ($q) use ($s) {
                    $q->where('title', 'like', "%{$s}%")
                      ->orWhere('description', 'like', "%{$s}%")
                      ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$s}%"));
                });
            }

            switch ($request->sort) {
                case 'oldest':   $query->oldest(); break;
                case 'priority': $query->orderByRaw("CASE priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END"); break;
                default:         $query->latest(); break;
            }

            $reports = $query->paginate(15)->withQueryString();
        } catch (\Throwable $e) {
            $reports = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15);
            session()->flash('error', 'Technical reports table is not set up yet. <a href="/run-campus-setup" class="underline font-bold">Run Setup →</a>');
        }

        // Stats (single aggregate)
        $stats = ['total' => 0, 'pending' => 0, 'in_progress' => 0, 'under_working' => 0, 'solved' => 0, 'rejected' => 0];
        try {
            $counts = TechnicalReport::selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status');
            $stats = [
                'total'         => array_sum($counts->all()) ?: 0,
                'pending'       => (int) ($counts['pending']       ?? 0),
                'in_progress'   => (int) ($counts['in_progress']   ?? 0),
                'under_working' => (int) ($counts['under_working'] ?? 0),
                'solved'        => (int) ($counts['solved']        ?? 0),
                'rejected'      => (int) ($counts['rejected']      ?? 0),
            ];
        } catch (\Throwable $e) {}

        $techStaff = User::whereIn('role', ['admin', 'staff'])->where('is_blocked', false)->get();

        return view('admin.tech.index', compact('reports', 'stats', 'techStaff'));
    }

    // ── Report detail + history timeline ────────────────────────────────
    public function show(TechnicalReport $report)
    {
        $report->load(['user', 'assignee', 'updatesLog.changedBy']);
        $techStaff = User::whereIn('role', ['admin', 'staff'])->where('is_blocked', false)->get();
        return view('admin.tech.show', compact('report', 'techStaff'));
    }

    // ── Update status (with valid transition + history + notify user) ──
    public function updateStatus(Request $request, TechnicalReport $report)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,under_working,solved,rejected',
            'note'   => 'nullable|string|max:2000',
        ]);

        $new = $request->status;
        $old = $report->status;

        if ($old === $new) {
            return back()->with('info', 'Status is already "' . TechnicalReport::$statuses[$new]['label'] . '".');
        }

        if (!TechnicalReport::canTransition($old, $new)) {
            return back()->with('error', "Invalid transition: {$old} → {$new} is not allowed.");
        }

        $now = now();
        $report->status = $new;

        // Auto timestamps: start when work begins, solved when solved
        if (in_array($new, ['in_progress', 'under_working']) && !$report->started_at) {
            $report->started_at = $now;
        }
        if ($new === 'solved') {
            $report->solved_at = $now;
        }
        if ($old === 'solved' && $new !== 'solved') {
            $report->solved_at = null; // reopened
        }

        $report->save();

        // History entry
        TechnicalReportUpdate::create([
            'report_id'  => $report->id,
            'old_status' => $old,
            'new_status' => $new,
            'note'       => $request->note ?: 'Status changed by Technical Team.',
            'changed_by' => Auth::id(),
        ]);

        // Blue-tick notification to user
        try {
            $label = TechnicalReport::$statuses[$new]['label'];
            $icons = ['pending' => 'fa-hourglass-half', 'in_progress' => 'fa-spinner', 'under_working' => 'fa-screwdriver-wrench', 'solved' => 'fa-circle-check', 'rejected' => 'fa-circle-xmark'];
            $types = ['pending' => 'info', 'in_progress' => 'info', 'under_working' => 'update', 'solved' => 'success', 'rejected' => 'warning'];
            UserNotification::send(
                $report->user_id,
                "🛠 Report #{$report->id}: {$label}",
                'Your report "' . \Illuminate\Support\Str::limit($report->title, 50) . '" is now ' . $label . ($request->note ? ' — ' . \Illuminate\Support\Str::limit($request->note, 80) : ''),
                $types[$new] ?? 'info',
                route('tech-reports.show', $report)
            );
        } catch (\Throwable $e) {}

        // Email notification to user
        try {
            $user = $report->user;
            $label = TechnicalReport::$statuses[$new]['label'];
            MailLogger::log(
                "tech_report_{$new}",
                $user->email, $user->name, $user->id,
                fn() => new \App\Mail\TechReportStatusMail($report, $label, $request->note),
                'technical_team'
            );
        } catch (\Throwable $e) {}

        return back()->with('success', "✅ Report #{$report->id} status updated to \"{$label}\". User notified.");
    }

    // ── Assign a tech member ────────────────────────────────────────────
    public function assign(Request $request, TechnicalReport $report)
    {
        $request->validate(['assigned_to' => 'nullable|exists:users,id']);

        $member = $request->assigned_to ? User::find($request->assigned_to) : null;
        $report->update(['assigned_to' => $request->assigned_to]);

        TechnicalReportUpdate::create([
            'report_id'  => $report->id,
            'old_status' => $report->status,
            'new_status' => $report->status,
            'note'       => $member
                ? "Assigned to {$member->name} for investigation."
                : 'Assignment cleared.',
            'changed_by' => Auth::id(),
        ]);

        // Notify assigned tech member
        if ($member) {
            try {
                UserNotification::send(
                    $member->id,
                    "🛠 Assigned Report #{$report->id}",
                    'You have been assigned technical report: "' . \Illuminate\Support\Str::limit($report->title, 60) . '"',
                    'info',
                    route('admin.tech.show', $report)
                );
            } catch (\Throwable $e) {}
        }

        return back()->with('success', $member ? "Assigned to {$member->name}." : 'Assignment cleared.');
    }

    // ── Save admin note (without status change) ─────────────────────────
    public function note(Request $request, TechnicalReport $report)
    {
        $request->validate(['note' => 'required|string|max:3000']);

        $report->update(['admin_notes' => $request->note]);

        TechnicalReportUpdate::create([
            'report_id'  => $report->id,
            'old_status' => $report->status,
            'new_status' => $report->status,
            'note'       => '[Tech Team] ' . $request->note,
            'changed_by' => Auth::id(),
        ]);

        return back()->with('success', 'Investigation note saved.');
    }
}
