<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

class MiniGameTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $class = DB::table('kelas')->insertGetId(['nama_kelas' => '6A', 'kode_masuk' => 'KELAS6A'], 'kelas_id');
        DB::table('siswa')->insert(['siswa_id' => 1, 'nisn' => '1234567890', 'nama' => 'Siswa Uji', 'kelas_id' => $class, 'kode_masuk' => 'KELAS6A']);
    }
    public function test_homepage_is_public_and_mini_game_requires_student_role(): void
    {
        $this->get('/')->assertOk()->assertSee('Pilih Peran Anda');
        $this->get('/mini-game')->assertRedirect(route('auth.pilih'));

        $this->withSession(['auth_role' => 'siswa', 'auth_siswa_id' => 1])->get('/mini-game')
            ->assertOk()
            ->assertSeeText('Pilih Permainan')
            ->assertSeeText('BUKAH!')
            ->assertSeeText('Puzzle Paru-Paru')
            ->assertSeeText('Memory Flip Card')
            ->assertDontSeeText('NISN')
            ->assertDontSeeText('Kode siswa');
    }

    public function test_learning_pages_require_student_role(): void
    {
        $this->get('/materi')->assertRedirect(route('auth.pilih'));
        $this->get('/belajar/a/materi')->assertRedirect(route('auth.pilih'));

        $session = ['auth_role' => 'siswa', 'auth_siswa_id' => 1];
        $this->withSession($session)->get('/materi')->assertOk();
        $this->withSession($session)->get('/belajar')->assertOk();
        $this->withSession($session)->get('/belajar/a/materi')
            ->assertOk()
            ->assertSee('js/belajar.js')
            ->assertSee('models/lung-anatomy-3d-model.glb');
        $this->withSession($session)->get('/belajar/a/kuis')->assertOk();
    }

    public function test_quiz_can_be_submitted_without_a_student_account(): void
    {
        $answers = array_column(\App\Support\SubtopicTwoQuiz::questions(), 'correct');

        $this->withSession(['auth_role' => 'siswa', 'auth_siswa_id' => 1])
            ->postJson('/belajar/kuis/submit', ['bagian' => 'a', 'answers' => $answers])
            ->assertOk()
            ->assertJsonPath('score', 100)
            ->assertJsonPath('saved', false);
    }

    public function test_mini_game_uses_local_progress_and_pointer_drag_without_server_login_routes(): void
    {
        $javascript = file_get_contents(public_path('js/mini-game-v2.js'));
        $this->assertNotFalse($javascript);
        $this->assertStringContainsString("jelita:mini-game:paru-paruku:v1", $javascript);
        $this->assertStringContainsString('localStorage.setItem', $javascript);
        $this->assertStringContainsString('awardOnce', $javascript);
        $this->assertStringContainsString('setPointerCapture', $javascript);
        $this->assertStringContainsString('pointercancel', $javascript);
        $this->assertStringContainsString('releasePointerCapture', $javascript);
        $this->assertStringContainsString('experiments: { 1:', $javascript);
        $this->assertStringContainsString('last_saved_stage', $javascript);
        $this->assertStringContainsString('allDone', $javascript);
        $this->assertStringNotContainsString('Selesaikan eksperimen secara berurutan', $javascript);
        $this->assertStringContainsString('experimentSelectScreen', $javascript);
        $this->assertFileExists(public_path('models/lung-anatomy-3d-model.glb'));

        $this->withSession(['auth_role' => 'siswa', 'auth_siswa_id' => 1])->get('/mini-game')
            ->assertOk()
            ->assertSeeText('Pilih Permainan')
            ->assertSeeText('Memory Flip Card')
            ->assertSee('img/respiratory-run-thumbnail.webp');

        $this->assertStringContainsString("['-.18 .84 .155'", $javascript);
        $this->assertStringContainsString('airflow-route-anchor', $javascript);
        $this->assertStringContainsString('anatomy-organ-hotspot', $javascript);

        $this->assertFalse(app('router')->getRoutes()->hasNamedRoute('mini-game.login'));
        $this->assertTrue(app('router')->getRoutes()->hasNamedRoute('mini-game.progress.save'));
    }

    public function test_bukah_homepage_renders_wetland_redesign_and_preserves_controls(): void
    {
        $this->withSession(['auth_role' => 'siswa', 'auth_siswa_id' => 1])
            ->get(route('mini-game.respiratory-run'))
            ->assertOk()
            ->assertSeeText('BUKAH!')
            ->assertSeeText('MISI MENYELAMATKAN UDARA BERSIH')
            ->assertSeeText('Berlarilah, hindari bahaya, dan selamatkan pernapasanmu!')
            ->assertSeeText('Mulai Petualangan')
            ->assertSeeText('Lanjutkan Perjalanan')
            ->assertSeeText('Cara Bermain')
            ->assertSeeText('Hutan Rawa')
            ->assertSeeText('Sungai Kalimantan')
            ->assertSee('img/jelita-logo-display.png')
            ->assertSee('img/bukah-mascot.jpg')
            ->assertSee('css/bukah-home.css')
            ->assertSee('id="startButton"', false)
            ->assertSee('id="continueSaved"', false)
            ->assertSee('id="howButton"', false)
            ->assertSee('id="boyCharacterPreview"', false)
            ->assertSee('id="girlCharacterPreview"', false);
    }
}
