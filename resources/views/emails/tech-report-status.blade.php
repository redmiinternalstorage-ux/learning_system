<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Technical Report Status Update</title>
<style>
  *{margin:0;padding:0;box-sizing:border-box}
  body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;background:#eef2f7;padding:24px 12px}
  .wrap{max-width:560px;margin:0 auto;background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 12px 40px rgba(15,23,42,.12)}
  .bar{height:5px;background:linear-gradient(90deg,#4f46e5,#7c3aed,#818cf8)}
  .hd{background:linear-gradient(135deg,#312e81,#4338ca);padding:36px 32px;text-align:center}
  .hd-badge{display:inline-block;background:rgba(255,255,255,.18);border:1.5px solid rgba(255,255,255,.3);color:#fff;padding:4px 16px;border-radius:999px;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
  .hd h1{color:#fff;font-size:21px;font-weight:900;margin-top:14px}
  .hd p{color:rgba(255,255,255,.8);font-size:12.5px;margin-top:6px}
  .bd{padding:30px 32px 24px}
  .greet{font-size:17px;font-weight:900;color:#1e1b4b;margin-bottom:10px}
  .txt{font-size:13.5px;color:#475569;line-height:1.75;margin-bottom:14px}
  .card{background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:14px;padding:18px 20px;margin:16px 0}
  .row{display:flex;justify-content:space-between;font-size:12.5px;padding:6px 0;border-bottom:1px dashed #cbd5e1}
  .row:last-child{border-bottom:none;padding-bottom:0}
  .lbl{color:#64748b;font-weight:600}
  .val{color:#0f172a;font-weight:800}
  .note{background:#eef2ff;border:1.5px solid #c7d2fe;border-radius:12px;padding:14px 16px;font-size:12.5px;color:#3730a3;line-height:1.7;margin:14px 0}
  .cta-wrap{text-align:center;margin:24px 0 12px}
  .cta{display:inline-block;background:linear-gradient(135deg,#4f46e5,#6366f1);color:#fff;text-decoration:none;font-size:14px;font-weight:800;padding:14px 38px;border-radius:12px;box-shadow:0 6px 20px rgba(79,70,229,.35)}
  .ft{background:#0f172a;padding:22px 32px;text-align:center}
  .ft-brand{font-size:15px;font-weight:900;color:#fff}
  .ft-brand span{color:#818cf8}
  .ft-sub{font-size:11px;color:#94a3b8;margin-top:5px;line-height:1.6}
  .ft-links{margin-top:10px}
  .ft-links a{color:#a5b4fc;font-size:11px;text-decoration:none;margin:0 8px}
</style>
</head>
<body>
<div class="wrap">
  <div class="bar"></div>

  <div class="hd">
    <div class="hd-badge">[STATUS UPDATE]</div>
    <h1>Technical Report #{{ $report->id }}</h1>
    <p>Your issue status has been updated by the Technical Team</p>
  </div>

  <div class="bd">
    <p class="greet">Hello, {{ $report->user->name }}!</p>

    <p class="txt">
      Your technical report <strong>"{{ $report->title }}"</strong> has been moved to
      <strong>{{ $newStatusLabel }}</strong> status.
    </p>

    @if($note)
    <div class="note">
      <strong>Message from Technical Team:</strong><br>
      {{ $note }}
    </div>
    @endif

    <div class="card">
      <div class="row"><span class="lbl">Report ID</span><span class="val">#{{ $report->id }}</span></div>
      <div class="row"><span class="lbl">Issue</span><span class="val">{{ \Illuminate\Support\Str::limit($report->title, 40) }}</span></div>
      <div class="row"><span class="lbl">Current Status</span><span class="val">{{ $newStatusLabel }}</span></div>
      <div class="row"><span class="lbl">Submitted</span><span class="val">{{ $report->created_at->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') }} IST</span></div>
      @if($report->started_at)
      <div class="row"><span class="lbl">Work Started</span><span class="val">{{ $report->started_at->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') }} IST</span></div>
      @endif
      @if($report->solved_at)
      <div class="row"><span class="lbl">Solved</span><span class="val">{{ $report->solved_at->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') }} IST</span></div>
      @endif
    </div>

    <p class="txt">
      You can view the complete timeline of your report &mdash; every status change with
      timestamps and team notes &mdash; on the website.
    </p>

    <div class="cta-wrap">
      <a href="{{ config('app.url') }}/tech-reports/{{ $report->id }}" class="cta">View Report Status</a>
    </div>
  </div>

  <div class="ft">
    <div class="ft-brand">Learning <span>Curve</span></div>
    <div class="ft-sub">LJ University &bull; Technical Support Team<br>&copy; {{ date('Y') }} Learning Curve</div>
    <div class="ft-links">
      <a href="{{ config('app.url') }}">Home</a>
      <a href="{{ config('app.url') }}/dashboard">Dashboard</a>
      <a href="{{ config('app.url') }}/tech-reports">My Reports</a>
    </div>
  </div>
</div>
</body>
</html>
