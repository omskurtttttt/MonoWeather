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
        if (strlen($normalizedQuery) < 2) {
            return [];
        }

        $cacheKey = 'geocoding:' . md5($normalizedQuery);

        return $this->rememberNonNull(
            $cacheKey,
            self::GEOCODING_CACHE_TTL,
            fn () => $this->openMeteo->searchCities($normalizedQuery)
        ) ?? [];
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
        $cacheKey = $this->weatherCacheKey($latitude, $longitude, $timezone);

        return $this->rememberNonNull(
            $cacheKey,
            self::CACHE_TTL,
            fn () => $this->openMeteo->getWeather($latitude, $longitude, $timezone)
        );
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
        Cache::forget($this->weatherCacheKey($latitude, $longitude, $timezone));

        return $this->getCachedWeather($latitude, $longitude, $timezone);
    }

    /**
     * Build a consistent, timezone-scoped cache key for weather queries.
     */
    private function weatherCacheKey(float $latitude, float $longitude, string $timezone): string
    {
        // Round to 2 decimal places for cache key consistency
        $lat = round($latitude, 2);
        $lon = round($longitude, 2);
        $normalizedTimezone = strtolower(trim($timezone)) ?: 'auto';

        return "weather:{$lat},{$lon}:" . md5($normalizedTimezone);
    }

    /**
     * Cache a computed value only when it is not null (avoids caching transient API failures).
     */
    private function rememberNonNull(string $key, int $ttl, callable $callback): mixed
    {
        $cached = Cache::get($key);
        if ($cached !== null) {
            return $cached;
        }

        $value = $callback();
        if ($value !== null) {
            Cache::put($key, $value, $ttl);
        }

        return $value;
    }
}
