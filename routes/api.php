<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:api'])->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::middleware('role:admin')
        ->get('/admin/dashboard', fn () => 'Admin Dashboard');

    Route::middleware('role:user')
        ->get('/user/dashboard', fn () => 'User Dashboard');
});

