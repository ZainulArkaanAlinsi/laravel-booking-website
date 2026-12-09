<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HotelBookingController;
use App\Http\Controllers\HotelSearchController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HotelSearchController::class, 'home'])->name('index');
Route::view('/about', 'about');
Route::view('/studi-kasus', 'case-study');
Route::view('/disimpan', 'saved');
Route::get('/penginapan', [\App\Http\Controllers\LodgingController::class, 'index']);

Route::middleware('throttle:30,1')->group(function () {
    Route::get('/hotels', [HotelSearchController::class, 'index']);
    Route::get('/picks/{city}', [HotelSearchController::class, 'picks'])->whereIn('city', ['Bandung', 'Yogyakarta', 'Bali']);
    Route::get('/hotels/{id}', [HotelSearchController::class, 'show'])->where('id', '[A-Za-z0-9_-]+');
});

// Booking (sandbox provider, simulated payment)
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/hotel-checkout', [HotelBookingController::class, 'checkout']);
    Route::post('/hotel-book', [HotelBookingController::class, 'store'])->block(60, 60);
    Route::post('/hotel-bookings/{booking}/refresh', [HotelBookingController::class, 'refresh']);
    Route::post('/hotel-bookings/{booking}/cancel', [HotelBookingController::class, 'cancel']);
});
Route::get('/hotel-bookings/{booking}', [HotelBookingController::class, 'voucher']);

// Account
Route::get('/history', [UserController::class, 'history']);
Route::get('/myaccount', [UserController::class, 'profile']);
Route::get('/myaccount/edit', [UserController::class, 'cusedit']);
Route::post('/myaccount/addimage', [UserController::class, 'cusfoto']);
Route::post('/myaccount/{id}/delete-foto', [UserController::class, 'delfoto']);
Route::post('/myaccount/{id}/update', [UserController::class, 'updatefront']);

Route::middleware('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/user', [UserController::class, 'index']);
    Route::get('/dashboard/user/create', [UserController::class, 'create']);
    Route::get('/dashboard/user/{user:username}/edit', [UserController::class, 'edit']);
    Route::post('/dashboard/user/post', [UserController::class, 'post']);
    Route::post('/dashboard/user/update', [UserController::class, 'update']);
    Route::post('/dashboard/user/{id}/delete', [UserController::class, 'delete']);
});

// Auth
Route::get('/login', [LoginController::class, 'index'])->middleware('guest');
Route::post('/login', [LoginController::class, 'authenticate'])->middleware('throttle:5,1');
Route::get('/register', [LoginController::class, 'register'])->middleware('guest');
Route::post('/register', [LoginController::class, 'store'])->middleware('throttle:5,1');
Route::any('/logout', [LoginController::class, 'logout']);
