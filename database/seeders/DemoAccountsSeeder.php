<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoAccountsSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        User::updateOrCreate(
            ['email' => 'guru@gmail.com'],
            [
                'name' => 'Guru Percobaan',
                'password' => 'guru123',
                'role' => 'guru',
            ],
        );

        $siswa = Siswa::where('nisn', '0000000000')->first();
        if ($siswa) {
            $siswa->password = 'SiswaCoba123!';
            $siswa->save();
        }
    }
}
