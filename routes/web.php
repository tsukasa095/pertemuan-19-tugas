<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerpusKeamananController;

Route::get('/', function () {
    return redirect('/perpus/keamanan');
});

Route::prefix('perpus/keamanan')->group(function () {
    Route::get('/', [PerpusKeamananController::class, 'index']);
    Route::post('/ulasan', [PerpusKeamananController::class, 'simpanUlasan']);
});
