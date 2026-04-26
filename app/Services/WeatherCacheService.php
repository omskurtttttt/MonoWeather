<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class WeatherCacheService
{
    /**
     * Cache TTL in seconds (15 minutes).
     */
    private const CACHE_TTL = 900;

    /**
     * Cache TTL for geocoding results (24 hours — city coordinates rarely change).
     */
    private const GEOCODING_CACHE_TTL = 86400;

    public function __construct(
        private OpenMeteoService $openMeteo,
    ) {}

    /**
     * Get city search results, cached for 24 hours.
     *
     * @param  string  $query
     * @return array
     */
    public function getCachedCities(string $query): array
    {
        $normalizedQuery = strtolower(trim($query));
        $cacheKey = 'geocoding:' . md5($normalizedQuery);

        return Cache::remember($cacheKey, self::GEOCODING_CACHE_TTL, function () use ($normalizedQuery) {
            return $this->openMeteo->searchCities($normalizedQuery);
        });
    }

    /**
     * Get weather data for coordinates, cached for 15 minutes.
     *
     * @param  float   $latitude
     * @param  float   $longitude
     * @param  string  $timezone
     * @return array|null
     */
    public function getCachedWeather(float $latitude, float $longitude, string $timezone = 'auto'): ?array
    {
        // Round to 2 decimal places for cache key consistency
        $lat = round($latitude, 2);
        $lon = round($longitude, 2);
        $cacheKey = "weather:{$lat},{$lon}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($latitude, $longitude, $timezone) {
            return $this->openMeteo->getWeather($latitude, $longitude, $timezone);
        });
    }

    /**
     * Force-refresh weather data (bypass cache).
     *
     * @param  float   $latitude
     * @param  float   $longitude
     * @param  string  $timezone
     * @return array|null
     */
    public function refreshWeather(float $latitude, float $longitude, string $timezone = 'auto'): ?array
    {
        $lat = round($latitude, 2);
        $lon = round($longitude, 2);
        $cacheKey = "weather:{$lat},{$lon}";

        Cache::forget($cacheKey);

        return $this->getCachedWeather($latitude, $longitude, $timezone);
    }
}
