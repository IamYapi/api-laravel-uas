<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RoomController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\AdminRoomUnitController;
use App\Http\Controllers\Api\AdminStatsController;

// PUBLIC
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/rooms', [RoomController::class, 'index']);
Route::get('/rooms/{id}', [RoomController::class, 'show']);

// PROTECTED
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings/me', [BookingController::class, 'myBookings']);
    Route::get('/bookings/{booking_code}', [BookingController::class, 'showByCode']);

    Route::post('/payments', [PaymentController::class, 'store']);
    Route::post('/payments/{paymentCode}/confirm', [PaymentController::class, 'confirm']);
    Route::post('/payments/{paymentCode}/fail', [PaymentController::class, 'fail']);
    Route::get('/payments/booking/{bookingCode}', [PaymentController::class, 'byBooking']);

    // ADMIN
    Route::get('/admin/bookings', [BookingController::class, 'allBookings']);
    Route::put('/admin/bookings/{id}/status', [BookingController::class, 'updateStatus']);

    Route::get('/admin/stats', [AdminStatsController::class, 'index']);

    Route::get('/admin/room-units', [AdminRoomUnitController::class, 'index']);
    Route::post('/admin/room-units/add-stock', [AdminRoomUnitController::class, 'addStock']);
    Route::patch('/admin/room-units/{id}', [AdminRoomUnitController::class, 'update']);
    Route::delete('/admin/room-units/{id}', [AdminRoomUnitController::class, 'destroy']);
});
