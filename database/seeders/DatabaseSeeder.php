<?php

namespace Database\Seeders;

use App\Models\Kelas;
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
        Kelas::firstOrCreate(
            ['nama_kelas' => '6A'],
            ['kode_masuk' => 'JELITA-6A'],
        );

        Kelas::firstOrCreate(
            ['nama_kelas' => '6B'],
            ['kode_masuk' => 'JELITA-6B'],
        );

        $this->call(LearningQuizSeeder::class);

    }
}
