<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Support Ticket Received - Learning Curve</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f1f5f9;">
<tr>
<td align="center" style="padding:24px 12px;">

<table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px;background-color:#ffffff;">

  {{-- ===== HEADER (blue) ===== --}}
  <tr>
    <td bgcolor="#2563eb" style="background-color:#2563eb;padding:28px 40px;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
          <td width="52" style="vertical-align:middle;">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td bgcolor="#ffffff" width="44" height="44" align="center" valign="middle" style="background-color:#ffffff;width:44px;height:44px;border-radius:10px;color:#2563eb;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:20px;font-weight:700;">LC</td>
              </tr>
            </table>
          </td>
          <td style="vertical-align:middle;padding-left:14px;">
            <span style="color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:20px;font-weight:700;">Learning Curve</span><br>
            <span style="color:#bfdbfe;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:12px;letter-spacing:1px;text-transform:uppercase;">Support Ticket</span>
          </td>
        </tr>
      </table>
    </td>
  </tr>

  {{-- ===== BODY ===== --}}
  <tr>
    <td style="padding:36px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <span style="display:inline-block;background-color:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:5px 12px;border-radius:4px;">[INFO] Ticket #{{ $ticketId }}</span>
      <h1 style="margin:16px 0 8px;font-size:24px;line-height:1.3;color:#0f172a;">We've got your support request</h1>
      <p style="margin:0 0 20px;font-size:15px;line-height:1.7;color:#475569;">
        Hello, {{ $recipientName }}! Thank you for reaching out to Learning Curve Support.
        We have received your ticket and our team will respond as soon as possible.
      </p>
    </td>
  </tr>

  {{-- ===== DETAILS ===== --}}
  <tr>
    <td style="padding:8px 40px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;">
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Ticket ID</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#0f172a;border-bottom:1px solid #e2e8f0;">#{{ $ticketId }}</td>
        </tr>
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Subject</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#0f172a;border-bottom:1px solid #e2e8f0;">{{ $ticketSubject }}</td>
        </tr>
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Category</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#0f172a;border-bottom:1px solid #e2e8f0;">{{ ucfirst($category) }}</td>
        </tr>
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Priority</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#0f172a;border-bottom:1px solid #e2e8f0;">{{ ucfirst($priority) }}</td>
        </tr>
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Status</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#d97706;border-bottom:1px solid #e2e8f0;">Open</td>
        </tr>
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#64748b;">Submitted</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#0f172a;">{{ now()->format('d M Y, h:i A') }}</td>
        </tr>
      </table>
    </td>
  </tr>

  {{-- ===== MESSAGE ===== --}}
  <tr>
    <td style="padding:20px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <p style="margin:0 0 8px;font-size:13px;font-weight:700;color:#0f172a;">Your message:</p>
      <div style="background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:16px 20px;font-size:13px;line-height:1.8;color:#334155;white-space:pre-wrap;word-break:break-word;">{{ $ticketMessage }}</div>
    </td>
  </tr>

  {{-- ===== INFO BOX ===== --}}
  <tr>
    <td style="padding:20px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#ecfdf5;border:1px solid #6ee7b7;border-radius:8px;">
        <tr>
          <td style="padding:14px 20px;font-size:13px;line-height:1.7;color:#166534;">
            <strong>Expected response time:</strong> within 24 hours.
            You will receive an email notification when our team replies.
          </td>
        </tr>
      </table>
    </td>
  </tr>

  {{-- ===== CTA ===== --}}
  <tr>
    <td align="center" style="padding:24px 40px 32px;">
      <a href="{{ config('app.url') }}/help/tickets/{{ $ticketId }}" style="display:inline-block;background-color:#2563eb;color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:15px;font-weight:700;text-decoration:none;padding:14px 36px;border-radius:6px;">View Ticket Status</a>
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
