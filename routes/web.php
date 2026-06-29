<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SavedLocationController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
    ]);
})->name('welcome');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/settings', function () {
    return Inertia::render('Settings');
})->name('settings');

Route::get('/saved-locations', function () {
    return Inertia::render('SavedLocations');
})->name('saved-locations');

Route::get('/map', function () {
    return Inertia::render('Map');
})->name('map');

// City search API (JSON endpoint for autocomplete)
Route::get('/api/search', [SearchController::class, 'search'])->name('search');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/preferences', [ProfileController::class, 'updatePreferences'])->name('profile.preferences');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/api/saved-locations', [SavedLocationController::class, 'index'])->name('saved-locations.index');
    Route::post('/api/saved-locations', [SavedLocationController::class, 'store'])->name('saved-locations.store');
    Route::delete('/api/saved-locations/{id}', [SavedLocationController::class, 'destroy'])->name('saved-locations.destroy');
});

require __DIR__.'/auth.php';
