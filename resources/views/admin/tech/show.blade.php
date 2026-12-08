@extends('admin.layout')
@section('title', 'Report #' . $report->id . ' — Tech Panel')
@section('page-title', 'Technical Report Investigation')

@section('content')
<div class="space-y-5">

    <div class="flex items-center justify-between flex-wrap gap-3">
        <a href="{{ request()->routeIs('staff.*') ? route('staff.tech.index') : route('admin.tech.index') }}" class="text-xs font-bold text-slate-500 hover:text-indigo-700 transition flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> All Reports
        </a>
        @php $st = \App\Models\TechnicalReport::$statuses[$report->status]; @endphp
        <span class="text-xs font-black uppercase tracking-wider px-3 py-1.5 rounded-full border {{ $st['badge'] }}">
            <i class="fa-solid {{ $st['icon'] }} text-[10px]"></i> {{ $st['label'] }}
        </span>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- ── Main column ── --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Report detail --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-center justify-between flex-wrap gap-2 mb-3">
                    <h2 class="text-lg font-extrabold text-slate-900 font-outfit leading-tight">
                        <span class="text-slate-400 text-xs font-black mr-2">#{{ $report->id }}</span>{{ $report->title }}
                    </h2>
                    <span class="text-[10px] font-black uppercase px-2.5 py-1 rounded-full border {{ \App\Models\TechnicalReport::$priorities[$report->priority]['badge'] }}">
                        {{ \App\Models\TechnicalReport::$priorities[$report->priority]['label'] }} Priority
                    </span>
                </div>

                {{-- Reporter info --}}
                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100 mb-4">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 text-white flex items-center justify-center text-xs font-black">
                        {{ strtoupper(substr($report->user->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold text-slate-800">{{ $report->user->name }}</p>
                        <p class="text-[10px] text-slate-500">{{ $report->user->email }}</p>
                    </div>
                    <span class="text-[10px] text-slate-400 font-semibold">{{ $report->created_at->setTimezone('Asia/Kolkata')->diffForHumans() }}</span>
                </div>

                <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $report->description }}</p>

                @if($report->screenshot_path)
                <div class="mt-5">
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">
                        <i class="fa-solid fa-image"></i> Screenshot Evidence
                    </p>
                    <a href="{{ asset('storage/' . $report->screenshot_path) }}" target="_blank"
                       class="block rounded-xl overflow-hidden border border-slate-200 hover:border-indigo-300 transition max-w-lg">
                        <img src="{{ asset('storage/' . $report->screenshot_path) }}" alt="Issue screenshot" class="w-full">
                    </a>
                </div>
                @endif
            </div>

            {{-- ── Status Update Panel ── --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h3 class="text-sm font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-arrows-rotate text-indigo-500"></i> Update Status
                </h3>

                <form method="POST" action="{{ request()->routeIs('staff.*') ? route('staff.tech.status', $report) : route('admin.tech.status', $report) }}" class="space-y-4">
                    @csrf
                    <div class="flex flex-wrap gap-2 mb-3">
                        @foreach(\App\Models\TechnicalReport::$statuses as $key => $s)
                        @php $allowed = \App\Models\TechnicalReport::canTransition($report->status, $key) && $key !== $report->status; @endphp
                        <label class="status-pill {{ $allowed ? 'cursor-pointer' : 'opacity-40 cursor-not-allowed' }}" data-status="{{ $key }}">
                            <input type="radio" name="status" value="{{ $key }}" {{ $allowed ? '' : 'disabled' }} onchange="updateStatusPreview('{{ $key }}')">
                            <span class="px-3.5 py-2 rounded-xl border text-[11px] font-black uppercase tracking-wider transition {{ $s['badge'] }}">
                                <i class="fa-solid {{ $s['icon'] }} text-[9px]"></i> {{ $s['label'] }}
                            </span>
                        </label>
                        @endforeach
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Note for User (optional, sent in notification &amp; email)</label>
                        <textarea name="note" maxlength="2000" rows="3" id="status-note"
                                  placeholder="e.g. We have identified the bug in the certificate module and are working on a fix."
                                  class="inp"></textarea>
                    </div>

                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white text-xs font-extrabold transition shadow-lg shadow-indigo-500/25">
                        <i class="fa-solid fa-bolt"></i> Update Status &amp; Notify User
                    </button>
                </form>

                {{-- Allowed transitions hint --}}
                <p class="text-[10px] text-slate-400 mt-3">
                    <i class="fa-solid fa-circle-info"></i>
                    Only valid transitions from current status ({{ $st['label'] }}) are enabled. User is notified instantly via notification + email.
                </p>
            </div>

            {{-- ── Investigation Notes ── --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h3 class="text-sm font-extrabold text-slate-900 mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-magnifying-glass text-slate-500"></i> Investigation Notes (Internal)
                </h3>
                <form method="POST" action="{{ request()->routeIs('staff.*') ? route('staff.tech.note', $report) : route('admin.tech.note', $report) }}" class="space-y-3">
                    @csrf
                    <textarea name="note" required maxlength="3000" rows="3" placeholder="Internal findings, root cause, debugging progress..." class="inp">{{ old('note', $report->admin_notes) }}</textarea>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition">
                        <i class="fa-solid fa-floppy-disk mr-1"></i> Save Note
                    </button>
                </form>
            </div>
        </div>

        {{-- ── Right sidebar ── --}}
        <div class="space-y-4">

            {{-- Assign --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-3">
                    <i class="fa-solid fa-user-plus"></i> Assign to Team Member
                </h3>
                <form method="POST" action="{{ request()->routeIs('staff.*') ? route('staff.tech.assign', $report) : route('admin.tech.assign', $report) }}" class="space-y-3">
                    @csrf
                    <select name="assigned_to" class="inp">
                        <option value="">— Unassigned —</option>
                        @foreach($techStaff as $member)
                        <option value="{{ $member->id }}" @selected($report->assigned_to === $member->id)>
                            {{ $member->name }} ({{ ucfirst($member->role) }})
                        </option>
                        @endforeach
                    </select>
                    <button type="submit" class="w-full py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                        <i class="fa-solid fa-check mr-1"></i> {{ $report->assigned_to ? 'Reassign' : 'Assign' }}
                    </button>
                </form>
            </div>

            {{-- Meta info --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-3">Timeline Data</h3>
                <div class="space-y-2.5 text-xs">
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500 font-semibold">Submitted</span>
                        <span class="text-slate-800 font-bold">{{ $report->created_at->setTimezone('Asia/Kolkata')->format('d M, h:i A') }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500 font-semibold">Started</span>
                        <span class="text-slate-800 font-bold">{{ $report->started_at ? $report->started_at->setTimezone('Asia/Kolkata')->format('d M, h:i A') : '—' }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500 font-semibold">Solved</span>
                        <span class="font-bold {{ $report->solved_at ? 'text-emerald-600' : 'text-slate-400' }}">{{ $report->solved_at ? $report->solved_at->setTimezone('Asia/Kolkata')->format('d M, h:i A') : '—' }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500 font-semibold">Device / Browser</span>
                        <span class="text-slate-800 font-bold">{{ ($report->device_type ? ucfirst($report->device_type) : '—') . ' / ' . ($report->browser ?: '—') }}</span>
                    </div>
                    @if($report->page_url)
                    <div>
                        <span class="text-slate-500 font-semibold block mb-1">Page URL</span>
                        <a href="{{ $report->page_url }}" target="_blank" class="text-indigo-600 font-bold text-[11px] break-all hover:underline">{{ $report->page_url }}</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ── Full History Timeline ── --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h3 class="text-sm font-extrabold text-slate-900 mb-5 flex items-center gap-2">
            <i class="fa-solid fa-timeline text-indigo-500"></i> Complete Issue History
        </h3>
        <div class="space-y-0">
            @forelse($report->updatesLog->sortBy('created_at') as $u)
            @php
                $newCfg = \App\Models\TechnicalReport::$statuses[$u->new_status] ?? null;
                $lineColor = $newCfg['color'] === 'emerald' ? '#059669' : ($newCfg['color'] === 'rose' ? '#e11d48' : ($newCfg['color'] === 'amber' ? '#d97706' : ($newCfg['color'] === 'violet' ? '#7c3aed' : '#2563eb')));
            @endphp
            <div class="flex gap-3 relative pb-5 last:pb-0">
                <div class="flex flex-col items-center flex-shrink-0">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold border-4 border-white shadow"
                         style="background: {{ $lineColor }}">
                        <i class="fa-solid {{ $newCfg['icon'] ?? 'fa-comment' }} text-[10px]"></i>
                    </div>
                    @if(!$loop->last)<div class="w-0.5 flex-1 bg-slate-100 absolute top-8 bottom-0 left-[15px]"></div>@endif
                </div>
                <div class="flex-1 min-w-0 pt-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-xs font-extrabold text-slate-800">
                            @if($u->old_status !== null && $u->old_status !== $u->new_status)
                                {{ \App\Models\TechnicalReport::$statuses[$u->old_status]['label'] ?? ucfirst($u->old_status) }}
                                <i class="fa-solid fa-arrow-right text-[8px] text-slate-300 mx-0.5"></i>
                            @endif
                            {{ $newCfg['label'] ?? 'Update' }}
                        </span>
                        <span class="text-[10px] text-slate-400 font-semibold">{{ $u->created_at->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') }} IST</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed mt-1">{{ $u->note }}</p>
                    @if($u->changedBy)
                    <p class="text-[9px] text-slate-400 mt-1">
                        <i class="fa-solid fa-user-shield text-[8px]"></i> {{ $u->changedBy->name }} • {{ $u->changedBy->id === $report->user_id ? 'Reporter' : 'Technical Team' }}
                    </p>
                    @endif
                </div>
            </div>
            @empty
            <p class="text-xs text-slate-400 text-center py-4">No history yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function updateStatusPreview(key) {
    const notes = {
        pending: 'Report moved back to review queue.',
        in_progress: 'Technical Team started investigating this issue.',
        under_working: 'Fix is actively being implemented.',
        solved: 'Issue resolved. Please verify and confirm.',
        rejected: 'Report rejected after review.'
    };
    const noteEl = document.getElementById('status-note');
    if (noteEl && !noteEl.value.trim()) noteEl.value = notes[key] || '';
}
</script>
@endpush
