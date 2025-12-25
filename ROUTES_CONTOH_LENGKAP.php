<?php
/**
 * CONTOH ROUTES LENGKAP UNTUK JEMAAT
 * 
 * Tambahkan ke: routes/web.php
 * 
 * Atau jika menggunakan route groups, masukkan ke grup auth yang sesuai.
 */

use App\Http\Controllers\KhotbahController;
use Illuminate\Support\Facades\Route;

// =====================================================================
// JEMAAT ROUTES (Protected by auth middleware)
// =====================================================================

Route::middleware(['auth:web'])->group(function () {
    
    // Dashboard
    Route::get('/jemaat/dashboard', [DashboardController::class, 'jemaat'])->name('jemaat.dashboard');
    
    // Khotbah detail page (public read, auth for interactions)
    Route::get('/khotbah/{khotbah}', [KhotbahController::class, 'show'])->name('khotbah.show');
    
    // ============================================================
    // INTERACTION ENDPOINTS (All return JSON)
    // ============================================================
    
    // Like toggle
    Route::post('/khotbah/{khotbah}/like', [KhotbahController::class, 'toggleLike'])
        ->name('khotbah.like');
    
    // Bookmark toggle
    Route::post('/khotbah/{khotbah}/bookmark', [KhotbahController::class, 'toggleBookmark'])
        ->name('khotbah.bookmark');
    
    // Done toggle
    Route::post('/khotbah/{khotbah}/done', [KhotbahController::class, 'markAsDone'])
        ->name('khotbah.done');
    
    // Store refleksi
    Route::post('/khotbah/{khotbah}/refleksi', [KhotbahController::class, 'storeRefleksi'])
        ->name('khotbah.refleksi.store');
    
});

/**
 * =====================================================================
 * TESTING ROUTES IN BROWSER
 * =====================================================================
 * 
 * 1. Manual test dengan Postman/curl:
 * 
 *    # Get CSRF token dari halaman khotbah
 *    curl -i http://localhost:8000/khotbah/1
 *    # Copy nilai dari <meta name="csrf-token" content="...">
 * 
 *    # POST like dengan CSRF
 *    curl -X POST http://localhost:8000/khotbah/1/like \
 *      -H "X-CSRF-TOKEN: <token dari step 1>" \
 *      -H "Accept: application/json" \
 *      -H "Content-Type: application/json" \
 *      -H "Cookie: XSRF-TOKEN=<cookie>" \
 *      -c cookies.txt -b cookies.txt
 * 
 * 2. Atau test via Laravel Tinker:
 * 
 *    php artisan tinker
 *    
 *    $user = User::find(1);
 *    auth()->login($user);
 *    
 *    // Test like
 *    $response = $this->post('/khotbah/1/like', [], [
 *        'HTTP_X_CSRF_TOKEN' => csrf_token(),
 *        'HTTP_ACCEPT' => 'application/json'
 *    ]);
 * 
 * 3. Atau test via unit test:
 * 
 *    tests/Feature/KhotbahControllerTest.php
 *    
 *    public function test_toggle_like()
 *    {
 *        $user = User::factory()->create();
 *        $khotbah = Khotbah::factory()->create();
 *        
 *        $response = $this->actingAs($user)
 *            ->postJson('/khotbah/' . $khotbah->id_khotbah . '/like');
 *        
 *        $response->assertStatus(200)
 *            ->assertJsonPath('success', true)
 *            ->assertJsonPath('is_liked', true);
 *    }
 * 
 * =====================================================================
 */
