<?php

namespace Tests\Unit;

use App\Support\LearningSections;
use PHPUnit\Framework\TestCase;

class LearningSectionsTest extends TestCase
{
    public function test_three_sections_keep_the_book_titles_and_legacy_aliases(): void
    {
        $sections = LearningSections::all();

        $this->assertSame(['a', 'b', 'c'], array_keys($sections));
        $this->assertSame('Begini Perjalanan Udara di Tubuhmu', $sections['a']['title']);
        $this->assertSame('Bersih Udaranya, Sehat Tubuhnya', $sections['b']['title']);
        $this->assertSame('Gaya Hidupmu Cermin Kesehatan Ragamu', $sections['c']['title']);
        $this->assertSame([1 => 'a', 2 => 'a', 3 => 'a', 4 => 'b', 5 => 'c'], LearningSections::legacyAliases());
    }
}
