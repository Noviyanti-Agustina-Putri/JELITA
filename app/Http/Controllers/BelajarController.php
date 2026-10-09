<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BelajarController extends Controller
{
    private const DEMO_STUDENT_NAME = 'Dika';

    public function show(string $subtopik = '1', string $aktivitas = 'materi'): View
    {
        $student = Siswa::where('nama', self::DEMO_STUDENT_NAME)->firstOrFail();
        session(['active_siswa_id' => $student->siswa_id]);

        $allowedActivities = ['materi', 'eksplorasi', 'rangkuman', 'kuis'];

        return view('belajar', [
            'subtopik' => (int) $subtopik,
            'aktivitas' => $aktivitas === 'evaluasi' ? 'kuis' : (in_array($aktivitas, $allowedActivities, true) ? $aktivitas : 'materi'),
            'siswa' => $student,
            'totalXp' => (int) (DB::table('xp_siswa')->where('siswa_id', $student->siswa_id)->value('total_xp') ?? 0),
        ]);
    }

    public function awardXp(Request $request): JsonResponse
    {
        $student = Siswa::whereKey(session('active_siswa_id'))
            ->where('nama', self::DEMO_STUDENT_NAME)
            ->firstOrFail();

        $validated = $request->validate([
            'subtopik' => ['required', 'integer', 'between:1,5'],
            'aktivitas' => ['required', 'in:materi,eksplorasi,rangkuman,kuis'],
        ], [
            'subtopik.required' => 'Subtopik wajib diisi.',
            'subtopik.between' => 'Subtopik tidak valid.',
            'aktivitas.required' => 'Aktivitas wajib diisi.',
            'aktivitas.in' => 'Aktivitas tidak valid.',
        ]);

        $points = 10;
        $awarded = false;
        $totalXp = DB::transaction(function () use ($student, $validated, $points, &$awarded) {
            $inserted = DB::table('xp_aktivitas')->insertOrIgnore([
                'siswa_id' => $student->siswa_id,
                'subtopik' => $validated['subtopik'],
                'aktivitas' => $validated['aktivitas'],
                'xp_didapat' => $points,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $xp = DB::table('xp_siswa')->where('siswa_id', $student->siswa_id)->lockForUpdate()->first();
            if ($inserted === 1) {
                $total = (int) ($xp->total_xp ?? 0) + $points;
                DB::table('xp_siswa')->updateOrInsert(
                    ['siswa_id' => $student->siswa_id],
                    ['total_xp' => $total, 'level' => intdiv($total, 100) + 1, 'updated_at' => now(), 'created_at' => $xp->created_at ?? now()],
                );
                $awarded = true;
                return $total;
            }

            return (int) ($xp->total_xp ?? 0);
        });

        return response()->json([
            'awarded' => $awarded,
            'xp' => $awarded ? $points : 0,
            'total_xp' => $totalXp,
            'message' => $awarded ? "Keren! Kamu mendapat {$points} XP." : 'XP untuk tahap ini sudah pernah diberikan.',
        ]);
    }
}
