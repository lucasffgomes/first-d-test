<?php

use App\Domain\Auth\Actions\LoginAction;
use App\Domain\Auth\Actions\LogoutAction;
use App\Domain\Auth\Actions\MeAction;
use App\Domain\Product\Actions\CreateProductAction;
use App\Domain\Product\Actions\DeleteProductAction;
use App\Domain\Product\Actions\EditProductAction;
use App\Domain\Product\Actions\ListProductsAction;
use App\Domain\User\Actions\RegisterUserAction;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::prefix('auth')->group(function () {
    Route::post('/login', LoginAction::class);

    Route::middleware('auth:api')->group(function () {
        Route::post('/logout', LogoutAction::class);
        Route::get('/me', MeAction::class);
    });
});

// Products routes
Route::prefix('products')->middleware('auth:api')->group(function () {
    Route::post('/', CreateProductAction::class);
    Route::get('/', ListProductsAction::class);
    Route::patch('/{id}', EditProductAction::class);
    Route::delete('/{product}', DeleteProductAction::class);
});

// User routes
Route::prefix('users')->group(function () {
    Route::post('/register', RegisterUserAction::class);
});
