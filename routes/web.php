<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\TukangPangkasController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PemesananUserController;
use App\Http\Controllers\AdminAuthController;
use App\Models\Layanan;
use App\Models\TukangPangkas;

// Landing Page
Route::get('/', function () {
    $layanans = Layanan::all();
    $tukangs = TukangPangkas::all();
    return view('landing', compact('layanans', 'tukangs'));
})->name('home');

// ========================
// ===== AUTH PELANGGAN ===
// ========================
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard pelanggan
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth:pelanggan')->name('dashboard');

// ===================
// ===== ADMIN =======
// ===================
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::middleware(['auth:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return redirect('/layanan'); // atau view('admin.dashboard');
    })->name('admin.dashboard');

    // Semua route admin lain
    Route::resource('layanan', LayananController::class);
    Route::resource('tukang_pangkas', TukangPangkasController::class);
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('pemesanan', PemesananController::class);
});

// ==========================
// ===== USER (PELANGGAN) ====
// ==========================
Route::middleware('auth:pelanggan')->group(function () {
    Route::get('/pesan', [PemesananUserController::class, 'create'])->name('pesan.create');
    Route::post('/pesan', [PemesananUserController::class, 'store'])->name('pesan.store');
    Route::get('/struk/{id}', [PemesananUserController::class, 'downloadStruk'])->name('struk.download');
Route::get('/daftar_pemesanan', [PemesananController::class, 'daftarPemesanan'])->name('daftar.pemesanan');

});
