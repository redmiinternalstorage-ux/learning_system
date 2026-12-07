@extends('admin.layout')
@section('title','Staff Management')
@section('page-title','Staff Management')

@section('content')
<div class="space-y-5">

  {{-- Stats --}}
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    @foreach([
      ['fa-user-tie','fuchsia',$stats['total'],'Total Staff','All staff accounts'],
      ['fa-circle-check','emerald',$stats['active'],'Active','Can access portal'],
      ['fa-ban','rose',$stats['blocked'],'Blocked','Access restricted'],
      ['fa-indian-rupee-sign','amber',number_format($stats['total_salary'],0),'Monthly Payroll','Combined salaries'],
    ] as [$icon,$color,$val,$label,$sub])
    <div class="glass rounded-2xl p-5 stat-lift">
      <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-xl bg-{{ $color }}-50 dark:bg-{{ $color }}-950/20 flex items-center justify-center text-{{ $color }}-500 text-lg">
          <i class="fa-solid {{ $icon }}"></i>
        </div>
        <div>
          <p class="text-2xl font-black text-{{ $color }}-500 font-outfit">{{ $val }}</p>
          <p class="text-slate-500 dark:text-slate-400 text-[10px] font-bold uppercase tracking-wider">{{ $label }}</p>
          <p class="text-slate-400 text-[9px] mt-0.5">{{ $sub }}</p>
        </div>
      </div>
    </div>
    @endforeach
  </div>

  {{-- Info box --}}
  <div class="p-4 rounded-2xl bg-indigo-50 dark:bg-indigo-950/20 border border-indigo-200 dark:border-indigo-900/30 text-indigo-700 dark:text-indigo-300 text-xs flex items-start gap-3">
    <i class="fa-solid fa-circle-info mt-0.5 flex-shrink-0 text-indigo-500"></i>
    <div class="space-y-0.5">
      <p><strong>Staff Login:</strong> Staff members login at <code class="bg-indigo-100 dark:bg-indigo-900/40 px-1.5 py-0.5 rounded font-mono text-[11px]">/login</code> using their <strong>email & password</strong> assigned during account creation.</p>
      <p><strong>Staff Portal:</strong> After login, staff access the Staff Portal via the department selector. Only accounts with <code class="bg-indigo-100 dark:bg-indigo-900/40 px-1.5 py-0.5 rounded font-mono text-[11px]">role=staff</code> can enter the Staff Portal.</p>
      <p><strong>Salary:</strong> Finance Department manages salary payouts. Staff see their earnings in the Staff Portal.</p>
    </div>
  </div>

  {{-- Search + Add button --}}
  <div class="flex items-center gap-3 flex-wrap">
    <form method="GET" class="flex gap-2 flex-1 min-w-48">
      <div class="relative flex-1">
        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Search by name, email, position…" class="inp text-xs pl-9">
      </div>
      <button type="submit" class="btn-primary text-xs px-4 py-2">Search</button>
      @if(request('search'))
      <a href="{{ route('admin.staff.index') }}" class="btn-secondary text-xs px-3 py-2"><i class="fa-solid fa-xmark"></i></a>
      @endif
    </form>
    <a href="{{ route('admin.staff.create') }}" class="btn-primary text-xs flex items-center gap-2">
      <i class="fa-solid fa-user-plus"></i> Add Staff Member
    </a>
  </div>

  {{-- Table --}}
  <div class="glass rounded-2xl overflow-hidden">
    @if($staff->isEmpty())
    <div class="py-16 text-center">
      <div class="w-14 h-14 rounded-2xl bg-fuchsia-50 dark:bg-fuchsia-950/20 flex items-center justify-center mx-auto mb-3">
        <i class="fa-solid fa-user-tie text-2xl text-fuchsia-300 dark:text-fuchsia-700"></i>
      </div>
      <p class="text-slate-400 text-sm font-semibold mb-1">No staff members yet</p>
      <p class="text-slate-500 text-xs mb-4">Create staff accounts — they can immediately login at <strong>/login</strong></p>
      <a href="{{ route('admin.staff.create') }}" class="btn-primary text-xs px-5 py-2 inline-flex items-center gap-2">
        <i class="fa-solid fa-user-plus"></i> Add First Staff Member
      </a>
    </div>
    @else
    <div class="overflow-x-auto">
      <table class="w-full admin-table">
        <thead>
          <tr>
            <th>Staff Member</th>
            <th>Position</th>
            <th>Salary</th>
            <th>Login Credentials</th>
            <th>Joined</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($staff as $s)
          <tr>
            <td>
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-fuchsia-400 to-purple-600 flex items-center justify-center text-white font-bold text-sm flex-shrink-0 shadow-sm">
                  {{ strtoupper(substr($s->name,0,1)) }}
                </div>
                <div>
                  <p class="font-bold text-slate-700 dark:text-slate-200 text-xs">{{ $s->name }}</p>
                  <p class="text-[10px] text-slate-400">{{ $s->email }}</p>
                </div>
              </div>
            </td>
            <td>
              <span class="text-xs text-slate-600 dark:text-slate-300 font-medium">{{ $s->position ?? '—' }}</span>
            </td>
            <td>
              @if($s->salary)
              <div>
                <p class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ $s->salary_currency }} {{ number_format($s->salary,0) }}</p>
                <p class="text-[10px] text-slate-400">/ {{ $s->salary_cycle }}</p>
              </div>
              @else
              <span class="text-[10px] text-slate-400 italic">Not set</span>
              @endif
            </td>
            <td>
              <div class="text-[10px] text-slate-400 space-y-0.5">
                <p class="font-mono bg-slate-100 dark:bg-white/5 px-1.5 py-0.5 rounded text-[9px] truncate max-w-[140px]">{{ $s->email }}</p>
                <p class="text-emerald-600 dark:text-emerald-400 font-semibold flex items-center gap-1">
                  <i class="fa-solid fa-link text-[8px]"></i> Login at /login
                </p>
              </div>
            </td>
            <td class="text-[10px] text-slate-400">
              {{ $s->joining_date ? $s->joining_date->format('d M Y') : '—' }}
            </td>
            <td>
              <span class="badge {{ $s->is_blocked ? 'badge-rose' : 'badge-emerald' }}">
                <i class="fa-solid {{ $s->is_blocked ? 'fa-ban' : 'fa-circle-check' }} text-[8px]"></i>
                {{ $s->is_blocked ? 'Blocked' : 'Active' }}
              </span>
            </td>
            <td>
              <div class="flex items-center gap-1.5 flex-wrap">
                <a href="{{ route('admin.staff.show',$s) }}"
                   class="flex items-center gap-1 px-2.5 py-1.5 rounded-xl text-[10px] font-bold bg-slate-100 dark:bg-white/5 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-white/10 transition border border-slate-200 dark:border-white/10">
                  <i class="fa-solid fa-eye text-[9px]"></i> View
                </a>
                <a href="{{ route('admin.staff.edit',$s) }}"
                   class="flex items-center gap-1 px-2.5 py-1.5 rounded-xl text-[10px] font-bold bg-fuchsia-50 dark:bg-fuchsia-950/20 text-fuchsia-600 dark:text-fuchsia-400 hover:bg-fuchsia-100 transition border border-fuchsia-200 dark:border-fuchsia-900/30">
                  <i class="fa-solid fa-pen text-[9px]"></i> Edit
                </a>
                @if(Auth::user()->isAdmin())
                <a href="{{ route('finance.staff',$s) }}"
                   class="flex items-center gap-1 px-2.5 py-1.5 rounded-xl text-[10px] font-bold bg-amber-50 dark:bg-amber-950/20 text-amber-600 dark:text-amber-400 hover:bg-amber-100 transition border border-amber-200 dark:border-amber-900/30">
                  <i class="fa-solid fa-building-columns text-[9px]"></i> Finance
                </a>
                @endif
                <form method="POST" action="{{ route('admin.staff.toggle-block',$s) }}">
                  @csrf
                  <button type="submit"
                    class="flex items-center gap-1 px-2.5 py-1.5 rounded-xl text-[10px] font-bold border transition
                      {{ $s->is_blocked
                        ? 'bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 border-emerald-200 dark:border-emerald-900/30'
                        : 'bg-amber-50 dark:bg-amber-950/20 text-amber-600 dark:text-amber-400 border-amber-200 dark:border-amber-900/30' }}">
                    <i class="fa-solid {{ $s->is_blocked ? 'fa-lock-open' : 'fa-ban' }} text-[9px]"></i>
                    {{ $s->is_blocked ? 'Unblock' : 'Block' }}
                  </button>
                </form>
                <form method="POST" action="{{ route('admin.staff.destroy',$s) }}"
                      onsubmit="return confirm('Delete {{ addslashes($s->name) }}? This cannot be undone.')">
                  @csrf @method('DELETE')
                  <button type="submit"
                    class="flex items-center gap-1 px-2.5 py-1.5 rounded-xl text-[10px] font-bold bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-900/30 hover:bg-rose-100 transition">
                    <i class="fa-solid fa-trash text-[9px]"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @if($staff->hasPages())
    <div class="px-6 py-4 border-t border-slate-100 dark:border-white/5">
      {{ $staff->links() }}
    </div>
    @endif
    @endif
  </div>

</div>
@endsection
