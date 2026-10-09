<?php

namespace Tests\Unit;

use App\Support\SectionQuiz;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class SectionQuizTest extends TestCase
{
    public function test_each_section_has_five_questions_with_full_score(): void
    {
        foreach (['a', 'b', 'c'] as $section) {
            $questions = SectionQuiz::questions($section);
            $result = SectionQuiz::score($section, array_column($questions, 'correct'));
            $this->assertCount(5, $questions);
            $this->assertSame(['correct_count' => 5, 'score' => 100], $result);
        }
    }

    public function test_it_rejects_answers_outside_each_question_options(): void
    {
        $answers = array_column(SectionQuiz::questions('c'), 'correct');
        $answers[2] = 'Jawaban di luar pilihan';

        $this->expectException(InvalidArgumentException::class);
        SectionQuiz::score('c', $answers);
    }
}
