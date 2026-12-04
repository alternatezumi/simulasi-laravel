<?php

use App\Http\Controllers\Api\TitikController;
use Illuminate\Support\Facades\Route;

// === BLOK BE-CORE ===
Route::get('/', function () {
    return view('welcome');
});

Route::get('/api/titik', [TitikController::class, 'index']);

// === BLOK BE-RETRIBUSI (Tulis route zona & retribusi di bawah ini) ===
