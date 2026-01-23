<?php

use App\Domain\User\Actions\RegisterUserAction;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::prefix('auth')->group(function () {});

// Products routes
Route::prefix('products')->group(function () {});

// User routes
Route::prefix('users')->group(function () {
    Route::post('/register', RegisterUserAction::class);
});
