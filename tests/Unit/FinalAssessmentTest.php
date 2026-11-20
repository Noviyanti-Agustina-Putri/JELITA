<?php

namespace Tests\Unit;

use App\Support\FinalAssessment;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class FinalAssessmentTest extends TestCase
{
    public function test_fifteen_multiple_choice_answers_award_fifteen_points_and_one_hundred(): void
    {
        $answers = FinalAssessment::answerKey();
        FinalAssessment::validateAnswers($answers);
        $result = FinalAssessment::score($answers);

        self::assertCount(15, FinalAssessment::questions());
        self::assertCount(15, $result['question_points']);
        self::assertSame(15, $result['total_points']);
        self::assertSame(100, $result['score']);
        self::assertTrue($result['passed']);
    }

    public function test_each_correct_answer_is_one_point(): void
    {
        $answers = FinalAssessment::answerKey();
        $answers['q1'] = 'b';
        $result = FinalAssessment::score($answers);

        self::assertSame(0, $result['question_points']['q1']);
        self::assertSame(14, $result['total_points']);
        self::assertSame(93, $result['score']);
    }

    public function test_missing_or_invalid_multiple_choice_answers_are_rejected(): void
    {
        $answers = FinalAssessment::answerKey();
        unset($answers['q15']);
        try {
            FinalAssessment::score($answers);
            self::fail('Missing answer should be rejected.');
        } catch (InvalidArgumentException) {
            self::assertTrue(true);
        }

        $answers = FinalAssessment::answerKey();
        $answers['q1'] = '<script>';
        $this->expectException(InvalidArgumentException::class);
        FinalAssessment::score($answers);
    }

    public function test_kkm_is_seventy_five(): void
    {
        self::assertFalse(FinalAssessment::isPassed(74));
        self::assertTrue(FinalAssessment::isPassed(75));
    }
}
