<?php

namespace App\Support;

use InvalidArgumentException;

/** Server-owned answer keys and transparent point rubric for the chapter assessment. */
final class FinalAssessment
{
    public const TOTAL = 45;
    public const KKM = 75;

    public static function answerKey(): array
    {
        return [
            'q1' => ['nose' => 'nose', 'larynx' => 'larynx', 'trachea' => 'trachea', 'bronchi' => 'bronchi', 'bronchioles' => 'bronchioles', 'lungs' => 'lungs', 'alveoli' => 'alveoli', 'diaphragm' => 'diaphragm'],
            'q1_weights' => ['nose' => 2, 'larynx' => 1, 'trachea' => 2, 'bronchi' => 2, 'bronchioles' => 1, 'lungs' => 1, 'alveoli' => 2, 'diaphragm' => 1],
            'q2_order' => ['nose', 'larynx', 'trachea', 'bronchi', 'bronchioles', 'alveoli'],
            'q2_functions' => ['nose' => 'filter_warm', 'larynx' => 'epiglottis_voice', 'trachea_bronchi' => 'airway_and_branch', 'bronchioles' => 'alveoli', 'alveoli' => 'exchange', 'diaphragm' => 'breathing_muscle'],
            'q3_reasons' => ['ventilation' => 'fresh_air', 'lighting' => 'sunlight', 'cleanliness' => 'less_dust', 'materials' => 'safe_materials'],
            'q4_a' => 'yes_exercise',
            'q4_b' => ['green_route', 'mask_when_polluted', 'safer_time'],
            'q5_a' => 'burning',
            'q5_b' => 'smoke_pollutants',
            'q5_c' => ['compost', 'sort_recycle', 'ventilation'],
        ];
    }

    public static function score(array $answers): array
    {
        $key = self::answerKey();
        $scores = ['q1' => 0, 'q2' => 0, 'q3' => 0, 'q4' => 0, 'q5' => 0];
        $equals = static fn ($actual, $expected): bool => is_string($actual) && hash_equals($expected, $actual);

        foreach ($key['q1'] as $organ => $expected) if ($equals($answers['q1'][$organ] ?? null, $expected)) $scores['q1'] += $key['q1_weights'][$organ];
        $order = $answers['q2']['order'] ?? null;
        if (!is_array($order) || !array_is_list($order) || count($order) !== 6 || array_diff($order, $key['q2_order']) !== []) {
            throw new InvalidArgumentException('Urutan jalur udara tidak valid.');
        }
        foreach ($key['q2_order'] as $i => $organ) if ($order[$i] === $organ) $scores['q2']++;
        foreach ($key['q2_functions'] as $organ => $expected) if ($equals($answers['q2']['functions'][$organ] ?? null, $expected)) $scores['q2']++;

        foreach ($key['q3_reasons'] as $feature => $expected) if ($equals($answers['q3']['reasons'][$feature] ?? null, $expected)) $scores['q3']++;
        $design = $answers['q3']['design'] ?? null;
        $designOptions = ['ventilation', 'lighting', 'cleanliness', 'safe_materials'];
        if (!is_array($design) || !array_is_list($design) || count($design) < 2 || count(array_unique($design)) !== count($design) || array_diff($design, $designOptions) !== []) {
            throw new InvalidArgumentException('Pilih sedikitnya dua fitur rumah sehat yang valid.');
        }
        $designCount = count(array_intersect($design, $designOptions));
        $scores['q3'] += $designCount + ($designCount >= 3 ? 1 : 0);

        if ($equals($answers['q4']['a'] ?? null, $key['q4_a'])) $scores['q4'] += 2;
        foreach (['green_route', 'mask_when_polluted', 'safer_time'] as $item) if (in_array($item, $answers['q4']['b'] ?? [], true)) $scores['q4']++;
        if (!is_array($answers['q4']['b'] ?? null) || count($answers['q4']['b']) !== 2 || count(array_unique($answers['q4']['b'])) !== 2 || array_diff($answers['q4']['b'], ['green_route', 'mask_when_polluted', 'safer_time', 'follow_exhaust', 'busy_time']) !== []) throw new InvalidArgumentException('Pilih dua tindakan yang valid pada soal 4.');

        if ($equals($answers['q5']['a'] ?? null, $key['q5_a'])) $scores['q5'] += 2;
        if ($equals($answers['q5']['b'] ?? null, $key['q5_b'])) $scores['q5'] += 3;
        $recommendations = $answers['q5']['c'] ?? null;
        if (!is_array($recommendations) || count($recommendations) !== 2 || count(array_unique($recommendations)) !== 2 || array_diff($recommendations, ['compost', 'sort_recycle', 'burn_far', 'close_windows']) !== []) throw new InvalidArgumentException('Pilih dua rekomendasi yang valid pada soal 5.');
        $correctRecommendations = count(array_intersect($key['q5_c'], $recommendations));
        $scores['q5'] += $correctRecommendations + ($correctRecommendations === 2 ? 1 : 0);

        $total = array_sum($scores);
        $score = (int) round($total / self::TOTAL * 100, 0, PHP_ROUND_HALF_UP);
        return ['question_points' => $scores, 'total_points' => $total, 'score' => $score, 'passed' => self::isPassed($score)];
    }

