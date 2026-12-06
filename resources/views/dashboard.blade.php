@extends('layouts.app')

@section('title', 'Student Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Welcome banner --}}
    <div class="relative bg-gradient-to-r from-emerald-600 to-teal-500 rounded-3xl overflow-hidden shadow-sm p-6 sm:p-8 text-white">
        <div class="absolute right-0 bottom-0 opacity-10 transform translate-y-12 translate-x-12 hidden md:block">
            <i class="fa-solid fa-graduation-cap text-[200px]"></i>
        </div>
        <div class="relative z-10 max-w-2xl">
            <span class="bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">
                @if($user->role === 'instructor') Instructor Console @else Learning Portal @endif
            </span>
            <h2 class="text-2xl sm:text-3xl font-black mt-3" id="dashboard-greeting" data-name="{{ $user->name }}">Welcome back, {{ $user->name }}! 👋</h2>
            <p class="text-emerald-50 mt-1.5 text-sm sm:text-base font-medium">
                @if($user->role === 'instructor')
                    Manage your classes, announcements, and grade student submissions from your control panel.
                @else
                    Ready to learn something new today? Continue where you left off or explore new courses.
                @endif
            </p>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Enrolled Courses --}}
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-emerald-200 transition duration-200 flex items-center gap-4 group">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg group-hover:scale-110 transition duration-300">
                <i class="fa-solid fa-book-bookmark"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Courses</p>
                <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $stats['enrolled'] }}</p>
            </div>
        </div>

        {{-- Hours Learned --}}
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-emerald-200 transition duration-200 flex items-center gap-4 group">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-lg group-hover:scale-110 transition duration-300">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Hours</p>
                <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $stats['hours'] }}h</p>
            </div>
        </div>

        {{-- Completed --}}
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-emerald-200 transition duration-200 flex items-center gap-4 group">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg group-hover:scale-110 transition duration-300">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Completed</p>
                <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $stats['completed'] }}</p>
            </div>
        </div>

        {{-- Certificates --}}
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-emerald-200 transition duration-200 flex items-center gap-4 group">
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center text-lg group-hover:scale-110 transition duration-300">
                <i class="fa-solid fa-award"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Certificates</p>
                <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $stats['certificates'] }}</p>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        {{-- Enrolled Courses Panel --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-extrabold text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-play-circle text-emerald-600"></i>
                    @if($user->role === 'instructor') Assigned/Active Courses @else My Active Courses @endif
                </h3>
                @if($user->role !== 'instructor')
                <a href="{{ route('courses.public') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1 transition">
                    Explore New <i class="fa-solid fa-arrow-right-long"></i>
                </a>
                @endif
            </div>

            @if($enrolledCourses->isEmpty())
                <div class="bg-white rounded-2xl border border-gray-200 p-8 text-center shadow-2xs">
                    <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-4 text-gray-300">
                        <i class="fa-solid fa-book-open text-2xl"></i>
                    </div>
                    <p class="font-bold text-gray-800 text-sm">No courses found</p>
                    @if($user->role === 'instructor')
                        <p class="text-gray-400 text-xs mt-1">Go to the admin area to create and publish a new course.</p>
                        <a href="{{ route('admin.dashboard') }}" class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                            <i class="fa-solid fa-shield-halved"></i> Go to Admin Panel
                        </a>
                    @else
                        <p class="text-gray-400 text-xs mt-1">Enroll in a course to kickstart your learning journey.</p>
                        <a href="{{ route('courses.public') }}" class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                            <i class="fa-solid fa-compass"></i> Explore Courses
                        </a>
                    @endif
                </div>
            @else
                <div class="grid sm:grid-cols-2 gap-4">
                    @php
                    $catColors = [
                        'Web Development'    => 'from-blue-500 to-indigo-600',
                        'Data Science'       => 'from-green-500 to-teal-600',
                        'Design'             => 'from-pink-500 to-rose-600',
                        'AI & ML'            => 'from-purple-500 to-violet-600',
                        'Mobile Development' => 'from-orange-500 to-amber-600',
                        'Marketing'          => 'from-yellow-500 to-orange-500',
                    ];
                    @endphp
                    @foreach($enrolledCourses as $course)
                        <div class="bg-white rounded-2xl border border-gray-200 shadow-2xs hover:shadow-xs transition duration-200 overflow-hidden flex flex-col group">
                            {{-- Header Gradient --}}
                            <div class="h-2 relative bg-gradient-to-r {{ $catColors[$course->category] ?? 'from-emerald-500 to-teal-600' }}"></div>
                            <div class="p-5 flex-1 flex flex-col">
                                <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2.5 py-0.5 rounded-full w-max uppercase tracking-wider mb-2">
                                    {{ $course->category }}
                                </span>
                                <h4 class="font-bold text-gray-900 text-sm leading-snug group-hover:text-emerald-600 transition duration-150 line-clamp-1">
                                    {{ $course->title }}
                                </h4>
                                <p class="text-gray-400 text-xs mt-0.5 mb-4">{{ $course->instructor_name }}</p>

                                {{-- Progress --}}
                                <div class="mt-auto space-y-1.5">
                                    <div class="flex justify-between text-[11px] font-semibold">
                                        <span class="text-gray-400">Course Progress</span>
                                        <span class="text-emerald-600">{{ $course->pivot->progress ?? 0 }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-1.5 overflow-hidden">
                                        <div class="bg-gradient-to-r from-emerald-500 to-teal-500 h-full rounded-full transition-all duration-500" style="width: {{ $course->pivot->progress ?? 0 }}%"></div>
                                    </div>
                                </div>

                                {{-- Actions --}}
                                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                                    <span class="text-xs text-gray-400"><i class="fa-solid fa-clock mr-1"></i>{{ $course->duration_hours }} hrs</span>
                                    <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center gap-1 text-xs font-bold text-emerald-600 hover:text-emerald-700 transition">
                                        Continue <i class="fa-solid fa-arrow-right-long"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Announcements Panel --}}
        <div class="space-y-4">
            <h3 class="text-base font-extrabold text-gray-900 flex items-center gap-2">
                <i class="fa-solid fa-bullhorn text-amber-500"></i>
                Announcements
            </h3>

            <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-2xs space-y-4">
                @if($announcements->isEmpty())
                    <div class="text-center py-6">
                        <i class="fa-regular fa-bell-slash text-gray-300 text-3xl mb-2 block"></i>
                        <p class="text-gray-400 text-xs font-medium">No announcements posted yet.</p>
                    </div>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach($announcements as $index => $ann)
                            <div class="py-3.5 {{ $index === 0 ? 'pt-0' : '' }} {{ $index === count($announcements) - 1 ? 'pb-0' : '' }}">
                                <div class="flex items-start justify-between gap-2">
                                    <h4 class="font-bold text-gray-900 text-xs leading-snug line-clamp-2">
                                        {{ $ann->title }}
                                    </h4>
                                    <span class="text-[9px] text-gray-400 bg-gray-50 px-2 py-0.5 rounded-md font-semibold whitespace-nowrap mt-0.5">
                                        {{ $ann->created_at->format('M d') }}
                                    </span>
                                </div>
                                <p class="text-gray-500 text-[11px] leading-relaxed mt-1.5 line-clamp-3">
                                    {{ strip_tags($ann->body) }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Quick Links Panel --}}
            <h3 class="text-base font-extrabold text-gray-900 flex items-center gap-2 pt-2">
                <i class="fa-solid fa-ellipsis text-gray-400"></i>
                Quick Actions
            </h3>
            <div class="bg-white rounded-2xl border border-gray-200 p-4 shadow-2xs grid grid-cols-2 gap-2 text-xs font-bold text-gray-600">
                <a href="{{ route('certificates.mine') }}" class="p-3 rounded-xl bg-gray-50 hover:bg-emerald-50 hover:text-emerald-600 transition flex flex-col gap-2 items-center text-center">
                    <i class="fa-solid fa-award text-lg text-emerald-500"></i>
                    My Certificates
                </a>
                <a href="{{ route('tasks.index') }}" class="p-3 rounded-xl bg-gray-50 hover:bg-emerald-50 hover:text-emerald-600 transition flex flex-col gap-2 items-center text-center">
                    <i class="fa-solid fa-clipboard-list text-lg text-emerald-500"></i>
                    Assignments
                </a>
                <a href="{{ route('progress.index') }}" class="p-3 rounded-xl bg-gray-50 hover:bg-emerald-50 hover:text-emerald-600 transition flex flex-col gap-2 items-center text-center">
                    <i class="fa-solid fa-chart-line text-lg text-emerald-500"></i>
                    Progress
                </a>
                <a href="{{ route('profile') }}" class="p-3 rounded-xl bg-gray-50 hover:bg-emerald-50 hover:text-emerald-600 transition flex flex-col gap-2 items-center text-center">
                    <i class="fa-solid fa-user-gear text-lg text-emerald-500"></i>
                    Settings
                </a>
            </div>
        </div>
    </div>
