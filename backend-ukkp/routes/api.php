<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KhotbahController;
use App\Http\Controllers\KesaksianController;
use App\Http\Controllers\RiwayatValidasiController;
use App\Http\Controllers\ProcessController;
use App\Http\Controllers\Api\AlkitabController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes (tanpa auth)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Alkitab API (public - untuk dropdown ayat referensi)
Route::get('/alkitab/kitab', [AlkitabController::class, 'getKitab']);
Route::get('/alkitab/pasal', [AlkitabController::class, 'getPasal']);
Route::get('/alkitab/ayat', [AlkitabController::class, 'getAyat']);
Route::get('/alkitab/firman', [AlkitabController::class, 'getFirman']);

// Public status endpoint untuk polling dari admin Blade (tidak perlu Sanctum token)
Route::get('/khotbah/{id}/status', [KhotbahController::class, 'getSummaryStatus']);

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
        // User management
        Route::get('/users', [UserController::class, 'index']);
        
        // Validasi Kesaksian
        Route::put('/kesaksian/{id}/status', [KesaksianController::class, 'updateStatus']);
        
        // Riwayat Validasi
        Route::get('/riwayat-validasi', [RiwayatValidasiController::class, 'index']);
        Route::post('/riwayat-validasi', [RiwayatValidasiController::class, 'store']);
        Route::get('/riwayat-validasi/{id}', [RiwayatValidasiController::class, 'show']);

        // Topik Khotbah Management
        Route::post('/topik', [KhotbahController::class, 'createTopic']);
        Route::put('/topik/{id}', [KhotbahController::class, 'updateTopic']);
        Route::delete('/topik/{id}', [KhotbahController::class, 'deleteTopic']);
    });

    // User routes (with permission check in controller)
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::get('/users/{id}/stats', [UserController::class, 'getStats']);
    
    // Audio Processing Pipeline (STT → Cleaning → Summarization)
    Route::post('/process-audio', [ProcessController::class, 'processAudio']);
    
    // Khotbah Processing Routes (Staged)
    Route::post('/khotbah/{id}/process', [KhotbahController::class, 'startProcessing']); // Stage 1: STT + Cleaning
    Route::post('/khotbah/{id}/summarize', [KhotbahController::class, 'startSummarization']); // Stage 2: Summarization
});