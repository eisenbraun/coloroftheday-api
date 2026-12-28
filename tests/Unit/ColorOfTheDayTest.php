<?php

namespace Tests\Unit;

use App\Services\ColorOfTheDay;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ColorOfTheDayTest extends TestCase
{
    /**
     * Published colors must never change. If this fails, fix the service, not the test.
     */
    #[DataProvider('publishedColors')]
    public function test_published_colors_never_change(string $date, string $hex): void
    {
        $colors = new ColorOfTheDay;

        $this->assertSame($hex, $colors->hexForDate($date));
        $this->assertSame($date, $colors->dateForHex($hex));
    }

    public static function publishedColors(): array
    {
        return [
            'first date' => ['0000-01-01', 'd1d8fa'],
            'leap day' => ['2000-02-29', '91bf18'],
            'recent date' => ['2027-04-01', '523c90'],
            'last date' => ['9999-12-31', 'e71927'],
        ];
    }

    public function test_dates_across_the_range_convert_to_unique_colors_and_back(): void
    {
        $colors = new ColorOfTheDay;
        $start = new DateTimeImmutable('0000-01-01 UTC');
        $seen = [];

        for ($day = 0; $day < 3652425; $day += 367) {
            $date = $start->modify("+{$day} days")->format('Y-m-d');
            $hex = $colors->hexForDate($date);

            $this->assertSame($date, $colors->dateForHex($hex));
            $seen[$hex] = true;
        }

        $this->assertCount((int) ceil(3652425 / 367), $seen);
    }

    public function test_color_without_a_date_returns_null(): void
    {
        $this->assertNull((new ColorOfTheDay)->dateForHex('ffffff'));
    }
}
