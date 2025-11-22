<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GardenerController;
use App\Http\Controllers\ScheduleController;

Route::middleware(['auth', 'staff'])->group(function () {
    // Dashboard
    Route::get('/', function () {
        return view('gardener.dashboard');
    })->name('dashboard');

    // Schedule
    
    // Page Route
    Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
    // API Routes
        Route::get('/api/schedule', [ScheduleController::class, 'getSchedules'])->name('list');
        Route::post('/api/schedule', [ScheduleController::class, 'store'])->name('store');
        Route::put('/api/schedule/{id}', [ScheduleController::class, 'update'])->name('update');
        Route::delete('/api/schedule/{id}', [ScheduleController::class, 'destroy'])->name('delete');
    
    // Jobs
    Route::get('/jobs', function () {
        return view('gardener.jobs');
    })->name('jobs');
    
    // Booking Details
    Route::get('/booking-details', function () {
        return view('gardener.booking-details');
    })->name('booking-details');
    
    // Profile
    Route::get('/profile', [GardenerController::class, 'profile'])->name('profile');
    Route::get('/document/{type}', [GardenerController::class, 'showDocument'])
        ->name('document');
    
    
    // Settings
    Route::get('/settings', function () {
        // return view('gardener.settings');
    })->name('settings');

});