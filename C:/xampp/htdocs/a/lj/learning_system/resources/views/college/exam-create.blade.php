@extends('college.layout')
@section('title','Create Exam')
@section('page-title','Create New Exam')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center gap-3 mb-2">
        <a href="{{ route('college.exams') }}" class="text-xs font-bold text-slate-500 hover:text-indigo-700 transition flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> All Exams
        </a>
    </div>

    <div class="glass rounded-3xl p-6 border border-indigo-100">
        <h2 class="text-xl font-black text-slate-800 font-outfit mb-1">Create New Exam</h2>
        <p class="text-slate-500 text-xs mb-6">Fill in exam details, set schedule, and add questions. All approved students will be notified by email.</p>

        <form method="POST" action="{{ route('college.exams.store') }}" id="examForm" class="space-y-6">
            @csrf

            {{-- Basic Info --}}
            <div class="glass rounded-2xl p-5 border border-slate-100 space-y-4">
                <h3 class="text-sm font-extrabold text-slate-700 font-outfit flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-indigo-500"></i> Exam Information
                </h3>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Exam Title <span class="text-rose-500">*</span></label>
                        <input type="text" name="title" required class="inp text-sm" placeholder="e.g. Mid-Term Examination 2026" value="{{ old('title') }}">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Subject</label>
                        <input type="text" name="subject" class="inp text-sm" placeholder="e.g. Mathematics, Physics" value="{{ old('subject') }}">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Description</label>
                    <textarea name="description" class="inp text-sm" rows="2" placeholder="Brief instructions or notes for students...">{{ old('description') }}</textarea>
                </div>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Faculty / Shikshak Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="faculty_name" required class="inp text-sm" placeholder="Prof. Ravi Sharma" value="{{ old('faculty_name', $college->contact_person) }}">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Principal Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="principal_name" required class="inp text-sm" placeholder="Dr. Anita Patel" value="{{ old('principal_name') }}">
                    </div>
                </div>
            </div>

            {{-- Schedule --}}
            <div class="glass rounded-2xl p-5 border border-slate-100 space-y-4">
                <h3 class="text-sm font-extrabold text-slate-700 font-outfit flex items-center gap-2">
                    <i class="fa-solid fa-calendar-clock text-amber-500"></i> Exam Schedule
                </h3>
                <div class="grid md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Exam Date <span class="text-rose-500">*</span></label>
                        <input type="date" name="exam_date" required class="inp text-sm" min="{{ date('Y-m-d') }}" value="{{ old('exam_date') }}">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Start Time <span class="text-rose-500">*</span></label>
                        <input type="time" name="start_time" required class="inp text-sm" value="{{ old('start_time', '10:00') }}">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Duration (minutes) <span class="text-rose-500">*</span></label>
                        <select name="duration_minutes" class="inp text-sm">
                            @foreach([15,30,45,60,90,120,150,180,240,300,360] as $d)
                            <option value="{{ $d }}" @selected(old('duration_minutes',60)==$d)>{{ $d }} min @if($d>=60)({{ intdiv($d,60) }}h{{ $d%60>0?(' '.($d%60).'m'):'' }})@endif</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="p-3 rounded-xl bg-amber-50 border border-amber-100 text-xs text-amber-800 font-semibold">
                    <i class="fa-solid fa-clock-rotate-left text-amber-500"></i>
                    The exam will <strong>automatically become live</strong> when the scheduled start time is reached and close after the duration ends.
                </div>
            </div>

            {{-- Questions --}}
            <div class="glass rounded-2xl p-5 border border-slate-100 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-extrabold text-slate-700 font-outfit flex items-center gap-2">
                        <i class="fa-solid fa-list-ol text-emerald-500"></i> Questions
                        <span id="totalMarksDisplay" class="text-xs font-bold text-slate-400 font-normal">(0 marks total)</span>
                    </h3>
                    <div class="flex gap-2">
                        <button type="button" onclick="addQuestion('mcq')" class="px-3 py-1.5 rounded-xl bg-indigo-100 hover:bg-indigo-200 text-indigo-700 text-xs font-bold transition">
                            <i class="fa-solid fa-list-check text-[10px]"></i> + MCQ
                        </button>
                        <button type="button" onclick="addQuestion('blank')" class="px-3 py-1.5 rounded-xl bg-teal-100 hover:bg-teal-200 text-teal-700 text-xs font-bold transition">
                            <i class="fa-solid fa-underline text-[10px]"></i> + Fill Blank
                        </button>
                        <button type="button" onclick="addQuestion('descriptive')" class="px-3 py-1.5 rounded-xl bg-orange-100 hover:bg-orange-200 text-orange-700 text-xs font-bold transition">
                            <i class="fa-solid fa-paragraph text-[10px]"></i> + Descriptive
                        </button>
                    </div>
                </div>

                <div id="questionsContainer" class="space-y-4">
                    <div id="noQuestions" class="text-center py-8 text-slate-400">
                        <i class="fa-solid fa-clipboard-question text-4xl mb-3 block text-slate-200"></i>
                        <p class="text-sm font-semibold">No questions added yet</p>
                        <p class="text-xs mt-1">Use the buttons above to add MCQ, Fill-in-the-blank, or Descriptive questions</p>
                    </div>
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex items-center justify-between gap-4">
                <div id="finalMarks" class="text-sm font-bold text-slate-600">
                    Total: <span id="finalMarksVal" class="text-indigo-700 font-black text-lg">0</span> marks
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('college.exams') }}" class="btn-secondary text-sm">Cancel</a>
                    <button type="submit" class="btn-primary text-sm px-8">
                        <i class="fa-solid fa-paper-plane"></i> Create Exam & Notify Students
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let qIdx = 0;

