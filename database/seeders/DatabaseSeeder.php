<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $kelas6A = Kelas::firstOrCreate(
            ['nama_kelas' => '6A'],
            ['kode_masuk' => 'JELITA-6A'],
        );

        Kelas::firstOrCreate(
            ['nama_kelas' => '6B'],
            ['kode_masuk' => 'JELITA-6B'],
        );

        Siswa::firstOrCreate(
            ['nama' => 'Dika'],
            [
                'nisn' => '0000000000',
                'kelas_id' => $kelas6A->kelas_id,
                'kode_masuk' => 'DIKA6A',
            ],
        );

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
