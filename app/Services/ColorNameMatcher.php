<?php

namespace App\Services;

/**
 * Finds the closest named color for any hex.
 *
 * Colors are compared in OKLab, where the distance between two colors is close
 * to how different they look. Plain RGB distance is a poor match for the eye.
 */
class ColorNameMatcher
{
    /** @var array<string, string> Names keyed by lowercase hex. */
    private array $names;

    /** @var array<string, array{float, float, float}>|null OKLab values keyed by hex. */
    private ?array $labs = null;

    public function __construct()
    {
        $this->names = require resource_path('data/color-names.php');
    }

    /**
     * Get the closest named color to a six digit lowercase hex, without a "#".
     *
     * @return array{name: string, hex: string, distance: float}
     */
    public function match(string $hex): array
    {
        if (isset($this->names[$hex])) {
            return ['name' => $this->names[$hex], 'hex' => $hex, 'distance' => 0.0];
        }

        [$l, $a, $b] = $this->oklab($hex);
        $closest = null;
        $shortest = INF;

        foreach ($this->labs() as $key => $lab) {
            $distance = ($l - $lab[0]) ** 2 + ($a - $lab[1]) ** 2 + ($b - $lab[2]) ** 2;

            if ($distance < $shortest) {
                $shortest = $distance;
                $closest = $key;
            }
        }

        return [
            'name' => $this->names[$closest],
            'hex' => sprintf('%06s', $closest),
            'distance' => sqrt($shortest),
        ];
    }

    /**
     * Get the OKLab values of every named color, calculated on first use.
     *
     * @return array<string, array{float, float, float}>
     */
    private function labs(): array
    {
        if ($this->labs === null) {
            $this->labs = [];

            foreach ($this->names as $hex => $name) {
                // PHP turns all-digit keys such as "112233" into integers.
                $this->labs[$hex] = $this->oklab(sprintf('%06s', $hex));
            }
        }

        return $this->labs;
    }

    /**
     * @return array{float, float, float}
     */
    private function oklab(string $hex): array
    {
        [$r, $g, $b] = array_map(function ($channel) {
            $value = hexdec($channel) / 255;

            return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
        }, str_split($hex, 2));

        $l = (0.4122214708 * $r + 0.5363325363 * $g + 0.0514459929 * $b) ** (1 / 3);
        $m = (0.2119034982 * $r + 0.6806995451 * $g + 0.1073969566 * $b) ** (1 / 3);
        $s = (0.0883024619 * $r + 0.2817188376 * $g + 0.6299787005 * $b) ** (1 / 3);

        return [
            0.2104542553 * $l + 0.7936177850 * $m - 0.0040720468 * $s,
            1.9779984951 * $l - 2.4285922050 * $m + 0.4505937099 * $s,
            0.0259040371 * $l + 0.7827717662 * $m - 0.8086757660 * $s,
        ];
    }
}
