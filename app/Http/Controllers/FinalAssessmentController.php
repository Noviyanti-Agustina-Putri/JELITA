<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Support\FinalAssessment;
use App\Support\LearningProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use InvalidArgumentException;

class FinalAssessmentController extends Controller
{
    private function student(Request $request): Siswa
    {
        abort_unless($request->session()->get('auth_role') === 'siswa', 403);
        return Siswa::findOrFail((int) $request->session()->get('auth_siswa_id'));
    }

    public function show(Request $request): View|RedirectResponse
    {
        $student = $this->student($request);
        if (!LearningProgress::allComplete($student->siswa_id)) {
            return redirect()->route('materi.index')->with('locked_message', 'Selesaikan semua bagian materi dan kuis untuk membuka evaluasi akhir.');
        }
        $latest = $request->boolean('hasil') && !$request->boolean('ulang')
            ? DB::table('evaluasi_akhir_attempts')->where('siswa_id', $student->siswa_id)->orderByDesc('attempt_number')->first()
            : null;
        return view('evaluasi-akhir', ['siswa' => $student, 'hasil' => $latest, 'questions' => FinalAssessment::questions()]);
    }

    public function submit(Request $request): RedirectResponse
    {
        $student = $this->student($request);
        if (!LearningProgress::allComplete($student->siswa_id)) {
            return redirect()->route('materi.index')->with('locked_message', 'Selesaikan semua bagian materi dan kuis untuk membuka evaluasi akhir.');
        }
        $validated = $request->validate(['answers' => ['required', 'array']]);
        try {
            FinalAssessment::validateAnswers($validated['answers']);
            $result = FinalAssessment::score($validated['answers']);
        } catch (InvalidArgumentException $exception) {
            return back()->withErrors(['answers' => $exception->getMessage()])->withInput();
        }

        DB::transaction(function () use ($student, $validated, $result): void {
            Siswa::whereKey($student->siswa_id)->lockForUpdate()->firstOrFail();
            $attempt = (int) DB::table('evaluasi_akhir_attempts')->where('siswa_id', $student->siswa_id)->lockForUpdate()->max('attempt_number') + 1;
            DB::table('evaluasi_akhir_attempts')->insert([
                'siswa_id' => $student->siswa_id,
                'chapter' => 'IPAS VI Bab 2: Tarik dan Embuskan',
                'attempt_number' => $attempt,
                'answers' => json_encode($validated['answers'], JSON_THROW_ON_ERROR),
                'question_points' => json_encode($result['question_points'], JSON_THROW_ON_ERROR),
                'total_points' => $result['total_points'],
                'final_score' => $result['score'],
                'passed' => $result['passed'],
                'submitted_at' => now(), 'created_at' => now(), 'updated_at' => now(),
            ]);
        });

        return redirect()->route('evaluasi-akhir', ['hasil' => 1])->with('success', 'Jawaban evaluasi berhasil disimpan.');
    }
}
