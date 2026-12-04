<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Customer\BookingController as CustomerBookingController;
use App\Http\Controllers\RoomController as PublicRoomController;
use App\Http\Controllers\Customer\PetController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/rooms', [PublicRoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{room:slug}', [PublicRoomController::class, 'show'])->name('rooms.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');
    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');
    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('register.store');
});

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/bookings', [CustomerBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [CustomerBookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [CustomerBookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}/success', [CustomerBookingController::class, 'success'])
        ->whereNumber('booking')->name('bookings.success');
    Route::get('/bookings/{booking}/cancel', [CustomerBookingController::class, 'confirmCancel'])
        ->whereNumber('booking')->name('bookings.confirmCancel');
    Route::patch('/bookings/{booking}/cancel', [CustomerBookingController::class, 'cancel'])
        ->whereNumber('booking')->name('bookings.cancel');
    Route::get('/bookings/{booking}', [CustomerBookingController::class, 'show'])
        ->whereNumber('booking')->name('bookings.show');

    Route::get('/pets', [PetController::class, 'index'])
        ->name('pets.index');

    Route::get('/pets/create', [PetController::class, 'create'])
        ->name('pets.create');

    Route::post('/pets', [PetController::class, 'store'])
        ->name('pets.store');

    Route::get('/pets/{pet}/edit', [PetController::class, 'edit'])
        ->whereNumber('pet')
        ->name('pets.edit');

    Route::put('/pets/{pet}', [PetController::class, 'update'])
        ->whereNumber('pet')
        ->name('pets.update');

    Route::get('/pets/{pet}/delete', [PetController::class, 'confirmDelete'])
        ->whereNumber('pet')
        ->name('pets.delete');

    Route::delete('/pets/{pet}', [PetController::class, 'destroy'])
        ->whereNumber('pet')
        ->name('pets.destroy');
});

Route::post('/logout', [LoginController::class, 'destroy'])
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
        Route::resource('customers', CustomerController::class)->only(['index', 'show']);


    });