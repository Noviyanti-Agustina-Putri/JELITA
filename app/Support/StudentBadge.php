<?php

namespace App\Support;

final class StudentBadge
{
    public static function forXp(int $xp): string
    {
        return match (true) {
            $xp >= 200 => 'Bintang Pernapasan',
            $xp >= 120 => 'Penjelajah Hebat',
            $xp >= 60 => 'Penjelajah Aktif',
            $xp > 0 => 'Penjelajah Pemula',
            default => 'Mulai Belajar',
        };
    }
}
