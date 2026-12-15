<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JadwalKeretaController;
use Illuminate\Support\Facades\Route;

// Halaman depan publik (tanpa login)
Route::get('/', [JadwalKeretaController::class, 'publicIndex'])->name('home');
Route::get('/stasiun-favorit', [JadwalKeretaController::class, 'stasiunFavorit'])->name('stasiun.favorit');
Route::get('/rute-populer', [JadwalKeretaController::class, 'rutePopuler'])->name('rute.populer');
Route::get('/jalur', [JadwalKeretaController::class, 'jalurKereta'])->name('jalur.krl');
Route::get('/tiket', function () {
    return view('tiket');
})->name('tiket.index');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Halaman pengelolaan data (wajib login)
Route::middleware('auth')->group(function () {
    Route::get('/jadwal/export-pdf', [JadwalKeretaController::class, 'exportPdf'])->name('jadwal.exportPdf');
    Route::resource('jadwal', JadwalKeretaController::class);
});