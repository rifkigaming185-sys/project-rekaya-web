<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [UserController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('api.register');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('api.login');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('api.users.index');
    Route::post('/users', [UserController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('api.users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])
        ->can('update', 'user')
        ->name('api.users.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
});
