<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// Login form
Route::get('login', [AuthenticatedSessionController::class, 'create'])
    ->name('login');

// Login proses
Route::post('login', [AuthenticatedSessionController::class, 'store'])
    ->name('login.store');

// Logout
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');
