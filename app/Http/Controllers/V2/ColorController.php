<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use App\Services\ColorOfTheDay;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ColorController extends Controller
{
    public function index(Request $request, ColorOfTheDay $colors): JsonResponse
    {
        $validator = Validator::make($request->query(), [
            'date' => ['date_format:Y-m-d'],
            'hex' => ['bail', 'missing_with:date', 'string', 'regex:/^#?[0-9a-f]{6}\z/i'],
        ], [
            'date.date_format' => 'The date must be a valid date in the format YYYY-MM-DD.',
            'hex.missing_with' => 'Use either date or hex, not both.',
            'hex.*' => 'The hex must be a six digit hex color, such as ff5733.',
        ]);

        if ($validator->fails()) {
            return $this->fail($validator->errors()->toArray(), 422);
        }

        if ($request->query('hex') !== null) {
            $hex = strtolower(ltrim($request->query('hex'), '#'));
            $date = $colors->dateForHex($hex);

            if ($date === null) {
                return $this->fail(['hex' => ['No date found for this color.']], 404);
            }
        } else {
            $date = $request->query('date') ?? now('UTC')->format('Y-m-d');
            $hex = $colors->hexForDate($date);
        }

        $names = require resource_path('data/color-names.php');

        return response()->json([
            'status' => 'success',
            'data' => [
                'date' => $date,
                'hex' => "#{$hex}",
                'name' => $names[$hex] ?? null,
            ],
        ]);
    }

    /**
     * @param  array<string, array<int, string>>  $errors
     */
    private function fail(array $errors, int $status): JsonResponse
    {
        return response()->json(['status' => 'fail', 'data' => $errors], $status);
    }
}
