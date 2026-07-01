<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenMeteoService
{
    /**
     * Base URLs for Open-Meteo APIs.
     */
    private const GEOCODING_URL = 'https://geocoding-api.open-meteo.com/v1/search';
    private const WEATHER_URL = 'https://api.open-meteo.com/v1/forecast';

    /**
     * Search for cities using the Open-Meteo Geocoding API.
     *
     * @param  string  $query  The city name to search for.
     * @param  int     $count  Maximum number of results.
     * @return array   Array of city results, each containing: id, name, latitude, longitude, country, timezone, admin1 (state/region).
     */
    public function searchCities(string $query, int $count = 8): array
    {
        if (strlen(trim($query)) < 2) {
            return [];
        }

        try {
            $response = Http::timeout(10)
                ->when(app()->environment('local'), fn ($h) => $h->withoutVerifying())
                ->get(self::GEOCODING_URL, [
                    'name' => trim($query),
                    'count' => $count,
                    'language' => 'en',
                    'format' => 'json',
                ]);

            if ($response->failed()) {
                Log::warning('Open-Meteo Geocoding API request failed', [
                    'query' => $query,
                    'status' => $response->status(),
                ]);
                return [];
            }

            $data = $response->json();
            $results = $data['results'] ?? [];

            return array_map(function (array $city) {
                return [
                    'id' => $city['id'],
                    'name' => $city['name'],
                    'latitude' => round($city['latitude'], 4),
                    'longitude' => round($city['longitude'], 4),
                    'country' => $city['country'] ?? '',
                    'admin1' => $city['admin1'] ?? '',
                    'timezone' => $city['timezone'] ?? 'UTC',
                ];
            }, $results);
        } catch (\Exception $e) {
            Log::error('Open-Meteo Geocoding API exception', [
                'query' => $query,
                'error' => $e->getMessage(),
            ]);
            return [];
        }
    }

    /**
     * Fetch comprehensive weather data from the Open-Meteo Weather API.
     *
     * @param  float   $latitude
     * @param  float   $longitude
     * @param  string  $timezone  IANA timezone string (e.g., "Asia/Manila").
     * @return array|null  Standardized weather data array, or null on failure.
     */
    public function getWeather(float $latitude, float $longitude, string $timezone = 'auto'): ?array
    {
        try {
            $response = Http::timeout(15)
                ->when(app()->environment('local'), fn ($h) => $h->withoutVerifying())
                ->get(self::WEATHER_URL, [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'timezone' => $timezone,

                // Current weather parameters
                'current' => implode(',', [
                    'temperature_2m',
                    'relative_humidity_2m',
                    'apparent_temperature',
                    'dew_point_2m',
                    'visibility',
                    'is_day',
                    'precipitation',
                    'weather_code',
                    'surface_pressure',
                    'wind_speed_10m',
                    'wind_direction_10m',
                    'wind_gusts_10m',
                ]),

                // Hourly forecast parameters (next 24 hours)
                'hourly' => implode(',', [
                    'temperature_2m',
                    'weather_code',
                    'precipitation_probability',
                    'is_day',
                ]),

                // Daily forecast parameters (7 days)
                'daily' => implode(',', [
                    'temperature_2m_max',
                    'temperature_2m_min',
                    'weather_code',
                    'precipitation_sum',
                    'precipitation_probability_max',
                    'sunrise',
                    'sunset',
                    'uv_index_max',
                    'wind_speed_10m_max',
                ]),

                // Only get 24 hours of hourly data
                'forecast_hours' => 24,
                'forecast_days' => 7,
            ]);

            if ($response->failed()) {
                Log::warning('Open-Meteo Weather API request failed', [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'status' => $response->status(),
                ]);
                return null;
            }

            $data = $response->json();

            return $this->standardizeWeatherResponse($data);
        } catch (\Exception $e) {
            Log::error('Open-Meteo Weather API exception', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Standardize the raw Open-Meteo response into our app's data structure.
     */
    private function standardizeWeatherResponse(array $data): array
    {
        $current = $data['current'] ?? [];
        $hourly = $data['hourly'] ?? [];
        $daily = $data['daily'] ?? [];

        return [
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'timezone' => $data['timezone'] ?? 'UTC',
            'utc_offset_seconds' => $data['utc_offset_seconds'] ?? 0,

            'current' => [
                'temperature' => $current['temperature_2m'] ?? null,
                'apparent_temperature' => $current['apparent_temperature'] ?? null,
                'dew_point' => $current['dew_point_2m'] ?? null,
                'visibility' => $current['visibility'] ?? null,
                'humidity' => $current['relative_humidity_2m'] ?? null,
                'precipitation' => $current['precipitation'] ?? 0,
                'weather_code' => $current['weather_code'] ?? 0,
                'is_day' => (bool) ($current['is_day'] ?? true),
                'pressure' => $current['surface_pressure'] ?? null,
                'wind_speed' => $current['wind_speed_10m'] ?? null,
                'wind_direction' => $current['wind_direction_10m'] ?? null,
                'wind_gusts' => $current['wind_gusts_10m'] ?? null,
            ],

            'hourly' => [
                'time' => $hourly['time'] ?? [],
                'temperature' => $hourly['temperature_2m'] ?? [],
                'weather_code' => $hourly['weather_code'] ?? [],
                'precipitation_probability' => $hourly['precipitation_probability'] ?? [],
                'is_day' => $hourly['is_day'] ?? [],
            ],

            'daily' => [
                'time' => $daily['time'] ?? [],
                'temperature_max' => $daily['temperature_2m_max'] ?? [],
                'temperature_min' => $daily['temperature_2m_min'] ?? [],
                'weather_code' => $daily['weather_code'] ?? [],
                'precipitation_sum' => $daily['precipitation_sum'] ?? [],
                'precipitation_probability_max' => $daily['precipitation_probability_max'] ?? [],
                'sunrise' => $daily['sunrise'] ?? [],
                'sunset' => $daily['sunset'] ?? [],
                'uv_index_max' => $daily['uv_index_max'] ?? [],
                'wind_speed_max' => $daily['wind_speed_10m_max'] ?? [],
            ],

            'fetched_at' => now()->toIso8601String(),
        ];
    }
}
