<?php

use App\Http\Controllers\ProfileController;

// Declarations for the authentication controllers
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;

use Inertia\Inertia;
// Public Landing Page
Route::get('/', function () {
    return Inertia::render('Welcome');
});

// Publicly Access  Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard'); // We will build this layout next
    })->name('dashboard');
});

// AUTHENTICATED ROUTES FOR OTHER USER ROLES
// 
// 
// Admin Interface
// 

require __DIR__.'/auth.php';
