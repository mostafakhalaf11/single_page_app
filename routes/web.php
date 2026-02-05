<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Home')->name('home');

Route::middleware(['auth'])->group(function () {

    // User Management Routes
    Route::resource('/users', App\Http\Controllers\UserController::class)
        ->parameter('user', 'user')
        ->names('users')
        ->except(['show']);

    Route::inertia('/dashboard', 'Dashboard')->name('dashboard');
    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['guest'])->group(
    function () {
        Route::inertia('/register', 'Auth/Register')->name('register');
        Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);
        Route::inertia('/login', 'Auth/Login')->name('login');
        Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
    }
);
