<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff Account Notice - Learning Curve</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;">

@php
    $headerColors = [
        'blocked'   => ['#dc2626', '#FCA5A5'],
        'unblocked' => ['#059669', '#A7F3D0'],
        'deleted'   => ['#4b5563', '#D1D5DB'],
        'updated'   => ['#2563eb', '#BFDBFE'],
    ];
    $key = in_array($actionType, ['blocked', 'unblocked', 'deleted']) ? $actionType : 'updated';
    $headerBg = $headerColors[$key][0];
    $headerSoft = $headerColors[$key][1];
@endphp

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f1f5f9;">
<tr>
<td align="center" style="padding:24px 12px;">

<table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px;background-color:#ffffff;">

  {{-- ===== HEADER (color depends on action type) ===== --}}
  <tr>
    <td bgcolor="{{ $headerBg }}" style="background-color:{{ $headerBg }};padding:28px 40px;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
          <td width="52" style="vertical-align:middle;">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td bgcolor="#ffffff" width="44" height="44" align="center" valign="middle" style="background-color:#ffffff;width:44px;height:44px;border-radius:10px;color:{{ $headerBg }};font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:20px;font-weight:700;">LC</td>
              </tr>
            </table>
          </td>
          <td style="vertical-align:middle;padding-left:14px;">
            <span style="color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:20px;font-weight:700;">Learning Curve</span><br>
            <span style="color:{{ $headerSoft }};font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:12px;letter-spacing:1px;text-transform:uppercase;">Staff Account Notice</span>
          </td>
        </tr>
      </table>
    </td>
  </tr>

  {{-- ===== BODY ===== --}}
  <tr>
    <td style="padding:36px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <span style="display:inline-block;background-color:#f8fafc;border:1px solid #cbd5e1;color:#475569;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:5px 12px;border-radius:4px;">[INFO] Account {{ ucfirst($actionType) }}</span>
      <h1 style="margin:16px 0 8px;font-size:22px;line-height:1.3;color:#0f172a;">{{ $noticeTitle }}</h1>
      <p style="margin:0 0 8px;font-size:14px;color:#475569;">Dear {{ $staffName }},</p>
      <p style="margin:0 0 20px;font-size:15px;line-height:1.7;color:#475569;">{{ $noticeMessage }}</p>
    </td>
  </tr>

  @if(!empty($details))
  {{-- ===== DETAILS TABLE ===== --}}
  <tr>
    <td style="padding:8px 40px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;">
        @foreach($details as $k => $v)
        <tr>
          <td style="padding:9px 20px;font-size:13px;color:#64748b;{{ !$loop->last ? 'border-bottom:1px dashed #e2e8f0;' : '' }}">{{ ucfirst(str_replace('_', ' ', $k)) }}</td>
          <td align="right" style="padding:9px 20px;font-size:13px;font-weight:700;color:#0f172a;{{ !$loop->last ? 'border-bottom:1px dashed #e2e8f0;' : '' }}">{{ $v }}</td>
        </tr>
        @endforeach
      </table>
    </td>
  </tr>
  @endif

  <tr>
    <td style="padding:24px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:13px;line-height:1.7;color:#64748b;">
      If you have any questions or need further clarification, please reach out to the Main Admin.
    </td>
  </tr>

  {{-- ===== CTA ===== --}}
  <tr>
    <td align="center" style="padding:16px 40px 8px;">
      <a href="{{ config('app.url') }}/admin/login" style="display:inline-block;background-color:{{ $headerBg }};color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:15px;font-weight:700;text-decoration:none;padding:14px 36px;border-radius:6px;">Login to Staff Portal</a>
    </td>
  </tr>
  <tr>
    <td align="center" style="padding:10px 40px 32px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:12px;line-height:1.7;color:#64748b;">
      If the button above does not work, paste this link into your browser:<br>
      <a href="{{ config('app.url') }}/admin/login" style="color:#059669;text-decoration:none;word-break:break-all;">{{ config('app.url') }}/admin/login</a>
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
