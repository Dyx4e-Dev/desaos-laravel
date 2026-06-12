<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\Public\HomeController::class, 'index'])->name('home');
Route::get('/packages', [\App\Http\Controllers\Public\PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{slug}', [\App\Http\Controllers\Public\PackageController::class, 'show'])->name('packages.show');

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:super_admin,village_admin'])
    ->name('dashboard');

Route::middleware(['auth', 'verified', 'role:super_admin,village_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('packages/{package}/restore', [App\Http\Controllers\Admin\TourismPackageController::class, 'restore'])->name('packages.restore')->withTrashed();
    Route::resource('packages', App\Http\Controllers\Admin\TourismPackageController::class)->withTrashed(['show', 'edit', 'update', 'destroy']);
    Route::resource('bookings', App\Http\Controllers\Admin\BookingController::class)->only(['index', 'update']);
    Route::get('tickets/scan', [App\Http\Controllers\Admin\TicketController::class, 'scan'])->name('tickets.scan');
    Route::post('tickets/validate', [App\Http\Controllers\Admin\TicketController::class, 'validateTicket'])->name('tickets.validate');
    Route::post('tickets/{ticket:ticket_code}/check-in', [App\Http\Controllers\Admin\TicketController::class, 'checkIn'])->name('tickets.check-in');
    Route::get('tickets', [App\Http\Controllers\Admin\TicketController::class, 'index'])->name('tickets.index');
});

Route::middleware(['auth', 'verified', 'role:customer'])->group(function () {
    Route::get('/my-bookings', [\App\Http\Controllers\Public\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create/{package:slug}', [\App\Http\Controllers\Public\BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings/{package}', [\App\Http\Controllers\Public\BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking_code}', [\App\Http\Controllers\Public\BookingController::class, 'show'])->name('bookings.show');
    Route::get('/my-tickets', [\App\Http\Controllers\Public\TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket_code}', [\App\Http\Controllers\Public\TicketController::class, 'show'])->name('tickets.show');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
