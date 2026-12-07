<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Finance Vault — Learning Curve</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script>tailwind.config={darkMode:'class',theme:{extend:{fontFamily:{sans:['"Plus Jakarta Sans"','sans-serif'],outfit:['"Outfit"','sans-serif']}}}}</script>
<style>
*{box-sizing:border-box;}
body{font-family:'Plus Jakarta Sans',sans-serif;background:#f0fdf4;min-height:100vh;color:#0f172a;}
.font-outfit{font-family:'Outfit',sans-serif;}

/* ── Sidebar ── */
.sidebar{width:230px;background:#ffffff;border-right:1.5px solid #d1fae5;position:fixed;top:0;left:0;height:100vh;display:flex;flex-direction:column;z-index:40;transition:transform .3s;box-shadow:2px 0 12px rgba(5,150,105,.06);}
.main-content{margin-left:230px;min-height:100vh;padding:1.5rem;}

/* ── Cards ── */
.card{background:#ffffff;border:1.5px solid #d1fae5;border-radius:1.25rem;box-shadow:0 4px 20px -4px rgba(5,150,105,.08);transition:all .2s;}
.card:hover{box-shadow:0 8px 28px -4px rgba(5,150,105,.14);border-color:#6ee7b7;}
.card-green{background:linear-gradient(135deg,#059669,#0d9488);border:none;}
.card-soft-green{background:linear-gradient(135deg,rgba(5,150,105,.08),rgba(13,148,136,.04));border:1.5px solid #a7f3d0;}
.card-soft-rose{background:linear-gradient(135deg,rgba(239,68,68,.07),rgba(220,38,38,.03));border:1.5px solid #fecaca;}
.card-soft-amber{background:linear-gradient(135deg,rgba(217,119,6,.07),rgba(180,83,9,.03));border:1.5px solid #fde68a;}
.card-soft-sky{background:linear-gradient(135deg,rgba(2,132,199,.07),rgba(3,105,161,.03));border:1.5px solid #bae6fd;}
.card-soft-violet{background:linear-gradient(135deg,rgba(124,58,237,.07),rgba(109,40,217,.03));border:1.5px solid #ddd6fe;}

/* ── Gradients ── */
.grad-green{background:linear-gradient(135deg,#059669,#0d9488);}
.grad-teal{background:linear-gradient(135deg,#0d9488,#0f766e);}
.grad-rose{background:linear-gradient(135deg,#e11d48,#be123c);}
.grad-sky{background:linear-gradient(135deg,#0284c7,#0369a1);}
.grad-amber{background:linear-gradient(135deg,#d97706,#b45309);}
.grad-violet{background:linear-gradient(135deg,#7c3aed,#6d28d9);}

/* ── Badge ── */
.badge{display:inline-flex;align-items:center;gap:.25rem;padding:.2rem .6rem;border-radius:9999px;font-size:.62rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;}
.badge-green{background:#dcfce7;color:#15803d;border:1px solid #bbf7d0;}
.badge-amber{background:#fef3c7;color:#92400e;border:1px solid #fde68a;}
.badge-rose{background:#fee2e2;color:#991b1b;border:1px solid #fecaca;}
.badge-sky{background:#e0f2fe;color:#075985;border:1px solid #bae6fd;}
.badge-violet{background:#ede9fe;color:#5b21b6;border:1px solid #ddd6fe;}
.badge-gray{background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;}
.badge-white{background:#fff;color:#059669;border:1px solid #d1fae5;}

/* ── Nav ── */
.nav-link{display:flex;align-items:center;gap:.625rem;padding:.55rem .875rem;border-radius:.875rem;font-size:.72rem;font-weight:700;color:#475569;transition:all .2s;text-decoration:none;cursor:pointer;border:none;background:transparent;width:100%;text-align:left;}
.nav-link:hover{color:#059669;background:#f0fdf4;}
.nav-link.active{color:#059669;background:linear-gradient(90deg,rgba(5,150,105,.12),rgba(5,150,105,.02));border-left:3px solid #059669;padding-left:calc(.875rem - 3px);}
.nav-section{font-size:.6rem;font-weight:800;text-transform:uppercase;letter-spacing:.12em;color:#059669;padding:.25rem .625rem;margin:.5rem 0 .25rem;}

/* ── Table ── */
.fin-table{width:100%;border-collapse:collapse;}
.fin-table th{padding:.75rem 1rem;font-size:.62rem;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:#059669;background:#f0fdf4;border-bottom:1.5px solid #d1fae5;}
.fin-table td{padding:.875rem 1rem;font-size:.75rem;border-bottom:1px solid #f0fdf4;color:#334155;}
.fin-table tr:hover td{background:#f8fffe;}
.fin-table tr:last-child td{border-bottom:none;}

/* ── Input ── */
.fin-inp{width:100%;padding:.65rem 1rem;background:#ffffff;border:1.5px solid #d1fae5;border-radius:.875rem;color:#0f172a;font-size:.78rem;font-family:'Plus Jakarta Sans',sans-serif;transition:border .2s;}
.fin-inp:focus{outline:none;border-color:#059669;box-shadow:0 0 0 3px rgba(5,150,105,.12);}
.fin-inp::placeholder{color:#94a3b8;}
.fin-inp option{background:#fff;color:#0f172a;}

/* ── Progress ── */
.prog-bar{height:8px;border-radius:9999px;background:#d1fae5;overflow:hidden;}
.prog-fill{height:100%;border-radius:9999px;transition:width .6s ease;}

/* ── Modal ── */
.fin-modal{position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.5);backdrop-filter:blur(8px);display:none;align-items:center;justify-content:center;padding:1rem;}
.fin-modal.open{display:flex;}
.fin-modal-box{background:#ffffff;border:1.5px solid #d1fae5;border-radius:1.5rem;max-width:520px;width:100%;padding:2rem;position:relative;box-shadow:0 32px 64px rgba(5,150,105,.12);max-height:92vh;overflow-y:auto;}

/* ── Topbar ── */
.topbar{background:rgba(255,255,255,.95);border-bottom:1.5px solid #d1fae5;backdrop-filter:blur(12px);padding:1rem 1.5rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem;border-radius:1.25rem;margin-bottom:1.25rem;box-shadow:0 2px 12px rgba(5,150,105,.06);}

/* ── Pulse ── */
@keyframes pulse{0%,100%{opacity:1;}50%{opacity:.4;}}
.pulse-dot{animation:pulse 2s infinite;}

/* ── Animate ── */
@keyframes fadeUp{from{opacity:0;transform:translateY(10px);}to{opacity:1;transform:translateY(0);}}
.au{animation:fadeUp .3s ease forwards;}

/* ── Scrollbar ── */
::-webkit-scrollbar{width:4px;height:4px;}
::-webkit-scrollbar-track{background:#f0fdf4;}
::-webkit-scrollbar-thumb{background:#6ee7b7;border-radius:9999px;}

/* ── Mobile ── */
@media(max-width:1023px){.sidebar{transform:translateX(-100%);}.sidebar.open{transform:translateX(0);}.main-content{margin-left:0;}}
</style>
</head>
<body>

<!-- ══ SIDEBAR ══ -->
<aside class="sidebar" id="fin-sidebar">
  <!-- Logo -->
  <div class="px-4 py-5 border-b border-green-100 flex-shrink-0">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl grad-green flex items-center justify-center text-white shadow-md shadow-emerald-500/25 flex-shrink-0">
        <i class="fa-solid fa-vault text-sm"></i>
      </div>
      <div>
        <p class="font-outfit font-black text-slate-900 text-sm leading-tight">Finance Vault</p>
        <p class="text-emerald-600 text-[9px] font-bold uppercase tracking-widest">Learning Curve</p>
      </div>
    </div>
  </div>

  <!-- User pill -->
  <div class="mx-3 mt-3 p-2.5 rounded-xl bg-green-50 border border-green-100 flex-shrink-0 flex items-center gap-2.5">
    <div class="w-7 h-7 rounded-lg grad-green flex items-center justify-center text-white font-black text-xs flex-shrink-0">
      {{ strtoupper(substr(Auth::user()->name,0,1)) }}
    </div>
    <div class="min-w-0">
      <p class="text-slate-800 font-bold text-xs truncate">{{ Auth::user()->name }}</p>
      <p class="text-emerald-600 text-[9px]">{{ ucfirst(Auth::user()->role) }}</p>
    </div>
    <div class="ml-auto w-2 h-2 rounded-full bg-emerald-400 pulse-dot flex-shrink-0"></div>
  </div>

  <!-- Nav -->
  <nav class="flex-1 px-3 py-3 overflow-y-auto space-y-0.5">
    <p class="nav-section">Main</p>
    <button onclick="showSection('dashboard')" class="nav-link active" id="nav-dashboard">
      <i class="fa-solid fa-gauge-high w-4 text-center text-emerald-600"></i> Dashboard
    </button>
    <button onclick="showSection('staff')" class="nav-link" id="nav-staff">
      <i class="fa-solid fa-users-gear w-4 text-center text-emerald-600"></i> Staff Payroll
    </button>
    <button onclick="showSection('transactions')" class="nav-link" id="nav-transactions">
      <i class="fa-solid fa-receipt w-4 text-center text-emerald-600"></i> Transactions
    </button>
    <button onclick="showSection('accounts')" class="nav-link" id="nav-accounts">
      <i class="fa-solid fa-building-columns w-4 text-center text-emerald-600"></i> Accounts
    </button>
    <button onclick="showSection('scheduled')" class="nav-link" id="nav-scheduled">
      <i class="fa-solid fa-calendar-clock w-4 text-center text-violet-500"></i> Scheduled Payments
      @if($scheduledPayments->where('is_active',true)->count()>0)<span class="ml-auto text-[8px] font-black bg-violet-500 text-white px-1.5 py-0.5 rounded-full">{{ $scheduledPayments->where('is_active',true)->count() }}</span>@endif
    </button>

    <p class="nav-section">Actions</p>
    <button onclick="fModal('transferModal')" class="nav-link">
      <i class="fa-solid fa-right-left w-4 text-center text-sky-500"></i> Transfer Funds
    </button>
    <button onclick="fModal('clientPaymentModal')" class="nav-link">
      <i class="fa-solid fa-plus-circle w-4 text-center text-emerald-500"></i> Record Income
    </button>
    <button onclick="fModal('expenseModal')" class="nav-link">
      <i class="fa-solid fa-minus-circle w-4 text-center text-rose-500"></i> Record Expense
    </button>
    <a href="{{ route('finance.history') }}" class="nav-link">
      <i class="fa-solid fa-clock-rotate-left w-4 text-center text-amber-500"></i> Full History
    </a>

    <p class="nav-section">System</p>
    @if($pendingCount > 0)
    <form method="POST" action="{{ route('finance.auto-approve-all') }}" class="w-full" onsubmit="return confirm('Auto-approve all {{ $pendingCount }} pending?')">
      @csrf
      <button class="nav-link text-amber-700">
        <i class="fa-solid fa-bolt w-4 text-center text-amber-500"></i> Auto-Approve ({{ $pendingCount }})
      </button>
    </form>
    @endif
    <button onclick="fModal('exportModal')" class="nav-link">
      <i class="fa-solid fa-file-export w-4 text-center text-violet-500"></i> Export Report
    </button>
    <a href="{{ route('admin.switch-department') }}" class="nav-link">
      <i class="fa-solid fa-arrows-rotate w-4 text-center text-slate-500"></i> Switch Dept
    </a>
  </nav>

  <!-- Footer logout -->
  <div class="px-3 py-3 border-t border-green-100 flex-shrink-0">
    <form method="POST" action="{{ route('finance.logout') }}">
      @csrf
      <button class="nav-link w-full text-rose-600 hover:bg-rose-50 hover:text-rose-700">
        <i class="fa-solid fa-right-from-bracket w-4 text-center"></i> Logout
      </button>
    </form>
  </div>
</aside>

<!-- ══ MAIN CONTENT ══ -->
<div class="main-content">

  <!-- Mobile topbar -->
  <div class="lg:hidden flex items-center justify-between mb-4 p-3 bg-white rounded-2xl border border-green-100 shadow-sm">
    <button onclick="document.getElementById('fin-sidebar').classList.toggle('open')" class="w-9 h-9 rounded-xl bg-green-50 border border-green-200 flex items-center justify-center text-emerald-700">
      <i class="fa-solid fa-bars text-sm"></i>
    </button>
    <p class="font-outfit font-black text-slate-900 text-sm">Finance Vault</p>
    <div class="w-9 h-9 rounded-xl grad-green flex items-center justify-center text-white font-bold text-sm">
      {{ strtoupper(substr(Auth::user()->name,0,1)) }}
    </div>
  </div>

  <!-- Topbar -->
  <div class="topbar au">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl grad-green flex items-center justify-center text-white shadow-md shadow-emerald-500/20">
        <i class="fa-solid fa-vault text-sm"></i>
      </div>
      <div>
        <h1 class="font-outfit font-black text-slate-900 text-lg leading-tight">Finance Vault</h1>
        <p class="text-emerald-600 text-[10px] font-bold flex items-center gap-1.5 mt-0.5">
          <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 pulse-dot inline-block"></span>
          Live · {{ now()->format('l, d F Y') }}
        </p>
      </div>
    </div>
    <div class="flex items-center gap-2 flex-wrap">
      <div class="hidden sm:flex flex-col items-center px-4 py-1 rounded-xl bg-green-50 border border-green-200 mr-1">
        <p class="text-[8px] font-black text-emerald-600 uppercase tracking-widest"><i class="fa-solid fa-clock mr-0.5"></i> IST</p>
        <p id="istClock" class="font-outfit font-black text-slate-900 text-base tabular-nums leading-tight">--:--:--</p>
      </div>
      <button onclick="fModal('transferModal')" class="flex items-center gap-2 px-3.5 py-2 rounded-xl grad-sky text-white text-xs font-bold shadow-md shadow-sky-500/20 hover:opacity-90 transition">
        <i class="fa-solid fa-right-left"></i> Transfer
      </button>
      <button onclick="fModal('clientPaymentModal')" class="flex items-center gap-2 px-3.5 py-2 rounded-xl grad-green text-white text-xs font-bold shadow-md shadow-emerald-500/20 hover:opacity-90 transition">
        <i class="fa-solid fa-plus-circle"></i> Income
      </button>
      <button onclick="fModal('expenseModal')" class="flex items-center gap-2 px-3.5 py-2 rounded-xl grad-rose text-white text-xs font-bold shadow-md shadow-rose-500/20 hover:opacity-90 transition">
        <i class="fa-solid fa-minus-circle"></i> Expense
      </button>
    </div>
  </div>

  <!-- Flash -->
  @foreach(['success'=>'green','error'=>'rose','info'=>'sky','warning'=>'amber'] as $key=>$color)
  @if(session($key))
  <div class="au mb-4 p-3.5 rounded-2xl bg-{{ $color }}-50 border border-{{ $color }}-200 text-{{ $color==='green'?'emerald':$color }}-700 text-sm font-semibold flex items-center justify-between">
    <div class="flex items-center gap-3"><i class="fa-solid fa-circle-{{ $key==='error'?'exclamation':'check' }} text-{{ $color==='green'?'emerald':$color }}-500 text-lg"></i><span>{{ session($key) }}</span></div>
    <button onclick="this.parentElement.remove()" class="text-{{ $color==='green'?'emerald':$color }}-400 hover:text-{{ $color==='green'?'emerald':$color }}-600"><i class="fa-solid fa-xmark"></i></button>
  </div>
  @endif
  @endforeach

  <!-- ══════════ SECTION: DASHBOARD ══════════ -->
  <div id="section-dashboard" class="space-y-5">

    <!-- Balance Hero -->
    <div class="card card-green rounded-3xl p-6 relative overflow-hidden au" style="background:linear-gradient(135deg,#059669 0%,#0d9488 100%);">
      <div class="absolute -right-16 -top-16 w-56 h-56 rounded-full bg-white/10 blur-2xl"></div>
      <div class="absolute -left-10 -bottom-10 w-40 h-40 rounded-full bg-white/5 blur-xl"></div>
      <div class="relative flex items-center justify-between flex-wrap gap-4">
        <div>
          <div class="flex items-center gap-2 mb-1">
            <i class="fa-solid fa-vault text-white/80 text-sm"></i>
            <p class="text-white/80 text-[10px] font-black uppercase tracking-widest">Main Bank Vault · ACC-MAIN-1001</p>
            <span class="badge badge-white"><span class="pulse-dot w-1.5 h-1.5 rounded-full bg-emerald-400 inline-block"></span> Live</span>
          </div>
          <p class="text-white/60 text-[10px] mb-2">Available Balance — updated in real time</p>
          <h2 class="font-outfit font-black text-5xl text-white leading-none">
            ₹{{ number_format($availableBalance, 2) }}
          </h2>
          <p class="text-green-200 text-xs font-semibold mt-2 flex items-center gap-1.5">
            <i class="fa-solid fa-circle-check"></i> Reflects all completed transactions
          </p>
        </div>
        <div class="grid grid-cols-2 gap-3">
          @php $netProfit = $totalIncome - $totalExpenses; @endphp
          @foreach([
            ['Total Income','+₹'.number_format($totalIncome,0),'#dcfce7','#15803d'],
            ['Total Expenses','−₹'.number_format($totalExpenses,0),'#fee2e2','#991b1b'],
            ['Pending','₹'.number_format($pendingAmount,0),'#fef3c7','#92400e'],
            ['Net Profit',($netProfit>=0?'+':'').'₹'.number_format($netProfit,0),$netProfit>=0?'#dcfce7':'#fee2e2',$netProfit>=0?'#15803d':'#991b1b'],
          ] as [$label,$val,$bg,$clr])
          <div class="p-3 rounded-xl min-w-[110px]" style="background:rgba(255,255,255,.18);">
            <p class="text-white/70 text-[9px] font-bold uppercase tracking-wider">{{ $label }}</p>
            <p class="font-outfit font-black text-white text-base mt-0.5">{{ $val }}</p>
          </div>
          @endforeach
        </div>
      </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 au">
      @php
        $totalTxn = \App\Models\FinanceTransaction::count();
        $completedTxn = \App\Models\FinanceTransaction::where('status','completed')->count();
        $totalStaff = \App\Models\User::where('role','staff')->count();
        $paidThisMonth = \App\Models\SalaryPayment::where('payment_status','paid')->whereMonth('created_at',now()->month)->sum('amount');
        $nextSchedLabel = $nextScheduledPayment
          ? '₹'.number_format((float)$nextScheduledPayment->amount,0).' · Day '.$nextScheduledPayment->day_of_month
          : 'None scheduled';
        $nextSchedSub = $nextScheduledPayment
          ? 'On '.\Carbon\Carbon::now('Asia/Kolkata')->copy()->setDay($nextScheduledPayment->day_of_month)->format('d M').' @ '.$nextScheduledPayment->payment_time.' IST'
          : 'Add one below';
      @endphp
      @foreach([
        ['fa-receipt','card-soft-sky','text-sky-700',$totalTxn,'Total Transactions',''],
        ['fa-circle-check','card-soft-green','text-emerald-700',$completedTxn,'Completed',''],
        ['fa-users-gear','card-soft-amber','text-amber-700',$totalStaff,'Staff Members',''],
        ['fa-money-bill-wave','card-soft-violet','text-violet-700','₹'.number_format($paidThisMonth,0),'Paid This Month',''],
        ['fa-calendar-clock','card-soft-rose','text-rose-700',$nextSchedLabel,'Next Scheduled Payment',$nextSchedSub],
      ] as [$icon,$cardCls,$textCls,$val,$lbl,$sub])
      <div class="card {{ $cardCls }} rounded-2xl p-4">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center mb-3 {{ $textCls }}" style="background:rgba(255,255,255,.7);">
          <i class="fa-solid {{ $icon }} text-sm"></i>
        </div>
        <p class="font-outfit font-black text-2xl {{ $textCls }}">{{ $val }}</p>
        <p class="text-slate-500 text-[10px] font-bold uppercase tracking-wider mt-0.5">{{ $lbl }}</p>
        @if($sub)<p class="text-slate-400 text-[9px] mt-0.5">{{ $sub }}</p>@endif
      </div>
      @endforeach
    </div>

    <!-- Budget Progress -->
    @php $budgetUsed=$totalExpenses;$budgetTotal=200000;$pct=min(100,round($budgetUsed/$budgetTotal*100,1)); @endphp
    <div class="card rounded-2xl p-5 au">
      <div class="flex items-center justify-between mb-3">
        <h3 class="font-outfit font-black text-slate-900 text-sm flex items-center gap-2">
          <i class="fa-solid fa-chart-pie text-emerald-600"></i> Budget Utilization
        </h3>
        <span class="badge {{ $pct>80?'badge-rose':($pct>50?'badge-amber':'badge-green') }}">{{ $pct }}% Used</span>
      </div>
      <div class="prog-bar mb-2">
        <div class="prog-fill {{ $pct>80?'grad-rose':($pct>50?'grad-amber':'grad-green') }}" style="width:{{ $pct }}%"></div>
      </div>
      <div class="flex justify-between text-[10px] text-slate-500 font-bold">
        <span>Spent: ₹{{ number_format($budgetUsed,0) }}</span>
        <span>Remaining: ₹{{ number_format(max(0,$budgetTotal-$budgetUsed),0) }}</span>
        <span>Total: ₹{{ number_format($budgetTotal,0) }}</span>
      </div>
    </div>

    <!-- Recent Transactions -->
    <div class="card rounded-2xl overflow-hidden au">
      <div class="p-4 flex items-center justify-between border-b border-green-100">
        <h3 class="font-outfit font-black text-slate-900 text-sm flex items-center gap-2">
          <i class="fa-solid fa-clock-rotate-left text-emerald-600"></i> Recent Transactions
        </h3>
        <button onclick="showSection('transactions')" class="text-xs font-bold text-emerald-600 hover:text-emerald-700">View All →</button>
      </div>
      @if($transactions->isEmpty())
      <div class="py-10 text-center text-slate-400 text-sm">No transactions yet.</div>
      @else
      <div class="overflow-x-auto">
        <table class="fin-table">
          <thead><tr><th>Code</th><th>Date</th><th>Type</th><th>Sender → Receiver</th><th>Amount</th><th>Status</th><th class="text-center">Receipt</th></tr></thead>
          <tbody>
            @foreach($transactions->take(8) as $t)
            <tr>
              <td class="font-mono text-amber-700 text-[11px] font-bold">{{ $t->transaction_code }}</td>
              <td class="text-[11px]"><div class="font-bold text-slate-700">{{ $t->created_at->format('d M Y') }}</div><div class="text-slate-400 text-[10px]">{{ $t->created_at->format('h:i A') }}</div></td>
              <td><span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-green-50 border border-green-200 text-emerald-700">{{ str_replace('_',' ',$t->transaction_type) }}</span></td>
              <td class="text-[11px]"><div class="font-semibold text-slate-700 max-w-[150px] truncate">{{ $t->sender_name }}</div><div class="text-slate-400 text-[10px] max-w-[150px] truncate">→ {{ $t->receiver_name }}</div></td>
              <td>
                @if($t->flow_type==='income')<span class="font-outfit font-black text-emerald-600 text-sm">+₹{{ number_format($t->amount,2) }}</span>
                @elseif($t->flow_type==='expense')<span class="font-outfit font-black text-rose-600 text-sm">−₹{{ number_format($t->amount,2) }}</span>
                @else<span class="font-outfit font-black text-sky-600 text-sm">⇄₹{{ number_format($t->amount,2) }}</span>@endif
              </td>
              <td>
                @php $sb=['completed'=>'badge-green','approved'=>'badge-sky','pending'=>'badge-amber','failed'=>'badge-rose']; @endphp
                <span class="badge {{ $sb[$t->status]??'badge-gray' }}">{{ ucfirst($t->status) }}</span>
              </td>
              <td class="text-center">
                <form method="POST" action="{{ route('finance.transactions.email-receipt',$t) }}">
                  @csrf
                  <button type="submit" title="Send Receipt via Email" class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-violet-50 border border-violet-200 text-violet-700 hover:bg-violet-100 transition">
                    <i class="fa-solid fa-envelope"></i> Email
                  </button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @endif
    </div>
  </div>

  <!-- ══════════ SECTION: STAFF PAYROLL ══════════ -->
  <div id="section-staff" class="hidden space-y-4">
    <div class="flex items-center justify-between flex-wrap gap-3">
      <h2 class="font-outfit font-black text-slate-900 text-xl flex items-center gap-3">
        <span class="w-9 h-9 rounded-xl grad-amber flex items-center justify-center text-white shadow-md"><i class="fa-solid fa-users-gear text-sm"></i></span>
        Staff Salary Management
      </h2>
      <span class="badge badge-amber"><i class="fa-solid fa-calculator"></i> ₹1,000/Present Day · {{ $staff->count() }} Staff</span>
    </div>

    @if($staff->isEmpty())
    <div class="card rounded-2xl py-16 text-center text-slate-400">No staff registered yet.</div>
    @else
    <div class="card rounded-2xl overflow-hidden">
      <div class="overflow-x-auto">
        <table class="fin-table">
          <thead><tr><th>Staff Member</th><th>Bank Details</th><th>Present Days</th><th>Rate</th><th>Earned</th><th>Pending Due</th><th>Last Paid</th><th class="text-right">Pay</th></tr></thead>
          <tbody>
            @foreach($staff as $s)
            <tr>
              <td>
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-xl grad-green flex items-center justify-center text-white font-black text-sm flex-shrink-0">{{ strtoupper(substr($s->name,0,1)) }}</div>
                  <div>
                    <a href="{{ route('finance.staff',$s) }}" class="font-bold text-slate-800 hover:text-emerald-700 transition text-xs block">{{ $s->name }}</a>
                    <p class="text-[10px] text-slate-400">{{ $s->email }}</p>
                    @if($s->position)<p class="text-[10px] text-sky-600">{{ $s->position }}</p>@endif
                  </div>
                </div>
              </td>
              <td class="font-mono text-[11px]">
                @if($s->bank_account)
                  <p class="font-bold text-slate-700 text-[11px]">{{ $s->bank_name ?? 'Bank' }}</p>
                  <p class="text-[10px] text-slate-400">A/C: {{ $s->bank_account }}</p>
                @else<span class="text-slate-400 italic text-xs">Not set</span>@endif
              </td>
              <td><span class="font-outfit font-black text-sky-700 text-base">{{ $s->month_hours }}</span><span class="text-slate-400 text-xs ml-1">days</span></td>
              <td class="text-slate-500 text-xs font-bold">₹1,000/day</td>
              <td><span class="font-outfit font-black text-emerald-700 text-sm">₹{{ number_format($s->month_earned) }}</span></td>
              <td>
                @if($s->pending_amount > 0)<span class="badge badge-rose"><i class="fa-solid fa-clock"></i> ₹{{ number_format($s->pending_amount) }}</span>
                @else<span class="badge badge-green"><i class="fa-solid fa-check"></i> Clear</span>@endif
              </td>
              <td class="text-[11px] text-slate-400">{{ $s->last_payment ? $s->last_payment->created_at->format('d M Y') : 'Never' }}</td>
              <td class="text-right">
                <button onclick="openPayStaffModal({{ json_encode(['id'=>$s->id,'name'=>$s->name,'email'=>$s->email,'hours'=>$s->month_hours,'earned'=>$s->month_earned,'pending'=>$s->pending_amount,'bank_account'=>$s->bank_account,'bank_name'=>$s->bank_name]) }})"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold text-white grad-amber shadow-md hover:opacity-90 transition inline-flex items-center gap-1.5">
                  <i class="fa-solid fa-money-bill-wave"></i> Pay
                </button>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
    @endif
  </div>

  <!-- ══════════ SECTION: TRANSACTIONS ══════════ -->
  <div id="section-transactions" class="hidden space-y-4">
    <div class="flex items-center justify-between flex-wrap gap-4">
      <h2 class="font-outfit font-black text-slate-900 text-xl flex items-center gap-3">
        <span class="w-9 h-9 rounded-xl grad-teal flex items-center justify-center text-white shadow-md"><i class="fa-solid fa-receipt text-sm"></i></span>
        Transaction Ledger
      </h2>
      <form method="GET" action="{{ route('finance.dashboard') }}" class="flex items-center gap-2 flex-wrap">
        <div class="relative">
          <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
          <input type="text" name="q" value="{{ request('q') }}" placeholder="Search..." class="fin-inp pl-8 w-44 py-1.5 text-xs">
        </div>
        <select name="status" onchange="this.form.submit()" class="fin-inp px-3 py-1.5 w-32 text-xs">
          <option value="all">All Status</option>
          @foreach(['pending','approved','completed','failed'] as $s)
          <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
          @endforeach
        </select>
        <select name="type" onchange="this.form.submit()" class="fin-inp px-3 py-1.5 w-36 text-xs">
          <option value="all">All Types</option>
          @foreach(['salary'=>'Salary','transfer'=>'Transfer','client_payment'=>'Client Income','deposit'=>'Deposit','expense'=>'Expense','scheduled_payment'=>'Scheduled Payment'] as $k=>$v)
          <option value="{{ $k }}" {{ request('type')===$k?'selected':'' }}>{{ $v }}</option>
          @endforeach
        </select>
        @if(request()->hasAny(['q','status','type']))
        <a href="{{ route('finance.dashboard') }}" class="px-3 py-1.5 text-xs font-bold text-rose-500 bg-rose-50 rounded-xl border border-rose-200 hover:bg-rose-100 transition"><i class="fa-solid fa-xmark"></i></a>
        @endif
      </form>
    </div>
    <!-- Summary -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
      @php $pgInc=$transactions->where('flow_type','income')->sum('amount');$pgExp=$transactions->where('flow_type','expense')->sum('amount');$pgPen=$transactions->where('status','pending')->count();$pgCom=$transactions->where('status','completed')->count(); @endphp
      @foreach([['Page Income','+₹'.number_format($pgInc,0),'card-soft-green','text-emerald-700'],['Page Expenses','−₹'.number_format($pgExp,0),'card-soft-rose','text-rose-700'],['Pending',$pgPen.' txns','card-soft-amber','text-amber-700'],['Completed',$pgCom.' txns','card-soft-sky','text-sky-700']] as [$l,$v,$c,$t])
      <div class="card {{ $c }} rounded-2xl p-3 flex items-center gap-3">
        <div><p class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">{{ $l }}</p><p class="font-outfit font-black {{ $t }} text-sm mt-0.5">{{ $v }}</p></div>
      </div>
      @endforeach
    </div>
    <div class="card rounded-2xl overflow-hidden">
      @if($transactions->isEmpty())
      <div class="py-14 text-center text-slate-400">No transactions found.</div>
      @else
      <div class="overflow-x-auto">
        <table class="fin-table">
          <thead><tr><th>Code</th><th>Date & Time</th><th>Type</th><th>Sender → Receiver</th><th>Amount</th><th>Notes</th><th>Status</th><th class="text-center">Receipt</th><th class="text-right">Update</th></tr></thead>
          <tbody>
            @foreach($transactions as $t)
            <tr>
              <td class="font-mono font-bold text-amber-700 text-[11px]">{{ $t->transaction_code }}@if($t->auto_approved)<span class="text-[9px] text-amber-500 block"><i class="fa-solid fa-bolt"></i> Auto</span>@endif</td>
              <td class="text-[11px]"><div class="font-bold text-slate-700">{{ $t->created_at->format('d M Y') }}</div><div class="text-slate-400 text-[10px]">{{ $t->created_at->format('h:i A') }}</div></td>
              <td><span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-green-50 border border-green-200 text-emerald-700">{{ str_replace('_',' ',$t->transaction_type) }}</span></td>
              <td class="text-[11px]"><div class="font-semibold text-slate-700 max-w-[140px] truncate">{{ $t->sender_name }}</div><div class="text-slate-400 text-[10px] max-w-[140px] truncate">→ {{ $t->receiver_name }}</div></td>
              <td>
                @if($t->flow_type==='income')<span class="font-outfit font-black text-emerald-700">+₹{{ number_format($t->amount,2) }}</span>
                @elseif($t->flow_type==='expense')<span class="font-outfit font-black text-rose-700">−₹{{ number_format($t->amount,2) }}</span>
                @else<span class="font-outfit font-black text-sky-700">⇄₹{{ number_format($t->amount,2) }}</span>@endif
              </td>
              <td class="text-[10px] text-slate-400 max-w-[120px]">
                <p class="truncate">{{ $t->notes ? \Illuminate\Support\Str::limit($t->notes,25) : '—' }}</p>
                <button onclick="openMarkModal({{ $t->id }},'{{ route('finance.transactions.mark',$t) }}')" class="mt-0.5 text-[9px] text-amber-600 hover:text-amber-700 flex items-center gap-0.5"><i class="fa-solid fa-stamp"></i> Stamp</button>
              </td>
              <td><span class="badge {{ ['completed'=>'badge-green','approved'=>'badge-sky','pending'=>'badge-amber','failed'=>'badge-rose'][$t->status]??'badge-gray' }}">{{ ucfirst($t->status) }}</span></td>
              <td class="text-center">
                <form method="POST" action="{{ route('finance.transactions.email-receipt',$t) }}">
                  @csrf
                  <button type="submit" title="Send Receipt via Email" class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-violet-50 border border-violet-200 text-violet-700 hover:bg-violet-100 transition">
                    <i class="fa-solid fa-envelope"></i> Email
                  </button>
                </form>
              </td>
              <td class="text-right">
                <form method="POST" action="{{ route('finance.transactions.status',$t) }}" class="inline">
                  @csrf
                  <select name="status" onchange="this.form.submit()" class="px-2 py-1 text-[10px] bg-green-50 border border-green-200 rounded-lg text-emerald-700 focus:outline-none focus:border-emerald-500">
                    @foreach(['pending','approved','completed','failed'] as $st)
                    <option value="{{ $st }}" {{ $t->status===$st?'selected':'' }}>{{ ucfirst($st) }}</option>
                    @endforeach
                  </select>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="p-4 border-t border-green-100">{{ $transactions->links() }}</div>
      @endif
    </div>
  </div>

  <!-- ══════════ SECTION: ACCOUNTS ══════════ -->
  <div id="section-accounts" class="hidden space-y-4">
    <div class="flex items-center justify-between">
      <h2 class="font-outfit font-black text-slate-900 text-xl flex items-center gap-3">
        <span class="w-9 h-9 rounded-xl grad-green flex items-center justify-center text-white shadow-md"><i class="fa-solid fa-building-columns text-sm"></i></span>
        Department Accounts
      </h2>
      <button onclick="fModal('transferModal')" class="flex items-center gap-2 px-4 py-2 rounded-xl grad-sky text-white text-xs font-bold shadow-md hover:opacity-90 transition">
        <i class="fa-solid fa-paper-plane"></i> Transfer Funds
      </button>
    </div>
    @php $acColors=['bank'=>'green','department'=>'sky','client'=>'violet','staff'=>'amber']; @endphp
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      @foreach($accounts as $acc)
      @php $c=$acColors[$acc->type]??'slate'; @endphp
      <div class="card card-soft-{{ $c==='green'?'green':($c==='sky'?'sky':($c==='violet'?'violet':'amber')) }} rounded-2xl p-5">
        <div class="flex items-center justify-between mb-3">
          <div class="w-10 h-10 rounded-xl bg-{{ $c==='green'?'emerald':($c==='sky'?'sky':($c==='violet'?'violet':'amber')) }}-100 flex items-center justify-center text-{{ $c==='green'?'emerald':($c==='sky'?'sky':($c==='violet'?'violet':'amber')) }}-700">
            <i class="fa-solid {{ $acc->type==='bank'?'fa-building-columns':($acc->type==='staff'?'fa-user-tie':($acc->type==='client'?'fa-handshake':'fa-briefcase')) }}"></i>
          </div>
          <span class="badge badge-gray text-[9px]">{{ ucfirst($acc->type) }}</span>
        </div>
        <p class="text-[10px] font-black text-slate-700 uppercase tracking-wide">{{ $acc->name }}</p>
        <p class="font-outfit font-black text-2xl {{ $acc->balance>0?'text-emerald-700':'text-slate-400' }} mt-1">₹{{ number_format($acc->balance,0) }}</p>
        <p class="text-[10px] text-slate-400 font-mono mt-1">{{ $acc->account_number }}</p>
      </div>
      @endforeach
    </div>
  </div>

  <!-- ══════════ SECTION: SCHEDULED PAYMENTS (AUTOMATIC) ══════════ -->
  <div id="section-scheduled" class="hidden space-y-4">
    <div class="flex items-center justify-between flex-wrap gap-3">
      <h2 class="font-outfit font-black text-slate-900 text-xl flex items-center gap-3">
        <span class="w-9 h-9 rounded-xl grad-violet flex items-center justify-center text-white shadow-md"><i class="fa-solid fa-calendar-clock text-sm"></i></span>
        Automatic Scheduled Payments
      </h2>
      <div class="flex items-center gap-2 flex-wrap">
        <span class="badge badge-violet"><i class="fa-solid fa-clock"></i> Runs automatically at date + IST time</span>
        <form method="POST" action="{{ route('finance.scheduled-payments.run') }}">
          @csrf
          <button type="submit" class="px-4 py-2 rounded-xl grad-violet text-white text-xs font-bold shadow-md hover:opacity-90 transition">
            <i class="fa-solid fa-bolt"></i> Check & Run Now
          </button>
        </form>
      </div>
    </div>

    @if(!\App\Http\Controllers\FinanceController::scheduledPaymentsEnabled())
    <div class="card rounded-2xl p-6 text-center">
      <p class="text-slate-700 text-sm font-bold mb-2"><i class="fa-solid fa-triangle-exclamation text-amber-500 mr-2"></i>The <code class="text-emerald-700">scheduled_payments</code> table does not exist yet.</p>
      <p class="text-slate-500 text-xs">Run <code class="bg-green-50 border border-green-200 rounded px-1.5 py-0.5">php artisan migrate</code> once, then reload this page to enable automatic payments.</p>
    </div>
    @else
    <div class="grid lg:grid-cols-5 gap-4">

      <!-- Schedule Form -->
      <div class="card rounded-2xl p-5 lg:col-span-2">
        <h3 class="font-outfit font-black text-slate-900 text-sm flex items-center gap-2 mb-4 pb-3 border-b border-green-100">
          <i class="fa-solid fa-plus-circle text-violet-500"></i> Schedule Automatic Payment
        </h3>
        <form method="POST" action="{{ route('finance.schedule-payment') }}" class="space-y-3">
          @csrf
          <div>
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Payment Name *</label>
            <input type="text" name="name" required maxlength="150" placeholder="e.g. Office Rent" class="fin-inp">
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Amount (INR) *</label>
              <div class="relative"><span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-violet-600 font-bold">₹</span><input type="number" name="amount" step="0.01" min="1" required placeholder="15000" class="fin-inp pl-8"></div>
            </div>
            <div>
              <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Category</label>
              <select name="category" class="fin-inp text-xs">
                @foreach(\App\Models\ScheduledPayment::$categories as $k=>$v)
                <option value="{{ $k }}">{{ $v }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Day of Month (1-28) *</label>
              <input type="number" name="day_of_month" min="1" max="28" required placeholder="5" class="fin-inp">
            </div>
            <div>
              <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Time (IST) *</label>
              <input type="time" name="payment_time" required value="10:00" class="fin-inp">
            </div>
          </div>
          <div>
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Recipient *</label>
            <input type="text" name="recipient" required maxlength="150" placeholder="e.g. Landlord / Vendor / Staff" class="fin-inp">
          </div>
          <div>
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Description</label>
            <input type="text" name="description" maxlength="255" placeholder="e.g. Monthly office space rent" class="fin-inp">
          </div>
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="recurring" value="1" checked class="w-4 h-4 accent-violet-600">
            <span class="text-xs text-slate-600 font-semibold">Recurring (runs every month)</span>
          </label>
          <button type="submit" class="w-full py-3 rounded-2xl font-bold text-white grad-violet shadow-lg hover:opacity-90 transition text-sm">
            <i class="fa-solid fa-calendar-plus"></i> Schedule Payment
          </button>
        </form>
      </div>

      <!-- Scheduled List -->
      <div class="card rounded-2xl overflow-hidden lg:col-span-3">
        <div class="p-4 border-b border-green-100 flex items-center justify-between">
          <h3 class="font-outfit font-black text-slate-900 text-sm flex items-center gap-2">
            <i class="fa-solid fa-list-check text-violet-600"></i> All Scheduled Payments
          </h3>
          <span class="badge badge-violet">{{ $scheduledPayments->count() }} total</span>
        </div>
        @if($scheduledPayments->isEmpty())
        <div class="py-14 text-center text-slate-400 text-sm">
          <i class="fa-solid fa-calendar-clock text-violet-300 text-3xl mb-2 block"></i>
          No automatic payments scheduled yet.
        </div>
        @else
        <div class="overflow-x-auto">
          <table class="fin-table">
            <thead><tr><th>Name</th><th>Amount</th><th>Schedule (IST)</th><th>Next Run</th><th>Category</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
            <tbody>
              @foreach($scheduledPayments as $sp)
              <tr>
                <td>
                  <p class="font-bold text-slate-800 text-xs">{{ $sp->name }}</p>
                  <p class="text-[10px] text-slate-400">{{ $sp->recipient }}{{ $sp->description ? ' · '.$sp->description : '' }}</p>
                </td>
                <td><span class="font-outfit font-black text-rose-700 text-sm">₹{{ number_format((float)$sp->amount,2) }}</span></td>
                <td class="text-[10px] text-slate-500">{{ $sp->scheduleLabel() }}</td>
                <td class="text-[10px] text-slate-600 font-bold">{{ $sp->is_active ? $sp->nextRunLabel() : '—' }}</td>
                <td><span class="badge badge-gray text-[9px]">{{ ucfirst($sp->category) }}</span></td>
                <td>
                  @if($sp->is_active)<span class="badge badge-green"><i class="fa-solid fa-check"></i> Active</span>
                  @else<span class="badge badge-gray">Paused</span>@endif
                </td>
                <td class="text-right whitespace-nowrap">
                  <form method="POST" action="{{ route('finance.scheduled-payments.toggle',$sp) }}" class="inline">
                    @csrf
                    <button class="px-2.5 py-1 rounded-lg text-[10px] font-bold {{ $sp->is_active ? 'bg-amber-50 border border-amber-200 text-amber-700' : 'bg-green-50 border border-green-200 text-emerald-700' }} hover:opacity-80 transition mr-1">
                      <i class="fa-solid {{ $sp->is_active ? 'fa-pause' : 'fa-play' }}"></i> {{ $sp->is_active ? 'Pause' : 'Resume' }}
                    </button>
                  </form>
                  <form method="POST" action="{{ route('finance.scheduled-payments.delete',$sp) }}" class="inline" onsubmit="return confirm('Delete scheduled payment {{ $sp->name }}?')">
                    @csrf
                    @method('DELETE')
                    <button class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100 transition">
                      <i class="fa-solid fa-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        @endif
      </div>
    </div>
    @endif
  </div>

</div><!-- end main-content -->

<!-- ══ MODALS ══ -->

<!-- TRANSFER -->
<div id="transferModal" class="fin-modal">
  <div class="fin-modal-box">
    <button onclick="fClose('transferModal')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark text-lg"></i></button>
    <div class="flex items-center gap-3 border-b border-green-100 pb-4 mb-5">
      <div class="w-10 h-10 rounded-xl grad-sky flex items-center justify-center text-white"><i class="fa-solid fa-right-left"></i></div>
      <div><h3 class="font-outfit font-black text-slate-900 text-lg">Money Transfer</h3><p class="text-slate-500 text-xs">Move funds between accounts — PIN required</p></div>
    </div>
    <form id="transferForm" class="space-y-4" onsubmit="requirePinThen(event,this)">
      @csrf
      <input type="hidden" name="_action_url" value="{{ route('finance.transfer') }}">
      <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">From Account</label><select name="from_account_id" required class="fin-inp text-xs">@foreach($accounts as $a)<option value="{{ $a->id }}">{{ $a->name }} (₹{{ number_format($a->balance,0) }})</option>@endforeach</select></div>
        <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">To Account</label><select name="to_account_id" required class="fin-inp text-xs">@foreach($accounts as $a)<option value="{{ $a->id }}" {{ $loop->index===1?'selected':'' }}>{{ $a->name }}</option>@endforeach</select></div>
      </div>
      <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Amount (₹)</label><div class="relative"><span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-600 font-bold">₹</span><input type="number" name="amount" step="0.01" min="1" required placeholder="5000" class="fin-inp pl-8"></div></div>
      <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Status</label><select name="status" class="fin-inp text-xs"><option value="completed">Completed (Instant)</option><option value="approved">Approved</option><option value="pending">Pending</option></select></div>
        <div class="flex items-end pb-1"><label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="auto_approve" value="1" checked class="w-4 h-4 accent-emerald-600"><span class="text-xs text-slate-600 font-semibold">Auto-Approve</span></label></div>
      </div>
      <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Notes</label><textarea name="notes" rows="2" placeholder="Purpose..." class="fin-inp"></textarea></div>
      <button type="submit" class="w-full py-3 rounded-2xl font-bold text-white grad-sky shadow-lg hover:opacity-90 transition text-sm"><i class="fa-solid fa-paper-plane"></i> Execute Transfer</button>
    </form>
  </div>
</div>

<!-- INCOME -->
<div id="clientPaymentModal" class="fin-modal">
  <div class="fin-modal-box">
    <button onclick="fClose('clientPaymentModal')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark text-lg"></i></button>
    <div class="flex items-center gap-3 border-b border-green-100 pb-4 mb-5">
      <div class="w-10 h-10 rounded-xl grad-green flex items-center justify-center text-white"><i class="fa-solid fa-plus-circle"></i></div>
      <div><h3 class="font-outfit font-black text-slate-900 text-lg">Record Income</h3><p class="text-slate-500 text-xs">Client fee or revenue — PIN required</p></div>
    </div>
    <form id="clientForm" class="space-y-4" onsubmit="requirePinThen(event,this)">
      @csrf
      <input type="hidden" name="_action_url" value="{{ route('finance.client-payment') }}">
      <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Client Name *</label><input type="text" name="client_name" required placeholder="John Doe" class="fin-inp"></div>
        <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Client Email</label><input type="email" name="client_email" placeholder="john@example.com" class="fin-inp"></div>
      </div>
      <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Amount (₹)</label><div class="relative"><span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-emerald-600 font-bold">+₹</span><input type="number" name="amount" step="0.01" min="1" required placeholder="15000" class="fin-inp pl-12"></div></div>
      <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Status</label><select name="status" class="fin-inp text-xs"><option value="completed">Completed</option><option value="approved">Approved</option><option value="pending">Pending</option></select></div>
        <div class="flex items-end pb-1"><label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="auto_approve" value="1" checked class="w-4 h-4 accent-emerald-600"><span class="text-xs text-slate-600 font-semibold">Auto-Approve</span></label></div>
      </div>
      <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Notes</label><input type="text" name="notes" placeholder="e.g. Full Stack Course Fee" class="fin-inp"></div>
      <button type="submit" class="w-full py-3 rounded-2xl font-bold text-white grad-green shadow-lg hover:opacity-90 transition text-sm"><i class="fa-solid fa-circle-check"></i> Record Income</button>
    </form>
  </div>
</div>

<!-- EXPENSE -->
<div id="expenseModal" class="fin-modal">
  <div class="fin-modal-box">
    <button onclick="fClose('expenseModal')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark text-lg"></i></button>
    <div class="flex items-center gap-3 border-b border-green-100 pb-4 mb-5">
      <div class="w-10 h-10 rounded-xl grad-rose flex items-center justify-center text-white"><i class="fa-solid fa-minus-circle"></i></div>
      <div><h3 class="font-outfit font-black text-slate-900 text-lg">Record Expense</h3><p class="text-slate-500 text-xs">Deduct from Main Bank — PIN required</p></div>
    </div>
    <form id="expenseForm" class="space-y-4" onsubmit="requirePinThen(event,this)">
      @csrf
      <input type="hidden" name="_action_url" value="{{ route('finance.expense') }}">
      <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Expense Title *</label><input type="text" name="description" required placeholder="e.g. Office Supplies" class="fin-inp"></div>
      <div>
        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Category</label>
        <select name="category" class="fin-inp text-xs">
          @foreach(['general'=>'General','operations'=>'Operations','infrastructure'=>'Infrastructure','marketing'=>'Marketing','hr'=>'HR & Admin','it'=>'IT & Tech'] as $k=>$v)
          <option value="{{ $k }}">{{ $v }}</option>
          @endforeach
        </select>
      </div>
      <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Amount (₹)</label><div class="relative"><span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-rose-600 font-bold">−₹</span><input type="number" name="amount" step="0.01" min="1" required placeholder="5000" class="fin-inp pl-10"></div></div>
      <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Notes</label><textarea name="notes" rows="2" placeholder="Description..." class="fin-inp"></textarea></div>
      <button type="submit" class="w-full py-3 rounded-2xl font-bold text-white grad-rose shadow-lg hover:opacity-90 transition text-sm"><i class="fa-solid fa-circle-minus"></i> Record Expense</button>
    </form>
  </div>
</div>

<!-- PAY STAFF -->
<div id="payStaffModal" class="fin-modal">
  <div class="fin-modal-box">
    <button onclick="fClose('payStaffModal')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark text-lg"></i></button>
    <div class="flex items-center gap-3 border-b border-green-100 pb-4 mb-5">
      <div class="w-10 h-10 rounded-xl grad-amber flex items-center justify-center text-white"><i class="fa-solid fa-money-bill-wave"></i></div>
      <div><h3 class="font-outfit font-black text-slate-900 text-lg" id="staffModalTitle">Pay Staff Salary</h3><p class="text-slate-500 text-xs">₹1,000/Day · Deducted from Main Bank · PIN required</p></div>
    </div>
    <form id="payStaffForm" class="space-y-4" onsubmit="requirePinThen(event,this)">
      @csrf
      <input type="hidden" name="_action_url" id="payStaffActionUrl" value="">
      <div class="p-3.5 rounded-xl bg-green-50 border border-green-200 space-y-1 text-xs">
        <p class="text-slate-600">Staff: <strong id="staffModalName" class="text-slate-900"></strong></p>
        <p class="text-slate-600">Present Days: <strong id="staffModalHours" class="text-sky-700"></strong></p>
        <p class="text-slate-600">Month Earned: <strong id="staffModalEarned" class="text-emerald-700"></strong></p>
      </div>
      <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Period Label</label><input type="text" name="period_label" required value="{{ now()->format('F Y') }} Salary" class="fin-inp"></div>
      <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Days Worked</label><input type="number" step="1" min="0" name="hours_worked" id="staffModalHoursInput" required oninput="calcSalary()" class="fin-inp font-bold"></div>
        <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Amount (₹)</label><div class="relative"><span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-rose-600 font-bold">−₹</span><input type="number" step="0.01" min="1" name="amount" id="staffModalAmountInput" required class="fin-inp pl-9 font-bold"></div></div>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Bank Account #</label><input type="text" name="bank_account" id="staffModalBankAcc" placeholder="Account No." class="fin-inp font-mono text-xs"></div>
        <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Bank Name</label><input type="text" name="bank_name" id="staffModalBankName" placeholder="HDFC Bank" class="fin-inp text-xs"></div>
      </div>
      <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Status</label><select name="status" class="fin-inp text-xs"><option value="completed">Completed</option><option value="approved">Approved</option><option value="pending">Pending</option></select></div>
      <div class="flex items-center gap-2"><input type="checkbox" name="auto_approve" value="1" checked class="w-4 h-4 accent-amber-500"><label class="text-xs text-slate-600 font-semibold">Auto-Approve & Send Salary Email</label></div>
      <div><label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Notes</label><input type="text" name="notes" placeholder="Monthly salary payout" class="fin-inp text-xs"></div>
      <button type="submit" class="w-full py-3 rounded-2xl font-bold text-white grad-amber shadow-lg hover:opacity-90 transition text-sm"><i class="fa-solid fa-paper-plane"></i> Process Salary Payment</button>
    </form>
  </div>
</div>

<!-- MARK STAMP -->
<div id="markModal" class="fin-modal">
  <div class="fin-modal-box" style="max-width:420px;">
    <button onclick="fClose('markModal')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark text-lg"></i></button>
    <div class="flex items-center gap-3 mb-5">
      <div class="w-10 h-10 rounded-xl grad-amber flex items-center justify-center text-white"><i class="fa-solid fa-stamp"></i></div>
      <div><h3 class="font-outfit font-black text-slate-900">Stamp Transaction</h3><p class="text-slate-500 text-xs">Add a note to this transaction</p></div>
    </div>
    <form id="markForm" method="POST" action="" class="space-y-4">
      @csrf
      <input type="text" name="mark_note" required maxlength="200" placeholder="e.g. Verified by Finance Head" class="fin-inp">
      <button type="submit" class="w-full py-3 rounded-2xl font-bold text-white grad-amber shadow-lg hover:opacity-90 transition text-sm"><i class="fa-solid fa-stamp"></i> Apply Stamp</button>
    </form>
  </div>
</div>

<!-- EXPORT -->
<div id="exportModal" class="fin-modal">
  <div class="fin-modal-box" style="max-width:460px;">
    <button onclick="fClose('exportModal')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark text-lg"></i></button>
    <div class="flex items-center gap-3 mb-4">
      <div class="w-12 h-12 rounded-2xl grad-violet flex items-center justify-center text-white text-xl shadow-lg"><i class="fa-solid fa-vault"></i></div>
      <div><h3 class="font-outfit font-black text-slate-900 text-lg">Export Finance Report</h3><span class="badge badge-violet text-[10px]">Authorized Recipient Only</span></div>
    </div>
    <div class="p-4 rounded-xl bg-green-50 border border-green-200 mb-5 space-y-1.5 text-[11px] text-slate-600">
      <p><i class="fa-solid fa-envelope text-violet-500 mr-2"></i><strong>To:</strong> akpatel2029@gmail.com</p>
      <p><i class="fa-solid fa-file-pdf text-rose-500 mr-2"></i><strong>Format:</strong> PDF — All accounts, transactions & payroll</p>
    </div>
    <button onclick="sendExportSheet()" id="exportBtn" class="w-full py-3 rounded-2xl font-bold text-white grad-violet shadow-lg hover:opacity-90 transition text-sm flex items-center justify-center gap-2">
      <i class="fa-solid fa-paper-plane"></i> Export & Send Report
    </button>
    <p id="exportResult" class="text-center text-xs mt-3 hidden"></p>
  </div>
</div>

<!-- ACTION PIN -->
<div id="actionPinModal" class="fin-modal">
  <div class="fin-modal-box" style="max-width:400px;text-align:center;">
    <button onclick="fClose('actionPinModal')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark text-lg"></i></button>
    <div class="w-16 h-16 rounded-2xl grad-green flex items-center justify-center text-white text-2xl mx-auto shadow-lg mb-4"><i class="fa-solid fa-shield-halved"></i></div>
    <h3 class="font-outfit font-black text-slate-900 text-xl mb-1">Confirm with PIN</h3>
    <p class="text-slate-500 text-xs mb-5">Enter your security PIN to authorize this action</p>
    <div class="space-y-4">
      <input type="password" id="actionPinInput" maxlength="6" placeholder="Enter PIN" class="fin-inp text-center text-2xl tracking-[.5em] font-mono text-emerald-700">
      <p id="actionPinError" class="text-rose-500 text-xs hidden"></p>
      <button onclick="submitActionPin()" class="w-full py-3 rounded-2xl font-bold text-white grad-green shadow-lg hover:opacity-90 transition text-sm"><i class="fa-solid fa-lock-open"></i> Authorize</button>
    </div>
  </div>
</div>

<script>
function showSection(name){
  ['dashboard','staff','transactions','accounts','scheduled'].forEach(s=>{
    document.getElementById('section-'+s)?.classList.add('hidden');
    document.getElementById('nav-'+s)?.classList.remove('active');
  });
  document.getElementById('section-'+name)?.classList.remove('hidden');
  document.getElementById('nav-'+name)?.classList.add('active');
}
/* ── Real-time IST clock (Asia/Kolkata) ── */
function tickIstClock(){
  const el=document.getElementById('istClock');
  if(!el)return;
  el.textContent=new Date().toLocaleTimeString('en-IN',{timeZone:'Asia/Kolkata',hour12:true,hour:'2-digit',minute:'2-digit',second:'2-digit'});
}
tickIstClock();
setInterval(tickIstClock,1000);
/* ── Auto-run scheduled payments heartbeat (every 60s, server checks IST date + time) ── */
async function heartbeatScheduledPayments(){
  try{
    const token=document.querySelector('meta[name="csrf-token"]')?.content||'';
    await fetch("{{ route('finance.scheduled-payments.run') }}",{method:'POST',headers:{'X-CSRF-TOKEN':token,'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}});
  }catch(e){}
}
setInterval(heartbeatScheduledPayments,60000);
@if(request()->hasAny(['q','status','type']))
document.addEventListener('DOMContentLoaded',()=>showSection('transactions'));
@endif
function fModal(id){document.getElementById(id)?.classList.add('open');}
function fClose(id){document.getElementById(id)?.classList.remove('open');}
document.querySelectorAll('.fin-modal').forEach(m=>m.addEventListener('click',e=>{if(e.target===m)m.classList.remove('open');}));
document.addEventListener('keydown',e=>{if(e.key==='Escape')document.querySelectorAll('.fin-modal.open').forEach(m=>m.classList.remove('open'));});
function openPayStaffModal(s){
  document.getElementById('staffModalTitle').innerText='Pay: '+s.name;
  document.getElementById('staffModalName').innerText=s.name+' ('+s.email+')';
  document.getElementById('staffModalHours').innerText=s.hours+' days';
  document.getElementById('staffModalEarned').innerText='₹'+(s.earned||0).toLocaleString();
  document.getElementById('staffModalHoursInput').value=s.hours;
  document.getElementById('staffModalAmountInput').value=s.pending>0?s.pending:s.earned;
  document.getElementById('staffModalBankAcc').value=s.bank_account||'';
  document.getElementById('staffModalBankName').value=s.bank_name||'';
  document.getElementById('payStaffActionUrl').value='/finance/staff/'+s.id+'/pay';
  fModal('payStaffModal');
}
function calcSalary(){
  const days=parseFloat(document.getElementById('staffModalHoursInput').value)||0;
  document.getElementById('staffModalAmountInput').value=Math.round(days*1000);
}
function openMarkModal(id,url){document.getElementById('markForm').action=url;fModal('markModal');}
let _pendingFormEl=null;
function requirePinThen(event,formEl){event.preventDefault();_pendingFormEl=formEl;document.getElementById('actionPinInput').value='';document.getElementById('actionPinError').classList.add('hidden');fModal('actionPinModal');}
async function submitActionPin(){
  const pin=document.getElementById('actionPinInput').value.trim();
  const errEl=document.getElementById('actionPinError');
  errEl.classList.add('hidden');
  if(!pin){errEl.textContent='Please enter your PIN.';errEl.classList.remove('hidden');return;}
  try{
    const res=await fetch("{{ route('finance.verify-action-pin') }}",{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content||'','Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify({pin})});
    const data=await res.json();
    if(data.success){fClose('actionPinModal');if(_pendingFormEl){const h=_pendingFormEl.querySelector('[name="_action_url"]');if(h)_pendingFormEl.action=h.value;_pendingFormEl.submit();}}
    else{errEl.textContent=data.message||'Incorrect PIN.';errEl.classList.remove('hidden');document.getElementById('actionPinInput').value='';}
  }catch(err){errEl.textContent='Server error.';errEl.classList.remove('hidden');}
}
document.getElementById('actionPinInput')?.addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();submitActionPin();}});
async function sendExportSheet(){
  const btn=document.getElementById('exportBtn');const res=document.getElementById('exportResult');
  btn.disabled=true;btn.innerHTML='<i class="fa-solid fa-spinner animate-spin"></i> Exporting...';res.classList.add('hidden');
  try{const r=await fetch("{{ route('finance.export-sheet') }}",{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content||'','Accept':'application/json','Content-Type':'application/json'}});const d=await r.json();res.textContent=d.message;res.className='text-center text-xs mt-3 '+(d.ok?'text-emerald-600':'text-rose-600');res.classList.remove('hidden');}
  catch(err){res.textContent='❌ Export failed.';res.className='text-center text-xs mt-3 text-rose-600';res.classList.remove('hidden');}
  finally{btn.disabled=false;btn.innerHTML='<i class="fa-solid fa-paper-plane"></i> Export & Send Report';}
}
</script>
@include('partials.global-loader')
</body>
</html>
