<?php

use App\Http\Controllers\Api\TitikController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\VerifikasiController;
use Illuminate\Support\Facades\Route;

// === BLOK BE-CORE ===
Route::get('/', [PetaController::class, 'index'])->name('peta.index');
Route::get('/peta', [PetaController::class, 'index']);
Route::get('/peta/{id}', [PetaController::class, 'detail'])->name('peta.detail');

Route::get('/api/titik', [TitikController::class, 'index'])->name('api.titik');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:jukir,korwil'])->group(function () {
    Route::get('/pendaftaran', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
});

Route::middleware(['auth', 'role:dishub_verif'])->group(function () {
    Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');
    Route::post('/verifikasi/{id}/approve', [VerifikasiController::class, 'approve'])->name('verifikasi.approve');
    Route::post('/verifikasi/{id}/reject', [VerifikasiController::class, 'reject'])->name('verifikasi.reject');
});

// === BLOK BE-RETRIBUSI (Tulis route zona & retribusi di bawah ini) ===
