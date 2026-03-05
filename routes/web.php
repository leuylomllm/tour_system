<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\TourTypeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


// Route::get('/', function () {
//     return view('welcome');
// });
// Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::resource('bookings', BookingController::class);
    
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('roles', RoleController::class);
        Route::get('roles/{id}/give-permissions', [RoleController::class, 'addPermissionToRole']);
        Route::put('roles/{id}/give-permissions', [RoleController::class, 'givePermissionToRole']);
        Route::resource('permissions', PermissionController::class);
        Route::get('/bookings-history', [BookingController::class, 'history'])->name('bookings.history');
        Route::resource('tour-types', TourTypeController::class);
       
    });
        
    Route::resource('tours', TourController::class);
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Login & logout
Route::get('/', [AuthController::class, 'showLoginForm']);
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
