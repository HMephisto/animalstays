<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Auth\TemporaryLoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ---- SEMENTARA: login/logout, hapus setelah Starter Kit masuk ----
Route::get('/login', [TemporaryLoginController::class, 'create'])->name('login');
Route::post('/login', [TemporaryLoginController::class, 'store']);
Route::post('/logout', [TemporaryLoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// ---- Area admin: wajib login dan role admin ----
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('rooms', RoomController::class)->except('show');
        Route::resource('bookings', BookingController::class)->only(['index', 'show', 'destroy']);
        Route::patch('bookings/{booking}/status', [BookingController::class, 'updateStatus'])
            ->name('bookings.updateStatus');

        
    });