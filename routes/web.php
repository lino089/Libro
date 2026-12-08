<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->named('login');
    Route::post('/login', [AuthController::class, 'login'])->named('login.process');


    Route::get('/register', [AuthController::class, 'showRegister'])->named('register');
    Route::post('/register', [AuthController::class, 'register'])->named('register.process');
});

Route::middleware('role:admin')->group(function () {});

Route::middleware('role:user')->group(function () {});


