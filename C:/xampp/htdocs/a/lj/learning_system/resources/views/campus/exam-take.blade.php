@extends('campus.layout')
@section('title','Taking: ' . $exam->title)
@section('page-title','Exam In Progress')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">

    {{-- Top bar --}}
    <div class="glass-card p-4 flex items-center justify-between flex-wrap gap-3 sticky top-20 z-20">
        <div>
            <h2 class="font-extrabold text-slate-900 dark:text-white text-base font-outfit">{{ $exam->title }}</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $exam->questions->count() }} questions • {{ $exam->total_marks }} marks</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="text-center">
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Time Left</p>
                <p class="font-black text-lg font-outfit" id="timerDisplay">--:--</p>
            </div>
            <form method="POST" action="{{ route('campus.exams.submit', $exam) }}" id="submitForm" onsubmit="return confirm('Submit exam? You cannot change answers after submission.')">
                @csrf
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-extrabold text-sm shadow-lg transition">
                    <i class="fa-solid fa-paper-plane"></i> Submit
                </button>
            </form>
        </div>
    </div>

    {{-- Questions --}}
    @foreach($exam->questions as $i => $q)
    @php
        $ans = $answered[$q->id] ?? null;
        $typeColors = ['mcq'=>'indigo','blank'=>'teal','descriptive'=>'orange'];
        $c = $typeColors[$q->type] ?? 'slate';
    @endphp
    <div class="glass-card p-5 rounded-2xl" id="qblock_{{ $q->id }}">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2">
                <span class="text-[10px] font-black px-2.5 py-1 rounded-full bg-{{ $c }}-100 text-{{ $c }}-700 uppercase tracking-wide">
                    Q{{ $i+1 }} &mdash; {{ strtoupper($q->type) }}
                </span>
            </div>
            <span class="text-xs font-black text-slate-600 dark:text-slate-300">{{ $q->marks }} mark{{ $q->marks > 1 ? 's' : '' }}</span>
        </div>

        <p class="text-sm font-semibold text-slate-800 dark:text-white mb-4">{{ $q->question }}</p>

        @if($q->isMcq())
        <div class="grid grid-cols-1 gap-2">
            @foreach(['a','b','c','d'] as $opt)
            @if($q->{'option_'.$opt})
            <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer hover:bg-indigo-50 transition group
                @if($ans && $ans->selected_option === $opt) bg-indigo-50 border-indigo-400 @else border-slate-200 @endif">
                <input type="radio" name="ans_{{ $q->id }}" value="{{ $opt }}"
                    data-qid="{{ $q->id }}" @checked($ans && $ans->selected_option === $opt)
                    onchange="saveAnswer({{ $q->id }}, '{{ $opt }}', null)"
                    class="w-4 h-4 text-indigo-600">
                <span class="w-7 h-7 rounded-full border-2 flex items-center justify-center text-xs font-black flex-shrink-0
                    @if($ans && $ans->selected_option === $opt) bg-indigo-600 border-indigo-600 text-white @else border-slate-300 text-slate-500 @endif">
                    {{ strtoupper($opt) }}
                </span>
                <span class="text-sm text-slate-700 dark:text-slate-200">{{ $q->{'option_'.$opt} }}</span>
            </label>
            @endif
            @endforeach
        </div>

        @elseif($q->isBlank())
        <input type="text" id="blank_{{ $q->id }}"
               value="{{ $ans->answer_text ?? '' }}"
               placeholder="Type your answer here..."
               onblur="saveAnswer({{ $q->id }}, null, this.value)"
               class="inp text-sm border-teal-200 focus:border-teal-500">

        @elseif($q->isDescriptive())
        <textarea id="desc_{{ $q->id }}" rows="4"
                  placeholder="Write your detailed answer..."
                  onblur="saveAnswer({{ $q->id }}, null, this.value)"
                  class="inp text-sm border-orange-200 focus:border-orange-500">{{ $ans->answer_text ?? '' }}</textarea>
        @endif
    </div>
    @endforeach

    {{-- Submit bottom --}}
    <div class="glass-card p-4 flex justify-end">
        <form method="POST" action="{{ route('campus.exams.submit', $exam) }}" onsubmit="return confirm('Submit exam?')">
            @csrf
            <button type="submit" class="px-8 py-3 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-extrabold text-sm shadow-lg transition">
                <i class="fa-solid fa-paper-plane"></i> Submit Exam
            </button>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
// Auto-save answer via AJAX
const SAVE_URL = "{{ route('campus.exams.answer', $exam) }}";
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

function saveAnswer(qid, selectedOption, answerText) {
    const body = { question_id: qid, _token: CSRF };
    if (selectedOption !== null) body.selected_option = selectedOption;
    if (answerText !== null) body.answer_text = answerText;

    fetch(SAVE_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify(body)
    }).then(r => r.json()).then(d => {
        if (d.ok) {
            const block = document.getElementById('qblock_' + qid);
            if (block) {
                block.style.borderLeft = '3px solid #059669';
                setTimeout(() => block.style.borderLeft = '', 1200);
            }
        }
    }).catch(() => {});
}

// Countdown timer
let secondsLeft = {{ (int)$secondsLeft }};

function tick() {
    if (secondsLeft <= 0) {
        document.getElementById('timerDisplay').textContent = '00:00';
        document.getElementById('timerDisplay').style.color = '#e11d48';
        document.getElementById('submitForm').submit();
        return;
    }
    const m = Math.floor(secondsLeft / 60).toString().padStart(2, '0');
    const s = (secondsLeft % 60).toString().padStart(2, '0');
    document.getElementById('timerDisplay').textContent = m + ':' + s;
    if (secondsLeft <= 300) document.getElementById('timerDisplay').style.color = '#e11d48';
    secondsLeft--;
    setTimeout(tick, 1000);
}
tick();
</script>
@endpush
