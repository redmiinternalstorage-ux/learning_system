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
body{font-family:'Plus Jakarta Sans',sans-serif;background:#f0fdf4;min-height:100vh;color:#0f172a;}
.font-outfit{font-family:'Outfit',sans-serif;}
/* Sidebar */
.sidebar{width:230px;background:#ffffff;border-right:1.5px solid #d1fae5;position:fixed;top:0;left:0;height:100vh;display:flex;flex-direction:column;z-index:40;transition:transform .3s;box-shadow:2px 0 12px rgba(5,150,105,.06);}
.main-wrap{margin-left:230px;min-height:100vh;}
/* Glass */
.glass{background:#ffffff;border:1.5px solid #d1fae5;border-radius:1.25rem;box-shadow:0 4px 20px -4px rgba(5,150,105,.08);}
.glass-sm{background:#f0fdf4;border:1px solid #d1fae5;border-radius:.875rem;}
/* Nav */
.nav-link{display:flex;align-items:center;gap:.625rem;padding:.55rem .9rem;border-radius:.875rem;font-size:.72rem;font-weight:700;color:#475569;transition:all .2s;text-decoration:none;}
.nav-link:hover{color:#059669;background:#f0fdf4;}
.nav-link.active{color:#059669;background:linear-gradient(90deg,rgba(5,150,105,.12),rgba(5,150,105,.02));border-left:3px solid #059669;padding-left:calc(.9rem - 3px);}
/* Badge */
.badge{display:inline-flex;align-items:center;gap:.25rem;padding:.2rem .6rem;border-radius:9999px;font-size:.65rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em;}
.badge-indigo{background:#ede9fe;color:#5b21b6;border:1px solid #ddd6fe;}
.badge-green{background:#dcfce7;color:#15803d;border:1px solid #bbf7d0;}
.badge-amber{background:#fef3c7;color:#92400e;border:1px solid #fde68a;}
.badge-rose{background:#fee2e2;color:#991b1b;border:1px solid #fecaca;}
.badge-sky{background:#e0f2fe;color:#075985;border:1px solid #bae6fd;}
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
/* Orbs — removed for light theme */
.orb{display:none;}
/* Animate */
@keyframes fadeUp{from{opacity:0;transform:translateY(10px);}to{opacity:1;transform:translateY(0);}}
.au{animation:fadeUp .35s ease forwards;}
.au2{animation:fadeUp .4s .06s ease both;}
.au3{animation:fadeUp .4s .12s ease both;}
.au4{animation:fadeUp .4s .18s ease both;}
/* Pulse */
@keyframes pulse{0%,100%{opacity:1;}50%{opacity:.4;}}
.pulse-dot{animation:pulse 2s infinite;}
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
        <a href="{{ route('admin.switch-department') }}" class="px-2.5 py-1 rounded-xl text-emerald-700 text-[10px] font-bold bg-green-50 border border-green-200">Switch</a>
      </div>
    </div>

    <!-- Desktop topbar -->
    <div class="hidden lg:flex items-center justify-between pb-4 border-b border-green-100 au">
      <div>
        <h1 class="font-outfit font-black text-slate-900 text-xl">
          Good {{ now()->hour < 12 ? 'Morning' : (now()->hour < 17 ? 'Afternoon' : 'Evening') }}, {{ explode(' ',$user->name)[0] }}! 👋
        </h1>
        <p class="text-slate-500 text-xs mt-0.5">
          {{ now()->format('l, d F Y') }} &nbsp;·&nbsp;
          @if($todayLog)<span class="text-emerald-600 font-semibold"><i class="fa-solid fa-circle-check mr-1"></i>Present Today</span>
          @else<span class="text-amber-600 font-semibold"><i class="fa-solid fa-clock mr-1 pulse-dot"></i>Attendance Pending</span>@endif
        </p>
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

    <!-- ══ ATTENDANCE HERO ══ -->
    <div class="au rounded-3xl p-6 relative overflow-hidden" style="background:linear-gradient(135deg,#059669,#0d9488);border-radius:1.5rem;">
      <div class="absolute -right-10 -top-10 w-44 h-44 rounded-full bg-white/10 blur-3xl"></div>
      <div class="flex items-center justify-between flex-wrap gap-4">
        <div class="flex items-center gap-4">
          <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-white text-2xl shadow-xl bg-white/20">
            <i class="fa-solid fa-calendar-check"></i>
          </div>
          <div>
            <h2 class="font-outfit font-black text-white text-lg">Daily Attendance</h2>
            <p class="text-green-200 text-xs">{{ now()->format('l, d F Y') }} &nbsp;·&nbsp; <span class="text-white font-bold">Rate: ₹1,000 / Present Day</span></p>
            @if($todayLog)
            <p class="text-green-200 text-xs font-bold mt-1 flex items-center gap-1.5">
              <i class="fa-solid fa-circle-check"></i> Present marked at {{ $todayLog->marked_at?->format('h:i A') ?? $todayLog->created_at->format('h:i A') }}
            </p>
            @else
            <p class="text-yellow-200 text-xs font-bold mt-1 flex items-center gap-1.5">
              <i class="fa-solid fa-clock pulse-dot"></i> Not yet marked for today
            </p>
            @endif
          </div>
        </div>
        <div>
          @if(!$todayLog)
          <form method="POST" action="{{ route('staff.attendance.mark-present') }}">
            @csrf
            <button type="submit" class="px-6 py-3 rounded-2xl font-black text-sm text-emerald-700 bg-white hover:bg-green-50 transition shadow-lg">
              <i class="fa-solid fa-user-check mr-1.5"></i> Mark Present Today
            </button>
          </form>
          @else
          <div class="px-5 py-3 rounded-2xl font-bold text-xs text-white bg-white/20 border border-white/30 flex items-center gap-2">
            <i class="fa-solid fa-check-double"></i> Attendance Recorded ✓
          </div>
          @endif
        </div>
      </div>
    </div>

    <!-- ══ STATS GRID ══ -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 au2">
      @foreach([
        ['fa-calendar-day','bg-sky-50 border-sky-200','text-sky-700',$todayLog?'1':'0','Today\'s Status','₹'.($todayLog?'1,000':'0').' credited'],
        ['fa-calendar-check','bg-indigo-50 border-indigo-200','text-indigo-700',$presentDaysMonth.' days','Present This Month',now()->format('F Y')],
        ['fa-indian-rupee-sign','bg-amber-50 border-amber-200','text-amber-700','₹'.number_format($earnedMonth),'Earned This Month','@₹1,000/day'],
        ['fa-wallet','bg-emerald-50 border-emerald-200','text-emerald-700','₹'.number_format($totalPaid),'Total Received','Finance Payouts'],
      ] as [$icon,$bg,$tc,$val,$label,$sub])
      <div class="rounded-2xl p-4 border {{ $bg }}">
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

      <!-- Earnings -->
      <div class="glass rounded-2xl p-5">
        <h3 class="font-outfit font-black text-slate-900 text-sm flex items-center gap-2 mb-4 pb-3 border-b border-green-100">
          <i class="fa-solid fa-chart-line text-amber-500"></i> Monthly Earnings Progress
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
            <p class="font-outfit font-black text-amber-700 text-xl mt-1">₹{{ number_format(max(0,$earnedMonth-$totalPaid)) }}</p>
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

    <!-- ══ ASSIGNED TASKS ══ -->
    <div class="glass rounded-2xl overflow-hidden au3">
      <div class="px-5 py-3.5 border-b border-green-100 flex items-center justify-between">
        <h3 class="font-outfit font-black text-slate-900 text-sm flex items-center gap-2">
          <i class="fa-solid fa-list-check text-sky-600"></i> Assigned Tasks
        </h3>
        <span class="badge badge-sky">{{ $assignedTasks->count() }} assigned</span>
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
            <i class="fa-solid fa-ticket text-emerald-600"></i> Open Tickets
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
          <thead><tr><th>Date</th><th>Day</th><th>Status</th><th>Marked At</th><th class="text-right">Day Earning</th></tr></thead>
          <tbody>
            @foreach($logs->take(10) as $l)
            <tr>
              <td class="text-xs text-slate-700 font-bold">{{ $l->work_date->format('d M Y') }}</td>
              <td class="text-xs text-slate-500">{{ $l->work_date->format('l') }}</td>
              <td>
                @if($l->status==='present')<span class="badge badge-green text-[9px]"><i class="fa-solid fa-check"></i> Present</span>
                @else<span class="badge badge-gray text-[9px]">Absent</span>@endif
              </td>
              <td class="text-xs text-slate-500">{{ $l->marked_at?->format('h:i A') ?? '—' }}</td>
              <td class="text-right">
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

@include('partials.global-loader')
</body>
</html>

    <!-- Mobile header -->
    <div class="lg:hidden flex items-center justify-between">
      <button onclick="document.getElementById('staff-sidebar').classList.toggle('open')" class="w-9 h-9 rounded-xl glass flex items-center justify-center text-white">
        <i class="fa-solid fa-bars"></i>
      </button>
      <p class="font-outfit font-black text-white">Staff Portal</p>
      <div class="flex items-center gap-2">
        <a href="{{ route('admin.switch-department') }}" class="px-2.5 py-1 rounded-xl text-amber-300 text-[10px] font-bold glass border-amber-500/30" style="border:1px solid rgba(245,158,11,.3)">Switch</a>
      </div>
    </div>

    <!-- Desktop topbar -->
    <div class="hidden lg:flex items-center justify-between pb-4 border-b border-white/[.07] au">
      <div>
        <h1 class="font-outfit font-black text-white text-xl">
          Good {{ now()->hour < 12 ? 'Morning' : (now()->hour < 17 ? 'Afternoon' : 'Evening') }}, {{ explode(' ',$user->name)[0] }}! 👋
        </h1>
        <p class="text-slate-400 text-xs mt-0.5">
          {{ now()->format('l, d F Y') }} &nbsp;·&nbsp;
          @if($todayLog)<span class="text-emerald-400 font-semibold"><i class="fa-solid fa-circle-check mr-1"></i>Present Today</span>
          @else<span class="text-amber-400 font-semibold"><i class="fa-solid fa-clock mr-1 pulse-dot"></i>Attendance Pending</span>@endif
        </p>
      </div>
      <div class="flex items-center gap-3">
        <div class="text-right hidden xl:block">
          <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Today</p>
          <p class="font-outfit font-black text-white text-lg">{{ now()->format('d M Y') }}</p>
        </div>
      </div>
    </div>

    <!-- Flash -->
    @foreach(['success'=>'emerald','error'=>'rose','info'=>'sky','warning'=>'amber'] as $k=>$c)
    @if(session($k))
    <div class="au p-3.5 rounded-2xl bg-{{ $c }}-500/10 border border-{{ $c }}-500/30 text-{{ $c }}-300 text-xs font-semibold flex items-center gap-2">
      <i class="fa-solid fa-circle-{{ $k==='error'?'exclamation':'check' }} text-{{ $c }}-400"></i> {{ session($k) }}
    </div>
    @endif
    @endforeach

    <!-- ══ ATTENDANCE HERO ══ -->
    <div class="au glass rounded-3xl p-6 relative overflow-hidden" style="background:linear-gradient(135deg,rgba(16,185,129,.12),rgba(13,148,136,.07));border-color:rgba(16,185,129,.3);">
      <div class="absolute -right-10 -top-10 w-44 h-44 rounded-full bg-emerald-500/8 blur-3xl"></div>
      <div class="flex items-center justify-between flex-wrap gap-4">
        <div class="flex items-center gap-4">
          <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-white text-2xl shadow-xl" style="background:linear-gradient(135deg,#10b981,#059669)">
            <i class="fa-solid fa-calendar-check"></i>
          </div>
          <div>
            <h2 class="font-outfit font-black text-white text-lg">Daily Attendance</h2>
            <p class="text-slate-400 text-xs">{{ now()->format('l, d F Y') }} &nbsp;·&nbsp; <span class="text-amber-400 font-bold">Rate: ₹1,000 / Present Day</span></p>
            @if($todayLog)
            <p class="text-emerald-400 text-xs font-bold mt-1 flex items-center gap-1.5">
              <i class="fa-solid fa-circle-check"></i> Present marked at {{ $todayLog->marked_at?->format('h:i A') ?? $todayLog->created_at->format('h:i A') }}
            </p>
            @else
            <p class="text-amber-400 text-xs font-bold mt-1 flex items-center gap-1.5">
              <i class="fa-solid fa-clock pulse-dot"></i> Not yet marked for today
            </p>
            @endif
          </div>
        </div>
        <div>
          @if(!$todayLog)
          <form method="POST" action="{{ route('staff.attendance.mark-present') }}">
            @csrf
            <button type="submit" class="px-6 py-3 rounded-2xl font-black text-sm text-white transition hover:scale-105 active:scale-95 shadow-lg shadow-emerald-500/30" style="background:linear-gradient(135deg,#10b981,#059669)">
              <i class="fa-solid fa-user-check mr-1.5"></i> Mark Present Today
            </button>
          </form>
          @else
          <div class="px-5 py-3 rounded-2xl font-bold text-xs text-emerald-300 bg-emerald-500/15 border border-emerald-500/30 flex items-center gap-2">
            <i class="fa-solid fa-check-double text-emerald-400"></i> Attendance Recorded ✓
          </div>
          @endif
        </div>
      </div>
    </div>

    <!-- ══ STATS GRID ══ -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 au2">
      <!-- Today -->
      <div class="glass rounded-2xl p-4 relative overflow-hidden" style="background:linear-gradient(135deg,rgba(14,165,233,.1),rgba(2,132,199,.05));border-color:rgba(14,165,233,.3);">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white mb-3 shadow-md" style="background:linear-gradient(135deg,#0ea5e9,#0284c7)"><i class="fa-solid fa-calendar-day text-sm"></i></div>
        <p class="font-outfit font-black text-2xl text-sky-400">{{ $todayLog ? '1' : '0' }}</p>
        <p class="text-slate-500 text-[9px] font-bold uppercase tracking-wider mt-0.5">Today's Status</p>
        <p class="text-sky-400/70 text-[9px] mt-0.5">₹{{ $todayLog ? '1,000' : '0' }} credited</p>
      </div>
      <!-- This Month -->
      <div class="glass rounded-2xl p-4 relative overflow-hidden" style="background:linear-gradient(135deg,rgba(99,102,241,.1),rgba(79,70,229,.05));border-color:rgba(99,102,241,.3);">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white mb-3 shadow-md" style="background:linear-gradient(135deg,#6366f1,#4f46e5)"><i class="fa-solid fa-calendar-check text-sm"></i></div>
        <p class="font-outfit font-black text-2xl text-indigo-400">{{ $presentDaysMonth }}<span class="text-base"> days</span></p>
        <p class="text-slate-500 text-[9px] font-bold uppercase tracking-wider mt-0.5">Present This Month</p>
        <p class="text-indigo-400/70 text-[9px] mt-0.5">{{ now()->format('F Y') }}</p>
      </div>
      <!-- Earned -->
      <div class="glass rounded-2xl p-4 relative overflow-hidden" style="background:linear-gradient(135deg,rgba(217,119,6,.1),rgba(180,83,9,.05));border-color:rgba(217,119,6,.3);">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white mb-3 shadow-md" style="background:linear-gradient(135deg,#d97706,#b45309)"><i class="fa-solid fa-indian-rupee-sign text-sm"></i></div>
        <p class="font-outfit font-black text-2xl text-amber-400">₹{{ number_format($earnedMonth) }}</p>
        <p class="text-slate-500 text-[9px] font-bold uppercase tracking-wider mt-0.5">Earned This Month</p>
        <p class="text-amber-400/70 text-[9px] mt-0.5">@₹1,000/day</p>
      </div>
      <!-- Total Received -->
      <div class="glass rounded-2xl p-4 relative overflow-hidden" style="background:linear-gradient(135deg,rgba(16,185,129,.1),rgba(5,150,105,.05));border-color:rgba(16,185,129,.3);">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white mb-3 shadow-md" style="background:linear-gradient(135deg,#10b981,#059669)"><i class="fa-solid fa-wallet text-sm"></i></div>
        <p class="font-outfit font-black text-2xl text-emerald-400">₹{{ number_format($totalPaid) }}</p>
        <p class="text-slate-500 text-[9px] font-bold uppercase tracking-wider mt-0.5">Total Received</p>
        <p class="text-emerald-400/70 text-[9px] mt-0.5">Finance Payouts</p>
      </div>
    </div>

    <!-- ══ EARNINGS PROGRESS + BANK DETAILS ══ -->
    <div class="grid lg:grid-cols-2 gap-5 au3">

      <!-- Earnings & Payout Summary -->
      <div class="glass rounded-2xl p-5">
        <h3 class="font-outfit font-black text-white text-sm flex items-center gap-2 mb-4 pb-3 border-b border-white/[.07]">
          <i class="fa-solid fa-chart-line text-amber-400"></i> Monthly Earnings Progress
        </h3>
        @php
          $target = 26 * 1000; // 26 working days
          $pct = min(100, $target > 0 ? round($earnedMonth / $target * 100) : 0);
        @endphp
        <div class="space-y-3 text-xs">
          <div class="flex justify-between items-center">
            <span class="text-slate-400 font-bold">Monthly Target (26 days)</span>
            <span class="font-outfit font-black text-white">₹26,000</span>
          </div>
          <div class="prog-bar">
            <div class="prog-fill" style="background:linear-gradient(90deg,#6366f1,#8b5cf6);width:{{ $pct }}%"></div>
          </div>
          <div class="flex justify-between text-[10px] text-slate-500 font-bold">
            <span>Earned: ₹{{ number_format($earnedMonth) }}</span>
            <span>{{ $pct }}% of target</span>
          </div>
        </div>
        <div class="mt-4 pt-4 border-t border-white/[.07] grid grid-cols-2 gap-3">
          <div class="glass-sm p-3 rounded-xl">
            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Present Days</p>
            <p class="font-outfit font-black text-indigo-400 text-xl mt-1">{{ $presentDaysMonth }}</p>
            <p class="text-slate-500 text-[9px]">this month</p>
          </div>
          <div class="glass-sm p-3 rounded-xl">
            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Pending Payout</p>
            <p class="font-outfit font-black text-amber-400 text-xl mt-1">₹{{ number_format(max(0,$earnedMonth-$totalPaid)) }}</p>
            <p class="text-slate-500 text-[9px]">awaiting payment</p>
          </div>
        </div>
      </div>

      <!-- Bank Details -->
      <div class="glass rounded-2xl p-5">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-white/[.07]">
          <h3 class="font-outfit font-black text-white text-sm flex items-center gap-2">
            <i class="fa-solid fa-building-columns text-emerald-400"></i> Bank Details
          </h3>
          <span class="badge {{ $user->bank_account ? 'badge-green' : 'badge-amber' }}">
            {{ $user->bank_account ? 'Verified' : 'Incomplete' }}
          </span>
        </div>
        <form method="POST" action="{{ route('staff.bank-details.update') }}" class="space-y-3">
          @csrf
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Bank Name</label>
              <input type="text" name="bank_name" value="{{ old('bank_name',$user->bank_name) }}" required placeholder="HDFC Bank" class="inp text-xs">
            </div>
            <div>
              <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Account Holder</label>
              <input type="text" name="account_holder" value="{{ old('account_holder',$user->account_holder??$user->name) }}" required placeholder="Full Name" class="inp text-xs">
            </div>
            <div>
              <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Account Number</label>
              <input type="text" name="bank_account" value="{{ old('bank_account',$user->bank_account) }}" required placeholder="123456789012" class="inp text-xs font-mono">
            </div>
            <div>
              <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">IFSC Code</label>
              <input type="text" name="bank_ifsc" value="{{ old('bank_ifsc',$user->bank_ifsc) }}" required placeholder="HDFC0001234" class="inp text-xs font-mono uppercase">
            </div>
          </div>
          <div class="pt-1 flex justify-end">
            <button type="submit" class="px-4 py-2 rounded-xl text-xs font-black text-white shadow-md transition hover:opacity-90" style="background:linear-gradient(135deg,#10b981,#059669)">
              <i class="fa-solid fa-floppy-disk mr-1"></i> Save Bank Details
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ══ ASSIGNED TASKS ══ -->
    <div class="glass rounded-2xl overflow-hidden au3">
      <div class="px-5 py-3.5 border-b border-white/[.07] flex items-center justify-between">
        <h3 class="font-outfit font-black text-white text-sm flex items-center gap-2">
          <i class="fa-solid fa-list-check text-sky-400"></i> Assigned Tasks
        </h3>
        <span class="badge badge-sky">{{ $assignedTasks->count() }} assigned</span>
      </div>
      @forelse($assignedTasks as $task)
      <div class="px-5 py-3.5 border-b border-white/[.04] last:border-0 flex items-center gap-3 hover:bg-white/[.02] transition">
        <div class="w-8 h-8 rounded-xl flex items-center justify-center text-white text-xs font-bold flex-shrink-0 shadow-md" style="background:linear-gradient(135deg,#0ea5e9,#0369a1)">
          <i class="fa-solid fa-list-check"></i>
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-white text-xs font-bold truncate">{{ $task->title }}</p>
          <p class="text-slate-400 text-[10px]">{{ $task->course->title ?? 'General' }} &nbsp;·&nbsp; {{ $task->points }} pts</p>
        </div>
        @if($task->due_date)
          <span class="badge badge-amber text-[9px]"><i class="fa-regular fa-calendar mr-1"></i>{{ \Carbon\Carbon::parse($task->due_date)->format('d M') }}</span>
        @else<span class="badge badge-gray text-[9px]">No Due Date</span>@endif
      </div>
      @empty
      <div class="px-5 py-8 text-center text-slate-500 text-xs">
        <i class="fa-solid fa-check-circle text-sky-500/40 text-2xl mb-2 block"></i>
        No tasks assigned currently.
      </div>
      @endforelse
    </div>

    <!-- ══ TWO COLUMN: TICKETS + PAYMENTS ══ -->
    <div class="grid lg:grid-cols-2 gap-5 au4">

      <!-- Open Tickets -->
      <div class="glass rounded-2xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-white/[.07] flex items-center justify-between">
          <h3 class="font-outfit font-black text-white text-sm flex items-center gap-2">
            <i class="fa-solid fa-ticket text-indigo-400"></i> Open Tickets
          </h3>
          <a href="{{ route('staff.tickets.index') }}" class="text-[10px] font-bold text-indigo-300 hover:text-indigo-200">View all →</a>
        </div>
        @forelse($assignedTickets as $t)
        @php $sm=$t->getStatusMeta();$cm=$t->getCategoryMeta(); @endphp
        <a href="{{ route('staff.tickets.show',$t) }}" class="flex items-center gap-3 px-5 py-3 border-b border-white/[.04] last:border-0 hover:bg-white/[.03] transition">
          <div class="w-8 h-8 rounded-xl flex items-center justify-center text-white text-xs flex-shrink-0" style="background:{{ $cm['color'] }}">
            <i class="fa-solid {{ $cm['icon'] }}"></i>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-white text-xs font-bold truncate">{{ $t->subject }}</p>
            <p class="text-slate-500 text-[9px]">#{{ $t->id }} · {{ $t->user->name??'—' }} · {{ $t->created_at->diffForHumans() }}</p>
          </div>
          <span class="badge {{ $sm['badge'] }}">{{ $sm['label'] }}</span>
        </a>
        @empty
        <div class="px-5 py-8 text-center text-slate-500 text-xs">
          <i class="fa-solid fa-circle-check text-emerald-500/40 text-2xl mb-2 block"></i>
          All clear! No open tickets.
        </div>
        @endforelse
      </div>

      <!-- Salary Payments -->
      <div class="glass rounded-2xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-white/[.07] flex items-center justify-between">
          <h3 class="font-outfit font-black text-white text-sm flex items-center gap-2">
            <i class="fa-solid fa-money-bill-wave text-amber-400"></i> Salary Payments
          </h3>
          <span class="badge badge-amber">{{ $payments->count() }} records</span>
        </div>
        @forelse($payments->take(5) as $p)
        <div class="px-5 py-3 border-b border-white/[.04] last:border-0 flex items-center gap-3">
          <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 {{ $p->payment_status==='paid'?'bg-emerald-500/15 border border-emerald-500/30':'bg-amber-500/15 border border-amber-500/30' }}">
            <i class="fa-solid {{ $p->payment_status==='paid'?'fa-check text-emerald-400':'fa-clock text-amber-400' }} text-xs"></i>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-white text-xs font-bold truncate">{{ $p->period_label }}</p>
            <p class="text-slate-500 text-[9px]">{{ $p->hours_worked }} days · {{ $p->created_at->format('d M Y') }}</p>
          </div>
          <div class="text-right">
            <p class="font-outfit font-black {{ $p->payment_status==='paid'?'text-emerald-400':'text-amber-400' }} text-sm">₹{{ number_format($p->amount,0) }}</p>
            <span class="badge {{ $p->payment_status==='paid'?'badge-green':'badge-amber' }} text-[9px]">{{ ucfirst($p->payment_status) }}</span>
          </div>
        </div>
        @empty
        <div class="px-5 py-8 text-center text-slate-500 text-xs">
          <i class="fa-solid fa-indian-rupee-sign text-amber-500/40 text-2xl mb-2 block"></i>
          No salary payments yet.
        </div>
        @endforelse
      </div>
    </div>

    <!-- ══ RECENT ATTENDANCE LOGS ══ -->
    @if($logs->isNotEmpty())
    <div class="glass rounded-2xl overflow-hidden au4">
      <div class="px-5 py-3.5 border-b border-white/[.07] flex items-center justify-between">
        <h3 class="font-outfit font-black text-white text-sm flex items-center gap-2">
          <i class="fa-solid fa-clock text-sky-400"></i> Recent Attendance
        </h3>
        <a href="{{ route('staff.history') }}" class="text-[10px] font-bold text-sky-300 hover:text-sky-200">Full History →</a>
      </div>
      <div class="overflow-x-auto">
        <table class="staff-table w-full text-left">
          <thead><tr><th>Date</th><th>Day</th><th>Status</th><th>Marked At</th><th class="text-right">Day Earning</th></tr></thead>
          <tbody>
            @foreach($logs->take(10) as $l)
            <tr>
              <td class="text-xs text-slate-300 font-bold">{{ $l->work_date->format('d M Y') }}</td>
              <td class="text-xs text-slate-400">{{ $l->work_date->format('l') }}</td>
              <td>
                @if($l->status==='present')<span class="badge badge-green text-[9px]"><i class="fa-solid fa-check"></i> Present</span>
                @else<span class="badge badge-gray text-[9px]">Absent</span>@endif
              </td>
              <td class="text-xs text-slate-400">{{ $l->marked_at?->format('h:i A') ?? '—' }}</td>
              <td class="text-right">
                @if($l->status==='present')<span class="font-outfit font-black text-amber-400 text-sm">₹1,000</span>
                @else<span class="text-slate-600 text-xs">—</span>@endif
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

@include('partials.global-loader')
</body>
</html>
