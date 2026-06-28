<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TabunganController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama langsung ke login (sesuai dengan project toko_handphone)
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout.process');

// PROTECT: Semua route di bawah ini WAJIB LOGIN
Route::middleware('auth')->group(function () {

    // ===== CRUD TABUNGAN =====
    Route::resource('tabungan', TabunganController::class);

    // ===== FITUR CETAK PDF =====
    Route::get('/tabungan/{id}/pdf', [TabunganController::class, 'cetakPdf'])->name('tabungan.pdf');

    Route::post('/tabungan/{tabungan}/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');

});