@extends('college.layout')
@section('title','Dashboard')
@section('page-title','College Dashboard')

@section('content')
<div class="space-y-5">

    {{-- Welcome bar --}}
    <div class="rounded-3xl p-6 text-white relative overflow-hidden" style="background:linear-gradient(135deg,#4f46e5,#7c3aed)">
        <div class="absolute right-0 bottom-0 opacity-10 text-[180px] leading-none hidden md:block">
            <i class="fa-solid fa-building-columns"></i>
        </div>
        <div class="relative z-10 flex items-start justify-between flex-wrap gap-4">
            <div>
                <span class="bg-white/20 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">College Admin Panel</span>
                <h2 class="text-2xl font-black mt-3 font-outfit">{{ $college->college_name }}</h2>
                <p class="text-indigo-200 text-sm mt-1">{{ $college->contact_person ?? 'College Administrator' }} • Manage students, courses &amp; exams</p>
            </div>
            <div class="flex gap-2 flex-wrap">
                <a href="{{ route('college.exams.create') }}"
                   class="flex items-center gap-1.5 px-4 py-2 bg-white/20 hover:bg-white/30 text-white rounded-2xl text-xs font-bold transition border border-white/20">
                    <i class="fa-solid fa-plus text-[10px]"></i> New Exam
                </a>
            </div>
        </div>
    </div>

    {{-- Stats Row 1: Students --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach([
            ['val' => $stats['total'],            'label' => 'Total Students',     'icon' => 'fa-users',         'color' => 'indigo'],
            ['val' => $stats['new_this_month'],   'label' => 'New This Month',     'icon' => 'fa-user-plus',     'color' => 'emerald'],
            ['val' => $stats['completed_courses'],'label' => 'Course Completions', 'icon' => 'fa-graduation-cap','color' => 'teal'],
            ['val' => $stats['pending'],          'label' => 'Pending Approvals',  'icon' => 'fa-clock',         'color' => 'amber'],
        ] as $s)
        <div class="glass rounded-2xl p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-{{ $s['color'] }}-100 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid {{ $s['icon'] }} text-{{ $s['color'] }}-600 text-lg"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ $s['label'] }}</p>
                <p class="text-2xl font-black text-slate-800 font-outfit">{{ $s['val'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Stats Row 2: Exams --}}
    @if(isset($stats['total_exams']) && $stats['total_exams'] > 0)
    <div class="grid grid-cols-3 gap-4">
        @foreach([
            ['val' => $stats['upcoming_exams'] ?? 0, 'label' => 'Upcoming Exams', 'icon' => 'fa-calendar-plus', 'color' => 'amber'],
            ['val' => $stats['live_exams'] ?? 0,     'label' => 'Live Now',        'icon' => 'fa-tower-broadcast','color' => 'emerald'],
            ['val' => $stats['total_exams'],          'label' => 'Total Exams',     'icon' => 'fa-file-pen',     'color' => 'violet'],
        ] as $s)
        <div class="glass rounded-2xl p-4 flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-{{ $s['color'] }}-100 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid {{ $s['icon'] }} text-{{ $s['color'] }}-600 text-sm"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ $s['label'] }}</p>
                <p class="text-xl font-black text-slate-800 font-outfit">{{ $s['val'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Quick Actions --}}
    <div class="glass rounded-2xl p-5">
        <h3 class="font-extrabold text-slate-800 text-sm mb-4 font-outfit">Quick Actions</h3>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('college.students') }}" class="btn-primary text-xs">
                <i class="fa-solid fa-users"></i> Manage Students
            </a>
            <button onclick="document.getElementById('add-student-modal').classList.remove('hidden')"
                    class="btn-primary text-xs" style="background:linear-gradient(135deg,#059669,#0d9488)">
                <i class="fa-solid fa-user-plus"></i> Add Student
            </button>
            <a href="{{ route('college.exams') }}" class="btn-primary text-xs" style="background:linear-gradient(135deg,#4f46e5,#7c3aed)">
                <i class="fa-solid fa-file-pen"></i> Manage Exams
            </a>
            <a href="{{ route('college.exams.create') }}" class="btn-secondary text-xs">
                <i class="fa-solid fa-plus"></i> Create Exam
            </a>
            <a href="{{ route('college.profile') }}" class="btn-secondary text-xs">
                <i class="fa-solid fa-building"></i> College Profile
            </a>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-5">

        {{-- Upcoming Exams --}}
        @if(isset($upcomingExams) && $upcomingExams->count())
        <div class="glass rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-extrabold text-slate-800 text-sm font-outfit">Upcoming Exams</h3>
                <a href="{{ route('college.exams') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">View All →</a>
            </div>
            @foreach($upcomingExams as $exam)
            @php $cfg = \App\Models\CollegeExam::$statuses[$exam->status]; @endphp
            <div class="px-5 py-3.5 border-b border-slate-100 last:border-0 hover:bg-slate-50 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-bold text-slate-800 text-sm">{{ $exam->title }}</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            {{ $exam->exam_date->format('d M Y') }} • {{ \Carbon\Carbon::parse($exam->start_time)->format('h:i A') }}
                        </p>
                    </div>
                    <span class="text-[10px] font-black px-2 py-1 rounded-full border {{ $cfg['badge'] }}">
                        {{ $cfg['label'] }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Student Progress --}}
        @if(isset($studentProgress) && $studentProgress->count())
        <div class="glass rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-extrabold text-slate-800 text-sm font-outfit">Individual Student Progress</h3>
                <a href="{{ route('college.students') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">View All →</a>
            </div>
            <div class="p-5 space-y-3">
                @php
                // $studentProgress keyed by campus_student_id OR collection
                $progressItems = is_a($studentProgress, \Illuminate\Support\Collection::class) ? $studentProgress->take(8) : collect($studentProgress)->take(8);
                @endphp
                @foreach($progressItems as $sp)
                @php
                    // Handle both object (DB result) and array formats
                    if (is_object($sp) && isset($sp->campus_student_id)) {
                        $stu = $recentStudents->firstWhere('id', $sp->campus_student_id);
                        $prog = round($sp->avg_progress ?? 0);
                        $name = $stu->name ?? 'Student';
                        $courses = $sp->course_count ?? 0;
                    } else {
                        $name = $sp['name'] ?? 'Student';
                        $prog = $sp['progress'] ?? 0;
                        $courses = $sp['courses'] ?? 0;
                    }
                @endphp
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <div class="flex items-center gap-2 min-w-0">
                            <div class="w-6 h-6 rounded-lg bg-gradient-to-br from-indigo-500 to-violet-600 text-white flex items-center justify-center text-[9px] font-black flex-shrink-0">
                                {{ strtoupper(substr($name, 0, 1)) }}
                            </div>
                            <p class="text-xs font-bold text-slate-800 truncate">{{ $name }}</p>
                        </div>
                        <span class="text-[10px] font-black text-slate-600 flex-shrink-0">{{ $prog }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                        <div class="h-full rounded-full {{ $prog >= 100 ? 'bg-emerald-500' : ($prog >= 60 ? 'bg-indigo-500' : 'bg-amber-400') }}"
                             style="width: {{ min($prog, 100) }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>

    {{-- Recent Students --}}
    @if($recentStudents->count())
    <div class="glass rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-extrabold text-slate-800 text-sm font-outfit">Recent Students</h3>
            <a href="{{ route('college.students') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">View All →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table w-full">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentStudents as $s)
                    <tr>
                        <td>
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 text-white flex items-center justify-center text-xs font-bold flex-shrink-0">
                                    {{ strtoupper(substr($s->name,0,1)) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800 text-xs">{{ $s->name }}</p>
                                    <p class="text-[10px] text-slate-400">{{ $s->student_id ?? '—' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-slate-500 text-xs">{{ $s->college_email }}</td>
                        <td class="text-slate-500 text-xs">{{ $s->department ?? '—' }}</td>
                        <td>
                            @if($s->status === 'approved') <span class="badge badge-green">Approved</span>
                            @elseif($s->status === 'pending') <span class="badge badge-amber">Pending</span>
                            @else <span class="badge badge-rose">Rejected</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <a href="{{ route('college.students.edit', $s) }}" class="text-[11px] font-bold text-indigo-600 hover:text-indigo-800 transition">Edit →</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="glass rounded-2xl p-10 text-center">
        <i class="fa-solid fa-users text-4xl text-slate-200 mb-4 block"></i>
        <p class="font-bold text-slate-600 text-sm">No students yet</p>
        <p class="text-slate-400 text-xs mt-1 mb-4">Add your first student or share the campus registration link</p>
        <button onclick="document.getElementById('add-student-modal').classList.remove('hidden')" class="btn-primary text-xs">
            <i class="fa-solid fa-user-plus"></i> Add First Student
        </button>
    </div>
    @endif
</div>

{{-- Add Student Modal --}}
<div id="add-student-modal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg p-6 space-y-4" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between">
            <h3 class="font-extrabold text-slate-800 text-base font-outfit">Add New Student</h3>
            <button onclick="document.getElementById('add-student-modal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('college.students.add') }}" class="space-y-3">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Full Name *</label>
                    <input type="text" name="name" required class="inp text-xs" placeholder="Student name">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Student ID</label>
                    <input type="text" name="student_id" class="inp text-xs" placeholder="Roll / Enroll no.">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">College Email *</label>
                <input type="email" name="college_email" required class="inp text-xs" placeholder="student@college.edu">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Department</label>
                    <input type="text" name="department" class="inp text-xs" placeholder="e.g. CS, ECE">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Semester</label>
                    <input type="text" name="semester" class="inp text-xs" placeholder="e.g. 3rd Sem">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Initial Password *</label>
                <input type="text" name="password" required class="inp text-xs" placeholder="Min 6 characters" value="college@123">
                <p class="text-[9px] text-slate-400 mt-1">Student can change this after first login</p>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="btn-primary flex-1 text-xs">
                    <i class="fa-solid fa-user-plus"></i> Add &amp; Approve Student
                </button>
                <button type="button" onclick="document.getElementById('add-student-modal').classList.add('hidden')" class="btn-secondary text-xs px-4">Cancel</button>
            </div>
        </form>
    </div>
</div>
@endsection
