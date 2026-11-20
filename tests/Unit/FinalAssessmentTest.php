<?php

namespace Tests\Unit;

use App\Support\FinalAssessment;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class FinalAssessmentTest extends TestCase
{
    private function perfectAnswers(): array
    {
        return [
            'q1' => ['nose'=>'nose','larynx'=>'larynx','trachea'=>'trachea','bronchi'=>'bronchi','bronchioles'=>'bronchioles','lungs'=>'lungs','alveoli'=>'alveoli','diaphragm'=>'diaphragm'],
            'q2' => ['order' => ['nose', 'larynx', 'trachea', 'bronchi', 'bronchioles', 'alveoli'], 'functions' => ['nose'=>'filter_warm','larynx'=>'epiglottis_voice','trachea_bronchi'=>'airway_and_branch','bronchioles'=>'alveoli','alveoli'=>'exchange','diaphragm'=>'breathing_muscle']],
            'q3' => ['reasons' => ['ventilation' => 'fresh_air', 'lighting' => 'sunlight', 'cleanliness' => 'less_dust', 'materials' => 'safe_materials'], 'design' => ['ventilation', 'lighting', 'cleanliness', 'safe_materials']],
            'q4' => ['a' => 'yes_exercise', 'b' => ['green_route', 'mask_when_polluted']],
            'q5' => ['a' => 'burning', 'b' => 'smoke_pollutants', 'c' => ['compost', 'sort_recycle']],
        ];
    }

    public function test_perfect_assessment_awards_45_points_and_100(): void
    {
        $answers = $this->perfectAnswers();
        FinalAssessment::validateAnswers($answers);
        $result = FinalAssessment::score($answers);
        self::assertSame(['q1' => 12, 'q2' => 12, 'q3' => 9, 'q4' => 4, 'q5' => 8], $result['question_points']);
        self::assertSame(45, $result['total_points']);
        self::assertSame(100, $result['score']);
        self::assertTrue($result['passed']);
    }

    public function test_score_preserves_forty_five_point_maximum(): void
    {
        $answers = $this->perfectAnswers();
        $answers['q3']['design'] = ['ventilation', 'lighting', 'cleanliness', 'safe_materials'];
        $result = FinalAssessment::score($answers);
        self::assertSame(9, $result['question_points']['q3']);
        self::assertSame(45, $result['total_points']);
        self::assertSame(100, $result['score']);
    }

    public function test_invalid_order_option_is_rejected(): void
    {
        $answers = $this->perfectAnswers();
        $answers['q2']['order'][1] = '<script>';
        $this->expectException(InvalidArgumentException::class);
        FinalAssessment::score($answers);
    }

    public function test_repeated_organ_in_an_ordering_attempt_does_not_abort_grading(): void
    {
        $answers = $this->perfectAnswers();
        $answers['q2']['order'][1] = 'nose';
        self::assertSame(11, FinalAssessment::score($answers)['question_points']['q2']);
    }

    public function test_known_distractors_are_scored_as_wrong_answers_not_rejected(): void
    {
        $answers = $this->perfectAnswers();
        $answers['q4']['b'] = ['green_route', 'follow_exhaust'];
        $answers['q5']['c'] = ['compost', 'burn_far'];
        $result = FinalAssessment::score($answers);
        self::assertSame(3, $result['question_points']['q4']);
        self::assertSame(6, $result['question_points']['q5']);
    }

    public function test_displayed_score_uses_nearest_integer_and_kkm(): void
    {
        self::assertSame(100, (int) round(45 / FinalAssessment::TOTAL * 100, 0, PHP_ROUND_HALF_UP));
        self::assertFalse(FinalAssessment::isPassed(74));
        self::assertTrue(FinalAssessment::isPassed(75));
    }
}
