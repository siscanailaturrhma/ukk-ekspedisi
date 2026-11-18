<?php

use App\Http\Controllers\Api\KurirApiController;
use App\Http\Middleware\AksesKurirApi;
use Illuminate\Support\Facades\Route;

Route::post('/login', [KurirApiController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [KurirApiController::class, 'logout']);
    Route::post('/ganti-password', [KurirApiController::class, 'gantiPassword']);

    Route::middleware(AksesKurirApi::class)->group(function () {
        Route::get('/profil', [KurirApiController::class, 'profil']);
        Route::get('/paket', [KurirApiController::class, 'daftarPaket']);
        Route::get('/paket/{paket}', [KurirApiController::class, 'detailPaket']);
        Route::post('/paket/{paket}/terkirim', [KurirApiController::class, 'terkirim']);
        Route::post('/paket/{paket}/gagal', [KurirApiController::class, 'gagal']);
        Route::get('/cod', [KurirApiController::class, 'cod']);
    });
});