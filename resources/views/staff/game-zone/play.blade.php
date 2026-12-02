@extends('layouts.app')
@section('title','Game: {{ ucfirst($game->game_type) }}')

@section('content')
<div class="max-w-2xl mx-auto space-y-5 py-2">

    {{-- Back --}}
    <a href="{{ url('/staff-portal/gamezone') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-violet-600 text-xs font-bold transition">
        <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Lobby
    </a>

    @php
        $icons     = ['tictactoe'=>'🕹️','sos'=>'📝','connect4'=>'🔴'];
        $gameLabel = ['tictactoe'=>'Tic-Tac-Toe','sos'=>'SOS Chowkadi','connect4'=>'Connect 4'];
        $myMark    = $myRole === 'player1' ? ($game->game_type === 'connect4' ? 'R' : 'X') : ($game->game_type === 'connect4' ? 'Y' : 'O');
        $oppMark   = $myRole === 'player1' ? ($game->game_type === 'connect4' ? 'Y' : 'O') : ($game->game_type === 'connect4' ? 'R' : 'X');
        $board     = json_decode($game->board_state, true);
    @endphp

    {{-- Game header --}}
    <div class="rounded-2xl p-5 text-white relative overflow-hidden" style="background:linear-gradient(135deg,#7c3aed,#4f46e5)">
        <div class="relative z-10 flex items-center justify-between gap-4 flex-wrap">
            <div>
                <p class="text-violet-200 text-xs font-bold mb-0.5">{{ $icons[$game->game_type] ?? '🎮' }} {{ $gameLabel[$game->game_type] ?? ucfirst($game->game_type) }}</p>
                <div class="flex items-center gap-3">
                    <div class="text-center">
                        <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center font-black text-lg">
                            {{ strtoupper(substr($player1->name, 0, 1)) }}
                        </div>
                        <p class="text-xs font-bold mt-1 {{ $myRole === 'player1' ? 'text-yellow-300' : 'text-white' }}">
                            {{ $player1->id == auth()->id() ? 'You' : $player1->name }}
                            @if($game->game_type !== 'sos')<br><span class="text-[10px]">{{ $myRole === 'player1' ? ($game->game_type === 'connect4' ? '🔴' : '✕') : ($game->game_type === 'connect4' ? '🔴' : '✕') }}</span>@endif
                        </p>
                    </div>
                    <span class="text-white/60 text-lg font-black">vs</span>
                    <div class="text-center">
                        <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center font-black text-lg">
                            {{ strtoupper(substr($player2->name, 0, 1)) }}
                        </div>
                        <p class="text-xs font-bold mt-1 {{ $myRole === 'player2' ? 'text-yellow-300' : 'text-white' }}">
                            {{ $player2->id == auth()->id() ? 'You' : $player2->name }}
                            @if($game->game_type !== 'sos')<br><span class="text-[10px]">{{ $myRole === 'player2' ? ($game->game_type === 'connect4' ? '🟡' : '〇') : ($game->game_type === 'connect4' ? '🟡' : '〇') }}</span>@endif
                        </p>
                    </div>
                </div>
            </div>
            <div class="text-right">
                <div id="status-badge" class="px-4 py-2 rounded-xl bg-white/20 border border-white/30 text-sm font-black">
                    @if($game->status === 'pending') ⏳ Waiting for opponent
                    @elseif($game->status === 'finished') 🏁 Game Over
                    @else ▶ Your turn!
                    @endif
                </div>
                @if($game->game_type === 'sos')
                <div class="mt-2 text-xs font-bold text-violet-200">
                    Score — You: <span id="my-score">0</span> | Opp: <span id="opp-score">0</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- SOS Letter Picker (only for SOS) --}}
    @if($game->game_type === 'sos')
    <div class="bg-white rounded-2xl border border-slate-200 p-4 flex items-center justify-center gap-6">
        <p class="text-sm font-bold text-slate-600">Choose letter:</p>
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="radio" name="sos_letter" value="S" checked class="accent-violet-600">
            <span class="text-2xl font-black text-violet-700">S</span>
        </label>
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="radio" name="sos_letter" value="O" class="accent-teal-600">
            <span class="text-2xl font-black text-teal-700">O</span>
        </label>
    </div>
    @endif

    {{-- Game Board --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
        @if($game->game_type === 'connect4')
        {{-- Connect 4: 7 column buttons + 6×7 grid --}}
        <div id="c4-board" class="select-none">
            {{-- Drop buttons --}}
            <div class="grid grid-cols-7 gap-1 mb-1" id="c4-drop">
                @for($c = 0; $c < 7; $c++)
                <button onclick="makeMove({col:{{$c}}})"
                        class="h-7 rounded-t-xl text-xs font-black text-violet-600 hover:bg-violet-50 transition flex items-center justify-center drop-btn" data-col="{{ $c }}">
                    ▼
                </button>
                @endfor
            </div>
            {{-- Grid --}}
            <div class="grid grid-cols-7 gap-1" id="c4-grid">
                @for($r = 0; $r < 6; $r++)
                    @for($c = 0; $c < 7; $c++)
                    @php $idx = $r * 7 + $c; $cell = $board['cells'][$idx] ?? null; @endphp
                    <div data-idx="{{ $idx }}"
                         class="aspect-square rounded-full border-2 border-slate-200 flex items-center justify-center transition cell-c4
                         {{ $cell === 'R' ? 'bg-red-500 border-red-400' : ($cell === 'Y' ? 'bg-yellow-400 border-yellow-300' : 'bg-slate-100') }}" >
                    </div>
                    @endfor
                @endfor
            </div>
        </div>

        @elseif($game->game_type === 'sos')
        {{-- SOS: 6×6 grid --}}
        <div class="grid grid-cols-6 gap-1.5 select-none" id="sos-grid">
            @for($i = 0; $i < 36; $i++)
            @php $cell = $board['cells'][$i] ?? null; @endphp
            <div onclick="makeMove({cell:{{$i}}, letter: document.querySelector('[name=sos_letter]:checked').value})"
                 data-idx="{{ $i }}"
                 class="aspect-square rounded-xl border-2 border-slate-200 flex items-center justify-center cursor-pointer
                 hover:border-violet-400 hover:bg-violet-50 transition text-sm font-black sos-cell
                 {{ $cell ? 'bg-slate-50 border-slate-300 cursor-not-allowed' : '' }}
                 {{ $cell === 'S' ? 'text-violet-700' : ($cell === 'O' ? 'text-teal-700' : 'text-slate-700') }}">
                {{ $cell ?? '' }}
            </div>
            @endfor
        </div>

        @else
        {{-- Tic-Tac-Toe: 3×3 grid --}}
        <div class="grid grid-cols-3 gap-3 max-w-xs mx-auto select-none" id="ttt-grid">
            @for($i = 0; $i < 9; $i++)
            @php $cell = $board['cells'][$i] ?? null; @endphp
            <div onclick="makeMove({cell:{{$i}}})"
                 data-idx="{{ $i }}"
                 class="aspect-square rounded-2xl border-2 border-slate-200 flex items-center justify-center cursor-pointer
                 hover:border-violet-400 hover:bg-violet-50 transition text-4xl font-black ttt-cell
                 {{ $cell === 'X' ? 'text-violet-700 bg-violet-50 border-violet-200' : ($cell === 'O' ? 'text-rose-500 bg-rose-50 border-rose-200' : '') }}">
                {{ $cell ?? '' }}
            </div>
            @endfor
        </div>
        @endif
    </div>

    {{-- Winner overlay --}}
    <div id="winner-overlay" class="hidden rounded-2xl p-6 text-center border-2" style="border-color:#7c3aed;background:#faf5ff;">
        <div class="text-5xl mb-3" id="winner-emoji">🏆</div>
        <p class="text-xl font-black text-violet-800 font-outfit" id="winner-text">Winner!</p>
        <p class="text-slate-500 text-sm mt-1" id="winner-sub">Great game!</p>
        <div class="flex gap-3 justify-center mt-5">
            <a href="{{ url('/staff-portal/gamezone') }}" class="px-6 py-2.5 rounded-xl text-sm font-black text-white" style="background:linear-gradient(135deg,#7c3aed,#4f46e5)">
                🎮 Back to Lobby
            </a>
        </div>
    </div>

    {{-- Resign button --}}
    @if($game->status === 'active')
    <div class="text-center">
        <button onclick="resign()" class="text-xs font-bold text-slate-400 hover:text-rose-500 transition underline">
            Resign this game
        </button>
    </div>
    @endif

</div>

<script>
const GAME_ID   = {{ $game->id }};
const MY_ROLE   = '{{ $myRole }}';
const GAME_TYPE = '{{ $game->game_type }}';
const CSRF      = document.querySelector('meta[name=csrf-token]').content;
let   isMyTurn  = '{{ $game->current_turn }}' === MY_ROLE && '{{ $game->status }}' === 'active';
let   gameOver  = '{{ $game->status }}' === 'finished';

// ── Make a move ────────────────────────────────────────────────
function makeMove(payload) {
    if (!isMyTurn || gameOver) return;

    fetch('/staff-portal/gamezone/move/' + GAME_ID, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify(payload)
    })
    .then(r => r.json())
    .then(data => {
        if (data.error) { alert(data.error); return; }
        applyBoard(data.board);
        isMyTurn = false;
        updateStatus('⏳ Opponent\'s turn...');
        if (data.status === 'finished') {
            gameOver = true;
            showWinner(data.winner);
        }
    })
    .catch(err => console.error(err));
}

// ── Apply board to DOM ──────────────────────────────────────────
function applyBoard(board) {
    const cells = board.cells;

    if (GAME_TYPE === 'tictactoe') {
        document.querySelectorAll('.ttt-cell').forEach((el, i) => {
            const v = cells[i];
            el.textContent = v ?? '';
            el.className = el.className.replace(/text-(violet|rose)-\d+|bg-(violet|rose)-\d+|border-(violet|rose)-\d+/g, '');
            if (v === 'X') el.classList.add('text-violet-700','bg-violet-50','border-violet-200');
            if (v === 'O') el.classList.add('text-rose-500','bg-rose-50','border-rose-200');
        });

    } else if (GAME_TYPE === 'sos') {
        document.querySelectorAll('.sos-cell').forEach((el, i) => {
            const v = cells[i];
            el.textContent = v ?? '';
            el.className = el.className.replace(/text-(violet|teal)-\d+/g,'');
            if (v === 'S') el.classList.add('text-violet-700');
            if (v === 'O') el.classList.add('text-teal-700');
            if (v) { el.onclick = null; el.classList.add('cursor-not-allowed'); }
        });
        // Update scores
        if (board.scores) {
            const myScore  = board.scores[MY_ROLE] ?? 0;
            const oppRole  = MY_ROLE === 'player1' ? 'player2' : 'player1';
            const oppScore = board.scores[oppRole] ?? 0;
            const ms = document.getElementById('my-score');
            const os = document.getElementById('opp-score');
            if (ms) ms.textContent = myScore;
            if (os) os.textContent = oppScore;
        }

    } else if (GAME_TYPE === 'connect4') {
        document.querySelectorAll('.cell-c4').forEach((el, i) => {
            const v = cells[i];
            el.className = el.className.replace(/bg-(red|yellow|slate)-\d+|border-(red|yellow|slate)-\d+/g,'');
            if (v === 'R') el.classList.add('bg-red-500','border-red-400');
            else if (v === 'Y') el.classList.add('bg-yellow-400','border-yellow-300');
            else el.classList.add('bg-slate-100');
        });
    }
}

// ── Status badge ───────────────────────────────────────────────
function updateStatus(msg) {
    const el = document.getElementById('status-badge');
    if (el) el.textContent = msg;
}

// ── Show winner ────────────────────────────────────────────────
function showWinner(winner) {
    const overlay = document.getElementById('winner-overlay');
    const emoji   = document.getElementById('winner-emoji');
    const text    = document.getElementById('winner-text');
    const sub     = document.getElementById('winner-sub');

    overlay.classList.remove('hidden');

    if (winner === 'draw') {
        emoji.textContent = '🤝';
        text.textContent  = "It's a Draw!";
        sub.textContent   = "Great game, well played by both!";
    } else if (winner === MY_ROLE) {
        emoji.textContent = '🏆';
        text.textContent  = 'You Won! 🎉';
        sub.textContent   = 'Excellent play!';
    } else {
        emoji.textContent = '😔';
        text.textContent  = 'You Lost!';
        sub.textContent   = 'Better luck next time!';
    }

    updateStatus('🏁 Game Over');
    // Hide drop buttons for connect4
    const drops = document.getElementById('c4-drop');
    if (drops) drops.style.pointerEvents = 'none';
}

// ── Resign ──────────────────────────────────────────────────────
function resign() {
    if (!confirm('Are you sure you want to resign?')) return;
    fetch('/staff-portal/gamezone/resign/' + GAME_ID, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(() => { gameOver = true; showWinner(MY_ROLE === 'player1' ? 'player2' : 'player1'); });
}

// ── Poll opponent moves ────────────────────────────────────────
function pollGame() {
    if (gameOver) return;
    fetch('/staff-portal/gamezone/poll/' + GAME_ID)
    .then(r => r.json())
    .then(data => {
        if (data.error) return;
        applyBoard(data.board);

        const myTurn = data.current_turn === MY_ROLE;
        isMyTurn = myTurn && data.status === 'active';

        if (data.status === 'finished') {
            gameOver = true;
            showWinner(data.winner);
            return;
        }

        if (data.status === 'pending') {
            updateStatus('⏳ Waiting for opponent to accept...');
            return;
        }

        updateStatus(isMyTurn ? '▶ Your turn!' : '⏳ Opponent\'s turn...');
    })
    .catch(() => {});
}

// Poll every 1.5 seconds
setInterval(pollGame, 1500);

// Initial state
if (!gameOver) {
    updateStatus(isMyTurn ? '▶ Your turn!' : '⏳ Opponent\'s turn...');
} else {
    showWinner('{{ $game->winner }}');
}
</script>
@endsection
