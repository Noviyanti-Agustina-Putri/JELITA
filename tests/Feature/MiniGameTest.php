<?php

namespace Tests\Feature;

use Tests\TestCase;

class MiniGameTest extends TestCase
{
    public function test_homepage_is_public_and_mini_game_requires_student_role(): void
    {
        $this->get('/')->assertOk()->assertSee('Pilih Peran Anda');
        $this->get('/mini-game')->assertRedirect(route('auth.pilih'));

        $this->withSession(['auth_role' => 'siswa', 'auth_siswa_id' => 1])->get('/mini-game')
            ->assertOk()
            ->assertSeeText('Pilih Permainan')
            ->assertSeeText('JELITA: Respiratory Run')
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
        $this->assertFalse(app('router')->getRoutes()->hasNamedRoute('mini-game.progress.save'));
    }
}
