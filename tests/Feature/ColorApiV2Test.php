<?php

namespace Tests\Feature;

use App\Services\ColorOfTheDay;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class ColorApiV2Test extends TestCase
{
    public function test_returns_todays_color_by_default(): void
    {
        $this->travelTo('2027-04-01 12:00:00');

        $this->get('/api/v2')->assertOk()->assertExactJson([
            'status' => 'success',
            'data' => ['date' => '2027-04-01', 'hex' => '#523c90', 'name' => 'Gigas'],
        ]);
    }

    public function test_returns_color_and_name_for_date(): void
    {
        $this->get('/api/v2?date=2027-05-10')->assertOk()->assertExactJson([
            'status' => 'success',
            'data' => ['date' => '2027-05-10', 'hex' => '#11dddd', 'name' => 'Fish Boy'],
        ]);
    }

    public function test_returns_every_color_in_month(): void
    {
        $response = $this->get('/api/v2?date=2027-05')->assertOk()->assertJsonPath('status', 'success');

        $expected = array_map(fn (int $day) => sprintf('2027-05-%02d', $day), range(1, 31));
        $this->assertSame($expected, array_column($response->json('data'), 'date'));
        $this->assertSame(
            ['date' => '2027-05-10', 'hex' => '#11dddd', 'name' => 'Fish Boy'],
            $response->json('data.9'),
        );
    }

    public function test_every_color_in_month_has_a_name(): void
    {
        $names = array_column($this->get('/api/v2?date=2027-05')->assertOk()->json('data'), 'name');

        $this->assertCount(31, array_filter($names, 'is_string'));
    }

    public function test_returns_closest_name_for_hex(): void
    {
        $this->get('/api/v2?hex=467b48')->assertOk()->assertExactJson([
            'status' => 'success',
            'data' => ['date' => '2027-05-01', 'hex' => '#467b48', 'name' => 'Kemp Kelly'],
        ]);
    }

    #[DataProvider('months')]
    public function test_month_has_correct_number_of_days(string $month, int $days): void
    {
        $this->get('/api/v2?date=' . $month)
            ->assertOk()
            ->assertJsonCount($days, 'data')
            ->assertJsonPath('data.0.date', "{$month}-01")
            ->assertJsonPath('data.' . ($days - 1) . '.date', "{$month}-{$days}");
    }

    public static function months(): array
    {
        return [
            'february' => ['2027-02', 28],
            'leap year february' => ['2028-02', 29],
            '30 days' => ['2027-04', 30],
            'first month' => ['0000-01', 31],
            'last month' => ['9999-12', 31],
        ];
    }

    #[DataProvider('hexFormats')]
    public function test_returns_date_for_hex(string $hex): void
    {
        $this->get('/api/v2?hex=' . $hex)->assertOk()->assertExactJson([
            'status' => 'success',
            'data' => ['date' => '2027-05-10', 'hex' => '#11dddd', 'name' => 'Fish Boy'],
        ]);
    }

    public static function hexFormats(): array
    {
        return [
            'lowercase' => ['11dddd'],
            'uppercase' => ['11DDDD'],
            'leading hash' => ['%2311dddd'],
        ];
    }

    public function test_hex_without_a_date_returns_404(): void
    {
        $this->get('/api/v2?hex=ffffff')->assertNotFound()->assertExactJson([
            'status' => 'fail',
            'data' => ['hex' => ['No date found for this color.']],
        ]);
    }

    #[DataProvider('invalidQueries')]
    public function test_invalid_request_returns_422(string $query, string $field): void
    {
        $this->get('/api/v2?' . $query)
            ->assertStatus(422)
            ->assertJsonPath('status', 'fail')
            ->assertJsonStructure(['status', 'data' => [$field => [0]]]);
    }

    public static function invalidQueries(): array
    {
        return [
            'impossible date' => ['date=9999-99-99', 'date'],
            'not a leap year' => ['date=2027-02-29', 'date'],
            'wrong date format' => ['date=2027', 'date'],
            'impossible month' => ['date=2027-13', 'date'],
            'one digit month' => ['date=2027-5', 'date'],
            'empty date' => ['date=', 'date'],
            'date array' => ['date[]=2027-04-01', 'date'],
            'short hex' => ['hex=fff', 'hex'],
            'not hex' => ['hex=zzzzzz', 'hex'],
            'empty hex' => ['hex=', 'hex'],
            'hex array' => ['hex[]=11dddd', 'hex'],
            'date and hex' => ['date=2027-05-10&hex=11dddd', 'hex'],
            'month and hex' => ['date=2027-05&hex=11dddd', 'hex'],
        ];
    }

    public function test_unknown_url_uses_v2_error_format(): void
    {
        $this->get('/api/v2/nope')->assertNotFound()->assertExactJson([
            'status' => 'fail',
            'data' => ['message' => 'Not Found'],
        ]);
    }

    public function test_rate_limit_uses_v2_error_format(): void
    {
        for ($i = 0; $i < 60; $i++) {
            $this->get('/api/v2')->assertOk();
        }

        $this->get('/api/v2')
            ->assertTooManyRequests()
            ->assertHeader('Retry-After')
            ->assertJsonPath('status', 'fail');
    }

    public function test_server_error_uses_v2_error_format(): void
    {
        config(['app.debug' => false]);
        $this->mock(ColorOfTheDay::class)->shouldReceive('hexForDate')->andThrow(new RuntimeException('secret'));

        $this->get('/api/v2')->assertStatus(500)->assertExactJson([
            'status' => 'error',
            'data' => ['message' => 'Internal Server Error'],
        ]);
    }

    public function test_allows_cross_origin_requests(): void
    {
        foreach (['/api/v2', '/api/v2?hex=fff'] as $url) {
            $this->get($url, ['Origin' => 'https://example.com'])
                ->assertHeader('Access-Control-Allow-Origin', '*');
        }
    }
}
