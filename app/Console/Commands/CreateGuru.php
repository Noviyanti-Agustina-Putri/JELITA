<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateGuru extends Command
{
    protected $signature = 'jelita:create-guru {email?} {--name=}';
    protected $description = 'Buat akun Guru JeLiTa dari terminal.';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Nama lengkap Guru');
        $email = $this->argument('email') ?: $this->ask('Email Guru');
        $password = $this->secret('Kata sandi (minimal 8 karakter)');

        if (trim((string) $name) === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Nama lengkap dan alamat email Guru yang valid wajib diisi.');
            return self::FAILURE;
        }
        if (mb_strlen($password) < 8) {
            $this->error('Kata sandi minimal 8 karakter.');
            return self::FAILURE;
        }
        if (User::where('email', $email)->exists()) {
            $this->error('Email tersebut sudah digunakan.');
            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'guru',
        ]);

        $this->info("Akun Guru {$email} berhasil dibuat.");
        return self::SUCCESS;
    }
}
