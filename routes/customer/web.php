<?php

use App\Http\Controllers\Hotel\RoomController;
use App\Http\Controllers\Hotel\BookingController;
use App\Http\Controllers\Hotel\CalendarController;

// Routes สำหรับห้องพัก (ลูกค้า)
Route::prefix('rooms')->name('customer.rooms.')->group(function () {
    Route::get('/', [RoomController::class, 'customerIndex'])->name('index');
    Route::get('/type/{type}', [RoomController::class, 'customerByType'])->name('type');
    Route::get('/show/{room}', [RoomController::class, 'show'])->name('show');
    Route::get('/search', [RoomController::class, 'customerSearch'])->name('search');
});

// Routes สำหรับการจอง (ลูกค้า)
Route::prefix('booking')->name('customer.booking.')->group(function () {
    Route::get('/create/{room}', [BookingController::class, 'customerCreate'])->name('create');
    Route::post('/', [BookingController::class, 'customerStore'])->name('store');
    Route::get('/payment/{booking}', [BookingController::class, 'payment'])->name('payment');
    Route::post('/upload-payment/{booking}', [BookingController::class, 'uploadPayment'])->name('upload-payment');
    Route::get('/receipt/{booking}', [BookingController::class, 'receipt'])->name('receipt');
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('index');
});

// Routes สำหรับปฏิทิน (ลูกค้า)
Route::prefix('calendar')->name('customer.calendar.')->group(function () {
    Route::get('/', [CalendarController::class, 'customerIndex'])->name('index');
    Route::get('/check-availability', [CalendarController::class, 'checkAvailability'])->name('check-availability');
});
