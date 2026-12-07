<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StaffGameController extends Controller
{
    // ── Lobby: list online staff + invite ─────────────────────
    public function lobby()
    {
        $user    = Auth::user();
        $allStaff = User::where('role', 'staff')
            ->where('id', '!=', $user->id)
            ->where('is_blocked', false)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'position']);

        // My pending/active games
        try {
            $myGames = DB::table('staff_games')
                ->where(function ($q) use ($user) {
                    $q->where('player1_id', $user->id)->orWhere('player2_id', $user->id);
                })
                ->whereIn('status', ['pending', 'active'])
                ->latest()
                ->limit(10)
                ->get();
        } catch (\Throwable $e) {
            $myGames = collect();
        }

        return view('staff.game-zone.lobby', compact('user', 'allStaff', 'myGames'));
    }

    // ── Invite a staff member ──────────────────────────────────
    public function invite(Request $request)
    {
        $request->validate([
            'player2_id' => 'required|exists:users,id',
            'game_type'  => 'required|in:tictactoe,sos,connect4',
        ]);

        $user = Auth::user();

        // Cancel any existing pending invites from this user
        try {
            DB::table('staff_games')
                ->where('player1_id', $user->id)
                ->where('status', 'pending')
                ->update(['status' => 'declined']);
        } catch (\Throwable $e) {}

        $gameId = DB::table('staff_games')->insertGetId([
            'player1_id'   => $user->id,
            'player2_id'   => $request->player2_id,
            'game_type'    => $request->game_type,
            'status'       => 'pending',
            'board_state'  => json_encode($this->initialBoard($request->game_type)),
            'current_turn' => 'player1',
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return response()->json(['game_id' => $gameId, 'status' => 'pending']);
    }

    // ── Accept invite ──────────────────────────────────────────
    public function accept(int $gameId)
    {
        $user = Auth::user();
        $game = DB::table('staff_games')->where('id', $gameId)->first();

        if (!$game || $game->player2_id !== $user->id || $game->status !== 'pending') {
            return response()->json(['error' => 'Invalid game invite.'], 422);
        }

        DB::table('staff_games')->where('id', $gameId)->update([
            'status'       => 'active',
            'last_move_at' => now(),
            'updated_at'   => now(),
        ]);

        return response()->json(['status' => 'active', 'game_id' => $gameId]);
    }

    // ── Decline invite ─────────────────────────────────────────
    public function decline(int $gameId)
    {
        $user = Auth::user();
        $game = DB::table('staff_games')->where('id', $gameId)->first();

        if (!$game || $game->player2_id !== $user->id) {
            return response()->json(['error' => 'Not your invite.'], 422);
        }

        DB::table('staff_games')->where('id', $gameId)->update(['status' => 'declined', 'updated_at' => now()]);
        return response()->json(['status' => 'declined']);
    }

    // ── Game view ──────────────────────────────────────────────
    public function play(int $gameId)
    {
        $user = Auth::user();
        try {
            $game = DB::table('staff_games')->where('id', $gameId)->first();
        } catch (\Throwable $e) {
            return redirect()->route('staff.gamezone.lobby')->with('error', 'Game not found.');
        }

        if (!$game) {
            return redirect()->route('staff.gamezone.lobby')->with('error', 'Game not found.');
        }
        if ($game->player1_id !== $user->id && $game->player2_id !== $user->id) {
            return redirect()->route('staff.gamezone.lobby')->with('error', 'You are not in this game.');
        }

        $player1 = User::find($game->player1_id);
        $player2 = User::find($game->player2_id);
        $myRole  = $game->player1_id === $user->id ? 'player1' : 'player2';

        return view('staff.game-zone.play', compact('user', 'game', 'player1', 'player2', 'myRole'));
    }

    // ── Make a move ────────────────────────────────────────────
    public function move(Request $request, int $gameId)
    {
        $user = Auth::user();

        try {
            $game = DB::table('staff_games')->where('id', $gameId)->lockForUpdate()->first();
        } catch (\Throwable $e) {
            return response()->json(['error' => 'DB error.'], 500);
        }

        if (!$game || $game->status !== 'active') {
            return response()->json(['error' => 'Game not active.'], 422);
        }

        $myRole = $game->player1_id === $user->id ? 'player1' : 'player2';

        if ($game->current_turn !== $myRole) {
            return response()->json(['error' => 'Not your turn.'], 422);
        }

        $board     = json_decode($game->board_state, true);
        $gameType  = $game->game_type;

        // Apply the move
        $result = $this->applyMove($board, $request->all(), $gameType, $myRole);

        if (!$result['valid']) {
            return response()->json(['error' => $result['error'] ?? 'Invalid move.'], 422);
        }

        $nextTurn = $myRole === 'player1' ? 'player2' : 'player1';
        $status   = 'active';
        $winner   = null;
        $winnerId = null;

        if ($result['winner']) {
            $status   = 'finished';
            $winner   = $result['winner']; // 'player1', 'player2', or 'draw'
            $winnerId = $winner === 'player1' ? $game->player1_id : ($winner === 'player2' ? $game->player2_id : null);
        }

        DB::table('staff_games')->where('id', $gameId)->update([
            'board_state'  => json_encode($result['board']),
            'current_turn' => $nextTurn,
            'status'       => $status,
            'winner'       => $winner,
            'winner_id'    => $winnerId,
            'last_move_at' => now(),
            'updated_at'   => now(),
        ]);

        return response()->json([
            'board'       => $result['board'],
            'current_turn'=> $nextTurn,
            'status'      => $status,
            'winner'      => $winner,
            'my_role'     => $myRole,
        ]);
    }

    // ── Poll game state (for opponent) ─────────────────────────
    public function poll(int $gameId)
    {
        $user = Auth::user();
        try {
            $game = DB::table('staff_games')->where('id', $gameId)->first();
        } catch (\Throwable $e) {
            return response()->json(['error' => 'DB error'], 500);
        }

        if (!$game) return response()->json(['error' => 'Not found'], 404);
        if ($game->player1_id !== $user->id && $game->player2_id !== $user->id) {
            return response()->json(['error' => 'Not your game'], 403);
        }

        return response()->json([
            'board'       => json_decode($game->board_state, true),
            'current_turn'=> $game->current_turn,
            'status'      => $game->status,
            'winner'      => $game->winner,
        ]);
    }

    // ── Poll for incoming invites ──────────────────────────────
    public function pollInvites()
    {
        $user = Auth::user();
        try {
            $invites = DB::table('staff_games as g')
                ->join('users as u', 'u.id', '=', 'g.player1_id')
                ->where('g.player2_id', $user->id)
                ->where('g.status', 'pending')
                ->select('g.id as game_id', 'u.name as from_name', 'g.game_type', 'g.created_at')
                ->latest('g.created_at')
                ->limit(5)
                ->get();
        } catch (\Throwable $e) {
            $invites = collect();
        }

        return response()->json(['invites' => $invites]);
    }

    // ── Resign ─────────────────────────────────────────────────
    public function resign(int $gameId)
    {
        $user = Auth::user();
        $game = DB::table('staff_games')->where('id', $gameId)->first();
        if (!$game || $game->status !== 'active') {
            return response()->json(['error' => 'No active game.'], 422);
        }

        $myRole   = $game->player1_id === $user->id ? 'player1' : 'player2';
        $winner   = $myRole === 'player1' ? 'player2' : 'player1';
        $winnerId = $winner === 'player1' ? $game->player1_id : $game->player2_id;

        DB::table('staff_games')->where('id', $gameId)->update([
            'status'    => 'finished',
            'winner'    => $winner,
            'winner_id' => $winnerId,
            'updated_at'=> now(),
        ]);

        return response()->json(['status' => 'resigned', 'winner' => $winner]);
    }

    // ── Leaderboard ────────────────────────────────────────────
    public function leaderboard()
    {
        try {
            $rows = DB::table('staff_games as g')
                ->join('users as u', 'u.id', '=', 'g.winner_id')
                ->where('g.status', 'finished')
                ->whereNotNull('g.winner_id')
                ->selectRaw('u.id, u.name, u.position, COUNT(*) as wins')
                ->groupBy('u.id', 'u.name', 'u.position')
                ->orderByDesc('wins')
                ->limit(10)
                ->get();
        } catch (\Throwable $e) {
            $rows = collect();
        }

        return response()->json($rows);
    }

    // ── Helpers ────────────────────────────────────────────────

    private function initialBoard(string $gameType): array
    {
        switch ($gameType) {
            case 'sos':
                // 6×6 SOS board — each cell: null
                return ['cells' => array_fill(0, 36, null), 'size' => 6, 'scores' => ['player1' => 0, 'player2' => 0]];
            case 'connect4':
                // 6 rows × 7 cols
                return ['cells' => array_fill(0, 42, null), 'rows' => 6, 'cols' => 7];
            default: // tictactoe
                return ['cells' => array_fill(0, 9, null), 'size' => 3];
        }
    }

    private function applyMove(array $board, array $input, string $gameType, string $role): array
    {
        switch ($gameType) {
            case 'sos':     return $this->movesSOS($board, $input, $role);
            case 'connect4':return $this->movesConnect4($board, $input, $role);
            default:        return $this->movesTTT($board, $input, $role);
        }
    }

    // ── Tic-Tac-Toe ────────────────────────────────────────────
    private function movesTTT(array $board, array $input, string $role): array
    {
        $idx = (int) ($input['cell'] ?? -1);
        if ($idx < 0 || $idx > 8 || $board['cells'][$idx] !== null) {
            return ['valid' => false, 'error' => 'Invalid cell.'];
        }

        $mark = $role === 'player1' ? 'X' : 'O';
        $board['cells'][$idx] = $mark;

        $winner = $this->checkTTTWinner($board['cells']);
        return ['valid' => true, 'board' => $board, 'winner' => $winner];
    }

    private function checkTTTWinner(array $cells): ?string
    {
        $lines = [[0,1,2],[3,4,5],[6,7,8],[0,3,6],[1,4,7],[2,5,8],[0,4,8],[2,4,6]];
        foreach ($lines as [$a,$b,$c]) {
            if ($cells[$a] !== null && $cells[$a] === $cells[$b] && $cells[$b] === $cells[$c]) {
                return $cells[$a] === 'X' ? 'player1' : 'player2';
            }
        }
        if (!in_array(null, $cells)) return 'draw';
        return null;
    }

    // ── SOS ────────────────────────────────────────────────────
    private function movesSOS(array $board, array $input, string $role): array
    {
        $idx    = (int) ($input['cell'] ?? -1);
        $letter = strtoupper($input['letter'] ?? '');
        $size   = $board['size'] ?? 6;

        if ($idx < 0 || $idx >= $size * $size || $board['cells'][$idx] !== null) {
            return ['valid' => false, 'error' => 'Invalid cell.'];
        }
        if (!in_array($letter, ['S', 'O'])) {
            return ['valid' => false, 'error' => 'Must choose S or O.'];
        }

        $board['cells'][$idx] = $letter;

        // Check how many new SOS sequences this move creates
        $newSOS = $this->countNewSOS($board['cells'], $idx, $size);
        $board['scores'][$role] = ($board['scores'][$role] ?? 0) + $newSOS;

        // Check if board is full
        $full = !in_array(null, $board['cells']);
        $winner = null;

        if ($full) {
            $s1 = $board['scores']['player1'] ?? 0;
            $s2 = $board['scores']['player2'] ?? 0;
            if ($s1 > $s2)       $winner = 'player1';
            elseif ($s2 > $s1)   $winner = 'player2';
            else                  $winner = 'draw';
        }

        return ['valid' => true, 'board' => $board, 'winner' => $winner];
    }

    private function countNewSOS(array $cells, int $idx, int $size): int
    {
        $count     = 0;
        $directions = [
            [0,1],[0,-1],[1,0],[-1,0],[1,1],[-1,-1],[1,-1],[-1,1]
        ];

        $row = intdiv($idx, $size);
        $col = $idx % $size;

        foreach ($directions as [$dr, $dc]) {
            // Check if placing here created S-O-S in this direction
            // Pattern: idx is 'S', next is 'O', then 'S' OR idx is 'O' and prev-next are 'S'
            // Check all three patterns centered around this cell
            for ($center = -2; $center <= 0; $center++) {
                $positions = [];
                for ($k = 0; $k < 3; $k++) {
                    $r = $row + ($center + $k) * $dr;
                    $c = $col + ($center + $k) * $dc;
                    if ($r < 0 || $r >= $size || $c < 0 || $c >= $size) {
                        $positions = null;
                        break;
                    }
                    $positions[] = $r * $size + $c;
                }
                if ($positions === null) continue;
                [$p0, $p1, $p2] = $positions;
                // Check this index is part of the pattern
                if (!in_array($idx, [$p0, $p1, $p2])) continue;
                if ($cells[$p0] === 'S' && $cells[$p1] === 'O' && $cells[$p2] === 'S') {
                    $count++;
                }
            }
        }

        return $count;
    }

    // ── Connect 4 ──────────────────────────────────────────────
    private function movesConnect4(array $board, array $input, string $role): array
    {
        $col  = (int) ($input['col'] ?? -1);
        $cols = $board['cols'] ?? 7;
        $rows = $board['rows'] ?? 6;

        if ($col < 0 || $col >= $cols) {
            return ['valid' => false, 'error' => 'Invalid column.'];
        }

        // Find the lowest empty row in this column
        $row = -1;
        for ($r = $rows - 1; $r >= 0; $r--) {
            if ($board['cells'][$r * $cols + $col] === null) {
                $row = $r;
                break;
            }
        }

        if ($row === -1) {
            return ['valid' => false, 'error' => 'Column full.'];
        }

        $mark = $role === 'player1' ? 'R' : 'Y'; // Red / Yellow
        $board['cells'][$row * $cols + $col] = $mark;

        $winner = $this->checkConnect4Winner($board['cells'], $rows, $cols);
        return ['valid' => true, 'board' => $board, 'winner' => $winner];
    }

    private function checkConnect4Winner(array $cells, int $rows, int $cols): ?string
    {
        $directions = [[0,1],[1,0],[1,1],[1,-1]];

        for ($r = 0; $r < $rows; $r++) {
            for ($c = 0; $c < $cols; $c++) {
                $mark = $cells[$r * $cols + $c];
                if ($mark === null) continue;

                foreach ($directions as [$dr,$dc]) {
                    $win = true;
                    for ($k = 1; $k < 4; $k++) {
                        $nr = $r + $k * $dr;
                        $nc = $c + $k * $dc;
                        if ($nr < 0 || $nr >= $rows || $nc < 0 || $nc >= $cols || $cells[$nr * $cols + $nc] !== $mark) {
                            $win = false;
                            break;
                        }
                    }
                    if ($win) return $mark === 'R' ? 'player1' : 'player2';
                }
            }
        }

        if (!in_array(null, $cells)) return 'draw';
        return null;
    }
}
