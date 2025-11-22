<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainLeadController;
use App\Http\Controllers\ConvertedBookingController;
use App\Http\Controllers\DeadLeadController;
use App\Http\Controllers\ArrivalDateController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');


/*
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
*/
Route::middleware(['auth'])->group(function () {
    // Main Leads
    Route::resource('main-leads', MainLeadController::class);
    Route::get('/main-leads/{id}/convert', [MainLeadController::class, 'convertToBooking'])->name('main-leads.convert');
    Route::get('/main-leads/{id}/dead', [MainLeadController::class, 'markAsDead'])->name('main-leads.dead');

    // Other sections
    Route::resource('converted-bookings', ConvertedBookingController::class);
    Route::resource('dead-leads', DeadLeadController::class);
    Route::resource('arrival-dates', ArrivalDateController::class);

    // User Management (Admin only)
    Route::middleware(['admin'])->group(function () {
        Route::resource('users', UserController::class);
    });
});

require __DIR__.'/auth.php';
