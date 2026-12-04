<?php

namespace Tests\Feature;

use App\Models\Siswa;
use App\Models\User;
use Database\Seeders\LearningQuizSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
use ZipArchive;

class AssessmentExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_export_contains_only_selected_class_and_all_attempts(): void
    {
        $this->seed(LearningQuizSeeder::class);
        $class = DB::table('kelas')->insertGetId(['nama_kelas' => '6A', 'kode_masuk' => 'KODE6A'], 'kelas_id');
        $otherClass = DB::table('kelas')->insertGetId(['nama_kelas' => '6B', 'kode_masuk' => 'KODE6B'], 'kelas_id');
        $student = Siswa::create(['nisn' => '0123456789', 'nama' => 'Ayu', 'kelas_id' => $class, 'kode_masuk' => 'KODE6A']);
        $other = Siswa::create(['nisn' => '0987654321', 'nama' => 'Bima', 'kelas_id' => $otherClass, 'kode_masuk' => 'KODE6B']);
        foreach ([$student, $other] as $person) {
            foreach ([1, 2] as $number) DB::table('evaluasi_akhir_attempts')->insert(['siswa_id' => $person->siswa_id, 'chapter' => 'Bab 2', 'attempt_number' => $number, 'answers' => '{}', 'question_points' => '{}', 'total_points' => 10 + $number, 'final_score' => 60 + 10 * $number, 'passed' => $number === 2, 'submitted_at' => now(), 'created_at' => now(), 'updated_at' => now()]);
        }
        $quiz = DB::table('kuis')->value('kuis_id');
        foreach ([40, 80] as $score) DB::table('percobaan_kuis')->insert(['siswa_id' => $student->siswa_id, 'kuis_id' => $quiz, 'nilai' => $score, 'selesai_pada' => now()]);
        $response = $this->actingAs(User::factory()->create(['role' => 'guru']))->get('/dashboard/guru/evaluasi/export?kelas_id='.$class)->assertOk();
        $path = tempnam(sys_get_temp_dir(), 'jelita-export-test-');
        file_put_contents($path, $response->streamedContent());
        $zip = new ZipArchive();
        try {
            $this->assertTrue($zip->open($path));
            $latest = $zip->getFromName('xl/worksheets/sheet2.xml');
            $history = $zip->getFromName('xl/worksheets/sheet3.xml');
            $quizzes = $zip->getFromName('xl/worksheets/sheet4.xml');
            $this->assertStringContainsString('0123456789', $latest);
            $this->assertStringNotContainsString('Bima', $history);
            $this->assertSame(2, substr_count($history, 'Ayu'));
            $this->assertSame(2, substr_count($quizzes, 'Ayu'));
            $this->assertStringContainsString('Belum tuntas', $history);
            $this->assertStringContainsString('Tuntas', $history);
        } finally { $zip->close(); unlink($path); }
    }
}
