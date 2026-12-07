<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminInboxController extends Controller
{
    const WEBHOOK_URL = 'https://script.google.com/macros/s/AKfycbxRrifB6cv0kz4kgfpy5dSPoiJ7S7yMSfCgPgIO5XQ8gHQCOgaXONMM7sfthuzG7bkx/exec';

    /**
     * Call Apps Script using raw cURL — most reliable for redirect handling
     */
    private function callScript(array $params, int $timeout = 25): ?array
    {
        try {
            $url = self::WEBHOOK_URL . '?' . http_build_query($params);

            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL            => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,  // Follow 302 redirects
                CURLOPT_MAXREDIRS      => 5,
                CURLOPT_TIMEOUT        => $timeout,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_USERAGENT      => 'Mozilla/5.0 Laravel/LearningCurve',
                CURLOPT_HTTPHEADER     => [
                    'Accept: application/json',
                    'Content-Type: application/json',
                ],
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error    = curl_error($ch);
            curl_close($ch);

            if ($error) {
                Log::warning("Inbox cURL error: " . $error);
                return null;
            }

            if (!$response) {
                Log::warning("Inbox empty response (HTTP {$httpCode})");
                return null;
            }

            // Extract JSON from response (strip any HTML wrapper)
            $json = $response;
            $start = strpos($response, '{');
            if ($start !== false) {
                $end = strrpos($response, '}');
                if ($end !== false) {
                    $json = substr($response, $start, $end - $start + 1);
                }
            }

            $data = json_decode($json, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::warning("Inbox JSON parse error. Raw: " . substr($response, 0, 300));
                return ['success' => false, 'error' => 'JSON parse error. Raw response: ' . substr($response, 0, 200)];
            }

            return $data;

        } catch (\Throwable $e) {
            Log::warning("Inbox callScript exception: " . $e->getMessage());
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

        $mails = [];
        $error = null;

        $data = $this->callScript([
            'job'   => 'read_inbox',
            'query' => $query,
            'max'   => '30',
        ]);

        if ($data === null) {
            $error = 'Connection failed. Apps Script did not respond.';
        } elseif (!($data['success'] ?? false)) {
            $error = $data['error'] ?? 'Apps Script error — check deployment and permissions.';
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

        $data = $this->callScript([
            'job'   => 'read_inbox',
            'query' => 'in:anywhere',
            'max'   => '50',
        ]);

        if (is_array($data) && ($data['success'] ?? false)) {
            $mail = collect($data['mails'] ?? [])->firstWhere('thread_id', $threadId);
        }

        if ($mail && ($mail['is_unread'] ?? false)) {
            $this->callScript(['job' => 'mark_read', 'thread_id' => $threadId], 10);
        }

        return view('admin.inbox.show', compact('mail', 'threadId'));
    }

    /** Send reply */
    public function reply(Request $request, string $threadId)
    {
        $request->validate(['body' => 'required|string|min:1|max:5000']);

        $html = "<div style='font-family:sans-serif;max-width:600px;margin:0 auto;padding:20px;color:#1e293b;'>"
              . "<div style='background:#f0fdf4;border-left:4px solid #059669;padding:12px;border-radius:8px;margin-bottom:16px;'>"
              . "<strong style='color:#065f46;font-size:12px;'>Learning Curve — Reply</strong>"
              . "</div>"
              . "<div style='font-size:14px;line-height:1.7;white-space:pre-wrap;'>" . htmlspecialchars($request->body) . "</div>"
              . "<div style='margin-top:20px;padding-top:12px;border-top:1px solid #e2e8f0;color:#94a3b8;font-size:11px;'>"
              . "Learning Curve Team</div></div>";

        $data = $this->callScript([
            'job'       => 'reply_mail',
            'thread_id' => $threadId,
            'html'      => $html,
            'from_name' => 'Learning Curve',
        ], 25);

        if (is_array($data) && ($data['success'] ?? false)) {
            return back()->with('success', '✅ Reply sent!');
        }

        $errMsg = is_array($data) ? ($data['error'] ?? 'Unknown') : 'No response';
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
