<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /** Get unread count (AJAX polling) */
    public function count()
    {
        try {
            $count = UserNotification::where('user_id', Auth::id())
                ->where('is_read', false)->count();
            return response()->json(['count' => $count]);
        } catch (\Throwable $e) {
            return response()->json(['count' => 0]);
        }
    }

    /** Get all notifications (AJAX) */
    public function fetch()
    {
        try {
            $notifs = UserNotification::where('user_id', Auth::id())
                ->latest()->take(20)->get()->map(fn($n) => [
                    'id'       => $n->id,
                    'type'     => $n->type,
                    'title'    => $n->title,
                    'message'  => $n->message,
                    'icon'     => $n->icon,
                    'color'    => $n->color,
                    'link'     => $n->link,
                    'is_read'  => $n->is_read,
                    'ago'      => $n->created_at->diffForHumans(),
                    'time'     => $n->created_at->format('d M, h:i A'),
                ]);
            return response()->json(['ok' => true, 'notifications' => $notifs]);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'notifications' => []]);
        }
    }

    /** Mark one as read */
    public function markRead(Request $request)
    {
        try {
            UserNotification::where('user_id', Auth::id())
                ->where('id', $request->id)
                ->update(['is_read' => true, 'read_at' => now()]);
            return response()->json(['ok' => true]);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false]);
        }
    }

    /** Mark all as read */
    public function markAllRead()
    {
        try {
            UserNotification::where('user_id', Auth::id())
                ->where('is_read', false)
                ->update(['is_read' => true, 'read_at' => now()]);
            return response()->json(['ok' => true]);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false]);
        }
    }
}
