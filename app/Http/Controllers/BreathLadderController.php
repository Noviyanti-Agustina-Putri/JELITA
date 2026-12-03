<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Support\BreathLadderBank;
use App\Support\BreathLadderHints;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

final class BreathLadderController extends Controller
{
    private const LADDERS = [3 => 9, 8 => 16, 18 => 25, 24 => 32, 33 => 37];
    private const SNAKES = [12 => 7, 19 => 13, 26 => 20, 34 => 29, 39 => 31];

    public function show(Request $request): View
    {
        $student = $this->student($request);
        $row = DB::table('breath_ladder_games')->where('siswa_id', $student->siswa_id)
            ->where('status', 'active')->latest('game_id')->first();
        if (!$row) {
            $completed = DB::table('breath_ladder_games')->where('siswa_id', $student->siswa_id)->where('status', 'completed')->latest('game_id')->first();
            if ($completed && !empty(json_decode($completed->state, true)['last_feedback'])) $row = $completed;
        }
        $gameState = $row ? json_decode($row->state, true) : null;
        if ($row && $row->status === 'active' && ($gameState['mode'] ?? null) === 'multiplayer' && isset($gameState['players'][1]) && !array_key_exists('is_bot', $gameState['players'][1])) {
            // Existing two-player sessions become bot games without resetting their progress.
            $gameState['players'][1]['is_bot'] = true;
            DB::table('breath_ladder_games')->where('game_id', $row->game_id)->where('state', $row->state)
                ->update(['state' => json_encode($gameState), 'updated_at' => now()]);
        }
        return view('breath-ladder', [
            'studentName' => $student->nama,
            'gameState' => $gameState,
            'gameId' => $row?->game_id,
            'questions' => $this->publicQuestionsWithHints(),
        ]);
    }

    private function publicQuestionsWithHints(): array
    {
        $questions = BreathLadderBank::publicQuestions();
        foreach (BreathLadderHints::all() as $id => $hints) {
            if (isset($questions[$id])) $questions[$id]['hints'] = $hints;
        }
        return $questions;
    }

