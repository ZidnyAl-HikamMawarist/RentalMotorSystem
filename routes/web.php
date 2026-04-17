<?php

use App\Http\Controllers\BikeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('landing');
});

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Bike Routes
    Route::resource('bikes', BikeController::class);

    // Rental Routes
    // Rental Routes
    Route::get('/rentals/export/word', [App\Http\Controllers\RentalController::class, 'exportWord'])->name('rentals.export-word');
    Route::resource('rentals', App\Http\Controllers\RentalController::class)->only(['index', 'create', 'store', 'show', 'update']);

    // Admin Routes
    Route::get('/admin/users', [App\Http\Controllers\AdminController::class, 'users'])->name('admin.users')->middleware('role:admin');
    Route::patch('/admin/users/{user}/role', [App\Http\Controllers\AdminController::class, 'updateUserRole'])->name('admin.users.update-role')->middleware('role:admin');
});

require __DIR__ . '/auth.php';
