<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// City search API (JSON endpoint for autocomplete)
Route::get('/api/search', [SearchController::class, 'search'])->name('search');
