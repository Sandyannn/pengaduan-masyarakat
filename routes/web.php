<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporan;
use App\Http\Controllers\Admin\TanggapanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Masyarakat\PengaduanController;
use App\Http\Controllers\Masyarakat\LaporanController as PublicLaporan;
use Illuminate\Support\Facades\Route;

use App\Models\Pengaduan;

Route::get('/', function () {
    $laporans = Pengaduan::with('user')
                ->where('status', '!=', 'dikirim') // Opsional: Hanya tampilkan yang sudah diproses/selesai
                ->latest()
                ->take(6) // Ambil 6 laporan terbaru saja untuk landing page
                ->get();

    return view('welcome', compact('laporans'));
});;

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(['role:admin,petugas'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/laporan', [AdminLaporan::class, 'index'])->name('laporan.index');
        Route::post('/tanggapan', [TanggapanController::class, 'store'])->name('tanggapan.store');
        Route::patch('/tanggapan/{id}/proses', [TanggapanController::class, 'updateStatus'])->name('tanggapan.proses');
        Route::get('/laporan/{id}', [AdminLaporan::class, 'show'])->name('laporan.show');

        Route::middleware(['role:admin'])->group(function () {
            Route::resource('users', UserController::class);
        });
    });

    Route::middleware(['role:masyarakat'])->name('masyarakat.')->group(function () {
        Route::get('/dashboard', [PengaduanController::class, 'index'])->name('dashboard');

        Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');

        Route::get('/laporan', [PublicLaporan::class, 'index'])->name('laporan.index');
        Route::get('/laporan/{id}', [PublicLaporan::class, 'show'])->name('laporan.show');
    });
});

require __DIR__ . '/auth.php';
