<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KhotbahController;
use App\Http\Controllers\KesaksianController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
    // Admin routes
    Route::middleware('role:admin')->group(function () {
        Route::post('/gembala', [AuthController::class, 'createGembala']);
    });
    
    // Khotbah routes
    Route::middleware('role:gembala')->group(function () {
        Route::post('/khotbah', [KhotbahController::class, 'store']);
        Route::put('/khotbah/{id}', [KhotbahController::class, 'update']);
        Route::delete('/khotbah/{id}', [KhotbahController::class, 'destroy']);
    });
    
    // Routes for all authenticated users
    Route::get('/khotbah', [KhotbahController::class, 'index']);
    Route::get('/khotbah/{id}', [KhotbahController::class, 'show']);
    Route::post('/khotbah/{id}/done', [KhotbahController::class, 'markAsDone']);
    
    // Kesaksian routes
    Route::get('/kesaksian', [KesaksianController::class, 'index']);
    Route::post('/kesaksian', [KesaksianController::class, 'store']);
    Route::get('/kesaksian/{id}', [KesaksianController::class, 'show']);
    Route::put('/kesaksian/{id}', [KesaksianController::class, 'update']);
    Route::delete('/kesaksian/{id}', [KesaksianController::class, 'destroy']);
    
    // Admin/Gembala only
    Route::middleware('role:admin,gembala')->group(function () {
        Route::put('/kesaksian/{id}/status', [KesaksianController::class, 'updateStatus']);
    });
});