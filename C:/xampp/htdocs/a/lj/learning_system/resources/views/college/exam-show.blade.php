@extends('college.layout')
@section('title', 'Exam: ' . $exam->title)
@section('page-title', 'Exam Details')

@section('content')
<div class="space-y-6">

    {{-- Back --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <a href="{{ route('college.exams') }}" class="text-xs font-bold text-slate-500 hover:text-indigo-700 transition flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> All Exams
        </a>
        @php $cfg = \App\Models\CollegeExam::$statuses[$exam->status]; @endphp
        <span class="text-xs font-black px-3 py-1.5 rounded-full border {{ $cfg['badge'] }}">
            <i class="fa-solid {{ $cfg['icon'] }} text-[10px]"></i> {{ $cfg['label'] }}
        </span>
    </div>

    {{-- Exam Header Card --}}
    <div class="glass rounded-3xl p-6 border border-indigo-100" style="background:linear-gradient(135deg,#f5f3ff,#ede9fe)">
        <div class="flex items-start justify-between flex-wrap gap-4">
            <div>
                <h2 class="text-2xl font-black text-slate-900 font-outfit">{{ $exam->title }}</h2>
                @if($exam->subject)<p class="text-indigo-600 font-bold text-sm mt-0.5">{{ $exam->subject }}</p>@endif
                @if($exam->description)<p class="text-slate-600 text-sm mt-2">{{ $exam->description }}</p>@endif
            </div>
            @if($exam->status === 'results_progress')
            <form method="POST" action="{{ route('college.exams.publish', $exam) }}" onsubmit="return confirm('Publish results to all students?')">
                @csrf
                <button class="px-5 py-2.5 rounded-2xl bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-700 hover:to-indigo-700 text-white font-extrabold text-sm shadow-lg transition">
                    <i class="fa-solid fa-trophy"></i> Publish Results
                </button>
            </form>
            @endif
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
            @foreach([
                ['label'=>'Date','val'=>$exam->exam_date->format('d M Y'),'icon'=>'fa-calendar'],
                ['label'=>'Start Time','val'=>\Carbon\Carbon::parse($exam->start_time)->format('h:i A'),'icon'=>'fa-clock'],
                ['label'=>'Duration','val'=>$exam->duration_minutes.' min','icon'=>'fa-timer'],
                ['label'=>'Total Marks','val'=>$exam->total_marks,'icon'=>'fa-star'],
            ] as $m)
            <div class="bg-white/70 rounded-2xl p-3.5 text-center">
                <i class="fa-solid {{ $m['icon'] }} text-indigo-500 text-lg block mb-1"></i>
                <p class="text-xs text-slate-500 font-semibold">{{ $m['label'] }}</p>
                <p class="font-black text-slate-900 text-sm mt-0.5">{{ $m['val'] }}</p>
            </div>
            @endforeach
        </div>

        <div class="grid md:grid-cols-2 gap-4 mt-4">
            <div class="bg-white/70 rounded-2xl p-3.5">
                <p class="text-xs text-slate-500 font-semibold">Faculty / Shikshak</p>
                <p class="font-bold text-slate-900 text-sm mt-0.5">{{ $exam->faculty_name ?? '—' }}</p>
            </div>
            <div class="bg-white/70 rounded-2xl p-3.5">
                <p class="text-xs text-slate-500 font-semibold">Principal</p>
                <p class="font-bold text-slate-900 text-sm mt-0.5">{{ $exam->principal_name ?? '—' }}</p>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-5 gap-6">

        {{-- Questions --}}
        <div class="lg:col-span-3 space-y-4">
            <h3 class="text-sm font-extrabold text-slate-800 font-outfit flex items-center gap-2">
                <i class="fa-solid fa-list-ol text-indigo-500"></i> Questions ({{ $exam->questions->count() }})
            </h3>
            @foreach($exam->questions as $i => $q)
            @php $typeColors = ['mcq'=>'indigo','blank'=>'teal','descriptive'=>'orange']; $c = $typeColors[$q->type] ?? 'slate'; @endphp
            <div class="glass rounded-2xl p-4 border border-{{ $c }}-100 bg-{{ $c }}-50/40">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-black px-2 py-0.5 rounded-full bg-{{ $c }}-100 text-{{ $c }}-700 uppercase tracking-wide">
                            Q{{ $i+1 }} — {{ strtoupper($q->type) }}
                        </span>
                    </div>
                    <span class="text-xs font-black text-slate-600">{{ $q->marks }} mark{{ $q->marks > 1 ? 's' : '' }}</span>
                </div>
                <p class="text-sm font-semibold text-slate-800">{{ $q->question }}</p>
                @if($q->isMcq())
                <div class="grid grid-cols-2 gap-1.5 mt-2">
                    @foreach(['a','b','c','d'] as $opt)
                    @if($q->{'option_'.$opt})
                    <div class="flex items-center gap-2 text-xs {{ $q->correct_answer === $opt ? 'font-bold text-emerald-700' : 'text-slate-600' }}">
                        <span class="w-5 h-5 rounded-full {{ $q->correct_answer === $opt ? 'bg-emerald-100 text-emerald-700 font-black' : 'bg-white border border-slate-200 text-slate-500' }} flex items-center justify-center text-[9px] flex-shrink-0">
                            {{ strtoupper($opt) }}
                        </span>
                        {{ $q->{'option_'.$opt} }}
                        @if($q->correct_answer === $opt)<i class="fa-solid fa-check text-emerald-600 text-[9px] ml-1"></i>@endif
                    </div>
                    @endif
                    @endforeach
                </div>
                @elseif($q->isBlank())
                <p class="text-xs text-teal-700 mt-2 font-semibold">Expected: {{ $q->correct_answer }}</p>
                @elseif($q->isDescriptive() && $q->correct_answer)
                <p class="text-xs text-orange-700 mt-2 font-semibold">Model: {{ \Illuminate\Support\Str::limit($q->correct_answer, 100) }}</p>
                @endif
            </div>
            @endforeach
        </div>

        {{-- Rankings --}}
        <div class="lg:col-span-2 space-y-4">
            <h3 class="text-sm font-extrabold text-slate-800 font-outfit flex items-center gap-2">
                <i class="fa-solid fa-ranking-star text-amber-500"></i> Attempts & Rankings
                <span class="text-xs font-normal text-slate-400">{{ $submitted->count() }} submitted</span>
            </h3>

            @if($submitted->isEmpty())
            <div class="glass rounded-2xl p-8 text-center border border-slate-100">
                <i class="fa-solid fa-inbox text-3xl text-slate-200 mb-3 block"></i>
                <p class="text-xs text-slate-500 font-semibold">No submissions yet</p>
            </div>
            @else
            <div class="glass rounded-2xl overflow-hidden border border-slate-100">
                <div class="bg-slate-50 px-4 py-2.5 flex text-[10px] font-black text-slate-400 uppercase tracking-wider">
                    <span class="w-8">#</span>
                    <span class="flex-1">Student</span>
                    <span class="w-20 text-right">Score</span>
                </div>
                @foreach($submitted->take(20) as $i => $att)
                <div class="px-4 py-3 flex items-center border-t border-slate-100 hover:bg-slate-50 transition">
                    <div class="w-8 flex-shrink-0">
                        @if($i < 3)
                        <span class="text-base">{{ ['🥇','🥈','🥉'][$i] }}</span>
                        @else
                        <span class="text-xs font-black text-slate-400">{{ $i+1 }}</span>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold text-slate-800 truncate">{{ $att->student->name ?? '—' }}</p>
                        <p class="text-[10px] text-slate-400">{{ $att->auto_submitted ? 'Auto-submitted' : 'Submitted' }}
                            @if($att->submitted_at){{ $att->submitted_at->setTimezone('Asia/Kolkata')->format('h:i A') }}@endif
                        </p>
                    </div>
                    <div class="w-20 text-right">
                        <span class="text-sm font-black {{ $att->total_score >= $exam->total_marks * 0.75 ? 'text-emerald-600' : ($att->total_score >= $exam->total_marks * 0.5 ? 'text-amber-600' : 'text-rose-600') }}">
                            {{ $att->total_score }}/{{ $exam->total_marks }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
