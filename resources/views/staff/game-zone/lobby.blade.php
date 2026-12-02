@extends('layouts.app')
@section('title','Game Zone 🎮')

@section('content')
<div class="max-w-5xl mx-auto space-y-6 py-2">

    {{-- Header --}}
    <div class="rounded-3xl p-6 text-white relative overflow-hidden" style="background:linear-gradient(135deg,#7c3aed,#4f46e5)">
        <div class="absolute -right-10 -top-10 w-44 h-44 rounded-full bg-white/10 blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex items-center justify-between flex-wrap gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="inline-block w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                    <p class="text-violet-200 text-[10px] font-black uppercase tracking-widest">Staff Game Zone</p>
                </div>
                <h1 class="text-2xl font-black font-outfit">🎮 Break Room Games</h1>
                <p class="text-violet-200 text-sm mt-1">Challenge a colleague when you're free — real-time 2-player games!</p>
            </div>
            <div class="flex gap-3 flex-wrap">
                @foreach([['🕹️','Tic-Tac-Toe','tictactoe'],['📝','SOS (Chowkadi)','sos'],['🔴','Connect 4','connect4']] as [$em,$label,$key])
                <div class="px-4 py-2 rounded-2xl bg-white/10 border border-white/20 text-center min-w-[90px]">
                    <span class="text-xl block">{{ $em }}</span>
                    <span class="text-[10px] font-bold text-violet-200">{{ $label }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Flash --}}
    @if(session('error'))
    <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
        <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
    </div>
    @endif

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Staff List + Invite --}}
        <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-black text-slate-900 font-outfit text-sm flex items-center gap-2">
                    <i class="fa-solid fa-users text-violet-500"></i> Staff Members
                    <span class="text-[10px] font-bold text-slate-400 normal-case">({{ $allStaff->count() }} available)</span>
                </h2>
                <div class="flex items-center gap-2">
                    <span class="text-[10px] font-bold text-slate-400">Select game type:</span>
                    <select id="game-type-select" class="text-xs border border-slate-200 rounded-xl px-3 py-1.5 font-bold text-slate-700 bg-white focus:outline-none focus:border-violet-400">
                        <option value="tictactoe">🕹️ Tic-Tac-Toe</option>
                        <option value="sos">📝 SOS Chowkadi</option>
                        <option value="connect4">🔴 Connect 4</option>
                    </select>
                </div>
            </div>

            @forelse($allStaff as $s)
            <div class="flex items-center gap-4 px-5 py-3.5 border-b border-slate-50 last:border-0 hover:bg-violet-50/50 transition group">
                <div class="w-10 h-10 rounded-2xl flex items-center justify-center text-white font-black text-sm flex-shrink-0 shadow-sm"
                     style="background:linear-gradient(135deg,#7c3aed,#4f46e5)">
                    {{ strtoupper(substr($s->name,0,1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-bold text-slate-900 text-sm truncate">{{ $s->name }}</p>
                    <p class="text-[10px] text-slate-400 font-semibold">{{ $s->position ?? 'Staff Member' }}</p>
                </div>
                <button onclick="sendInvite({{ $s->id }}, '{{ addslashes($s->name) }}')"
                        class="invite-btn px-4 py-2 rounded-xl text-xs font-black text-white transition opacity-0 group-hover:opacity-100 shadow-md hover:scale-105 active:scale-95"
                        style="background:linear-gradient(135deg,#7c3aed,#4f46e5)" data-id="{{ $s->id }}">
                    <i class="fa-solid fa-gamepad mr-1"></i> Challenge
                </button>
            </div>
            @empty
            <div class="px-5 py-10 text-center text-slate-400 text-sm">
                <i class="fa-solid fa-users-slash text-3xl mb-3 block text-slate-200"></i>
                No other staff members found.
            </div>
            @endforelse
        </div>

        {{-- Right column --}}
        <div class="space-y-5">

            {{-- Active games --}}
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100">
                    <h3 class="font-black text-slate-900 font-outfit text-sm flex items-center gap-2">
                        <i class="fa-solid fa-dice text-emerald-500"></i> My Active Games
                    </h3>
                </div>
                <div id="active-games-list">
                    @forelse($myGames as $g)
                    @php
                        $isP1 = $g->player1_id == auth()->id();
                        $otherId = $isP1 ? $g->player2_id : $g->player1_id;
                        $other = $allStaff->firstWhere('id', $otherId);
                        $icons = ['tictactoe'=>'🕹️','sos'=>'📝','connect4'=>'🔴'];
                    @endphp
                    <div class="flex items-center gap-3 px-4 py-3 border-b border-slate-50 last:border-0">
                        <span class="text-xl">{{ $icons[$g->game_type] ?? '🎮' }}</span>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-slate-900 truncate">vs {{ $other?->name ?? 'Staff' }}</p>
                            <p class="text-[10px] text-slate-400">{{ $g->status === 'pending' ? '⏳ Waiting...' : '▶ In Progress' }}</p>
                        </div>
                        @if($g->status === 'active')
                        <a href="{{ url('/staff-portal/gamezone/play/' . $g->id) }}"
                           class="px-3 py-1.5 rounded-xl text-[10px] font-black text-white"
                           style="background:linear-gradient(135deg,#059669,#0d9488)">
                            Play →
                        </a>
                        @elseif($g->status === 'pending' && $g->player2_id == auth()->id())
                        <div class="flex gap-1">
                            <button onclick="acceptGame({{ $g->id }})"
                                    class="px-2.5 py-1.5 rounded-xl text-[10px] font-black text-white bg-emerald-500 hover:bg-emerald-600 transition">✓</button>
                            <button onclick="declineGame({{ $g->id }})"
                                    class="px-2.5 py-1.5 rounded-xl text-[10px] font-black text-white bg-rose-500 hover:bg-rose-600 transition">✗</button>
                        </div>
                        @else
                        <span class="text-[9px] font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded-lg">Waiting</span>
                        @endif
                    </div>
                    @empty
                    <div class="px-4 py-6 text-center text-slate-400 text-xs">
                        <i class="fa-regular fa-face-smile-wink text-2xl mb-2 block text-slate-200"></i>
                        No active games.<br>Challenge someone!
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Leaderboard --}}
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100">
                    <h3 class="font-black text-slate-900 font-outfit text-sm flex items-center gap-2">
                        <i class="fa-solid fa-trophy text-amber-500"></i> Leaderboard
                    </h3>
                </div>
                <div id="leaderboard-list" class="p-4 text-xs text-slate-400 text-center">
                    <i class="fa-solid fa-spinner fa-spin mr-1"></i> Loading...
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Invite Toast Notification --}}
<div id="invite-toast" class="fixed bottom-6 right-6 z-50 hidden">
    <div class="bg-white rounded-2xl shadow-2xl border border-violet-200 p-4 max-w-xs">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white text-lg flex-shrink-0"
                 style="background:linear-gradient(135deg,#7c3aed,#4f46e5)">🎮</div>
            <div class="flex-1 min-w-0">
                <p class="font-black text-slate-900 text-sm" id="toast-title">Game Invite!</p>
                <p class="text-slate-500 text-xs mt-0.5" id="toast-msg">From someone</p>
                <div class="flex gap-2 mt-3">
                    <button id="toast-accept" onclick="acceptInviteToast()"
                            class="px-4 py-1.5 rounded-xl text-xs font-black text-white bg-emerald-500 hover:bg-emerald-600 transition">
                        ✓ Accept
                    </button>
                    <button id="toast-decline" onclick="declineInviteToast()"
                            class="px-4 py-1.5 rounded-xl text-xs font-black text-white bg-rose-500 hover:bg-rose-600 transition">
                        ✗ Decline
                    </button>
                </div>
            </div>
            <button onclick="document.getElementById('invite-toast').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 ml-1 text-xs">✕</button>
        </div>
    </div>
