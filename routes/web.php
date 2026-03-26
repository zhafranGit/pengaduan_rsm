<?php

use App\Http\Controllers\AdminController;
use App\Models\Pengaduan;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- 1. HALAMAN UTAMA (Lobby Publik) ---
Route::get('/', function () {
    return view('welcome');
})->name('home');

// 2. FITUR PUBLIK (Akses Masyarakat)
Route::get('/buat-laporan', function () { 
    return view('pengaduan.create'); 
})->name('pengaduan.create');
Route::post('/simpan-laporan', [PengaduanController::class, 'store'])->name('pengaduan.store');
Route::get('/laporan', [PengaduanController::class, 'index'])->name('pengaduan.index');
Route::get('/laporan/{id}', [PengaduanController::class, 'show'])->name('pengaduan.show');

Route::middleware(['auth', 'verified'])->group(function () {    
    // Beranda Admin
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    // Manajemen Laporan
    Route::get('/admin/laporan', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/laporan/{id}/edit', [AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/admin/laporan/{id}', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/admin/laporan/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
});

// Memanggil rute login, register, logout dari Breeze
require __DIR__.'/auth.php';