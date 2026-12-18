<?php

use App\Http\Controllers\Api\KonserController;
use App\Http\Controllers\Api\LaporanController;
use App\Http\Controllers\Api\PesananController;
use App\Http\Controllers\Api\TokenController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Mengambil informasi pengguna yang sedang login menggunakan token
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ==========================================
// API PUBLIK
// ==========================================

// Daftar konser
Route::get('/konser', [KonserController::class, 'index'])
    ->name('api.konser.index');

// Detail konser
Route::get('/konser/{konser}', [KonserController::class, 'show'])
    ->whereNumber('konser')
    ->name('api.konser.show');

// Membuat pesanan tanpa login
Route::post('/konser/{konser}/pesanan', [PesananController::class, 'store'])
    ->whereNumber('konser')
    ->name('api.pesanan.store');

// ==========================================
// LOGIN TOKEN ADMIN
// ==========================================

Route::post('/login', [TokenController::class, 'store'])
    ->middleware('throttle:login')
    ->name('api.login');

// ==========================================
// API ADMIN: WAJIB TOKEN SANCTUM
// ==========================================

Route::middleware('auth:sanctum')->group(function () {

    // Logout dan mencabut token
    Route::post('/logout', [TokenController::class, 'destroy'])
        ->name('api.logout');

    // Melihat seluruh pesanan (wajib ability pesanan:baca)
    Route::get('/admin/pesanan', [PesananController::class, 'index'])
        ->middleware('abilities:pesanan:baca')
        ->name('api.admin.pesanan.index');

    // ==========================================
    // CRUD KONSER KHUSUS ADMIN
    // ==========================================

    // Menambahkan konser
    Route::post('/konser', [KonserController::class, 'store'])
        ->name('api.konser.store');

    // Mengubah data konser
    Route::put('/konser/{konser}', [KonserController::class, 'update'])
        ->whereNumber('konser')
        ->name('api.konser.update');

    // Menghapus konser
    Route::delete('/konser/{konser}', [KonserController::class, 'destroy'])
        ->whereNumber('konser')
        ->name('api.konser.destroy');

    // ==========================================
    // API BAYAR DAN BATAL PESANAN
    // ==========================================

    // Membayar pesanan
    Route::patch('/pesanan/{pesanan}/bayar', [PesananController::class, 'bayar'])
        ->whereNumber('pesanan')
        ->name('api.pesanan.bayar');

    // Membatalkan pesanan dan mengembalikan stok tiket
    Route::patch('/pesanan/{pesanan}/batal', [PesananController::class, 'batal'])
        ->whereNumber('pesanan')
        ->name('api.pesanan.batal');

    // ==========================================
    // API LAPORAN RINGKASAN ADMIN
    // ==========================================

    // Melihat laporan ringkasan pesanan dan pendapatan
    Route::get('/admin/laporan', [LaporanController::class, 'index'])
        ->name('api.admin.laporan.index');

});
