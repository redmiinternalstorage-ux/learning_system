@extends('layouts.app')
@section('title', 'Report Technical Issue')
@section('page-title', 'Technical Issue Reports')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <div class="relative bg-gradient-to-r from-slate-800 to-indigo-900 rounded-3xl overflow-hidden shadow-sm p-6 sm:p-8 text-white">
        <div class="absolute right-0 bottom-0 opacity-10 transform translate-y-10 translate-x-10 hidden md:block">
            <i class="fa-solid fa-screwdriver-wrench text-[180px]"></i>
        </div>
        <div class="relative z-10 max-w-2xl">
            <span class="bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">
                Technical Support Team
            </span>
            <h2 class="text-2xl sm:text-3xl font-black mt-3">Facing a Technical Issue?</h2>
            <p class="text-indigo-100 mt-1.5 text-sm font-medium">
                Report any website bug, broken feature, or error you see. Attach a screenshot so our Technical Team can fix it faster.
            </p>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-lg"><i class="fa-solid fa-inbox"></i></div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Reports</p>
                <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $stats['total'] }}</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-amber-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-lg"><i class="fa-solid fa-hourglass-half"></i></div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pending</p>
                <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $stats['pending'] }}</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-violet-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-violet-50 text-violet-500 flex items-center justify-center text-lg"><i class="fa-solid fa-screwdriver-wrench"></i></div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">In Work</p>
                <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $stats['active'] }}</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center text-lg"><i class="fa-solid fa-circle-check"></i></div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Solved</p>
                <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $stats['solved'] }}</p>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-5 gap-6">
        {{-- ── Report Form ── --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2 mb-1">
                    <i class="fa-solid fa-bug text-rose-500"></i> Report a New Issue
                </h3>
                <p class="text-slate-400 text-xs mb-5">Describe the problem and attach a screenshot.</p>

                <form method="POST" action="{{ route('tech-reports.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Issue Title <span class="text-rose-500">*</span></label>
                        <input type="text" name="title" required maxlength="200" placeholder="e.g. Certificate download button not working"
                               class="inp" value="{{ old('title') }}">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Description <span class="text-rose-500">*</span></label>
                        <textarea name="description" required maxlength="5000" rows="5" placeholder="Explain what happened, what you expected, and what actually occurred..."
                                  class="inp">{{ old('description') }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">Page URL</label>
                            <input type="url" name="page_url" maxlength="500" placeholder="https://..." class="inp" value="{{ old('page_url') }}">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">Browser</label>
                            <input type="text" name="browser" maxlength="100" placeholder="Chrome 120" class="inp" value="{{ old('browser') }}">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">Device</label>
                            <select name="device_type" class="inp">
                                <option value="">Select...</option>
                                <option value="desktop" @selected(old('device_type') === 'desktop')>Desktop / Laptop</option>
                                <option value="mobile" @selected(old('device_type') === 'mobile')>Mobile</option>
                                <option value="tablet" @selected(old('device_type') === 'tablet')>Tablet</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">Priority</label>
                            <select name="priority" required class="inp">
                                @foreach(\App\Models\TechnicalReport::$priorities as $key => $p)
                                <option value="{{ $key }}" @selected(old('priority') === $key)>{{ $p['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Screenshot <span class="text-slate-400 font-normal">(JPG/PNG/WebP, max 5MB)</span></label>
                        <div class="border-2 border-dashed border-slate-200 rounded-xl p-4 text-center hover:border-emerald-300 transition cursor-pointer" id="screenshot-drop">
                            <input type="file" name="screenshot" accept="image/*" id="screenshot-input" class="hidden" onchange="previewScreenshot(this)">
                            <label for="screenshot-input" class="cursor-pointer">
                                <i class="fa-solid fa-cloud-arrow-up text-2xl text-slate-300 block mb-2"></i>
                                <p class="text-xs font-semibold text-slate-500" id="screenshot-label">Click to attach a screenshot</p>
                            </label>
                            <img id="screenshot-preview" class="hidden mt-3 max-h-32 rounded-lg mx-auto border border-slate-100" alt="preview">
                        </div>
                        @error('screenshot')<p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="w-full py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white text-xs font-extrabold transition flex items-center justify-center gap-2 shadow-lg shadow-indigo-500/25">
                        <i class="fa-solid fa-paper-plane"></i> Submit Report
                    </button>
                </form>
            </div>
        </div>

        {{-- ── My Reports ── --}}
        <div class="lg:col-span-3">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-indigo-500"></i> My Reports
                </h3>
            </div>

            @if($reports->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center shadow-sm">
                <i class="fa-solid fa-clipboard-check text-4xl text-slate-200 mb-3 block"></i>
                <p class="font-bold text-slate-700 text-sm">No reports yet</p>
                <p class="text-slate-400 text-xs mt-1">If you face any issue on the website, submit a report here.</p>
            </div>
            @else
            <div class="space-y-3">
                @foreach($reports as $r)
                @php $st = \App\Models\TechnicalReport::$statuses[$r->status]; @endphp
                <a href="{{ route('tech-reports.show', $r) }}"
                   class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-indigo-200 transition p-4 flex items-start gap-4 block">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center text-lg flex-shrink-0
                        {{ $r->status === 'solved' ? 'bg-emerald-50 text-emerald-500' : ($r->status === 'rejected' ? 'bg-rose-50 text-rose-500' : ($r->status === 'pending' ? 'bg-amber-50 text-amber-500' : 'bg-indigo-50 text-indigo-500')) }}">
                        <i class="fa-solid {{ $st['icon'] }}"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <p class="text-[10px] font-black text-slate-400">#{{ $r->id }}</p>
                            <p class="text-sm font-bold text-slate-900 leading-tight truncate">{{ $r->title }}</p>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ \Illuminate\Support\Str::limit($r->description, 100) }}</p>
                        <div class="flex items-center gap-2 mt-2 flex-wrap">
                            <span class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full border {{ $st['badge'] }}">
                                <i class="fa-solid {{ $st['icon'] }} text-[8px]"></i> {{ $st['label'] }}
                            </span>
                            <span class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full border {{ \App\Models\TechnicalReport::$priorities[$r->priority]['badge'] }}">
                                {{ \App\Models\TechnicalReport::$priorities[$r->priority]['label'] }}
                            </span>
                            @if($r->screenshot_path)
                            <span class="text-[10px] text-slate-400"><i class="fa-solid fa-image text-[9px]"></i> Screenshot</span>
                            @endif
                        </div>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-[10px] text-slate-400 font-semibold">{{ $r->created_at->setTimezone('Asia/Kolkata')->format('d M, h:i A') }}</p>
                        @if($r->solved_at)
                        <p class="text-[9px] text-emerald-600 font-bold mt-1">Solved in {{ $r->created_at->diffForHumans($r->solved_at, true) }}</p>
                        @endif
                    </div>
                </a>
                @endforeach
            </div>

            <div class="mt-4">{{ $reports->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewScreenshot(input) {
    const file = input.files[0];
    if (!file) return;
    document.getElementById('screenshot-label').textContent = file.name + ' (' + (file.size / 1024).toFixed(0) + ' KB)';
    if (file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById('screenshot-preview');
            img.src = e.target.result;
            img.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
}
</script>
@endpush
