@extends('layouts.app')
@section('title','Work Calendar')

@section('content')
<div class="max-w-4xl mx-auto space-y-5 py-2">

    {{-- Header --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-xl font-black text-slate-900 font-outfit flex items-center gap-2">
                <i class="fa-solid fa-calendar-days text-emerald-600"></i>
                {{ $monthDate->format('F Y') }}
            </h1>
            <p class="text-slate-500 text-xs mt-0.5">Work calendar — Sat/Sun off + public holidays</p>
        </div>
        <div class="flex gap-2">
            <a href="?month={{ $prevMonth->month }}&year={{ $prevMonth->year }}"
               class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm font-bold text-slate-600 transition flex items-center gap-1.5">
                <i class="fa-solid fa-chevron-left text-xs"></i> {{ $prevMonth->format('M') }}
            </a>
            <a href="?month={{ now()->month }}&year={{ now()->year }}"
               class="px-4 py-2 rounded-xl border border-emerald-200 bg-emerald-50 text-sm font-bold text-emerald-700 transition">
                Today
            </a>
            <a href="?month={{ $nextMonth->month }}&year={{ $nextMonth->year }}"
               class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm font-bold text-slate-600 transition flex items-center gap-1.5">
                {{ $nextMonth->format('M') }} <i class="fa-solid fa-chevron-right text-xs"></i>
            </a>
        </div>
    </div>

    {{-- Stats row --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-emerald-200 p-4 text-center">
            <p class="text-3xl font-black text-emerald-700 font-outfit">{{ $workingDays }}</p>
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mt-1">Working Days</p>
        </div>
        <div class="bg-white rounded-2xl border border-rose-200 p-4 text-center">
            <p class="text-3xl font-black text-rose-600 font-outfit">{{ $offDays }}</p>
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mt-1">Off Days</p>
        </div>
        <div class="bg-white rounded-2xl border border-amber-200 p-4 text-center">
            <p class="text-3xl font-black text-amber-700 font-outfit">₹{{ number_format($workingDays * 1000) }}</p>
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mt-1">Max Earnings</p>
        </div>
    </div>

    {{-- Calendar Grid --}}
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        {{-- Day headers --}}
        <div class="grid grid-cols-7 border-b border-slate-100">
            @foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $d)
            <div class="py-3 text-center text-[10px] font-black uppercase tracking-widest
                        {{ in_array($d,['Sat','Sun']) ? 'text-rose-500 bg-rose-50/50' : 'text-slate-500' }}">
                {{ $d }}
            </div>
            @endforeach
        </div>

        {{-- Days --}}
        @php
            // Calculate what day of week the 1st falls on (Mon=0)
            $firstDow = ($monthDate->dayOfWeek + 6) % 7; // convert Sun=0 to Mon=0
        @endphp
        <div class="grid grid-cols-7">
            {{-- Empty cells before the 1st --}}
            @for($e = 0; $e < $firstDow; $e++)
            <div class="border-b border-r border-slate-50 p-2 min-h-[70px] bg-slate-50/30"></div>
            @endfor

            {{-- Actual days --}}
            @foreach($calendarDays as $day => $d)
            @php
                $dow = ($d['date']->dayOfWeek + 6) % 7; // 0=Mon, 6=Sun
                $isLastInRow = $dow === 6;
            @endphp
            <div class="border-b border-r border-slate-100 p-2 min-h-[70px] relative transition
                        {{ $d['isToday']   ? 'bg-emerald-50 border-emerald-200' : '' }}
                        {{ $d['isWeekend'] && !$d['isToday'] ? 'bg-rose-50/40' : '' }}
                        {{ $d['isHoliday'] && !$d['isToday'] ? 'bg-amber-50/60' : '' }}
                        {{ $d['isPast'] && !$d['isToday'] ? 'opacity-70' : '' }}
                        {{ $isLastInRow ? '' : '' }}">

                {{-- Day number --}}
                <div class="flex items-start justify-between">
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-xs font-black
                                 {{ $d['isToday']   ? 'bg-emerald-600 text-white shadow-sm' : '' }}
                                 {{ $d['isWeekend'] && !$d['isToday'] ? 'text-rose-500' : '' }}
                                 {{ !$d['isWeekend'] && !$d['isToday'] ? 'text-slate-700' : '' }}">
                        {{ $day }}
                    </span>
                    @if($d['isOff'])
                    <span class="text-[8px] font-black px-1.5 py-0.5 rounded-md
                                 {{ $d['isWeekend'] ? 'bg-rose-100 text-rose-600' : 'bg-amber-100 text-amber-700' }}">
                        {{ $d['isWeekend'] ? 'OFF' : 'HOL' }}
                    </span>
                    @else
                    <span class="text-[8px] font-black px-1.5 py-0.5 rounded-md bg-emerald-100 text-emerald-700">WORK</span>
                    @endif
                </div>

                {{-- Holiday name --}}
                @if($d['isHoliday'])
                <p class="text-[9px] font-bold text-amber-700 mt-1.5 leading-tight line-clamp-2">
                    🎊 {{ $d['holidayName'] }}
                </p>
                @endif

                {{-- Today indicator --}}
                @if($d['isToday'])
                <p class="text-[8px] font-bold text-emerald-600 mt-1">← Today</p>
                @endif
            </div>

            {{-- Fill end of last row --}}
            @if($loop->last && $dow < 6)
                @for($f = $dow + 1; $f <= 6; $f++)
                <div class="border-b border-r border-slate-50 p-2 min-h-[70px] bg-slate-50/30"></div>
                @endfor
            @endif
            @endforeach
        </div>
    </div>

    {{-- Legend --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap gap-4 text-xs font-bold">
        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-emerald-100 inline-block"></span> Working Day</span>
        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-rose-100 inline-block"></span> Weekend (Off)</span>
        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-amber-100 inline-block"></span> Public Holiday</span>
        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-emerald-600 inline-block"></span> Today</span>
    </div>

    @if($holidays->count())
    {{-- Holiday list --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <h3 class="font-black text-slate-900 text-sm mb-4 font-outfit flex items-center gap-2">
            <i class="fa-solid fa-star text-amber-500"></i> Holidays This Month
        </h3>
        <div class="space-y-2">
            @foreach($holidays as $h)
            <div class="flex items-center gap-3 p-3 rounded-xl bg-amber-50 border border-amber-100">
                <div class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600 font-black text-sm flex-shrink-0">
                    {{ \Carbon\Carbon::parse($h->holiday_date)->format('d') }}
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-900">{{ $h->name }}</p>
                    <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($h->holiday_date)->format('l, d F Y') }} • {{ ucfirst($h->type) }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection
