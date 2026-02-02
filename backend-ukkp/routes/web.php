<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\KhotbahController;
use App\Http\Controllers\Jemaat\KhotbahWebController;
use App\Http\Controllers\Jemaat\RefleksiWebController as JemaatRefleksiWebController;
use App\Http\Controllers\Jemaat\BookmarkWebController as JemaatBookmarkWebController;
use App\Http\Controllers\KesaksianController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RefleksiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Jemaat\KhotbahListController;
use App\Http\Controllers\Jemaat\KesaksianListController;
use App\Http\Controllers\Admin\AdminKhotbahController;
use App\Http\Controllers\Admin\AdminKesaksianController;
use App\Http\Controllers\Admin\AdminUserController;

// Public Routes
Route::get('/', [PageController::class, 'landing'])->name('landing');

// Guest Show Pages (Read-Only)
Route::get('/khotbah-guest/{khotbah}', [PageController::class, 'showKhotbahGuest'])->name('khotbah.guest-show');
Route::get('/kesaksian-guest/{kesaksian}', [PageController::class, 'showKesaksianGuest'])->name('kesaksian.guest-show');

Route::get('/dashboard', function () {
    return redirect()->route('jemaat.dashboard');
})->name('dashboard');

// Public Read-Only Routes (Khotbah & Kesaksian - No Login Required)
Route::prefix('khotbah')->name('khotbah.')->group(function () {
    // Public views - bisa dibaca tanpa login
    Route::get('/', [KhotbahWebController::class, 'index'])->name('index');
    Route::get('/{khotbah}', [KhotbahWebController::class, 'show'])->name('show');
});

Route::prefix('kesaksian')->name('kesaksian.')->group(function () {
    // Public views - bisa dibaca tanpa login
    Route::get('/', [KesaksianController::class, 'index'])->name('index');
    Route::get('/{kesaksian}', [KesaksianController::class, 'show'])
        ->whereNumber('kesaksian')
        ->name('show');
});

// Authentication Routes - UNIFIED (Semua role login disini)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->name('register.submit');
});

// Jemaat Dashboard (Protected)
Route::middleware(['auth', 'roles:jemaat'])->prefix('jemaat')->name('jemaat.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'jemaat'])->name('dashboard');
    
    // Khotbah filtered lists
    Route::get('khotbah/belum-dibaca', [KhotbahListController::class, 'belumDibaca'])->name('khotbah.belum-dibaca');
    Route::get('khotbah/sudah-dibaca', [KhotbahListController::class, 'sudahDibaca'])->name('khotbah.sudah-dibaca');
    
    // Kesaksian filtered lists
    Route::get('kesaksian/dibagikan', [KesaksianListController::class, 'dibagikan'])->name('kesaksian.dibagikan');
});

Route::middleware(['auth', 'roles:jemaat'])->get('jemaat/kesaksian-saya', [KesaksianController::class, 'mine'])->name('kesaksian.mine');