</div>

<script>
const CSRF = document.querySelector('meta[name=csrf-token]').content;
let pendingInviteId = null;

// ── Send invite ────────────────────────────────────────────────
function sendInvite(toId, toName) {
    const type = document.getElementById('game-type-select').value;
    const btn  = document.querySelector(`[data-id="${toId}"]`);
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Sent...'; }

    fetch('/staff-portal/gamezone/invite', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ player2_id: toId, game_type: type })
    })
    .then(r => r.json())
    .then(data => {
        if (data.game_id) {
            showMsg('✅ Invite sent to ' + toName + '! Waiting for response...');
            setTimeout(() => pollAcceptance(data.game_id), 2000);
        }
        if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fa-solid fa-gamepad mr-1"></i> Challenge'; }
    })
    .catch(() => {
        if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fa-solid fa-gamepad mr-1"></i> Challenge'; }
    });
}

// ── Poll for acceptance ────────────────────────────────────────
function pollAcceptance(gameId, attempts = 0) {
    if (attempts > 60) return; // give up after ~2 min
    fetch('/staff-portal/gamezone/poll/' + gameId)
    .then(r => r.json())
    .then(data => {
        if (data.status === 'active') {
            window.location.href = '/staff-portal/gamezone/play/' + gameId;
        } else if (data.status === 'declined') {
            showMsg('❌ Invite was declined.');
        } else {
            setTimeout(() => pollAcceptance(gameId, attempts + 1), 2000);
        }
    });
}

