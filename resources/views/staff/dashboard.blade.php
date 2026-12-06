<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Staff Portal — {{ $user->name }}</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script>tailwind.config={darkMode:'class',theme:{extend:{fontFamily:{sans:['"Plus Jakarta Sans"','sans-serif'],outfit:['"Outfit"','sans-serif']}}}}</script>
<style>
body{font-family:'Plus Jakarta Sans',sans-serif;background:#f6faf8;min-height:100vh;color:#0f172a;}
.font-outfit{font-family:'Outfit',sans-serif;}
/* Sidebar — clean white, 230px, fixed */
.sidebar{width:230px;background:#ffffff;border-right:1.5px solid #d1fae5;position:fixed;top:0;left:0;height:100vh;display:flex;flex-direction:column;z-index:40;transition:transform .3s;box-shadow:2px 0 12px rgba(5,150,105,.06);}
.main-wrap{margin-left:230px;min-height:100vh;}
/* Cards — soft shadows */
.glass{background:#ffffff;border:1.5px solid #d1fae5;border-radius:1.25rem;box-shadow:0 4px 20px -4px rgba(5,150,105,.10);}
.glass-sm{background:#f0fdf4;border:1px solid #d1fae5;border-radius:.875rem;}
/* Nav */
.nav-link{display:flex;align-items:center;gap:.625rem;padding:.55rem .9rem;border-radius:.875rem;font-size:.72rem;font-weight:700;color:#475569;transition:all .2s;text-decoration:none;}
.nav-link:hover{color:#059669;background:#f0fdf4;}
.nav-link.active{color:#059669;background:linear-gradient(90deg,rgba(5,150,105,.12),rgba(5,150,105,.02));border-left:3px solid #059669;padding-left:calc(.9rem - 3px);}
/* Badge */
.badge{display:inline-flex;align-items:center;gap:.25rem;padding:.2rem .6rem;border-radius:9999px;font-size:.65rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em;}
.badge-green{background:#dcfce7;color:#15803d;border:1px solid #bbf7d0;}
.badge-amber{background:#fef3c7;color:#92400e;border:1px solid #fde68a;}
.badge-rose{background:#fee2e2;color:#991b1b;border:1px solid #fecaca;}
.badge-sky{background:#e0f2fe;color:#075985;border:1px solid #bae6fd;}
.badge-blue{background:#dbeafe;color:#1d4ed8;border:1px solid #bfdbfe;}
.badge-gray{background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;}
/* Progress */
.prog-bar{height:8px;border-radius:9999px;background:#d1fae5;overflow:hidden;}
.prog-fill{height:100%;border-radius:9999px;transition:width .6s ease;}
/* Table */
.staff-table th{padding:.7rem 1rem;font-size:.62rem;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:#059669;background:#f0fdf4;border-bottom:1.5px solid #d1fae5;}
.staff-table td{padding:.85rem 1rem;font-size:.75rem;border-bottom:1px solid #f0fdf4;color:#334155;}
.staff-table tr:hover td{background:#f8fffe;}
.staff-table tr:last-child td{border-bottom:none;}
/* Input */
.inp{width:100%;padding:.65rem 1rem;background:#ffffff;border:1.5px solid #d1fae5;border-radius:.875rem;color:#0f172a;font-size:.78rem;transition:border .2s;}
.inp:focus{outline:none;border-color:#059669;box-shadow:0 0 0 3px rgba(5,150,105,.12);}
.inp::placeholder{color:#94a3b8;}
/* Animate */
@keyframes fadeUp{from{opacity:0;transform:translateY(10px);}to{opacity:1;transform:translateY(0);}}
.au{animation:fadeUp .35s ease forwards;}
.au2{animation:fadeUp .4s .06s ease both;}
.au3{animation:fadeUp .4s .12s ease both;}
.au4{animation:fadeUp .4s .18s ease both;}
/* Pulse */
@keyframes pulse{0%,100%{opacity:1;}50%{opacity:.4;}}
.pulse-dot{animation:pulse 2s infinite;}
/* Notification bell */
.bell-btn{position:relative;width:2.4rem;height:2.4rem;border-radius:.9rem;background:#eff6ff;border:1.5px solid #bfdbfe;color:#1d4ed8;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s;}
.bell-btn:hover{background:#dbeafe;}
.bell-count{position:absolute;top:-4px;right:-4px;min-width:1.1rem;height:1.1rem;border-radius:9999px;background:#2563eb;color:#fff;font-size:.55rem;font-weight:900;display:flex;align-items:center;justify-content:center;padding:0 3px;}
.notif-panel{position:fixed;top:1rem;right:1rem;width:min(22rem,calc(100vw - 2rem));max-height:26rem;overflow-y:auto;background:#fff;border:1.5px solid #bfdbfe;border-radius:1.25rem;box-shadow:0 24px 48px -12px rgba(37,99,235,.25);z-index:60;display:none;}
.notif-panel.open{display:block;}
.notif-item{display:flex;gap:.75rem;padding:.75rem 1rem;border-bottom:1px solid #eff6ff;transition:background .15s;}
.notif-item:hover{background:#f8fafc;}
/* Scrollbar */
::-webkit-scrollbar{width:4px;height:4px;}
::-webkit-scrollbar-track{background:#f0fdf4;}
::-webkit-scrollbar-thumb{background:#6ee7b7;border-radius:9999px;}
/* Mobile */
@media(max-width:1023px){.sidebar{transform:translateX(-100%);}.sidebar.open{transform:translateX(0);}.main-wrap{margin-left:0;}}
</style>
</head>
<body>

<!-- ══ SIDEBAR ══ -->
<aside class="sidebar" id="staff-sidebar">
  <!-- Logo -->
  <div class="px-4 py-5 border-b border-green-100 flex-shrink-0">
    <div class="flex items-center gap-2.5">
      <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white shadow-lg" style="background:linear-gradient(135deg,#059669,#0d9488)">
        <i class="fa-solid fa-star text-sm"></i>
      </div>
      <div>
        <p class="font-outfit font-black text-slate-900 text-sm leading-tight">Staff Portal</p>
        <p class="text-emerald-600 text-[9px] font-bold uppercase tracking-widest mt-0.5">Learning Curve</p>
      </div>
    </div>
  </div>

  <!-- User pill -->
  <div class="mx-3 mt-3 p-2.5 rounded-xl bg-green-50 border border-green-100 flex-shrink-0 flex items-center gap-2.5">
    <div class="w-8 h-8 rounded-xl flex items-center justify-center font-black text-sm text-white flex-shrink-0" style="background:linear-gradient(135deg,#059669,#0d9488)">
      {{ strtoupper(substr($user->name,0,1)) }}
    </div>
    <div class="min-w-0">
      <p class="text-slate-800 font-bold text-xs truncate">{{ $user->name }}</p>
      <p class="text-emerald-600 text-[9px] truncate">{{ $user->position ?? 'Staff Member' }}</p>
    </div>
    <div class="ml-auto">
      @if($todayLog)<span class="w-2 h-2 rounded-full bg-emerald-500 pulse-dot block flex-shrink-0"></span>
      @else<span class="w-2 h-2 rounded-full bg-amber-400 pulse-dot block flex-shrink-0"></span>@endif
    </div>
  </div>

  <!-- Nav -->
  <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
    <p class="text-[9px] font-black text-emerald-600 uppercase tracking-widest px-2 mb-2">Main</p>
    <a href="{{ route('staff.dashboard') }}" class="nav-link active">
      <i class="fa-solid fa-house w-4 text-center text-emerald-600"></i> Dashboard
    </a>
    <a href="{{ route('staff.tickets.index') }}" class="nav-link">
      <i class="fa-solid fa-ticket w-4 text-center text-emerald-600"></i> Support Tickets
      @if($assignedTickets->count()>0)<span class="ml-auto text-[8px] font-black bg-rose-500 text-white px-1.5 py-0.5 rounded-full">{{ $assignedTickets->count() }}</span>@endif
    </a>
    <a href="{{ route('staff.chat.index') }}" class="nav-link">
      <i class="fa-solid fa-comments w-4 text-center text-emerald-600"></i> Live Chats
      @if($waitingChats>0)<span class="ml-auto text-[8px] font-black bg-emerald-500 text-white px-1.5 py-0.5 rounded-full">{{ $waitingChats }}</span>@endif
    </a>
    <a href="{{ route('team-chat.index') }}" class="nav-link">
      <i class="fa-solid fa-message w-4 text-center text-emerald-600"></i> Team Chat
    </a>
    <a href="{{ route('staff.history') }}" class="nav-link">
      <i class="fa-solid fa-clock-rotate-left w-4 text-center text-emerald-600"></i> Attendance History
    </a>

    <p class="text-[9px] font-black text-emerald-600 uppercase tracking-widest px-2 mt-4 mb-2">Break Time</p>
    <a href="{{ route('staff.gamezone.lobby') }}" class="nav-link">
      <i class="fa-solid fa-gamepad w-4 text-center text-violet-500"></i> Game Zone 🎮
    </a>
    <a href="{{ route('staff.calendar') }}" class="nav-link">
      <i class="fa-solid fa-calendar-days w-4 text-center text-sky-500"></i> Work Calendar
    </a>

    <p class="text-[9px] font-black text-emerald-600 uppercase tracking-widest px-2 mt-4 mb-2">Quick Stats</p>
    <div class="mx-1 p-3 rounded-xl bg-green-50 border border-green-100 space-y-2.5">
      <div class="flex justify-between items-center">
        <span class="text-[10px] text-slate-500 font-bold flex items-center gap-1.5"><i class="fa-solid fa-calendar-check text-emerald-500 text-[9px]"></i> This Month</span>
        <span class="font-outfit font-black text-emerald-700 text-sm">{{ $presentDaysMonth }}d</span>
      </div>
      <div class="flex justify-between items-center">
        <span class="text-[10px] text-slate-500 font-bold flex items-center gap-1.5"><i class="fa-solid fa-indian-rupee-sign text-amber-500 text-[9px]"></i> Earned</span>
        <span class="font-outfit font-black text-amber-700 text-sm">₹{{ number_format($earnedMonth) }}</span>
      </div>
      <div class="flex justify-between items-center">
        <span class="text-[10px] text-slate-500 font-bold flex items-center gap-1.5"><i class="fa-solid fa-ticket text-rose-500 text-[9px]"></i> Open Tickets</span>
        <span class="font-outfit font-black text-rose-700 text-sm">{{ $assignedTickets->count() }}</span>
      </div>
      <div class="flex justify-between items-center">
        <span class="text-[10px] text-slate-500 font-bold flex items-center gap-1.5"><i class="fa-solid fa-list-check text-sky-500 text-[9px]"></i> Tasks Done</span>
        <span class="font-outfit font-black text-sky-700 text-sm">{{ $tasksDone }}</span>
      </div>
    </div>
  </nav>

  <!-- Footer -->
  <div class="px-3 py-3 border-t border-green-100 flex-shrink-0">
    <a href="{{ route('admin.switch-department') }}" class="nav-link text-amber-700 hover:bg-amber-50">
      <i class="fa-solid fa-arrows-rotate w-4 text-center text-amber-500"></i> Switch Department
    </a>
    <form method="POST" action="{{ route('admin.logout') }}" class="mt-0.5">
      @csrf
      <button class="nav-link w-full text-left text-rose-600 hover:bg-rose-50">
        <i class="fa-solid fa-right-from-bracket w-4 text-center"></i> Logout
      </button>
    </form>
  </div>
</aside>

<!-- ══ MAIN WRAP ══ -->
<div class="main-wrap relative z-10">
  <div class="p-4 md:p-6 space-y-5">

    <!-- Mobile header -->
    <div class="lg:hidden flex items-center justify-between p-3 bg-white rounded-2xl border border-green-100 shadow-sm mb-4">
      <button onclick="document.getElementById('staff-sidebar').classList.toggle('open')" class="w-9 h-9 rounded-xl bg-green-50 border border-green-200 flex items-center justify-center text-emerald-700">
        <i class="fa-solid fa-bars text-sm"></i>
      </button>
      <p class="font-outfit font-black text-slate-900">Staff Portal</p>
      <div class="flex items-center gap-2">
        <button onclick="toggleNotifPanel()" class="bell-btn" style="width:2.1rem;height:2.1rem;">
          <i class="fa-solid fa-bell text-xs"></i>
          <span class="bell-count" id="bellCountM" {{ $unreadNotifications ? '' : 'hidden' }}>{{ $unreadNotifications }}</span>
        </button>
        <a href="{{ route('admin.switch-department') }}" class="px-2.5 py-1 rounded-xl text-emerald-700 text-[10px] font-bold bg-green-50 border border-green-200">Switch</a>
      </div>
    </div>

    <!-- Desktop topbar -->
    <div class="hidden lg:flex items-center justify-between pb-4 border-b border-green-100 au">
      <div>
        <h1 class="font-outfit font-black text-slate-900 text-xl" id="greetingLine">
          Good {{ $istNow->hour < 12 ? 'Morning' : ($istNow->hour < 17 ? 'Afternoon' : 'Evening') }}, {{ explode(' ',$user->name)[0] }}! 👋
        </h1>
        <p class="text-slate-500 text-xs mt-0.5">
          <span id="istDateLine">{{ $istNow->format('l, d F Y') }}</span> &nbsp;·&nbsp;
          <span class="text-slate-700 font-bold"><i class="fa-solid fa-clock mr-1 text-emerald-600"></i><span id="istClock" class="tabular-nums">--:--:--</span> IST</span>
          &nbsp;·&nbsp;
          @if($todayLog)<span class="text-emerald-600 font-semibold"><i class="fa-solid fa-circle-check mr-1"></i>Present Today</span>
          @else<span class="text-amber-600 font-semibold"><i class="fa-solid fa-clock mr-1 pulse-dot"></i>Attendance Pending</span>@endif
        </p>
      </div>
      <div class="flex items-center gap-3">
        <div class="text-right hidden xl:block">
          <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">India Time</p>
          <p class="font-outfit font-black text-emerald-700 text-lg tabular-nums" id="istClockBig">--:--:--</p>
        </div>
        <!-- LC blue-tick notification bell -->
        <div class="relative">
          <button onclick="toggleNotifPanel()" class="bell-btn" title="Notifications — Learning Curve">
            <i class="fa-solid fa-bell"></i>
            <span class="bell-count" id="bellCount" {{ $unreadNotifications ? '' : 'hidden' }}>{{ $unreadNotifications }}</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Notification panel (LC blue-tick style) -->
    <div class="notif-panel" id="notifPanel">
      <div class="p-3 border-b border-blue-100 flex items-center justify-between sticky top-0 bg-white rounded-t-2xl">
        <p class="font-outfit font-black text-slate-900 text-sm flex items-center gap-2">
          <span class="w-6 h-6 rounded-lg bg-blue-500 flex items-center justify-center text-white"><i class="fa-solid fa-check text-[10px]"></i></span>
          Notifications
        </p>
        <button onclick="markAllNotifsRead()" class="text-[10px] font-bold text-blue-600 hover:text-blue-700">Mark all read</button>
      </div>
      <div id="notifList">
        <p class="p-4 text-center text-slate-400 text-xs">Loading…</p>
      </div>
    </div>

    <!-- Flash -->
    @foreach(['success'=>'emerald','error'=>'rose','info'=>'sky','warning'=>'amber'] as $k=>$c)
    @if(session($k))
    <div class="au p-3.5 rounded-2xl bg-{{ $c }}-50 border border-{{ $c }}-200 text-{{ $c }}-700 text-xs font-semibold flex items-center gap-2">
      <i class="fa-solid fa-circle-{{ $k==='error'?'exclamation':'check' }} text-{{ $c }}-500"></i> {{ session($k) }}
    </div>
    @endif
    @endforeach

    <!-- ══ ATTENDANCE HERO (Clock In / Out + Present marking) ══ -->
    <div class="au rounded-3xl p-6 relative overflow-hidden" style="background:linear-gradient(135deg,#059669,#0d9488);">
      <div class="absolute -right-10 -top-10 w-44 h-44 rounded-full bg-white/10 blur-3xl"></div>
      <div class="flex items-center justify-between flex-wrap gap-4">
        <div class="flex items-center gap-4">
          <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-white text-2xl shadow-xl bg-white/20">
            <i class="fa-solid fa-calendar-check"></i>
          </div>
          <div>
            <h2 class="font-outfit font-black text-white text-lg">Daily Attendance</h2>
            <p class="text-green-200 text-xs">{{ $istNow->format('l, d F Y') }} &nbsp;·&nbsp; <span class="text-white font-bold">Rate: ₹1,000 / Present Day</span></p>
            @if($todayLog)
            <p class="text-green-100 text-xs font-bold mt-1 flex items-center gap-1.5">
              <i class="fa-solid fa-circle-check"></i> Present marked at {{ $todayLog->marked_at?->timezone('Asia/Kolkata')->format('h:i A') ?? $todayLog->created_at->timezone('Asia/Kolkata')->format('h:i A') }} IST
            </p>
            @else
            <p class="text-yellow-200 text-xs font-bold mt-1 flex items-center gap-1.5">
              <i class="fa-solid fa-clock pulse-dot"></i> Not yet marked for today
            </p>
            @endif
            @if($activeSession)
            <p class="text-white/90 text-[11px] font-bold mt-1 flex items-center gap-1.5">
              <span class="w-1.5 h-1.5 rounded-full bg-lime-300 pulse-dot inline-block"></span> Live session since {{ $activeSession->clock_in->timezone('Asia/Kolkata')->format('h:i A') }} IST
            </p>
            @endif
          </div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          @if(!$todayLog)
          <form method="POST" action="{{ route('staff.attendance.mark-present') }}">
            @csrf
            <button type="submit" class="px-5 py-3 rounded-2xl font-black text-sm text-emerald-700 bg-white hover:bg-green-50 transition shadow-lg">
              <i class="fa-solid fa-user-check mr-1.5"></i> Mark Present
            </button>
          </form>
          @endif
          @if(!$activeSession)
          <form method="POST" action="{{ route('staff.clock-in') }}">
            @csrf
            <button type="submit" class="px-5 py-3 rounded-2xl font-black text-sm text-white bg-blue-500 hover:bg-blue-600 transition shadow-lg">
              <i class="fa-solid fa-play mr-1.5"></i> Clock In
            </button>
          </form>
          @else
          <form method="POST" action="{{ route('staff.clock-out') }}">
            @csrf
            <button type="submit" class="px-5 py-3 rounded-2xl font-black text-sm text-white bg-rose-500 hover:bg-rose-600 transition shadow-lg">
              <i class="fa-solid fa-stop mr-1.5"></i> Clock Out
            </button>
          </form>
          @endif
          @if($todayLog && !$activeSession)
          <div class="px-5 py-3 rounded-2xl font-bold text-xs text-white bg-white/20 border border-white/30 flex items-center gap-2">
            <i class="fa-solid fa-check-double"></i> Attendance Recorded ✓
          </div>
          @endif
        </div>
      </div>
    </div>

    <!-- ══ QUICK STATS ROW ══ -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 au2">
      @foreach([
        ['fa-calendar-check','bg-emerald-50 border-emerald-200','text-emerald-700',$presentDaysMonth.' days','Days Present','@₹1,000 per day'],
        ['fa-indian-rupee-sign','bg-amber-50 border-amber-200','text-amber-700','₹'.number_format($earnedMonth),'Salary Earned','This month'],
        ['fa-list-check','bg-sky-50 border-sky-200','text-sky-700',$tasksDone,'Tasks Done','of '.$assignedTasks->count().' assigned'],
        ['fa-ticket','bg-violet-50 border-violet-200','text-violet-700',$ticketsResolved,'Tickets Resolved','assigned to you'],
      ] as [$icon,$bg,$tc,$val,$label,$sub])
      <div class="rounded-2xl p-4 border {{ $bg }} shadow-sm">
        <div class="w-9 h-9 rounded-xl {{ $bg }} border flex items-center justify-center {{ $tc }} mb-3">
          <i class="fa-solid {{ $icon }} text-sm"></i>
        </div>
        <p class="font-outfit font-black text-2xl {{ $tc }}">{{ $val }}</p>
        <p class="text-slate-500 text-[9px] font-bold uppercase tracking-wider mt-0.5">{{ $label }}</p>
        <p class="text-slate-400 text-[9px] mt-0.5">{{ $sub }}</p>
      </div>
      @endforeach
    </div>

    <!-- ══ EARNINGS PROGRESS + BANK DETAILS ══ -->
    <div class="grid lg:grid-cols-2 gap-5 au3">

      <!-- Earnings / Salary Overview -->
      <div class="glass rounded-2xl p-5">
        <h3 class="font-outfit font-black text-slate-900 text-sm flex items-center gap-2 mb-4 pb-3 border-b border-green-100">
          <i class="fa-solid fa-chart-line text-amber-500"></i> Salary Overview — {{ $istNow->format('F Y') }}
        </h3>
        @php $target=26*1000;$pct=min(100,$target>0?round($earnedMonth/$target*100):0); @endphp
        <div class="space-y-3 text-xs">
          <div class="flex justify-between items-center">
            <span class="text-slate-500 font-bold">Monthly Target (26 days)</span>
            <span class="font-outfit font-black text-slate-900">₹26,000</span>
          </div>
          <div class="prog-bar">
            <div class="prog-fill" style="background:linear-gradient(90deg,#059669,#0d9488);width:{{ $pct }}%"></div>
          </div>
          <div class="flex justify-between text-[10px] text-slate-400 font-bold">
            <span>Earned: ₹{{ number_format($earnedMonth) }}</span>
            <span>{{ $pct }}% of target</span>
          </div>
        </div>
        <div class="mt-4 pt-4 border-t border-green-100 grid grid-cols-2 gap-3">
          <div class="glass-sm p-3 rounded-xl">
            <p class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">Present Days</p>
            <p class="font-outfit font-black text-emerald-700 text-xl mt-1">{{ $presentDaysMonth }}</p>
            <p class="text-slate-400 text-[9px]">this month</p>
          </div>
          <div class="glass-sm p-3 rounded-xl">
            <p class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">Pending Payout</p>
            <p class="font-outfit font-black text-amber-700 text-xl mt-1">₹{{ number_format($pendingPay) }}</p>
            <p class="text-slate-400 text-[9px]">awaiting payment</p>
          </div>
        </div>
      </div>

      <!-- Bank Details -->
      <div class="glass rounded-2xl p-5">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-green-100">
          <h3 class="font-outfit font-black text-slate-900 text-sm flex items-center gap-2">
            <i class="fa-solid fa-building-columns text-emerald-600"></i> Bank Details
          </h3>
          <span class="badge {{ $user->bank_account ? 'badge-green' : 'badge-amber' }}">
            {{ $user->bank_account ? 'Verified' : 'Incomplete' }}
          </span>
        </div>
        <form method="POST" action="{{ route('staff.bank-details.update') }}" class="space-y-3">
          @csrf
          <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Bank Name</label><input type="text" name="bank_name" value="{{ old('bank_name',$user->bank_name) }}" required placeholder="HDFC Bank" class="inp text-xs"></div>
            <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Account Holder</label><input type="text" name="account_holder" value="{{ old('account_holder',$user->account_holder??$user->name) }}" required placeholder="Full Name" class="inp text-xs"></div>
            <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Account Number</label><input type="text" name="bank_account" value="{{ old('bank_account',$user->bank_account) }}" required placeholder="123456789012" class="inp text-xs font-mono"></div>
            <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">IFSC Code</label><input type="text" name="bank_ifsc" value="{{ old('bank_ifsc',$user->bank_ifsc) }}" required placeholder="HDFC0001234" class="inp text-xs font-mono uppercase"></div>
          </div>
          <div class="pt-1 flex justify-end">
            <button type="submit" class="px-4 py-2 rounded-xl text-xs font-black text-white shadow-md hover:opacity-90 transition" style="background:linear-gradient(135deg,#059669,#0d9488)">
              <i class="fa-solid fa-floppy-disk mr-1"></i> Save Bank Details
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ══ ASSIGNED TASKS (WORK LOG) ══ -->
    <div class="glass rounded-2xl overflow-hidden au3">
      <div class="px-5 py-3.5 border-b border-green-100 flex items-center justify-between">
        <h3 class="font-outfit font-black text-slate-900 text-sm flex items-center gap-2">
          <i class="fa-solid fa-list-check text-sky-600"></i> My Work Log — Assigned Tasks
        </h3>
        <span class="badge badge-sky">{{ $assignedTasks->count() }} assigned · {{ $tasksDone }} done</span>
      </div>
      @forelse($assignedTasks as $task)
      <div class="px-5 py-3.5 border-b border-green-50 last:border-0 flex items-center gap-3 hover:bg-green-50/50 transition">
        <div class="w-8 h-8 rounded-xl flex items-center justify-center text-white text-xs font-bold flex-shrink-0 shadow-sm" style="background:linear-gradient(135deg,#0ea5e9,#0369a1)">
          <i class="fa-solid fa-list-check"></i>
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-slate-800 text-xs font-bold truncate">{{ $task->title }}</p>
          <p class="text-slate-500 text-[10px]">{{ $task->course->title ?? 'General' }} &nbsp;·&nbsp; {{ $task->points }} pts</p>
        </div>
        @if($task->due_date)<span class="badge badge-amber text-[9px]"><i class="fa-regular fa-calendar mr-1"></i>{{ \Carbon\Carbon::parse($task->due_date)->format('d M') }}</span>
        @else<span class="badge badge-gray text-[9px]">No Due Date</span>@endif
      </div>
      @empty
      <div class="px-5 py-8 text-center text-slate-400 text-xs">
        <i class="fa-solid fa-check-circle text-sky-400 text-2xl mb-2 block"></i>No tasks assigned currently.
      </div>
      @endforelse
    </div>

    <!-- ══ TWO COLUMN: TICKETS + PAYMENTS ══ -->
    <div class="grid lg:grid-cols-2 gap-5 au4">

      <!-- Open Tickets -->
      <div class="glass rounded-2xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-green-100 flex items-center justify-between">
          <h3 class="font-outfit font-black text-slate-900 text-sm flex items-center gap-2">
            <i class="fa-solid fa-ticket text-emerald-600"></i> Support Tickets
          </h3>
          <a href="{{ route('staff.tickets.index') }}" class="text-[10px] font-bold text-emerald-600 hover:text-emerald-700">View all →</a>
        </div>
        @forelse($assignedTickets as $t)
        @php $sm=$t->getStatusMeta();$cm=$t->getCategoryMeta(); @endphp
        <a href="{{ route('staff.tickets.show',$t) }}" class="flex items-center gap-3 px-5 py-3 border-b border-green-50 last:border-0 hover:bg-green-50/50 transition">
          <div class="w-8 h-8 rounded-xl flex items-center justify-center text-white text-xs flex-shrink-0" style="background:{{ $cm['color'] }}">
            <i class="fa-solid {{ $cm['icon'] }}"></i>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-slate-800 text-xs font-bold truncate">{{ $t->subject }}</p>
            <p class="text-slate-500 text-[9px]">#{{ $t->id }} · {{ $t->user->name??'—' }} · {{ $t->created_at->diffForHumans() }}</p>
          </div>
          <span class="badge {{ $sm['badge'] }}">{{ $sm['label'] }}</span>
        </a>
        @empty
        <div class="px-5 py-8 text-center text-slate-400 text-xs">
          <i class="fa-solid fa-circle-check text-emerald-500 text-2xl mb-2 block"></i>All clear! No open tickets.
        </div>
        @endforelse
      </div>

      <!-- Salary Payments -->
      <div class="glass rounded-2xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-green-100 flex items-center justify-between">
          <h3 class="font-outfit font-black text-slate-900 text-sm flex items-center gap-2">
            <i class="fa-solid fa-money-bill-wave text-amber-600"></i> Salary Payments
          </h3>
          <span class="badge badge-amber">{{ $payments->count() }} records</span>
        </div>
        @forelse($payments->take(5) as $p)
        <div class="px-5 py-3 border-b border-green-50 last:border-0 flex items-center gap-3">
          <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 {{ $p->payment_status==='paid'?'bg-emerald-50 border border-emerald-200':'bg-amber-50 border border-amber-200' }}">
            <i class="fa-solid {{ $p->payment_status==='paid'?'fa-check text-emerald-600':'fa-clock text-amber-600' }} text-xs"></i>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-slate-800 text-xs font-bold truncate">{{ $p->period_label }}</p>
            <p class="text-slate-500 text-[9px]">{{ $p->hours_worked }} days · {{ $p->created_at->format('d M Y') }}</p>
          </div>
          <div class="text-right">
            <p class="font-outfit font-black {{ $p->payment_status==='paid'?'text-emerald-700':'text-amber-700' }} text-sm">₹{{ number_format($p->amount,0) }}</p>
            <span class="badge {{ $p->payment_status==='paid'?'badge-green':'badge-amber' }} text-[9px]">{{ ucfirst($p->payment_status) }}</span>
          </div>
        </div>
        @empty
        <div class="px-5 py-8 text-center text-slate-400 text-xs">
          <i class="fa-solid fa-indian-rupee-sign text-amber-400 text-2xl mb-2 block"></i>No salary payments yet.
        </div>
        @endforelse
      </div>
    </div>

    <!-- ══ TEAM CHAT + PROFILE ══ -->
    <div class="grid lg:grid-cols-2 gap-5 au4">

      <!-- Team Chat -->
      <div class="glass rounded-2xl p-5">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-green-100">
          <h3 class="font-outfit font-black text-slate-900 text-sm flex items-center gap-2">
            <i class="fa-solid fa-message text-emerald-600"></i> Team Chat
          </h3>
          <span class="badge badge-green"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500 pulse-dot inline-block"></span> Staff + Admin</span>
        </div>
        <p class="text-slate-500 text-xs mb-4">Internal Learning Curve chat with other staff members and the admin team.</p>
        <a href="{{ route('team-chat.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-black text-white shadow-md hover:opacity-90 transition" style="background:linear-gradient(135deg,#059669,#0d9488)">
          <i class="fa-solid fa-comments"></i> Open Team Chat
        </a>
      </div>

      <!-- Profile -->
      <div class="glass rounded-2xl p-5">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-green-100">
          <h3 class="font-outfit font-black text-slate-900 text-sm flex items-center gap-2">
            <i class="fa-solid fa-user-pen text-sky-600"></i> My Profile
          </h3>
          <span class="badge badge-sky">{{ ucfirst($user->role) }}</span>
        </div>
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-3">
          @csrf
          <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Full Name</label><input type="text" name="name" value="{{ old('name',$user->name) }}" required class="inp text-xs"></div>
            <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Email</label><input type="email" name="email" value="{{ old('email',$user->email) }}" required class="inp text-xs"></div>
          </div>
          <div class="pt-1 flex justify-end">
            <button type="submit" class="px-4 py-2 rounded-xl text-xs font-black text-white shadow-md hover:opacity-90 transition" style="background:linear-gradient(135deg,#059669,#0d9488)">
              <i class="fa-solid fa-floppy-disk mr-1"></i> Update Profile
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ══ RECENT ATTENDANCE ══ -->
    @if($logs->isNotEmpty())
    <div class="glass rounded-2xl overflow-hidden au4">
      <div class="px-5 py-3.5 border-b border-green-100 flex items-center justify-between">
        <h3 class="font-outfit font-black text-slate-900 text-sm flex items-center gap-2">
          <i class="fa-solid fa-clock text-sky-600"></i> Recent Attendance
        </h3>
        <a href="{{ route('staff.history') }}" class="text-[10px] font-bold text-emerald-600 hover:text-emerald-700">Full History →</a>
      </div>
      <div class="overflow-x-auto">
        <table class="staff-table w-full text-left">
          <thead><tr><th>Date</th><th>Day</th><th>Status</th><th>Marked At (IST)</th><th>Day Earning</th></tr></thead>
          <tbody>
            @foreach($logs->take(10) as $l)
            <tr>
              <td class="text-xs text-slate-700 font-bold">{{ $l->work_date->format('d M Y') }}</td>
              <td class="text-xs text-slate-500">{{ $l->work_date->format('l') }}</td>
              <td>
                @if($l->status==='present')<span class="badge badge-green text-[9px]"><i class="fa-solid fa-check"></i> Present</span>
                @else<span class="badge badge-gray text-[9px]">Absent</span>@endif
              </td>
              <td class="text-xs text-slate-500">{{ $l->marked_at?->timezone('Asia/Kolkata')->format('h:i A') ?? '—' }}</td>
              <td>
                @if($l->status==='present')<span class="font-outfit font-black text-amber-700 text-sm">₹1,000</span>
                @else<span class="text-slate-400 text-xs">—</span>@endif
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
    @endif

  </div>
</div>

<script>
/* ── Real-time IST clock (Asia/Kolkata) ── */
function tickIstClock(){
  const t=new Date().toLocaleTimeString('en-IN',{timeZone:'Asia/Kolkata',hour12:true,hour:'2-digit',minute:'2-digit',second:'2-digit'});
  ['istClock','istClockBig'].forEach(id=>{const el=document.getElementById(id);if(el)el.textContent=t;});
}
tickIstClock();
setInterval(tickIstClock,1000);

/* Greeting follows IST hour (updates without reload) */
function updateGreeting(){
  const h=parseInt(new Date().toLocaleString('en-IN',{timeZone:'Asia/Kolkata',hour12:false,hour:'2-digit'}),10);
  const g=h<12?'Morning':(h<17?'Afternoon':'Evening');
  const el=document.getElementById('greetingLine');
  if(el&&!el.dataset.touched){el.dataset.touched='1';}
  if(el){el.innerHTML='Good '+g+', {{ explode(" ",$user->name)[0] }}! 👋';}
  const d=new Date().toLocaleDateString('en-IN',{timeZone:'Asia/Kolkata',weekday:'long',day:'numeric',month:'long',year:'numeric'});
  const dl=document.getElementById('istDateLine');
  if(dl)dl.textContent=d;
}
updateGreeting();
setInterval(updateGreeting,60000);

/* ── LC blue-tick notification bell ── */
const notifPanel=document.getElementById('notifPanel');
function toggleNotifPanel(){
  notifPanel.classList.toggle('open');
  if(notifPanel.classList.contains('open'))loadNotifs();
}
document.addEventListener('click',e=>{
  if(notifPanel.classList.contains('open')&&!notifPanel.contains(e.target)&&!e.target.closest('.bell-btn'))notifPanel.classList.remove('open');
});
const colorMap={blue:['bg-blue-50','border-blue-200','text-blue-700'],emerald:['bg-emerald-50','border-emerald-200','text-emerald-700'],amber:['bg-amber-50','border-amber-200','text-amber-700'],rose:['bg-rose-50','border-rose-200','text-rose-700'],teal:['bg-teal-50','border-teal-200','text-teal-700'],purple:['bg-purple-50','border-purple-200','text-purple-700']};
async function loadNotifs(){
  const list=document.getElementById('notifList');
  try{
    const res=await fetch("{{ route('notifications.fetch') }}",{headers:{'Accept':'application/json'}});
    const data=await res.json();
    if(!data.ok||!data.notifications.length){
      list.innerHTML='<p class="p-4 text-center text-slate-400 text-xs"><i class="fa-solid fa-circle-check text-blue-300 text-xl mb-1 block"></i>You\'re all caught up!</p>';
      return;
    }
    list.innerHTML=data.notifications.map(n=>{
      const c=colorMap[n.color]||colorMap.blue;
      return `<div class="notif-item ${n.is_read?'opacity-60':''}">
        <div class="w-8 h-8 rounded-xl border flex items-center justify-center flex-shrink-0 ${c[0]} ${c[1]} ${c[2]}"><i class="fa-solid ${n.icon||'fa-bell'} text-xs"></i></div>
        <div class="flex-1 min-w-0">
          <p class="text-[11px] font-bold text-slate-800 truncate">${n.title}</p>
          <p class="text-[10px] text-slate-500 leading-snug">${n.message}</p>
          <p class="text-[9px] text-slate-400 mt-0.5">${n.time||''} · ${n.ago||''}</p>
        </div>
        ${n.is_read?'':`<button onclick="markNotifRead(${n.id})" title="Mark read" class="text-blue-500 hover:text-blue-700 self-start"><i class="fa-solid fa-check text-[10px]"></i></button>`}
      </div>`;
    }).join('');
  }catch(e){
    list.innerHTML='<p class="p-4 text-center text-rose-400 text-xs">Could not load notifications.</p>';
  }
}
async function refreshBellCount(){
  try{
    const res=await fetch("{{ route('notifications.count') }}",{headers:{'Accept':'application/json'}});
    const data=await res.json();
    ['bellCount','bellCountM'].forEach(id=>{
      const el=document.getElementById(id);
      if(!el)return;
      el.textContent=data.count;
      el.style.display=data.count>0?'flex':'none';
    });
  }catch(e){}
}
async function markNotifRead(id){
  const token=document.querySelector('meta[name="csrf-token"]')?.content||'';
  await fetch("{{ route('notifications.read') }}",{method:'POST',headers:{'X-CSRF-TOKEN':token,'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify({id})});
  loadNotifs();refreshBellCount();
}
async function markAllNotifsRead(){
  const token=document.querySelector('meta[name="csrf-token"]')?.content||'';
  await fetch("{{ route('notifications.read-all') }}",{method:'POST',headers:{'X-CSRF-TOKEN':token,'Accept':'application/json'}});
  loadNotifs();refreshBellCount();
}
refreshBellCount();
setInterval(refreshBellCount,30000);
</script>
@include('partials.global-loader')
</body>
</html>
