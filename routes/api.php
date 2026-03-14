<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DestinationController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\ItineraryController;
use App\Http\Controllers\Api\PlaceController;
use App\Http\Controllers\Api\RegionController;
use App\Http\Controllers\Api\SwaggerAnnotationsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public Routes - Authentication
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Public Routes - Places
Route::get('/places', [PlaceController::class, 'index']);
Route::get('/places/{place}', [PlaceController::class, 'show']);

// Public Routes - Categories
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);
Route::get('/categories/{category}/places', [CategoryController::class, 'places']);

// Public Routes - Regions
Route::get('/regions', [RegionController::class, 'index']);
Route::get('/regions/{region}', [RegionController::class, 'show']);
Route::get('/regions/{region}/places', [RegionController::class, 'places']);

// Public itineraries (read-only)
Route::get('/itineraries', [ItineraryController::class, 'index']);
Route::get('/itineraries/{itinerary}', [ItineraryController::class, 'show']);
Route::get('/itineraries/{itinerary}/destinations', [DestinationController::class, 'index']);

// Protected Routes - Destinations (require itinerary ownership)
Route::middleware('auth:sanctum')->prefix('itineraries/{itinerary}')->group(function () {
    Route::post('/destinations', [DestinationController::class, 'store']);
    Route::get('/destinations/{destination}', [DestinationController::class, 'show']);
    Route::put('/destinations/{destination}', [DestinationController::class, 'update']);
    Route::delete('/destinations/{destination}', [DestinationController::class, 'destroy']);
});

// Protected Routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Authentication
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    // Favorites (authenticated users only)
    Route::post('/favorites/{itinerary}', [FavoriteController::class, 'store']);
    Route::delete('/favorites/{itinerary}', [FavoriteController::class, 'destroy']);
    Route::get('/favorites', [FavoriteController::class, 'index']); 

    // Itineraries - CRUD (owner only checks in controller)
    Route::post('/itineraries', [ItineraryController::class, 'store']);
    Route::put('/itineraries/{itinerary}', [ItineraryController::class, 'update']);
    Route::delete('/itineraries/{itinerary}', [ItineraryController::class, 'destroy']);

    // Places - CRUD operations
    Route::post('/places', [PlaceController::class, 'store']);
    Route::put('/places/{place}', [PlaceController::class, 'update']);
    Route::delete('/places/{place}', [PlaceController::class, 'destroy']);

    // Categories - CRUD operations
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{category}', [CategoryController::class, 'update']);
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

    // Regions - CRUD operations
    Route::post('/regions', [RegionController::class, 'store']);
    Route::put('/regions/{region}', [RegionController::class, 'update']);
    Route::delete('/regions/{region}', [RegionController::class, 'destroy']);
});

// API Documentation Routes
Route::get('/documentation', [SwaggerAnnotationsController::class, 'index'])->name('api.documentation');
Route::get('/documentation/api.json', function () {
    return response()->file(storage_path('api-docs/api-docs.json'));
})->name('api.documentation.json');

