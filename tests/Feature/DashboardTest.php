<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        Http::preventStrayRequests();
    }

    public function test_dashboard_renders_default_location_with_weather_data(): void
    {
        Http::fake([
            'api.open-meteo.com/*' => Http::response($this->sampleOpenMeteoResponse('Asia/Manila', 29.5), 200),
        ]);

        $response = $this->get('/dashboard');

        $response->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('city', 'Daraga')
            ->where('country', 'Philippines')
            ->where('timezone', 'Asia/Manila')
            ->where('error', null)
            ->where('weather.current.temperature', 29.5)
        );

        Http::assertSentCount(1);
    }

    public function test_dashboard_uses_auto_timezone_when_custom_coordinates_omit_timezone(): void
    {
        Http::fake([
            'api.open-meteo.com/*' => Http::response($this->sampleOpenMeteoResponse('Asia/Tokyo', 18.2), 200),
        ]);

        $response = $this->get('/dashboard?city=Tokyo&country=Japan&lat=35.6895&lon=139.6917');

        $response->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('city', 'Tokyo')
            ->where('country', 'Japan')
            ->where('timezone', 'Asia/Tokyo')
            ->where('error', null)
            ->where('weather.current.temperature', 18.2)
        );

        Http::assertSent(fn ($request) => ($request->data()['timezone'] ?? null) === 'auto');
    }

    public function test_dashboard_rejects_invalid_query_parameters_without_calling_open_meteo(): void
    {
        Http::fake();

        foreach ([
            '/dashboard?lat=999&lon=abc',
            '/dashboard?lat=13.15',
            '/dashboard?lat=13.15&lon=123.69&timezone=Invalid/Zone',
        ] as $url) {
            $this->get($url)->assertOk()->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->where('weather', null)
                ->where('error', 'Invalid location parameters provided.')
            );
        }

        Http::assertNothingSent();
    }

    public function test_dashboard_handles_open_meteo_failure_without_caching_error(): void
    {
        Http::fake([
            'api.open-meteo.com/*' => Http::sequence()
                ->push(null, 500)
                ->push($this->sampleOpenMeteoResponse('Asia/Manila', 30.0), 200),
        ]);

        $this->get('/dashboard')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('weather', null)
            ->where('error', 'Unable to fetch weather data. Please try again later.')
        );

        $this->get('/dashboard')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('error', null)
            ->where('weather.current.temperature', 30)
        );
    }

    private function sampleOpenMeteoResponse(string $timezone, float $temperature): array
    {
        return [
            'latitude' => 13.1575,
            'longitude' => 123.6978,
            'timezone' => $timezone,
            'utc_offset_seconds' => 28800,
            'current' => [
                'temperature_2m' => $temperature,
                'relative_humidity_2m' => 75,
                'apparent_temperature' => $temperature + 2,
                'dew_point_2m' => 23.0,
                'visibility' => 10000,
                'is_day' => 1,
                'precipitation' => 0.0,
                'weather_code' => 1,
                'surface_pressure' => 1012.0,
                'wind_speed_10m' => 12.0,
                'wind_direction_10m' => 90,
                'wind_gusts_10m' => 18.0,
            ],
            'hourly' => [
                'time' => ['2026-12-06T00:00'],
                'temperature_2m' => [$temperature],
                'weather_code' => [1],
                'precipitation_probability' => [10],
                'is_day' => [0],
            ],
            'daily' => [
                'time' => ['2026-12-06'],
                'temperature_2m_max' => [32.0],
                'temperature_2m_min' => [24.0],
                'weather_code' => [1],
                'precipitation_sum' => [0.0],
                'precipitation_probability_max' => [10],
                'sunrise' => ['2026-12-06T06:00'],
                'sunset' => ['2026-12-06T17:30'],
                'uv_index_max' => [7.0],
                'wind_speed_10m_max' => [15.0],
            ],
        ];
    }
}
