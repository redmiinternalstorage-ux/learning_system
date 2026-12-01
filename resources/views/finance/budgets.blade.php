<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Budget Management — Finance Vault</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Outfit:wght:700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
body{font-family:'Plus Jakarta Sans',sans-serif;background:#f0fdf4;color:#0f172a;min-height:100vh;}
.font-outfit{font-family:'Outfit',sans-serif;}
.card{background:#fff;border:1.5px solid #d1fae5;border-radius:1.25rem;box-shadow:0 4px 20px -4px rgba(5,150,105,.08);}
.grad-green{background:linear-gradient(135deg,#059669,#0d9488);}
.prog-bar{height:10px;border-radius:9999px;background:#d1fae5;overflow:hidden;}
.prog-fill{height:100%;border-radius:9999px;}
</style>
</head>
<body class="p-4 md:p-8">
<div class="max-w-5xl mx-auto space-y-5">

  <div class="flex items-center justify-between flex-wrap gap-3">
    <a href="{{ route('finance.dashboard') }}" class="flex items-center gap-2 text-xs font-bold text-emerald-700 hover:text-emerald-800">
      <i class="fa-solid fa-arrow-left"></i> Finance Dashboard
    </a>
    <span class="text-[10px] font-bold text-emerald-700 bg-green-50 px-3 py-1.5 rounded-xl border border-green-200 uppercase tracking-wider">Budget Overview</span>
  </div>

  <div class="card p-6 rounded-3xl" style="background:linear-gradient(135deg,#059669,#0d9488);border:none;color:#fff;">
    <h1 class="font-outfit font-black text-2xl">Budget Management</h1>
    <p class="text-green-100 text-xs mt-1">Opening capital ₹{{ number_format($openingBal,0) }} · Current balance ₹{{ number_format($remainingBudget,2) }}</p>
  </div>

  <div class="card p-6">
    <div class="flex items-center justify-between mb-3">
      <h3 class="font-outfit font-black text-slate-900 text-sm"><i class="fa-solid fa-chart-pie text-emerald-600"></i> Budget Utilization</h3>
      <span class="text-xs font-black {{ $usedPercent>80?'text-rose-600':($usedPercent>50?'text-amber-600':'text-emerald-600') }}">{{ $usedPercent }}% used</span>
    </div>
    <div class="prog-bar mb-3">
      <div class="prog-fill {{ $usedPercent>80?'background:linear-gradient(90deg,#e11d48,#be123c)':($usedPercent>50?'background:linear-gradient(90deg,#d97706,#b45309)':'background:linear-gradient(90deg,#059669,#0d9488)') }}" style="width:{{ $usedPercent }}%;{{ $usedPercent>80?'background:linear-gradient(90deg,#e11d48,#be123c)':($usedPercent>50?'background:linear-gradient(90deg,#d97706,#b45309)':'background:linear-gradient(90deg,#059669,#0d9488)') }}"></div>
    </div>
    <div class="grid grid-cols-3 gap-3 text-center text-xs">
      <div><p class="text-slate-500 font-bold text-[9px] uppercase tracking-wider">Total Income</p><p class="font-outfit font-black text-emerald-700 text-lg">₹{{ number_format($totalIncome,0) }}</p></div>
      <div><p class="text-slate-500 font-bold text-[9px] uppercase tracking-wider">Total Spent</p><p class="font-outfit font-black text-rose-700 text-lg">₹{{ number_format($totalExpenses,0) }}</p></div>
      <div><p class="text-slate-500 font-bold text-[9px] uppercase tracking-wider">Remaining</p><p class="font-outfit font-black text-emerald-700 text-lg">₹{{ number_format($remainingBudget,0) }}</p></div>
    </div>
  </div>

  <div class="card rounded-2xl overflow-hidden">
    <div class="p-4 border-b border-green-100"><h3 class="font-outfit font-black text-slate-900 text-sm"><i class="fa-solid fa-building-columns text-emerald-600"></i> Department Budgets</h3></div>
    <div class="p-4 grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
      @foreach($accounts->where('type','department') as $d)
      <div class="p-4 rounded-xl bg-green-50 border border-green-200">
        <p class="text-[10px] font-black text-slate-700 uppercase">{{ $d->name }}</p>
        <p class="font-outfit font-black text-xl text-emerald-700 mt-1">₹{{ number_format($d->balance,0) }}</p>
      </div>
      @endforeach
    </div>
  </div>

</div>
</body>
</html>
