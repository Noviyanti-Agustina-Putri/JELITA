<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PuzzleParuController extends Controller
{
    /**
     * Difficulty tiers backed by the existing mini-game progress and XP tables.
     */
    private const LEVELS = [
        0 => ['key' => 'mudah', 'label' => 'Mudah', 'grid' => 2, 'pieces' => 4, 'score' => 40, 'xp' => 20],
        1 => ['key' => 'sedang', 'label' => 'Sedang', 'grid' => 3, 'pieces' => 9, 'score' => 90, 'xp' => 30],
        2 => ['key' => 'menantang', 'label' => 'Menantang', 'grid' => 4, 'pieces' => 16, 'score' => 160, 'xp' => 50],
    ];

    public function show(Request $request): View
    {
        $siswa = $this->student($request);
        $row = DB::table('breath_hunter_progress')->where('siswa_id', $siswa->siswa_id)->first();

        return view('puzzle-paru', [
            'progress' => $this->formatProgress($row),
            'totalXp' => (int) (DB::table('xp_siswa')->where('siswa_id', $siswa->siswa_id)->value('total_xp') ?? 0),
        ]);
    }

    public function completeLevel(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'level' => ['required', 'integer', 'between:0,2'],
            'pieces_placed' => ['required', 'integer', 'min:4', 'max:16'],
        ]);

        $level = (int) $validated['level'];
        $tier = self::LEVELS[$level];
        abort_unless((int) $validated['pieces_placed'] === $tier['pieces'], 422);

        $siswa = $this->student($request);

        return DB::transaction(function () use ($siswa, $level, $tier): JsonResponse {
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
            $completed = array_values(array_unique(array_map('intval', json_decode($row->completed_levels ?: '[]', true) ?: [])));
            $unlockedLevel = min(2, count($completed));

            if ($level > $unlockedLevel) {
                return response()->json(['message' => 'Selesaikan level sebelumnya terlebih dahulu.'], 409);
            }

            $awarded = false;
            $xpDelta = 0;
            $scoreDelta = 0;

            if (!in_array($level, $completed, true)) {
                $completed[] = $level;
                sort($completed);
                $evidence[$level] = [$tier['key'] . '-selesai'];
                $scoreDelta = $tier['score'];
                $xpDelta = $tier['xp'];

                $score = (int) $row->score + $scoreDelta;
                $xp = (int) $row->xp_earned + $xpDelta;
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

                $xpRow = DB::table('xp_siswa')->where('siswa_id', $siswa->siswa_id)->lockForUpdate()->first();
                $totalXp = (int) ($xpRow->total_xp ?? 0) + $xpDelta;
                DB::table('xp_siswa')->updateOrInsert(
                    ['siswa_id' => $siswa->siswa_id],
                    [
                        'total_xp' => $totalXp,
                        'level' => intdiv($totalXp, 100) + 1,
                        'created_at' => $xpRow->created_at ?? now(),
                        'updated_at' => now(),
                    ],
                );
                $awarded = true;
            }

            $freshRow = DB::table('breath_hunter_progress')->where('siswa_id', $siswa->siswa_id)->first();
            $totalXp = (int) (DB::table('xp_siswa')->where('siswa_id', $siswa->siswa_id)->value('total_xp') ?? 0);

            return response()->json([
                'completed' => true,
                'awarded' => $awarded,
                'score_awarded' => $scoreDelta,
                'xp_awarded' => $xpDelta,
                'progress' => $this->formatProgress($freshRow),
                'total_xp' => $totalXp,
            ]);
        }, 3);
    }

    private function student(Request $request): Siswa
    {
        abort_unless($request->session()->has('auth_siswa_id'), 403);
        $studentId = $request->session()->get('active_siswa_id') ?? $request->session()->get('auth_siswa_id');

        return Siswa::whereKey($studentId)->firstOrFail();
    }

    private function formatProgress(?object $row): array
    {
        $completed = $row
            ? array_values(array_unique(array_map('intval', json_decode($row->completed_levels ?: '[]', true) ?: [])))
            : [];

        return [
            'missions' => $row ? (json_decode($row->evidence ?: '[[],[],[]]', true) ?: [[], [], []]) : [[], [], []],
            'completed' => $completed,
            'score' => (int) ($row->score ?? 0),
            'xp' => (int) ($row->xp_earned ?? 0),
            'level' => min(2, count($completed)),
        ];
    }
}
