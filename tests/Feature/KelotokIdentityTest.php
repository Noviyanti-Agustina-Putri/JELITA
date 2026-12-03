<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KelotokIdentityTest extends TestCase
{
    use RefreshDatabase;

    public function test_local_storage_owner_is_stable_and_separate_for_each_student(): void
    {
        $first = $this->withSession(['auth_role' => 'siswa', 'auth_siswa_id' => 101])->get('/mini-game/petualangan-kelotok')->assertOk()->getContent();
        $again = $this->withSession(['auth_role' => 'siswa', 'auth_siswa_id' => 101])->get('/mini-game/petualangan-kelotok')->assertOk()->getContent();
        $second = $this->withSession(['auth_role' => 'siswa', 'auth_siswa_id' => 102])->get('/mini-game/petualangan-kelotok')->assertOk()->getContent();
        preg_match('/data-progress-owner="([a-f0-9]{64})"/', $first, $a);
        preg_match('/data-progress-owner="([a-f0-9]{64})"/', $again, $b);
        preg_match('/data-progress-owner="([a-f0-9]{64})"/', $second, $c);
        $this->assertNotEmpty($a[1] ?? null);
        $this->assertSame($a[1], $b[1]);
        $this->assertNotSame($a[1], $c[1]);
    }
}
