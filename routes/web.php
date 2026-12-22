<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\SsoController;
use App\Http\Controllers\Public\DirectoratePublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DirectoratePublicController::class, 'home'])->name('home');
Route::prefix('direktorat')->name('directorate.')->group(function () {
    Route::get('/profil', [DirectoratePublicController::class, 'profile'])->name('profile');
    Route::get('/visi-misi', [DirectoratePublicController::class, 'vision'])->name('vision');
    Route::get('/struktur-organisasi', [DirectoratePublicController::class, 'organization'])->name('organization');
});
Route::get('/berita', [DirectoratePublicController::class, 'news'])->name('public.news.index');
Route::get('/berita/{news}', [DirectoratePublicController::class, 'newsShow'])->name('public.news.show');
Route::get('/pengumuman', [DirectoratePublicController::class, 'announcements'])->name('public.announcements');
Route::get('/pengumuman/{announcement}', [DirectoratePublicController::class, 'announcementShow'])->name('public.announcements.show');
Route::get('/agenda', [DirectoratePublicController::class, 'agenda'])->name('public.agenda');
Route::get('/layanan', [DirectoratePublicController::class, 'services'])->name('public.services');
Route::get('/sistem-informasi', [DirectoratePublicController::class, 'systems'])->name('public.systems');
Route::get('/galeri', [DirectoratePublicController::class, 'gallery'])->name('public.gallery');
Route::get('/dokumen', [DirectoratePublicController::class, 'documents'])->name('public.documents');
Route::get('/dokumen/{document}/unduh', [DirectoratePublicController::class, 'documentDownload'])->name('public.documents.download');
Route::get('/faq', [DirectoratePublicController::class, 'faq'])->name('public.faq');
Route::get('/kontak', [DirectoratePublicController::class, 'contact'])->name('public.contact');
Route::get('/pencarian', [DirectoratePublicController::class, 'search'])->name('public.search');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::redirect('/operator/login', '/login')->name('operator.login');
    Route::post('/operator/login', [AuthController::class, 'login'])->name('operator.login.attempt');
});
// Titik masuk dari SIMAK-NG (aktif bila SIMAK_AUTH_MODE=simak).
Route::get('/sso', [SsoController::class, 'consume'])->middleware('throttle:30,1')->name('sso.consume');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Route lintas modul. Route tiap modul berada di app/Modules/<Modul>/Routes/web.php
// dan didaftarkan oleh service provider modul tersebut.
require __DIR__.'/core/dashboard.php';
require __DIR__.'/core/account.php';
require __DIR__.'/modules/core.php';

Route::middleware('auth')->prefix('kompetisi')->name('competitions.')->group(function () {
    $c = \App\Http\Controllers\CompetitionController::class;
    Route::get('/', [$c, 'index'])->name('index');
    Route::get('/berkas/{registration}', [$c, 'file'])->name('file');
    $d = \App\Http\Controllers\CompetitionDetailController::class;
    Route::get('/rincian/{registration}', [$d, 'show'])->name('details');
    Route::put('/rincian/{registration}', [$d, 'update'])->name('details.update');
    Route::post('/rincian/{registration}/anggota', [$d, 'addMember'])->name('members.add');
    Route::delete('/rincian/{registration}/anggota/{user}', [$d, 'removeMember'])->name('members.remove');
    Route::post('/rincian/{registration}/laporan', [$d, 'addReport'])->name('reports.add');
    Route::get('/rincian/{registration}/bukti/{report}', [$d, 'evidence'])->name('reports.evidence');
    Route::post('/rincian/{registration}/anggaran', [$d, 'addBudget'])->name('budget.add');
    Route::post('/rincian/{registration}/anggaran/{item}', [$d, 'addExpense'])->name('expenses.add');
    Route::post('/realisasi/{expense}/verifikasi', [$d, 'verifyExpense'])->name('expenses.verify');
    Route::get('/realisasi/{expense}/bukti', [$d, 'receipt'])->name('expenses.receipt');
    Route::post('/rincian/{registration}/rekognisi', [$d, 'requestRecognition'])->name('recognition.request');
    Route::put('/rincian/{registration}/rekognisi', [$d, 'decideRecognition'])->name('recognition.decide');
    Route::get('/rekap', [$d, 'recap'])->name('recap');
    $rv = \App\Http\Controllers\CompetitionReviewController::class;
    Route::get('/review', [$rv, 'index'])->middleware('role:dosen')->name('reviews');
    Route::post('/review/{review}', [$rv, 'submit'])->middleware('role:dosen')->name('reviews.submit');
    Route::post('/reviewer/{registration}', [$rv, 'assign'])->middleware('role:admin')->name('reviews.assign');
    Route::middleware('role:mahasiswa')->group(function () use ($c) {
        Route::post('/{competition}/daftar', [$c, 'register'])->name('register');
        Route::get('/portofolio', [$c, 'portfolio'])->name('portfolio');
    });
    Route::middleware('role:admin')->group(function () use ($c) {
        Route::post('/', [$c, 'store'])->name('store');
        Route::post('/status/{registration}', [$c, 'advance'])->name('advance');
        Route::get('/ekspor', [$c, 'export'])->name('export');
    });
});
