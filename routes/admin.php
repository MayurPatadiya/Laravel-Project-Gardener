<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\GardenerController;
use App\Http\Controllers\ServiceController;    
use App\Http\Controllers\CouponController; 
use App\Http\Controllers\PaymentController;

 Route::middleware(['auth', 'admin'])->group(function () {
        // Dashboard
        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Services
        Route::get('/services', function () {
            return view('admin.services');
        })->name('services');

        // Gardener Listing
        // Route::get('/gardeners', function () {
        //     return view('admin.gardeners');
        // })->name('gardeners');

        // Clients
      
        // Clients
        Route::get('/customers/details', function () {
            return view('admin.customer-details');
        })->name('customers.details');

 });



// Route::middleware(['auth'])->group(function () {
    // Customers routes
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers');
        Route::get('/api/customers', [CustomerController::class, 'getCustomers'])->name('customers.data');
        Route::post('/api/customers', [CustomerController::class, 'store'])->name('customers.store');
        Route::get('/api/customers/{id}', [CustomerController::class, 'show'])->name('customers.show');
        Route::put('/api/customers/{id}', [CustomerController::class, 'update'])->name('customers.update');
        Route::delete('/api/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');

        // Bookings
        Route::get('/bookings', [BookingController::class, 'index'])->name('index'); // This loads the Blade view


        Route::get('/api/bookings', [BookingController::class, 'getBookings'])->name('api.bookings');
        Route::get('/api/bookings/{id}', [BookingController::class, 'show'])->name('api.bookings.show');
        Route::post('/api/bookings/{id}/accept', [BookingController::class, 'accept'])->name('api.bookings.accept');
        Route::delete('/api/bookings/{id}', [BookingController::class, 'destroy'])->name('api.bookings.destroy');
        Route::get('/export', [BookingController::class, 'export'])->name('export');

        // Gardeners
        Route::get('/gardeners', function () { return view('admin.gardeners'); })->name('gardeners');
        Route::get('/api/gardeners', [GardenerController::class, 'getGardeners'])->name('list');
        Route::post('/api/gardeners/{id}/approve', [GardenerController::class, 'approve'])->name('approve');
        Route::delete('/api/gardeners/{id}', [GardenerController::class, 'destroy'])->name('delete');
        Route::get('/api/gardeners/{id}', [GardenerController::class, 'show'])->name('show');
        Route::get('/api/gardeners/{id}/kyc-id', [GardenerController::class, 'showKycId'])->name('admin.gardeners.kyc-id');
        Route::get('/api/gardeners/{id}/kyc-address', [GardenerController::class, 'showKycAddress'])->name('admin.gardeners.kyc-address');

        // Route::get('/services', function () { return view('admin.services'); })->name('gardeners');
        Route::get('/services', [ServiceController::class, 'index'])->name('services');
        Route::get('/api/services', [ServiceController::class, 'getServices'])->name('services.list'); // Accepts ?type=x
        Route::post('/api/services', [ServiceController::class, 'store'])->name('services.store');
        Route::put('/api/services/{id}', [ServiceController::class, 'update'])->name('services.update');
        Route::delete('/api/services/{id}', [ServiceController::class, 'destroy'])->name('services.delete');


    // View Route
    Route::get('/coupons', [CouponController::class, 'index'])->name('coupons');
        Route::get('/api/coupons', [CouponController::class, 'getCoupons'])->name('couponslist');
        Route::post('/api/coupons', [CouponController::class, 'store'])->name('coupons.store');
        Route::put('/api/coupons/{id}', [CouponController::class, 'update'])->name('coupons.update');
        Route::delete('/api/coupons/{id}', [CouponController::class, 'destroy'])->name('coupons.delete');
// });

// Pricing
Route::get('/pricing', function () {
    return 'Pricing Page';
})->name('pricing');


// Transactions
Route::get('/transactions', function () {
    return 'Transactions Page';
})->name('transactions');

// Coupons
