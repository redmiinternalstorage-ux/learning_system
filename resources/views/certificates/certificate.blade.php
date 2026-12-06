<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Certificate — {{ $course->title }}</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; }

  @page { size: A4 landscape; margin: 0; }

  body {
    font-family: DejaVu Sans, 'Helvetica Neue', Arial, sans-serif;
    background: #ffffff;
    width: 297mm;
    height: 210mm;
  }

  .page {
    width: 297mm;
    height: 210mm;
    position: relative;
    background: #ffffff;
  }

  /* Decorative border frame */
  .outer-border {
    position: absolute;
    top: 8mm; left: 8mm; right: 8mm; bottom: 8mm;
    border: 3px solid #059669;
  }
  .inner-border {
    position: absolute;
    top: 11mm; left: 11mm; right: 11mm; bottom: 11mm;
    border: 1px solid #6ee7b7;
  }

  /* Corner accents */
  .corner-tl, .corner-tr, .corner-bl, .corner-br {
    position: absolute;
    width: 14mm; height: 14mm;
    border-color: #059669;
  }
  .corner-tl { top: 6mm; left: 6mm; border-top: 3px solid; border-left: 3px solid; }
  .corner-tr { top: 6mm; right: 6mm; border-top: 3px solid; border-right: 3px solid; }
  .corner-bl { bottom: 6mm; left: 6mm; border-bottom: 3px solid; border-left: 3px solid; }
  .corner-br { bottom: 6mm; right: 6mm; border-bottom: 3px solid; border-right: 3px solid; }

  /* Top and Bottom bands */
  .top-band {
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 7mm;
    background: linear-gradient(90deg, #047857 0%, #059669 50%, #0d9488 100%);
  }
  .bottom-band {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 7mm;
    background: linear-gradient(90deg, #0d9488 0%, #059669 50%, #047857 100%);
  }

  /* Main wrapper table for perfect DomPDF vertical/horizontal alignment */
  .content-table {
    width: 100%;
    height: 210mm;
    border-collapse: collapse;
    text-align: center;
  }

  .content-cell {
    vertical-align: middle;
    padding: 18mm 22mm 14mm 22mm;
  }

  /* ── Logo Row ── */
  .logo-row-table { margin: 0 auto 6px auto; border: none; border-collapse: collapse; }
  .logo-icon-td { padding-right: 10px; vertical-align: middle; text-align: center; }
  .logo-icon-box {
    display: inline-block;
    width: 46px; height: 46px;
    background: #059669;
    border-radius: 10px;
    text-align: center;
    line-height: 46px;
    vertical-align: middle;
  }
  .logo-text-td { vertical-align: middle; text-align: left; }

  .brand-title {
    font-size: 22px;
    font-weight: bold;
    color: #065f46;
    letter-spacing: 1px;
    margin-bottom: 2px;
  }
  .brand-title span { color: #059669; }
  .brand-sub {
    font-size: 8px;
    color: #047857;
    font-weight: bold;
    letter-spacing: 3px;
    text-transform: uppercase;
  }

  .cert-label {
    font-size: 11px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 4px;
    color: #047857;
    margin-bottom: 10px;
  }

  .cert-heading {
    font-size: 30px;
    font-weight: bold;
    color: #0f172a;
    margin-bottom: 10px;
  }

  .certify-text {
    font-size: 13px;
    color: #64748b;
    font-style: italic;
    margin-bottom: 8px;
  }

  .student-name {
    font-size: 34px;
    font-weight: bold;
    color: #059669;
    margin-bottom: 10px;
    padding-bottom: 6px;
    border-bottom: 2px solid #a7f3d0;
    display: inline-block;
    min-width: 350px;
  }

  .completion-text {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 6px;
  }

  .course-name {
    font-size: 20px;
    font-weight: bold;
    color: #0f172a;
    margin-bottom: 16px;
  }

  /* Meta details table */
  .meta-table {
    margin: 0 auto 20px auto;
    border: 1px solid #d1fae5;
    background: #f0fdf4;
    border-radius: 6px;
    border-collapse: collapse;
  }
  .meta-cell {
    padding: 7px 16px;
    border-right: 1px solid #d1fae5;
    text-align: center;
  }
  .meta-cell:last-child { border-right: none; }
  .meta-label {
    font-size: 9px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #047857;
    margin-bottom: 2px;
  }
  .meta-val {
    font-size: 12px;
    font-weight: bold;
    color: #064e3b;
  }

  /* Signatures table — 3 columns for 3 developers */
  .sig-table {
    width: 85%;
    margin: 0 auto;
    border-collapse: collapse;
  }
  .sig-cell {
    width: 33.33%;
    text-align: center;
    padding: 0 12px;
  }
  .sig-script {
    font-size: 20px;
    color: #059669;
    margin-bottom: 3px;
    font-style: italic;
    letter-spacing: 1px;
  }
  .sig-line {
    border-bottom: 1px solid #94a3b8;
    margin-bottom: 5px;
    height: 1px;
  }
  .sig-name {
    font-size: 11px;
    font-weight: bold;
    color: #1e293b;
  }
  .sig-role {
    font-size: 10px;
    color: #64748b;
  }

  /* Stamp & Cert ID */
  .stamp-box {
    position: absolute;
    top: 16mm;
    right: 20mm;
    width: 22mm;
    height: 22mm;
    border: 2px solid #f59e0b;
    background: #fffbeb;
    border-radius: 50%;
    text-align: center;
    line-height: 20mm;
    font-size: 26px;
  }

  .cert-id {
    position: absolute;
    bottom: 10mm;
    right: 18mm;
    font-size: 9px;
    color: #94a3b8;
    font-weight: bold;
    letter-spacing: 1px;
  }

  /* LJU watermark text */
  .watermark {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) rotate(-30deg);
    font-size: 90px;
    font-weight: bold;
    color: rgba(5, 150, 105, 0.04);
    white-space: nowrap;
    pointer-events: none;
    z-index: 0;
  }
</style>
</head>
<body>
<div class="page">
  <div class="top-band"></div>
  <div class="bottom-band"></div>
  <div class="outer-border"></div>
  <div class="inner-border"></div>
  <div class="corner-tl"></div>
  <div class="corner-tr"></div>
  <div class="corner-bl"></div>
  <div class="corner-br"></div>
  <div class="watermark">Learning Curve</div>

  <div class="stamp-box">🏆</div>
  <div class="cert-id">CERT-{{ strtoupper(substr(md5($student->id . $course->id . $completedDate), 0, 10)) }}</div>

  <table class="content-table">
    <tr>
      <td class="content-cell">

        {{-- Logo Row --}}
        <table class="logo-row-table">
          <tr>
            <td class="logo-icon-td">
              <div class="logo-icon-box">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120" width="28" height="28" style="vertical-align:middle;margin-top:9px;">
                  <path d="M60,28 L98,46 L60,64 L22,46 Z" fill="#ffffff"/>
                  <path d="M38,54 L38,69 C38,76 48,81 60,81 C72,81 82,76 82,69 L82,54 L60,65 Z" fill="#ffffff" opacity="0.9"/>
                  <path d="M60,46 L88,60 L88,74" stroke="#f0fdf4" stroke-width="2.5" stroke-linecap="round" fill="none"/>
                  <circle cx="88" cy="76" r="3" fill="#ffffff"/>
                </svg>
              </div>
            </td>
            <td class="logo-text-td">
              <div class="brand-title">Learning <span>Curve</span></div>
              <div class="brand-sub">LMS Portal &bull; LJ University</div>
            </td>
          </tr>
        </table>

        <div class="cert-label">Official Certificate of Completion</div>
        <div class="cert-heading">Certificate of Achievement</div>
        <div class="certify-text">This is proudly presented to</div>

        <div class="student-name">{{ $student->name }}</div>

        <div class="completion-text">for successfully completing the course</div>
        <div class="course-name">{{ $course->title }}</div>

        <table class="meta-table">
          <tr>
            <td class="meta-cell">
              <div class="meta-label">Instructor</div>
              <div class="meta-val">{{ $course->instructor_name }}</div>
            </td>
            <td class="meta-cell">
              <div class="meta-label">Level</div>
              <div class="meta-val">{{ $course->level }}</div>
            </td>
            <td class="meta-cell">
              <div class="meta-label">Duration</div>
              <div class="meta-val">{{ $course->duration_hours }} Hours</div>
            </td>
            <td class="meta-cell">
              <div class="meta-label">Issue Date</div>
              <div class="meta-val">{{ $completedDate }}</div>
            </td>
          </tr>
        </table>

        {{-- Three Developer Signatures --}}
        <table class="sig-table">
          <tr>
            <td class="sig-cell">
              <div class="sig-script">Pratik Savaliya</div>
              <div class="sig-line"></div>
              <div class="sig-name">Pratik Savaliya</div>
              <div class="sig-role">Lead Architect &bull; Learning Curve</div>
            </td>
            <td class="sig-cell">
              <div class="sig-script" style="color:#0d9488;">Hani Boghara</div>
              <div class="sig-line"></div>
              <div class="sig-name">Hani Boghara</div>
              <div class="sig-role">Lead UI/UX &bull; Learning Curve</div>
            </td>
            <td class="sig-cell">
              <div class="sig-script" style="color:#7c3aed;">Arpit Kalathiya</div>
              <div class="sig-line"></div>
              <div class="sig-name">Arpit Kalathiya</div>
              <div class="sig-role">Full Stack Dev &bull; Learning Curve</div>
            </td>
          </tr>
        </table>

      </td>
    </tr>
  </table>
</div>
</body>
</html>
