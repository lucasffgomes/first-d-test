<?php

use App\Domain\Product\Actions\CreateProductAction;
use App\Domain\Product\Actions\ListProductsAction;
use App\Domain\User\Actions\RegisterUserAction;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::prefix('auth')->group(function () {});

// Products routes
Route::prefix('products')->group(function () {
    Route::post('/', CreateProductAction::class);
    Route::get('/', ListProductsAction::class);
});

// User routes
Route::prefix('users')->group(function () {
    Route::post('/register', RegisterUserAction::class);
});
