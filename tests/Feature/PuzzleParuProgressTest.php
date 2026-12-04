<?php

namespace Tests\Feature;

use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PuzzleParuProgressTest extends TestCase
{
    use RefreshDatabase;

    private function makeStudent(string $nisn): Siswa
    {
        $classId = DB::table('kelas')->insertGetId([
            'nama_kelas' => 'VI A',
            'kode_masuk' => 'VIA',
            'created_at' => now(),
            'updated_at' => now(),
        ], 'kelas_id');

        return Siswa::create([
            'nisn' => $nisn,
            'nama' => 'Ayu',
            'kelas_id' => $classId,
            'kode_masuk' => 'VIA',
            'password' => 'secret',
        ]);
    }

    private function signIn(Siswa $student): void
    {
        $this->withSession([
            'auth_role' => 'siswa',
            'auth_siswa_id' => $student->siswa_id,
            'active_siswa_id' => $student->siswa_id,
        ]);
    }

    public function test_puzzle_paru_page_renders_original_assets_and_audio_for_student(): void
    {
        $student = $this->makeStudent('2000000001');
        $this->signIn($student);

        $this->get(route('mini-game.puzzle-paru'))
            ->assertOk()
            ->assertSeeText('PUZZLE PARU-PARU')
            ->assertSeeText('Susun Organ, Kenali Pernapasan!')
            ->assertSee('assets/tebak-organ/percabangan-saluran.png')
            ->assertSee('assets/audio/breath-hunter-background.mpeg')
            ->assertSee('img/jelita-logo-display.png')
            ->assertSee('js/puzzle-paru.js');

        $this->get('/mini-game/breath-hunter')
            ->assertRedirect(route('mini-game.puzzle-paru'));
    }

    public function test_level_completion_awards_score_and_xp_once_and_unlocks_sequentially(): void
    {
        $student = $this->makeStudent('2000000002');
        $this->signIn($student);

        // Locked level 2 cannot be completed before level 0
        $this->postJson(route('mini-game.puzzle-paru.progress'), [
            'level' => 2,
            'pieces_placed' => 16,
        ])->assertStatus(409);

        // Wrong piece count for level 0 is rejected
        $this->postJson(route('mini-game.puzzle-paru.progress'), [
            'level' => 0,
            'pieces_placed' => 9,
        ])->assertStatus(422);

        // Complete Level 1 (4 pieces) -> 40 score, 20 XP
        $this->postJson(route('mini-game.puzzle-paru.progress'), [
            'level' => 0,
            'pieces_placed' => 4,
        ])->assertOk()
            ->assertJsonPath('completed', true)
            ->assertJsonPath('awarded', true)
            ->assertJsonPath('score_awarded', 40)
            ->assertJsonPath('xp_awarded', 20)
            ->assertJsonPath('total_xp', 20)
            ->assertJsonPath('progress.level', 1);

        // Replaying Level 1 does not duplicate XP or score
        $this->postJson(route('mini-game.puzzle-paru.progress'), [
            'level' => 0,
            'pieces_placed' => 4,
        ])->assertOk()
            ->assertJsonPath('awarded', false)
            ->assertJsonPath('total_xp', 20)
            ->assertJsonPath('progress.score', 40);

        // Complete Level 2 (9 pieces) and Level 3 (16 pieces)
        $this->postJson(route('mini-game.puzzle-paru.progress'), [
            'level' => 1,
            'pieces_placed' => 9,
        ])->assertOk()
            ->assertJsonPath('awarded', true)
            ->assertJsonPath('total_xp', 50);

        $this->postJson(route('mini-game.puzzle-paru.progress'), [
            'level' => 2,
            'pieces_placed' => 16,
        ])->assertOk()
            ->assertJsonPath('awarded', true)
            ->assertJsonPath('total_xp', 100)
            ->assertJsonPath('progress.score', 290);

        $this->assertDatabaseHas('xp_siswa', [
            'siswa_id' => $student->siswa_id,
            'total_xp' => 100,
            'level' => 2,
        ]);
        $this->assertDatabaseHas('breath_hunter_progress', [
            'siswa_id' => $student->siswa_id,
            'score' => 290,
            'xp_earned' => 100,
        ]);
    }
}
