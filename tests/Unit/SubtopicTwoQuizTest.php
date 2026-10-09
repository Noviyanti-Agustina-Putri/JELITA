<?php

namespace Tests\Unit;

use App\Support\SubtopicTwoQuiz;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class SubtopicTwoQuizTest extends TestCase
{
    public function test_all_correct_answers_receive_full_score(): void
    {
        $result = SubtopicTwoQuiz::score([
            'Berkontraksi lalu turun dan mendatar',
            'Membesar',
            'Keluar dari paru-paru menuju hidung atau mulut',
            'Relaksasi lalu naik dan melengkung',
            'Alveoli',
        ]);

        $this->assertSame(['correct_count' => 5, 'score' => 100], $result);
    }

    public function test_score_is_calculated_per_question_and_not_by_repeated_answer_text(): void
    {
        $result = SubtopicTwoQuiz::score([
            'Berkontraksi lalu turun dan mendatar',
            'Mengecil',
            'Masuk dari hidung menuju paru-paru',
            'Berkontraksi lalu turun dan mendatar',
            'Hidung',
        ]);

        $this->assertSame(['correct_count' => 1, 'score' => 20], $result);
    }

    public function test_it_rejects_an_answer_that_is_not_an_option_for_that_question(): void
    {
        $this->expectException(InvalidArgumentException::class);
        SubtopicTwoQuiz::score(['jawaban tidak tersedia', 'Membesar', 'Keluar dari paru-paru menuju hidung atau mulut', 'Relaksasi lalu naik dan melengkung', 'Alveoli']);
    }
}
