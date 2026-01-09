<?php

use App\Http\Controllers\Api\StationController;
use App\Http\Controllers\Api\TripController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| These routes are for the public-facing React frontend (guest users only).
| Admin CRUD operations are handled via Blade views in routes/web.php.
|
*/

// Stations - public list for search dropdowns
Route::get('/stations', [StationController::class, 'index']);

// Trips - public search and viewing
Route::get('/trips/popular', [TripController::class, 'popularRoutes']);
Route::get('/trips/search', [TripController::class, 'search']);
Route::get('/trips/{trip}', [TripController::class, 'show']);
