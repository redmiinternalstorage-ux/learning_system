@extends('admin.layout')
@section('title', 'Technical Support Team')
@section('page-title', 'Technical Support Team Panel')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <div class="relative bg-gradient-to-r from-slate-900 to-indigo-950 rounded-3xl overflow-hidden shadow-sm p-6 sm:p-8 text-white">
        <div class="absolute right-0 bottom-0 opacity-10 transform translate-y-10 translate-x-10 hidden md:block">
            <i class="fa-solid fa-headset text-[180px]"></i>
        </div>
        <div class="relative z-10 max-w-2xl">
            <span class="bg-indigo-500/30 text-indigo-200 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider border border-indigo-500/40">
                Restricted — Technical Team
            </span>
            <h2 class="text-2xl sm:text-3xl font-black mt-3">Technical Support Team Panel</h2>
            <p class="text-indigo-200 mt-1.5 text-sm font-medium">
                Monitor all reported technical issues, investigate, and resolve them with full status tracking.
            </p>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-3">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-amber-100 shadow-sm">
            <p class="text-[10px] font-bold text-amber-600 uppercase tracking-wider">Pending</p>
            <p class="text-2xl font-extrabold text-amber-700 mt-1">{{ $stats['pending'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-blue-100 shadow-sm">
            <p class="text-[10px] font-bold text-blue-600 uppercase tracking-wider">In Progress</p>
            <p class="text-2xl font-extrabold text-blue-700 mt-1">{{ $stats['in_progress'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-violet-100 shadow-sm">
            <p class="text-[10px] font-bold text-violet-600 uppercase tracking-wider">Under Working</p>
            <p class="text-2xl font-extrabold text-violet-700 mt-1">{{ $stats['under_working'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-emerald-100 shadow-sm">
            <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">Solved</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $stats['solved'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-rose-100 shadow-sm">
            <p class="text-[10px] font-bold text-rose-600 uppercase tracking-wider">Rejected</p>
            <p class="text-2xl font-extrabold text-rose-700 mt-1">{{ $stats['rejected'] }}</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title, description, user..." class="inp">
            </div>
            <div>
                <label class="block text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1">Status</label>
                <select name="status" class="inp">
                    <option value="">All</option>
                    @foreach(\App\Models\TechnicalReport::$statuses as $key => $s)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $s['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1">Priority</label>
                <select name="priority" class="inp">
                    <option value="">All</option>
                    @foreach(\App\Models\TechnicalReport::$priorities as $key => $p)
                    <option value="{{ $key }}" @selected(request('priority') === $key)>{{ $p['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1">Sort</label>
                <select name="sort" class="inp">
                    <option value="latest" @selected(request('sort') === 'latest' || !request('sort'))>Latest First</option>
                    <option value="oldest" @selected(request('sort') === 'oldest')>Oldest First</option>
                    <option value="priority" @selected(request('sort') === 'priority')>By Priority</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                <i class="fa-solid fa-filter"></i> Filter
            </button>
            @if(request()->hasAny(['search', 'status', 'priority', 'sort']))
            <a href="{{ route('admin.tech.index') }}" class="px-3 py-2.5 rounded-xl border border-slate-200 text-slate-500 hover:bg-slate-50 text-xs font-bold transition">Clear</a>
            @endif
        </form>
    </div>

    {{-- Reports table --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-extrabold text-slate-900">
                <i class="fa-solid fa-list-check text-indigo-500"></i> All Reports
                <span class="text-slate-400 font-semibold text-xs ml-1">({{ $reports->total() }})</span>
            </h3>
        </div>

        @if($reports->isEmpty())
        <div class="p-10 text-center">
            <i class="fa-solid fa-inbox text-4xl text-slate-200 mb-3 block"></i>
            <p class="text-sm font-bold text-slate-500">No reports found</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="px-4 py-3 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">ID</th>
                        <th class="px-4 py-3 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Issue &amp; User</th>
                        <th class="px-4 py-3 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Priority</th>
                        <th class="px-4 py-3 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Assigned</th>
                        <th class="px-4 py-3 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Submitted</th>
                        <th class="px-4 py-3 text-right text-[10px] font-black text-slate-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($reports as $r)
                    @php $st = \App\Models\TechnicalReport::$statuses[$r->status]; @endphp
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="px-4 py-3">
                            <span class="text-xs font-black text-slate-400">#{{ $r->id }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-xs font-bold text-slate-900 leading-tight">{{ \Illuminate\Support\Str::limit($r->title, 45) }}</p>
                            <p class="text-[10px] text-slate-500 mt-0.5">
                                <i class="fa-solid fa-user text-[8px]"></i> {{ $r->user->name }}
                                @if($r->screenshot_path)<span class="ml-1 text-indigo-500" title="Has screenshot"><i class="fa-solid fa-image text-[9px]"></i></span>@endif
                            </p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="text-[10px] font-black uppercase tracking-wider px-2 py-1 rounded-full border {{ $st['badge'] }}">
                                <i class="fa-solid {{ $st['icon'] }} text-[8px]"></i> {{ $st['label'] }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="text-[10px] font-black uppercase px-2 py-1 rounded-full border {{ \App\Models\TechnicalReport::$priorities[$r->priority]['badge'] }}">
                                {{ \App\Models\TechnicalReport::$priorities[$r->priority]['label'] }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @if($r->assignee)
                            <span class="text-[11px] font-bold text-slate-700">{{ $r->assignee->name }}</span>
                            @else
                            <span class="text-[11px] text-slate-300 font-semibold">Unassigned</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-[11px] font-semibold text-slate-600">{{ $r->created_at->setTimezone('Asia/Kolkata')->format('d M, h:i A') }}</p>
                            @if($r->solved_at)
                            <p class="text-[9px] text-emerald-600 font-bold">{{ $r->created_at->diffForHumans($r->solved_at, true) }} to solve</p>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.tech.show', $r) }}"
                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-[10px] font-bold transition">
                                <i class="fa-solid fa-eye text-[9px]"></i> Investigate
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-slate-100">{{ $reports->links() }}</div>
        @endif
    </div>
</div>
@endsection
