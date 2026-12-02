<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Warga\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Warga\ProfileController;
use App\Http\Controllers\Warga\LaporanController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;

Route::view('/', 'welcome')->name('home');

Auth::routes();

Route::middleware(['auth', 'isAdmin'])->prefix('/admin') ->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('admin.laporan.index');
    Route::get('/laporan/{id}', [AdminLaporanController::class, 'show'])->name('admin.laporan.show');
    Route::patch('/laporan/{id}/status', [AdminLaporanController::class, 'updateStatus'])->name('admin.laporan.status');
});

Route::middleware(['auth', 'isWarga'])->prefix('/warga') -> group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('warga.dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/buat', [LaporanController::class, 'create'])->name('laporan.create');
    Route::post('/laporan', [LaporanController::class, 'store'])->name('laporan.store');
    Route::get('/laporan{id}', [LaporanController::class, 'show'])->name('laporan.show');
    Route::get('/laporan{id}/edit', [LaporanController::class, 'edit'])->name('laporan.edit');
    Route::put('/laporan{id}', [LaporanController::class, 'update'])->name('laporan.update');
    Route::delete('/laporan{id}', [LaporanController::class, 'destroy'])->name('laporan.destroy');
});