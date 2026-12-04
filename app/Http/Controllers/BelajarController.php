<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Support\LearningSections;
use App\Support\LearningProgress;
use App\Support\SubtopicTwoQuiz;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BelajarController extends Controller
{
    private const QUIZ_PASSING_SCORE = 75;

    public function show(?string $bagian = null, ?string $aktivitas = null): View|RedirectResponse
    {
        if ($bagian === null && $aktivitas === null) {
            return view('belajar-pendahuluan');
        }

        if ($aktivitas === 'evaluasi') {
            return redirect()->route('evaluasi-akhir');
        }

        $bagian ??= 'a';
        $aktivitas ??= 'materi';
        $sections = LearningSections::all();
        $sectionKey = ctype_digit($bagian)
            ? (LearningSections::legacyAliases()[(int) $bagian] ?? 'a')
            : $bagian;
        abort_unless(isset($sections[$sectionKey]), 404);

        $studentId = session('auth_siswa_id');
        $student = Siswa::findOrFail($studentId);
        if (!LearningProgress::sectionUnlocked($student->siswa_id, $sectionKey)) {
            return redirect()->route('materi.index')->with('locked_message', 'Selesaikan bagian sebelumnya untuk membuka materi ini.');
        }
        if ($student->exists) {
            session(['active_siswa_id' => $student->siswa_id]);
        }

        $allowedActivities = ['materi', 'eksplorasi', 'rangkuman', 'kuis'];
        $completedActivities = $student->exists
            ? LearningProgress::completedActivities($student->siswa_id, $sectionKey)
            : [];
        $unlockedThrough = 0;
        foreach (array_slice($allowedActivities, 1, 3) as $index => $nextActivity) {
            if (!in_array($allowedActivities[$index], $completedActivities, true)) {
                break;
            }
            $unlockedThrough = $index + 1;
        }
        $requestedActivity = in_array($aktivitas, $allowedActivities, true) ? $aktivitas : 'materi';
        if (array_search($requestedActivity, $allowedActivities, true) > $unlockedThrough) {
            $requestedActivity = $allowedActivities[$unlockedThrough];
        }
        return view('belajar', [
            'bagian' => $sectionKey,
            'sections' => $sections,
            'sectionUnlocked' => collect(array_keys($sections))->mapWithKeys(fn ($key) => [$key => LearningProgress::sectionUnlocked($student->siswa_id, $key)])->all(),
            'evaluationUnlocked' => LearningProgress::allComplete($student->siswa_id),
            'unlockedThrough' => $unlockedThrough,
            'aktivitas' => $requestedActivity,
            'siswa' => $student,
            'totalXp' => $student->exists
                ? (int) (DB::table('xp_siswa')->where('siswa_id', $student->siswa_id)->value('total_xp') ?? 0)
                : 0,
        ]);
    }

    public function awardXp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'bagian' => ['required', 'in:a,b,c'],
            'aktivitas' => ['required', 'in:materi,eksplorasi,rangkuman,kuis'],
        ], [
            'bagian.required' => 'Bagian wajib diisi.',
            'bagian.in' => 'Bagian tidak valid.',
            'aktivitas.required' => 'Aktivitas wajib diisi.',
            'aktivitas.in' => 'Aktivitas tidak valid.',
        ]);

        $studentId = session('auth_siswa_id');
        $student = $studentId ? Siswa::whereKey($studentId)->first() : null;
        if (!$student) {
            return response()->json([
                'awarded' => false,
                'xp' => 0,
                'total_xp' => 0,
                'message' => 'Data siswa belum tersedia, jadi XP belum dapat disimpan.',
            ]);
        }

        $points = 10;
        if (!LearningProgress::sectionUnlocked($student->siswa_id, $validated['bagian'])) {
            return response()->json(['message' => 'Selesaikan bagian sebelumnya terlebih dahulu.'], 403);
        }
        $awarded = false;
        $section = LearningSections::all()[$validated['bagian']];
        $activityOrder = ['materi', 'eksplorasi', 'rangkuman', 'kuis'];
        $requiredActivities = array_slice($activityOrder, 0, array_search($validated['aktivitas'], $activityOrder, true));
        $completedActivities = LearningProgress::completedActivities($student->siswa_id, $validated['bagian']);
        if (array_diff($requiredActivities, $completedActivities) !== []) {
            return response()->json([
                'awarded' => false, 'xp' => 0,
                'total_xp' => (int) (DB::table('xp_siswa')->where('siswa_id', $student->siswa_id)->value('total_xp') ?? 0),
                'message' => 'Selesaikan aktivitas sebelumnya terlebih dahulu.',
            ], 409);
        }
        if ($validated['aktivitas'] === 'kuis' && session('quiz_completed_section') !== $validated['bagian']) {
            return response()->json([
                'awarded' => false, 'xp' => 0,
                'total_xp' => (int) (DB::table('xp_siswa')->where('siswa_id', $student->siswa_id)->value('total_xp') ?? 0),
                'message' => 'Selesaikan kuis pada bagian ini terlebih dahulu.',
            ], 409);
        }
        $legacyActivities = DB::table('xp_aktivitas')->where('siswa_id', $student->siswa_id)
            ->whereIn('subtopik', LearningSections::legacySources($validated['bagian']))
            ->pluck('aktivitas')->all();
        if (in_array($validated['aktivitas'], $legacyActivities, true)) {
            if ($validated['aktivitas'] === 'kuis') {
                $request->session()->forget('quiz_completed_section');
            }
            return response()->json([
                'awarded' => false, 'xp' => 0,
                'total_xp' => (int) (DB::table('xp_siswa')->where('siswa_id', $student->siswa_id)->value('total_xp') ?? 0),
                'message' => 'XP tahap ini sudah tercatat di riwayat belajar sebelumnya.',
            ]);
        }
        $totalXp = DB::transaction(function () use ($student, $validated, $section, $points, &$awarded) {
            Siswa::whereKey($student->siswa_id)->lockForUpdate()->firstOrFail();
            $inserted = DB::table('xp_aktivitas')->insertOrIgnore([
                'siswa_id' => $student->siswa_id,
                // New stable section IDs are 6–8; legacy rows 1–5 remain unchanged.
                'subtopik' => $section['storage_id'],
                'bagian' => $validated['bagian'],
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
        if ($validated['aktivitas'] === 'kuis') {
            $request->session()->forget('quiz_completed_section');
        }

        return response()->json([
            'awarded' => $awarded,
            'xp' => $awarded ? $points : 0,
            'total_xp' => $totalXp,
            'message' => $awarded ? "Keren! Kamu mendapat {$points} XP." : 'XP untuk tahap ini sudah pernah diberikan.',
        ]);
    }

    public function restartLearning(Request $request): RedirectResponse
    {
        $studentId = (int) $request->session()->get('auth_siswa_id');
        $result = DB::transaction(function () use ($studentId) {
            Siswa::whereKey($studentId)->lockForUpdate()->firstOrFail();
            foreach (array_keys(LearningSections::all()) as $section) {
                if (array_diff(['materi', 'eksplorasi', 'rangkuman', 'kuis'], LearningProgress::completedActivities($studentId, $section))) return 'incomplete';
            }
            $latest = DB::table('evaluasi_akhir_attempts')->where('siswa_id', $studentId)->orderByDesc('attempt_number')->first();
            if (! $latest || ! $latest->passed) return 'incomplete';
            $learningRows = DB::table('xp_aktivitas')->where('siswa_id', $studentId)->whereIn('subtopik', range(1, 8))->whereIn('aktivitas', ['materi', 'eksplorasi', 'rangkuman', 'kuis']);
            $earned = (int) (clone $learningRows)->sum('xp_didapat');
            $xp = DB::table('xp_siswa')->where('siswa_id', $studentId)->lockForUpdate()->first();
            if (! $xp || (int) $xp->total_xp < $earned) return 'inconsistent';
            $remaining = (int) $xp->total_xp - $earned;
            $learningRows->delete();
            DB::table('xp_siswa')->where('siswa_id', $studentId)->update(['total_xp' => $remaining, 'level' => intdiv($remaining, 100) + 1, 'updated_at' => now()]);
            return 'ok';
        });
        if ($result !== 'ok') return back()->with('assessment_notice', $result === 'incomplete' ? 'Selesaikan semua materi dan evaluasi terlebih dahulu.' : 'XP belum dapat diatur ulang. Hubungi guru untuk memeriksa data.');
        $request->session()->forget('quiz_completed_section');
        return redirect()->route('dashboard.siswa')->with('assessment_notice', 'Progres dan XP materi diatur ulang. Nilai dan XP permainan tetap tersimpan.');
    }

    public function submitSectionQuiz(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'bagian' => ['required', 'in:a,b,c'],
            'answers' => ['required', 'array', 'size:5'],
            'answers.*' => ['required', 'string', 'max:160'],
        ]);
        if (!array_is_list($validated['answers'])) {
            return response()->json(['message' => 'Urutan jawaban kuis tidak valid.'], 422);
        }

        if (!LearningProgress::sectionUnlocked((int) session('auth_siswa_id'), $validated['bagian']) || array_diff(['materi', 'eksplorasi', 'rangkuman'], LearningProgress::completedActivities((int) session('auth_siswa_id'), $validated['bagian'])) !== []) {
            return response()->json(['message' => 'Selesaikan aktivitas sebelumnya terlebih dahulu.'], 403);
        }

        if ($validated['bagian'] === 'a') {
            $request->merge(['subtopik' => 2]);
            return $this->submitQuiz($request);
        }

        $questions = \App\Support\SectionQuiz::questions($validated['bagian']);
        try {
            $result = \App\Support\SectionQuiz::score($validated['bagian'], array_values($validated['answers']));
        } catch (\InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }
        $studentId = session('auth_siswa_id');
        $student = $studentId ? Siswa::whereKey($studentId)->first() : null;
        $saved = false;
        if ($student) {
            $section = LearningSections::all()[$validated['bagian']];
            $quizTitle = 'Kuis Bagian '.strtoupper($validated['bagian']).': '.$section['title'];
            $topic = DB::table('topik')->where('urutan_topik', 1)->first();
            $quiz = $topic ? DB::table('kuis')->where('topik_id', $topic->topik_id)->where('judul', $quizTitle)->first() : null;
            $storedQuestions = $quiz ? DB::table('pertanyaan_kuis')->where('kuis_id', $quiz->kuis_id)->orderBy('pertanyaan_id')->get() : collect();
            $answersToSave = [];
            $matches = $storedQuestions->count() === count($questions);
            if ($matches) {
                foreach ($questions as $index => $expected) {
                    $stored = $storedQuestions[$index];
                    $options = DB::table('opsi_kuis')->where('pertanyaan_id', $stored->pertanyaan_id)->get();
                    $optionTexts = $options->pluck('teks_opsi')->all();
                    $expectedTexts = $expected['options'];
                    sort($optionTexts);
                    sort($expectedTexts);
                    $selected = $options->firstWhere('teks_opsi', $validated['answers'][$index]);
                    $correct = $options->firstWhere('is_correct', 1);
                    if ($stored->teks_pertanyaan !== $expected['question'] || $stored->tipe_pertanyaan !== 'pilihan_ganda'
                        || $optionTexts !== $expectedTexts || $options->where('is_correct', 1)->count() !== 1
                        || !$selected || !$correct || $correct->teks_opsi !== $expected['correct']) {
                        $matches = false;
                        break;
                    }
                    $answersToSave[] = ['pertanyaan_id' => $stored->pertanyaan_id, 'opsi_id' => $selected->opsi_id, 'is_correct' => (bool) $selected->is_correct];
                }
            }
            if ($matches) {
                $result['correct_count'] = collect($answersToSave)->where('is_correct', true)->count();
                $result['score'] = (int) round($result['correct_count'] / count($questions) * 100);
                DB::transaction(function () use ($student, $quiz, $result, $answersToSave): void {
                    $attemptId = DB::table('percobaan_kuis')->insertGetId([
                        'kuis_id' => $quiz->kuis_id, 'siswa_id' => $student->siswa_id,
                        'nilai' => $result['score'], 'dimulai_pada' => now(), 'selesai_pada' => now(),
                    ], 'percobaan_id');
                    foreach ($answersToSave as $answer) {
                        DB::table('jawaban_kuis')->insert([
                            'percobaan_id' => $attemptId, 'pertanyaan_id' => $answer['pertanyaan_id'],
                            'opsi_id' => $answer['opsi_id'], 'is_correct' => $answer['is_correct'],
                            'created_at' => now(), 'updated_at' => now(),
                        ]);
                    }
                });
                $saved = true;
            }
        }

        $passed = $saved && $result['score'] >= self::QUIZ_PASSING_SCORE;
        if ($passed) {
            $request->session()->put('quiz_completed_section', $validated['bagian']);
        } else {
            $request->session()->forget('quiz_completed_section');
        }

        return response()->json([
            'correct_count' => $result['correct_count'],
            'score' => $result['score'],
            'passed' => $passed,
            'saved' => $saved,
            'message' => $saved ? 'Hasil kuis berhasil disimpan.' : 'Skor dihitung, tetapi kuis bagian ini belum dikonfigurasi dengan pertanyaan tersimpan yang cocok.',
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
        $studentId = session('auth_siswa_id');
        $student = $studentId ? Siswa::whereKey($studentId)->first() : null;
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

        $passed = $saved && $score >= self::QUIZ_PASSING_SCORE;
        if ($passed) {
            $request->session()->put('quiz_completed_section', 'a');
        } else {
            $request->session()->forget('quiz_completed_section');
        }

        return response()->json([
            'correct_count' => $correctCount,
            'score' => $score,
            'passed' => $passed,
            'saved' => $saved,
            'message' => $saved ? 'Hasil kuis berhasil disimpan.' : 'Skor dihitung, tetapi data kuis atau siswa belum tersedia untuk menyimpan hasil.',
        ]);
    }
}
