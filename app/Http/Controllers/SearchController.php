<?php

namespace App\Http\Controllers;

use App\Services\WeatherCacheService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __construct(
        private WeatherCacheService $weatherCache,
    ) {}

    /**
     * Search for cities via the Open-Meteo Geocoding API.
     * Returns JSON for the autocomplete dropdown.
     */
    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'q' => 'required|string|min:2|max:100',
        ]);

        $query = $request->input('q');
        $results = $this->weatherCache->getCachedCities($query);

        return response()->json([
            'results' => $results,
        ]);
    }
}
