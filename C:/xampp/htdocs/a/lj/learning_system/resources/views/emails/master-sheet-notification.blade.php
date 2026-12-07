<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Master System Data Sheet - Learning Curve</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;">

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
            <span style="color:#d1fae5;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:12px;letter-spacing:1px;text-transform:uppercase;">Admin Data Export</span>
          </td>
        </tr>
      </table>
    </td>
  </tr>

  {{-- ===== BODY ===== --}}
  <tr>
    <td style="padding:36px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <span style="display:inline-block;background-color:#ecfdf5;border:1px solid #6ee7b7;color:#047857;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:5px 12px;border-radius:4px;">[SUCCESS] Master Sheet Ready</span>
      <h1 style="margin:16px 0 8px;font-size:24px;line-height:1.3;color:#0f172a;">Master system data sheet</h1>
      <p style="margin:0 0 20px;font-size:15px;line-height:1.7;color:#475569;">
        Hello <strong>Admin</strong>, the requested complete Master System Data Sheet
        (user side data plus admin and staff finance data) has been generated and
        attached to this email as a PDF document.
      </p>
    </td>
  </tr>

  {{-- ===== SUMMARY ===== --}}
  <tr>
    <td style="padding:8px 40px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;">
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Total System Users</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#0f172a;border-bottom:1px solid #e2e8f0;">{{ count($masterData['users'] ?? []) }}</td>
        </tr>
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Total Revenue Collected</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#059669;border-bottom:1px solid #e2e8f0;">INR {{ number_format($masterData['finance_summary']['total_revenue'] ?? 0, 2) }}</td>
        </tr>
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Ad Campaign Revenue</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#2563eb;border-bottom:1px solid #e2e8f0;">INR {{ number_format($masterData['finance_summary']['ad_revenue'] ?? 0, 2) }}</td>
        </tr>
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#64748b;">Generated At</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#0f172a;">{{ $masterData['generated_at'] ?? now()->format('d M Y, h:i A') }}</td>
        </tr>
      </table>
      <p style="margin:16px 0 0;font-size:12.5px;line-height:1.7;color:#64748b;">
        Please check the attached PDF document for the full color-coded breakdown tables.
        This is a confidential system export for authorized administrators only.
      </p>
    </td>
  </tr>

  {{-- ===== CTA ===== --}}
  <tr>
    <td align="center" style="padding:24px 40px 32px;">
      <a href="{{ config('app.url') }}/admin/login" style="display:inline-block;background-color:#059669;color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:15px;font-weight:700;text-decoration:none;padding:14px 36px;border-radius:6px;">Open Admin Panel</a>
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
