<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use App\Services\ColorOfTheDay;
use DateTimeImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ColorController extends Controller
{
    public function index(Request $request, ColorOfTheDay $colors): JsonResponse
    {
        $validator = Validator::make($request->query(), [
            'date' => ['date_format:Y-m-d,Y-m'],
            'hex' => ['bail', 'missing_with:date', 'string', 'regex:/^#?[0-9a-f]{6}\z/i'],
        ], [
            'date.date_format' => 'The date must be a valid date in the format YYYY-MM-DD or YYYY-MM.',
            'hex.missing_with' => 'Use either date or hex, not both.',
            'hex.*' => 'The hex must be a six digit hex color, such as ff5733.',
        ]);

        if ($validator->fails()) {
            return $this->fail($validator->errors()->toArray(), 422);
        }

        $names = require resource_path('data/color-names.php');

        if ($request->query('hex') !== null) {
            $hex = strtolower(ltrim($request->query('hex'), '#'));
            $date = $colors->dateForHex($hex);

            if ($date === null) {
                return $this->fail(['hex' => ['No date found for this color.']], 404);
            }
        } else {
            $date = $request->query('date') ?? now('UTC')->format('Y-m-d');

            if (strlen($date) === strlen('YYYY-MM')) {
                return $this->success($this->month($date, $colors, $names));
            }

            $hex = $colors->hexForDate($date);
        }

        return $this->success($this->color($date, $hex, $names));
    }

    /**
     * Get the color of every day in a YYYY-MM month, in date order.
     *
     * @param  array<string, string>  $names
     * @return array<int, array{date: string, hex: string, name: ?string}>
     */
    private function month(string $month, ColorOfTheDay $colors, array $names): array
    {
        $lastDay = (int) (new DateTimeImmutable("{$month}-01"))->format('t');

        return array_map(function (int $day) use ($month, $colors, $names) {
            $date = sprintf('%s-%02d', $month, $day);

            return $this->color($date, $colors->hexForDate($date), $names);
        }, range(1, $lastDay));
    }

    /**
     * @param  array<string, string>  $names
     * @return array{date: string, hex: string, name: ?string}
     */
    private function color(string $date, string $hex, array $names): array
    {
        return [
            'date' => $date,
            'hex' => "#{$hex}",
            'name' => $names[$hex] ?? null,
        ];
    }

    private function success(array $data): JsonResponse
    {
        return response()->json(['status' => 'success', 'data' => $data]);
    }

    /**
     * @param  array<string, array<int, string>>  $errors
     */
    private function fail(array $errors, int $status): JsonResponse
    {
        return response()->json(['status' => 'fail', 'data' => $errors], $status);
    }
}
