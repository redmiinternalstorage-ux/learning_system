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
:root{--bg:#050b18;--surface:rgba(255,255,255,0.04);--border:rgba(255,255,255,0.08);}
body{font-family:'Plus Jakarta Sans',sans-serif;background:#050b18;color:#e2e8f0;min-height:100vh;}
.font-outfit{font-family:'Outfit',sans-serif;}
/* Layout */
.sidebar{width:220px;background:rgba(255,255,255,0.03);border-right:1px solid rgba(255,255,255,0.07);position:fixed;top:0;left:0;height:100vh;display:flex;flex-direction:column;z-index:40;}
.main-content{margin-left:220px;min-height:100vh;padding:1.5rem;}
/* Glass */
.glass{background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:1.25rem;backdrop-filter:blur(12px);}
.glass-sm{background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.09);border-radius:.875rem;}
/* Gradients */
.grad-emerald{background:linear-gradient(135deg,#059669,#0d9488);}
.grad-amber{background:linear-gradient(135deg,#d97706,#b45309);}
.grad-rose{background:linear-gradient(135deg,#e11d48,#be123c);}
.grad-sky{background:linear-gradient(135deg,#0284c7,#0369a1);}
.grad-violet{background:linear-gradient(135deg,#7c3aed,#6d28d9);}
.grad-teal{background:linear-gradient(135deg,#0d9488,#0f766e);}
.grad-indigo{background:linear-gradient(135deg,#4f46e5,#4338ca);}
/* Cards */
.card-emerald{background:linear-gradient(135deg,rgba(5,150,105,.15),rgba(13,148,136,.06));border:1px solid rgba(5,150,105,.3);}
.card-rose{background:linear-gradient(135deg,rgba(225,29,72,.15),rgba(190,18,60,.06));border:1px solid rgba(225,29,72,.3);}
.card-amber{background:linear-gradient(135deg,rgba(217,119,6,.15),rgba(180,83,9,.06));border:1px solid rgba(217,119,6,.3);}
.card-sky{background:linear-gradient(135deg,rgba(2,132,199,.15),rgba(3,105,161,.06));border:1px solid rgba(2,132,199,.3);}
.card-violet{background:linear-gradient(135deg,rgba(124,58,237,.15),rgba(109,40,217,.06));border:1px solid rgba(124,58,237,.3);}
.card-teal{background:linear-gradient(135deg,rgba(13,148,136,.15),rgba(15,118,110,.06));border:1px solid rgba(13,148,136,.3);}
/* Badge */
.badge{display:inline-flex;align-items:center;gap:.25rem;padding:.2rem .65rem;border-radius:9999px;font-size:.65rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;}
.badge-green{background:rgba(5,150,105,.2);color:#34d399;border:1px solid rgba(5,150,105,.4);}
.badge-amber{background:rgba(217,119,6,.2);color:#fbbf24;border:1px solid rgba(217,119,6,.4);}
.badge-rose{background:rgba(225,29,72,.2);color:#fb7185;border:1px solid rgba(225,29,72,.4);}
.badge-sky{background:rgba(2,132,199,.2);color:#38bdf8;border:1px solid rgba(2,132,199,.4);}
.badge-violet{background:rgba(124,58,237,.2);color:#a78bfa;border:1px solid rgba(124,58,237,.4);}
.badge-gray{background:rgba(100,116,139,.2);color:#94a3b8;border:1px solid rgba(100,116,139,.4);}
/* Nav */
.nav-link{display:flex;align-items:center;gap:.625rem;padding:.55rem .875rem;border-radius:.75rem;font-size:.72rem;font-weight:700;color:rgba(148,163,184,.8);transition:all .2s;text-decoration:none;cursor:pointer;border:none;background:transparent;width:100%;text-align:left;}
.nav-link:hover{color:#e2e8f0;background:rgba(255,255,255,.06);}
.nav-link.active{color:#34d399;background:linear-gradient(90deg,rgba(5,150,105,.22),rgba(5,150,105,.04));border-left:3px solid #059669;padding-left:calc(.875rem - 3px);}
/* Table */
.fin-table th{padding:.75rem 1rem;font-size:.65rem;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:#6ee7b7;background:rgba(5,150,105,.08);border-bottom:1px solid rgba(5,150,105,.2);}
.fin-table td{padding:.875rem 1rem;font-size:.75rem;border-bottom:1px solid rgba(255,255,255,.04);color:#cbd5e1;}
.fin-table tr:hover td{background:rgba(255,255,255,.02);}
.fin-table tr:last-child td{border-bottom:none;}
/* Input */
.fin-inp{width:100%;padding:.65rem 1rem;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.12);border-radius:.875rem;color:#e2e8f0;font-size:.78rem;font-family:'Plus Jakarta Sans',sans-serif;transition:border .2s;}
.fin-inp:focus{outline:none;border-color:#059669;box-shadow:0 0 0 3px rgba(5,150,105,.15);}
.fin-inp::placeholder{color:#475569;}
.fin-inp option{background:#1e293b;color:#e2e8f0;}
/* Modal */
.fin-modal{position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.85);backdrop-filter:blur(12px);display:none;align-items:center;justify-content:center;padding:1rem;}
.fin-modal.open{display:flex;}
.fin-modal-box{background:#0f1f2e;border:1px solid rgba(255,255,255,.12);border-radius:1.5rem;max-width:520px;width:100%;padding:2rem;position:relative;box-shadow:0 40px 80px rgba(0,0,0,.6);max-height:92vh;overflow-y:auto;}
/* Progress bar */
.prog-bar{height:6px;border-radius:9999px;background:rgba(255,255,255,.08);overflow:hidden;}
.prog-fill{height:100%;border-radius:9999px;transition:width .6s ease;}
/* Scrollbar */
::-webkit-scrollbar{width:4px;height:4px;}
::-webkit-scrollbar-track{background:transparent;}
::-webkit-scrollbar-thumb{background:rgba(5,150,105,.4);border-radius:9999px;}
/* Orbs */
.orb{position:fixed;border-radius:9999px;filter:blur(80px);pointer-events:none;opacity:.25;z-index:0;}
/* Pulse */
@keyframes pulse{0%,100%{opacity:1;}50%{opacity:.4;}}
.pulse-dot{animation:pulse 2s infinite;}
@keyframes fadeUp{from{opacity:0;transform:translateY(10px);}to{opacity:1;transform:translateY(0);}}
.au{animation:fadeUp .35s ease forwards;}
/* Mobile */
@media(max-width:1024px){.sidebar{transform:translateX(-100%);transition:transform .3s;}.sidebar.open{transform:translateX(0);}.main-content{margin-left:0;}}
</style>
</head>
<body>
<!-- Background orbs -->
<div class="orb w-96 h-96 bg-emerald-500" style="top:-5rem;left:5rem;"></div>
<div class="orb w-64 h-64 bg-teal-600" style="bottom:5rem;right:5rem;"></div>
<div class="orb w-48 h-48 bg-violet-600" style="top:40%;right:30%;"></div>

<!-- ══ SIDEBAR ══ -->
<aside class="sidebar" id="fin-sidebar">
  <div class="px-4 py-5 border-b border-white/[.07]">
    <div class="flex items-center gap-2.5">
      <div class="w-9 h-9 rounded-xl grad-emerald flex items-center justify-center text-white shadow-lg shadow-emerald-500/30 flex-shrink-0">
        <i class="fa-solid fa-vault text-sm"></i>
      </div>
      <div>
        <p class="font-outfit font-black text-white text-sm leading-tight">Finance Vault</p>
        <p class="text-emerald-400 text-[9px] font-bold uppercase tracking-widest mt-0.5">Learning Curve</p>
      </div>
    </div>
  </div>

  <!-- User pill -->
  <div class="mx-3 mt-3 p-2.5 glass-sm flex items-center gap-2">
    <div class="w-7 h-7 rounded-lg grad-emerald flex items-center justify-center text-white font-black text-xs flex-shrink-0">
      {{ strtoupper(substr(Auth::user()->name,0,1)) }}
    </div>
    <div class="min-w-0">
      <p class="text-white font-bold text-xs truncate">{{ Auth::user()->name }}</p>
      <p class="text-slate-400 text-[9px]">{{ ucfirst(Auth::user()->role) }}</p>
    </div>
    <div class="ml-auto w-1.5 h-1.5 rounded-full bg-emerald-400 pulse-dot flex-shrink-0"></div>
  </div>

  <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
    <p class="text-[9px] font-black text-slate-500 uppercase tracking-widest px-2 mb-2">Main</p>
    <button onclick="showSection('dashboard')" class="nav-link active" id="nav-dashboard">
      <i class="fa-solid fa-gauge-high w-4 text-center"></i> Dashboard
    </button>
    <button onclick="showSection('staff')" class="nav-link" id="nav-staff">
      <i class="fa-solid fa-users-gear w-4 text-center"></i> Staff Payroll
    </button>
    <button onclick="showSection('transactions')" class="nav-link" id="nav-transactions">
      <i class="fa-solid fa-receipt w-4 text-center"></i> Transactions
    </button>
    <button onclick="showSection('accounts')" class="nav-link" id="nav-accounts">
      <i class="fa-solid fa-building-columns w-4 text-center"></i> Accounts
    </button>

    <p class="text-[9px] font-black text-slate-500 uppercase tracking-widest px-2 mt-4 mb-2">Actions</p>
    <button onclick="fModal('transferModal')" class="nav-link">
      <i class="fa-solid fa-right-left w-4 text-center text-sky-400"></i> Transfer Funds
    </button>
    <button onclick="fModal('clientPaymentModal')" class="nav-link">
      <i class="fa-solid fa-plus-circle w-4 text-center text-emerald-400"></i> Record Income
    </button>
    <button onclick="fModal('expenseModal')" class="nav-link">
      <i class="fa-solid fa-minus-circle w-4 text-center text-rose-400"></i> Record Expense
    </button>
    <a href="{{ route('finance.history') }}" class="nav-link">
      <i class="fa-solid fa-clock-rotate-left w-4 text-center text-amber-400"></i> Full History
    </a>

    <p class="text-[9px] font-black text-slate-500 uppercase tracking-widest px-2 mt-4 mb-2">System</p>
    @if($pendingCount > 0)
    <form method="POST" action="{{ route('finance.auto-approve-all') }}" class="w-full" onsubmit="return confirm('Auto-approve all {{ $pendingCount }} pending?')">
      @csrf
      <button class="nav-link text-amber-300">
        <i class="fa-solid fa-bolt w-4 text-center text-amber-400"></i> Auto-Approve ({{ $pendingCount }})
      </button>
    </form>
    @endif
    <button onclick="fModal('exportModal')" class="nav-link">
      <i class="fa-solid fa-file-export w-4 text-center text-violet-400"></i> Export Report
    </button>
    <a href="{{ route('admin.switch-department') }}" class="nav-link">
      <i class="fa-solid fa-arrows-rotate w-4 text-center text-amber-400"></i> Switch Dept
    </a>
  </nav>

  <div class="px-3 py-3 border-t border-white/[.07]">
    <form method="POST" action="{{ route('admin.logout') }}">
      @csrf
      <button class="nav-link w-full text-rose-400 hover:bg-rose-500/10 hover:text-rose-300">
        <i class="fa-solid fa-right-from-bracket w-4 text-center"></i> Logout
      </button>
    </form>
  </div>
</aside>

<!-- ══ MAIN CONTENT ══ -->
<div class="main-content relative z-10 space-y-5">

  <!-- Mobile topbar -->
  <div class="lg:hidden flex items-center justify-between mb-4">
    <button onclick="document.getElementById('fin-sidebar').classList.toggle('open')" class="w-9 h-9 rounded-xl glass flex items-center justify-center text-white">
      <i class="fa-solid fa-bars"></i>
    </button>
    <p class="font-outfit font-black text-white text-sm">Finance Vault</p>
    <div class="w-9 h-9 rounded-xl grad-emerald flex items-center justify-center text-white font-bold text-sm">
      {{ strtoupper(substr(Auth::user()->name,0,1)) }}
    </div>
  </div>

  <!-- Flash -->
  @foreach(['success'=>'emerald','error'=>'rose','info'=>'sky','warning'=>'amber'] as $key=>$color)
  @if(session($key))
  <div class="au p-4 rounded-2xl bg-{{ $color }}-500/10 border border-{{ $color }}-500/30 text-{{ $color }}-300 text-sm font-semibold flex items-center justify-between">
    <div class="flex items-center gap-3">
      <i class="fa-solid fa-circle-{{ $key==='error'?'exclamation':'check' }} text-{{ $color }}-400 text-lg"></i>
      <span>{{ session($key) }}</span>
    </div>
    <button onclick="this.parentElement.remove()" class="text-{{ $color }}-400 hover:text-{{ $color }}-200"><i class="fa-solid fa-xmark"></i></button>
  </div>
  @endif
  @endforeach

  <!-- ══════════ SECTION: DASHBOARD ══════════ -->
  <div id="section-dashboard">

    <!-- Page Header -->
    <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
      <div>
        <h1 class="font-outfit font-black text-white text-2xl flex items-center gap-3">
          <span class="w-10 h-10 rounded-2xl grad-emerald flex items-center justify-center text-white shadow-lg shadow-emerald-500/30"><i class="fa-solid fa-vault text-sm"></i></span>
          Finance Dashboard
        </h1>
        <p class="text-slate-400 text-xs mt-1 ml-1"><i class="fa-regular fa-calendar text-emerald-500 mr-1"></i>{{ now()->format('l, d F Y') }} &nbsp;·&nbsp; <span class="text-emerald-400 font-bold">Live</span></p>
      </div>
      <div class="flex items-center gap-2 flex-wrap">
        <button onclick="fModal('transferModal')" class="flex items-center gap-2 px-4 py-2 rounded-xl grad-sky text-white text-xs font-bold shadow-md shadow-sky-500/20 hover:opacity-90 transition">
          <i class="fa-solid fa-right-left"></i> Transfer
        </button>
        <button onclick="fModal('clientPaymentModal')" class="flex items-center gap-2 px-4 py-2 rounded-xl grad-emerald text-white text-xs font-bold shadow-md shadow-emerald-500/20 hover:opacity-90 transition">
          <i class="fa-solid fa-plus-circle"></i> Record Income
        </button>
        <button onclick="fModal('expenseModal')" class="flex items-center gap-2 px-4 py-2 rounded-xl grad-rose text-white text-xs font-bold shadow-md shadow-rose-500/20 hover:opacity-90 transition">
          <i class="fa-solid fa-minus-circle"></i> Record Expense
        </button>
      </div>
    </div>

    <!-- Balance Hero Card -->
    <div class="glass card-emerald rounded-3xl p-6 relative overflow-hidden mb-5">
      <div class="absolute -right-16 -top-16 w-56 h-56 rounded-full bg-emerald-500/10 blur-3xl"></div>
      <div class="absolute -left-10 -bottom-10 w-40 h-40 rounded-full bg-teal-500/10 blur-2xl"></div>
      <div class="relative flex items-center justify-between flex-wrap gap-4">
        <div>
          <div class="flex items-center gap-2 mb-1">
            <i class="fa-solid fa-vault text-emerald-400 text-sm"></i>
            <p class="text-emerald-400 text-[10px] font-black uppercase tracking-widest">Main Bank Vault · ACC-MAIN-1001</p>
            <span class="badge badge-green"><span class="pulse-dot w-1.5 h-1.5 rounded-full bg-emerald-400 inline-block"></span> Live</span>
          </div>
          <p class="text-slate-400 text-[10px] mb-3">Available Balance — updated in real time</p>
          <div class="flex items-end gap-3 flex-wrap">
            <h2 class="font-outfit font-black text-5xl text-white leading-none">
              <span class="text-emerald-400">₹</span>{{ number_format($availableBalance, 2) }}
            </h2>
          </div>
          <p class="text-emerald-400 text-xs font-semibold mt-2 flex items-center gap-1.5">
            <i class="fa-solid fa-circle-check"></i> Balance reflects all completed transactions
          </p>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div class="glass-sm p-3 rounded-xl min-w-[120px]">
            <p class="text-slate-400 text-[9px] font-bold uppercase tracking-wider">Total Income</p>
            <p class="font-outfit font-black text-lg text-emerald-400 mt-1">+ ₹{{ number_format($totalIncome, 0) }}</p>
          </div>
          <div class="glass-sm p-3 rounded-xl min-w-[120px]">
            <p class="text-slate-400 text-[9px] font-bold uppercase tracking-wider">Total Expenses</p>
            <p class="font-outfit font-black text-lg text-rose-400 mt-1">− ₹{{ number_format($totalExpenses, 0) }}</p>
          </div>
          <div class="glass-sm p-3 rounded-xl min-w-[120px]">
            <p class="text-slate-400 text-[9px] font-bold uppercase tracking-wider">Pending Amount</p>
            <p class="font-outfit font-black text-lg text-amber-400 mt-1">₹{{ number_format($pendingAmount, 0) }}</p>
          </div>
          <div class="glass-sm p-3 rounded-xl min-w-[120px]">
            <p class="text-slate-400 text-[9px] font-bold uppercase tracking-wider">Net Profit</p>
            @php $netProfit = $totalIncome - $totalExpenses; @endphp
            <p class="font-outfit font-black text-lg {{ $netProfit >= 0 ? 'text-emerald-400' : 'text-rose-400' }} mt-1">
              {{ $netProfit >= 0 ? '+' : '' }}₹{{ number_format($netProfit, 0) }}
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-5">
      @php
        $totalTxn = \App\Models\FinanceTransaction::count();
        $completedTxn = \App\Models\FinanceTransaction::where('status','completed')->count();
        $totalStaff = \App\Models\User::where('role','staff')->count();
        $paidThisMonth = \App\Models\SalaryPayment::where('payment_status','paid')->whereMonth('created_at',now()->month)->sum('amount');
      @endphp
      <div class="glass card-sky rounded-2xl p-4">
        <div class="w-9 h-9 rounded-xl grad-sky flex items-center justify-center text-white mb-3 shadow-md shadow-sky-500/20"><i class="fa-solid fa-receipt text-sm"></i></div>
        <p class="font-outfit font-black text-2xl text-sky-400">{{ $totalTxn }}</p>
        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider mt-0.5">Total Transactions</p>
      </div>
      <div class="glass card-emerald rounded-2xl p-4">
        <div class="w-9 h-9 rounded-xl grad-emerald flex items-center justify-center text-white mb-3 shadow-md shadow-emerald-500/20"><i class="fa-solid fa-circle-check text-sm"></i></div>
        <p class="font-outfit font-black text-2xl text-emerald-400">{{ $completedTxn }}</p>
        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider mt-0.5">Completed</p>
      </div>
      <div class="glass card-amber rounded-2xl p-4">
        <div class="w-9 h-9 rounded-xl grad-amber flex items-center justify-center text-white mb-3 shadow-md shadow-amber-500/20"><i class="fa-solid fa-users-gear text-sm"></i></div>
        <p class="font-outfit font-black text-2xl text-amber-400">{{ $totalStaff }}</p>
        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider mt-0.5">Staff Members</p>
      </div>
      <div class="glass card-violet rounded-2xl p-4">
        <div class="w-9 h-9 rounded-xl grad-violet flex items-center justify-center text-white mb-3 shadow-md shadow-violet-500/20"><i class="fa-solid fa-money-bill-wave text-sm"></i></div>
        <p class="font-outfit font-black text-2xl text-violet-300">₹{{ number_format($paidThisMonth, 0) }}</p>
        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider mt-0.5">Paid This Month</p>
      </div>
    </div>

    <!-- Budget Progress -->
    @php $budgetUsed = $totalExpenses; $budgetTotal = 200000; $pct = min(100, round($budgetUsed/$budgetTotal*100)); @endphp
    <div class="glass p-5 rounded-2xl mb-5">
      <div class="flex items-center justify-between mb-3">
        <h3 class="font-outfit font-black text-white text-sm flex items-center gap-2">
          <i class="fa-solid fa-chart-pie text-violet-400"></i> Budget Utilization
        </h3>
        <span class="badge {{ $pct > 80 ? 'badge-rose' : ($pct > 50 ? 'badge-amber' : 'badge-green') }}">{{ $pct }}% Used</span>
      </div>
      <div class="prog-bar mb-2">
        <div class="prog-fill {{ $pct > 80 ? 'grad-rose' : ($pct > 50 ? 'grad-amber' : 'grad-emerald') }}" style="width:{{ $pct }}%"></div>
      </div>
      <div class="flex justify-between text-[10px] text-slate-400 font-bold">
        <span>Spent: ₹{{ number_format($budgetUsed,0) }}</span>
        <span>Remaining: ₹{{ number_format(max(0,$budgetTotal-$budgetUsed),0) }}</span>
        <span>Total Budget: ₹{{ number_format($budgetTotal,0) }}</span>
      </div>
    </div>

    <!-- Recent Transactions -->
    <div class="glass rounded-2xl overflow-hidden">
      <div class="p-4 flex items-center justify-between border-b border-white/[.06]">
        <h3 class="font-outfit font-black text-white text-sm flex items-center gap-2">
          <i class="fa-solid fa-clock-rotate-left text-emerald-400"></i> Recent Transactions
        </h3>
        <button onclick="showSection('transactions')" class="text-xs font-bold text-emerald-400 hover:text-emerald-300">View All →</button>
      </div>
      @if($transactions->isEmpty())
      <div class="py-10 text-center text-slate-500 text-sm">No transactions yet.</div>
      @else
      <div class="overflow-x-auto">
        <table class="fin-table w-full text-left">
          <thead><tr><th>Code</th><th>Date</th><th>Type</th><th>Sender → Receiver</th><th>Amount</th><th>Status</th></tr></thead>
          <tbody>
            @foreach($transactions->take(8) as $t)
            <tr>
              <td class="font-mono text-amber-400 text-[11px] font-bold">{{ $t->transaction_code }}</td>
              <td class="text-[11px]"><div class="font-bold text-slate-200">{{ $t->created_at->format('d M Y') }}</div><div class="text-slate-500 text-[10px]">{{ $t->created_at->format('h:i A') }}</div></td>
              <td><span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-white/[.04] border border-white/[.08] text-slate-300">{{ str_replace('_',' ',$t->transaction_type) }}</span></td>
              <td class="text-[11px]"><div class="font-semibold text-slate-200 max-w-[150px] truncate">{{ $t->sender_name }}</div><div class="text-slate-500 text-[10px] max-w-[150px] truncate">→ {{ $t->receiver_name }}</div></td>
              <td>
                @if($t->flow_type==='income')<span class="font-outfit font-black text-emerald-400 text-sm">+₹{{ number_format($t->amount,2) }}</span>
                @elseif($t->flow_type==='expense')<span class="font-outfit font-black text-rose-400 text-sm">−₹{{ number_format($t->amount,2) }}</span>
                @else<span class="font-outfit font-black text-sky-400 text-sm">⇄₹{{ number_format($t->amount,2) }}</span>@endif
              </td>
              <td>
                @php $sb=['completed'=>'badge-green','approved'=>'badge-sky','pending'=>'badge-amber','failed'=>'badge-rose']; @endphp
                <span class="badge {{ $sb[$t->status]??'badge-gray' }}">{{ ucfirst($t->status) }}</span>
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
  <div id="section-staff" class="hidden">
    <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
      <h2 class="font-outfit font-black text-white text-xl flex items-center gap-3">
        <span class="w-9 h-9 rounded-xl grad-amber flex items-center justify-center text-white shadow-md shadow-amber-500/25"><i class="fa-solid fa-users-gear text-sm"></i></span>
        Staff Salary Management
      </h2>
      <span class="badge badge-amber"><i class="fa-solid fa-calculator"></i> ₹1,000/Present Day · {{ $staff->count() }} Staff</span>
    </div>

    @if($staff->isEmpty())
    <div class="glass rounded-2xl py-16 text-center text-slate-500">No staff registered yet.</div>
    @else
    <div class="glass rounded-2xl overflow-hidden">
      <div class="overflow-x-auto">
        <table class="fin-table w-full text-left">
          <thead><tr><th>Staff Member</th><th>Bank Details</th><th>Present Days</th><th>Rate</th><th>Earned</th><th>Pending Due</th><th>Last Paid</th><th class="text-right">Pay</th></tr></thead>
          <tbody>
            @foreach($staff as $s)
            <tr>
              <td>
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-xl grad-emerald flex items-center justify-center text-white font-black text-sm shadow-md shadow-emerald-500/20 flex-shrink-0">{{ strtoupper(substr($s->name,0,1)) }}</div>
                  <div>
                    <a href="{{ route('finance.staff',$s) }}" class="font-bold text-white hover:text-emerald-400 transition block text-xs">{{ $s->name }}</a>
                    <p class="text-[10px] text-slate-500">{{ $s->email }}</p>
                    @if($s->position)<p class="text-[10px] text-sky-400">{{ $s->position }}</p>@endif
                  </div>
                </div>
              </td>
              <td class="font-mono text-[11px]">
                @if($s->bank_account)
                  <p class="font-bold text-slate-200 text-[11px]">{{ $s->bank_name ?? 'Bank' }}</p>
                  <p class="text-[10px] text-slate-500">A/C: {{ $s->bank_account }}</p>
                @else<span class="text-slate-600 italic text-xs">Not set</span>@endif
              </td>
              <td><span class="font-outfit font-black text-sky-400">{{ $s->month_hours }}</span><span class="text-slate-500 text-xs ml-1">days</span></td>
              <td class="text-slate-400 text-xs font-bold">₹1,000/day</td>
              <td><span class="font-outfit font-black text-emerald-400">₹{{ number_format($s->month_earned) }}</span></td>
              <td>
                @if($s->pending_amount > 0)<span class="badge badge-rose"><i class="fa-solid fa-clock"></i> ₹{{ number_format($s->pending_amount) }}</span>
                @else<span class="badge badge-green"><i class="fa-solid fa-check"></i> Clear</span>@endif
              </td>
              <td class="text-[11px] text-slate-400">{{ $s->last_payment ? $s->last_payment->created_at->format('d M Y') : 'Never' }}</td>
              <td class="text-right">
                <button onclick="openPayStaffModal({{ json_encode(['id'=>$s->id,'name'=>$s->name,'email'=>$s->email,'hours'=>$s->month_hours,'earned'=>$s->month_earned,'pending'=>$s->pending_amount,'bank_account'=>$s->bank_account,'bank_name'=>$s->bank_name]) }})"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold text-white grad-amber shadow-md shadow-amber-500/20 hover:opacity-90 transition inline-flex items-center gap-1.5">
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
  <div id="section-transactions" class="hidden">
    <div class="flex items-center justify-between mb-5 flex-wrap gap-4">
      <h2 class="font-outfit font-black text-white text-xl flex items-center gap-3">
        <span class="w-9 h-9 rounded-xl grad-teal flex items-center justify-center text-white shadow-md shadow-teal-500/25"><i class="fa-solid fa-receipt text-sm"></i></span>
        Transaction Ledger
      </h2>
      <form method="GET" action="{{ route('finance.dashboard') }}" class="flex items-center gap-2 flex-wrap">
        <div class="relative">
          <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
          <input type="text" name="q" value="{{ request('q') }}" placeholder="Search..." class="fin-inp pl-8 w-44 py-1.5 text-xs">
        </div>
        <select name="status" onchange="this.form.submit()" class="fin-inp px-3 py-1.5 w-32 text-xs">
          <option value="all">All Status</option>
          <option value="pending" {{ request('status')==='pending'?'selected':'' }}>Pending</option>
          <option value="approved" {{ request('status')==='approved'?'selected':'' }}>Approved</option>
          <option value="completed" {{ request('status')==='completed'?'selected':'' }}>Completed</option>
          <option value="failed" {{ request('status')==='failed'?'selected':'' }}>Failed</option>
        </select>
        <select name="type" onchange="this.form.submit()" class="fin-inp px-3 py-1.5 w-36 text-xs">
          <option value="all">All Types</option>
          <option value="salary" {{ request('type')==='salary'?'selected':'' }}>Salary</option>
          <option value="transfer" {{ request('type')==='transfer'?'selected':'' }}>Transfer</option>
          <option value="client_payment" {{ request('type')==='client_payment'?'selected':'' }}>Client Income</option>
          <option value="deposit" {{ request('type')==='deposit'?'selected':'' }}>Deposit</option>
          <option value="expense" {{ request('type')==='expense'?'selected':'' }}>Expense</option>
        </select>
        @if(request()->hasAny(['q','status','type']))
        <a href="{{ route('finance.dashboard') }}" class="px-3 py-1.5 text-xs font-bold text-rose-400 bg-rose-500/10 rounded-xl border border-rose-500/25">
          <i class="fa-solid fa-xmark"></i>
        </a>
        @endif
      </form>
    </div>

    <!-- Summary row -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
      @php
        $pgInc = $transactions->where('flow_type','income')->sum('amount');
        $pgExp = $transactions->where('flow_type','expense')->sum('amount');
        $pgPen = $transactions->where('status','pending')->count();
        $pgCom = $transactions->where('status','completed')->count();
      @endphp
      @foreach([['Page Income','+ ₹'.number_format($pgInc,0),'text-emerald-400','bg-emerald-500/10 border-emerald-500/25','fa-arrow-trend-up'],['Page Expenses','− ₹'.number_format($pgExp,0),'text-rose-400','bg-rose-500/10 border-rose-500/25','fa-arrow-trend-down'],['Pending',$pgPen.' txns','text-amber-400','bg-amber-500/10 border-amber-500/25','fa-hourglass-half'],['Completed',$pgCom.' txns','text-sky-400','bg-sky-500/10 border-sky-500/25','fa-circle-check']] as $s)
      <div class="glass-sm p-3 rounded-xl {{ $s[3] }} border flex items-center gap-3">
        <i class="fa-solid {{ $s[4] }} {{ $s[2] }} text-sm"></i>
        <div><p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">{{ $s[0] }}</p><p class="font-outfit font-black {{ $s[2] }} text-sm mt-0.5">{{ $s[1] }}</p></div>
      </div>
      @endforeach
    </div>

    <div class="glass rounded-2xl overflow-hidden">
      @if($transactions->isEmpty())
      <div class="py-14 text-center text-slate-500">No transactions found.</div>
      @else
      <div class="overflow-x-auto">
        <table class="fin-table w-full text-left">
          <thead><tr><th>Code</th><th>Date & Time</th><th>Type</th><th>Sender → Receiver</th><th>Amount</th><th>Notes</th><th>Status</th><th class="text-right">Update</th></tr></thead>
          <tbody>
            @foreach($transactions as $t)
            <tr>
              <td class="font-mono font-bold text-amber-400 text-[11px]">{{ $t->transaction_code }}@if($t->auto_approved)<span class="text-[9px] text-amber-400/60 block"><i class="fa-solid fa-bolt"></i> Auto</span>@endif</td>
              <td class="text-[11px]"><div class="font-bold text-slate-200">{{ $t->created_at->format('d M Y') }}</div><div class="text-slate-500 text-[10px]">{{ $t->created_at->format('h:i A') }}</div></td>
              <td><span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-white/[.04] border border-white/[.08] text-slate-300">{{ str_replace('_',' ',$t->transaction_type) }}</span></td>
              <td class="text-[11px]"><div class="font-semibold text-slate-200 max-w-[140px] truncate">{{ $t->sender_name }}</div><div class="text-slate-500 text-[10px] max-w-[140px] truncate">→ {{ $t->receiver_name }}</div></td>
              <td>
                @if($t->flow_type==='income')<span class="font-outfit font-black text-emerald-400">+₹{{ number_format($t->amount,2) }}</span>
                @elseif($t->flow_type==='expense')<span class="font-outfit font-black text-rose-400">−₹{{ number_format($t->amount,2) }}</span>
                @else<span class="font-outfit font-black text-sky-400">⇄₹{{ number_format($t->amount,2) }}</span>@endif
              </td>
              <td class="text-[10px] text-slate-500 max-w-[120px]">
                <p class="truncate">{{ $t->notes ? \Illuminate\Support\Str::limit($t->notes,25) : '—' }}</p>
                <button onclick="openMarkModal({{ $t->id }},'{{ route('finance.transactions.mark',$t) }}')" class="mt-0.5 text-[9px] text-amber-400/70 hover:text-amber-400 transition flex items-center gap-0.5"><i class="fa-solid fa-stamp"></i> Stamp</button>
              </td>
              <td><span class="badge {{ ['completed'=>'badge-green','approved'=>'badge-sky','pending'=>'badge-amber','failed'=>'badge-rose'][$t->status]??'badge-gray' }}">{{ ucfirst($t->status) }}</span></td>
              <td class="text-right">
                <form method="POST" action="{{ route('finance.transactions.status',$t) }}" class="inline">
                  @csrf
                  <select name="status" onchange="this.form.submit()" class="px-2 py-1 text-[10px] bg-white/5 border border-white/10 rounded-lg text-slate-200 focus:outline-none focus:border-emerald-500">
                    <option value="pending" {{ $t->status==='pending'?'selected':'' }}>Pending</option>
                    <option value="approved" {{ $t->status==='approved'?'selected':'' }}>Approved</option>
                    <option value="completed" {{ $t->status==='completed'?'selected':'' }}>Completed</option>
                    <option value="failed" {{ $t->status==='failed'?'selected':'' }}>Failed</option>
                  </select>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="p-4 border-t border-white/[.06]">{{ $transactions->links() }}</div>
      @endif
    </div>
  </div>

  <!-- ══════════ SECTION: ACCOUNTS ══════════ -->
  <div id="section-accounts" class="hidden">
    <div class="flex items-center justify-between mb-5">
      <h2 class="font-outfit font-black text-white text-xl flex items-center gap-3">
        <span class="w-9 h-9 rounded-xl grad-indigo flex items-center justify-center text-white shadow-md shadow-indigo-500/25"><i class="fa-solid fa-building-columns text-sm"></i></span>
        Department Accounts
      </h2>
      <button onclick="fModal('transferModal')" class="flex items-center gap-2 px-4 py-2 rounded-xl grad-sky text-white text-xs font-bold shadow-md hover:opacity-90 transition">
        <i class="fa-solid fa-paper-plane"></i> Transfer Funds
      </button>
    </div>
    @php $acColors=['bank'=>'emerald','department'=>'sky','client'=>'violet','staff'=>'amber']; @endphp
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      @foreach($accounts as $acc)
      @php $c=$acColors[$acc->type]??'slate'; @endphp
      <div class="glass card-{{ $c==='emerald'?'emerald':($c==='sky'?'sky':($c==='violet'?'violet':'amber')) }} rounded-2xl p-5">
        <div class="flex items-center justify-between mb-3">
          <div class="w-10 h-10 rounded-xl bg-{{ $c }}-500/20 flex items-center justify-center text-{{ $c }}-400">
            <i class="fa-solid {{ $acc->type==='bank'?'fa-building-columns':($acc->type==='staff'?'fa-user-tie':($acc->type==='client'?'fa-handshake':'fa-briefcase')) }}"></i>
          </div>
          <span class="badge badge-gray text-[9px]">{{ ucfirst($acc->type) }}</span>
        </div>
        <p class="text-[10px] font-black text-slate-300 uppercase tracking-wide">{{ $acc->name }}</p>
        <p class="font-outfit font-black text-2xl {{ $acc->balance > 0 ? 'text-'.$c.'-400' : 'text-slate-500' }} mt-1">₹{{ number_format($acc->balance,0) }}</p>
        <p class="text-[10px] text-slate-500 font-mono mt-1">{{ $acc->account_number }}</p>
        @if($acc->description)<p class="text-[10px] text-slate-600 mt-1">{{ $acc->description }}</p>@endif
      </div>
      @endforeach
    </div>
  </div>

</div><!-- end main-content -->

<!-- ══ MODALS ══ -->

<!-- TRANSFER -->
<div id="transferModal" class="fin-modal">
  <div class="fin-modal-box">
    <button onclick="fClose('transferModal')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-xmark text-lg"></i></button>
    <div class="flex items-center gap-3 border-b border-white/10 pb-4 mb-5">
      <div class="w-10 h-10 rounded-xl grad-sky flex items-center justify-center text-white"><i class="fa-solid fa-right-left"></i></div>
      <div><h3 class="font-outfit font-black text-white text-lg">Money Transfer</h3><p class="text-slate-400 text-xs">Move funds between accounts — PIN required</p></div>
    </div>
    <form id="transferForm" class="space-y-4" onsubmit="requirePinThen(event,this)">
      @csrf
      <input type="hidden" name="_action_url" value="{{ route('finance.transfer') }}">
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">From Account</label>
          <select name="from_account_id" required class="fin-inp text-xs">@foreach($accounts as $a)<option value="{{ $a->id }}">{{ $a->name }} (₹{{ number_format($a->balance,0) }})</option>@endforeach</select>
        </div>
        <div>
          <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">To Account</label>
          <select name="to_account_id" required class="fin-inp text-xs">@foreach($accounts as $a)<option value="{{ $a->id }}" {{ $loop->index===1?'selected':'' }}>{{ $a->name }}</option>@endforeach</select>
        </div>
      </div>
      <div>
        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Amount (₹)</label>
        <div class="relative"><span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-400 font-bold">₹</span><input type="number" name="amount" step="0.01" min="1" required placeholder="5000" class="fin-inp pl-8"></div>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Status</label>
          <select name="status" class="fin-inp text-xs"><option value="completed">Completed (Instant)</option><option value="approved">Approved</option><option value="pending">Pending</option></select>
        </div>
        <div class="flex items-end pb-1"><label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="auto_approve" value="1" checked class="w-4 h-4 accent-sky-500"><span class="text-xs text-slate-300 font-semibold">Auto-Approve</span></label></div>
      </div>
      <div><label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Notes</label><textarea name="notes" rows="2" placeholder="Purpose..." class="fin-inp"></textarea></div>
      <button type="submit" class="w-full py-3 rounded-2xl font-bold text-white grad-sky shadow-lg hover:opacity-90 transition text-sm"><i class="fa-solid fa-paper-plane"></i> Execute Transfer</button>
    </form>
  </div>
</div>

<!-- CLIENT PAYMENT / INCOME -->
<div id="clientPaymentModal" class="fin-modal">
  <div class="fin-modal-box">
    <button onclick="fClose('clientPaymentModal')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-xmark text-lg"></i></button>
    <div class="flex items-center gap-3 border-b border-white/10 pb-4 mb-5">
      <div class="w-10 h-10 rounded-xl grad-emerald flex items-center justify-center text-white"><i class="fa-solid fa-plus-circle"></i></div>
      <div><h3 class="font-outfit font-black text-white text-lg">Record Income</h3><p class="text-slate-400 text-xs">Client fee, course payment or revenue — PIN required</p></div>
    </div>
    <form id="clientForm" class="space-y-4" onsubmit="requirePinThen(event,this)">
      @csrf
      <input type="hidden" name="_action_url" value="{{ route('finance.client-payment') }}">
      <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Client Name *</label><input type="text" name="client_name" required placeholder="John Doe" class="fin-inp"></div>
        <div><label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Client Email</label><input type="email" name="client_email" placeholder="john@example.com" class="fin-inp"></div>
      </div>
      <div>
        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Amount (₹)</label>
        <div class="relative"><span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-emerald-400 font-bold">+₹</span><input type="number" name="amount" step="0.01" min="1" required placeholder="15000" class="fin-inp pl-12"></div>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Status</label><select name="status" class="fin-inp text-xs"><option value="completed">Completed</option><option value="approved">Approved</option><option value="pending">Pending</option></select></div>
        <div class="flex items-end pb-1"><label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="auto_approve" value="1" checked class="w-4 h-4 accent-emerald-500"><span class="text-xs text-slate-300 font-semibold">Auto-Approve</span></label></div>
      </div>
      <div><label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Notes</label><input type="text" name="notes" placeholder="e.g. Full Stack Course Fee" class="fin-inp"></div>
      <button type="submit" class="w-full py-3 rounded-2xl font-bold text-white grad-emerald shadow-lg hover:opacity-90 transition text-sm"><i class="fa-solid fa-circle-check"></i> Record Income</button>
    </form>
  </div>
</div>

<!-- EXPENSE MODAL -->
<div id="expenseModal" class="fin-modal">
  <div class="fin-modal-box">
    <button onclick="fClose('expenseModal')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-xmark text-lg"></i></button>
    <div class="flex items-center gap-3 border-b border-white/10 pb-4 mb-5">
      <div class="w-10 h-10 rounded-xl grad-rose flex items-center justify-center text-white"><i class="fa-solid fa-minus-circle"></i></div>
      <div><h3 class="font-outfit font-black text-white text-lg">Record Expense</h3><p class="text-slate-400 text-xs">Deduct from Main Bank — PIN required</p></div>
    </div>
    <form id="expenseForm" class="space-y-4" onsubmit="requirePinThen(event,this)">
      @csrf
      <input type="hidden" name="_action_url" value="{{ route('finance.client-payment') }}">
      <input type="hidden" name="_expense_mode" value="1">
      <div><label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Expense Title *</label><input type="text" name="client_name" required placeholder="e.g. Office Supplies" class="fin-inp"></div>
      <div>
        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Category</label>
        <select name="category" class="fin-inp text-xs">
          <option value="operations">Operations</option>
          <option value="infrastructure">Infrastructure</option>
          <option value="marketing">Marketing</option>
          <option value="hr">HR & Admin</option>
          <option value="it">IT & Tech</option>
          <option value="miscellaneous">Miscellaneous</option>
        </select>
      </div>
      <div>
        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Amount (₹)</label>
        <div class="relative"><span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-rose-400 font-bold">−₹</span><input type="number" name="amount" step="0.01" min="1" required placeholder="5000" class="fin-inp pl-10"></div>
      </div>
      <div><label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Status</label><select name="status" class="fin-inp text-xs"><option value="completed">Completed (Deducts Balance)</option><option value="approved">Approved</option><option value="pending">Pending</option></select></div>
      <div class="flex items-center gap-2"><input type="checkbox" name="auto_approve" value="1" checked class="w-4 h-4 accent-rose-500"><label class="text-xs text-slate-300 font-semibold">Auto-Approve & Deduct</label></div>
      <div><label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Notes</label><textarea name="notes" rows="2" placeholder="Description of expense..." class="fin-inp"></textarea></div>
      <button type="submit" class="w-full py-3 rounded-2xl font-bold text-white grad-rose shadow-lg hover:opacity-90 transition text-sm"><i class="fa-solid fa-circle-minus"></i> Record Expense</button>
    </form>
  </div>
</div>

<!-- PAY STAFF MODAL -->
<div id="payStaffModal" class="fin-modal">
  <div class="fin-modal-box">
    <button onclick="fClose('payStaffModal')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-xmark text-lg"></i></button>
    <div class="flex items-center gap-3 border-b border-white/10 pb-4 mb-5">
      <div class="w-10 h-10 rounded-xl grad-amber flex items-center justify-center text-white"><i class="fa-solid fa-money-bill-wave"></i></div>
      <div><h3 class="font-outfit font-black text-white text-lg" id="staffModalTitle">Pay Staff Salary</h3><p class="text-slate-400 text-xs">₹1,000/Day · Deducted from Main Bank · PIN required</p></div>
    </div>
    <form id="payStaffForm" class="space-y-4" onsubmit="requirePinThen(event,this)">
      @csrf
      <input type="hidden" name="_action_url" id="payStaffActionUrl" value="">
      <div class="p-3.5 rounded-2xl bg-white/[.04] border border-white/10 space-y-1 text-xs">
        <p class="text-slate-400">Staff: <strong id="staffModalName" class="text-white"></strong></p>
        <p class="text-slate-400">Present Days: <strong id="staffModalHours" class="text-sky-400"></strong></p>
        <p class="text-slate-400">Month Earned: <strong id="staffModalEarned" class="text-emerald-400"></strong></p>
      </div>
      <div><label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Period Label</label><input type="text" name="period_label" required value="{{ now()->format('F Y') }} Salary" class="fin-inp"></div>
      <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Days Worked</label><input type="number" step="1" min="0" name="hours_worked" id="staffModalHoursInput" required oninput="calcSalary()" class="fin-inp font-bold"></div>
        <div><label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Amount (₹)</label>
          <div class="relative"><span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-rose-400 font-bold">−₹</span><input type="number" step="0.01" min="1" name="amount" id="staffModalAmountInput" required class="fin-inp pl-9 font-bold"></div>
        </div>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Bank Account #</label><input type="text" name="bank_account" id="staffModalBankAcc" placeholder="Account No." class="fin-inp font-mono text-xs"></div>
        <div><label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Bank Name</label><input type="text" name="bank_name" id="staffModalBankName" placeholder="HDFC Bank" class="fin-inp text-xs"></div>
      </div>
      <div><label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Status</label><select name="status" class="fin-inp text-xs"><option value="completed">Completed (Deducts Balance)</option><option value="approved">Approved</option><option value="pending">Pending</option></select></div>
      <div class="flex items-center gap-2"><input type="checkbox" name="auto_approve" value="1" checked class="w-4 h-4 accent-amber-500"><label class="text-xs text-slate-300 font-semibold">Auto-Approve & Send Salary Email</label></div>
      <div><label class="block text-[10px] font-bold text-slate-300 uppercase tracking-wider mb-1.5">Notes</label><input type="text" name="notes" placeholder="Monthly salary payout" class="fin-inp text-xs"></div>
      <button type="submit" class="w-full py-3 rounded-2xl font-bold text-white grad-amber shadow-lg shadow-amber-500/20 hover:opacity-90 transition text-sm"><i class="fa-solid fa-paper-plane"></i> Process Salary Payment</button>
    </form>
  </div>
</div>

<!-- MARK STAMP MODAL -->
<div id="markModal" class="fin-modal">
  <div class="fin-modal-box" style="max-width:420px;">
    <button onclick="fClose('markModal')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-xmark text-lg"></i></button>
    <div class="flex items-center gap-3 mb-5">
      <div class="w-10 h-10 rounded-xl grad-amber flex items-center justify-center text-white"><i class="fa-solid fa-stamp"></i></div>
      <div><h3 class="font-outfit font-black text-white">Stamp Transaction</h3><p class="text-slate-400 text-xs">Add a note to this transaction</p></div>
    </div>
    <form id="markForm" method="POST" action="" class="space-y-4">
      @csrf
      <input type="text" name="mark_note" required maxlength="200" placeholder="e.g. Verified by Finance Head" class="fin-inp">
      <button type="submit" class="w-full py-3 rounded-2xl font-bold text-white grad-amber shadow-lg hover:opacity-90 transition text-sm"><i class="fa-solid fa-stamp"></i> Apply Stamp</button>
    </form>
  </div>
</div>

<!-- EXPORT MODAL -->
<div id="exportModal" class="fin-modal">
  <div class="fin-modal-box" style="max-width:460px;">
    <button onclick="fClose('exportModal')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-xmark text-lg"></i></button>
    <div class="flex items-center gap-3 mb-4">
      <div class="w-12 h-12 rounded-2xl grad-violet flex items-center justify-center text-white text-xl shadow-lg shadow-violet-500/30"><i class="fa-solid fa-vault"></i></div>
      <div><h3 class="font-outfit font-black text-white text-lg">Export Finance Report</h3><span class="badge badge-violet text-[10px]">Authorized Recipient Only</span></div>
    </div>
    <div class="p-4 rounded-2xl bg-white/[.03] border border-white/10 mb-5 space-y-1.5 text-[11px] text-slate-400">
      <p><i class="fa-solid fa-envelope text-violet-400 mr-2"></i><strong class="text-slate-300">To:</strong> akpatel2029@gmail.com</p>
      <p><i class="fa-solid fa-file-pdf text-rose-400 mr-2"></i><strong class="text-slate-300">Format:</strong> PDF — All accounts, transactions & payroll</p>
      <p><i class="fa-solid fa-lock text-amber-400 mr-2"></i><strong class="text-slate-300">Security:</strong> Sent to authorized admin only</p>
    </div>
    <button onclick="sendExportSheet()" id="exportBtn" class="w-full py-3 rounded-2xl font-bold text-white grad-violet shadow-lg hover:opacity-90 transition text-sm flex items-center justify-center gap-2">
      <i class="fa-solid fa-paper-plane"></i> Export & Send Report
    </button>
    <p id="exportResult" class="text-center text-xs mt-3 hidden"></p>
  </div>
</div>

<!-- ACTION PIN MODAL -->
<div id="actionPinModal" class="fin-modal">
  <div class="fin-modal-box" style="max-width:400px;text-align:center;">
    <button onclick="fClose('actionPinModal')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-xmark text-lg"></i></button>
    <div class="w-16 h-16 rounded-2xl grad-amber flex items-center justify-center text-white text-2xl mx-auto shadow-lg shadow-amber-500/30 mb-4"><i class="fa-solid fa-shield-halved"></i></div>
    <h3 class="font-outfit font-black text-white text-xl mb-1">Confirm with PIN</h3>
    <p class="text-slate-400 text-xs mb-5">Enter your security PIN to authorize this action</p>
    <div class="space-y-4">
      <input type="password" id="actionPinInput" maxlength="6" placeholder="Enter PIN" class="fin-inp text-center text-2xl tracking-[.5em] font-mono text-amber-400">
      <p id="actionPinError" class="text-rose-400 text-xs hidden"></p>
      <button onclick="submitActionPin()" class="w-full py-3 rounded-2xl font-bold text-white grad-amber shadow-lg hover:opacity-90 transition text-sm"><i class="fa-solid fa-lock-open"></i> Authorize</button>
    </div>
  </div>
</div>

<script>
// Section navigation
function showSection(name){
  ['dashboard','staff','transactions','accounts'].forEach(s=>{
    document.getElementById('section-'+s)?.classList.add('hidden');
    document.getElementById('nav-'+s)?.classList.remove('active');
  });
  document.getElementById('section-'+name)?.classList.remove('hidden');
  document.getElementById('nav-'+name)?.classList.add('active');
  if(name==='transactions'){
    // If URL has q/status/type, keep them — just show transactions section
  }
}

// Auto-show transactions section if filter params present
@if(request()->hasAny(['q','status','type']))
document.addEventListener('DOMContentLoaded',()=>showSection('transactions'));
@endif

// Modal open/close
function fModal(id){document.getElementById(id)?.classList.add('open');}
function fClose(id){document.getElementById(id)?.classList.remove('open');}
document.querySelectorAll('.fin-modal').forEach(m=>m.addEventListener('click',e=>{if(e.target===m)m.classList.remove('open');}));
document.addEventListener('keydown',e=>{if(e.key==='Escape')document.querySelectorAll('.fin-modal.open').forEach(m=>m.classList.remove('open'));});

// Pay staff modal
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

// Mark modal
function openMarkModal(id,url){
  document.getElementById('markForm').action=url;
  fModal('markModal');
}

// PIN before action
let _pendingFormEl=null;
function requirePinThen(event,formEl){
  event.preventDefault();
  _pendingFormEl=formEl;
  document.getElementById('actionPinInput').value='';
  document.getElementById('actionPinError').classList.add('hidden');
  fModal('actionPinModal');
}
async function submitActionPin(){
  const pin=document.getElementById('actionPinInput').value.trim();
  const errEl=document.getElementById('actionPinError');
  errEl.classList.add('hidden');
  if(!pin){errEl.textContent='Please enter your PIN.';errEl.classList.remove('hidden');return;}
  try{
    const res=await fetch("{{ route('finance.verify-action-pin') }}",{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content||'','Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify({pin})});
    const data=await res.json();
    if(data.success){
      fClose('actionPinModal');
      if(_pendingFormEl){
        const hidden=_pendingFormEl.querySelector('[name="_action_url"]');
        if(hidden)_pendingFormEl.action=hidden.value;
        _pendingFormEl.submit();
      }
    }else{
      errEl.textContent=data.message||'Incorrect PIN.';errEl.classList.remove('hidden');
      document.getElementById('actionPinInput').value='';document.getElementById('actionPinInput').focus();
    }
  }catch(err){errEl.textContent='Server error. Try again.';errEl.classList.remove('hidden');}
}
document.getElementById('actionPinInput')?.addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();submitActionPin();}});

// Export
async function sendExportSheet(){
  const btn=document.getElementById('exportBtn');
  const res=document.getElementById('exportResult');
  btn.disabled=true;btn.innerHTML='<i class="fa-solid fa-spinner animate-spin"></i> Exporting...';res.classList.add('hidden');
  try{
    const r=await fetch("{{ route('finance.export-sheet') }}",{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content||'','Accept':'application/json','Content-Type':'application/json'}});
    const d=await r.json();
    res.textContent=d.message;res.className='text-center text-xs mt-3 '+(d.ok?'text-emerald-400':'text-rose-400');res.classList.remove('hidden');
  }catch(err){res.textContent='❌ Export failed.';res.className='text-center text-xs mt-3 text-rose-400';res.classList.remove('hidden');}
  finally{btn.disabled=false;btn.innerHTML='<i class="fa-solid fa-paper-plane"></i> Export & Send Report';}
}
</script>
@include('partials.global-loader')
</body>
</html>
