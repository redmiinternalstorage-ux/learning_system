<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mail Fallback Log - Learning Curve</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f1f5f9;">
<tr>
<td align="center" style="padding:24px 12px;">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px;background-color:#ffffff;">
  <tr>
    <td bgcolor="#d97706" style="background-color:#d97706;padding:20px 40px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <span style="color:#ffffff;font-size:18px;font-weight:700;">Learning Curve</span>
      <span style="color:#fef3c7;font-size:12px;letter-spacing:1px;text-transform:uppercase;display:block;margin-top:2px;">[ALERT] Mail Fallback Log</span>
    </td>
  </tr>
  <tr>
    <td style="padding:28px 40px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#fffbeb;border:1px solid #fde68a;border-radius:8px;">
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#92400e;border-bottom:1px dashed #fde68a;">Mail Type</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#78350f;border-bottom:1px dashed #fde68a;">{{ $mailType }}</td>
        </tr>
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#92400e;border-bottom:1px dashed #fde68a;">Recipient</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#78350f;border-bottom:1px dashed #fde68a;">{{ $recipientName }} &lt;{{ $recipientEmail }}&gt;</td>
        </tr>
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#92400e;border-bottom:1px dashed #fde68a;">Note</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#78350f;border-bottom:1px dashed #fde68a;">SMTP was unavailable. This mail was logged to file as fallback.</td>
        </tr>
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#92400e;">Time</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#78350f;">{{ now()->format('d M Y, h:i A') }}</td>
        </tr>
      </table>
    </td>
  </tr>
  <tr>
    <td bgcolor="#0f172a" style="background-color:#0f172a;padding:18px 40px;text-align:center;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <span style="color:#ffffff;font-size:13px;font-weight:700;">Learning Curve</span>
      <span style="color:#334155;"> &nbsp;|&nbsp; </span>
      <span style="color:#94a3b8;font-size:12px;">LJ University</span>
      <span style="color:#334155;"> &nbsp;|&nbsp; </span>
      <span style="color:#94a3b8;font-size:12px;">&copy; 2025</span>
    </td>
  </tr>
</table>
</td>
</tr>
</table>
</body>
</html>
