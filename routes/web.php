<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\GardenerController;
use App\Http\Controllers\PaymentController;    





    Route::get("/", function () {
        return view("welcome");
    });
    Route::post('/book-appointment', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
        Route::post('/login', [LoginController::class, 'store'])->name('login.store');
        Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

       Route::get('/register', [GardenerController::class, 'create'])->name('register');
        Route::post('/register', [GardenerController::class, 'register'])->name('register.submit');

Route::post('/create-order', [PaymentController::class, 'createOrder']);
Route::post('/verify-payment', [PaymentController::class, 'verifyPayment']);
Route::post('/book-appointment', [PaymentController::class, 'bookAppointment']);
Route::post('/payment-failed', [PaymentController::class, 'paymentFailed']);
Route::get('/payment/config-check', [PaymentController::class, 'checkConfig']);
Route::get('/payment/status/{bookingId}', [PaymentController::class, 'getPaymentStatus']);