// ── Accept / Decline game ──────────────────────────────────────
function acceptGame(gameId) {
    fetch('/staff-portal/gamezone/accept/' + gameId, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.status === 'active') window.location.href = '/staff-portal/gamezone/play/' + gameId;
    });
}
function declineGame(gameId) {
    fetch('/staff-portal/gamezone/decline/' + gameId, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
    }).then(() => location.reload());
}

// ── Toast invite handling ──────────────────────────────────────
function acceptInviteToast() {
    if (pendingInviteId) acceptGame(pendingInviteId);
    document.getElementById('invite-toast').classList.add('hidden');
}
function declineInviteToast() {
    if (pendingInviteId) declineGame(pendingInviteId);
    document.getElementById('invite-toast').classList.add('hidden');
}

// ── Poll for incoming invites ──────────────────────────────────
function pollInvites() {
    fetch('/staff-portal/gamezone/poll-invites')
    .then(r => r.json())
    .then(data => {
        if (data.invites && data.invites.length > 0) {
            const inv = data.invites[0];
            const gameNames = { tictactoe: 'Tic-Tac-Toe', sos: 'SOS Chowkadi', connect4: 'Connect 4' };
            pendingInviteId = inv.game_id;
            document.getElementById('toast-title').textContent = '🎮 Game Challenge!';
            document.getElementById('toast-msg').textContent   = inv.from_name + ' wants to play ' + (gameNames[inv.game_type] ?? inv.game_type);
            document.getElementById('invite-toast').classList.remove('hidden');
        }
    })
    .catch(() => {});
}

// ── Load leaderboard ───────────────────────────────────────────
function loadLeaderboard() {
    fetch('/staff-portal/gamezone/leaderboard')
    .then(r => r.json())
    .then(data => {
        const el = document.getElementById('leaderboard-list');
        if (!data.length) { el.innerHTML = '<p class="py-4">No wins recorded yet!</p>'; return; }
        let html = '<div class="space-y-2">';
        data.forEach((row, i) => {
            const medals = ['🥇','🥈','🥉'];
            html += `<div class="flex items-center gap-2.5 p-2 rounded-xl ${i === 0 ? 'bg-amber-50 border border-amber-100' : 'hover:bg-slate-50'}">
                <span class="text-base w-5 text-center flex-shrink-0">${medals[i] ?? (i+1)+'.'}</span>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-slate-900 truncate">${row.name}</p>
                    <p class="text-[9px] text-slate-400">${row.position ?? 'Staff'}</p>
                </div>
                <span class="text-xs font-black text-violet-700 bg-violet-50 px-2 py-0.5 rounded-lg">${row.wins}W</span>
            </div>`;
        });
        html += '</div>';
        el.innerHTML = html;
    })
    .catch(() => {});
}

function showMsg(msg) {
    const div = document.createElement('div');
    div.className = 'fixed top-4 right-4 z-50 px-5 py-3 rounded-2xl bg-white border border-violet-200 shadow-xl text-sm font-bold text-slate-800 max-w-xs';
    div.textContent = msg;
    document.body.appendChild(div);
    setTimeout(() => div.remove(), 4000);
}

// Start polling
setInterval(pollInvites, 3000);
loadLeaderboard();
</script>
@endsection
