<?php

namespace App\Http\Controllers;

use App\Services\WeatherCacheService;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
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
        $validator = Validator::make($request->query(), [
            'city' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:255'],
            'lat' => ['nullable', 'required_with:lon', 'numeric', 'between:-90,90'],
            'lon' => ['nullable', 'required_with:lat', 'numeric', 'between:-180,180'],
            'timezone' => [
                'nullable',
                'string',
                'max:64',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value !== 'auto' && ! in_array($value, DateTimeZone::listIdentifiers(DateTimeZone::ALL_WITH_BC), true)) {
                        $fail("The {$attribute} must be a valid IANA timezone or 'auto'.");
                    }
                },
            ],
        ]);

        if ($validator->fails()) {
            return Inertia::render('Dashboard', [
                'city' => self::DEFAULT_CITY,
                'country' => self::DEFAULT_COUNTRY,
                'latitude' => self::DEFAULT_LAT,
                'longitude' => self::DEFAULT_LON,
                'timezone' => self::DEFAULT_TIMEZONE,
                'weather' => null,
                'error' => 'Invalid location parameters provided.',
            ]);
        }

        $validated = $validator->validated();
        $hasCoordinates = isset($validated['lat'], $validated['lon']);

        $city = $validated['city'] ?? ($hasCoordinates ? 'Custom Location' : self::DEFAULT_CITY);
        $country = $validated['country'] ?? ($hasCoordinates ? '' : self::DEFAULT_COUNTRY);
        $latitude = $hasCoordinates ? (float) $validated['lat'] : self::DEFAULT_LAT;
        $longitude = $hasCoordinates ? (float) $validated['lon'] : self::DEFAULT_LON;
        $timezone = $validated['timezone'] ?? ($hasCoordinates ? 'auto' : self::DEFAULT_TIMEZONE);

        // Fetch weather data (cached for 15 minutes)
        $weather = $this->weatherCache->getCachedWeather($latitude, $longitude, $timezone);

        return Inertia::render('Dashboard', [
            'city' => $city,
            'country' => $country,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'timezone' => $weather['timezone'] ?? $timezone,
            'weather' => $weather,
            'error' => $weather === null
                ? 'Unable to fetch weather data. Please try again later.'
                : null,
        ]);
    }
}
