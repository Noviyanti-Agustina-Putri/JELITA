<?php

namespace Tests\Feature;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
use ZipArchive;

class TeacherStudentDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_created_and_existing_students_can_log_in_using_class_code(): void
    {
        $class = DB::table('kelas')->insertGetId(['nama_kelas' => '6A', 'kode_masuk' => 'JELITA-6A'], 'kelas_id');
        $teacher = User::factory()->create(['role' => 'guru']);
        $this->actingAs($teacher)->post('/dashboard/guru/kelas/siswa', ['nisn' => '0123456789', 'nama' => 'Ayu', 'kelas_id' => $class])->assertRedirect();
        $student = Siswa::where('nisn', '0123456789')->firstOrFail();
        $this->assertNotNull($student->password);
        $this->assertSame('JELITA-6A', $student->kode_masuk);
        $legacy = Siswa::create(['nisn' => '0987654321', 'nama' => 'Bima', 'kelas_id' => $class, 'kode_masuk' => 'OLD']);
        $this->post('/keluar');
        $this->post('/masuk/siswa', ['nisn' => $student->nisn, 'kode_masuk' => 'SALAH'])->assertSessionHasErrors('nisn');
        $this->post('/masuk/siswa', ['nisn' => $student->nisn, 'kode_masuk' => 'JELITA-6A'])->assertSessionHas('auth_siswa_id', $student->siswa_id);
        $this->post('/keluar');
        $this->post('/masuk/siswa', ['nisn' => $legacy->nisn, 'kode_masuk' => 'JELITA-6A'])->assertSessionHas('auth_siswa_id', $legacy->siswa_id);
        $this->assertNotNull($legacy->fresh()->password);
    }

    public function test_export_is_teacher_only_and_respects_search_without_losing_leading_zero(): void
    {
        $class = DB::table('kelas')->insertGetId(['nama_kelas' => '6A', 'kode_masuk' => 'JELITA-6A'], 'kelas_id');
        Siswa::create(['nisn' => '0123456789', 'nama' => 'Ayu', 'kelas_id' => $class, 'kode_masuk' => 'OLD']);
        Siswa::create(['nisn' => '0987654321', 'nama' => 'Bima', 'kelas_id' => $class, 'kode_masuk' => 'OLD']);
        $this->get('/dashboard/guru/siswa/export')->assertRedirect();
        $teacher = User::factory()->create(['role' => 'guru']);
        $response = $this->actingAs($teacher)->get('/dashboard/guru/siswa/export?q=Ayu')->assertOk();
        $path = tempnam(sys_get_temp_dir(), 'jelita-siswa-test-');
        file_put_contents($path, $response->streamedContent());
        $zip = new ZipArchive();
        try {
            $this->assertTrue($zip->open($path));
            $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
            $this->assertStringContainsString('0123456789', $sheet);
            $this->assertStringContainsString('JELITA-6A', $sheet);
            $this->assertStringNotContainsString('Bima', $sheet);
        } finally { $zip->close(); unlink($path); }
    }
}