// Protected Routes (Jemaat)
Route::middleware('auth')->group(function () {
    // User Profile & Settings
    Route::get('profile', [UserController::class, 'show'])->name('profile.show');
    Route::put('profile', [UserController::class, 'update'])->name('profile.update');
    Route::match(['get', 'post'], 'logout', [AuthController::class, 'logout'])->name('logout');

    // Khotbah Routes - Interactive Actions (Harus Login)
    Route::prefix('khotbah')->name('khotbah.')->group(function () {
        // Get interaction state
        Route::get('/{khotbah}/state', [KhotbahController::class, 'getInteractionState'])->name('state');
        
        // Actions (like, bookmark, etc) - require auth
        Route::post('/{khotbah}/like', [KhotbahController::class, 'toggleLike'])->name('like');
        Route::post('/{khotbah}/bookmark', [KhotbahController::class, 'toggleBookmark'])->name('bookmark');
        Route::post('/{khotbah}/done', [KhotbahController::class, 'markAsDone'])->name('done');
        Route::get('/{khotbah}/share', [KhotbahController::class, 'generateShareLink'])->name('share');
        
        // Refleksi actions
        Route::post('/{khotbah}/refleksi', [RefleksiController::class, 'store'])->name('refleksi.store');
        Route::delete('/{khotbah}/refleksi/{refleksi}', [RefleksiController::class, 'destroy'])->name('refleksi.destroy');
    });

    // Jemaat: Refleksi list & Bookmarks list
    Route::get('refleksi-saya', [JemaatRefleksiWebController::class, 'index'])->name('jemaat.refleksi.index');
    Route::get('bookmark', [JemaatBookmarkWebController::class, 'index'])->name('jemaat.bookmarks.index');

    // Direct Messages (basic inbox)
    Route::get('dm', [\App\Http\Controllers\DirectMessageController::class, 'index'])->name('dm.inbox');
    Route::post('dm/send', [\App\Http\Controllers\DirectMessageController::class, 'store'])->name('dm.send');

    // Kesaksian Routes - Interactive Actions (Hanya Jemaat)
    Route::middleware('roles:jemaat')->prefix('kesaksian')->name('kesaksian.')->group(function () {
        Route::get('/create', [KesaksianController::class, 'create'])->name('create');
        Route::post('/', [KesaksianController::class, 'store'])->name('store');
        Route::post('/{kesaksian}/like', [KesaksianController::class, 'toggleLike'])->name('like');
        Route::post('/{kesaksian}/comment', [KesaksianController::class, 'storeComment'])->name('comment');
        Route::post('/{kesaksian}/share', [KesaksianController::class, 'share'])->name('share');
        Route::post('/{kesaksian}/report', [KesaksianController::class, 'report'])->name('report');
    });
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Protected Admin Routes
    Route::middleware(['auth', 'roles:admin'])->group(function () {
        Route::get('dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        // Admin Khotbah Management
        Route::resource('khotbah', AdminKhotbahController::class);
        // Re-run STT & summarization for an existing khotbah
        Route::post('khotbah/{khotbah}/run-stt', [AdminKhotbahController::class, 'runSTT'])->name('khotbah.runstt');
        // Manual re-summarize via Vertex AI
        Route::post('khotbah/{khotbah}/resummarize', [AdminKhotbahController::class, 'resummarize'])->name('khotbah.resummarize');
        // Progress polling endpoint
        Route::get('khotbah/{khotbah}/progress', [AdminKhotbahController::class, 'progress'])->name('khotbah.progress');
        // Real-time processing status (Cache-based)
        Route::get('khotbah/{khotbah}/processing-status', [AdminKhotbahController::class, 'processingStatus'])->name('khotbah.processing-status');
        // STT processing endpoint
        Route::post('khotbah/{khotbah}/process-stt', [AdminKhotbahController::class, 'processStt'])->name('khotbah.process-stt');
        // Summarization endpoint
        Route::post('khotbah/{khotbah}/summarize', [AdminKhotbahController::class, 'summarize'])->name('khotbah.summarize');
        // Polling ringkasan untuk admin (tanpa Sanctum)
        Route::get('khotbah/{khotbah}/summary-status', [AdminKhotbahController::class, 'summaryStatus'])->name('khotbah.summary-status');
        
        // Workflow: Step 3 - Process STT & TextRank
        Route::get('khotbah/{khotbah}/process', [AdminKhotbahController::class, 'process'])->name('khotbah.process');
        Route::post('khotbah/{khotbah}/send-to-gembala', [AdminKhotbahController::class, 'sendToGembala'])->name('khotbah.send-to-gembala');
        
        // Workflow: Accept gembala revision & publish
        Route::post('khotbah/{khotbah}/accept-revision', [AdminKhotbahController::class, 'acceptRevision'])->name('khotbah.accept-revision');
        Route::post('khotbah/{khotbah}/publish', [AdminKhotbahController::class, 'publish'])->name('khotbah.publish');
        
        // API endpoints for ayat referensi
        Route::get('api/ayat/pasal/{kitab}', [AdminKhotbahController::class, 'getPasal'])->name('api.ayat.pasal');
        Route::get('api/ayat/ayat/{kitab}/{pasal}', [AdminKhotbahController::class, 'getAyat'])->name('api.ayat.ayat');
        // Ayat range management (AJAX)
        Route::post('khotbah/{khotbah}/ayat-range', [AdminKhotbahController::class, 'addAyatRange'])->name('khotbah.ayat-range');
        Route::delete('khotbah/{khotbah}/ayat', [AdminKhotbahController::class, 'removeAyat'])->name('khotbah.ayat-remove');
        Route::delete('khotbah/{khotbah}/ayat-referensi', [AdminKhotbahController::class, 'deleteAyatReferensi'])->name('khotbah.ayat-delete');
        Route::get('khotbah/{khotbah}/ayat-list', [AdminKhotbahController::class, 'getAyatList'])->name('khotbah.ayat-list');
        
        // Admin Kesaksian Management
        // NOTE: let the specific paths register BEFORE the resource to avoid /reports being captured by {kesaksian}
        Route::get('kesaksian/reports', [AdminKesaksianController::class, 'reports'])->name('kesaksian.reports');
        Route::post('kesaksian/{kesaksian}/moderate', [AdminKesaksianController::class, 'moderate'])->name('kesaksian.moderate');
        Route::resource('kesaksian', AdminKesaksianController::class);
        
        // Review Kesaksian - untuk moderasi komentar & laporan
        Route::get('review-kesaksian', [\App\Http\Controllers\Admin\ReviewKesaksianController::class, 'index'])->name('review-kesaksian.index');
        Route::get('review-kesaksian/{id_review}', [\App\Http\Controllers\Admin\ReviewKesaksianController::class, 'show'])->name('review-kesaksian.show');
        Route::post('review-kesaksian/{id_review}/restore', [\App\Http\Controllers\Admin\ReviewKesaksianController::class, 'restore'])->name('review-kesaksian.restore');
        Route::delete('review-kesaksian/{id_review}', [\App\Http\Controllers\Admin\ReviewKesaksianController::class, 'destroy'])->name('review-kesaksian.destroy');
        
        // Admin User Management
        Route::resource('users', AdminUserController::class);
        Route::post('users/{user}/verify', [AdminUserController::class, 'verify'])->name('users.verify');
    });
});

// Gembala Routes
Route::middleware(['auth', 'roles:gembala'])->prefix('gembala')->name('gembala.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'gembala'])->name('dashboard');
    
    // Khotbah detail & validation (for gembala to review and edit final versions)
    Route::get('/khotbah/{khotbah}', [\App\Http\Controllers\Gembala\KhotbahController::class, 'show'])->name('khotbah.show');
    Route::post('/khotbah/{khotbah}/save', [\App\Http\Controllers\Gembala\KhotbahController::class, 'saveDraft'])->name('khotbah.save');
    Route::post('/khotbah/{khotbah}/validate', [\App\Http\Controllers\Gembala\KhotbahController::class, 'validateAndSend'])->name('khotbah.validate');
    // Approve without edits: copy initial to final and mark as validated
    Route::post('/khotbah/{khotbah}/approve', [\App\Http\Controllers\Gembala\KhotbahController::class, 'approve'])->name('khotbah.approve');
    
    // API untuk ayat referensi (used by both ValidationController and KhotbahController)
    Route::get('/api/ayat/pasal/{kitab}', [\App\Http\Controllers\Gembala\KhotbahController::class, 'getPasal'])->name('api.ayat.pasal');
    Route::get('/api/ayat/ayat/{kitab}/{pasal}', [\App\Http\Controllers\Gembala\KhotbahController::class, 'getAyat'])->name('api.ayat.ayat');
    
    // Ayat range management (AJAX)
    Route::post('/khotbah/{khotbah}/ayat-range', [\App\Http\Controllers\Gembala\KhotbahController::class, 'addAyatRange'])->name('khotbah.ayat-range');
    Route::delete('/khotbah/{khotbah}/ayat', [\App\Http\Controllers\Gembala\KhotbahController::class, 'removeAyat'])->name('khotbah.ayat-remove');
    Route::get('/khotbah/{khotbah}/ayat-list', [\App\Http\Controllers\Gembala\KhotbahController::class, 'getAyatList'])->name('khotbah.ayat-list');
});

// Jemaat Routes
Route::middleware(['auth', 'roles:jemaat,admin,gembala'])->group(function () {
    Route::get('/jemaat/dashboard', [DashboardController::class, 'jemaat'])->name('jemaat.dashboard');
});

// API Routes (Alkitab data - public access)
Route::prefix('api/alkitab')->group(function () {
    Route::get('/pasal', [\App\Http\Controllers\Api\AlkitabController::class, 'getPasal']);
    Route::get('/ayat', [\App\Http\Controllers\Api\AlkitabController::class, 'getAyat']);
    Route::get('/firman', [\App\Http\Controllers\Api\AlkitabController::class, 'getFirman']);
});
