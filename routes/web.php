<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MasjidController;

// Halaman Utama - Peta
Route::get('/', [MasjidController::class, 'index'])->name('home');

// Halaman About (publik)
Route::get('/about', function () {
    return view('about');
})->name('about');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes (perlu login)
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [MasjidController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/masjid', [MasjidController::class, 'adminIndex'])->name('admin.masjid.index');
    Route::get('/masjid/create', [MasjidController::class, 'create'])->name('admin.masjid.create');
    Route::post('/masjid', [MasjidController::class, 'store'])->name('admin.masjid.store');
    Route::get('/masjid/{id}/edit', [MasjidController::class, 'edit'])->name('admin.masjid.edit');
    Route::put('/masjid/{id}', [MasjidController::class, 'update'])->name('admin.masjid.update');
    Route::delete('/masjid/{id}', [MasjidController::class, 'destroy'])->name('admin.masjid.destroy');
});

// API untuk data masjid (dipakai Leaflet)
Route::get('/api/masjid', [MasjidController::class, 'getMapData'])->name('api.masjid');