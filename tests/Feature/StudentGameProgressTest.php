<?php

namespace Tests\Feature;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StudentGameProgressTest extends TestCase
{
    use RefreshDatabase;

    public function test_games_are_scoped_to_logged_in_student_and_visible_to_teacher(): void
    {
        $class = DB::table('kelas')->insertGetId(['nama_kelas' => '6A', 'kode_masuk' => 'KELAS6A'], 'kelas_id');
        $first = Siswa::create(['nama' => 'Ayu', 'nisn' => '1234567890', 'kelas_id' => $class, 'kode_masuk' => 'KELAS6A', 'password' => 'secret']);
        $second = Siswa::create(['nama' => 'Bima', 'nisn' => '0987654321', 'kelas_id' => $class, 'kode_masuk' => 'KELAS6A', 'password' => 'secret']);
        $this->withSession(['auth_role' => 'siswa', 'auth_siswa_id' => $first->siswa_id]);
        $this->postJson('/mini-game/progres/kelotok', ['state' => ['version' => 2, 'completed' => 3]])->assertOk();
        $this->postJson('/mini-game/progres/respiratory-run', ['state' => ['version' => 2, 'chapter' => 1]])->assertOk();
        $this->get('/mini-game/petualangan-kelotok')->assertOk()->assertViewHas('gameProgress', fn ($state) => $state['completed'] === 3);
        $this->get('/dashboard/guru')->assertRedirect();
        $this->flushSession();
        $this->withSession(['auth_role' => 'siswa', 'auth_siswa_id' => $second->siswa_id]);
        $this->get('/mini-game/petualangan-kelotok')->assertOk()->assertViewHas('gameProgress', null);
        $this->postJson('/mini-game/progres/kelotok', ['state' => ['version' => 2, 'completed' => 1]])->assertOk();
        $this->assertDatabaseCount('student_game_progress', 3);
        $this->flushSession();
        $teacher = User::factory()->create(['role' => 'guru']);
        $this->actingAs($teacher)->get('/dashboard/guru')->assertOk()->assertSee('Ayu')->assertSee('Kelotok: 3/5 misi')->assertSee('Respiratory Run: bab 2/3');
        $this->actingAs($teacher)->postJson('/mini-game/progres/kelotok', ['state' => ['version' => 2]])->assertRedirect();
    }
}
