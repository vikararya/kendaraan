<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingApprovalController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Public route
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard (bawaan Breeze)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class,'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Protected routes (harus login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Profile – default Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Kendaraan
    |--------------------------------------------------------------------------
    */
    Route::resource('vehicles', VehicleController::class);

    /*
    |--------------------------------------------------------------------------
    | Driver
    |--------------------------------------------------------------------------
    */
    Route::resource('drivers', DriverController::class);

    /*
    |--------------------------------------------------------------------------
    | Booking Kendaraan
    |--------------------------------------------------------------------------
    */
    Route::resource('bookings', BookingController::class);

    /*
    |--------------------------------------------------------------------------
    | Approval Booking – 2 level
    |--------------------------------------------------------------------------
    */
    Route::post('/bookings/{booking}/approve', 
        [BookingApprovalController::class,'approve']
    )->name('bookings.approve');

    Route::post('/bookings/{booking}/reject', 
        [BookingApprovalController::class,'reject']
    )->name('bookings.reject');

    /*
    |--------------------------------------------------------------------------
    | Laporan & Export
    |--------------------------------------------------------------------------
    */
    Route::get('/report', [ReportController::class,'index'])->name('report.index');
Route::get('/report/export', [ReportController::class, 'export'])->name('report.export');
});

/*
|--------------------------------------------------------------------------
| Auth (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
