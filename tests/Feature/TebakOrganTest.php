<?php

namespace Tests\Feature;

use App\Models\Siswa;
use App\Support\TebakOrganBank;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TebakOrganTest extends TestCase
{
    use RefreshDatabase;

    private function loginStudent(): void
    {
        $kelas=DB::table('kelas')->insertGetId(['nama_kelas'=>'VI A','kode_masuk'=>'VIA','created_at'=>now(),'updated_at'=>now()],'kelas_id');
        $student=Siswa::create(['nisn'=>'1000000099','nama'=>'Ayu','kelas_id'=>$kelas,'kode_masuk'=>'VIA','password'=>'secret']);
        $this->withSession(['auth_role'=>'siswa','auth_siswa_id'=>$student->siswa_id,'active_siswa_id'=>$student->siswa_id]);
    }

    public function test_patterns_have_valid_clues_and_blanks_and_vary(): void
    {
        $seen=[]; $bank=TebakOrganBank::all();
        for($i=0;$i<50;$i++) {
            $state=TebakOrganBank::newState(); $this->assertCount(9,$state['questions']);
            foreach($state['questions'] as $q) {
                $answer=$bank[$q['id']]['answer']; $seen[$q['id']][implode(',',$q['clues'])]=true;
                $this->assertGreaterThanOrEqual(2,count($q['clues'])); $this->assertNotEmpty($q['blanks']);
                $letterCount = strlen(str_replace(['-', ' '], '', $answer));
                $this->assertSame($letterCount >= 9 ? 3 : 2, count($q['clues']));
                $this->assertGreaterThan(count($q['clues']), count($q['blanks']));
                $this->assertEmpty(array_intersect($q['clues'],$q['blanks']));
                foreach(array_merge($q['clues'],$q['blanks']) as $pos) $this->assertTrue(isset($answer[$pos]) && ctype_alpha($answer[$pos]));
                $this->assertSame(strlen(str_replace(['-',' '],'',$answer)),count($q['clues'])+count($q['blanks']));
            }
        }
        foreach($seen as $patterns) $this->assertGreaterThan(1,count($patterns));
    }

    public function test_all_organs_can_be_completed_and_summary_restored(): void
    {
        $this->loginStudent(); $current=$this->postJson('/mini-game/tebak-organ/start')->assertOk()->json();
        for ($i=0;$i<9;$i++) {
            $answer=TebakOrganBank::all()[$current['id']]['answer']; $letters=[];
            foreach($current['slots'] as $pos=>$slot) if($slot['kind']==='blank') $letters[$pos]=$answer[$pos];
            $this->postJson('/mini-game/tebak-organ/action',['action'=>'check','question_id'=>$current['id'],'entries'=>$letters])->assertOk()->assertJsonPath('solved',true);
            $current=$this->postJson('/mini-game/tebak-organ/action',['action'=>'next','question_id'=>$current['id']])->assertOk()->json();
        }
        $this->assertTrue($current['completed']); $this->assertCount(9,$current['summary']);
        $this->getJson('/mini-game/tebak-organ/state')->assertOk()->assertJsonPath('completed',true);
    }
    public function test_game_saves_letters_hints_and_checks_full_answer(): void
    {
        $this->loginStudent();
        $this->get('/mini-game/tebak-organ')->assertOk()->assertSee('Tebak Organ');
        $start=$this->postJson('/mini-game/tebak-organ/start')->assertOk()->json();
        $this->assertNull($start['answer']); $blank=array_keys(array_filter($start['slots'],fn($slot)=>$slot['kind']==='blank'));
        $this->postJson('/mini-game/tebak-organ/action',['action'=>'save','question_id'=>$start['id'],'entries'=>[$blank[0]=>'Z']])->assertOk();
        $resumed=$this->getJson('/mini-game/tebak-organ/state')->assertOk()->json();
        $this->assertSame('Z',$resumed['slots'][$blank[0]]['value']);
        $this->postJson('/mini-game/tebak-organ/action',['action'=>'save','question_id'=>$start['id'],'entries'=>array_fill_keys($blank,'')])->assertOk();
        $cleared=$this->getJson('/mini-game/tebak-organ/state')->assertOk()->json();
        foreach ($blank as $pos) $this->assertSame('', $cleared['slots'][$pos]['value']);
        foreach ($start['slots'] as $pos=>$slot) if ($slot['kind']==='clue') $this->assertSame($slot, $cleared['slots'][$pos]);
        $this->assertSame(array_column($start['slots'],'kind'),array_column($resumed['slots'],'kind'));
        $hint=$this->postJson('/mini-game/tebak-organ/action',['action'=>'hint','question_id'=>$start['id']])->assertOk()->json();$this->assertCount(1,$hint['hints']);
        $wrong=$this->postJson('/mini-game/tebak-organ/action',['action'=>'check','question_id'=>$start['id'],'entries'=>array_fill_keys($blank,'Z')])->assertOk()->json();$this->assertFalse($wrong['solved']);
        $answer=TebakOrganBank::all()[$start['id']]['answer'];$letters=[];foreach($blank as $pos) $letters[$pos]=$answer[$pos];
        $correct=$this->postJson('/mini-game/tebak-organ/action',['action'=>'check','question_id'=>$start['id'],'entries'=>$letters])->assertOk()->json();$this->assertTrue($correct['solved']);$this->assertSame($answer,$correct['answer']);
        $this->postJson('/mini-game/tebak-organ/action',['action'=>'next','question_id'=>$start['id']])->assertOk()->assertJsonPath('index',1);
    }
}