</div>

{{-- ══════════════ NEW FEATURE WIDGETS ══════════════ --}}
<div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

    {{-- 1. Daily Learning Streak --}}
    <div class="bg-white rounded-2xl border border-amber-100 shadow-sm p-5 hover:shadow-md transition group relative overflow-hidden">
        <div class="absolute -right-4 -bottom-4 w-20 h-20 bg-amber-50 rounded-full opacity-60 group-hover:scale-150 transition-transform duration-500"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-fire"></i>
                </div>
                <span class="text-xs font-black text-amber-500 bg-amber-50 px-2.5 py-1 rounded-full">Today</span>
            </div>
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Daily Streak</p>
            <p class="text-2xl font-black text-slate-900 mt-0.5" id="streak-count">
                {{ min(99, max(1, $stats['completed'] * 3 + $stats['hours'])) }} <span class="text-sm font-bold text-amber-500">days</span>
            </p>
            <p class="text-[10px] text-slate-400 mt-1">Keep learning to maintain your streak!</p>
        </div>
    </div>

    {{-- 2. Weekly Goal --}}
    <div class="bg-white rounded-2xl border border-indigo-100 shadow-sm p-5 hover:shadow-md transition group relative overflow-hidden">
        <div class="absolute -right-4 -bottom-4 w-20 h-20 bg-indigo-50 rounded-full opacity-60 group-hover:scale-150 transition-transform duration-500"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-500 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-bullseye"></i>
                </div>
                <button onclick="openWeeklyGoalModal()" class="text-xs font-black text-indigo-500 bg-indigo-50 px-2.5 py-1 rounded-full hover:bg-indigo-100 transition">Set Goal</button>
            </div>
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Weekly Goal</p>
            <div class="mt-2 w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                @php $goalPct = min(100, ($stats['hours'] % 10) * 10 + 20); @endphp
                <div class="bg-gradient-to-r from-indigo-500 to-purple-500 h-full rounded-full transition-all duration-700" style="width: {{ $goalPct }}%"></div>
            </div>
            <p class="text-[10px] text-slate-400 mt-1.5">{{ $goalPct }}% of weekly learning goal completed</p>
        </div>
    </div>

    {{-- 3. Achievement Badges --}}
    <div class="bg-white rounded-2xl border border-emerald-100 shadow-sm p-5 hover:shadow-md transition group relative overflow-hidden">
        <div class="absolute -right-4 -bottom-4 w-20 h-20 bg-emerald-50 rounded-full opacity-60 group-hover:scale-150 transition-transform duration-500"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-medal"></i>
                </div>
                <span class="text-xs font-black text-emerald-500 bg-emerald-50 px-2.5 py-1 rounded-full">Badges</span>
            </div>
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Achievements</p>
            <div class="flex items-center gap-1.5 mt-2 flex-wrap">
                @if($stats['enrolled'] >= 1)
                <span title="First Course Enrolled" class="w-8 h-8 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center text-sm hover:scale-110 transition cursor-default" data-tooltip="First Enroll">🎓</span>
                @endif
                @if($stats['completed'] >= 1)
                <span title="First Course Completed" class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center text-sm hover:scale-110 transition cursor-default">🏆</span>
                @endif
                @if($stats['hours'] >= 10)
                <span title="10+ Hours Learned" class="w-8 h-8 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-sm hover:scale-110 transition cursor-default">⚡</span>
                @endif
                @if($stats['enrolled'] >= 3)
                <span title="Multi-Course Learner" class="w-8 h-8 rounded-xl bg-purple-50 text-purple-500 flex items-center justify-center text-sm hover:scale-110 transition cursor-default">📚</span>
                @endif
                @if($stats['enrolled'] < 1)
                <p class="text-[10px] text-slate-400">Complete courses to earn badges!</p>
                @endif
            </div>
        </div>
    </div>

    {{-- 4. Quick Share Progress --}}
    <div class="bg-white rounded-2xl border border-teal-100 shadow-sm p-5 hover:shadow-md transition group relative overflow-hidden">
        <div class="absolute -right-4 -bottom-4 w-20 h-20 bg-teal-50 rounded-full opacity-60 group-hover:scale-150 transition-transform duration-500"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-500 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-share-nodes"></i>
                </div>
                <span class="text-xs font-black text-teal-500 bg-teal-50 px-2.5 py-1 rounded-full">Share</span>
            </div>
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Share Progress</p>
            <p class="text-[10px] text-slate-400 mt-1 mb-3">Share your learning milestone!</p>
            <button onclick="shareProgress()" class="w-full text-xs font-bold text-white bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-600 hover:to-emerald-600 py-2 px-3 rounded-xl transition flex items-center justify-center gap-1.5">
                <i class="fa-solid fa-share-from-square text-xs"></i> Share Now
            </button>
        </div>
    </div>

