<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SavedLocationController extends Controller
{
    public function index(Request $request)
    {
        $locations = $request->user()->savedLocations;
        return response()->json($locations);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'city_name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $user = $request->user();

        if ($user->savedLocations()->count() >= 10) {
            return response()->json(['message' => 'Maximum of 10 saved locations reached.'], 422);
        }

        // Prevent duplicates
        $exists = $user->savedLocations()
            ->where('latitude', $validated['latitude'])
            ->where('longitude', $validated['longitude'])
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Location already saved.'], 422);
        }

        $order = $user->savedLocations()->max('order') ?? 0;
        $validated['order'] = $order + 1;

        $location = $user->savedLocations()->create($validated);

        return response()->json($location, 201);
    }

    public function destroy(Request $request, $id)
    {
        $location = $request->user()->savedLocations()->findOrFail($id);
        $location->delete();

        return response()->json(['message' => 'Location deleted.']);
    }
}
