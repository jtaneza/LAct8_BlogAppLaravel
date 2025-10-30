<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;

// Redirect root URL to blogs index if authenticated, else to login
Route::get('/', function () {
    return redirect()->route('blogs.index');
});

// Protect all blog routes behind authentication
Route::middleware('auth')->group(function () {
    Route::resource('blogs', BlogController::class);

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['verified'])->name('dashboard');

    // User profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Include Breeze / Jetstream auth routes
require __DIR__ . '/auth.php';
