<?php

namespace Tests\Feature;

use Tests\TestCase;

class MemoryFlipCardTest extends TestCase
{
    public function test_memory_flip_card_page_renders_for_a_student(): void
    {
        $this->withSession(['auth_role' => 'siswa', 'auth_siswa_id' => 1])
            ->get(route('mini-game.memory-flip-card'))
            ->assertOk()
            ->assertSee('MEMORY')
            ->assertSee('FLIP CARD')
            ->assertSee('Mudah')
            ->assertSee('Sedang')
            ->assertSee('Sulit')
            ->assertSee('Mulai Bermain');
    }

    public function test_memory_flip_card_uses_existing_learning_models_and_keeps_other_games_routed(): void
    {
        foreach ([
            'hidung.glb', 'faring.glb', 'laring.glb', 'trakea.glb',
            'lung-anatomy-3d-model.glb', 'bronkiolus.glb', 'alveolus.glb',
            'paru_paru_kanan.glb', 'paru_paru_kiri.glb', 'diafragma.glb',
        ] as $model) {
            $this->assertFileExists(public_path("models/{$model}"));
        }

        $this->assertNotEmpty(route('mini-game.breath-ladder.show'));
        $this->assertNotEmpty(route('mini-game.respiratory-run'));
    }
}
