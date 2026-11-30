<?php

namespace App\Http\Controllers;

use App\Helpers\ActivityLogger;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminNotificationController extends Controller
{
    /** Notification management page */
    public function index()
    {
        $recent = UserNotification::with(['user', 'sender'])
            ->latest()->paginate(30);

        $stats = [
            'total'  => UserNotification::count(),
            'unread' => UserNotification::where('is_read', false)->count(),
            'today'  => UserNotification::whereDate('created_at', today())->count(),
        ];

        $users = User::orderBy('name')->get(['id', 'name', 'email', 'role']);

        return view('admin.notifications.index', compact('recent', 'stats', 'users'));
    }

    /** Send notification to user(s) or broadcast */
    public function send(Request $request)
    {
        $request->validate([
            'target'    => 'required|in:all,role,users',
            'role'      => 'required_if:target,role|nullable|in:student,instructor,staff,finance',
            'user_ids'  => 'required_if:target,users|nullable|array',
            'user_ids.*'=> 'exists:users,id',
            'type'      => 'required|in:info,success,warning,alert,update,promo',
            'title'     => 'required|string|max:100',
            'message'   => 'required|string|max:500',
            'link'      => 'nullable|url|max:300',
        ]);

        $admin = Auth::user();
        $count = 0;

        try {
            if ($request->target === 'all') {
                $count = UserNotification::broadcast(
                    $request->title, $request->message,
                    $request->type, $request->link, $admin->id
                );
            } elseif ($request->target === 'role') {
                $count = UserNotification::broadcast(
                    $request->title, $request->message,
                    $request->type, $request->link, $admin->id, $request->role
                );
            } else {
                foreach ($request->user_ids as $uid) {
                    UserNotification::send(
                        (int)$uid, $request->title, $request->message,
                        $request->type, $request->link, $admin->id
                    );
                    $count++;
                }
            }

            ActivityLogger::log('notification.sent', 'UserNotification', null,
                $request->title, "Target: {$request->target}, Count: {$count}");

            return response()->json([
                'ok'      => true,
                'message' => "✅ Notification sent to {$count} user(s).",
                'count'   => $count,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /** Delete all notifications */
    public function clear()
    {
        UserNotification::truncate();
        return back()->with('success', 'All notifications cleared.');
    }
}
