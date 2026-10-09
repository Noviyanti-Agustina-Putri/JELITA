<?php

namespace App\Support;

final class LearningSections
{
    public static function all(): array
    {
        return [
            'a' => ['title' => 'Begini Perjalanan Udara di Tubuhmu', 'description' => 'Mempelajari organ pernapasan, jalur udara, inspirasi dan ekspirasi, gerakan diafragma, serta pertukaran gas di alveoli.', 'storage_id' => 6],
            'b' => ['title' => 'Bersih Udaranya, Sehat Tubuhnya', 'description' => 'Mempelajari kualitas udara, polutan, asap kendaraan, asap pembakaran, asap rokok atau vape, serta dampaknya terhadap sistem pernapasan.', 'storage_id' => 7],
            'c' => ['title' => 'Gaya Hidupmu Cermin Kesehatan Ragamu', 'description' => 'Mempelajari aktivitas fisik, kapasitas paru-paru, kebiasaan berisiko, dan cara menjaga kesehatan pernapasan.', 'storage_id' => 8],
        ];
    }

    public static function legacyAliases(): array
    {
        return [1 => 'a', 2 => 'a', 3 => 'a', 4 => 'b', 5 => 'c'];
    }

    public static function legacySources(string $section): array
    {
        return array_keys(array_filter(self::legacyAliases(), static fn (string $target): bool => $target === $section));
    }
}
