<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AdminInboxController extends Controller
{
    const WEBHOOK_URL = 'https://script.google.com/macros/s/AKfycbx952ULCq-VY0Hrjce63Ad03U3UXk7EvJTvZooecH_Kebxbp8g3Upqg-_tkOhQtLkSI5g/exec';

    /**
     * Show inbox dashboard
     */
    public function index(Request $request)
    {
        $query  = $request->get('q', 'in:inbox');
        $filter = $request->get('filter', 'inbox');

        $queryMap = [
            'inbox'    => 'in:inbox',
            'unread'   => 'in:inbox is:unread',
            'sent'     => 'in:sent',
            'starred'  => 'is:starred',
            'all'      => 'in:anywhere',
        ];
        $query = $queryMap[$filter] ?? 'in:inbox';

        // If user searched something specific
        if ($request->filled('search')) {
            $query = $request->search;
        }

        try {
            $response = Http::timeout(20)->withoutRedirecting()->get(self::WEBHOOK_URL, [
                'job'   => 'read_inbox',
                'query' => $query,
                'max'   => 40,
            ]);
            $raw   = $response->body();
            $data  = $response->json();

            if (!is_array($data)) {
                $mails = [];
                $error = 'Apps Script returned non-JSON response. Raw: ' . substr($raw, 0, 200);
            } elseif (!($data['success'] ?? false)) {
                $mails = [];
                $error = $data['error'] ?? 'Failed to load inbox';
            } else {
                $mails = $data['mails'] ?? [];
                $error = null;
            }
        } catch (\Throwable $e) {
            $mails = [];
            $error = $e->getMessage();
            Log::warning("Inbox fetch failed: " . $e->getMessage());
        }

        // Count unread
        $unreadCount = collect($mails)->where('is_unread', true)->count();

        return view('admin.inbox.index', compact('mails', 'error', 'filter', 'unreadCount'));
    }

    /**
     * View single mail thread
     */
    public function show(Request $request, string $threadId)
    {
        try {
            $response = Http::timeout(20)->withoutRedirecting()->get(self::WEBHOOK_URL, [
                'job'      => 'read_inbox',
                'query'    => 'rfc822msgid:' . $threadId . ' OR thread:' . $threadId,
                'max'      => 1,
            ]);
            $data  = $response->json();
            $mails = is_array($data) && ($data['success'] ?? false) ? ($data['mails'] ?? []) : [];
            $mail  = collect($mails)->firstWhere('thread_id', $threadId);

            if (!$mail) {
                $response2 = Http::timeout(20)->withoutRedirecting()->get(self::WEBHOOK_URL, [
                    'job'   => 'read_inbox',
                    'query' => 'in:anywhere',
                    'max'   => 50,
                ]);
                $data2 = $response2->json();
                $mail  = collect(is_array($data2) ? ($data2['mails'] ?? []) : [])->firstWhere('thread_id', $threadId);
            }

            if ($mail && ($mail['is_unread'] ?? false)) {
                Http::timeout(10)->withoutRedirecting()->get(self::WEBHOOK_URL, [
                    'job'       => 'mark_read',
                    'thread_id' => $threadId,
                ]);
            }

        } catch (\Throwable $e) {
            $mail  = null;
            Log::warning("Mail show failed: " . $e->getMessage());
        }

        return view('admin.inbox.show', compact('mail', 'threadId'));
    }

    /**
     * Send reply
     */
    public function reply(Request $request, string $threadId)
    {
        $request->validate([
            'body' => 'required|string|min:1|max:5000',
        ]);

        try {
            $html = nl2br(e($request->body));
            $html = "
            <div style='font-family:sans-serif;max-width:600px;margin:0 auto;padding:20px;'>
                <div style='background:#f0fdf4;border-left:4px solid #059669;padding:16px;border-radius:8px;margin-bottom:16px;'>
                    <p style='color:#065f46;font-size:12px;font-weight:bold;margin:0 0 4px;'>Learning Curve — Reply</p>
                </div>
                <div style='color:#1e293b;font-size:14px;line-height:1.6;'>
                    {$html}
                </div>
                <div style='margin-top:24px;padding-top:16px;border-top:1px solid #e2e8f0;'>
                    <p style='color:#94a3b8;font-size:11px;'>— Learning Curve Team</p>
                </div>
            </div>";

            $response = Http::timeout(20)->withoutRedirecting()->get(self::WEBHOOK_URL, [
                'job'       => 'reply_mail',
                'thread_id' => $threadId,
                'html'      => $html,
                'from_name' => 'Learning Curve',
            ]);

            $data = $response->json();

            if ($data['success'] ?? false) {
                return back()->with('success', '✅ Reply sent successfully!');
            } else {
                return back()->with('error', 'Reply failed: ' . ($data['error'] ?? 'Unknown error'));
            }
        } catch (\Throwable $e) {
            Log::error("Reply failed: " . $e->getMessage());
            return back()->with('error', 'Reply failed: ' . $e->getMessage());
        }
    }

    /**
     * Mark mail as read (AJAX)
     */
    public function markRead(Request $request)
    {
        $threadId = $request->thread_id;
        try {
            Http::timeout(10)->withoutRedirecting()->get(self::WEBHOOK_URL, [
                'job'       => 'mark_read',
                'thread_id' => $threadId,
            ]);
            return response()->json(['ok' => true]);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage()]);
        }
    }
}
