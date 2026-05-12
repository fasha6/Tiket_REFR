<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\StaffController;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/film', [PublicController::class, 'films'])->name('films.index');
Route::get('/film/{film}', [PublicController::class, 'filmDetail'])->name('films.show');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/booking/pilih-kursi/{schedule}', [BookingController::class, 'selectSeats'])->name('booking.seats');
    Route::post('/booking/simpan/{schedule}', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking-saya', [BookingController::class, 'myBookings'])->name('booking.mine');
    Route::get('/booking/{booking}/upload-bukti', [BookingController::class, 'uploadForm'])->name('booking.upload');
    Route::post('/booking/{booking}/upload-bukti', [BookingController::class, 'uploadProof'])->name('booking.upload.process');
    Route::get('/tiket/{ticket}/cetak', [BookingController::class, 'printTicket'])->name('ticket.print');
    Route::post('/booking/{booking}/cancel', [BookingController::class, 'requestCancel'])->name('booking.cancel');
    Route::post('/booking/{booking}/reschedule', [BookingController::class, 'requestReschedule'])->name('booking.reschedule');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/film', [AdminController::class, 'films'])->name('films');
        Route::post('/film', [AdminController::class, 'storeFilm'])->name('films.store');
        Route::get('/jadwal', [AdminController::class, 'schedules'])->name('schedules');
        Route::post('/jadwal', [AdminController::class, 'storeSchedule'])->name('schedules.store');
    });

    Route::prefix('keuangan')->name('finance.')->group(function () {
        Route::get('/pembayaran', [FinanceController::class, 'approval'])->name('approval');
        Route::get('/pembayaran/{payment}', [FinanceController::class, 'detail'])->name('detail');
        Route::post('/pembayaran/{payment}/approve', [FinanceController::class, 'approve'])->name('approve');
        Route::post('/pembayaran/{payment}/reject', [FinanceController::class, 'reject'])->name('reject');
    });

    Route::prefix('petugas')->name('staff.')->group(function () {
        Route::get('/dashboard', [StaffController::class, 'dashboard'])->name('dashboard');
        Route::get('/check-in', [StaffController::class, 'checkin'])->name('checkin');
        Route::post('/check-in/cari', [StaffController::class, 'searchTicket'])->name('search');
        Route::post('/check-in/{ticket}', [StaffController::class, 'validateCheckin'])->name('validate');
    });
});
