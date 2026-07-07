<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\ArsipController;
use App\Http\Controllers\Admin\BerandaController;
use App\Http\Controllers\Admin\KontenController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'isadmin', \App\Http\Middleware\LogAdminRequests::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('anggota', AnggotaController::class);
    Route::resource('agenda', AgendaController::class);
    Route::resource('arsip', ArsipController::class);
    Route::resource('konten', KontenController::class)->only(['index', 'edit', 'update']);
    Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda.index');
    Route::post('/beranda', [BerandaController::class, 'update'])->name('beranda.update');
});
