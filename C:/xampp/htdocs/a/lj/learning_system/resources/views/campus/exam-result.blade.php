@extends('campus.layout')
@section('title', 'Result: ' . $exam->title)
@section('page-title', 'Exam Result')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">

    <div class="flex items-center justify-between flex-wrap gap-3">
        <a href="{{ route('campus.exams') }}" class="text-xs font-bold text-slate-500 hover:text-indigo-700 transition flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> All Exams
        </a>
        <span class="text-xs font-black px-3 py-1.5 rounded-full border bg-violet-50 text-violet-700 border-violet-200">
            <i class="fa-solid fa-trophy text-[10px]"></i> Results Published
        </span>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         PROFESSIONAL RESULT CARD
    ══════════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-3xl overflow-hidden shadow-2xl border border-violet-100" id="resultCard">

        {{-- College Header --}}
        <div class="p-6 text-center" style="background:linear-gradient(135deg,#312e81,#4f46e5,#7c3aed)">
            {{-- College Logo --}}
            @if($college->logo)
            <img src="{{ asset('storage/' . $college->logo) }}" alt="{{ $college->college_name }}"
                 class="w-16 h-16 rounded-2xl object-cover mx-auto mb-3 border-2 border-white/30">
            @else
            <div class="w-16 h-16 rounded-2xl bg-white/20 border-2 border-white/30 mx-auto mb-3 flex items-center justify-center">
                <i class="fa-solid fa-building-columns text-white text-2xl"></i>
            </div>
            @endif
            <h1 class="text-xl font-black text-white font-outfit">{{ $college->college_name }}</h1>
            <p class="text-indigo-200 text-xs mt-1 uppercase tracking-widest font-bold">Official Examination Result</p>
            <div class="mt-3 flex items-center justify-center gap-3 text-[11px] text-indigo-200">
                <span>Faculty: <strong class="text-white">{{ $exam->faculty_name }}</strong></span>
                <span>•</span>
                <span>Principal: <strong class="text-white">{{ $exam->principal_name }}</strong></span>
            </div>
        </div>

        {{-- Exam Info --}}
        <div class="bg-violet-50 border-b border-violet-100 px-6 py-4 text-center">
            <h2 class="text-lg font-black text-slate-900 font-outfit">{{ $exam->title }}</h2>
            @if($exam->subject)<p class="text-violet-600 font-semibold text-sm">{{ $exam->subject }}</p>@endif
            <div class="flex items-center justify-center gap-4 mt-2 text-[11px] text-slate-500">
                <span>{{ $exam->exam_date->format('d M Y') }}</span>
                <span>•</span>
                <span>{{ \Carbon\Carbon::parse($exam->start_time)->format('h:i A') }}</span>
                <span>•</span>
                <span>{{ $exam->duration_minutes }} min</span>
            </div>
        </div>

        {{-- Student Score --}}
        <div class="p-6">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 text-white font-black text-xl flex items-center justify-center flex-shrink-0">
                    {{ strtoupper(substr($attempt->student->name ?? 'S', 0, 1)) }}
                </div>
                <div>
                    <p class="font-extrabold text-slate-900 text-lg font-outfit">{{ $attempt->student->name }}</p>
                    <p class="text-slate-500 text-xs mt-0.5">{{ $attempt->student->college_email }}</p>
                    @if($attempt->student->student_id)
                    <p class="text-[10px] text-slate-400">ID: {{ $attempt->student->student_id }}</p>
                    @endif
                </div>
            </div>

            {{-- Score & Rank --}}
            <div class="grid grid-cols-3 gap-4 mb-6">
                <div class="text-center rounded-2xl p-4" style="background:linear-gradient(135deg,#4f46e5,#7c3aed)">
                    <p class="text-[10px] font-bold text-indigo-200 uppercase tracking-wider">Score</p>
                    <p class="text-3xl font-black text-white font-outfit mt-1">{{ $attempt->total_score }}</p>
                    <p class="text-[11px] text-indigo-200">out of {{ $exam->total_marks }}</p>
                </div>
                <div class="text-center rounded-2xl p-4 bg-amber-50 border border-amber-100">
                    <p class="text-[10px] font-bold text-amber-600 uppercase tracking-wider">Rank</p>
                    <p class="text-3xl font-black text-amber-700 font-outfit mt-1">
                        @if($rank === 1) 🥇 @elseif($rank === 2) 🥈 @elseif($rank === 3) 🥉 @else #{{ $rank }} @endif
                    </p>
                    <p class="text-[11px] text-amber-600">of {{ $totalStudents }}</p>
                </div>
                <div class="text-center rounded-2xl p-4 bg-emerald-50 border border-emerald-100">
                    <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">Percentage</p>
                    @php $pct = $exam->total_marks > 0 ? round(($attempt->total_score / $exam->total_marks) * 100) : 0; @endphp
                    <p class="text-3xl font-black text-emerald-700 font-outfit mt-1">{{ $pct }}%</p>
                    <p class="text-[11px] text-emerald-600">
                        @if($pct >= 90) Excellent! @elseif($pct >= 75) Very Good @elseif($pct >= 60) Good @elseif($pct >= 50) Average @else Needs Improvement @endif
                    </p>
                </div>
            </div>

            {{-- Progress bar --}}
            <div class="mb-6">
                <div class="flex justify-between text-xs font-bold text-slate-500 mb-1.5">
                    <span>Score Progress</span>
                    <span>{{ $attempt->total_score }} / {{ $exam->total_marks }}</span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">
                    <div class="h-full rounded-full transition-all"
                         style="width:{{ $pct }}%;background:linear-gradient(90deg,#4f46e5,#7c3aed)"></div>
                </div>
            </div>

            {{-- Top 5 Leaderboard --}}
            <div class="rounded-2xl border border-amber-100 bg-amber-50 overflow-hidden mb-6">
                <div class="px-4 py-3 border-b border-amber-100 flex items-center gap-2">
                    <i class="fa-solid fa-trophy text-amber-500"></i>
                    <h3 class="text-sm font-extrabold text-slate-800 font-outfit">Top 5 Rankers</h3>
                </div>
                @foreach($top5 as $i => $t)
                <div class="px-4 py-3 flex items-center gap-3 border-b border-amber-100 last:border-0 @if($t->id === $attempt->id) bg-indigo-50 @endif">
                    <div class="w-7 text-center text-base">
                        {{ ['🥇','🥈','🥉','4️⃣','5️⃣'][$i] ?? ($i+1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold text-slate-800 @if($t->id === $attempt->id) text-indigo-700 @endif truncate">
                            {{ $t->student->name ?? '—' }}
                            @if($t->id === $attempt->id)<span class="text-indigo-500 font-normal">(You)</span>@endif
                        </p>
                    </div>
                    <div class="text-sm font-black text-slate-900">
                        {{ $t->total_score }}/{{ $exam->total_marks }}
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Answer Breakdown --}}
            <div class="rounded-2xl border border-slate-200 overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-100 flex items-center gap-2 bg-slate-50">
                    <i class="fa-solid fa-clipboard-check text-slate-500"></i>
                    <h3 class="text-sm font-extrabold text-slate-700 font-outfit">Answer Breakdown</h3>
                </div>
                @foreach($attempt->answers->sortBy('question.order') as $ans)
                @php $q = $ans->question; @endphp
                <div class="px-4 py-3 border-b border-slate-100 last:border-0 flex items-start gap-3">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 {{ $ans->is_correct ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600' }}">
                        <i class="fa-solid {{ $ans->is_correct ? 'fa-check' : 'fa-xmark' }} text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-slate-700 leading-snug">{{ \Illuminate\Support\Str::limit($q->question, 80) }}</p>
                        @if($q->isMcq() && $ans->selected_option)
                        <p class="text-[10px] text-slate-500 mt-1">Your answer: <strong>{{ strtoupper($ans->selected_option) }}</strong>
                            @if(!$ans->is_correct)
                            • Correct: <strong class="text-emerald-600">{{ strtoupper($q->correct_answer) }}</strong>
                            @endif
                        </p>
                        @elseif($q->isBlank())
                        <p class="text-[10px] text-slate-500 mt-1">Your answer: "{{ $ans->answer_text }}"</p>
                        @elseif($q->isDescriptive())
                        <p class="text-[10px] text-slate-500 mt-1">Descriptive response submitted</p>
                        @endif
                    </div>
                    <span class="text-xs font-black flex-shrink-0 {{ $ans->is_correct ? 'text-emerald-600' : 'text-rose-500' }}">
                        {{ $ans->marks_awarded }}/{{ $q->marks }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Footer --}}
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex items-center justify-between">
            <div class="text-[10px] text-slate-400">
                <p class="font-bold text-slate-600">{{ $college->college_name }}</p>
                <p>Results published {{ $exam->results_published_at?->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') }}</p>
            </div>
            <div class="text-[10px] text-slate-400 text-right">
                <p class="font-bold text-slate-600">Learning Curve</p>
                <p>LJ University Platform</p>
            </div>
        </div>

    </div>

    {{-- Action buttons --}}
    <div class="flex justify-center gap-3">
        <a href="{{ route('campus.exams') }}" class="px-5 py-2.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm transition">
            <i class="fa-solid fa-arrow-left text-xs mr-1"></i> Back to Exams
        </a>
    </div>

</div>
@endsection
