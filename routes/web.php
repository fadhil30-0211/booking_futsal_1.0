<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PembayaranController;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// Protected routes
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Lapangan (Admin only)
    Route::middleware(['admin'])->group(function () {
        Route::resource('lapangan', LapanganController::class);
        Route::get('/laporan', [DashboardController::class, 'laporan'])->name('laporan');

        // Verifikasi pembayaran
        Route::post('/pembayaran/{pembayaran}/verify', [PembayaranController::class, 'verify'])
            ->name('pembayaran.verify');
        Route::post('/pembayaran/{pembayaran}/reject', [PembayaranController::class, 'reject'])
            ->name('pembayaran.reject');
    });

    // Booking
    Route::resource('booking', BookingController::class);
    Route::post('/booking/check-availability', [BookingController::class, 'checkAvailability'])
        ->name('booking.check');
    Route::post('/booking/{booking}/cancel', [BookingController::class, 'cancel'])
        ->name('booking.cancel');
    Route::post('/booking/{booking}/update-status', [BookingController::class, 'updateStatus'])
        ->name('booking.updateStatus');

    // Pembayaran
    Route::get('/pembayaran/{booking}/create', [PembayaranController::class, 'create'])
        ->name('pembayaran.create');
    Route::post('/pembayaran', [PembayaranController::class, 'store'])
        ->name('pembayaran.store');
});
