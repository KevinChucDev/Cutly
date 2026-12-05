<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BarberShopController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas públicas
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'barber'
            ? redirect()->route('barber.dashboard')
            : redirect()->route('client.dashboard');
    }

    return redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

/*
|--------------------------------------------------------------------------
| Rutas autenticadas por rol
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Cliente
    Route::middleware('role:client')->prefix('client')->name('client.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'client'])->name('dashboard');
        Route::get('/explore', [ClientController::class, 'explore'])->name('explore');
        Route::get('/shops/{shop}', [ClientController::class, 'showShop'])->name('shops.show');

        Route::get('/appointments', [ClientController::class, 'appointments'])->name('appointments');
        Route::post('/appointments', [ClientController::class, 'storeAppointment'])->name('appointments.store');
        Route::patch('/appointments/{appointment}/cancel', [ClientController::class, 'cancelAppointment'])->name('appointments.cancel');

        Route::get('/profile', [ClientController::class, 'profile'])->name('profile');
        Route::patch('/profile', [ClientController::class, 'updateProfile'])->name('profile.update');
    });

    // Barbero (admin)
    Route::middleware('role:barber')->prefix('barber')->name('barber.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'barber'])->name('dashboard');
        Route::patch('/appointments/{appointment}/status', [BarberShopController::class, 'updateAppointmentStatus'])->name('appointments.status');
    });
});