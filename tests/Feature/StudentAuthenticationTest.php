<?php

namespace Tests\Feature;

use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StudentAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_login_and_progress_are_separate(): void
    {
        $classId=DB::table('kelas')->insertGetId(['nama_kelas'=>'6A','kode_masuk'=>'JELITA-6A','created_at'=>now(),'updated_at'=>now()],'kelas_id');
        $this->get('/daftar/siswa')->assertOk()->assertSee('Kode aktivasi')->assertDontSee('Konfirmasi kata sandi');
        $this->post('/daftar/siswa',['nama'=>'Ayu','nisn'=>'1234567890','kelas_id'=>$classId,'kode_masuk'=>'JELITA-6A'])->assertRedirect(route('home'));
        $first=Siswa::where('nisn','1234567890')->firstOrFail();
        $game=$this->postJson('/mini-game/tebak-organ/start')->assertOk()->json();
        $blank=collect($game['slots'])->search(fn($slot)=>$slot['kind']==='blank');
        $this->postJson('/mini-game/tebak-organ/action',['action'=>'save','question_id'=>$game['id'],'entries'=>[$blank=>'A']])->assertOk();
        $this->post('/keluar');
        $this->post('/daftar/siswa',['nama'=>'Bima','nisn'=>'0987654321','kelas_id'=>$classId,'kode_masuk'=>'JELITA-6A'])->assertRedirect(route('home'));
        $this->getJson('/mini-game/tebak-organ/state')->assertNotFound();
        $this->postJson('/mini-game/tebak-organ/start')->assertOk();
        $this->post('/keluar');
        $this->post('/masuk/siswa',['nisn'=>$first->nisn,'kode_masuk'=>'JELITA-6A'])->assertRedirect(route('home'))->assertSessionHas('auth_siswa_id',$first->siswa_id);
        $restored=$this->getJson('/mini-game/tebak-organ/state')->assertOk()->json();
        $this->assertSame($game['id'],$restored['id']); $this->assertSame('A',$restored['slots'][$blank]['value']);
        $this->assertDatabaseCount('tebak_organ_games',2);
    }

    public function test_invalid_code_and_duplicate_nisn_are_rejected(): void
    {
        $classId=DB::table('kelas')->insertGetId(['nama_kelas'=>'6A','kode_masuk'=>'JELITA-6A','created_at'=>now(),'updated_at'=>now()],'kelas_id');
        $data=['nama'=>'Ayu','nisn'=>'1234567890','kelas_id'=>$classId,'kode_masuk'=>'SALAH'];
        $this->post('/daftar/siswa',$data)->assertSessionHasErrors('kode_masuk'); $this->assertDatabaseCount('siswa',0);
        $data['kode_masuk']='JELITA-6A'; $this->post('/daftar/siswa',$data)->assertRedirect(route('home')); $this->post('/keluar');
        $this->post('/daftar/siswa',$data)->assertSessionHasErrors('nisn');
        $this->post('/masuk/siswa',['nisn'=>'1234567890','kode_masuk'=>'SALAH'])->assertSessionHasErrors('nisn');
        $this->post('/masuk/siswa',['nisn'=>'1234567890','kode_masuk'=>'JELITA-6A'])->assertRedirect(route('home'));
    }

    public function test_existing_unactivated_student_can_register_with_matching_details(): void
    {
        $classId=DB::table('kelas')->insertGetId(['nama_kelas'=>'6A','kode_masuk'=>'JELITA-6A','created_at'=>now(),'updated_at'=>now()],'kelas_id');
        $student=Siswa::create(['nama'=>'Ayu','nisn'=>'1234567890','kelas_id'=>$classId,'kode_masuk'=>'OLD']);
        $this->post('/daftar/siswa',['nama'=>'Ayu','nisn'=>'1234567890','kelas_id'=>$classId,'kode_masuk'=>'JELITA-6A'])->assertRedirect(route('home'))->assertSessionHas('auth_siswa_id',$student->siswa_id);
        $this->assertDatabaseCount('siswa',1);
    }
}
