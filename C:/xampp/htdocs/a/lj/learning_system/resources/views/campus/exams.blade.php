@extends('campus.layout')
@section('title','My Exams')
@section('page-title','College Exams')

@section('content')
<div class="space-y-5">

    {{-- Header --}}
    <div class="rounded-3xl p-6 text-white relative overflow-hidden" style="background:linear-gradient(135deg,#312e81,#4f46e5)">
        <div class="absolute right-0 bottom-0 opacity-10 text-[160px] leading-none hidden md:block">
            <i class="fa-solid fa-file-pen"></i>
        </div>
        <div class="relative z-10">
            <span class="bg-white/20 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">Your College Exams</span>
            <h2 class="text-2xl font-black mt-2 font-outfit">Exam Center</h2>
            <p class="text-indigo-200 text-sm mt-1">View upcoming exams, take live tests, and check your results</p>
        </div>
    </div>

    @if($exams->isEmpty())
    <div class="glass-card p-12 text-center">
        <i class="fa-solid fa-clipboard-list text-5xl text-slate-200 dark:text-slate-700 mb-4 block"></i>
        <p class="font-bold text-slate-600 dark:text-slate-300 text-sm">No exams scheduled yet</p>
        <p class="text-slate-400 text-xs mt-1">Your college hasn't created any exams yet. Check back soon.</p>
    </div>
    @else

    {{-- Live Exams (priority) --}}
    @php $liveExams = $exams->where('status','live'); @endphp
    @if($liveExams->count())
    <div class="rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 p-1">
        <div class="glass-card rounded-xl overflow-hidden p-0">
            <div class="px-5 py-3 bg-gradient-to-r from-emerald-600 to-teal-600 flex items-center gap-2">
                <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
                <h3 class="text-white font-extrabold text-sm">LIVE RIGHT NOW</h3>
            </div>
            @foreach($liveExams as $exam)
            @php $att = $myAttempts[$exam->id] ?? null; @endphp
            <div class="p-5 flex items-center justify-between flex-wrap gap-4">
                <div>
                    <h4 class="font-extrabold text-slate-900 dark:text-white text-base">{{ $exam->title }}</h4>
                    @if($exam->subject)<p class="text-emerald-600 font-semibold text-xs mt-0.5">{{ $exam->subject }}</p>@endif
                    <div class="flex items-center gap-4 mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                        <span><i class="fa-solid fa-timer text-[9px]"></i> {{ $exam->duration_minutes }} min</span>
                        <span><i class="fa-solid fa-star text-[9px]"></i> {{ $exam->total_marks }} marks</span>
                        <span class="font-bold text-emerald-600" id="countdown_{{ $exam->id }}">
                            Ends at {{ $exam->endAt()->setTimezone('Asia/Kolkata')->format('h:i A') }}
                        </span>
                    </div>
                </div>
                <div>
                    @if(!$att)
                    <a href="{{ route('campus.exams.take', $exam) }}"
                       class="px-5 py-2.5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-extrabold text-sm shadow-lg transition">
                        <i class="fa-solid fa-play"></i> Start Exam
                    </a>
                    @elseif($att->status === 'in_progress')
                    <a href="{{ route('campus.exams.take', $exam) }}"
                       class="px-5 py-2.5 rounded-2xl bg-amber-600 hover:bg-amber-700 text-white font-extrabold text-sm shadow-lg transition">
                        <i class="fa-solid fa-rotate-right"></i> Continue
                    </a>
                    @else
                    <span class="px-4 py-2 rounded-2xl bg-slate-100 text-slate-500 font-bold text-sm">
                        <i class="fa-solid fa-check text-emerald-500"></i> Submitted
                    </span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- All Exams --}}
    <div class="glass-card overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-700">
            <h3 class="font-extrabold text-slate-800 dark:text-white text-sm font-outfit">All Exams</h3>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-slate-700">
            @foreach($exams as $exam)
            @php
                $cfg = \App\Models\CollegeExam::$statuses[$exam->status] ?? [];
                $att = $myAttempts[$exam->id] ?? null;
            @endphp
            <div class="px-5 py-4 flex items-center gap-4 flex-wrap hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0
                    @if($exam->status==='live') bg-emerald-100 text-emerald-600
                    @elseif($exam->status==='scheduled') bg-amber-100 text-amber-600
                    @elseif($exam->status==='results_published') bg-violet-100 text-violet-600
                    @else bg-slate-100 text-slate-500 @endif">
                    <i class="fa-solid {{ $cfg['icon'] ?? 'fa-file-pen' }} text-sm"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-[10px] font-black px-2 py-0.5 rounded-full border {{ $cfg['badge'] ?? '' }}">{{ $cfg['label'] ?? $exam->status }}</span>
                        <p class="font-extrabold text-slate-900 dark:text-white text-sm">{{ $exam->title }}</p>
                    </div>
                    <div class="flex items-center gap-4 mt-1.5 text-[11px] text-slate-500 dark:text-slate-400 flex-wrap">
                        <span><i class="fa-solid fa-calendar text-[9px]"></i> {{ $exam->exam_date->format('d M Y') }}</span>
                        <span><i class="fa-solid fa-clock text-[9px]"></i> {{ \Carbon\Carbon::parse($exam->start_time)->format('h:i A') }}</span>
                        <span><i class="fa-solid fa-timer text-[9px]"></i> {{ $exam->duration_minutes }} min</span>
                        <span><i class="fa-solid fa-star text-[9px]"></i> {{ $exam->total_marks }} marks</span>
                        @if($att)
                        <span class="font-semibold {{ $att->status === 'submitted' ? 'text-emerald-600' : 'text-amber-600' }}">
                            <i class="fa-solid fa-check-circle text-[9px]"></i> {{ $att->status === 'submitted' ? 'Submitted' : 'In Progress' }}
                        </span>
                        @endif
                    </div>
                </div>
                <div class="flex-shrink-0">
                    @if($exam->status === 'live' && !$att)
                        <a href="{{ route('campus.exams.take', $exam) }}" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">Start</a>
                    @elseif($exam->status === 'live' && $att?->status === 'in_progress')
                        <a href="{{ route('campus.exams.take', $exam) }}" class="px-3.5 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold transition">Continue</a>
                    @elseif($exam->status === 'results_published' && $att?->status === 'submitted')
                        <a href="{{ route('campus.exams.result', $exam) }}" class="px-3.5 py-1.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold transition">View Result</a>
                    @elseif($exam->status === 'scheduled')
                        <span class="px-3 py-1.5 rounded-xl bg-amber-50 text-amber-700 text-xs font-bold border border-amber-200">Upcoming</span>
                    @elseif($att?->status === 'submitted')
                        <span class="px-3 py-1.5 rounded-xl bg-slate-50 text-slate-500 text-xs font-semibold border border-slate-200">
                            {{ $exam->status === 'results_progress' ? 'Awaiting Results' : 'Submitted' }}
                        </span>
                    @else
                        <span class="px-3 py-1.5 rounded-xl bg-slate-50 text-slate-400 text-xs font-semibold border border-slate-200">{{ ucfirst($exam->status) }}</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection
