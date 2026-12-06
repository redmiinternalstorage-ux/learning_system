<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Certificate of Completion - Learning Curve</title>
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
            <span style="color:#d1fae5;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:12px;letter-spacing:1px;text-transform:uppercase;">LJ University</span>
          </td>
        </tr>
      </table>
    </td>
  </tr>

  {{-- ===== BODY ===== --}}
  <tr>
    <td style="padding:36px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <span style="display:inline-block;background-color:#ecfdf5;border:1px solid #6ee7b7;color:#047857;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:5px 12px;border-radius:4px;">[SUCCESS] Certificate Earned</span>
      <h1 style="margin:16px 0 8px;font-size:24px;line-height:1.3;color:#0f172a;">Congratulations, {{ $student->name }}!</h1>
      <p style="margin:0 0 20px;font-size:15px;line-height:1.7;color:#475569;">
        You have successfully completed <strong>{{ $course->title }}</strong> and earned your
        Certificate of Completion. This is a testament to your dedication and hard work.
      </p>
    </td>
  </tr>

  {{-- ===== CERTIFICATE PREVIEW CARD ===== --}}
  <tr>
    <td style="padding:8px 40px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f0fdf4;border:2px solid #6ee7b7;border-radius:10px;">
        <tr>
          <td align="center" style="padding:26px 24px;">
            <span style="display:inline-block;font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:#047857;border:1px solid #6ee7b7;padding:4px 14px;border-radius:4px;">Certificate of Completion</span>
            <div style="margin-top:14px;font-size:22px;font-weight:700;color:#064e3b;">{{ $student->name }}</div>
            <div style="margin-top:6px;font-size:13px;color:#64748b;">has successfully completed</div>
            <div style="margin-top:10px;font-size:17px;font-weight:700;color:#059669;">{{ $course->title }}</div>
            <div style="margin-top:10px;font-size:12px;color:#64748b;padding-top:10px;border-top:1px dashed #a7f3d0;">
              Completed on {{ $completedDate }} &nbsp;&middot;&nbsp; Learning Curve
            </div>
          </td>
        </tr>
      </table>
    </td>
  </tr>

  {{-- ===== COURSE DETAILS ===== --}}
  <tr>
    <td style="padding:20px 40px 8px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;">
        <tr>
          <td style="padding:8px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Course</td>
          <td align="right" style="padding:8px 20px;font-size:13px;font-weight:700;color:#0f172a;border-bottom:1px solid #e2e8f0;">{{ $course->title }}</td>
        </tr>
        <tr>
          <td style="padding:8px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Instructor</td>
          <td align="right" style="padding:8px 20px;font-size:13px;font-weight:700;color:#0f172a;border-bottom:1px solid #e2e8f0;">{{ $course->instructor_name }}</td>
        </tr>
        <tr>
          <td style="padding:8px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Level</td>
          <td align="right" style="padding:8px 20px;font-size:13px;font-weight:700;color:#0f172a;border-bottom:1px solid #e2e8f0;">{{ $course->level }}</td>
        </tr>
        <tr>
          <td style="padding:8px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Duration</td>
          <td align="right" style="padding:8px 20px;font-size:13px;font-weight:700;color:#0f172a;border-bottom:1px solid #e2e8f0;">{{ $course->duration_hours }} hours</td>
        </tr>
        <tr>
          <td style="padding:8px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Lessons</td>
          <td align="right" style="padding:8px 20px;font-size:13px;font-weight:700;color:#0f172a;border-bottom:1px solid #e2e8f0;">{{ $course->lessons_count }}</td>
        </tr>
        <tr>
          <td style="padding:8px 20px;font-size:13px;color:#64748b;border-bottom:1px solid #e2e8f0;">Category</td>
          <td align="right" style="padding:8px 20px;font-size:13px;font-weight:700;color:#0f172a;border-bottom:1px solid #e2e8f0;">{{ $course->category }}</td>
        </tr>
        <tr>
          <td style="padding:8px 20px;font-size:13px;color:#64748b;">Completed Date</td>
          <td align="right" style="padding:8px 20px;font-size:13px;font-weight:700;color:#0f172a;">{{ $completedDate }}</td>
        </tr>
      </table>
    </td>
  </tr>

  {{-- ===== CTA ===== --}}
  <tr>
    <td align="center" style="padding:28px 40px 8px;">
      <a href="{{ $certificateUrl }}" style="display:inline-block;background-color:#059669;color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:15px;font-weight:700;text-decoration:none;padding:14px 36px;border-radius:6px;">Download Certificate</a>
    </td>
  </tr>
  <tr>
    <td align="center" style="padding:10px 40px 28px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;font-size:13px;">
      <a href="{{ config('app.url') }}/my-certificates" style="color:#059669;font-weight:700;text-decoration:underline;">View All My Certificates</a>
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
