<?php

namespace Tests\Feature;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FinalAssessmentFlowTest extends TestCase
{
    use RefreshDatabase;

    private function makeReadyStudent(): Siswa
    {
        $classId = DB::table('kelas')->insertGetId(['nama_kelas' => 'VI A', 'kode_masuk' => 'VIA', 'created_at' => now(), 'updated_at' => now()], 'kelas_id');
        $student = Siswa::create(['nisn' => '1234567890', 'nama' => 'Ayu', 'kelas_id' => $classId, 'kode_masuk' => 'VIA', 'password' => 'secret']);
        foreach (['a' => 6, 'b' => 7, 'c' => 8] as $section => $subtopic) {
            foreach (['materi', 'eksplorasi', 'rangkuman', 'kuis'] as $activity) {
                DB::table('xp_aktivitas')->insert(['siswa_id' => $student->siswa_id, 'subtopik' => $subtopic, 'bagian' => $section, 'aktivitas' => $activity, 'xp_didapat' => 10, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
        return $student;
    }

    private function perfectAnswers(): array
    {
        return [
            'q1' => ['nose'=>'nose','larynx'=>'larynx','trachea'=>'trachea','bronchi'=>'bronchi','bronchioles'=>'bronchioles','lungs'=>'lungs','alveoli'=>'alveoli','diaphragm'=>'diaphragm'],
            'q2' => ['order'=>['nose','larynx','trachea','bronchi','bronchioles','alveoli'],'functions'=>['nose'=>'filter_warm','larynx'=>'epiglottis_voice','trachea_bronchi'=>'airway_and_branch','bronchioles'=>'alveoli','alveoli'=>'exchange','diaphragm'=>'breathing_muscle']],
            'q3' => ['reasons'=>['ventilation'=>'fresh_air','lighting'=>'sunlight','cleanliness'=>'less_dust','materials'=>'safe_materials'],'design'=>['ventilation','lighting','cleanliness','safe_materials']],
            'q4' => ['a'=>'yes_exercise','b'=>['green_route','mask_when_polluted']],
            'q5' => ['a'=>'burning','b'=>'smoke_pollutants','c'=>['compost','sort_recycle']],
        ];
    }

    public function test_student_can_submit_and_see_own_saved_assessment_result(): void
    {
        $student = $this->makeReadyStudent();
        $session = ['auth_role' => 'siswa', 'auth_siswa_id' => $student->siswa_id, 'active_siswa_id' => $student->siswa_id];
        $this->withSession($session)->get('/evaluasi-akhir')->assertOk()->assertSee('Evaluasi Akhir');
        $this->withSession($session)->post('/evaluasi-akhir', ['answers' => $this->perfectAnswers()])->assertRedirect('/evaluasi-akhir');
        $this->assertDatabaseHas('evaluasi_akhir_attempts', ['siswa_id' => $student->siswa_id, 'attempt_number' => 1, 'total_points' => 45, 'final_score' => 100, 'passed' => 1]);
        $this->withSession($session)->get('/evaluasi-akhir')->assertOk()->assertSee('Tuntas — kerja bagus!')->assertSee('45');
    }

    public function test_teacher_dashboard_includes_assessment_results_and_class_summary(): void
    {
        $student = $this->makeReadyStudent();
        DB::table('evaluasi_akhir_attempts')->insert(['siswa_id' => $student->siswa_id, 'chapter' => 'IPAS VI Bab 2: Tarik dan Embuskan', 'attempt_number' => 1, 'answers' => '{}', 'question_points' => '{"q1":0}', 'total_points' => 34, 'final_score' => 76, 'passed' => true, 'submitted_at' => now(), 'created_at' => now(), 'updated_at' => now()]);
        $teacher = User::factory()->create(['role' => 'guru']);
        $this->actingAs($teacher)->get('/dashboard/guru/kuis')->assertOk()->assertSee('Ringkasan Evaluasi Akhir Bab 2')->assertSee('NISN 1234567890')->assertSee('76/100');
    }

    public function test_student_cannot_read_another_students_assessment(): void
    {
        $student = $this->makeReadyStudent();
        $otherClass = DB::table('kelas')->insertGetId(['nama_kelas' => 'VI B', 'kode_masuk' => 'VIB', 'created_at' => now(), 'updated_at' => now()], 'kelas_id');
        $other = Siswa::create(['nisn' => '0987654321', 'nama' => 'Bima', 'kelas_id' => $otherClass, 'kode_masuk' => 'VIB', 'password' => 'secret']);
        DB::table('evaluasi_akhir_attempts')->insert(['siswa_id' => $other->siswa_id, 'chapter' => 'IPAS VI Bab 2: Tarik dan Embuskan', 'attempt_number' => 1, 'answers' => '{}', 'question_points' => '{}', 'total_points' => 45, 'final_score' => 100, 'passed' => true, 'submitted_at' => now(), 'created_at' => now(), 'updated_at' => now()]);
        $this->withSession(['auth_role' => 'siswa', 'auth_siswa_id' => $student->siswa_id])->get('/evaluasi-akhir')->assertOk()->assertDontSee('45 / 45');
    }
}
