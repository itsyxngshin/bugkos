<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::middleware('guest')->group(function () {
    Volt::route('login', 'auth.portal')->name('login');
    Volt::route('register', 'auth.portal')->name('register');
    Volt::route('', 'pages.welcome')->name('welcome');

    // Placeholder route to resolve the RouteNotFoundException
        Route::get('forgot-password', function () {
            return 'Password reset functionality coming soon.';
        })->name('password.request');
        Route::get('auth/google', function () {
                return 'Google OAuth integration coming soon.';
            })->name('auth.google');
});
