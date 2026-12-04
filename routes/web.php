<?php

use App\Http\Controllers\Api\TitikController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\RetribusiController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\VerifikasiController;
use App\Http\Controllers\ZonaController;
use Illuminate\Support\Facades\Route;

// === BLOK BE-CORE ===

Route::get('/', [PetaController::class, 'index'])
    ->name('peta.index');

Route::get('/peta', [PetaController::class, 'index']);

Route::get('/peta/{id}', [PetaController::class, 'detail'])
    ->name('peta.detail');

Route::get('/api/titik', [TitikController::class, 'index'])
    ->name('api.titik');

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:jukir,korwil'])->group(function () {

    Route::get('/pendaftaran', [PendaftaranController::class, 'create'])
        ->name('pendaftaran.create');

    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])
        ->name('pendaftaran.store');
});

Route::middleware(['auth', 'role:dishub_verif'])->group(function () {

    Route::get('/verifikasi', [VerifikasiController::class, 'index'])
        ->name('verifikasi.index');

    Route::post('/verifikasi/{id}/approve', [VerifikasiController::class, 'approve'])
        ->name('verifikasi.approve');

    Route::post('/verifikasi/{id}/reject', [VerifikasiController::class, 'reject'])
        ->name('verifikasi.reject');
});


// === BLOK BE-RETRIBUSI ===

Route::middleware(['auth', 'role:dishub_retribusi'])->group(function () {

    // =========================
    // ZONA
    // =========================

    Route::get('/zona', [ZonaController::class, 'index'])
        ->name('zona.index');

    Route::get('/zona/create', [ZonaController::class, 'create'])
        ->name('zona.create');

    Route::post('/zona', [ZonaController::class, 'store'])
        ->name('zona.store');

    Route::get('/zona/{id}/edit', [ZonaController::class, 'edit'])
        ->name('zona.edit');

    Route::put('/zona/{id}', [ZonaController::class, 'update'])
        ->name('zona.update');

    Route::delete('/zona/{id}', [ZonaController::class, 'destroy'])
        ->name('zona.destroy');


    // =========================
    // RETRIBUSI
    // =========================

    Route::get('/retribusi', [RetribusiController::class, 'index'])
        ->name('retribusi.index');

    Route::get('/retribusi/create', [RetribusiController::class, 'create'])
        ->name('retribusi.create');

    Route::post('/retribusi', [RetribusiController::class, 'store'])
        ->name('retribusi.store');

    Route::get('/retribusi/{id}', [RetribusiController::class, 'show'])
        ->name('retribusi.show');

    Route::post('/retribusi/{id}/lunas', [RetribusiController::class, 'lunas'])
        ->name('retribusi.lunas');


    // =========================
    // LAPORAN
    // =========================

    Route::get('/laporan/retribusi', [LaporanController::class, 'retribusi'])
        ->name('laporan.retribusi');
});

Route::get(
    '/laporan/retribusi/pdf',
    [LaporanController::class, 'exportPdf']
)->name('laporan.retribusi.pdf');