@extends('admin.layout')
@section('title','Mail Inbox')
@section('page-title','Mail Inbox')

@section('content')
<div class="space-y-5">

    {{-- Header --}}
    <div class="rounded-3xl p-6 text-white relative overflow-hidden" style="background:linear-gradient(135deg,#059669,#0d9488)">
        <div class="absolute right-0 top-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/3 translate-x-1/3 pointer-events-none"></div>
        <div class="relative z-10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <i class="fa-solid fa-inbox text-emerald-200"></i>
                    <span class="text-emerald-200 text-[10px] font-black uppercase tracking-widest">Gmail Inbox</span>
                    @if($unreadCount > 0)
                    <span class="bg-rose-500 text-white text-[9px] font-black px-2 py-0.5 rounded-full">{{ $unreadCount }} unread</span>
                    @endif
                </div>
                <h2 class="text-2xl font-black font-outfit">Received Mails</h2>
                <p class="text-emerald-100 text-sm mt-1">View, read and reply to emails received at noreplychatzone@gmail.com</p>
            </div>
            <a href="{{ route('admin.mail-compose') }}"
               class="flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-white text-emerald-700 font-bold text-sm hover:bg-emerald-50 transition shadow-md flex-shrink-0">
                <i class="fa-solid fa-paper-plane"></i> Compose Mail
            </a>
        </div>
    </div>

    {{-- Filter tabs --}}
    <div class="glass rounded-2xl p-4 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between">
        <div class="flex items-center gap-2 flex-wrap">
            @foreach([
                ['inbox',   'fa-inbox',    'Inbox',   'emerald'],
                ['unread',  'fa-envelope', 'Unread',  'rose'],
                ['sent',    'fa-paper-plane','Sent',  'teal'],
                ['starred', 'fa-star',     'Starred', 'amber'],
                ['all',     'fa-layer-group','All',   'slate'],
            ] as [$key, $icon, $label, $color])
            <a href="{{ route('admin.inbox', ['filter' => $key]) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition
                      {{ $filter === $key
                         ? 'bg-'.$color.'-600 text-white shadow-sm'
                         : 'bg-slate-100 text-slate-600 hover:bg-'.$color.'-50 hover:text-'.$color.'-700' }}">
                <i class="fa-solid {{ $icon }} text-[10px]"></i> {{ $label }}
            </a>
            @endforeach
        </div>
        {{-- Search --}}
        <form method="GET" action="{{ route('admin.inbox') }}" class="flex gap-2">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search mails..."
                       class="inp pl-9 h-9 text-xs w-48 sm:w-64">
            </div>
            <button type="submit" class="btn-primary h-9 px-4 text-xs">
                <i class="fa-solid fa-search"></i>
            </button>
        </form>
    </div>

    @if($error)
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm flex items-start gap-3">
        <i class="fa-solid fa-circle-exclamation text-rose-500 flex-shrink-0 mt-0.5"></i>
        <div>
            <p class="font-bold">Could not load inbox</p>
            <p class="text-xs mt-1">{{ $error }}</p>
            <div class="mt-3 p-3 rounded-xl bg-rose-100 text-xs text-rose-800 space-y-1">
                <p class="font-bold">To fix this:</p>
                <p>1. Open Google Apps Script editor</p>
                <p>2. Run the <strong>testScript</strong> function once (this triggers Gmail permission)</p>
                <p>3. Click "Review Permissions" → Allow Gmail access</p>
                <p>4. Redeploy as Web App (New Version)</p>
            </div>
        </div>
    </div>
    @endif

    {{-- Mail list --}}
    <div class="glass rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-extrabold text-slate-800 text-sm font-outfit">
                    @if($filter === 'inbox') 📥 Inbox
                    @elseif($filter === 'unread') 📬 Unread
                    @elseif($filter === 'sent') 📤 Sent
                    @elseif($filter === 'starred') ⭐ Starred
                    @else 📋 All Mail
                    @endif
                </h3>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">{{ count($mails) }} messages</p>
            </div>
            <button onclick="window.location.reload()"
                    class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-emerald-50 hover:text-emerald-600 flex items-center justify-center text-slate-500 transition text-sm"
                    title="Refresh">
                <i class="fa-solid fa-rotate-right"></i>
            </button>
        </div>

        @forelse($mails as $mail)
        @php
            $isUnread = $mail['is_unread'] ?? false;
            $date     = \Carbon\Carbon::parse($mail['date'] ?? now());
            $from     = $mail['from_name'] ?? $mail['from_email'] ?? 'Unknown';
            $fromEmail= $mail['from_email'] ?? '';
            $subject  = $mail['subject'] ?? '(No Subject)';
            $snippet  = $mail['snippet'] ?? '';
            $isStarred= $mail['is_starred'] ?? false;
            $count    = $mail['message_count'] ?? 1;
        @endphp
        <a href="{{ route('admin.inbox.show', $mail['thread_id']) }}"
           class="flex items-start gap-4 px-5 py-4 border-b border-slate-100 hover:bg-emerald-50/50 transition group
                  {{ $isUnread ? 'bg-emerald-50/30' : '' }}">

            {{-- Avatar --}}
            <div class="w-10 h-10 rounded-xl flex-shrink-0 flex items-center justify-center font-black text-sm text-white shadow-sm
                        {{ $isUnread ? 'bg-gradient-to-br from-emerald-500 to-teal-600' : 'bg-gradient-to-br from-slate-400 to-slate-500' }}">
                {{ strtoupper(substr($from, 0, 1)) }}
            </div>

            {{-- Content --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between gap-2 mb-0.5">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="text-xs font-{{ $isUnread ? 'black' : 'semibold' }} text-slate-{{ $isUnread ? '900' : '600' }} truncate">
                            {{ $from }}
                        </span>
                        @if($count > 1)
                        <span class="text-[9px] bg-slate-200 text-slate-500 px-1.5 py-0.5 rounded-full font-bold">{{ $count }}</span>
                        @endif
                        @if($isUnread)
                        <span class="w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0"></span>
                        @endif
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        @if($isStarred)
                        <i class="fa-solid fa-star text-amber-400 text-xs"></i>
                        @endif
                        <span class="text-[10px] text-slate-400 font-medium whitespace-nowrap">
                            {{ $date->isToday() ? $date->format('h:i A') : ($date->isYesterday() ? 'Yesterday' : $date->format('d M')) }}
                        </span>
                    </div>
                </div>
                <p class="text-xs font-{{ $isUnread ? 'bold' : 'medium' }} text-slate-{{ $isUnread ? '800' : '500' }} truncate">
                    {{ $subject }}
                </p>
                @if($snippet)
                <p class="text-[11px] text-slate-400 truncate mt-0.5">{{ $snippet }}</p>
                @endif
            </div>

            {{-- Arrow --}}
            <i class="fa-solid fa-chevron-right text-slate-300 group-hover:text-emerald-500 transition text-xs flex-shrink-0 mt-1.5"></i>
        </a>
        @empty
        <div class="py-16 text-center">
            <div class="w-16 h-16 rounded-2xl bg-emerald-50 flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-inbox text-2xl text-emerald-400"></i>
            </div>
            <p class="font-bold text-slate-500 text-sm">No mails found</p>
            <p class="text-slate-400 text-xs mt-1">Your inbox is empty or could not be loaded</p>
        </div>
        @endforelse
    </div>

</div>
@endsection
