<?php

namespace Tests\Feature;

use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LearningAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_passing_each_quiz_saves_completion_and_opens_the_next_section(): void
    {
        $this->seed(\Database\Seeders\LearningQuizSeeder::class);
        $class = DB::table('kelas')->insertGetId(['nama_kelas' => '6B', 'kode_masuk' => '6B'], 'kelas_id');
        $student = Siswa::create(['nama' => 'Bima', 'nisn' => '1234567891', 'kelas_id' => $class, 'kode_masuk' => '6B']);
        $this->withSession(['auth_role' => 'siswa', 'auth_siswa_id' => $student->siswa_id]);

        foreach (['a', 'b', 'c'] as $section) {
            foreach (['materi', 'eksplorasi', 'rangkuman'] as $activity) {
                $this->postJson('/belajar/xp', ['bagian' => $section, 'aktivitas' => $activity])->assertOk();
            }
            $questions = $section === 'a' ? \App\Support\SubtopicTwoQuiz::questions() : \App\Support\SectionQuiz::questions($section);
            $this->postJson('/belajar/kuis/submit', ['bagian' => $section, 'answers' => array_column($questions, 'correct')])->assertOk()->assertJsonPath('passed', true)->assertJsonPath('saved', true);
            $this->postJson('/belajar/xp', ['bagian' => $section, 'aktivitas' => 'kuis'])->assertOk();
            $next = match ($section) { 'a' => '/belajar/b/materi', 'b' => '/belajar/c/materi', 'c' => '/evaluasi-akhir' };
            $this->get($next)->assertOk();
        }
    }

    public function test_sections_and_games_unlock_in_order_for_each_student(): void
    {
        $class = DB::table('kelas')->insertGetId(['nama_kelas' => '6A', 'kode_masuk' => '6A'], 'kelas_id');
        $student = Siswa::create(['nama' => 'Ayu', 'nisn' => '1234567890', 'kelas_id' => $class, 'kode_masuk' => '6A']);
        $this->withSession(['auth_role' => 'siswa', 'auth_siswa_id' => $student->siswa_id]);

        $this->get('/materi')->assertOk()->assertSee('Terkunci');
        $this->get('/belajar/b/materi')->assertRedirect(route('materi.index'));
        $this->get('/belajar/a/materi')->assertOk()->assertSee('Selesaikan semua materi dan kuis');
        $this->get('/evaluasi-akhir')->assertRedirect(route('materi.index'));
        $this->post('/evaluasi-akhir', ['answers' => []])->assertRedirect(route('materi.index'));
        $this->get('/mini-game')->assertOk()->assertSee('Selesaikan semua bagian materi dan kuis');
        $this->get('/mini-game/memory-flip-card')->assertRedirect(route('mini-game'));
        $this->postJson('/mini-game/progres/kelotok', ['state' => []])->assertForbidden();

        foreach (['a' => 6, 'b' => 7, 'c' => 8] as $section => $subtopic) {
            foreach (['materi', 'eksplorasi', 'rangkuman', 'kuis'] as $activity) {
                DB::table('xp_aktivitas')->insert(['siswa_id' => $student->siswa_id, 'subtopik' => $subtopic, 'bagian' => $section, 'aktivitas' => $activity, 'xp_didapat' => 10]);
            }
            if ($section === 'a') {
                $this->get('/belajar/b/materi')->assertOk();
                $this->get('/belajar/c/materi')->assertRedirect(route('materi.index'));
            }
        }

        $this->get('/mini-game')->assertOk()->assertDontSee('Selesaikan semua bagian materi dan kuis');
        $this->get('/mini-game/memory-flip-card')->assertOk();
        $this->get('/evaluasi-akhir')->assertOk();
        $this->post('/evaluasi-akhir', ['answers' => \App\Support\FinalAssessment::answerKey()])->assertRedirect();
        $this->get('/evaluasi-akhir?hasil=1')->assertOk()->assertSee('Selesai')->assertSee('Kerjakan lagi')->assertSee(route('materi.index'));
        $this->get('/materi')->assertOk()->assertDontSee('Terkunci');
    }
}
