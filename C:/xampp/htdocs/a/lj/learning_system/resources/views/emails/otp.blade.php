<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Password Reset OTP - Learning Curve</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f1f5f9;">
<tr>
<td align="center" style="padding:24px 12px;">

<table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px;background-color:#ffffff;">

  {{-- ===== HEADER ===== --}}
  <tr>
    <td bgcolor="#7c3aed" style="background-color:#7c3aed;padding:28px 40px;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
          <td width="52" style="vertical-align:middle;">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td bgcolor="#ffffff" width="44" height="44" align="center" valign="middle" style="background-color:#ffffff;width:44px;height:44px;border-radius:10px;color:#7c3aed;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:20px;font-weight:700;">LC</td>
              </tr>
            </table>
          </td>
          <td style="vertical-align:middle;padding-left:14px;">
            <span style="color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:20px;font-weight:700;">Learning Curve</span><br>
            <span style="color:#ddd6fe;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:12px;letter-spacing:1px;text-transform:uppercase;">Password Reset Code</span>
          </td>
        </tr>
      </table>
    </td>
  </tr>

  {{-- ===== BODY ===== --}}
  <tr>
    <td style="padding:36px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <span style="display:inline-block;background-color:#f5f3ff;border:1px solid #ddd6fe;color:#6d28d9;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:5px 12px;border-radius:4px;">[INFO] One-Time Password</span>
      <h1 style="margin:16px 0 8px;font-size:24px;line-height:1.3;color:#0f172a;">Your password reset code</h1>
      <p style="margin:0 0 20px;font-size:15px;line-height:1.7;color:#475569;">
        Hello, {{ $userName }}! We received a request to reset the password for your
        Learning Curve account. Use the one-time password below to proceed.
        <strong>Do not share this code with anyone.</strong>
      </p>
    </td>
  </tr>

  {{-- ===== OTP CARD ===== --}}
  <tr>
    <td style="padding:8px 40px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#faf5ff;border:2px solid #c4b5fd;border-radius:10px;">
        <tr>
          <td align="center" style="padding:26px 24px;">
            <span style="font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:#6d28d9;">Your One-Time Password</span>
            <div style="margin-top:14px;">
              <span style="display:inline-block;background-color:#ffffff;border:2px solid #a78bfa;border-radius:10px;padding:14px 26px;font-size:30px;font-weight:700;letter-spacing:8px;color:#4c1d95;font-family:'Courier New',Courier,monospace;">{{ $otp }}</span>
            </div>
            <div style="margin-top:12px;font-size:12px;font-weight:700;color:#7c3aed;">Valid for 5 minutes only</div>
          </td>
        </tr>
      </table>
    </td>
  </tr>

  {{-- ===== TIMER INFO ===== --}}
  <tr>
    <td style="padding:20px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:13px;line-height:1.7;color:#475569;">
      This OTP was generated at <strong>{{ now()->format('h:i A') }}</strong> on
      <strong>{{ now()->format('d M Y') }}</strong>. It expires in <strong>5 minutes</strong>.
    </td>
  </tr>

  {{-- ===== WARNING ===== --}}
  <tr>
    <td style="padding:16px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#fef2f2;border:1px solid #fecaca;border-radius:8px;">
        <tr>
          <td style="padding:16px 20px;font-size:13px;line-height:1.7;color:#991b1b;">
            <strong style="color:#b91c1c;">[ALERT] Security Notice:</strong><br>
            Never share this OTP with anyone, including Learning Curve staff.
            If you did not request a password reset, please ignore this email. Your account is safe.
          </td>
        </tr>
      </table>
    </td>
  </tr>

  {{-- ===== CTA ===== --}}
  <tr>
    <td align="center" style="padding:24px 40px 32px;">
      <a href="{{ config('app.url') }}/forgot-password" style="display:inline-block;background-color:#7c3aed;color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:15px;font-weight:700;text-decoration:none;padding:14px 36px;border-radius:6px;">Reset My Password</a>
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
