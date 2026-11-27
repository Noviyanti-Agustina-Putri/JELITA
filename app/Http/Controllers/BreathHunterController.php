<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BreathHunterController extends Controller
{
    private const EVIDENCE = [
        ['smoke', 'burn', 'window', 'plant', 'bin'],
        ['exhaust', 'bus', 'bike', 'trees', 'walk'],
        ['class', 'sort', 'garden', 'smoke', 'sport'],
    ];

    private const ANSWERS = [
        ['a', 'b', 'a', 'b', 'c'],
        ['a', 'b', 'a', 'c', 'a'],
        ['b', 'a', 'b', 'c', 'a'],
    ];

    public function show(Request $request): View
    {
        $siswa = $this->student($request);
        $row = DB::table('breath_hunter_progress')->where('siswa_id', $siswa->siswa_id)->first();
        $progress = $this->formatProgress($row);

        return view('breath-hunter', [
            'progress' => $progress,
            'totalXp' => (int) (DB::table('xp_siswa')->where('siswa_id', $siswa->siswa_id)->value('total_xp') ?? 0),
        ]);
    }

    public function submitEvidence(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'level' => ['required', 'integer', 'between:0,2'],
            'evidence' => ['required', 'string', 'max:24'],
            'answer' => ['required', 'in:a,b,c'],
        ]);
        $level = (int) $validated['level'];
        abort_unless(in_array($validated['evidence'], self::EVIDENCE[$level], true), 422);
        $siswa = $this->student($request);

        return DB::transaction(function () use ($siswa, $validated, $level): JsonResponse {
            $row = DB::table('breath_hunter_progress')->where('siswa_id', $siswa->siswa_id)->lockForUpdate()->first();
            if (!$row) {
                DB::table('breath_hunter_progress')->insert([
                    'siswa_id' => $siswa->siswa_id,
                    'evidence' => json_encode([[], [], []]),
                    'completed_levels' => json_encode([]),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $row = DB::table('breath_hunter_progress')->where('siswa_id', $siswa->siswa_id)->lockForUpdate()->first();
            }

            $evidence = json_decode($row->evidence ?: '[[],[],[]]', true) ?: [[], [], []];
            $completed = json_decode($row->completed_levels ?: '[]', true) ?: [];
            $unlockedLevel = min(2, count($completed));
            if ($level > $unlockedLevel) {
                return response()->json(['message' => 'Selesaikan misi sebelumnya terlebih dahulu.'], 409);
            }
            if (!hash_equals(self::ANSWERS[$level][array_search($validated['evidence'], self::EVIDENCE[$level], true)], $validated['answer'])) {
                return response()->json(['correct' => false, 'message' => 'Jawaban belum tepat. Coba lagi.']);
            }

            $id = $validated['evidence'];
            if (!in_array($id, $evidence[$level], true)) {
                $evidence[$level][] = $id;
                $score = (int) $row->score + 10;
                $xp = (int) $row->xp_earned + 5;
                if (count($evidence[$level]) === count(self::EVIDENCE[$level]) && !in_array($level, $completed, true)) {
                    $completed[] = $level;
                    $score += 30;
                    $xp += 15;
                }

                $currentLevel = min(2, count($completed));
                $isComplete = count($completed) === 3;
                DB::table('breath_hunter_progress')->where('siswa_id', $siswa->siswa_id)->update([
                    'evidence' => json_encode($evidence),
                    'completed_levels' => json_encode($completed),
                    'current_level' => $currentLevel,
                    'score' => $score,
                    'xp_earned' => $xp,
                    'completed_at' => $isComplete ? ($row->completed_at ?? now()) : null,
                    'updated_at' => now(),
                ]);

                $previousXp = (int) $row->xp_earned;
                $xpDelta = $xp - $previousXp;
                $xpRow = DB::table('xp_siswa')->where('siswa_id', $siswa->siswa_id)->lockForUpdate()->first();
                $totalXp = (int) ($xpRow->total_xp ?? 0) + $xpDelta;
                DB::table('xp_siswa')->updateOrInsert(
                    ['siswa_id' => $siswa->siswa_id],
                    ['total_xp' => $totalXp, 'level' => intdiv($totalXp, 100) + 1, 'created_at' => $xpRow->created_at ?? now(), 'updated_at' => now()],
                );
                $row = DB::table('breath_hunter_progress')->where('siswa_id', $siswa->siswa_id)->first();
                return response()->json(['correct' => true, 'awarded' => true, 'progress' => $this->formatProgress($row), 'total_xp' => (int) DB::table('xp_siswa')->where('siswa_id', $siswa->siswa_id)->value('total_xp')]);
            }

            return response()->json(['correct' => true, 'awarded' => false, 'progress' => $this->formatProgress($row), 'total_xp' => (int) DB::table('xp_siswa')->where('siswa_id', $siswa->siswa_id)->value('total_xp')]);
        }, 3);
    }

    private function student(Request $request): Siswa
    {
        abort_unless($request->session()->has('auth_siswa_id'), 403);
        return Siswa::whereKey($request->session()->get('active_siswa_id'))->firstOrFail();
    }

    private function formatProgress(?object $row): array
    {
        return [
            'missions' => $row ? (json_decode($row->evidence ?: '[[],[],[]]', true) ?: [[], [], []]) : [[], [], []],
            'completed' => $row ? (json_decode($row->completed_levels ?: '[]', true) ?: []) : [],
            'score' => (int) ($row->score ?? 0),
            'xp' => (int) ($row->xp_earned ?? 0),
            'level' => (int) ($row->current_level ?? 0),
        ];
    }
}
