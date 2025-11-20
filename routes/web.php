<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\GardenerController;    





    Route::get("/", function () {
        return view("welcome");
    });
    Route::post('/book-appointment', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
        Route::post('/login', [LoginController::class, 'store'])->name('login.store');
        Route::get('/logout', [LoginController::class, 'destroy'])->name('logout');

       Route::get('/register', [GardenerController::class, 'create'])->name('register');
        Route::post('/register', [GardenerController::class, 'register'])->name('register.submit');
