@extends('admin.layout')
@section('title','View Mail')
@section('page-title','Mail Detail')

@section('content')
<div class="max-w-3xl space-y-5">

    <a href="{{ route('admin.inbox') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-slate-700 text-xs font-bold transition">
        <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Inbox
    </a>

    @if(!$mail)
    <div class="glass rounded-2xl p-10 text-center">
        <i class="fa-solid fa-envelope-open text-4xl text-slate-200 mb-4 block"></i>
        <p class="font-bold text-slate-500">Mail not found</p>
        <p class="text-slate-400 text-xs mt-1">This message may have been deleted or the thread ID is invalid.</p>
    </div>
    @else
    @php
        $date     = \Carbon\Carbon::parse($mail['date'] ?? now());
        $from     = $mail['from_name'] ?? $mail['from_email'] ?? 'Unknown';
        $fromEmail= $mail['from_email'] ?? '';
        $subject  = $mail['subject'] ?? '(No Subject)';
        $bodyHtml = $mail['body_html'] ?? nl2br(e($mail['body_plain'] ?? ''));
        $count    = $mail['message_count'] ?? 1;
    @endphp

    {{-- Flash --}}
    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm flex items-center gap-2">
        <i class="fa-solid fa-circle-check text-emerald-500 flex-shrink-0"></i> {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm flex items-center gap-2">
        <i class="fa-solid fa-circle-exclamation text-rose-500 flex-shrink-0"></i> {{ session('error') }}
    </div>
    @endif

    {{-- Mail Header Card --}}
    <div class="glass rounded-2xl p-5">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center font-black text-lg flex-shrink-0 shadow-md">
                {{ strtoupper(substr($from, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <h2 class="font-black text-slate-900 text-base leading-tight">{{ $subject }}</h2>
                <div class="flex items-center gap-3 mt-2 flex-wrap">
                    <span class="flex items-center gap-1.5 text-xs text-slate-600">
                        <i class="fa-solid fa-user text-slate-400 text-[10px]"></i>
                        <span class="font-bold">{{ $from }}</span>
                        @if($fromEmail && $fromEmail !== $from)
                        <span class="text-slate-400">&lt;{{ $fromEmail }}&gt;</span>
                        @endif
                    </span>
                    <span class="flex items-center gap-1.5 text-xs text-slate-400">
                        <i class="fa-solid fa-clock text-[10px]"></i>
                        {{ $date->format('d M Y, h:i A') }}
                        <span class="text-slate-300">·</span>
                        {{ $date->diffForHumans() }}
                    </span>
                    @if($count > 1)
                    <span class="text-[10px] bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full font-bold">
                        {{ $count }} messages in thread
                    </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Mail Body --}}
    <div class="glass rounded-2xl overflow-hidden">
        <div class="px-5 py-3 bg-slate-50 border-b border-slate-100 flex items-center gap-2">
            <i class="fa-solid fa-envelope-open text-emerald-500 text-xs"></i>
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-500">Message Body</span>
        </div>
        <div class="p-6">
            <div class="prose prose-sm max-w-none text-slate-700 text-sm leading-relaxed
                        [&_a]:text-emerald-600 [&_a:hover]:text-emerald-800
                        [&_p]:mb-3 [&_br]:block"
                 style="word-break:break-word;overflow-x:auto;">
                {!! $bodyHtml !!}
            </div>
        </div>
    </div>

    {{-- Reply Box --}}
    <div class="glass rounded-2xl overflow-hidden" id="reply-section">
        <div class="px-5 py-3 bg-gradient-to-r from-emerald-50 to-teal-50 border-b border-emerald-100 flex items-center gap-2">
            <i class="fa-solid fa-reply text-emerald-600 text-xs"></i>
            <span class="text-[10px] font-black uppercase tracking-widest text-emerald-700">Reply</span>
            <span class="ml-auto text-[10px] text-slate-400">Replying to: <span class="font-bold text-slate-600">{{ $fromEmail ?: $from }}</span></span>
        </div>
        <div class="p-5">
            <form method="POST" action="{{ route('admin.inbox.reply', $threadId) }}" id="reply-form">
                @csrf
                <div class="mb-4">
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-xs font-bold text-slate-600">Your Reply</label>
                        <div class="flex gap-2">
                            <button type="button" onclick="insertTemplate('greeting')"
                                    class="text-[10px] px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-bold hover:bg-emerald-100 transition">
                                + Greeting
                            </button>
                            <button type="button" onclick="insertTemplate('closing')"
                                    class="text-[10px] px-2.5 py-1 rounded-lg bg-teal-50 text-teal-700 font-bold hover:bg-teal-100 transition">
                                + Closing
                            </button>
                        </div>
                    </div>
                    <textarea name="body" id="reply-body" rows="6" required
                              placeholder="Type your reply here..."
                              class="inp text-sm resize-none w-full"
                              style="border-radius:.875rem;padding:.875rem;"></textarea>
                    @error('body')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Preview --}}
                <div id="reply-preview" class="hidden mb-4 p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-600 leading-relaxed max-h-40 overflow-y-auto"></div>

                <div class="flex items-center gap-3 flex-wrap">
                    <button type="submit" id="send-btn"
                            class="flex items-center gap-2 px-6 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold text-sm transition shadow-md shadow-emerald-500/20">
                        <i class="fa-solid fa-paper-plane"></i> Send Reply
                    </button>
                    <button type="button" onclick="togglePreview()"
                            class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs transition">
                        <i class="fa-solid fa-eye"></i> Preview
                    </button>
                    <button type="button" onclick="clearReply()"
                            class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 font-bold text-xs transition">
                        <i class="fa-solid fa-trash-can"></i> Clear
                    </button>
                </div>
            </form>
        </div>
    </div>

    @endif
</div>

@push('scripts')
<script>
// Template inserts
function insertTemplate(type) {
    const ta = document.getElementById('reply-body');
    if (!ta) return;
    const templates = {
        greeting: "Dear [Name],\n\nThank you for reaching out to Learning Curve.\n\n",
        closing:  "\n\nBest regards,\nLearning Curve Team\nnoreplychatzone@gmail.com"
    };
    const t = templates[type] || '';
    const pos = ta.selectionStart;
    ta.value = ta.value.substring(0, pos) + t + ta.value.substring(pos);
    ta.selectionStart = ta.selectionEnd = pos + t.length;
    ta.focus();
}

// Preview toggle
function togglePreview() {
    const ta  = document.getElementById('reply-body');
    const pre = document.getElementById('reply-preview');
    if (pre.classList.contains('hidden')) {
        pre.innerHTML = ta.value.replace(/\n/g, '<br>');
        pre.classList.remove('hidden');
    } else {
        pre.classList.add('hidden');
    }
}

// Clear
function clearReply() {
    const ta = document.getElementById('reply-body');
    if (ta) { ta.value = ''; ta.focus(); }
    document.getElementById('reply-preview').classList.add('hidden');
}

// Loading state on submit
document.getElementById('reply-form')?.addEventListener('submit', function() {
    const btn = document.getElementById('send-btn');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending...';
    }
});
</script>
@endpush
@endsection
