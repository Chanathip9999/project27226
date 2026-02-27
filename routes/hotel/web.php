<?php

use App\Http\Controllers\Hotel\RoomController;
use App\Http\Controllers\Hotel\BookingController;
use App\Http\Controllers\Hotel\CalendarController;
use App\Http\Controllers\Hotel\AdminController;

// หน้าแรกของโมดูลโรงแรม
Route::get('/', [RoomController::class, 'index'])->name('hotel.home');

// Routes สำหรับห้องพัก
Route::prefix('rooms')->name('hotel.rooms.')->group(function () {
    Route::get('/type/{type}', [RoomController::class, 'byType'])->name('type');
    Route::get('/{room}', [RoomController::class, 'show'])->name('show');
});

// Routes สำหรับการจอง
Route::prefix('booking')->name('hotel.booking.')->group(function () {
    Route::get('/create/{room}', [BookingController::class, 'create'])->name('create');
    Route::post('/', [BookingController::class, 'store'])->name('store');
    Route::get('/payment/{booking}', [BookingController::class, 'payment'])->name('payment');
    Route::post('/upload-payment/{booking}', [BookingController::class, 'uploadPayment'])->name('upload-payment');
    Route::get('/receipt/{booking}', [BookingController::class, 'receipt'])->name('receipt');
});

// Routes สำหรับปฏิทิน
Route::prefix('calendar')->name('hotel.calendar.')->group(function () {
    Route::get('/', [CalendarController::class, 'index'])->name('index');
    Route::get('/check-availability', [CalendarController::class, 'checkAvailability'])->name('check-availability');
});

// Routes สำหรับผู้ดูแลระบบ
Route::prefix('admin')->name('hotel.admin.')->group(function () {
    Route::post('/upload-image/{room}', [AdminController::class, 'uploadImage'])->name('upload-image');
});
