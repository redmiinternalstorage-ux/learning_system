<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Account Blocked - Learning Curve</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f1f5f9;">
<tr>
<td align="center" style="padding:24px 12px;">

<table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px;background-color:#ffffff;">

  {{-- ===== HEADER (red) ===== --}}
  <tr>
    <td bgcolor="#dc2626" style="background-color:#dc2626;padding:28px 40px;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
          <td width="52" style="vertical-align:middle;">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td bgcolor="#ffffff" width="44" height="44" align="center" valign="middle" style="background-color:#ffffff;width:44px;height:44px;border-radius:10px;color:#dc2626;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:20px;font-weight:700;">LC</td>
              </tr>
            </table>
          </td>
          <td style="vertical-align:middle;padding-left:14px;">
            <span style="color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:20px;font-weight:700;">Learning Curve</span><br>
            <span style="color:#fecaca;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:12px;letter-spacing:1px;text-transform:uppercase;">Account Blocked</span>
          </td>
        </tr>
      </table>
    </td>
  </tr>

  {{-- ===== BODY ===== --}}
  <tr>
    <td style="padding:36px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <span style="display:inline-block;background-color:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:5px 12px;border-radius:4px;">[ALERT] Access Suspended</span>
      <h1 style="margin:16px 0 8px;font-size:24px;line-height:1.3;color:#0f172a;">Your account has been blocked</h1>
      <p style="margin:0 0 20px;font-size:15px;line-height:1.7;color:#475569;">
        Hello <strong>{{ $userName }}</strong>, your Learning Curve account has been temporarily
        blocked by an administrator. You will not be able to log in until your account is reinstated.
      </p>
    </td>
  </tr>

  {{-- ===== DETAILS ===== --}}
  <tr>
    <td style="padding:8px 40px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#fef2f2;border:1px solid #fecaca;border-radius:8px;">
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#92400e;border-bottom:1px dashed #fecaca;">Account Email</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#991b1b;border-bottom:1px dashed #fecaca;">{{ $userEmail }}</td>
        </tr>
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#92400e;border-bottom:1px dashed #fecaca;">Status</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#991b1b;border-bottom:1px dashed #fecaca;">Blocked</td>
        </tr>
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#92400e;border-bottom:1px dashed #fecaca;">Date &amp; Time</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#991b1b;border-bottom:1px dashed #fecaca;">{{ now()->format('d M Y, h:i A') }}</td>
        </tr>
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#92400e;">Action By</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#991b1b;">Platform Administrator</td>
        </tr>
      </table>
    </td>
  </tr>

  {{-- ===== WHAT TO DO NEXT ===== --}}
  <tr>
    <td style="padding:24px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <p style="margin:0 0 10px;font-size:14px;font-weight:700;color:#0f172a;">What to do next:</p>
      <p style="margin:0 0 6px;font-size:13px;line-height:1.7;color:#475569;">1. Contact the admin to understand the reason for the block.</p>
      <p style="margin:0 0 6px;font-size:13px;line-height:1.7;color:#475569;">2. Once the issue is resolved, your account will be reinstated.</p>
      <p style="margin:0;font-size:13px;line-height:1.7;color:#475569;">3. You will receive a separate email when your account is unblocked.</p>
    </td>
  </tr>

  {{-- ===== CTA ===== --}}
  <tr>
    <td align="center" style="padding:24px 40px 32px;">
      <a href="{{ config('app.url') }}/help" style="display:inline-block;background-color:#dc2626;color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:15px;font-weight:700;text-decoration:none;padding:14px 36px;border-radius:6px;">Visit Help Center</a>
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
