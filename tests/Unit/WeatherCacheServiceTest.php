<?php

namespace Tests\Unit;

use App\Services\OpenMeteoService;
use App\Services\WeatherCacheService;
use Illuminate\Support\Facades\Cache;
use Mockery;
use Tests\TestCase;

class WeatherCacheServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_weather_is_cached_for_rounded_coordinates_and_expires_after_fifteen_minutes(): void
    {
        $payload = ['timezone' => 'Asia/Manila', 'current' => ['temperature' => 30]];

        $openMeteo = Mockery::mock(OpenMeteoService::class);
        $openMeteo->shouldReceive('getWeather')
            ->twice()
            ->andReturn($payload);

        $service = new WeatherCacheService($openMeteo);

        $first = $service->getCachedWeather(13.1575, 123.6978, 'Asia/Manila');
        $second = $service->getCachedWeather(13.156, 123.696, 'Asia/Manila');

        $this->assertSame($payload, $first);
        $this->assertSame($payload, $second);

        $this->travel(16)->minutes();

        $afterExpiry = $service->getCachedWeather(13.1575, 123.6978, 'Asia/Manila');
        $this->assertSame($payload, $afterExpiry);
    }

    public function test_weather_cache_separates_different_timezones_for_same_coordinates(): void
    {
        $tokyoPayload = ['timezone' => 'Asia/Tokyo', 'current' => ['temperature' => 18]];
        $utcPayload = ['timezone' => 'UTC', 'current' => ['temperature' => 18]];

        $openMeteo = Mockery::mock(OpenMeteoService::class);
        $openMeteo->shouldReceive('getWeather')
            ->once()
            ->with(35.6895, 139.6917, 'Asia/Tokyo')
            ->andReturn($tokyoPayload);
        $openMeteo->shouldReceive('getWeather')
            ->once()
            ->with(35.6895, 139.6917, 'UTC')
            ->andReturn($utcPayload);

        $service = new WeatherCacheService($openMeteo);

        $this->assertSame($tokyoPayload, $service->getCachedWeather(35.6895, 139.6917, 'Asia/Tokyo'));
        $this->assertSame($utcPayload, $service->getCachedWeather(35.6895, 139.6917, 'UTC'));
    }

    public function test_failed_weather_response_is_not_cached(): void
    {
        $recoveredPayload = ['timezone' => 'UTC', 'current' => ['temperature' => 22]];

        $openMeteo = Mockery::mock(OpenMeteoService::class);
        $openMeteo->shouldReceive('getWeather')
            ->twice()
            ->with(10.0, 20.0, 'UTC')
            ->andReturn(null, $recoveredPayload);

        $service = new WeatherCacheService($openMeteo);

        $this->assertNull($service->getCachedWeather(10.0, 20.0, 'UTC'));
        $this->assertSame($recoveredPayload, $service->getCachedWeather(10.0, 20.0, 'UTC'));
    }

    public function test_failed_geocoding_lookup_is_not_cached(): void
    {
        $recoveredCities = [['id' => 1, 'name' => 'Manila']];

        $openMeteo = Mockery::mock(OpenMeteoService::class);
        $openMeteo->shouldReceive('searchCities')
            ->twice()
            ->with('manila')
            ->andReturn(null, $recoveredCities);

        $service = new WeatherCacheService($openMeteo);

        $this->assertSame([], $service->getCachedCities('Manila'));
        $this->assertSame($recoveredCities, $service->getCachedCities('Manila'));
    }

    public function test_valid_empty_geocoding_result_is_cached_with_normalized_query(): void
    {
        $openMeteo = Mockery::mock(OpenMeteoService::class);
        $openMeteo->shouldReceive('searchCities')
            ->once()
            ->with('nowhere')
            ->andReturn([]);

        $service = new WeatherCacheService($openMeteo);

        $this->assertSame([], $service->getCachedCities('  Nowhere  '));
        $this->assertSame([], $service->getCachedCities('nowhere'));
    }

    public function test_short_geocoding_query_skips_open_meteo_service(): void
    {
        $openMeteo = Mockery::mock(OpenMeteoService::class);
        $openMeteo->shouldNotReceive('searchCities');

        $service = new WeatherCacheService($openMeteo);

        $this->assertSame([], $service->getCachedCities('a'));
        $this->assertSame([], $service->getCachedCities('   '));
    }
}
