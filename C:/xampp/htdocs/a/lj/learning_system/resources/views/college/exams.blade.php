@extends('college.layout')
@section('title','Exam Management')
@section('page-title','Exam Management')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="rounded-3xl p-6 text-white relative overflow-hidden" style="background:linear-gradient(135deg,#312e81,#4f46e5,#7c3aed)">
        <div class="absolute right-0 bottom-0 opacity-10 text-[160px] leading-none hidden md:block">
            <i class="fa-solid fa-file-pen"></i>
        </div>
        <div class="relative z-10 flex items-center justify-between flex-wrap gap-4">
            <div>
                <span class="bg-white/20 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">Exam Center</span>
                <h2 class="text-2xl font-black mt-2 font-outfit">College Exam Management</h2>
                <p class="text-indigo-200 text-sm mt-1">Create, manage and publish exams for your students</p>
            </div>
            <a href="{{ route('college.exams.create') }}"
               class="flex items-center gap-2 px-5 py-2.5 bg-white text-indigo-700 rounded-2xl font-extrabold text-sm shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition">
                <i class="fa-solid fa-plus"></i> Create New Exam
            </a>
        </div>
    </div>

    {{-- Status Counts --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
        @php
        $statCards = [
            ['key'=>'scheduled',        'label'=>'Upcoming',          'icon'=>'fa-calendar-plus',   'cls'=>'bg-amber-50 text-amber-700 border-amber-200'],
            ['key'=>'live',             'label'=>'Live Now',          'icon'=>'fa-tower-broadcast',  'cls'=>'bg-emerald-50 text-emerald-700 border-emerald-200'],
            ['key'=>'closed',           'label'=>'Closed',            'icon'=>'fa-lock',             'cls'=>'bg-slate-50 text-slate-700 border-slate-200'],
            ['key'=>'results_progress', 'label'=>'Results Pending',   'icon'=>'fa-hourglass-half',   'cls'=>'bg-blue-50 text-blue-700 border-blue-200'],
            ['key'=>'results_published','label'=>'Results Published', 'icon'=>'fa-trophy',           'cls'=>'bg-violet-50 text-violet-700 border-violet-200'],
        ];
        @endphp
        @foreach($statCards as $sc)
        <div class="glass rounded-2xl p-4 border {{ $sc['cls'] }} flex flex-col gap-1">
            <i class="fa-solid {{ $sc['icon'] }} text-xl"></i>
            <p class="text-2xl font-black font-outfit mt-1">{{ $counts[$sc['key']] }}</p>
            <p class="text-[10px] font-bold uppercase tracking-wider">{{ $sc['label'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Exam Groups --}}
    @php
    $groups = [
        ['key'=>'live',             'label'=>'Live Now',          'icon'=>'fa-tower-broadcast', 'color'=>'emerald'],
        ['key'=>'scheduled',        'label'=>'Upcoming Exams',    'icon'=>'fa-calendar-plus',   'color'=>'amber'],
        ['key'=>'results_progress', 'label'=>'Results In Progress','icon'=>'fa-hourglass-half', 'color'=>'blue'],
        ['key'=>'results_published','label'=>'Results Published', 'icon'=>'fa-trophy',          'color'=>'violet'],
        ['key'=>'closed',           'label'=>'Closed Exams',      'icon'=>'fa-lock',            'color'=>'slate'],
    ];
    @endphp

    @foreach($groups as $grp)
    @php $groupExams = $exams->get($grp['key'], collect()); @endphp
    @if($groupExams->count())
    <div class="glass rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center gap-3">
            <div class="w-8 h-8 rounded-xl bg-{{ $grp['color'] }}-100 flex items-center justify-center">
                <i class="fa-solid {{ $grp['icon'] }} text-{{ $grp['color'] }}-600 text-sm"></i>
            </div>
            <div>
                <h3 class="font-extrabold text-slate-800 text-sm font-outfit">{{ $grp['label'] }}</h3>
                <p class="text-[10px] text-slate-400">{{ $groupExams->count() }} exam(s)</p>
            </div>
        </div>
        <div class="divide-y divide-slate-100">
            @foreach($groupExams as $exam)
            @php $cfg = \App\Models\CollegeExam::$statuses[$exam->status] ?? []; @endphp
            <div class="px-5 py-4 hover:bg-slate-50/60 transition flex items-center gap-4 flex-wrap">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-xs font-black px-2.5 py-1 rounded-full border {{ $cfg['badge'] ?? 'bg-slate-50 text-slate-600 border-slate-200' }}">
                            <i class="fa-solid {{ $cfg['icon'] ?? 'fa-circle' }} text-[9px]"></i> {{ $cfg['label'] ?? $exam->status }}
                        </span>
                        <h4 class="font-extrabold text-slate-900 text-sm">{{ $exam->title }}</h4>
                        @if($exam->subject)
                        <span class="text-[10px] text-slate-500 font-semibold">— {{ $exam->subject }}</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-4 mt-2 text-[11px] text-slate-500 flex-wrap">
                        <span><i class="fa-solid fa-calendar text-[9px]"></i> {{ $exam->exam_date->format('d M Y') }}</span>
                        <span><i class="fa-solid fa-clock text-[9px]"></i> {{ \Carbon\Carbon::parse($exam->start_time)->format('h:i A') }}</span>
                        <span><i class="fa-solid fa-timer text-[9px]"></i> {{ $exam->duration_minutes }} min</span>
                        <span><i class="fa-solid fa-star text-[9px]"></i> {{ $exam->total_marks }} marks</span>
                        <span><i class="fa-solid fa-users text-[9px]"></i> {{ $exam->attempts_count ?? 0 }} attempts</span>
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <a href="{{ route('college.exams.show', $exam) }}"
                       class="px-3 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition">
                        <i class="fa-solid fa-eye text-[10px]"></i> View
                    </a>
                    @if($exam->status === 'results_progress')
                    <form method="POST" action="{{ route('college.exams.publish', $exam) }}" onsubmit="return confirm('Publish results? Students will be notified.')">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold transition">
                            <i class="fa-solid fa-trophy text-[10px]"></i> Publish Results
                        </button>
                    </form>
                    @endif
                    @if($exam->status === 'scheduled')
                    <form method="POST" action="{{ route('college.exams.delete', $exam) }}" onsubmit="return confirm('Delete this exam?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-700 text-xs font-bold transition">
                            <i class="fa-solid fa-trash text-[10px]"></i>
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
    @endforeach

    @if(array_sum(array_values($counts)) === 0)
    <div class="glass rounded-2xl p-12 text-center">
        <i class="fa-solid fa-clipboard-list text-5xl text-slate-200 mb-4 block"></i>
        <p class="font-bold text-slate-600 text-sm">No exams yet</p>
        <p class="text-slate-400 text-xs mt-1 mb-5">Create your first exam to get started</p>
        <a href="{{ route('college.exams.create') }}" class="btn-primary text-xs">
            <i class="fa-solid fa-plus"></i> Create First Exam
        </a>
    </div>
    @endif

</div>
@endsection
