<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AdminInboxController extends Controller
{
    const WEBHOOK_URL = 'https://script.google.com/macros/s/AKfycbxRrifB6cv0kz4kgfpy5dSPoiJ7S7yMSfCgPgIO5XQ8gHQCOgaXONMM7sfthuzG7bkx/exec';

    /** Call Apps Script — follows redirects, returns parsed JSON or null */
    private function callScript(array $params, int $timeout = 25): ?array
    {
        try {
            // Apps Script redirects GET to actual URL — must follow redirects
            $response = Http::timeout($timeout)
                ->withOptions(['allow_redirects' => true])
                ->get(self::WEBHOOK_URL, $params);

            $body = $response->body();

            // Strip any HTML wrapper Google sometimes adds
            if (strpos($body, '{') !== false) {
                $json = substr($body, strpos($body, '{'));
                $endPos = strrpos($json, '}');
                if ($endPos !== false) {
                    $json = substr($json, 0, $endPos + 1);
                }
                return json_decode($json, true);
            }

            return $response->json();
        } catch (\Throwable $e) {
            Log::warning("Apps Script call failed: " . $e->getMessage());
            return null;
        }
    }

    /** Show inbox */
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'inbox');

        $queryMap = [
            'inbox'    => 'in:inbox',
            'unread'   => 'in:inbox is:unread',
            'sent'     => 'in:sent',
            'starred'  => 'is:starred',
            'all'      => 'in:anywhere',
        ];
        $query = $queryMap[$filter] ?? 'in:inbox';

        if ($request->filled('search')) {
            $query = $request->get('search');
        }

        $mails       = [];
        $error       = null;
        $rawResponse = null;

        $data = $this->callScript([
            'job'   => 'read_inbox',
            'query' => $query,
            'max'   => '30',
        ]);

        if ($data === null) {
            $error = 'Could not connect to Google Apps Script. Please check the deployment URL and permissions.';
        } elseif (!($data['success'] ?? false)) {
            $error = $data['error'] ?? 'Apps Script returned an error. Make sure Gmail access is authorized.';
        } else {
            $mails = $data['mails'] ?? [];
        }

        $unreadCount = collect($mails)->filter(fn($m) => $m['is_unread'] ?? false)->count();

        return view('admin.inbox.index', compact('mails', 'error', 'filter', 'unreadCount'));
    }

    /** Show single mail */
    public function show(Request $request, string $threadId)
    {
        $mail = null;

        // Fetch all recent mails and find by thread_id
        $data = $this->callScript([
            'job'   => 'read_inbox',
            'query' => 'in:anywhere',
            'max'   => '50',
        ]);

        if (is_array($data) && ($data['success'] ?? false)) {
            $mail = collect($data['mails'] ?? [])->firstWhere('thread_id', $threadId);
        }

        // Auto mark as read
        if ($mail && ($mail['is_unread'] ?? false)) {
            $this->callScript(['job' => 'mark_read', 'thread_id' => $threadId], 10);
        }

        return view('admin.inbox.show', compact('mail', 'threadId'));
    }

    /** Send reply */
    public function reply(Request $request, string $threadId)
    {
        $request->validate(['body' => 'required|string|min:1|max:5000']);

        $bodyText = $request->body;
        $html = "
        <div style='font-family:sans-serif;max-width:600px;margin:0 auto;padding:20px;color:#1e293b;'>
            <div style='background:#f0fdf4;border-left:4px solid #059669;padding:12px 16px;border-radius:8px;margin-bottom:16px;'>
                <strong style='color:#065f46;font-size:12px;'>Learning Curve — Reply</strong>
            </div>
            <div style='font-size:14px;line-height:1.7;white-space:pre-wrap;'>" . htmlspecialchars($bodyText) . "</div>
            <div style='margin-top:20px;padding-top:12px;border-top:1px solid #e2e8f0;color:#94a3b8;font-size:11px;'>
                Learning Curve Team • noreplychatzone@gmail.com
            </div>
        </div>";

        $data = $this->callScript([
            'job'       => 'reply_mail',
            'thread_id' => $threadId,
            'html'      => $html,
            'from_name' => 'Learning Curve',
        ], 25);

        if (is_array($data) && ($data['success'] ?? false)) {
            return back()->with('success', '✅ Reply sent successfully!');
        }

        $errMsg = is_array($data) ? ($data['error'] ?? 'Unknown error') : 'No response from Apps Script';
        return back()->with('error', 'Reply failed: ' . $errMsg);
    }

    /** Mark read (AJAX) */
    public function markRead(Request $request)
    {
        $data = $this->callScript([
            'job'       => 'mark_read',
            'thread_id' => $request->thread_id ?? '',
        ], 10);

        return response()->json(['ok' => is_array($data) && ($data['success'] ?? false)]);
    }
}
