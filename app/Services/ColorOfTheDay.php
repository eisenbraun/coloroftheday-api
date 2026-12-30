<?php

namespace App\Services;

use DateTimeImmutable;
use DateTimeZone;

/**
 * Converts dates to colors and back without storing any data.
 *
 * Each day from 0000-01-01 to 9999-12-31 is numbered, and that number is
 * scrambled within 24 bits. Every scrambling step can be undone, so each day
 * has a unique color and any color can be traced back to its day.
 *
 * WARNING: Never change these constants. Doing so changes every color that
 * version 2 of the API has already published.
 */
class ColorOfTheDay
{
    private const FIRST_DATE = '0000-01-01';

    /** Number of days from 0000-01-01 to 9999-12-31, inclusive. */
    private const TOTAL_DAYS = 3652425;

    private const MASK = 0xFFFFFF;

    private const OFFSET = 0x5A17C3;

    private const MULTIPLIER_1 = 0x9E3779;

    private const MULTIPLIER_2 = 0xC2B2AF;

    /** (MULTIPLIER_1 * INVERSE_1) & MASK === 1 */
    private const INVERSE_1 = 0xB382C9;

    /** (MULTIPLIER_2 * INVERSE_2) & MASK === 1 */
    private const INVERSE_2 = 0x69E44F;

    /**
     * Get the six digit lowercase hex, without a "#", for a YYYY-MM-DD date.
     */
    public function hexForDate(string $date): string
    {
        $day = $this->firstDate()->diff($this->utcDate($date))->days;

        $value = ($day + self::OFFSET) & self::MASK;
        $value ^= $value >> 12;
        $value = ($value * self::MULTIPLIER_1) & self::MASK;
        $value ^= $value >> 12;
        $value = ($value * self::MULTIPLIER_2) & self::MASK;
        $value ^= $value >> 12;

        return sprintf('%06x', $value);
    }

    /**
     * Get the YYYY-MM-DD date for a six digit hex, or null if no date has that color.
     */
    public function dateForHex(string $hex): ?string
    {
        // Shifting by half of the 24 bits makes each XOR step its own inverse.
        $value = hexdec($hex);
        $value ^= $value >> 12;
        $value = ($value * self::INVERSE_2) & self::MASK;
        $value ^= $value >> 12;
        $value = ($value * self::INVERSE_1) & self::MASK;
        $value ^= $value >> 12;
        $day = ($value - self::OFFSET) & self::MASK;

        if ($day >= self::TOTAL_DAYS) {
            return null;
        }

        return $this->firstDate()->modify("+{$day} days")->format('Y-m-d');
    }

    private function firstDate(): DateTimeImmutable
    {
        return $this->utcDate(self::FIRST_DATE);
    }

    private function utcDate(string $date): DateTimeImmutable
    {
        return new DateTimeImmutable($date, new DateTimeZone('UTC'));
    }
}
