@extends('layouts.app')
@section('title', 'Report #' . $report->id)
@section('page-title', 'Technical Report')

@section('content')
<div class="space-y-5">

    {{-- Back + header --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <a href="{{ route('tech-reports.index') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-700 transition flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> All My Reports
        </a>
        @php $st = \App\Models\TechnicalReport::$statuses[$report->status]; @endphp
        <span class="text-xs font-black uppercase tracking-wider px-3 py-1.5 rounded-full border {{ $st['badge'] }}">
            <i class="fa-solid {{ $st['icon'] }} text-[10px]"></i> {{ $st['label'] }}
        </span>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- ── Main: Report + Timeline ── --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Report card --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-center justify-between flex-wrap gap-2 mb-3">
                    <h2 class="text-lg font-extrabold text-slate-900 font-outfit leading-tight">
                        <span class="text-slate-400 text-xs font-black mr-2">#{{ $report->id }}</span>{{ $report->title }}
                    </h2>
                    <span class="text-[10px] font-black uppercase px-2.5 py-1 rounded-full border {{ \App\Models\TechnicalReport::$priorities[$report->priority]['badge'] }}">
                        {{ \App\Models\TechnicalReport::$priorities[$report->priority]['label'] }} Priority
                    </span>
                </div>

                <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $report->description }}</p>

                @if($report->screenshot_path)
                <div class="mt-5">
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">
                        <i class="fa-solid fa-image"></i> Attached Screenshot
                    </p>
                    <a href="{{ asset('storage/' . $report->screenshot_path) }}" target="_blank" class="block rounded-xl overflow-hidden border border-slate-200 hover:border-emerald-300 transition max-w-md">
                        <img src="{{ asset('storage/' . $report->screenshot_path) }}" alt="Issue screenshot" class="w-full">
                    </a>
                </div>
                @endif
            </div>

            {{-- ── Status Timeline ── --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h3 class="text-sm font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-timeline text-indigo-500"></i> Report Timeline
                </h3>

                <div class="space-y-0">
                    @forelse($report->updatesLog->sortBy('created_at') as $u)
                    @php
                        $newCfg = \App\Models\TechnicalReport::$statuses[$u->new_status] ?? null;
                        $lineColor = $newCfg['color'] === 'emerald' ? '#059669' : ($newCfg['color'] === 'rose' ? '#e11d48' : ($newCfg['color'] === 'amber' ? '#d97706' : ($newCfg['color'] === 'violet' ? '#7c3aed' : '#2563eb')));
                    @endphp
                    <div class="flex gap-3 relative pb-5 last:pb-0">
                        {{-- Timeline line --}}
                        <div class="flex flex-col items-center flex-shrink-0">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold border-4 border-white shadow"
                                 style="background: {{ $lineColor }}">
                                <i class="fa-solid {{ $newCfg['icon'] ?? 'fa-comment' }} text-[10px]"></i>
                            </div>
                            @if(!$loop->last)
                            <div class="w-0.5 flex-1 bg-slate-100 absolute top-8 bottom-0 left-[15px]"></div>
                            @endif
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
                                <span class="text-[10px] text-slate-400 font-semibold">
                                    {{ $u->created_at->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') }} IST
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 leading-relaxed mt-1">{{ $u->note }}</p>
                            @if($u->changedBy)
                            <p class="text-[9px] text-slate-400 mt-1">
                                <i class="fa-solid fa-user-shield text-[8px]"></i>
                                {{ $u->changedBy->name }}
                                @if($u->changedBy->role === 'admin' || $u->changedBy->role === 'staff')
                                    <span class="text-emerald-600 font-bold">• Technical Team</span>
                                @endif
                            </p>
                            @endif
                        </div>
                    </div>
                    @empty
                    <p class="text-xs text-slate-400 text-center py-6">No updates yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- ── Add more info (if not solved/rejected) ── --}}
            @if(!in_array($report->status, ['solved', 'rejected']))
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h3 class="text-sm font-extrabold text-slate-900 mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-circle-plus text-emerald-500"></i> Add More Information
                </h3>
                <form method="POST" action="{{ route('tech-reports.note', $report) }}" class="space-y-3">
                    @csrf
                    <textarea name="note" required maxlength="2000" rows="3" placeholder="Anything extra the Technical Team should know? (steps to reproduce, error text, etc.)" class="inp"></textarea>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition">
                        <i class="fa-solid fa-comment-dots mr-1"></i> Send to Technical Team
                    </button>
                </form>
            </div>
            @endif
        </div>

        {{-- ── Sidebar: Meta info ── --}}
        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-3">Report Details</h3>
                <div class="space-y-2.5 text-xs">
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500 font-semibold">Submitted</span>
                        <span class="text-slate-800 font-bold">{{ $report->created_at->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500 font-semibold">Work Started</span>
                        <span class="text-slate-800 font-bold">{{ $report->started_at ? $report->started_at->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') : '—' }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500 font-semibold">Last Updated</span>
                        <span class="text-slate-800 font-bold">{{ $report->updated_at->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500 font-semibold">Solved</span>
                        <span class="font-bold {{ $report->solved_at ? 'text-emerald-600' : 'text-slate-400' }}">
                            {{ $report->solved_at ? $report->solved_at->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') : 'Pending' }}
                        </span>
                    </div>
                    <div class="border-t border-slate-100 pt-2.5"></div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500 font-semibold">Page URL</span>
                        <span class="text-slate-800 font-bold truncate max-w-[140px]" title="{{ $report->page_url }}">{{ $report->page_url ?: '—' }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500 font-semibold">Browser</span>
                        <span class="text-slate-800 font-bold">{{ $report->browser ?: '—' }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500 font-semibold">Device</span>
                        <span class="text-slate-800 font-bold">{{ $report->device_type ? ucfirst($report->device_type) : '—' }}</span>
                    </div>
                    @if($report->started_at && $report->solved_at)
                    <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-3 mt-2">
                        <p class="text-[10px] font-black text-emerald-700 uppercase tracking-wider">Resolution Time</p>
                        <p class="text-sm font-extrabold text-emerald-800 mt-0.5">{{ $report->created_at->diffForHumans($report->solved_at, true) }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Status progress indicator --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-3">Progress</h3>
                @php
                    $flow = ['pending' => 1, 'in_progress' => 2, 'under_working' => 3, 'solved' => 4];
                    $current = $report->status === 'rejected' ? 0 : ($flow[$report->status] ?? 0);
                @endphp
                @if($report->status === 'rejected')
                <div class="p-3 rounded-xl bg-rose-50 border border-rose-100 text-center">
                    <i class="fa-solid fa-circle-xmark text-rose-500 text-xl block mb-1"></i>
                    <p class="text-xs font-bold text-rose-700">This report was rejected by the Technical Team.</p>
                </div>
                @else
                <div class="flex items-center">
                    @foreach(['Pending', 'In Progress', 'Under Working', 'Solved'] as $i => $step)
                    <div class="flex-1 flex flex-col items-center">
                        <div class="w-7 h-7 rounded-full flex items-center justify-center text-[10px] font-black border-2 transition
                            {{ $current > $i ? 'bg-emerald-500 border-emerald-500 text-white' : ($current === $i + 1 ? 'bg-emerald-50 border-emerald-500 text-emerald-600' : 'bg-slate-50 border-slate-200 text-slate-300') }}">
                            @if($current > $i)<i class="fa-solid fa-check"></i>@else{{ $i + 1 }}@endif
                        </div>
                        <p class="text-[8px] font-bold text-center mt-1 leading-tight {{ $current > $i ? 'text-emerald-600' : 'text-slate-400' }}">{{ $step }}</p>
                    </div>
                    @if($i < 3)<div class="w-4 h-0.5 {{ $current > $i + 1 ? 'bg-emerald-500' : 'bg-slate-200' }} mb-4"></div>@endif
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
