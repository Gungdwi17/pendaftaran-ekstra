<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EkstraController;
use App\Http\Controllers\AuthController;

// Halaman publik - redirect ke login
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'guru') {
            return redirect()->route('guru.dashboard');
        } else {
            return redirect()->route('siswa.dashboard');
        }
    }
    return view('welcome');
})->name('home');

// Login
Route::get('/login/guru', [AuthController::class, 'showGuruLogin'])->name('login.guru');
Route::post('/login/guru', [AuthController::class, 'loginGuru'])->name('login.guru.post');

Route::get('/login/siswa', [AuthController::class, 'showSiswaLogin'])->name('login.siswa');
Route::post('/login/siswa', [AuthController::class, 'loginSiswa'])->name('login.siswa.post');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Guru (harus login sebagai guru)
Route::middleware('guru')->group(function () {
    Route::get('/dashboard/guru', [EkstraController::class, 'index'])->name('guru.dashboard');
    Route::post('/dashboard/guru/verifikasi/{id}', [EkstraController::class, 'verifikasi'])->name('guru.verifikasi');
    Route::post('/dashboard/guru/tolak/{id}', [EkstraController::class, 'tolak'])->name('guru.tolak');
    Route::delete('/dashboard/guru/{id}', [EkstraController::class, 'destroy'])->name('guru.delete');
});

// Dashboard Siswa (harus login sebagai siswa)
Route::middleware('siswa')->group(function () {
    Route::get('/dashboard/siswa', [EkstraController::class, 'dashboardSiswa'])->name('siswa.dashboard');
    Route::post('/dashboard/siswa/daftar', [EkstraController::class, 'store'])->name('siswa.daftar');
});