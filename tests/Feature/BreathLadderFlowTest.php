<?php

namespace Tests\Feature;

use App\Models\Siswa;
use App\Support\BreathLadderBank;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BreathLadderFlowTest extends TestCase
{
    use RefreshDatabase;

    private function student(): Siswa
    {
        $classId = DB::table('kelas')->insertGetId([
            'nama_kelas' => 'VI A', 'kode_masuk' => 'VIA', 'created_at' => now(), 'updated_at' => now(),
        ], 'kelas_id');
        return Siswa::create(['nisn' => '1000000099', 'nama' => 'Ayu', 'kelas_id' => $classId, 'kode_masuk' => 'VIA', 'password' => 'secret']);
    }

    private function login(Siswa $student): void
    {
        $this->withSession(['auth_role' => 'siswa', 'auth_siswa_id' => $student->siswa_id, 'active_siswa_id' => $student->siswa_id]);
    }

    private function start(string $mode = 'solo', array $extra = []): array
    {
        return $this->postJson('/mini-game/breath-ladder/start', array_merge([
            'mode' => $mode, 'characters' => ['oxy', 'explorer'],
        ], $extra))->assertOk()->json();
    }

    public function test_game_page_requires_student_and_renders_setup_for_authenticated_student(): void
    {
        $this->get('/mini-game/breath-ladder')->assertRedirect();
        $this->login($this->student());
        $this->get('/mini-game/breath-ladder')->assertOk()->assertSeeText('Ular Tangga Pernapasan')->assertSee('Mulai petualangan');
    }

    public function test_bot_answers_only_on_its_turn_and_feedback_can_be_acknowledged(): void
    {
        $this->login($this->student());
        $game = $this->start('multiplayer', ['partner_name' => 'Oxy Bot']);
        $this->assertTrue($game['state']['players'][1]['is_bot']);
        $this->postJson('/mini-game/breath-ladder/action', ['game_id' => $game['game_id'], 'action' => 'bot_answer', 'revision' => 0])->assertStatus(409);
        $state = $game['state'];
        $state['current_player'] = 1;
        $state['players'][1]['position'] = 4;
        $state['pending'] = ['kind' => 'cell', 'cell' => 4, 'ids' => ['A04'], 'index' => 0];
        DB::table('breath_ladder_games')->where('game_id', $game['game_id'])->update(['state' => json_encode($state)]);
        $result = $this->postJson('/mini-game/breath-ladder/action', ['game_id' => $game['game_id'], 'action' => 'bot_answer', 'revision' => 0])->assertOk()->json();
        $this->assertTrue($result['feedback']['correct']);
        $this->assertSame(0, $result['state']['current_player']);
        $this->assertSame(1, $result['state']['last_feedback']['player_index']);
        $this->postJson('/mini-game/breath-ladder/action', ['game_id' => $game['game_id'], 'action' => 'ack', 'revision' => 1])->assertOk()->assertJsonPath('state.last_feedback', null);
    }
    public function test_solo_start_is_persisted_without_xp_award(): void
    {
        $student = $this->student(); $this->login($student);
        $result = $this->start();
        $this->assertSame('solo', $result['state']['mode']);
        $this->assertDatabaseHas('breath_ladder_games', ['game_id' => $result['game_id'], 'siswa_id' => $student->siswa_id, 'status' => 'active']);
        $this->assertDatabaseCount('xp_siswa', 0);
    }

    public function test_restarting_requires_the_active_game_id_and_preserves_completed_history(): void
    {
        $student = $this->student(); $this->login($student);
        $old = $this->start();
        $this->postJson('/mini-game/breath-ladder/start', ['mode' => 'solo', 'characters' => ['oxy', 'explorer']])->assertStatus(409);
        $this->assertDatabaseHas('breath_ladder_games', ['game_id' => $old['game_id'], 'status' => 'active']);
        $finishedId = DB::table('breath_ladder_games')->insertGetId([
            'siswa_id' => $student->siswa_id, 'mode' => 'solo', 'status' => 'completed',
            'state' => json_encode($old['state']), 'report' => '{}', 'created_at' => now(), 'updated_at' => now(),
        ], 'game_id');
        $new = $this->start('solo', ['replace_game_id' => $old['game_id']]);
        $this->assertSame(1, $new['state']['players'][0]['position']);
        $this->assertSame(0, $new['state']['players'][0]['stats']['answered']);
        $this->assertNull($new['state']['pending']);
        $this->assertDatabaseMissing('breath_ladder_games', ['game_id' => $old['game_id']]);
        $this->assertDatabaseHas('breath_ladder_games', ['game_id' => $finishedId, 'status' => 'completed']);
        $this->assertDatabaseCount('xp_siswa', 0);
    }

    public function test_roll_and_answer_update_progress_on_server(): void
    {
        $this->login($this->student()); $game = $this->start();
        $roll = $this->postJson('/mini-game/breath-ladder/action', ['game_id' => $game['game_id'], 'action' => 'roll'])->assertOk()->json();
        $this->assertSame('challenge', $roll['event']['type']);
        $this->assertGreaterThanOrEqual(1, $roll['event']['die']);
        $this->assertLessThanOrEqual(6, $roll['event']['die']);
        $this->postJson('/mini-game/breath-ladder/action', ['game_id' => $game['game_id'], 'action' => 'roll'])->assertStatus(409);
        $id = $roll['state']['pending']['ids'][0];
        $question = BreathLadderBank::all()[$id];
        $answer = in_array($question['type'], ['choice', 'scenario'], true) ? ['value' => $question['correct']] : $question['correct'];
        $result = $this->postJson('/mini-game/breath-ladder/action', ['game_id' => $game['game_id'], 'action' => 'answer', 'question_id' => $id, 'answer' => $answer])->assertOk()->json();
        $this->assertTrue($result['feedback']['correct']);
        $this->assertSame(1, $result['state']['players'][0]['stats']['answered']);
        $this->assertSame(1, $result['state']['players'][0]['stats']['correct']);
        $this->assertNull($result['state']['pending']);
    }

    public function test_picture_activity_uses_existing_answer_validation(): void
    {
        $this->login($this->student()); $game = $this->start();
        $state = $game['state'];
        $state['players'][0]['position'] = 8;
        $state['pending'] = ['kind' => 'cell', 'cell' => 8, 'ids' => ['A08'], 'index' => 0];
        DB::table('breath_ladder_games')->where('game_id', $game['game_id'])->update(['state' => json_encode($state)]);
        $question = BreathLadderBank::publicQuestions()['A08'];
        $this->assertCount(3, $question['picture_activity']['markers']);
        $this->assertArrayNotHasKey('correct', $question);
        $answer = $question['picture_activity']['markers'][1]['value'];
        $result = $this->postJson('/mini-game/breath-ladder/action', ['game_id' => $game['game_id'], 'action' => 'answer', 'question_id' => 'A08', 'answer' => ['value' => $answer]])->assertOk()->json();
        $this->assertTrue($result['feedback']['correct']);
        $this->assertSame(16, $result['state']['players'][0]['position']);
    }

    public function test_versioned_actions_preserve_feedback_and_reject_stale_actions(): void
    {
        $student = $this->student(); $this->login($student); $game = $this->start();
        $roll = $this->postJson('/mini-game/breath-ladder/action', ['game_id' => $game['game_id'], 'action' => 'roll', 'revision' => 0])->assertOk()->json();
        $this->postJson('/mini-game/breath-ladder/action', ['game_id' => $game['game_id'], 'action' => 'roll', 'revision' => 0])->assertStatus(409);
        $id = $roll['state']['pending']['ids'][0]; $q = BreathLadderBank::all()[$id];
        $answer = in_array($q['type'], ['choice', 'scenario'], true) ? ['value' => $q['correct']] : $q['correct'];
        $result = $this->postJson('/mini-game/breath-ladder/action', ['game_id' => $game['game_id'], 'action' => 'answer', 'question_id' => $id, 'answer' => $answer, 'revision' => 1])->assertOk()->json();
        $this->assertSame($id, $result['state']['last_feedback']['question_id']);
        $this->getJson('/mini-game/breath-ladder/state/'.$game['game_id'])->assertOk()->assertJsonPath('state.last_feedback.question_id', $id)->assertJsonPath('state.players.0.stats.answered', 1);
        $this->postJson('/mini-game/breath-ladder/action', ['game_id' => $game['game_id'], 'action' => 'answer', 'question_id' => $id, 'answer' => $answer, 'revision' => 1])->assertStatus(409);
        $this->postJson('/mini-game/breath-ladder/action', ['game_id' => $game['game_id'], 'action' => 'ack', 'revision' => 2])->assertOk()->assertJsonPath('state.last_feedback', null);
        $this->getJson('/mini-game/breath-ladder/state/'.$game['game_id'])->assertJsonPath('state.players.0.stats.answered', 1)->assertJsonPath('state.revision', 3);
    }

    public function test_history_and_state_are_scoped_to_the_logged_in_student(): void
    {
        $first = $this->student(); $this->login($first); $game = $this->start();
        $classId = $first->kelas_id;
        $other = Siswa::create(['nisn' => '1000000088', 'nama' => 'Bima', 'kelas_id' => $classId, 'kode_masuk' => 'VIA', 'password' => 'secret']);
        DB::table('breath_ladder_games')->where('game_id', $game['game_id'])->update(['status' => 'completed', 'report' => json_encode(['players' => []])]);
        $this->getJson('/mini-game/breath-ladder/history')->assertOk()->assertJsonCount(1, 'games');
        $this->login($other);
        $this->getJson('/mini-game/breath-ladder/history')->assertOk()->assertJsonCount(0, 'games');
        $this->getJson('/mini-game/breath-ladder/state/'.$game['game_id'])->assertNotFound();
    }

    public function test_multiplayer_turn_changes_only_after_challenge_is_complete(): void
    {
        $this->login($this->student()); $game = $this->start('multiplayer', ['partner_name' => 'Bima']);
        $roll = $this->postJson('/mini-game/breath-ladder/action', ['game_id' => $game['game_id'], 'action' => 'roll'])->assertOk()->json();
        $id = $roll['state']['pending']['ids'][0]; $q = BreathLadderBank::all()[$id];
        $answer = in_array($q['type'], ['choice', 'scenario'], true) ? ['value' => $q['correct']] : $q['correct'];
        $result = $this->postJson('/mini-game/breath-ladder/action', ['game_id' => $game['game_id'], 'action' => 'answer', 'question_id' => $id, 'answer' => $answer])->assertOk()->json();
        $this->assertSame(1, $result['state']['current_player']);
        $this->assertSame('Bima', $result['state']['players'][1]['name']);
    }

    public function test_final_challenge_requires_four_correct_answers_and_saves_report(): void
    {
        $student = $this->student(); $this->login($student); $game = $this->start();
        $row = DB::table('breath_ladder_games')->where('game_id', $game['game_id'])->first();
        $state = json_decode($row->state, true); $ids = BreathLadderBank::finalSet(0);
        $state['players'][0]['position'] = 40;
        $state['pending'] = ['kind' => 'final', 'cell' => 40, 'ids' => $ids, 'index' => 0, 'correct' => 0];
        DB::table('breath_ladder_games')->where('game_id', $game['game_id'])->update(['state' => json_encode($state)]);
        foreach ($ids as $i => $id) {
            $q = BreathLadderBank::all()[$id];
            $value = $i === 4 ? $q['options'][0] : $q['correct'];
            $result = $this->postJson('/mini-game/breath-ladder/action', ['game_id' => $game['game_id'], 'action' => 'answer', 'question_id' => $id, 'answer' => ['value' => $value]])->assertOk()->json();
        }
        $this->assertSame('completed', $result['state']['status']);
        $this->assertSame(4, $result['feedback']['final_score']);
        $this->assertSame('completed', DB::table('breath_ladder_games')->where('game_id', $game['game_id'])->value('status'));
        $this->assertNotNull(DB::table('breath_ladder_games')->where('game_id', $game['game_id'])->value('report'));
        $this->assertDatabaseCount('xp_siswa', 0);
    }

    #[DataProvider('routeTransfers')]
    public function test_each_snake_and_ladder_transfers_to_its_configured_cell(string $kind, int $from, int $to): void
    {
        $this->login($this->student()); $game = $this->start();
        $row = DB::table('breath_ladder_games')->where('game_id', $game['game_id'])->first();
        $state = json_decode($row->state, true);
        $questionId = BreathLadderBank::forCell($from)[0];
        $state['players'][0]['position'] = $from;
        $state['pending'] = ['kind' => 'cell', 'cell' => $from, 'ids' => [$questionId], 'index' => 0];
        DB::table('breath_ladder_games')->where('game_id', $game['game_id'])->update(['state' => json_encode($state)]);

        $question = BreathLadderBank::all()[$questionId];
        $answer = in_array($question['type'], ['choice', 'scenario'], true) ? ['value' => $question['correct']] : $question['correct'];
        $result = $this->postJson('/mini-game/breath-ladder/action', [
            'game_id' => $game['game_id'], 'action' => 'answer', 'question_id' => $questionId, 'answer' => $answer,
        ])->assertOk()->json();

        $this->assertSame($kind, $result['event']['type']);
        $this->assertSame($from, $result['event']['from']);
        $this->assertSame($to, $result['event']['to']);
        $this->assertSame($to, $result['state']['players'][0]['position']);
    }

    public static function routeTransfers(): array
    {
        return [
            ['ladder', 3, 9], ['ladder', 8, 16], ['ladder', 18, 25], ['ladder', 24, 32], ['ladder', 33, 37],
            ['snake', 12, 7], ['snake', 19, 13], ['snake', 26, 20], ['snake', 34, 29], ['snake', 39, 31],
        ];
    }
}
