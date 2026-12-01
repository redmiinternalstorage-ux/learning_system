@extends('admin.layout')
@section('title','Add Staff Member')
@section('page-title','Add Staff Member')

@section('content')
<div class="max-w-2xl space-y-5">

  <a href="{{ route('admin.staff.index') }}" class="btn-secondary text-xs px-4 py-2 inline-flex">
    <i class="fa-solid fa-arrow-left"></i> Back to Staff
  </a>

  {{-- How staff login info box --}}
  <div class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/20 border border-emerald-200 dark:border-emerald-900/30 text-emerald-700 dark:text-emerald-300 text-xs">
    <div class="flex items-start gap-3">
      <i class="fa-solid fa-circle-info mt-0.5 text-emerald-500 flex-shrink-0"></i>
      <div class="space-y-1">
        <p class="font-bold text-sm">Staff Login Instructions</p>
        <p>After creating the account, the staff member can immediately login at <strong class="font-mono bg-emerald-100 dark:bg-emerald-900/40 px-1.5 rounded">/login</strong> using their <strong>email address</strong> and the <strong>password</strong> you set below.</p>
        <p>Once logged in, they select the <strong>Staff Portal</strong> from the department selector to access their dashboard.</p>
      </div>
    </div>
  </div>

  <div class="glass rounded-2xl p-6">
    <div class="flex items-center gap-3 mb-6">
      <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-fuchsia-500 to-purple-600 flex items-center justify-center text-white shadow-lg shadow-fuchsia-500/30">
        <i class="fa-solid fa-user-plus text-xl"></i>
      </div>
      <div>
        <h2 class="font-extrabold text-slate-800 dark:text-slate-100 text-lg font-outfit">Create Staff Account</h2>
        <p class="text-slate-400 text-xs mt-0.5">Staff can login immediately after creation</p>
      </div>
    </div>

    <form method="POST" action="{{ route('admin.staff.store') }}" class="space-y-5" id="createStaffForm">
      @csrf

      {{-- Account Details --}}
      <div class="p-4 rounded-xl bg-slate-50 dark:bg-white/[.03] border border-slate-200 dark:border-white/[.07]">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Account Details</p>
        <div class="grid sm:grid-cols-2 gap-4">
          <div class="sm:col-span-2">
            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-1.5">Full Name <span class="text-rose-400">*</span></label>
            <input type="text" name="name" value="{{ old('name') }}" required maxlength="255" placeholder="e.g. Rahul Sharma" class="inp text-sm">
            @error('name')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-1.5">Email Address <span class="text-rose-400">*</span></label>
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="staff@example.com" class="inp text-sm">
            @error('email')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-1.5">Position / Role</label>
            <input type="text" name="position" value="{{ old('position') }}" placeholder="e.g. Support Executive" class="inp text-sm">
          </div>
          <div>
            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-1.5">Password <span class="text-rose-400">*</span></label>
            <div class="relative">
              <input type="password" name="password" id="staffPassword" required minlength="8" placeholder="Min. 8 characters" class="inp text-sm pr-10" oninput="checkStrength(this.value)">
              <button type="button" onclick="togglePwd('staffPassword')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-eye text-sm" id="eyeIcon"></i>
              </button>
            </div>
            <!-- Password strength -->
            <div class="mt-2 h-1.5 rounded-full bg-slate-200 dark:bg-white/10 overflow-hidden">
              <div id="strengthBar" class="h-full rounded-full transition-all duration-300 w-0"></div>
            </div>
            <p id="strengthText" class="text-[10px] mt-1 text-slate-400"></p>
            @error('password')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-1.5">Confirm Password <span class="text-rose-400">*</span></label>
            <input type="password" name="password_confirmation" required minlength="8" placeholder="Re-enter password" class="inp text-sm">
          </div>
          <div>
            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-1.5">Joining Date</label>
            <input type="date" name="joining_date" value="{{ old('joining_date', now()->toDateString()) }}" class="inp text-sm">
          </div>
        </div>
      </div>

      {{-- Salary Details --}}
      <div class="p-4 rounded-xl bg-slate-50 dark:bg-white/[.03] border border-slate-200 dark:border-white/[.07]">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Salary Configuration</p>
        <div class="grid sm:grid-cols-3 gap-4">
          <div class="sm:col-span-2">
            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-1.5">Base Salary Amount</label>
            <div class="relative">
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">₹</span>
              <input type="number" name="salary" value="{{ old('salary') }}" min="0" step="0.01" placeholder="e.g. 20000" class="inp text-sm pl-7">
            </div>
            @error('salary')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-1.5">Currency</label>
            <select name="salary_currency" class="inp text-sm">
              @foreach(['INR','USD','EUR','GBP','AED'] as $c)
              <option value="{{ $c }}" {{ old('salary_currency','INR')===$c?'selected':'' }}>{{ $c }}</option>
              @endforeach
            </select>
          </div>
          <div class="sm:col-span-3">
            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-1.5">Pay Cycle</label>
            <div class="grid grid-cols-4 gap-2">
              @foreach(['monthly'=>'Monthly','weekly'=>'Weekly','daily'=>'Daily','yearly'=>'Yearly'] as $k=>$v)
              <label class="cursor-pointer">
                <input type="radio" name="salary_cycle" value="{{ $k }}" {{ old('salary_cycle','monthly')===$k?'checked':'' }} class="sr-only peer">
                <div class="p-2 rounded-xl border text-center text-xs font-bold border-slate-200 dark:border-white/10 text-slate-500 dark:text-slate-400 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 dark:peer-checked:bg-emerald-950/20 peer-checked:text-emerald-600 dark:peer-checked:text-emerald-400 transition cursor-pointer">
                  {{ $v }}
                </div>
              </label>
              @endforeach
            </div>
          </div>
        </div>
        <div class="mt-4">
          <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-1.5">Internal Notes</label>
          <textarea name="staff_notes" rows="2" placeholder="Notes about this staff member (internal only)…" class="inp text-sm resize-none">{{ old('staff_notes') }}</textarea>
        </div>
      </div>

      {{-- Note about auto-login --}}
      <div class="p-4 rounded-xl bg-fuchsia-50 dark:bg-fuchsia-950/15 border border-fuchsia-200 dark:border-fuchsia-900/30 text-xs text-fuchsia-700 dark:text-fuchsia-300 flex items-start gap-3">
        <i class="fa-solid fa-wand-magic-sparkles mt-0.5 flex-shrink-0"></i>
        <div>
          <strong>Auto-Access Enabled:</strong> A welcome email will be sent automatically. The staff member can login at
          <strong>/login</strong> using their email and the password set above. No additional setup needed.
        </div>
      </div>

      <div class="flex gap-3 pt-1">
        <button type="submit" class="btn-primary text-xs flex items-center gap-2">
          <i class="fa-solid fa-user-plus"></i> Create Staff Account
        </button>
        <a href="{{ route('admin.staff.index') }}" class="btn-secondary text-xs">Cancel</a>
      </div>
    </form>
  </div>
