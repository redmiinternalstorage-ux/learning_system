@extends('layouts.app')

@section('title', 'My Certificates')
@section('page-title', 'My Certificates')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 p-6 lg:p-8 text-white shadow-xl">
        <div class="absolute right-0 bottom-0 opacity-10 translate-x-12 translate-y-12 hidden md:block">
            <i class="fa-solid fa-award text-[200px]"></i>
        </div>
        <div class="relative z-10 max-w-2xl">
            <span class="bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">
                <i class="fa-solid fa-award mr-1"></i> Achievements
            </span>
            <h1 class="text-2xl sm:text-3xl font-black mt-3 font-outfit">My Certificates</h1>
            <p class="text-emerald-50 mt-1.5 text-sm font-medium">
                You have earned {{ $certificates->count() }} certificate{{ $certificates->count() !== 1 ? 's' : '' }}.
                {{ $inProgress->count() > 0 ? $inProgress->count() . ' course(s) still in progress.' : '' }}
            </p>
        </div>
    </div>

    {{-- Certificates earned --}}
    @if($certificates->isEmpty())
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-14 text-center">
        <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-amber-100 to-orange-100 flex items-center justify-center mx-auto mb-5">
            <i class="fa-solid fa-award text-amber-400 text-3xl"></i>
        </div>
        <p class="font-extrabold text-slate-700 text-base font-outfit">No certificates yet</p>
        <p class="text-slate-400 text-sm mt-1 mb-5">Complete a course (all assignments or full video) to earn your first certificate!</p>
        <a href="{{ route('courses.public') }}"
           class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white text-sm font-bold shadow-md transition hover:from-emerald-700 hover:to-teal-700">
            <i class="fa-solid fa-compass"></i> Explore Courses
        </a>
    </div>
    @else
    <div class="grid sm:grid-cols-2 gap-5">
        @foreach($certificates as $cert)
        @php $course = $cert['course']; @endphp
        <div class="bg-white rounded-2xl border-2 border-amber-200 shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-200 overflow-hidden group">
            {{-- Certificate ribbon header --}}
            <div class="h-24 relative overflow-hidden" style="background:linear-gradient(135deg,#f59e0b,#d97706);">
                <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(circle at 1px 1px,white 1px,transparent 0);background-size:20px 20px;"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <i class="fa-solid fa-award text-white/30 text-5xl"></i>
                </div>
                <div class="absolute top-3 left-3 flex items-center gap-1.5 bg-white/90 text-amber-700 text-[9px] font-black px-2.5 py-1 rounded-lg uppercase tracking-wider">
                    <i class="fa-solid fa-certificate"></i> Verified Certificate
                </div>
                <div class="absolute bottom-3 left-4 right-4">
                    <p class="text-white font-black text-sm font-outfit leading-tight line-clamp-2">{{ $course->title }}</p>
                </div>
            </div>

            <div class="p-5 space-y-3">
                <div class="flex items-center justify-between text-[11px]">
                    <span class="text-slate-400 font-bold"><i class="fa-solid fa-user-tie mr-1 text-emerald-500"></i>{{ $cert['instructor'] }}</span>
                    <span class="text-slate-400 font-bold"><i class="fa-solid fa-clock mr-1 text-emerald-500"></i>{{ $cert['hours'] }} hrs</span>
                </div>
                <div class="flex items-center justify-between text-[11px]">
                    <span class="text-slate-400 font-bold"><i class="fa-solid fa-calendar-check mr-1 text-emerald-500"></i>Completed {{ $cert['completed_on'] }}</span>
                    <span class="text-[9px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-0.5 rounded-full uppercase tracking-wider">{{ $course->category }}</span>
                </div>

                {{-- Actions --}}
                <div class="flex gap-2 pt-3 border-t border-slate-100">
                    <a href="{{ route('certificates.view', $course) }}" target="_blank"
                       class="flex-1 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white text-xs font-bold text-center flex items-center justify-center gap-1.5 shadow-sm hover:from-emerald-700 hover:to-teal-700 transition">
                        <i class="fa-solid fa-eye text-[10px]"></i> View Certificate
                    </a>
                    <a href="{{ route('certificates.download', $course) }}"
                       class="flex-1 py-2.5 rounded-xl border-2 border-amber-300 text-amber-700 text-xs font-bold text-center flex items-center justify-center gap-1.5 hover:bg-amber-50 transition">
                        <i class="fa-solid fa-download text-[10px]"></i> Download PDF
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- In-progress nudge --}}
    @if($inProgress->isNotEmpty())
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
        <h3 class="font-extrabold text-slate-900 text-sm mb-3 flex items-center gap-2">
            <i class="fa-solid fa-spinner text-amber-500"></i> Keep Going — In Progress
        </h3>
        <div class="space-y-2.5">
            @foreach($inProgress as $course)
            @php $prog = (int)($course->pivot->progress ?? 0); @endphp
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white font-bold text-xs flex-shrink-0">
                    {{ strtoupper(substr($course->title,0,1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-slate-800 truncate">{{ $course->title }}</p>
                    <div class="w-full bg-slate-100 rounded-full h-1.5 mt-1 overflow-hidden">
                        <div class="bg-gradient-to-r from-emerald-500 to-teal-500 h-full rounded-full" style="width:{{ $prog }}%"></div>
                    </div>
                </div>
                <span class="text-[10px] font-black text-emerald-600 flex-shrink-0">{{ $prog }}%</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection
