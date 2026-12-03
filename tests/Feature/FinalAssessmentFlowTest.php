<?php

namespace Tests\Feature;

use App\Models\Siswa;
use App\Models\User;
use App\Support\FinalAssessment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FinalAssessmentFlowTest extends TestCase
{
    use RefreshDatabase;

    private function makeStudent(): Siswa
    {
        $classId = DB::table('kelas')->insertGetId(['nama_kelas' => 'VI A', 'kode_masuk' => 'VIA', 'created_at' => now(), 'updated_at' => now()], 'kelas_id');
        return Siswa::create(['nisn' => '1234567890', 'nama' => 'Ayu', 'kelas_id' => $classId, 'kode_masuk' => 'VIA', 'password' => 'secret']);
    }

    public function test_student_can_open_fifteen_question_assessment_and_see_immediate_result(): void
    {
        $student = $this->makeStudent();
        $session = ['auth_role' => 'siswa', 'auth_siswa_id' => $student->siswa_id, 'active_siswa_id' => $student->siswa_id];
        $this->withSession($session)->get('/evaluasi-akhir')->assertOk()->assertSee('Soal 1 dari 15')->assertSee('SOAL 15');
        $this->withSession($session)->post('/evaluasi-akhir', ['answers' => FinalAssessment::answerKey()])->assertRedirect('/evaluasi-akhir?hasil=1');
        $this->assertDatabaseHas('evaluasi_akhir_attempts', ['siswa_id' => $student->siswa_id, 'attempt_number' => 1, 'total_points' => 15, 'final_score' => 100, 'passed' => 1]);
        $this->withSession($session)->get('/evaluasi-akhir?hasil=1')->assertOk()->assertSee('Tuntas — kerja bagus!')->assertSee('15')->assertSee('100');
    }

    public function test_teacher_dashboard_shows_evaluation_score(): void
    {
        $student = $this->makeStudent();
        DB::table('evaluasi_akhir_attempts')->insert(['siswa_id' => $student->siswa_id, 'chapter' => 'IPAS VI Bab 2: Tarik dan Embuskan', 'attempt_number' => 1, 'answers' => '{}', 'question_points' => '{"q1":1}', 'total_points' => 11, 'final_score' => 73, 'passed' => false, 'submitted_at' => now(), 'created_at' => now(), 'updated_at' => now()]);
        $teacher = User::factory()->create(['role' => 'guru']);
        $this->actingAs($teacher)->get('/dashboard/guru/kuis')->assertOk()->assertSee('Ringkasan Evaluasi Akhir Bab 2')->assertSee('NISN 1234567890')->assertSee('11/15')->assertSee('73/100');
    }

    public function test_student_cannot_read_another_students_assessment(): void
    {
        $student = $this->makeStudent();
        $otherClass = DB::table('kelas')->insertGetId(['nama_kelas' => 'VI B', 'kode_masuk' => 'VIB', 'created_at' => now(), 'updated_at' => now()], 'kelas_id');
        $other = Siswa::create(['nisn' => '0987654321', 'nama' => 'Bima', 'kelas_id' => $otherClass, 'kode_masuk' => 'VIB', 'password' => 'secret']);
        DB::table('evaluasi_akhir_attempts')->insert(['siswa_id' => $other->siswa_id, 'chapter' => 'IPAS VI Bab 2: Tarik dan Embuskan', 'attempt_number' => 1, 'answers' => '{}', 'question_points' => '{}', 'total_points' => 15, 'final_score' => 100, 'passed' => true, 'submitted_at' => now(), 'created_at' => now(), 'updated_at' => now()]);
        $this->withSession(['auth_role' => 'siswa', 'auth_siswa_id' => $student->siswa_id])->get('/evaluasi-akhir')->assertOk()->assertDontSee('100 / 100');
    }
}
