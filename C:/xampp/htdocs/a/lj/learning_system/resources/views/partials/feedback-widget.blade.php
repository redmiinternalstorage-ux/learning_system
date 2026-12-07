{{-- ─────────────────────────────────────────────────────────────
     Feedback Widget — include this on any course-detail/completion page.
     Required variables: $course (Course model), $existing (CourseFeedback|null)
     ───────────────────────────────────────────────────────────── --}}
<div id="feedback-widget"
     class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mt-4">
    <div class="flex items-center gap-3 mb-4">
        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center text-white">
            <i class="fa-solid fa-star text-sm"></i>
        </div>
        <div>
            <h3 class="font-bold text-slate-800 text-sm">Rate This Course</h3>
            <p class="text-xs text-slate-400">Your feedback helps other learners</p>
        </div>
        @if($existing)
        <span class="ml-auto text-xs font-bold text-violet-600 bg-violet-50 border border-violet-200 px-2 py-0.5 rounded-full">
            Edited anytime
        </span>
        @endif
    </div>

    {{-- Success flash --}}
    <div id="feedback-success"
         class="hidden mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-semibold text-center">
        🎉 Thank you for your feedback!
    </div>

    <form id="feedback-form"
          action="{{ route('courses.feedback', $course) }}"
          method="POST">
        @csrf

        {{-- Emoji Selector --}}
        <div class="flex justify-center gap-3 mb-5" id="emoji-row">
            @foreach(\App\Models\CourseFeedback::$emojis as $val => $meta)
            <label class="cursor-pointer select-none">
                <input type="radio" name="emoji_rating" value="{{ $val }}"
                       class="sr-only peer"
                       @if($existing && $existing->emoji_rating == $val) checked @endif>
                <div class="peer-checked:scale-125 peer-checked:ring-2 peer-checked:ring-violet-400 peer-checked:ring-offset-2
                            transition-transform duration-200 rounded-2xl p-2 text-center hover:scale-110
                            peer-checked:{{ $meta['bg'] }} peer-checked:{{ $meta['border'] }} peer-checked:border-2"
                     title="{{ $meta['label'] }}">
                    <span class="text-3xl block leading-none">{{ $meta['emoji'] }}</span>
                    <span class="text-[10px] font-bold text-slate-500 mt-1 block {{ $meta['color'] }}">{{ $meta['label'] }}</span>
                </div>
            </label>
            @endforeach
        </div>

        {{-- Optional Comment --}}
        <textarea name="comment"
                  rows="2"
                  maxlength="1000"
                  placeholder="Add a comment (optional)…"
                  class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-violet-400 resize-none mb-3">{{ $existing->comment ?? '' }}</textarea>

        <button type="submit"
                class="w-full py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 text-white text-sm font-bold shadow-sm transition flex items-center justify-center gap-2">
            <i class="fa-solid fa-paper-plane"></i>
            {{ $existing ? 'Update Feedback' : 'Submit Feedback' }}
        </button>
    </form>
</div>

<script>
(function(){
    const form = document.getElementById('feedback-form');
    if (!form) return;
    form.addEventListener('submit', function(e){
        e.preventDefault();
        const data = new FormData(form);
        fetch(form.action, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
            body: data,
        })
        .then(r => r.json())
        .then(j => {
            if (j.success) {
                document.getElementById('feedback-success').classList.remove('hidden');
                form.querySelectorAll('button[type=submit]').forEach(b => b.textContent = '✓ Feedback Saved');
            }
        })
        .catch(() => {
            form.submit(); // fallback to full POST
        });
    });
})();
</script>
