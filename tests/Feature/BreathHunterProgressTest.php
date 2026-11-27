<?php

namespace Tests\Feature;

use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BreathHunterProgressTest extends TestCase
{
    use RefreshDatabase;

    private function makeStudent(string $nisn): Siswa
    {
        $classId = DB::table('kelas')->insertGetId([
            'nama_kelas' => 'VI A', 'kode_masuk' => 'VIA', 'created_at' => now(), 'updated_at' => now(),
        ], 'kelas_id');

        return Siswa::create([
            'nisn' => $nisn, 'nama' => 'Ayu', 'kelas_id' => $classId, 'kode_masuk' => 'VIA', 'password' => 'secret',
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

    public function test_correct_evidence_is_saved_and_rewards_are_not_duplicated(): void
    {
        $student = $this->makeStudent('1000000001');
        $this->signIn($student);

        $payload = ['level' => 0, 'evidence' => 'smoke', 'answer' => 'a'];
        $this->postJson('/mini-game/breath-hunter/progress', $payload)
            ->assertOk()->assertJsonPath('correct', true)->assertJsonPath('awarded', true)
            ->assertJsonPath('progress.score', 10)->assertJsonPath('progress.xp', 5)->assertJsonPath('total_xp', 5);

        $this->postJson('/mini-game/breath-hunter/progress', $payload)
            ->assertOk()->assertJsonPath('awarded', false)->assertJsonPath('progress.score', 10)->assertJsonPath('total_xp', 5);

        $this->postJson('/mini-game/breath-hunter/progress', ['level' => 0, 'evidence' => 'burn', 'answer' => 'a'])
            ->assertOk()->assertJsonPath('correct', false);

        $this->assertDatabaseCount('breath_hunter_progress', 1);
        $this->assertDatabaseHas('xp_siswa', ['siswa_id' => $student->siswa_id, 'total_xp' => 5]);
    }

    public function test_level_bonus_and_unlock_are_awarded_once(): void
    {
        $student = $this->makeStudent('1000000002');
        $this->signIn($student);
        $evidence = [
            ['smoke', 'a'], ['burn', 'b'], ['window', 'a'], ['plant', 'b'], ['bin', 'c'],
        ];

        foreach ($evidence as [$id, $answer]) {
            $this->postJson('/mini-game/breath-hunter/progress', ['level' => 0, 'evidence' => $id, 'answer' => $answer])
                ->assertOk()->assertJsonPath('correct', true);
        }

        $this->assertDatabaseHas('breath_hunter_progress', [
            'siswa_id' => $student->siswa_id,
            'score' => 80,
            'xp_earned' => 40,
            'current_level' => 1,
        ]);
        $this->assertDatabaseHas('xp_siswa', ['siswa_id' => $student->siswa_id, 'total_xp' => 40]);

        $this->postJson('/mini-game/breath-hunter/progress', ['level' => 2, 'evidence' => 'class', 'answer' => 'b'])
            ->assertStatus(409);
    }

    public function test_student_progress_is_isolated_and_game_page_requires_student_session(): void
    {
        $student = $this->makeStudent('1000000003');
        $other = $this->makeStudent('1000000004');
        $this->signIn($student);
        $this->get('/mini-game/breath-hunter')->assertOk()->assertSee('Breath Hunter');
        $this->postJson('/mini-game/breath-hunter/progress', ['level' => 0, 'evidence' => 'smoke', 'answer' => 'a'])->assertOk();

        $this->withSession([
            'auth_role' => 'siswa', 'auth_siswa_id' => $other->siswa_id, 'active_siswa_id' => $other->siswa_id,
        ])->get('/mini-game/breath-hunter')->assertOk()->assertSee('0/5');
        $this->assertDatabaseMissing('breath_hunter_progress', ['siswa_id' => $other->siswa_id]);
    }
}
