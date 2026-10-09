<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Support\SubtopicTwoQuiz;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BelajarController extends Controller
{
    public function show(string $subtopik = '1', string $aktivitas = 'materi'): View
    {
        $student = Siswa::find(session('active_siswa_id'))
            ?? Siswa::where('nama', 'Dika')->first()
            ?? Siswa::orderBy('siswa_id')->first();
        $student ??= new Siswa(['nama' => 'Siswa']);
        if ($student->exists) {
            session(['active_siswa_id' => $student->siswa_id]);
        }

        $allowedActivities = ['materi', 'eksplorasi', 'rangkuman', 'kuis'];

        return view('belajar', [
            'subtopik' => (int) $subtopik,
            'aktivitas' => $aktivitas === 'evaluasi' ? 'kuis' : (in_array($aktivitas, $allowedActivities, true) ? $aktivitas : 'materi'),
            'siswa' => $student,
            'totalXp' => $student->exists
                ? (int) (DB::table('xp_siswa')->where('siswa_id', $student->siswa_id)->value('total_xp') ?? 0)
                : 0,
        ]);
    }

    public function awardXp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'subtopik' => ['required', 'integer', 'between:1,5'],
            'aktivitas' => ['required', 'in:materi,eksplorasi,rangkuman,kuis'],
        ], [
            'subtopik.required' => 'Subtopik wajib diisi.',
            'subtopik.between' => 'Subtopik tidak valid.',
            'aktivitas.required' => 'Aktivitas wajib diisi.',
            'aktivitas.in' => 'Aktivitas tidak valid.',
        ]);

        $student = Siswa::whereKey(session('active_siswa_id'))->first();
        if (!$student) {
            return response()->json([
                'awarded' => false,
                'xp' => 0,
                'total_xp' => 0,
                'message' => 'Data siswa belum tersedia, jadi XP belum dapat disimpan.',
            ]);
        }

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

    public function submitQuiz(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'subtopik' => ['required', 'integer', 'in:2'],
            'answers' => ['required', 'array', 'size:5'],
            'answers.*' => ['required', 'string', 'max:120'],
        ], [
            'subtopik.in' => 'Kuis ini hanya tersedia untuk Subtopik 2.',
            'answers.size' => 'Lengkapi seluruh lima soal sebelum mengirim jawaban.',
        ]);

        if (!array_is_list($validated['answers'])) {
            return response()->json(['message' => 'Urutan jawaban kuis tidak valid.'], 422);
        }

        $answers = array_values($validated['answers']);
        try {
            $result = SubtopicTwoQuiz::score($answers);
        } catch (\InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }
        $quizQuestions = SubtopicTwoQuiz::questions();
        $correctCount = $result['correct_count'];
        $score = $result['score'];
        $student = Siswa::whereKey(session('active_siswa_id'))->first();
        $saved = false;

        if ($student) {
            $topic = DB::table('topik')->where('urutan_topik', 1)->first();
            $quiz = $topic
                ? DB::table('kuis')
                    ->where('topik_id', $topic->topik_id)
                    ->where('judul', 'Kuis Subtopik 2: Bagaimana Proses Kita Bernapas?')
                    ->first()
                : null;

            if ($quiz) {
                $questions = DB::table('pertanyaan_kuis')
                    ->where('kuis_id', $quiz->kuis_id)
                    ->orderBy('pertanyaan_id')
                    ->get();
                $matchedQuestions = $questions->count() === count($quizQuestions);
                $answersToSave = [];

                if ($matchedQuestions) {
                    foreach ($quizQuestions as $index => $expected) {
                        $storedQuestion = $questions[$index];
                        if ($storedQuestion->teks_pertanyaan !== $expected['question'] || $storedQuestion->tipe_pertanyaan !== 'pilihan_ganda') {
                            $matchedQuestions = false;
                            break;
                        }

                        $options = DB::table('opsi_kuis')->where('pertanyaan_id', $storedQuestion->pertanyaan_id)->get();
                        $selectedOption = $options->firstWhere('teks_opsi', $answers[$index]);
                        $correctOption = $options->firstWhere('is_correct', 1);
                        $storedOptionTexts = $options->pluck('teks_opsi')->all();
                        $expectedOptionTexts = $expected['options'];
                        sort($storedOptionTexts);
                        sort($expectedOptionTexts);
                        if ($options->count() !== count($expected['options']) || $storedOptionTexts !== $expectedOptionTexts || $options->where('is_correct', 1)->count() !== 1 || !$selectedOption || !$correctOption || $correctOption->teks_opsi !== $expected['correct']) {
                            $matchedQuestions = false;
                            break;
                        }
                        $answersToSave[] = [
                            'pertanyaan_id' => $storedQuestion->pertanyaan_id,
                            'opsi_id' => $selectedOption->opsi_id,
                            'is_correct' => (bool) $selectedOption->is_correct,
                        ];
                    }
                }

                if ($matchedQuestions) {
                    $correctCount = collect($answersToSave)->where('is_correct', true)->count();
                    $score = (int) round(($correctCount / count($quizQuestions)) * 100);
                    DB::transaction(function () use ($student, $quiz, $score, $answersToSave): void {
                        $attemptId = DB::table('percobaan_kuis')->insertGetId([
                            'kuis_id' => $quiz->kuis_id,
                            'siswa_id' => $student->siswa_id,
                            'nilai' => $score,
                            'dimulai_pada' => now(),
                            'selesai_pada' => now(),
                        ], 'percobaan_id');

                        foreach ($answersToSave as $answer) {
                            DB::table('jawaban_kuis')->insert([
                                'percobaan_id' => $attemptId,
                                'pertanyaan_id' => $answer['pertanyaan_id'],
                                'opsi_id' => $answer['opsi_id'],
                                'is_correct' => $answer['is_correct'],
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    });
                    $saved = true;
                }
            }
        }

        return response()->json([
            'correct_count' => $correctCount,
            'score' => $score,
            'saved' => $saved,
            'message' => $saved ? 'Hasil kuis berhasil disimpan.' : 'Skor dihitung, tetapi data kuis atau siswa belum tersedia untuk menyimpan hasil.',
        ]);
    }
}
