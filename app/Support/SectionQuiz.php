<?php

namespace App\Support;

use InvalidArgumentException;

final class SectionQuiz
{
    public static function questions(string $section): array
    {
        $questions = [
            'a' => [
                ['question' => 'Apa yang terjadi pada diafragma saat inspirasi?', 'options' => ['Berkontraksi lalu turun dan mendatar', 'Relaksasi lalu naik dan melengkung', 'Tidak bergerak'], 'correct' => 'Berkontraksi lalu turun dan mendatar'],
                ['question' => 'Apa yang terjadi pada rongga dada ketika kita menarik napas?', 'options' => ['Membesar', 'Mengecil', 'Tetap sama'], 'correct' => 'Membesar'],
                ['question' => 'Ke arah mana udara bergerak saat ekspirasi?', 'options' => ['Keluar dari paru-paru menuju hidung atau mulut', 'Masuk dari hidung menuju paru-paru', 'Dari darah menuju bronkus'], 'correct' => 'Keluar dari paru-paru menuju hidung atau mulut'],
                ['question' => 'Apa yang terjadi pada diafragma ketika mengembuskan napas?', 'options' => ['Relaksasi lalu naik dan melengkung', 'Berkontraksi lalu turun dan mendatar', 'Mendorong udara masuk ke paru-paru'], 'correct' => 'Relaksasi lalu naik dan melengkung'],
                ['question' => 'Di bagian mana oksigen dan karbon dioksida bertukar?', 'options' => ['Alveoli', 'Hidung', 'Tenggorokan'], 'correct' => 'Alveoli'],
            ],
            'b' => [
                ['question' => 'Contoh polutan yang dapat menurunkan kualitas udara adalah ...', 'options' => ['Asap kendaraan bermotor', 'Uap air dari napas', 'Udara di ruang terbuka yang bersih'], 'correct' => 'Asap kendaraan bermotor'],
                ['question' => 'Apa yang dapat terjadi jika terus-menerus terpapar udara yang buruk?', 'options' => ['Risiko gangguan pernapasan meningkat', 'Paru-paru tidak lagi membutuhkan udara', 'Alveoli berhenti bertukar gas selamanya'], 'correct' => 'Risiko gangguan pernapasan meningkat'],
                ['question' => 'Selain polusi udara, faktor apa yang dapat memengaruhi kesehatan pernapasan?', 'options' => ['Infeksi mikroorganisme', 'Warna pakaian', 'Bentuk alas kaki'], 'correct' => 'Infeksi mikroorganisme'],
                ['question' => 'Bagaimana cara mengurangi paparan asap pembakaran sampah?', 'options' => ['Menjaga jarak dari asap dan mengusulkan perbaikan lingkungan', 'Berdiri dekat asap agar cepat hilang', 'Membakar lebih banyak sampah sekaligus'], 'correct' => 'Menjaga jarak dari asap dan mengusulkan perbaikan lingkungan'],
                ['question' => 'Apa yang sebaiknya dilakukan saat mengamati kualitas udara di sekitar?', 'options' => ['Mencatat kondisi dan potensi sumber polutan', 'Menghirup asap untuk menguji baunya', 'Membakar bahan untuk membandingkan asap'], 'correct' => 'Mencatat kondisi dan potensi sumber polutan'],
            ],
            'c' => [
                ['question' => 'Apa yang dapat dilatih oleh aktivitas fisik teratur seperti bersepeda?', 'options' => ['Otot pernapasan', 'Katup epiglotis', 'Bulu hidung'], 'correct' => 'Otot pernapasan'],
                ['question' => 'Apa arti kapasitas paru-paru?', 'options' => ['Kemampuan paru-paru menampung udara', 'Jumlah tulang rusuk', 'Kecepatan udara melewati hidung'], 'correct' => 'Kemampuan paru-paru menampung udara'],
                ['question' => 'Manakah faktor yang memengaruhi kapasitas paru-paru menurut materi?', 'options' => ['Usia, jenis kelamin, dan kondisi kesehatan', 'Warna mata dan rambut', 'Hari dan bulan lahir'], 'correct' => 'Usia, jenis kelamin, dan kondisi kesehatan'],
                ['question' => 'Apa risiko asap rokok bagi orang yang tidak merokok?', 'options' => ['Gangguan seperti batuk dan sesak napas', 'Kapasitas paru-paru pasti meningkat', 'Tidak ada dampak apa pun'], 'correct' => 'Gangguan seperti batuk dan sesak napas'],
                ['question' => 'Kebiasaan apa yang membantu menjaga lingkungan rumah bagi pernapasan?', 'options' => ['Menjaga kebersihan dan sanitasi rumah', 'Membiarkan rumah lembap dan berdebu', 'Membakar sampah di dalam rumah'], 'correct' => 'Menjaga kebersihan dan sanitasi rumah'],
            ],
        ];

        if (!isset($questions[$section])) {
            throw new InvalidArgumentException('Bagian kuis tidak valid.');
        }

        return $questions[$section];
    }

    public static function score(string $section, array $answers): array
    {
        $questions = self::questions($section);
        if (count($answers) !== count($questions)) {
            throw new InvalidArgumentException('Lengkapi seluruh lima soal sebelum mengirim jawaban.');
        }

        $correctCount = 0;
        foreach ($questions as $index => $question) {
            if (!in_array($answers[$index], $question['options'], true)) {
                throw new InvalidArgumentException('Salah satu jawaban tidak valid.');
            }
            $correctCount += $answers[$index] === $question['correct'] ? 1 : 0;
        }

        return ['correct_count' => $correctCount, 'score' => (int) round($correctCount / count($questions) * 100)];
    }
}
