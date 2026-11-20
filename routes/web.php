<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CekResiController;
use App\Http\Controllers\ImporController;
use App\Http\Controllers\KurirController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenugasanController;
use App\Http\Controllers\RekapCodController;
use App\Http\Controllers\SetoranController;
use App\Http\Controllers\TarifController;
use App\Http\Middleware\PeranMiddleware;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/cek-resi', [CekResiController::class, 'index'])->middleware('throttle:30,1');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::view('/ganti-password', 'ganti-password');
    Route::post('/ganti-password', [AuthController::class, 'gantiPassword']);
    Route::get('/dashboard', fn () => redirect(auth()->user()->role === 'MANAJER' ? '/manajer' : '/admin'));
});

Route::middleware(['auth', PeranMiddleware::class . ':ADMIN'])
    ->get('/admin', fn () => view('beranda', ['judul' => 'Beranda Admin']));

Route::middleware(['auth', PeranMiddleware::class . ':MANAJER'])
    ->get('/manajer', fn () => view('beranda', ['judul' => 'Beranda Manajer']));

Route::middleware(['auth', PeranMiddleware::class . ':ADMIN,MANAJER'])->group(function () {
    Route::get('/pelanggan', [PelangganController::class, 'index']);
    Route::get('/kurir', [KurirController::class, 'index']);
    Route::get('/tarif', [TarifController::class, 'index']);
});

Route::middleware(['auth', PeranMiddleware::class . ':MANAJER'])->group(function () {
    Route::put('/tarif/{zona}', [TarifController::class, 'update']);
    Route::get('/laporan', [LaporanController::class, 'index']);
    Route::get('/rekap-cod', [RekapCodController::class, 'index']);
});

Route::middleware(['auth', PeranMiddleware::class . ':ADMIN'])->group(function () {
    Route::get('/pelanggan/tambah', [PelangganController::class, 'create']);
    Route::post('/pelanggan', [PelangganController::class, 'store']);
    Route::get('/pelanggan/{pelanggan}/ubah', [PelangganController::class, 'edit']);
    Route::put('/pelanggan/{pelanggan}', [PelangganController::class, 'update']);

    Route::get('/kurir/tambah', [KurirController::class, 'create']);
    Route::post('/kurir', [KurirController::class, 'store']);
    Route::get('/kurir/{kurir}/ubah', [KurirController::class, 'edit']);
    Route::put('/kurir/{kurir}', [KurirController::class, 'update']);
    Route::get('/kurir/{kurir}/reset-password', [KurirController::class, 'resetForm']);
    Route::post('/kurir/{kurir}/reset-password', [KurirController::class, 'reset']);
    Route::post('/kurir/{kurir}/status', [KurirController::class, 'ubahStatus']);

    Route::get('/paket', [PaketController::class, 'index']);
    Route::get('/paket/tambah', [PaketController::class, 'create']);
    Route::post('/paket/cek-zona', [PaketController::class, 'cekZona']);
    Route::post('/paket', [PaketController::class, 'store']);
    Route::get('/paket/{paket}', [PaketController::class, 'show']);
    Route::post('/paket/{paket}/transit', [PaketController::class, 'transit']);
    Route::post('/paket/{paket}/tugaskan', [PaketController::class, 'tugaskan']);
    Route::post('/paket/{paket}/retur', [PaketController::class, 'retur']);

    Route::get('/penugasan', [PenugasanController::class, 'index']);
    Route::post('/penugasan', [PenugasanController::class, 'store']);

    Route::get('/setoran', [SetoranController::class, 'index']);
    Route::post('/setoran/{paket}', [SetoranController::class, 'store']);

    Route::get('/impor', [ImporController::class, 'index']);
    Route::get('/impor/template', [ImporController::class, 'template']);
    Route::post('/impor', [ImporController::class, 'store']);
});