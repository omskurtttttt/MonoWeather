<?php

namespace App\Http\Controllers;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
            'city_name' => ['required', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'timezone' => ['nullable', 'string', 'max:64', 'timezone:all'],
        ]);

        $validated['country'] = $validated['country'] ?? '';
        $validated['latitude'] = round((float) $validated['latitude'], 8);
        $validated['longitude'] = round((float) $validated['longitude'], 8);

        $user = $request->user();

        try {
            $result = DB::transaction(function () use ($user, $validated) {
                $user->savedLocations()->lockForUpdate()->get(['id']);

                if ($user->savedLocations()->count() >= 10) {
                    return ['error' => 'Maximum of 10 saved locations reached.'];
                }

                $exists = $user->savedLocations()
                    ->where('latitude', $validated['latitude'])
                    ->where('longitude', $validated['longitude'])
                    ->exists();

                if ($exists) {
                    return ['error' => 'Location already saved.'];
                }

                $order = $user->savedLocations()->max('order') ?? 0;
                $validated['order'] = $order + 1;

                return ['location' => $user->savedLocations()->create($validated)];
            });
        } catch (UniqueConstraintViolationException) {
            return response()->json(['message' => 'Location already saved.'], 422);
        }

        if (isset($result['error'])) {
            return response()->json(['message' => $result['error']], 422);
        }

        return response()->json($result['location'], 201);
    }

    public function destroy(Request $request, $id)
    {
        $location = $request->user()->savedLocations()->findOrFail($id);
        $location->delete();

        return response()->json(['message' => 'Location deleted.']);
    }
}