function addQuestion(type) {
    document.getElementById('noQuestions')?.classList.add('hidden');
    const container = document.getElementById('questionsContainer');
    const i = qIdx++;
    const labels = { mcq: 'MCQ', blank: 'Fill in the Blank', descriptive: 'Descriptive' };
    const colors = { mcq: 'indigo', blank: 'teal', descriptive: 'orange' };
    const c = colors[type];

    let extra = '';
    if (type === 'mcq') {
        extra = `
        <div class="grid grid-cols-2 gap-2 mt-3">
            <div>
                <label class="text-[10px] font-bold text-slate-500 uppercase">Option A *</label>
                <input type="text" name="questions[${i}][option_a]" required class="inp text-xs mt-0.5" placeholder="Option A">
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-500 uppercase">Option B *</label>
                <input type="text" name="questions[${i}][option_b]" required class="inp text-xs mt-0.5" placeholder="Option B">
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-500 uppercase">Option C</label>
                <input type="text" name="questions[${i}][option_c]" class="inp text-xs mt-0.5" placeholder="Option C">
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-500 uppercase">Option D</label>
                <input type="text" name="questions[${i}][option_d]" class="inp text-xs mt-0.5" placeholder="Option D">
            </div>
        </div>
        <div class="mt-2">
            <label class="text-[10px] font-bold text-slate-500 uppercase">Correct Answer *</label>
            <select name="questions[${i}][correct_option]" required class="inp text-xs mt-0.5">
                <option value="">Select correct answer</option>
                <option value="a">A</option><option value="b">B</option>
                <option value="c">C</option><option value="d">D</option>
            </select>
        </div>`;
    } else if (type === 'blank') {
        extra = `
        <div class="mt-2">
            <label class="text-[10px] font-bold text-slate-500 uppercase">Correct Answer *</label>
            <input type="text" name="questions[${i}][correct_text]" required class="inp text-xs mt-0.5" placeholder="Expected exact answer">
        </div>`;
    } else {
        extra = `
        <div class="mt-2">
            <label class="text-[10px] font-bold text-slate-500 uppercase">Model Answer (optional)</label>
            <textarea name="questions[${i}][model_answer]" class="inp text-xs mt-0.5" rows="2" placeholder="Reference answer for grading..."></textarea>
        </div>`;
    }

    const html = `
    <div class="q-card rounded-2xl border p-4 bg-${c}-50 border-${c}-200 relative" id="q_${i}">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-black px-2.5 py-1 rounded-full bg-${c}-100 text-${c}-700 uppercase tracking-wide">
                Q${i+1} — ${labels[type]}
            </span>
            <div class="flex items-center gap-2">
                <label class="text-[10px] font-bold text-slate-500">Marks:</label>
                <input type="number" name="questions[${i}][marks]" required min="1" max="100" value="1"
                       onchange="updateTotalMarks()" class="w-16 px-2 py-1 rounded-lg border border-slate-200 text-xs font-bold text-center">
                <button type="button" onclick="removeQuestion(${i})" class="w-7 h-7 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-600 flex items-center justify-center transition">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>
        </div>
        <input type="hidden" name="questions[${i}][type]" value="${type}">
        <div>
            <label class="text-[10px] font-bold text-slate-500 uppercase">Question *</label>
            <textarea name="questions[${i}][question]" required class="inp text-sm mt-0.5" rows="2" placeholder="Type your question here..."></textarea>
        </div>
        ${extra}
    </div>`;

    container.insertAdjacentHTML('beforeend', html);
    updateTotalMarks();
}

function removeQuestion(i) {
    document.getElementById('q_' + i)?.remove();
    updateTotalMarks();
    if (!document.querySelectorAll('.q-card').length) {
        document.getElementById('noQuestions')?.classList.remove('hidden');
    }
}

function updateTotalMarks() {
    let total = 0;
    document.querySelectorAll('[name$="[marks]"]').forEach(el => { total += parseInt(el.value) || 0; });
    document.getElementById('totalMarksDisplay').textContent = `(${total} marks total)`;
    document.getElementById('finalMarksVal').textContent = total;
}
</script>
@endpush
