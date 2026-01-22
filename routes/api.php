<?php

use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\ActivityTypeController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LeadSourceController;
use App\Http\Controllers\Api\LeadTypeController;
use App\Http\Controllers\Api\PersonController;
use App\Http\Controllers\Api\LeadController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);
/*
|--------------------------------------------------------------------------
| Protected API Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // Lead Management
    Route::prefix('leads')->group(function () {
        Route::get('/', [LeadController::class, 'index']);
        Route::get('/create', [LeadController::class, 'create']);
        Route::post('/', [LeadController::class, 'store']);
        Route::get('/{lead}', [LeadController::class, 'show']);
        Route::put('/{lead}', [LeadController::class, 'update']);
        Route::delete('/{lead}', [LeadController::class, 'destroy']);
        Route::patch('/{id}/move', [LeadController::class, 'move']); //change stage for lead 
    });

    // Person Management
    Route::prefix('persons')->group(function () {
        Route::get('/search', [PersonController::class, 'search']);
        Route::get('/', [PersonController::class, 'index']);
        Route::post('/', [PersonController::class, 'store']);
        Route::get('/{person}', [PersonController::class, 'show']);
        Route::put('/{person}', [PersonController::class, 'update']);
        Route::delete('/{person}', [PersonController::class, 'destroy']);
    });

    // Activity Management
     Route::prefix('activities')->group(function () {
        Route::get('/', [ActivityController::class, 'index']); 
        Route::post('/', [ActivityController::class, 'store']);     
        Route::get('/{activity}', [ActivityController::class, 'show']);
        Route::put('/{activity}', [ActivityController::class, 'update']);
        Route::delete('/{activity}', [ActivityController::class, 'destroy']);
    });

    // Lookup Tables
    Route::apiResource('lead-sources', LeadSourceController::class);
    Route::apiResource('lead-types', LeadTypeController::class);
    Route::apiResource('activity-types', ActivityTypeController::class);
    Route::post('/logout', [AuthController::class, 'logout']);

});
