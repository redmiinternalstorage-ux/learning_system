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

        return view('admin.notifications.index', compact('recent', 'stats'));
    }

    /** Auto-send a random motivational notification to a random user */
    public function autoSend()
    {
        $messages = [
            ['title' => '🚀 Keep Learning!',        'message' => 'You\'re doing amazing! Complete your next lesson and stay ahead of the curve.', 'type' => 'info'],
            ['title' => '🎯 Daily Goal Reminder',    'message' => 'Have you checked your progress today? Every step counts towards your certificate!', 'type' => 'update'],
            ['title' => '⭐ New Course Available',   'message' => 'Explore the latest courses added to your learning platform. Start something new today!', 'type' => 'info'],
            ['title' => '🏆 You\'re on a Streak!',  'message' => 'Consistency is the key to mastery. Keep showing up every day!', 'type' => 'success'],
            ['title' => '💡 Pro Tip',                'message' => 'Did you know? Students who complete tasks regularly score 40% better. Try submitting a task today!', 'type' => 'info'],
            ['title' => '📚 Course Update',          'message' => 'New content has been added to courses you\'re enrolled in. Check it out now!', 'type' => 'update'],
            ['title' => '✅ Well Done!',             'message' => 'Your dedication to learning is inspiring. Keep going — your certificate is closer than you think!', 'type' => 'success'],
            ['title' => '🔔 Don\'t Miss Out',        'message' => 'Log in and check your dashboard for new announcements and updates!', 'type' => 'alert'],
            ['title' => '🌟 Achievement Unlocked',   'message' => 'Your learning journey is building real skills. Stay focused and finish strong!', 'type' => 'success'],
            ['title' => '📝 Task Reminder',          'message' => 'You have pending tasks waiting for your submission. Complete them to earn full marks!', 'type' => 'warning'],
        ];

        try {
            $user = User::where('role', 'student')->inRandomOrder()->first();

            if (!$user) {
                return response()->json(['ok' => false, 'message' => 'No students found.'], 404);
            }

            $msg = $messages[array_rand($messages)];

            UserNotification::send(
                $user->id,
                $msg['title'],
                $msg['message'],
                $msg['type'],
                null,
                Auth::id()
            );

            ActivityLogger::log('notification.auto_sent', 'UserNotification', null,
                $msg['title'], "Auto-sent to: {$user->name} ({$user->email})");

            return response()->json([
                'ok'        => true,
                'message'   => "✅ Notification sent to {$user->name}.",
                'recipient' => $user->name,
                'title'     => $msg['title'],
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
