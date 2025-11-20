<?php

use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/', function () {
    return view('gardener.dashboard');
})->name('dashboard');

// Schedule
Route::get('/schedule', function () {
    return view('gardener.schedule');
})->name('schedule');
