<?php

use App\Http\Controllers\AuthController;
use App\Http\Middleware\PeranMiddleware;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1'); // maks. 5 percobaan/menit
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