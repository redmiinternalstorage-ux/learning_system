<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Financial Report — Finance Vault</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
body{font-family:'Plus Jakarta Sans',sans-serif;background:#f0fdf4;color:#0f172a;min-height:100vh;}
.font-outfit{font-family:'Outfit',sans-serif;}
.card{background:#fff;border:1.5px solid #d1fae5;border-radius:1.25rem;box-shadow:0 4px 20px -4px rgba(5,150,105,.08);}
.grad-green{background:linear-gradient(135deg,#059669,#0d9488);}
.fin-table th{padding:.7rem 1rem;font-size:.62rem;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:#059669;background:#f0fdf4;border-bottom:1.5px solid #d1fae5;}
.fin-table td{padding:.85rem 1rem;font-size:.75rem;border-bottom:1px solid #f0fdf4;color:#334155;}
.badge{display:inline-flex;align-items:center;gap:.25rem;padding:.2rem .6rem;border-radius:9999px;font-size:.62rem;font-weight:700;text-transform:uppercase;}
.badge-green{background:#dcfce7;color:#15803d;border:1px solid #bbf7d0;}
.badge-rose{background:#fee2e2;color:#991b1b;border:1px solid #fecaca;}
@media print{.no-print{display:none!important;}body{background:#fff;}}
</style>
</head>
<body class="p-4 md:p-8">
<div class="max-w-6xl mx-auto space-y-5">

  {{-- Header --}}
  <div class="flex items-center justify-between flex-wrap gap-3 no-print">
    <a href="{{ route('finance.dashboard') }}" class="flex items-center gap-2 text-xs font-bold text-emerald-700 hover:text-emerald-800">
      <i class="fa-solid fa-arrow-left"></i> Finance Dashboard
    </a>
    <div class="flex gap-2">
      <button onclick="window.print()" class="px-4 py-2 rounded-xl grad-green text-white text-xs font-bold shadow-md"><i class="fa-solid fa-print"></i> Print Report</button>
    </div>
  </div>

  {{-- Title --}}
  <div class="card p-6 rounded-3xl" style="background:linear-gradient(135deg,#059669,#0d9488);border:none;color:#fff;">
    <h1 class="font-outfit font-black text-2xl">Financial Summary Report</h1>
    <p class="text-green-100 text-xs mt-1">Learning Curve · Generated {{ now()->format('d F Y, h:i A') }} · Balance ₹{{ number_format($mainAccount->balance,2) }}</p>
  </div>

  {{-- Key figures --}}
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <div class="card p-5"><p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Total Income</p><p class="font-outfit font-black text-2xl text-emerald-600 mt-1">+₹{{ number_format($totalIncome,0) }}</p></div>
    <div class="card p-5"><p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Total Expenses</p><p class="font-outfit font-black text-2xl text-rose-600 mt-1">−₹{{ number_format($totalExpenses,0) }}</p></div>
    <div class="card p-5"><p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Net Profit</p><p class="font-outfit font-black text-2xl {{ $netProfit>=0?'text-emerald-600':'text-rose-600' }} mt-1">{{ $netProfit>=0?'+':'' }}₹{{ number_format($netProfit,0) }}</p></div>
    <div class="card p-5"><p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Pending ({{$pendingCount}})</p><p class="font-outfit font-black text-2xl text-amber-600 mt-1">₹{{ number_format($pendingAmount,0) }}</p></div>
  </div>

  {{-- Month breakdown --}}
  <div class="grid md:grid-cols-2 gap-4">
    <div class="card p-5">
      <h3 class="font-outfit font-black text-slate-900 text-sm mb-3"><i class="fa-solid fa-calendar text-emerald-600"></i> This Month</h3>
      <div class="flex justify-between text-xs py-2 border-b border-green-50"><span class="text-slate-500 font-bold">Income</span><span class="font-black text-emerald-700">+₹{{ number_format($monthlyIncome,0) }}</span></div>
      <div class="flex justify-between text-xs py-2 border-b border-green-50"><span class="text-slate-500 font-bold">Expenses</span><span class="font-black text-rose-700">−₹{{ number_format($monthlyExpenses,0) }}</span></div>
      <div class="flex justify-between text-xs py-2"><span class="text-slate-500 font-bold">Net</span><span class="font-black {{ $monthlyIncome-$monthlyExpenses>=0?'text-emerald-700':'text-rose-700' }}">{{ $monthlyIncome-$monthlyExpenses>=0?'+':'' }}₹{{ number_format($monthlyIncome-$monthlyExpenses,0) }}</span></div>
    </div>
    <div class="card p-5">
      <h3 class="font-outfit font-black text-slate-900 text-sm mb-3"><i class="fa-solid fa-chart-pie text-emerald-600"></i> Category Totals</h3>
      <div class="flex justify-between text-xs py-2 border-b border-green-50"><span class="text-slate-500 font-bold">Client Income</span><span class="font-black text-emerald-700">₹{{ number_format($clientIncome,0) }}</span></div>
      <div class="flex justify-between text-xs py-2 border-b border-green-50"><span class="text-slate-500 font-bold">Salary Payouts</span><span class="font-black text-rose-700">₹{{ number_format($salaryExpenses,0) }}</span></div>
      <div class="flex justify-between text-xs py-2"><span class="text-slate-500 font-bold">Accounts</span><span class="font-black text-slate-700">{{ $accounts->count() }}</span></div>
    </div>
  </div>

  {{-- Accounts table --}}
  <div class="card rounded-2xl overflow-hidden">
    <div class="p-4 border-b border-green-100"><h3 class="font-outfit font-black text-slate-900 text-sm"><i class="fa-solid fa-building-columns text-emerald-600"></i> Account Balances</h3></div>
    <div class="overflow-x-auto"><table class="fin-table w-full text-left">
      <thead><tr><th>Account</th><th>Type</th><th>Number</th><th class="text-right">Balance</th></tr></thead>
      <tbody>
        @foreach($accounts as $a)
        <tr><td class="font-bold">{{ $a->name }}</td><td>{{ ucfirst($a->type) }}</td><td class="font-mono text-[11px] text-slate-500">{{ $a->account_number }}</td><td class="text-right font-outfit font-black {{ $a->balance>0?'text-emerald-700':'text-slate-400' }}">₹{{ number_format($a->balance,0) }}</td></tr>
        @endforeach
      </tbody>
    </table></div>
  </div>

  {{-- Recent transactions --}}
  <div class="card rounded-2xl overflow-hidden">
    <div class="p-4 border-b border-green-100"><h3 class="font-outfit font-black text-slate-900 text-sm"><i class="fa-solid fa-clock-rotate-left text-emerald-600"></i> Recent Transactions</h3></div>
    <div class="overflow-x-auto"><table class="fin-table w-full text-left">
      <thead><tr><th>Code</th><th>Date</th><th>Sender → Receiver</th><th>Amount</th><th>Status</th></tr></thead>
      <tbody>
        @forelse($recentTransactions as $t)
        <tr>
          <td class="font-mono text-amber-700 text-[11px] font-bold">{{ $t->transaction_code }}</td>
          <td class="text-[11px]">{{ $t->created_at->format('d M Y') }}</td>
          <td class="text-[11px]"><div class="truncate max-w-[180px]">{{ $t->sender_name }}</div><div class="text-slate-400 text-[10px] truncate max-w-[180px]">→ {{ $t->receiver_name }}</div></td>
          <td class="font-outfit font-black {{ $t->flow_type==='income'?'text-emerald-700':'text-rose-700' }}">{{ $t->flow_type==='income'?'+':'−' }}₹{{ number_format($t->amount,2) }}</td>
          <td><span class="badge {{ $t->status==='completed'?'badge-green':'badge-rose' }}">{{ ucfirst($t->status) }}</span></td>
        </tr>
        @empty
        <tr><td colspan="5" class="py-8 text-center text-slate-400">No transactions.</td></tr>
        @endforelse
      </tbody>
    </table></div>
  </div>

  <p class="text-center text-[10px] text-slate-400 no-print">Report generated automatically from live Finance Vault data.</p>
</div>
</body>
</html>
