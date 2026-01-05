<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name("welcome");

Route::name('dashboard')->middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'user']);
    Route::get('/dashboard-admin', [DashboardController::class, 'admin'])->name('-admin');
});

Route::middleware('auth')->group(function () {

    Route::name('booking.')->prefix('booking')->group(function () {
        Route::get('/', [BookingController::class, 'index'])->name('index');
        Route::get('/riwayat', [BookingController::class, 'history'])->name('history');
        Route::put('/{id}/setujui', [BookingController::class, 'approve'])->name('approve');
        Route::put('/{id}/batalkan', [BookingController::class, 'reject'])->name('reject');
        Route::put('/{id}/selesaikan', [BookingController::class, 'checkedOut'])->name('checkedOut');
        Route::post('/{id}', [BookingController::class, 'store'])->name('store');
        Route::get('/{id}/buat-booking', [BookingController::class, 'create'])->whereNumber('id')->name('create');
    });


    Route::name("kamar.")->prefix('kamar')->group(function () {
        Route::get('', [KamarController::class, 'index'])->name('index');
        Route::post('', [KamarController::class, 'store'])->name('store');
        Route::get('/data-baru', [KamarController::class, 'create'])->name('create');
        Route::get('{id}/edit', [KamarController::class, 'edit'])->name('edit');
        Route::put('{id}/update', [KamarController::class, 'update'])->name('update');
        Route::delete('{id}/delete', [KamarController::class, 'delete'])->name('delete');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
