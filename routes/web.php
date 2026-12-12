<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HousekeeperController;
use App\Http\Controllers\AsetController;
use App\Http\Controllers\KamarController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('housekeepers.index');
});


Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware(['auth'])->group(function () {
    Route::resource('housekeepers', HousekeeperController::class);
    Route::resource('aset', AsetController::class)
        ->only(['index', 'store', 'show', 'destroy']);
    Route::resource('kamar', KamarController::class);
});

// endpoint API
Route::get('/api/kamar', function () {
    return \App\Models\Kamar::all();
});