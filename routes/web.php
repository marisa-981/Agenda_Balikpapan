<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\EventPdfController; 

/*
|--------------------------------------------------------------------------
| 1. ROUTE PUBLIK (HOMEPAGE & DETAIL EVENT)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/event/{slug}', [HomeController::class, 'show'])->name('event.show');

// ==========================================
// ROUTE KALENDER VISUAL (BARU DITAMBAHKAN)
// ==========================================
Route::get('/kalender', [HomeController::class, 'calendar'])->name('calendar');
// ==========================================

// ==========================================
// ROUTE PETA SEBARAN ACARA (BARU DITAMBAHKAN)
// ==========================================
Route::get('/peta', [HomeController::class, 'map'])->name('map');
// ==========================================

/*
|--------------------------------------------------------------------------
| 2. ROUTE ADMIN PANEL (DILINDUNGI MIDDLEWARE AUTH)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    
    // Dashboard Admin
    Route::get('/', function () {
        return redirect()->route('admin.events.index');
    })->name('dashboard');

    // CRUD Events (Agenda)
    Route::resource('events', EventController::class);

    // Export PDF Event
    Route::get('/events/{event}/export-pdf', [EventPdfController::class, 'export'])
        ->name('events.export-pdf');

    // ==========================================
    // ROUTE KELOLA KATEGORI (BARU DITAMBAHKAN)
    // ==========================================
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    // ==========================================

    // CRUD Locations (Lokasi & Koordinat)
    Route::resource('locations', LocationController::class);

    // Route Pengaturan Website
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
});

/*
|--------------------------------------------------------------------------
| 3. ROUTE AUTHENTIKASI (LOGIN / REGISTER)
|--------------------------------------------------------------------------
*/
if (file_exists(__DIR__.'/auth.php')) {
    require __DIR__.'/auth.php';
}

/*
|--------------------------------------------------------------------------
| 4. ROUTE SEMENTARA BUAT BIKIN ADMIN (HAPUS SETELAH BERHASIL LOGIN!)
|--------------------------------------------------------------------------
*/
Route::get('/buat-admin', function () {
    // Cek dulu apakah user sudah ada biar gak error duplicate
    if (\App\Models\User::where('email', 'admin@balikpapan.go.id')->exists()) {
        return "User admin sudah ada! Silakan login dengan:<br>
                Email: admin@gmail.com<br>
                Password: password";
    }

    $user = \App\Models\User::create([
        'name' => 'Admin Balikpapan',
        'email' => 'admin@gmail.com',
        'password' => bcrypt('password'), 
    ]);
    
    return "✅ Admin berhasil dibuat!<br><br>
            Silakan login dengan:<br>
            <b>Email:</b> admin@balikpapan.go.id<br>
            <b>Password:</b> password123<br><br>
            <i>(Jangan lupa hapus route ini dari web.php setelah berhasil login demi keamanan)</i>";
});