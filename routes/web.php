<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\SsoController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : view('welcome-public'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});
// Titik masuk dari SIMAK-NG (aktif bila SIMAK_AUTH_MODE=simak).
Route::get('/sso', [SsoController::class, 'consume'])->middleware('throttle:30,1')->name('sso.consume');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Route lintas modul. Route tiap modul berada di app/Modules/<Modul>/Routes/web.php
// dan didaftarkan oleh service provider modul tersebut.
require __DIR__.'/core/dashboard.php';
require __DIR__.'/core/account.php';
