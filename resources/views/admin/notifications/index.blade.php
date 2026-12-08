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
                <button id="auto-send-btn" onclick="autoSendNotification()"
                        class="flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-white text-indigo-700 font-bold text-sm hover:bg-indigo-50 transition shadow-md flex-shrink-0">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> Auto-Send to Random User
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

    {{-- Auto-send result --}}
    <div id="auto-result" class="hidden"></div>

    {{-- How it works info box --}}
    <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-200 flex items-start gap-3">
        <i class="fa-solid fa-circle-info text-indigo-500 mt-0.5 flex-shrink-0"></i>
        <div>
            <p class="text-indigo-800 text-xs font-bold">Automatic Notification System</p>
            <p class="text-indigo-600 text-[11px] mt-0.5">
                Clicking <strong>Auto-Send</strong> picks a random student and sends them a motivational or informational notification automatically. No manual input needed.
            </p>
        </div>
    </div>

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
                            @php
                                $colors = ['emerald'=>'#059669','blue'=>'#2563eb','amber'=>'#d97706','rose'=>'#e11d48','teal'=>'#0d9488','purple'=>'#7c3aed'];
                                $bg = $colors[$n->color] ?? '#6366f1';
                            @endphp
                            <div style="background:{{ $bg }};width:2rem;height:2rem;border-radius:.75rem;display:flex;align-items:center;justify-content:center;">
                                <i class="fa-solid {{ $n->icon }} text-white text-[11px]"></i>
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

@push('scripts')
<script>
async function autoSendNotification() {
    const btn    = document.getElementById('auto-send-btn');
    const result = document.getElementById('auto-result');

    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending...';
    result.classList.add('hidden');

    try {
        const res  = await fetch('{{ route("admin.notifications.auto-send") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({}),
        });
        const json = await res.json();

        result.className = json.ok
            ? 'p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm flex items-center gap-2 font-semibold'
            : 'p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm flex items-center gap-2 font-semibold';

        const icon = json.ok
            ? '<i class="fa-solid fa-circle-check flex-shrink-0"></i>'
            : '<i class="fa-solid fa-circle-exclamation flex-shrink-0"></i>';

        result.innerHTML = icon + ' ' + json.message
            + (json.ok && json.title ? ' &nbsp;·&nbsp; <span class="font-normal opacity-70">' + json.title + '</span>' : '');
        result.classList.remove('hidden');

        if (json.ok) {
            setTimeout(() => window.location.reload(), 1800);
        }
    } catch(e) {
        result.className = 'p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm';
        result.innerHTML = '<i class="fa-solid fa-circle-exclamation mr-2"></i>Error: ' + e.message;
        result.classList.remove('hidden');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-wand-magic-sparkles"></i> Auto-Send to Random User';
    }
}
</script>
@endpush
@endsection
