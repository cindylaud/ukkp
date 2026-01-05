<?php
// Add these routes to routes/web.php in the web middleware group

// Dashboard Jemaat - Statistik & List
Route::middleware(['auth', 'jemaat'])->prefix('jemaat')->group(function () {
    // Khotbah
    Route::get('/khotbah/belum-dibaca', 'App\Http\Controllers\Jemaat\KhotbahListController@belumDibaca')
        ->name('jemaat.khotbah.belum-dibaca');
    
    Route::get('/khotbah/sudah-dibaca', 'App\Http\Controllers\Jemaat\KhotbahListController@sudahDibaca')
        ->name('jemaat.khotbah.sudah-dibaca');
    
    // Kesaksian
    Route::get('/kesaksian/dibagikan', 'App\Http\Controllers\Jemaat\KesaksianListController@dibagikan')
        ->name('jemaat.kesaksian.dibagikan');
});

// Alternative: Jika ingin di routes/web.php langsung:
/*
Route::middleware(['web', 'auth'])->group(function () {
    Route::prefix('jemaat')->group(function () {
        Route::get('/khotbah/belum-dibaca', [KhotbahListController::class, 'belumDibaca'])->name('jemaat.khotbah.belum-dibaca');
        Route::get('/khotbah/sudah-dibaca', [KhotbahListController::class, 'sudahDibaca'])->name('jemaat.khotbah.sudah-dibaca');
        Route::get('/kesaksian/dibagikan', [KesaksianListController::class, 'dibagikan'])->name('jemaat.kesaksian.dibagikan');
    });
});
*/
