<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ticket Status Updated - Learning Curve</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;">

@php
    $statusColors = ['open' => '#d97706', 'in_progress' => '#2563eb', 'resolved' => '#059669', 'closed' => '#4b5563'];
    $sc = $statusColors[$newStatus] ?? '#059669';
@endphp

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f1f5f9;">
<tr>
<td align="center" style="padding:24px 12px;">

<table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px;background-color:#ffffff;">

  {{-- ===== HEADER ===== --}}
  <tr>
    <td bgcolor="#059669" style="background-color:#059669;padding:28px 40px;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
          <td width="52" style="vertical-align:middle;">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td bgcolor="#ffffff" width="44" height="44" align="center" valign="middle" style="background-color:#ffffff;width:44px;height:44px;border-radius:10px;color:#059669;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:20px;font-weight:700;">LC</td>
              </tr>
            </table>
          </td>
          <td style="vertical-align:middle;padding-left:14px;">
            <span style="color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:20px;font-weight:700;">Learning Curve</span><br>
            <span style="color:#d1fae5;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:12px;letter-spacing:1px;text-transform:uppercase;">Support Ticket Update</span>
          </td>
        </tr>
      </table>
    </td>
  </tr>

  {{-- ===== BODY ===== --}}
  <tr>
    <td style="padding:36px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <span style="display:inline-block;background-color:#f8fafc;border:1px solid #cbd5e1;color:#475569;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:5px 12px;border-radius:4px;">[INFO] Ticket #{{ $ticketId }}</span>
      <h1 style="margin:16px 0 8px;font-size:24px;line-height:1.3;color:#0f172a;">Your ticket status has changed</h1>
      <p style="margin:0 0 20px;font-size:15px;line-height:1.7;color:#475569;">
        Hello <strong>{{ $recipientName }}</strong>, the status of your support ticket
        <strong>{{ $ticketSubject }}</strong> has been updated.
      </p>
    </td>
  </tr>

  {{-- ===== STATUS BADGE ===== --}}
  <tr>
    <td align="center" style="padding:8px 40px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <span style="display:inline-block;background-color:{{ $sc }};color:#ffffff;font-size:14px;font-weight:700;text-transform:uppercase;letter-spacing:1px;padding:10px 28px;border-radius:6px;">Status: {{ ucfirst(str_replace('_', ' ', $newStatus)) }}</span>
    </td>
  </tr>

  <tr>
    <td style="padding:24px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:14px;line-height:1.7;color:#475569;">
      You can view the full details and history of your ticket by logging into your account.
    </td>
  </tr>

  {{-- ===== CTA ===== --}}
  <tr>
    <td align="center" style="padding:20px 40px 32px;">
      <a href="{{ route('help.ticket', $ticketId) }}" style="display:inline-block;background-color:#059669;color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:15px;font-weight:700;text-decoration:none;padding:14px 36px;border-radius:6px;">View Ticket Details</a>
    </td>
  </tr>

  {{-- ===== FOOTER ===== --}}
  <tr>
    <td bgcolor="#0f172a" style="background-color:#0f172a;padding:28px 40px;text-align:center;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <span style="color:#ffffff;font-size:15px;font-weight:700;">Learning Curve</span>
      <span style="color:#334155;"> &nbsp;|&nbsp; </span>
      <span style="color:#94a3b8;font-size:13px;">LJ University</span>
      <span style="color:#334155;"> &nbsp;|&nbsp; </span>
      <span style="color:#94a3b8;font-size:13px;">&copy; 2025</span>
      <div style="margin-top:14px;">
        <a href="{{ config('app.url') }}" style="color:#34d399;font-size:12px;text-decoration:none;">Home</a>
        <span style="color:#334155;"> &nbsp;&middot;&nbsp; </span>
        <a href="{{ config('app.url') }}/dashboard" style="color:#34d399;font-size:12px;text-decoration:none;">Dashboard</a>
        <span style="color:#334155;"> &nbsp;&middot;&nbsp; </span>
        <a href="{{ config('app.url') }}/courses" style="color:#34d399;font-size:12px;text-decoration:none;">Courses</a>
      </div>
    </td>
  </tr>

</table>

</td>
</tr>
</table>
</body>
</html>
