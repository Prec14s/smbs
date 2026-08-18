<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisSampahController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NasabahController;
use App\Http\Controllers\PenarikanController;
use App\Http\Controllers\Portal\NasabahPortalController;
use App\Http\Controllers\SetoranController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Area panel pengelolaan: Super Admin, Admin, Petugas
    Route::middleware('staff')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Petugas & Admin bisa melihat daftar jenis sampah
        Route::get('/jenis-sampah', [JenisSampahController::class, 'index'])->name('jenis-sampah.index');

        // Petugas & Admin bisa mengelola nasabah & membuat transaksi
        Route::resource('nasabah', NasabahController::class)->except(['destroy']);
        Route::resource('setoran', SetoranController::class)->only(['index', 'create', 'store', 'show']);
        Route::resource('penarikan', PenarikanController::class)->only(['index', 'create', 'store', 'show']);

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

        // Khusus Admin & Super Admin: Kelola master jenis sampah, hapus data nasabah/transaksi
        Route::middleware('admin')->group(function () {
            Route::resource('jenis-sampah', JenisSampahController::class)->except(['index'])->parameters(['jenis-sampah' => 'jenisSampah']);
            Route::delete('/nasabah/{nasabah}', [NasabahController::class, 'destroy'])->name('nasabah.destroy');
            Route::delete('/setoran/{setoran}', [SetoranController::class, 'destroy'])->name('setoran.destroy');
            Route::delete('/penarikan/{penarikan}', [PenarikanController::class, 'destroy'])->name('penarikan.destroy');
        });

        // Khusus Super Admin: Manajemen User
        Route::middleware('super_admin')->group(function () {
            Route::resource('users', UserController::class)->except(['show']);
        });
    });

    // Area portal mandiri: khusus role Nasabah
    Route::middleware('nasabah_portal')->prefix('portal')->name('portal.')->group(function () {
        Route::get('/dashboard', [NasabahPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/riwayat-setoran', [NasabahPortalController::class, 'riwayatSetoran'])->name('riwayat-setoran');
        Route::get('/riwayat-penarikan', [NasabahPortalController::class, 'riwayatPenarikan'])->name('riwayat-penarikan');
    });
});
