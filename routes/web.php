<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\MyTicketsController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Spectator & Public Booking Routes (feature/spectator-booking)
|--------------------------------------------------------------------------
*/

// Public Match Catalog
Route::get('/matches', [MatchController::class, 'index'])->name('matches.index');
Route::get('/matches/{match}', [MatchController::class, 'show'])->name('matches.show');

// Authenticated Spectator Booking & Tickets
Route::middleware(['auth'])->group(function () {
    Route::get('/booking/checkout', [BookingController::class, 'checkout'])->name('booking.checkout');
    Route::post('/booking/process', [BookingController::class, 'process'])->name('booking.process');

    Route::get('/my-tickets', [MyTicketsController::class, 'index'])->name('tickets.index');
    Route::get('/my-tickets/{ticket}', [MyTicketsController::class, 'show'])->name('tickets.show');
});

require __DIR__.'/auth.php';