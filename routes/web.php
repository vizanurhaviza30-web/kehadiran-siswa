<?php

use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('kelas', KelasController::class);
    Route::resource('siswa', SiswaController::class);
    Route::resource('kehadiran', KehadiranController::class);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/laporan', [ReportController::class, 'index'])
    ->name('laporan.index');

Route::get('/laporan/pdf', [ReportController::class, 'pdf'])
    ->name('laporan.pdf');
});