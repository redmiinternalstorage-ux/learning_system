@extends('admin.layout')
@section('title','Notifications')
@section('page-title','Push Notifications')

@section('content')
<div class="space-y-5">

    {{-- Header --}}
    <div class="rounded-3xl p-6 text-white relative overflow-hidden" style="background:linear-gradient(135deg,#4f46e5,#7c3aed)">
        <div class="absolute right-0 top-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/3 translate-x-1/3 pointer-events-none"></div>
        <div class="relative z-10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <i class="fa-solid fa-bell text-indigo-200 text-sm"></i>
                    <span class="text-indigo-200 text-[10px] font-black uppercase tracking-widest">Notification Center</span>
                </div>
                <h2 class="text-2xl font-black font-outfit">Push Notifications</h2>
                <div class="flex items-center gap-4 mt-2 text-sm">
                    <span class="text-indigo-200">Total: <span class="text-white font-bold">{{ $stats['total'] }}</span></span>
                    <span class="text-indigo-200">Unread: <span class="text-amber-300 font-bold">{{ $stats['unread'] }}</span></span>
                    <span class="text-indigo-200">Today: <span class="text-emerald-300 font-bold">{{ $stats['today'] }}</span></span>
                </div>
            </div>
            <div class="flex gap-2">
                <button onclick="document.getElementById('send-modal').classList.remove('hidden')"
                        class="flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-white text-indigo-700 font-bold text-sm hover:bg-indigo-50 transition shadow-md flex-shrink-0">
                    <i class="fa-solid fa-paper-plane"></i> Send Notification
                </button>
            </div>
        </div>
    </div>

    {{-- Flash --}}
    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm flex items-center gap-2">
        <i class="fa-solid fa-circle-check text-emerald-500 flex-shrink-0"></i> {{ session('success') }}
    </div>
    @endif

    {{-- Recent Notifications list --}}
    <div class="glass rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-extrabold text-slate-800 text-sm font-outfit">Sent Notifications</h3>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">{{ $recent->total() }} total</p>
            </div>
            <form method="POST" action="{{ route('admin.notifications.clear') }}" onsubmit="return confirm('Delete all notifications?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-[11px] font-bold text-rose-500 hover:text-rose-700 transition">
                    <i class="fa-solid fa-trash-can mr-1"></i> Clear All
                </button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table w-full">
                <thead>
                    <tr>
                        <th class="text-left">Type</th>
                        <th class="text-left">Title / Message</th>
                        <th class="text-left">Recipient</th>
                        <th class="text-left">Status</th>
                        <th class="text-left">Sent</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent as $n)
                    <tr>
                        <td>
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs text-white shadow-sm"
                                 style="background:var(--tw-gradient-from,#059669);"
                                 class="bg-{{ $n->color }}-500">
                                @php
                                    $colors = ['emerald'=>'#059669','blue'=>'#2563eb','amber'=>'#d97706','rose'=>'#e11d48','teal'=>'#0d9488','purple'=>'#7c3aed'];
                                    $bg = $colors[$n->color] ?? '#6366f1';
                                @endphp
                                <div style="background:{{ $bg }};width:2rem;height:2rem;border-radius:.75rem;display:flex;align-items:center;justify-content:center;">
                                    <i class="fa-solid {{ $n->icon }} text-white text-[11px]"></i>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p class="font-bold text-slate-800 text-xs">{{ $n->title }}</p>
                            <p class="text-[11px] text-slate-400 mt-0.5 max-w-xs truncate">{{ $n->message }}</p>
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-indigo-500 to-violet-600 text-white flex items-center justify-center text-[10px] font-bold">
                                    {{ strtoupper(substr($n->user->name ?? '?', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-700">{{ $n->user->name ?? 'Unknown' }}</p>
                                    <p class="text-[10px] text-slate-400">{{ $n->user->role ?? '' }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($n->is_read)
                            <span class="badge badge-green">Read</span>
                            @else
                            <span class="badge badge-amber">Unread</span>
                            @endif
                        </td>
                        <td class="text-slate-400 text-xs">
                            <p>{{ $n->created_at->format('d M Y') }}</p>
                            <p class="text-[10px]">{{ $n->created_at->format('h:i A') }}</p>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-14 text-center">
                            <i class="fa-solid fa-bell-slash text-3xl text-slate-200 mb-3 block"></i>
                            <p class="text-slate-400 text-xs">No notifications sent yet.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($recent->hasPages())
        <div class="px-5 py-4 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-slate-500 bg-slate-50">
            <span>{{ $recent->firstItem() }}–{{ $recent->lastItem() }} of {{ $recent->total() }}</span>
            <div class="flex gap-2">
                @if(!$recent->onFirstPage())
                <a href="{{ $recent->previousPageUrl() }}" class="px-3 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-100 transition">← Prev</a>
                @endif
                @if($recent->hasMorePages())
                <a href="{{ $recent->nextPageUrl() }}" class="px-3 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-100 transition">Next →</a>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Send Notification Modal --}}
<div id="send-modal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg p-6 space-y-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-white">
                    <i class="fa-solid fa-paper-plane text-sm"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-800 text-base font-outfit">Send Notification</h3>
                    <p class="text-slate-400 text-[11px]">Push message to users</p>
                </div>
            </div>
            <button onclick="document.getElementById('send-modal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <div id="send-result" class="hidden"></div>

        <form id="notif-form" class="space-y-4">
            @csrf
            {{-- Target --}}
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Send To</label>
                <div class="flex gap-2 flex-wrap">
                    @foreach([['all','All Users','fa-users'],['role','By Role','fa-user-tag'],['users','Specific Users','fa-user']] as [$v,$l,$ic])
                    <label class="flex items-center gap-2 cursor-pointer px-3 py-2 rounded-xl border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50 transition has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50">
                        <input type="radio" name="target" value="{{ $v }}" class="accent-indigo-600" {{ $v==='all'?'checked':'' }} onchange="toggleTarget(this.value)">
                        <i class="fa-solid {{ $ic }} text-indigo-500 text-xs"></i>
                        <span class="text-xs font-bold text-slate-700">{{ $l }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Role selector --}}
            <div id="role-select" class="hidden">
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Role</label>
                <select name="role" class="inp text-xs">
                    @foreach(['student'=>'Students','instructor'=>'Instructors','staff'=>'Staff','finance'=>'Finance'] as $v=>$l)
                    <option value="{{ $v }}">{{ $l }}</option>
                    @endforeach
                </select>
            </div>

            {{-- User multi-select --}}
            <div id="users-select" class="hidden">
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Select Users</label>
                <select name="user_ids[]" multiple class="inp text-xs" style="height:120px">
                    @foreach($users as $u)
                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->role }})</option>
                    @endforeach
                </select>
                <p class="text-[10px] text-slate-400 mt-1">Hold Ctrl/Cmd to select multiple</p>
            </div>

            {{-- Type --}}
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Type</label>
                <div class="flex gap-2 flex-wrap">
                    @foreach(\App\Models\UserNotification::$types as $k=>$cfg)
                    <label class="flex items-center gap-1.5 cursor-pointer px-2.5 py-1.5 rounded-xl border border-slate-200 hover:border-slate-300 transition text-[11px] font-bold has-[:checked]:border-indigo-400 has-[:checked]:bg-indigo-50">
                        <input type="radio" name="type" value="{{ $k }}" class="accent-indigo-600" {{ $k==='info'?'checked':'' }}>
                        <i class="fa-solid {{ $cfg['icon'] }} text-[10px]"></i>
                        {{ $cfg['label'] }}
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Title --}}
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Title</label>
                <input type="text" name="title" required maxlength="100" class="inp text-xs" placeholder="Notification title...">
            </div>

            {{-- Message --}}
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Message</label>
                <textarea name="message" required maxlength="500" rows="3" class="inp text-xs resize-none" placeholder="Your message..."></textarea>
            </div>

            {{-- Link --}}
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Action Link <span class="text-slate-400 font-normal">(optional)</span></label>
                <input type="url" name="link" class="inp text-xs" placeholder="https://...">
            </div>

            <div class="flex gap-2 pt-2">
                <button type="button" onclick="sendNotification()"
                        class="btn-primary flex-1 text-xs" id="send-btn">
                    <i class="fa-solid fa-paper-plane"></i> Send Notification
                </button>
                <button type="button" onclick="document.getElementById('send-modal').classList.add('hidden')"
                        class="btn-secondary text-xs px-4">Cancel</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function toggleTarget(val) {
    document.getElementById('role-select').classList.toggle('hidden', val !== 'role');
    document.getElementById('users-select').classList.toggle('hidden', val !== 'users');
}

async function sendNotification() {
    const form   = document.getElementById('notif-form');
    const btn    = document.getElementById('send-btn');
    const result = document.getElementById('send-result');
    const data   = new FormData(form);
    const obj    = {};
    data.forEach((v, k) => {
        if (k === 'user_ids[]') {
            if (!obj['user_ids']) obj['user_ids'] = [];
            obj['user_ids'].push(v);
        } else { obj[k] = v; }
    });
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending...';
    result.classList.add('hidden');

    try {
        const res  = await fetch('{{ route("admin.notifications.send") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' },
            body: JSON.stringify(obj),
        });
        const json = await res.json();
        result.className = json.ok
            ? 'p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold'
            : 'p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold';
        result.textContent = json.message;
        result.classList.remove('hidden');
        if (json.ok) { form.reset(); setTimeout(() => window.location.reload(), 1500); }
    } catch(e) {
        result.className = 'p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs';
        result.textContent = 'Error: ' + e.message;
        result.classList.remove('hidden');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Send Notification';
    }
}
</script>
@endpush
@endsection
