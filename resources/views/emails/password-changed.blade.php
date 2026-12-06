<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Password Changed - Learning Curve</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f1f5f9;">
<tr>
<td align="center" style="padding:24px 12px;">

<table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px;background-color:#ffffff;">

  {{-- ===== HEADER (amber security style) ===== --}}
  <tr>
    <td bgcolor="#d97706" style="background-color:#d97706;padding:28px 40px;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
          <td width="52" style="vertical-align:middle;">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td bgcolor="#ffffff" width="44" height="44" align="center" valign="middle" style="background-color:#ffffff;width:44px;height:44px;border-radius:10px;color:#d97706;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:18px;font-weight:700;">LC</td>
              </tr>
            </table>
          </td>
          <td style="vertical-align:middle;padding-left:14px;">
            <span style="color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:20px;font-weight:700;">Learning Curve</span><br>
            <span style="color:#fef3c7;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:12px;letter-spacing:1px;text-transform:uppercase;">Security Alert</span>
          </td>
        </tr>
      </table>
    </td>
  </tr>

  {{-- ===== BODY ===== --}}
  <tr>
    <td style="padding:36px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <span style="display:inline-block;background-color:#fffbeb;border:1px solid #fcd34d;color:#92400e;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:5px 12px;border-radius:4px;">[ALERT] Password Updated</span>
      <h1 style="margin:16px 0 8px;font-size:24px;line-height:1.3;color:#0f172a;">Your password was changed</h1>
      <p style="margin:0 0 20px;font-size:15px;line-height:1.7;color:#475569;">
        Hello <strong>{{ $userName }}</strong>, the password for your Learning Curve account
        was changed on <strong>{{ $changedAt }}</strong>. If you made this change, no further
        action is required.
      </p>
    </td>
  </tr>

  {{-- ===== DETAILS ===== --}}
  <tr>
    <td style="padding:8px 40px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#fffbeb;border:1px solid #fde68a;border-radius:8px;">
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#92400e;border-bottom:1px dashed #fde68a;">Account</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#78350f;border-bottom:1px dashed #fde68a;">{{ $userName }}</td>
        </tr>
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#92400e;">Date &amp; Time</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#78350f;">{{ $changedAt }}</td>
        </tr>
      </table>
    </td>
  </tr>

  {{-- ===== WARNING BOX ===== --}}
  <tr>
    <td style="padding:20px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#fef2f2;border:1px solid #fecaca;border-radius:8px;">
        <tr>
          <td style="padding:16px 20px;font-size:13px;line-height:1.7;color:#991b1b;">
            <strong style="color:#b91c1c;">[ALERT] Didn't do this?</strong><br>
            If you did not change your password, your account may be at risk.
            Reset your password immediately using the Forgot Password option on the login page,
            or contact support right away.
          </td>
        </tr>
      </table>
    </td>
  </tr>

  {{-- ===== CTA ===== --}}
  <tr>
    <td align="center" style="padding:24px 40px 8px;">
      <a href="{{ config('app.url') }}/login" style="display:inline-block;background-color:#d97706;color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:15px;font-weight:700;text-decoration:none;padding:14px 36px;border-radius:6px;">Secure My Account</a>
    </td>
  </tr>
  <tr>
    <td align="center" style="padding:10px 40px 32px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:12px;line-height:1.7;color:#64748b;">
      If the button above does not work, paste this link into your browser:<br>
      <a href="{{ config('app.url') }}/login" style="color:#059669;text-decoration:none;word-break:break-all;">{{ config('app.url') }}/login</a>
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
