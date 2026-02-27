<?php

use App\Http\Controllers\Hotel\RoomController;
use App\Http\Controllers\Hotel\BookingController;
use App\Http\Controllers\Hotel\CalendarController;
use App\Http\Controllers\Hotel\AdminController;

// Routes สำหรับผู้ดูแลระบบ (Admin)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    // จัดการห้องพัก
    Route::prefix('rooms')->name('rooms.')->group(function () {
        Route::get('/', [RoomController::class, 'adminIndex'])->name('index');
        Route::get('/create', [RoomController::class, 'create'])->name('create');
        Route::post('/', [RoomController::class, 'store'])->name('store');
        Route::get('/{room}/edit', [RoomController::class, 'edit'])->name('edit');
        Route::put('/{room}', [RoomController::class, 'update'])->name('update');
        Route::delete('/{room}', [RoomController::class, 'destroy'])->name('destroy');
        Route::post('/upload-image/{room}', [AdminController::class, 'uploadImage'])->name('upload-image');
    });
    
    // จัดการการจอง
    Route::prefix('bookings')->name('bookings.')->group(function () {
        Route::get('/', [BookingController::class, 'adminIndex'])->name('index');
        Route::get('/{booking}', [BookingController::class, 'adminShow'])->name('show');
        Route::put('/{booking}/status', [BookingController::class, 'updateStatus'])->name('update-status');
        Route::delete('/{booking}', [BookingController::class, 'destroy'])->name('destroy');
    });
    
    // จัดการปฏิทิน
    Route::prefix('calendar')->name('calendar.')->group(function () {
        Route::get('/', [CalendarController::class, 'adminIndex'])->name('index');
        Route::get('/analytics', [CalendarController::class, 'analytics'])->name('analytics');
    });
    
    // รายงาน
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/revenue', [BookingController::class, 'revenueReport'])->name('revenue');
        Route::get('/occupancy', [CalendarController::class, 'occupancyReport'])->name('occupancy');
        Route::get('/bookings', [BookingController::class, 'bookingReport'])->name('bookings');
    });
});

// Routes สำหรับระบบเดิม (เก็บไว้เพื่อความเข้ากันได้)
Route::get('/roompages', function () {
    return redirect()->route('admin.rooms.index');
});

Route::get('/booking', function () {
    return redirect()->route('admin.bookings.index');
});

Route::get('/check-in-out', function () {
    return redirect()->route('admin.bookings.index');
});

Route::get('/payment', function () {
    return redirect()->route('admin.reports.revenue');
});

Route::get('/report', function () {
    return redirect()->route('admin.reports.revenue');
});
