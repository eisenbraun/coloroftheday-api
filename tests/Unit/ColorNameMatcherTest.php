<?php

namespace Tests\Unit;

use App\Services\ColorNameMatcher;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ColorNameMatcherTest extends TestCase
{
    public function test_named_color_matches_itself(): void
    {
        $this->assertSame(
            ['name' => 'Fish Boy', 'hex' => '11dddd', 'distance' => 0.0],
            (new ColorNameMatcher)->match('11dddd'),
        );
    }

    #[DataProvider('similarColors')]
    public function test_similar_colors_share_a_name(string $hex): void
    {
        $match = (new ColorNameMatcher)->match($hex);

        $this->assertSame('Fish Boy', $match['name']);
        $this->assertSame('11dddd', $match['hex']);
        $this->assertGreaterThan(0, $match['distance']);
    }

    public static function similarColors(): array
    {
        return [['3ddddd'], ['00dddd'], ['17e3e3']];
    }
}
