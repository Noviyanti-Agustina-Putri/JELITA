<?php

namespace Tests\Feature;

use Tests\TestCase;

class BelajarSubtopikDuaTest extends TestCase
{
    public function test_subtopic_two_quiz_rejects_missing_or_invalid_answers(): void
    {
        $this->postJson('/belajar/kuis', [
            'subtopik' => 2,
            'answers' => ['Berkontraksi lalu turun dan mendatar'],
        ])->assertUnprocessable();

        $this->postJson('/belajar/kuis', [
            'subtopik' => 2,
            'answers' => ['jawaban tidak tersedia', 'Membesar', 'Keluar dari paru-paru menuju hidung atau mulut', 'Relaksasi lalu naik dan melengkung', 'Alveoli'],
        ])->assertUnprocessable();
    }
}