    public static function isPassed(int $displayedScore): bool { return $displayedScore >= self::KKM; }

    public static function validateAnswers(array $answers): void
    {
        foreach (['q1', 'q2', 'q3', 'q4', 'q5'] as $part) if (!is_array($answers[$part] ?? null)) throw new InvalidArgumentException('Struktur jawaban tidak valid.');
        $required = ['q1', 'q2', 'q3', 'q4', 'q5'];
        if (array_diff($required, array_keys($answers)) !== []) throw new InvalidArgumentException('Lengkapi semua bagian evaluasi sebelum mengirim jawaban.');
        foreach (self::answerKey()['q1'] as $organ => $_) if (!isset($answers['q1'][$organ])) throw new InvalidArgumentException('Lengkapi semua label organ pada soal 1.');
        foreach (self::answerKey()['q2_functions'] as $organ => $_) if (!isset($answers['q2']['functions'][$organ])) throw new InvalidArgumentException('Cocokkan semua fungsi organ pada soal 2.');
        foreach (self::answerKey()['q3_reasons'] as $feature => $_) if (!isset($answers['q3']['reasons'][$feature])) throw new InvalidArgumentException('Pilih alasan untuk setiap fitur rumah sehat pada soal 3.');
        if (!isset($answers['q4']['a'], $answers['q4']['b']) || !isset($answers['q5']['a'], $answers['q5']['b'], $answers['q5']['c'])) throw new InvalidArgumentException('Lengkapi semua jawaban pada soal 4 dan 5.');
        foreach (['q2' => ['order', 'functions'], 'q3' => ['reasons', 'design']] as $part => $keys) {
            foreach ($keys as $key) if (!is_array($answers[$part][$key] ?? null)) throw new InvalidArgumentException('Struktur pilihan jawaban tidak valid.');
        }
        foreach (['q4' => 'b', 'q5' => 'c'] as $part => $key) if (!is_array($answers[$part][$key])) throw new InvalidArgumentException('Struktur pilihan jawaban tidak valid.');
        $valid = [
            'q1' => ['nose', 'larynx', 'trachea', 'bronchi', 'bronchioles', 'lungs', 'alveoli', 'diaphragm'],
            'q2_order' => self::answerKey()['q2_order'],
            'q2_functions' => array_values(self::answerKey()['q2_functions']),
            'q3_reasons' => array_values(self::answerKey()['q3_reasons']),
            'q3_design' => ['ventilation', 'lighting', 'cleanliness', 'safe_materials'],
            'q4_a' => ['yes_exercise', 'no_pollution', 'only_clean_air'],
            'q4_b' => ['green_route', 'mask_when_polluted', 'safer_time', 'follow_exhaust', 'busy_time'],
            'q5_a' => ['burning', 'sorting', 'compost'],
            'q5_b' => ['smoke_pollutants', 'fresh_air', 'no_effect'],
            'q5_c' => ['compost', 'sort_recycle', 'ventilation', 'burn_far', 'close_windows'],
        ];
        foreach ($valid['q1'] as $organ) if (!in_array($answers['q1'][$organ], $valid['q1'], true)) throw new InvalidArgumentException('Jawaban label organ tidak valid.');
        if (!is_array($answers['q2']['order'] ?? null) || count($answers['q2']['order']) !== 6 || array_diff($answers['q2']['order'], $valid['q2_order']) !== []) throw new InvalidArgumentException('Urutan jalur udara tidak valid.');
        foreach (array_keys(self::answerKey()['q2_functions']) as $organ) if (!in_array($answers['q2']['functions'][$organ], $valid['q2_functions'], true)) throw new InvalidArgumentException('Pilihan fungsi organ tidak valid.');
        foreach (array_keys(self::answerKey()['q3_reasons']) as $feature) if (!in_array($answers['q3']['reasons'][$feature], $valid['q3_reasons'], true)) throw new InvalidArgumentException('Pilihan alasan rumah sehat tidak valid.');
        foreach ($answers['q3']['design'] as $choice) if (!in_array($choice, $valid['q3_design'], true)) throw new InvalidArgumentException('Fitur rancangan rumah tidak valid.');
        if (!in_array($answers['q4']['a'], $valid['q4_a'], true)) throw new InvalidArgumentException('Pilihan pada soal 4A tidak valid.');
        foreach ($answers['q4']['b'] as $choice) if (!in_array($choice, $valid['q4_b'], true)) throw new InvalidArgumentException('Pilihan pada soal 4B tidak valid.');
        if (!in_array($answers['q5']['a'], $valid['q5_a'], true) || !in_array($answers['q5']['b'], $valid['q5_b'], true)) throw new InvalidArgumentException('Pilihan pada soal 5 tidak valid.');
        foreach ($answers['q5']['c'] as $choice) if (!in_array($choice, $valid['q5_c'], true)) throw new InvalidArgumentException('Rekomendasi pada soal 5 tidak valid.');
    }
}
