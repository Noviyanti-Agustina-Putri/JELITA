<?php

namespace App\Support;

use InvalidArgumentException;

final class SubtopicTwoQuiz
{
    private const QUESTIONS = [
        [
            'question' => 'Apa yang terjadi pada diafragma saat inspirasi?',
            'options' => ['Berkontraksi lalu turun dan mendatar', 'Relaksasi lalu naik dan melengkung', 'Tidak bergerak'],
            'correct' => 'Berkontraksi lalu turun dan mendatar',
        ],
        [
            'question' => 'Apa yang terjadi pada rongga dada ketika kita menarik napas?',
            'options' => ['Membesar', 'Mengecil', 'Tetap sama'],
            'correct' => 'Membesar',
        ],
        [
            'question' => 'Ke arah mana udara bergerak saat ekspirasi?',
            'options' => ['Keluar dari paru-paru menuju hidung atau mulut', 'Masuk dari hidung menuju paru-paru', 'Dari darah menuju bronkus'],
            'correct' => 'Keluar dari paru-paru menuju hidung atau mulut',
        ],
        [
            'question' => 'Apa yang terjadi pada diafragma ketika mengembuskan napas?',
            'options' => ['Relaksasi lalu naik dan melengkung', 'Berkontraksi lalu turun dan mendatar', 'Mendorong udara masuk ke paru-paru'],
            'correct' => 'Relaksasi lalu naik dan melengkung',
        ],
        [
            'question' => 'Di bagian mana oksigen dan karbon dioksida bertukar?',
            'options' => ['Alveoli', 'Hidung', 'Tenggorokan'],
            'correct' => 'Alveoli',
        ],
    ];

    public static function questions(): array
    {
        return self::QUESTIONS;
    }

    public static function score(array $answers): array
    {
        if (!array_is_list($answers) || count($answers) !== count(self::QUESTIONS)) {
            throw new InvalidArgumentException('Kuis memerlukan satu jawaban untuk setiap soal.');
        }

        $correctCount = 0;
        foreach (self::QUESTIONS as $index => $question) {
            if (!is_string($answers[$index]) || !in_array($answers[$index], $question['options'], true)) {
                throw new InvalidArgumentException('Pilihan jawaban tidak sesuai dengan soal.');
            }
            if ($answers[$index] === $question['correct']) {
                $correctCount++;
            }
        }

        return [
            'correct_count' => $correctCount,
            'score' => (int) round(($correctCount / count(self::QUESTIONS)) * 100),
        ];
    }
}
