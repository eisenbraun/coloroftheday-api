<?php

namespace Tests\Feature;

use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TestCase;

class ColorApiTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_color_request_returns_json(): void
    {
        $date = '2027-04-01';
        $response = $this->get('/api/?date=' . $date);
        $response->assertStatus(200);
        $response->assertJson(
            fn(AssertableJson $json) =>
            $json
                ->hasAll(['date', 'hex', 'name'])
                ->where('date', $date)
                ->etc()
        );
    }

    public function test_color_request_with_no_date_returns_json(): void
    {
        $response = $this->get('/api/');
        $response->assertStatus(200);
        $response->assertJson(
            fn(AssertableJson $json) =>
            $json
                ->hasAll(['date', 'hex', 'name'])
                ->where('date', date('Y-m-d'))
                ->etc()
        );
    }

    public function test_color_invalid_request_1_returns_422(): void
    {
        $date = '9999-99-99';
        $response = $this->get('/api/?date=' . $date);
        $response->assertStatus(422);
        $response->assertJson(fn(AssertableJson $json) =>
        $json->hasAll(['error']));
    }

    public function test_color_invalid_request_2_returns_422(): void
    {
        $date = 'zz2027-04-01zz';
        $response = $this->get('/api/?date=' . $date);
        $response->assertStatus(422);
        $response->assertJson(fn(AssertableJson $json) =>
        $json->hasAll(['error']));
    }

    public function test_color_invalid_request_3_returns_422(): void
    {
        $date = '2027';
        $response = $this->get('/api/?date=' . $date);
        $response->assertStatus(422);
        $response->assertJson(fn(AssertableJson $json) =>
        $json->hasAll(['error']));
    }

    public function test_v1_colors_never_change(): void
    {
        $this->get('/api?date=2138-11-15')->assertOk()->assertJson(['date' => '2138-11-15', 'hex' => '#504351']);
        $this->get('/api?date=2026-12-28')->assertOk()->assertExactJson([
            'date' => '2026-12-28',
            'hex' => '#84f590',
            'name' => null,
        ]);
    }

    public function test_empty_date_returns_422(): void
    {
        $this->get('/api?date=')->assertStatus(422)->assertExactJson(['error' => 'Invalid request']);
    }
}