    public function start(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'mode' => ['required', 'in:solo,multiplayer'],
            'partner_name' => ['nullable', 'string', 'min:1', 'max:32'],
            'replace_game_id' => ['nullable', 'integer', 'min:1'],
            'characters' => ['required', 'array', 'size:2'],
            'characters.*' => ['required', 'in:oxy,explorer'],
        ]);
        $student = $this->student($request);
        if ($validated['mode'] === 'multiplayer' && blank($validated['partner_name'] ?? null)) {
            return response()->json(['message' => 'Masukkan nama panggilan pemain kedua.'], 422);
        }
        $players = [[
            'name' => $student->nama,
            'character' => $validated['characters'][0],
            'position' => 1,
            'stats' => $this->emptyStats(),
            'answered_ids' => [],
            'found_organs' => [], 'learned_organs' => [], 'mastered_organs' => [],
        ]];
        if ($validated['mode'] === 'multiplayer') {
            $players[] = [
                'name' => trim($validated['partner_name']),
                'character' => $validated['characters'][1], 'is_bot' => true,
                'position' => 1,
                'stats' => $this->emptyStats(),
                'answered_ids' => [],
                'found_organs' => [], 'learned_organs' => [], 'mastered_organs' => [],
            ];
        }
        $state = [
            'mode' => $validated['mode'], 'players' => $players, 'current_player' => 0,
            'turn' => 1, 'moves' => 0, 'pending' => null, 'status' => 'active',
            'winner' => null, 'final_attempts' => 0, 'completed_challenges' => [], 'revision' => 0,
            'history' => [], 'started_at' => now()->toIso8601String(), 'completed_at' => null,
        ];
        return DB::transaction(function () use ($student, $validated, $state): JsonResponse {
        DB::table('siswa')->where('siswa_id', $student->siswa_id)->lockForUpdate()->first();
        $active = DB::table('breath_ladder_games')->where('siswa_id', $student->siswa_id)->where('status', 'active');
        $existing = (clone $active)->latest('game_id')->first();
        if ($existing && (int) ($validated['replace_game_id'] ?? 0) !== (int) $existing->game_id) {
            return response()->json(['message' => 'Permainan aktif sudah ada. Muat ulang halaman untuk memilih.'], 409);
        }
        if (!$existing && !empty($validated['replace_game_id'])) {
            return response()->json(['message' => 'Permainan aktif sudah berubah. Muat ulang halaman.'], 409);
        }
        if ($existing) $active->delete();
        $id = DB::table('breath_ladder_games')->insertGetId([
            'siswa_id' => $student->siswa_id, 'mode' => $state['mode'], 'status' => 'active',
            'state' => json_encode($state), 'report' => null, 'created_at' => now(), 'updated_at' => now(),
        ], 'game_id');
        return response()->json(['game_id' => $id, 'state' => $state]);
        }, 3);
    }

    public function action(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'game_id' => ['required', 'integer', 'min:1'],
            'action' => ['required', 'in:roll,answer,bot_answer,ack'],
            'revision' => ['nullable', 'integer', 'min:0'],
            'question_id' => ['required_if:action,answer', 'nullable', 'string', 'max:16'],
            'answer' => ['required_if:action,answer', 'array'],
        ]);
        $student = $this->student($request);

        return DB::transaction(function () use ($validated, $student): JsonResponse {
            $row = DB::table('breath_ladder_games')->where('game_id', $validated['game_id'])
                ->where('siswa_id', $student->siswa_id)->lockForUpdate()->first();
            abort_unless($row, 404);
            $state = json_decode($row->state, true);
            if (isset($validated['revision']) && $validated['revision'] !== ($state['revision'] ?? 0)) return response()->json(['message' => 'Permainan berubah. Progres terbaru akan dimuat.'], 409);
            if ($state['status'] !== 'active' && $validated['action'] !== 'ack') return response()->json(['message' => 'Permainan ini sudah selesai.'], 409);
            if ($validated['action'] === 'ack') {
                if (empty($state['last_feedback'])) return response()->json(['message' => 'Tidak ada umpan balik yang menunggu.'], 409);
                $state['last_feedback'] = null;
                $state['revision'] = ($state['revision'] ?? 0) + 1;
                DB::table('breath_ladder_games')->where('game_id', $row->game_id)->update(['state' => json_encode($state), 'updated_at' => now()]);
                return response()->json(['state' => $state]);
            }
            if (isset($validated['revision']) && !empty($state['last_feedback'])) return response()->json(['message' => 'Lanjutkan umpan balik terlebih dahulu.'], 409);
            $playerIndex = $state['current_player'];
            if ($validated['action'] === 'bot_answer') {
                if (empty($state['players'][$playerIndex]['is_bot']) || empty($state['pending'])) return response()->json(['message' => 'Belum giliran bot menjawab.'], 409);
                $botId = $state['pending']['ids'][$state['pending']['index']] ?? null;
                $botQuestion = BreathLadderBank::all()[$botId] ?? null;
                if (!$botQuestion) return response()->json(['message' => 'Soal bot tidak ditemukan.'], 409);
                $botAnswer = in_array($botQuestion['type'], ['choice', 'scenario'], true) ? ['value' => $botQuestion['correct']] : $botQuestion['correct'];
                $validated['question_id'] = $botId;
                $validated['answer'] = $botAnswer;
            }
            $result = $validated['action'] === 'roll'
                ? $this->roll($state)
                : $this->answer($state, $validated['question_id'], $validated['answer']);
            if (isset($result['error'])) return response()->json(['message' => $result['error']], $result['status'] ?? 409);

            $state = $result['state'];
            $report = $state['status'] === 'completed' ? $this->report($state) : null;
            $state['revision'] = ($state['revision'] ?? 0) + 1;
            if (isset($validated['revision']) && in_array($validated['action'], ['answer', 'bot_answer'], true)) {
                $state['last_feedback'] = ['question_id' => $validated['question_id'], 'feedback' => $result['feedback'], 'event' => $result['event'] ?? null, 'player_index' => $playerIndex, 'report' => $report];
            }
            DB::table('breath_ladder_games')->where('game_id', $row->game_id)->update([
                'status' => $state['status'], 'state' => json_encode($state),
                'report' => $report ? json_encode($report, JSON_UNESCAPED_UNICODE) : null,
                'completed_at' => $state['completed_at'], 'updated_at' => now(),
            ]);
            return response()->json(['state' => $state, 'event' => $result['event'] ?? null, 'feedback' => $result['feedback'] ?? null, 'report' => $report]);
        }, 3);
    }

    public function state(Request $request, int $gameId): JsonResponse
    {
        $student = $this->student($request);
        $row = DB::table('breath_ladder_games')->where('siswa_id', $student->siswa_id)->where('game_id', $gameId)->first();
        abort_unless($row, 404);
        return response()->json(['state' => json_decode($row->state, true)]);
    }

    public function history(Request $request): JsonResponse
    {
        $student = $this->student($request);
        $rows = DB::table('breath_ladder_games')->where('siswa_id', $student->siswa_id)->where('status', 'completed')->latest('game_id')->limit(50)->get(['game_id', 'completed_at', 'report']);
        return response()->json(['games' => $rows->map(static fn ($row) => ['game_id' => $row->game_id, 'completed_at' => $row->completed_at, 'report' => json_decode($row->report ?? 'null', true)])]);
    }

    private function roll(array $state): array
    {
        if ($state['pending']) return ['error' => 'Selesaikan tantangan yang sedang terbuka terlebih dahulu.'];
        $index = $state['current_player'];
        $player = $state['players'][$index];
        $die = random_int(1, 6);
        $from = $player['position'];
        $state['moves']++;
        $state['history'][] = ['turn' => $state['turn'], 'player' => $index, 'from' => $from, 'die' => $die];
        $state['history'] = array_slice($state['history'], -80);

        if ($from === 40) {
            $set = BreathLadderBank::finalSet($state['final_attempts']++);
            $state['pending'] = ['kind' => 'final', 'cell' => 40, 'ids' => $set, 'index' => 0, 'correct' => 0];
            return ['state' => $state, 'event' => ['type' => 'final', 'die' => $die, 'from' => $from, 'to' => 40, 'message' => 'Coba kembali Tantangan Akhir dengan lima soal baru.']];
        }

        $to = $from + $die;
        if ($to > 40) {
            $this->nextTurn($state);
            return ['state' => $state, 'event' => ['type' => 'overshoot', 'die' => $die, 'from' => $from, 'to' => $from, 'message' => 'Angka dadu melewati petak 40. Kamu tetap di tempat dan giliran berpindah.']];
        }
        $state['players'][$index]['position'] = $to;
        $state['players'][$index]['stats']['cells_passed'] += $die;
        if ($to === 40) {
            $state['final_attempts']++;
            $state['pending'] = ['kind' => 'final', 'cell' => 40, 'ids' => BreathLadderBank::finalSet($state['final_attempts'] - 1), 'index' => 0, 'correct' => 0];
            return ['state' => $state, 'event' => ['type' => 'final', 'die' => $die, 'from' => $from, 'to' => 40, 'message' => 'Kamu tiba di Tantangan Akhir: Penjaga Pernapasan!']];
        }
        $ids = BreathLadderBank::forCell($to);
        if ($ids !== []) {
            $state['pending'] = ['kind' => 'cell', 'cell' => $to, 'ids' => $ids, 'index' => 0];
            $question = BreathLadderBank::all()[$ids[0]];
            $organ = $this->organForCell($to);
            if ($organ && !in_array($organ, $state['players'][$index]['found_organs'], true)) $state['players'][$index]['found_organs'][] = $organ;
            return ['state' => $state, 'event' => ['type' => 'challenge', 'die' => $die, 'from' => $from, 'to' => $to, 'question_id' => $ids[0], 'zone' => $question['zone'], 'message' => 'Berhenti di petak '.$to.'. Selesaikan aktivitasnya.']];
        }
        $this->nextTurn($state);
        return ['state' => $state, 'event' => ['type' => 'plain', 'die' => $die, 'from' => $from, 'to' => $to]];
    }

    private function answer(array $state, string $questionId, array $answer): array
    {
        $pending = $state['pending'];
        if (!$pending) return ['error' => 'Tidak ada tantangan yang menunggu jawaban.'];
        $expectedId = $pending['ids'][$pending['index']] ?? null;
        if ($questionId !== $expectedId) return ['error' => 'Soal tidak sesuai dengan tantangan yang sedang aktif.', 'status' => 422];
        $bank = BreathLadderBank::all();
        $question = $bank[$questionId] ?? null;
        if (!$question) return ['error' => 'Soal tidak ditemukan.', 'status' => 422];
        if (!$this->validAnswerShape($question, $answer)) return ['error' => 'Format jawaban tidak sesuai dengan aktivitas.', 'status' => 422];

        $playerIndex = $state['current_player'];
        $submittedAnswer = array_keys($answer) === ['value'] ? $answer['value'] : $answer;
        $isCorrect = BreathLadderBank::isCorrect($questionId, $submittedAnswer);
        $player = &$state['players'][$playerIndex];
        $firstAttempt = !in_array($questionId, $player['answered_ids'], true);
        if ($firstAttempt) {
            $player['answered_ids'][] = $questionId;
            $player['stats']['answered']++;
            $player['stats'][$isCorrect ? 'correct' : 'wrong']++;
            $zone = $question['zone'];
            $player['stats']['by_zone'][$zone]['answered']++;
            $player['stats']['by_zone'][$zone][$isCorrect ? 'correct' : 'wrong']++;
            $player['stats']['questions'][] = ['id' => $questionId, 'zone' => $zone, 'correct' => $isCorrect];
        }
        $player['stats']['challenges_completed'] = array_values(array_unique([...$player['stats']['challenges_completed'], $question['cell']]));
        if ($isCorrect) $player['stats']['correct_final_attempts'] += $pending['kind'] === 'final' ? 1 : 0;
        $organ = $this->organForCell((int) $question['cell']);
        if ($organ && !in_array($organ, $player['learned_organs'], true)) $player['learned_organs'][] = $organ;
        if ($organ && $isCorrect && !in_array($organ, $player['mastered_organs'], true)) $player['mastered_organs'][] = $organ;
        unset($player);

        $feedback = ['correct' => $isCorrect, 'explanation' => $question['explanation'], 'first_attempt' => $firstAttempt, 'validation' => $question['validation']];
        if ($pending['kind'] === 'final') {
            if ($isCorrect) $pending['correct']++;
            $pending['index']++;
            if ($pending['index'] < count($pending['ids'])) {
                $state['pending'] = $pending;
                return ['state' => $state, 'feedback' => $feedback + ['final_correct' => $pending['correct'], 'final_index' => $pending['index']]];
            }
            $score = $pending['correct'];
            $state['pending'] = null;
            if ($score >= 4) {
                $state['status'] = 'completed'; $state['winner'] = $playerIndex; $state['completed_at'] = now()->toIso8601String();
                $feedback += ['final_complete' => true, 'final_score' => $score, 'message' => 'Kamu berhasil menjadi Penjaga Pernapasan!'];
            } else {
                $feedback += ['final_complete' => false, 'final_score' => $score, 'message' => 'Butuh sedikit lagi. Coba kembali pada giliran berikutnya; kamu akan mendapat lima soal berbeda.'];
                $this->nextTurn($state);
            }
            return ['state' => $state, 'feedback' => $feedback];
        }

        $pending['index']++;
        if ($pending['index'] < count($pending['ids'])) {
            $state['pending'] = $pending;
            return ['state' => $state, 'feedback' => $feedback + ['next_question_id' => $pending['ids'][$pending['index']]]];
        }
        $cell = (int) $pending['cell'];
        $state['pending'] = null;
        $transfer = null;
        if (isset(self::LADDERS[$cell])) {
            $transfer = ['type' => 'ladder', 'from' => $cell, 'to' => self::LADDERS[$cell], 'message' => 'Hore! Kamu menemukan tangga. Ayo naik dan lanjutkan petualangan!'];
        } elseif (isset(self::SNAKES[$cell])) {
            $transfer = ['type' => 'snake', 'from' => $cell, 'to' => self::SNAKES[$cell], 'message' => 'Ups! Kamu bertemu ular ramah. Yuk, lanjutkan petualangan dari petak ini!'];
        }
        if ($transfer) $state['players'][$playerIndex]['position'] = $transfer['to'];
        $this->nextTurn($state);
        return ['state' => $state, 'event' => $transfer, 'feedback' => $feedback + ['cell_complete' => true]];
    }

    private function validAnswerShape(array $question, array $answer): bool
    {
        if ($question['type'] === 'order') return array_is_list($answer) && count($answer) === count($question['correct']) && array_diff($answer, $question['items']) === [];
        if (in_array($question['type'], ['match', 'sort'], true)) return count($answer) === count($question['correct']) && array_keys($answer) === array_keys($question['correct']);
        return array_keys($answer) === ['value'] && is_string($answer['value']) && in_array($answer['value'], array_merge([$question['correct']], $question['options']), true);
    }

    private function nextTurn(array &$state): void
    {
        if ($state['mode'] === 'multiplayer') $state['current_player'] = 1 - $state['current_player'];
        $state['turn']++;
    }

    private function emptyStats(): array
    {
        return ['answered' => 0, 'correct' => 0, 'wrong' => 0, 'cells_passed' => 0, 'challenges_completed' => [], 'correct_final_attempts' => 0,
            'by_zone' => ['a' => ['answered' => 0, 'correct' => 0, 'wrong' => 0], 'b' => ['answered' => 0, 'correct' => 0, 'wrong' => 0], 'c' => ['answered' => 0, 'correct' => 0, 'wrong' => 0]], 'questions' => []];
    }

    private function organForCell(int $cell): ?string
    {
        return [2 => 'Hidung', 5 => 'Faring', 6 => 'Laring', 7 => 'Trakea', 8 => 'Bronkus', 9 => 'Bronkiolus', 10 => 'Alveolus', 14 => 'Jalur udara'][$cell] ?? null;
    }

    private function report(array $state): array
    {
        return ['mode' => $state['mode'], 'status' => $state['status'], 'winner' => $state['winner'], 'completed_at' => $state['completed_at'],
            'players' => array_map(static fn (array $player): array => ['name' => $player['name'], 'position' => $player['position'], 'stats' => $player['stats'], 'found_organs' => $player['found_organs'], 'learned_organs' => $player['learned_organs'], 'mastered_organs' => $player['mastered_organs']], $state['players'])];
    }

    private function student(Request $request): Siswa
    {
        abort_unless($request->session()->has('auth_siswa_id'), Response::HTTP_FORBIDDEN);
        return Siswa::whereKey($request->session()->get('active_siswa_id'))->firstOrFail();
    }
}