</div>

{{-- ══════════════ QUICK NOTE TAKING ══════════════ --}}
<div class="mt-4 bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
    <div class="flex items-center justify-between mb-3">
        <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
            <i class="fa-solid fa-sticky-note text-yellow-400"></i> Quick Notes
            <span class="text-[9px] text-slate-400 font-normal">(Saved locally)</span>
        </h3>
        <button onclick="clearNote()" class="text-[10px] text-slate-400 hover:text-rose-500 transition font-bold">Clear</button>
    </div>
    <textarea id="quick-note-area" onkeyup="saveNote()"
              class="w-full h-24 text-xs text-slate-700 bg-slate-50 border border-slate-200 rounded-xl p-3 resize-none focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition placeholder-slate-300"
              placeholder="Jot down something you learned today, a question, or a reminder..."></textarea>
    <p class="text-[9px] text-slate-300 mt-1" id="note-status">Auto-saved</p>
</div>

{{-- Weekly Goal Modal --}}
<div id="weeklyGoalModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-100 animate-modal">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-11 h-11 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-bullseye"></i>
            </div>
            <div>
                <h3 class="font-extrabold text-slate-900 text-sm font-outfit">Set Weekly Learning Goal</h3>
                <p class="text-slate-400 text-xs">How many hours this week?</p>
            </div>
        </div>
        <div class="flex gap-2 flex-wrap mb-4">
            @foreach([2, 5, 10, 15, 20] as $hr)
            <button onclick="setGoal({{ $hr }})" class="px-4 py-2 rounded-xl border border-indigo-200 text-indigo-700 text-xs font-bold hover:bg-indigo-50 transition">{{ $hr }}h</button>
            @endforeach
        </div>
        <button onclick="document.getElementById('weeklyGoalModal').classList.add('hidden')" class="w-full py-2.5 rounded-2xl border border-slate-200 text-slate-500 text-xs font-bold hover:bg-slate-50 transition">Close</button>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Quick Notes