</div>

<script>
function togglePwd(id){
  const f=document.getElementById(id);
  const icon=document.getElementById('eyeIcon');
  if(f.type==='password'){f.type='text';icon.className='fa-solid fa-eye-slash text-sm';}
  else{f.type='password';icon.className='fa-solid fa-eye text-sm';}
}
function checkStrength(val){
  const bar=document.getElementById('strengthBar');
  const txt=document.getElementById('strengthText');
  let score=0;
  if(val.length>=8)score++;
  if(/[A-Z]/.test(val))score++;
  if(/[0-9]/.test(val))score++;
  if(/[^A-Za-z0-9]/.test(val))score++;
  const levels=[
    {w:'0%',c:'',t:''},
    {w:'25%',c:'bg-rose-500',t:'Weak'},
    {w:'50%',c:'bg-amber-500',t:'Fair'},
    {w:'75%',c:'bg-sky-500',t:'Good'},
    {w:'100%',c:'bg-emerald-500',t:'Strong ✓'},
  ];
  const l=levels[score]||levels[0];
  bar.style.width=l.w;
  bar.className='h-full rounded-full transition-all duration-300 '+l.c;
  txt.textContent=l.t;
  txt.className='text-[10px] mt-1 '+(score<=1?'text-rose-400':score===2?'text-amber-400':score===3?'text-sky-400':'text-emerald-400');
}
</script>
@endsection
