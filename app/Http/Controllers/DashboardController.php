<?php

namespace App\Http\Controllers;

use App\Services\WeatherCacheService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Default city when no search query is provided.
     */
    private const DEFAULT_CITY = 'Daraga';
    private const DEFAULT_COUNTRY = 'Philippines';
    private const DEFAULT_LAT = 13.1575;
    private const DEFAULT_LON = 123.6978;
    private const DEFAULT_TIMEZONE = 'Asia/Manila';

    public function __construct(
        private WeatherCacheService $weatherCache,
    ) {}

    /**
     * Display the weather dashboard.
     *
     * Accepts optional query parameters:
     *   - city: City name to display
     *   - country: Country name
     *   - lat: Latitude
     *   - lon: Longitude
     *   - timezone: IANA timezone string
     */
    public function index(Request $request): Response
    {
        $city = $request->input('city', self::DEFAULT_CITY);
        $country = $request->input('country', self::DEFAULT_COUNTRY);
        $latitude = (float) $request->input('lat', self::DEFAULT_LAT);
        $longitude = (float) $request->input('lon', self::DEFAULT_LON);
        $timezone = $request->input('timezone', self::DEFAULT_TIMEZONE);

        // Fetch weather data (cached for 15 minutes)
        $weather = $this->weatherCache->getCachedWeather($latitude, $longitude, $timezone);

        // Handle API failure gracefully
        if ($weather === null) {
            return Inertia::render('Dashboard', [
                'city' => $city,
                'country' => $country,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'timezone' => $timezone,
                'weather' => null,
                'error' => 'Unable to fetch weather data. Please try again later.',
            ]);
        }

        return Inertia::render('Dashboard', [
            'city' => $city,
            'country' => $country,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'timezone' => $timezone,
            'weather' => $weather,
            'error' => null,
        ]);
    }
}
