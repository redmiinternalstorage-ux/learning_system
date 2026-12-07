<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Finance Data Export - Learning Curve</title>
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
            <span style="color:#d1fae5;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:12px;letter-spacing:1px;text-transform:uppercase;">Finance Department</span>
          </td>
        </tr>
      </table>
    </td>
  </tr>

  {{-- ===== BODY ===== --}}
  <tr>
    <td style="padding:36px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <span style="display:inline-block;background-color:#ecfdf5;border:1px solid #6ee7b7;color:#047857;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:5px 12px;border-radius:4px;">[SUCCESS] Export Ready</span>
      <h1 style="margin:16px 0 8px;font-size:24px;line-height:1.3;color:#0f172a;">Finance data export</h1>
      <p style="margin:0 0 20px;font-size:15px;line-height:1.7;color:#475569;">
        Hello <strong>{{ $adminName }}</strong>, the Finance Data Vault export has been
        successfully generated and attached to this email as a PDF document.
        This report was triggered by <strong>{{ $triggeredBy }}</strong> on
        {{ now()->format('d F Y \a\t h:i A') }}.
      </p>
    </td>
  </tr>

  {{-- ===== STATS ===== --}}
  <tr>
    <td style="padding:8px 40px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;">
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Bank Balance</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#059669;border-bottom:1px solid #e2e8f0;">INR {{ number_format($data['finance_summary']['available_balance'] ?? 0, 0) }}</td>
        </tr>
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Total Expenses</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#dc2626;border-bottom:1px solid #e2e8f0;">INR {{ number_format($data['finance_summary']['total_expenses'] ?? 0, 0) }}</td>
        </tr>
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Total Income</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#2563eb;border-bottom:1px solid #e2e8f0;">INR {{ number_format($data['finance_summary']['total_income'] ?? 0, 0) }}</td>
        </tr>
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#64748b;">Transactions</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#d97706;">{{ $data['finance_summary']['total_transactions'] ?? 0 }}</td>
        </tr>
      </table>
    </td>
  </tr>

  {{-- ===== ATTACHMENT INFO ===== --}}
  <tr>
    <td style="padding:20px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#fffbeb;border:1px solid #fde68a;border-radius:8px;">
        <tr>
          <td style="padding:14px 20px;font-size:12.5px;line-height:1.7;color:#92400e;">
            <strong>Attachment:</strong> finance-vault-{{ now()->format('Y-m-d') }}.pdf<br>
            <strong>Confidential:</strong> This report is for authorized Finance personnel only.<br>
            <strong>Generated:</strong> {{ now()->format('d F Y, h:i:s A') }}
          </td>
        </tr>
      </table>
      <p style="margin:16px 0 0;font-size:12.5px;line-height:1.7;color:#64748b;">
        If you did not request this export or received this email by mistake, please contact
        your system administrator immediately.
      </p>
    </td>
  </tr>

  {{-- ===== CTA ===== --}}
  <tr>
    <td align="center" style="padding:24px 40px 32px;">
      <a href="{{ config('app.url') }}/finance" style="display:inline-block;background-color:#059669;color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:15px;font-weight:700;text-decoration:none;padding:14px 36px;border-radius:6px;">Open Finance Dashboard</a>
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
