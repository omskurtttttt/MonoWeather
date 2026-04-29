<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/settings', function () {
    return Inertia::render('Settings');
})->name('settings');

// City search API (JSON endpoint for autocomplete)
Route::get('/api/search', [SearchController::class, 'search'])->name('search');
