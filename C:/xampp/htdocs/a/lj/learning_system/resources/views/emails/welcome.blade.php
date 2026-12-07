<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Welcome to Learning Curve</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f1f5f9;">
<tr>
<td align="center" style="padding:24px 12px;">

<table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px;background-color:#ffffff;">

  {{-- ===== HEADER ===== --}}
  <tr>
    <td bgcolor="#059669" style="background-color:#059669;padding:32px 40px;">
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
            <span style="color:#d1fae5;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:12px;letter-spacing:1px;text-transform:uppercase;">LJ University</span>
          </td>
        </tr>
      </table>
    </td>
  </tr>

  @if($user->role === 'staff')
  {{-- ================= STAFF WELCOME ================= --}}
  <tr>
    <td style="padding:36px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <span style="display:inline-block;background-color:#ecfdf5;border:1px solid #6ee7b7;color:#047857;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:5px 12px;border-radius:4px;">[INFO] Staff Member</span>
      <h1 style="margin:16px 0 8px;font-size:24px;line-height:1.3;color:#0f172a;">Welcome to the team, {{ $user->name }}!</h1>
      <p style="margin:0 0 16px;font-size:15px;line-height:1.7;color:#475569;">
        Your official staff account has been created by the Main Admin. You can now access the
        Staff Portal to manage support tickets, live chats, daily attendance, and assigned tasks.
      </p>
    </td>
  </tr>
  <tr>
    <td style="padding:8px 40px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;">
        <tr>
          <td style="padding:8px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Full Name</td>
          <td align="right" style="padding:8px 20px;font-size:13px;font-weight:700;color:#0f172a;border-bottom:1px solid #e2e8f0;">{{ $user->name }}</td>
        </tr>
        <tr>
          <td style="padding:8px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Official Email</td>
          <td align="right" style="padding:8px 20px;font-size:13px;font-weight:700;color:#0f172a;border-bottom:1px solid #e2e8f0;">{{ $user->email }}</td>
        </tr>
        <tr>
          <td style="padding:8px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Position</td>
          <td align="right" style="padding:8px 20px;font-size:13px;font-weight:700;color:#0f172a;border-bottom:1px solid #e2e8f0;">{{ $user->position ?? 'Staff Member' }}</td>
        </tr>
        <tr>
          <td style="padding:8px 20px;font-size:13px;color:#64748b;">Joining Date</td>
          <td align="right" style="padding:8px 20px;font-size:13px;font-weight:700;color:#0f172a;">{{ $user->created_at->format('d M Y') }}</td>
        </tr>
      </table>
    </td>
  </tr>
  <tr>
    <td align="center" style="padding:28px 40px 8px;">
      <a href="{{ config('app.url') }}/admin/login" style="display:inline-block;background-color:#059669;color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:15px;font-weight:700;text-decoration:none;padding:14px 36px;border-radius:6px;">Access Staff Portal</a>
    </td>
  </tr>
  @else
  {{-- ================= STUDENT / MEMBER WELCOME ================= --}}
  <tr>
    <td style="padding:36px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <span style="display:inline-block;background-color:#ecfdf5;border:1px solid #6ee7b7;color:#047857;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:5px 12px;border-radius:4px;">[SUCCESS] Account Created</span>
      <h1 style="margin:16px 0 8px;font-size:24px;line-height:1.3;color:#0f172a;">Welcome aboard, {{ $user->name }}!</h1>
      <p style="margin:0 0 16px;font-size:15px;line-height:1.7;color:#475569;">
        Your account has been successfully created. Your learning journey with
        <strong>Learning Curve</strong> starts right now.
      </p>
    </td>
  </tr>
  <tr>
    <td style="padding:8px 40px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;">
        <tr>
          <td style="padding:8px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Full Name</td>
          <td align="right" style="padding:8px 20px;font-size:13px;font-weight:700;color:#0f172a;border-bottom:1px solid #e2e8f0;">{{ $user->name }}</td>
        </tr>
        <tr>
          <td style="padding:8px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Email</td>
          <td align="right" style="padding:8px 20px;font-size:13px;font-weight:700;color:#0f172a;border-bottom:1px solid #e2e8f0;">{{ $user->email }}</td>
        </tr>
        <tr>
          <td style="padding:8px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Role</td>
          <td align="right" style="padding:8px 20px;font-size:13px;font-weight:700;color:#0f172a;border-bottom:1px solid #e2e8f0;">{{ ucfirst($user->role) }}</td>
        </tr>
        <tr>
          <td style="padding:8px 20px;font-size:13px;color:#64748b;">Joined</td>
          <td align="right" style="padding:8px 20px;font-size:13px;font-weight:700;color:#0f172a;">{{ $user->created_at->format('d M Y') }}</td>
        </tr>
      </table>
    </td>
  </tr>
  <tr>
    <td align="center" style="padding:28px 40px 8px;">
      <a href="{{ config('app.url') }}/dashboard" style="display:inline-block;background-color:#059669;color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:15px;font-weight:700;text-decoration:none;padding:14px 36px;border-radius:6px;">Go to My Dashboard</a>
    </td>
  </tr>
  @endif

  {{-- ===== BODY FOOTER NOTE ===== --}}
  <tr>
    <td style="padding:20px 40px 36px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:13px;line-height:1.7;color:#64748b;">
      If the button above does not work, copy and paste this link into your browser:<br>
      <a href="{{ config('app.url') }}/dashboard" style="color:#059669;text-decoration:none;word-break:break-all;">{{ config('app.url') }}/dashboard</a>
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