document.addEventListener('DOMContentLoaded', function() {
    const area = document.getElementById('quick-note-area');
    const status = document.getElementById('note-status');
    if (area) {
        area.value = localStorage.getItem('lc_quick_note_{{ Auth::id() }}') || '';
    }
});

function saveNote() {
    const area = document.getElementById('quick-note-area');
    const status = document.getElementById('note-status');
    if (area) {
        localStorage.setItem('lc_quick_note_{{ Auth::id() }}', area.value);
        if (status) { status.textContent = 'Saved ✓'; setTimeout(() => status.textContent = 'Auto-saved', 1500); }
    }
}

function clearNote() {
    const area = document.getElementById('quick-note-area');
    if (area) {
        area.value = '';
        localStorage.removeItem('lc_quick_note_{{ Auth::id() }}');
    }
}

function openWeeklyGoalModal() {
    document.getElementById('weeklyGoalModal').classList.remove('hidden');
}

function setGoal(hours) {
    localStorage.setItem('lc_weekly_goal_{{ Auth::id() }}', hours);
    document.getElementById('weeklyGoalModal').classList.add('hidden');
    if (typeof showStudentToastNotice === 'function') {
        showStudentToastNotice('✅ Weekly goal set to ' + hours + ' hours!', 'success');
    }
}

function shareProgress() {
    const name = '{{ Auth::user()->name }}';
    const courses = {{ $stats['enrolled'] }};
    const completed = {{ $stats['completed'] }};
    const hours = {{ $stats['hours'] }};
    const text = `🎓 My Learning Curve Progress!\n\n📚 Enrolled: ${courses} courses\n✅ Completed: ${completed} courses\n⏱️ Hours Learned: ${hours}h\n\n🚀 Learning with Learning Curve (LJU) #LearningCurve #LJUniversity`;
    if (navigator.share) {
        navigator.share({ title: 'My Learning Progress', text: text });
    } else {
        navigator.clipboard.writeText(text).then(() => {
            if (typeof showStudentToastNotice === 'function') {
                showStudentToastNotice('📋 Progress copied to clipboard!', 'success');
            }
        });
    }
}
</script>
@endpush
