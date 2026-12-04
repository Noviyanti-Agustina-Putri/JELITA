<?php

namespace Tests\Feature;

use App\Models\Siswa;
use App\Support\FinalAssessment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LearningRewardsTest extends TestCase
{
    use RefreshDatabase;

    public function test_repeated_quiz_does_not_award_xp_again_and_restart_preserves_game_xp_and_scores(): void
    {
        $class = DB::table('kelas')->insertGetId(['nama_kelas' => '6A', 'kode_masuk' => 'KODE6A'], 'kelas_id');
        $student = Siswa::create(['nisn' => '1234567890', 'nama' => 'Ayu', 'kelas_id' => $class, 'kode_masuk' => 'KODE6A', 'password' => 'secret']);
        $session = ['auth_role' => 'siswa', 'auth_siswa_id' => $student->siswa_id, 'active_siswa_id' => $student->siswa_id];
        $this->withSession($session)->post('/belajar/mulai-ulang')->assertSessionHas('assessment_notice');
        foreach (['materi', 'eksplorasi', 'rangkuman'] as $activity) {
            $this->withSession($session)->postJson('/belajar/xp', ['bagian' => 'a', 'aktivitas' => $activity])->assertJsonPath('awarded', true);
        }
        $this->withSession($session + ['quiz_completed_section' => 'a'])->postJson('/belajar/xp', ['bagian' => 'a', 'aktivitas' => 'kuis'])->assertJsonPath('awarded', true);
        $this->withSession($session + ['quiz_completed_section' => 'a'])->postJson('/belajar/xp', ['bagian' => 'a', 'aktivitas' => 'kuis'])->assertJsonPath('awarded', false)->assertJsonPath('total_xp', 40);
        foreach (['b' => 7, 'c' => 8] as $section => $id) {
            foreach (['materi', 'eksplorasi', 'rangkuman', 'kuis'] as $activity) {
                DB::table('xp_aktivitas')->insert(['siswa_id' => $student->siswa_id, 'subtopik' => $id, 'bagian' => $section, 'aktivitas' => $activity, 'xp_didapat' => 10, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
        DB::table('xp_siswa')->where('siswa_id', $student->siswa_id)->update(['total_xp' => 155]);
        $this->withSession($session)->post('/evaluasi-akhir', ['answers' => FinalAssessment::answerKey()])->assertRedirect();
        $this->withSession($session)->get('/evaluasi-akhir?hasil=1')->assertOk()->assertDontSee('KKM');
        $this->withSession($session)->get('/dashboard/siswa')->assertOk()->assertSee('Penjelajah Hebat')->assertSee('Mulai belajar dari awal');
        $this->withSession($session)->post('/belajar/mulai-ulang')->assertRedirect(route('dashboard.siswa'));
        $this->assertDatabaseHas('xp_siswa', ['siswa_id' => $student->siswa_id, 'total_xp' => 35]);
        $this->assertDatabaseMissing('xp_aktivitas', ['siswa_id' => $student->siswa_id]);
        $this->assertDatabaseHas('evaluasi_akhir_attempts', ['siswa_id' => $student->siswa_id, 'passed' => 1]);
        $this->withSession($session)->postJson('/belajar/xp', ['bagian' => 'a', 'aktivitas' => 'materi'])->assertJsonPath('awarded', true)->assertJsonPath('total_xp', 45);
    }
}
