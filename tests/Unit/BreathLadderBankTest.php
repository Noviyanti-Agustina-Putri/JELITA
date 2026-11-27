<?php

namespace Tests\Unit;

use App\Support\BreathLadderBank;
use App\Support\BreathLadderHints;
use PHPUnit\Framework\TestCase;

class BreathLadderBankTest extends TestCase
{
    public function test_bank_contains_forty_regular_and_ten_final_questions(): void
    {
        $this->assertCount(50, BreathLadderBank::all());
        $this->assertCount(40, array_filter(BreathLadderBank::all(), fn ($q) => $q['cell'] < 40));
    }

    public function test_regular_bank_is_balanced_across_three_zones(): void
    {
        $all = BreathLadderBank::all();
        foreach (['a' => 14, 'b' => 13, 'c' => 13] as $zone => $count) {
            $this->assertCount($count, array_filter($all, fn ($q) => $q['zone'] === $zone && $q['cell'] < 40));
        }
    }

    public function test_regular_questions_only_occupy_cells_two_to_thirty_nine(): void
    {
        foreach (BreathLadderBank::all() as $q) {
            if ($q['cell'] < 40) $this->assertGreaterThanOrEqual(2, $q['cell']);
            if ($q['cell'] < 40) $this->assertLessThanOrEqual(39, $q['cell']);
        }
    }

    public function test_regular_question_cells_exclude_start_and_final(): void
    {
        $this->assertSame([], BreathLadderBank::forCell(1));
        $this->assertSame([], BreathLadderBank::forCell(40));
    }

    public function test_cell_fourteen_is_a_two_part_gate(): void
    {
        $this->assertCount(2, BreathLadderBank::forCell(14));
    }

    public function test_cell_thirty_nine_is_a_two_part_gate(): void
    {
        $this->assertCount(2, BreathLadderBank::forCell(39));
    }

    public function test_each_regular_cell_has_a_question(): void
    {
        for ($cell = 2; $cell <= 39; $cell++) $this->assertNotEmpty(BreathLadderBank::forCell($cell), "No question for cell {$cell}");
    }

    public function test_all_content_is_marked_for_validation(): void
    {
        foreach (BreathLadderBank::all() as $q) $this->assertSame('PERLU_VALIDASI', $q['validation']);
    }

    public function test_every_question_has_a_source_reference(): void
    {
        foreach (BreathLadderBank::all() as $q) $this->assertNotSame('', trim($q['reference']));
    }

    public function test_first_final_set_has_five_questions(): void
    {
        $this->assertCount(5, BreathLadderBank::finalSet(0));
        foreach (BreathLadderBank::finalSet(0) as $id) $this->assertArrayHasKey($id, BreathLadderBank::all());
    }

    public function test_final_set_alternates_after_a_failed_attempt(): void
    {
        $this->assertNotSame(BreathLadderBank::finalSet(0), BreathLadderBank::finalSet(1));
    }

    public function test_public_bank_never_includes_correct_answers(): void
    {
        foreach (BreathLadderBank::publicQuestions() as $q) $this->assertArrayNotHasKey('correct', $q);
    }

    public function test_public_choice_lists_contain_the_answer_and_distractors(): void
    {
        $all = BreathLadderBank::all();
        foreach (BreathLadderBank::publicQuestions() as $id => $public) {
            if (in_array($public['type'], ['choice', 'scenario'], true)) {
                $this->assertContains($all[$id]['correct'], $public['choices']);
                $this->assertCount(count($all[$id]['options']) + 1, $public['choices']);
            }
        }
    }

    public function test_choice_correct_answer_is_recognized(): void
    {
        $q = BreathLadderBank::all()['A02'];
        $this->assertTrue(BreathLadderBank::isCorrect('A02', $q['correct']));
    }

    public function test_wrong_choice_answer_is_rejected(): void
    {
        $this->assertFalse(BreathLadderBank::isCorrect('A02', 'Bronkus'));
    }

    public function test_order_match_and_sort_answers_are_recognized(): void
    {
        foreach (['A04', 'A14a', 'B21', 'C30'] as $id) {
            $this->assertTrue(BreathLadderBank::isCorrect($id, BreathLadderBank::all()[$id]['correct']), "Answer shape failed for {$id}");
        }
    }

    public function test_every_bank_question_has_a_specific_hint(): void
    {
        $this->assertSame([], array_diff(array_keys(BreathLadderBank::all()), array_keys(BreathLadderHints::all())));
        foreach (BreathLadderHints::all() as $hints) $this->assertNotEmpty($hints);
    }
}
