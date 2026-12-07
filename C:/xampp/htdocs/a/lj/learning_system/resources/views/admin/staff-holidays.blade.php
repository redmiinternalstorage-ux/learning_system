@extends('admin.layout')
@section('title','Staff Holidays')
@section('page-title','Staff Holidays & Calendar')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="rounded-3xl p-6 text-white relative overflow-hidden" style="background:linear-gradient(135deg,#059669,#0d9488)">
        <div class="absolute -right-10 -top-10 w-44 h-44 rounded-full bg-white/10 blur-3xl pointer-events-none"></div>
        <div class="relative z-10">
            <h2 class="text-xl font-black font-outfit">🗓️ Staff Holiday Management</h2>
            <p class="text-emerald-100 text-sm mt-1">Manage public holidays — staff portal calendar updates automatically.</p>
            <p class="text-emerald-200 text-xs mt-1">Saturday & Sunday are always off by default. Add public/company holidays below.</p>
        </div>
    </div>

    {{-- Flash --}}
    @foreach(['success'=>'emerald','error'=>'rose'] as $k=>$c)
    @if(session($k))
    <div class="p-3.5 rounded-2xl bg-{{ $c }}-50 border border-{{ $c }}-200 text-{{ $c }}-700 text-xs font-semibold flex items-center gap-2">
        <i class="fa-solid fa-circle-{{ $k==='error'?'exclamation':'check' }}"></i> {{ session($k) }}
    </div>
    @endif
    @endforeach

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Add Holiday Form --}}
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
            <h3 class="font-black text-slate-900 font-outfit text-sm mb-4 pb-3 border-b border-slate-100 flex items-center gap-2">
                <i class="fa-solid fa-plus text-emerald-500"></i> Add Holiday
            </h3>
            <form method="POST" action="{{ route('admin.staff.holidays.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Date *</label>
                    <input type="date" name="holiday_date" required
                           value="{{ old('holiday_date') }}"
                           class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Holiday Name *</label>
                    <input type="text" name="name" required
                           value="{{ old('name') }}"
                           placeholder="e.g. Diwali, Republic Day"
                           class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Type</label>
                    <select name="type" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm font-bold focus:outline-none focus:border-emerald-500">
                        <option value="national">🇮🇳 National Holiday</option>
                        <option value="company">🏢 Company Holiday</option>
                        <option value="optional">🔵 Optional Holiday</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Color Tag</label>
                    <div class="grid grid-cols-5 gap-2">
                        @foreach(['rose'=>'bg-rose-500','amber'=>'bg-amber-500','violet'=>'bg-violet-500','sky'=>'bg-sky-500','emerald'=>'bg-emerald-500'] as $color=>$class)
                        <label class="cursor-pointer">
                            <input type="radio" name="color" value="{{ $color }}" {{ $color==='rose'?'checked':'' }} class="sr-only peer">
                            <div class="w-full h-7 rounded-lg {{ $class }} peer-checked:ring-2 peer-checked:ring-offset-2 peer-checked:ring-slate-700 transition"></div>
                        </label>
                        @endforeach
                    </div>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl text-sm font-black text-white shadow-md hover:opacity-90 transition" style="background:linear-gradient(135deg,#059669,#0d9488)">
                    <i class="fa-solid fa-calendar-plus mr-1.5"></i> Add Holiday
                </button>
            </form>

            {{-- Quick presets --}}
            <div class="mt-5 pt-4 border-t border-slate-100">
                <p class="text-xs font-bold text-slate-500 mb-3">Quick Add ({{ now()->year }}):</p>
                @php
                $presets = [
                    ['2026-01-26','Republic Day','national'],
                    ['2026-04-14','Dr. Ambedkar Jayanti','national'],
                    ['2026-08-15','Independence Day','national'],
                    ['2026-10-02','Gandhi Jayanti','national'],
                    ['2026-11-01','Diwali','national'],
                    ['2026-12-25','Christmas','national'],
                ];
                @endphp
                <div class="space-y-1.5">
                    @foreach($presets as [$date,$name,$type])
                    <form method="POST" action="{{ route('admin.staff.holidays.store') }}">
                        @csrf
                        <input type="hidden" name="holiday_date" value="{{ $date }}">
                        <input type="hidden" name="name" value="{{ $name }}">
                        <input type="hidden" name="type" value="{{ $type }}">
                        <input type="hidden" name="color" value="rose">
                        <button type="submit" class="w-full text-left px-3 py-2 rounded-xl bg-slate-50 hover:bg-emerald-50 border border-slate-100 hover:border-emerald-200 transition text-xs font-semibold text-slate-600 hover:text-emerald-700 flex items-center justify-between">
                            <span>{{ $name }}</span>
                            <span class="text-[9px] text-slate-400">{{ \Carbon\Carbon::parse($date)->format('d M') }}</span>
                        </button>
                    </form>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Year Overview --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Year selector --}}
            <div class="flex items-center gap-3">
                <a href="?year={{ $year - 1 }}" class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm font-bold transition">
                    ← {{ $year - 1 }}
                </a>
                <span class="text-lg font-black text-slate-900 font-outfit">{{ $year }}</span>
                <a href="?year={{ $year + 1 }}" class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm font-bold transition">
                    {{ $year + 1 }} →
                </a>
            </div>

            {{-- Month grid --}}
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($monthsData as $m => $data)
                <div class="bg-white rounded-2xl border border-slate-200 p-4">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="font-black text-slate-900 text-sm font-outfit">{{ $data['name'] }}</h4>
                        <a href="{{ route('staff.calendar', ['month'=>$m,'year'=>$year]) }}"
                           class="text-[9px] font-bold text-emerald-600 hover:text-emerald-700">View →</a>
                    </div>
                    <div class="space-y-1.5 text-[10px]">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Work Days</span>
                            <span class="font-black text-emerald-700">{{ $data['workDays'] }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Weekends</span>
                            <span class="font-black text-rose-600">{{ $data['weekends'] }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Holidays</span>
                            <span class="font-black text-amber-700">{{ $data['holidays']->count() }}</span>
                        </div>
                    </div>
                    @if($data['holidays']->count())
                    <div class="mt-2 pt-2 border-t border-slate-100 space-y-1">
                        @foreach($data['holidays'] as $h)
                        <div class="flex items-center justify-between">
                            <span class="text-[9px] text-slate-600 truncate max-w-[100px]">{{ $h->name }}</span>
                            <div class="flex items-center gap-1">
                                <span class="text-[8px] text-slate-400">{{ \Carbon\Carbon::parse($h->holiday_date)->format('d') }}</span>
                                <form method="POST" action="{{ route('admin.staff.holidays.destroy', $h->id) }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Remove {{ addslashes($h->name) }}?')"
                                            class="text-[8px] text-rose-500 hover:text-rose-700 font-bold ml-1">✕</button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endforeach
            </div>

            {{-- All holidays table --}}
            @if($holidays->count())
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-black text-slate-900 font-outfit text-sm">All Holidays ({{ $year }})</h3>
                    <span class="text-xs font-bold text-slate-400">{{ $holidays->count() }} total</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-slate-50 border-b border-slate-100">
                            <tr>
                                <th class="text-left px-4 py-3 font-bold text-slate-500 uppercase tracking-wider">Date</th>
                                <th class="text-left px-4 py-3 font-bold text-slate-500 uppercase tracking-wider">Name</th>
                                <th class="text-left px-4 py-3 font-bold text-slate-500 uppercase tracking-wider">Type</th>
                                <th class="text-right px-4 py-3 font-bold text-slate-500 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($holidays as $h)
                            <tr class="border-b border-slate-50 hover:bg-slate-50 transition">
                                <td class="px-4 py-3 font-bold text-slate-900">{{ \Carbon\Carbon::parse($h->holiday_date)->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $h->name }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase
                                        {{ $h->type==='national'?'bg-rose-100 text-rose-700':($h->type==='company'?'bg-sky-100 text-sky-700':'bg-violet-100 text-violet-700') }}">
                                        {{ $h->type }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <form method="POST" action="{{ route('admin.staff.holidays.destroy', $h->id) }}" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" onclick="return confirm('Remove this holiday?')"
                                                class="text-rose-500 hover:text-rose-700 font-bold transition">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @else
            <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center">
                <i class="fa-solid fa-calendar text-4xl text-slate-200 mb-3 block"></i>
                <p class="font-bold text-slate-500 text-sm">No holidays added for {{ $year }}</p>
                <p class="text-slate-400 text-xs mt-1">Use the form on the left to add public holidays.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
