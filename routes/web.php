<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoompagesController;
use App\Http\Controllers\Admin\BookingpagesController;
use App\Http\Controllers\Admin\CheckpagesController;
use App\Http\Controllers\Admin\PaymentpagesController;
use App\Http\Controllers\Admin\ReportpagesController;
use App\Http\Controllers\Admin\CheckInOutController;

// หน้าแรกของเว็บไซต์ (ลูกค้า - demo-hotel style)
Route::get('/', function () {
    return view('customer.home');
});

// ระบบลูกค้า (Customer Portal)
Route::prefix('customer')->name('customer.')->group(function () {
    require __DIR__.'/customer/web.php';
});

// ระบบแอดมิน (Admin Panel)
Route::prefix('admin')->name('admin.')->group(function () {
    // Memu Navbar
    Route::get('/',[DashboardController::class, 'index'])->name('dashboard');
    Route::get('/roompages',[RoompagesController::class, 'index'])->name('roompages');
    Route::get('/booking',[BookingpagesController::class, 'index'])->name('booking');
    Route::get('/check-in-out',[CheckpagesController::class, 'index'])->name('check-in-out');
    Route::get('/payment',[PaymentpagesController::class, 'index'])->name('payment');
    Route::get('/report',[ReportpagesController::class, 'index'])->name('report');

    Route::get('/check-in', [CheckInOutController::class, 'checkIn'])->name('check-in');

    // Roompages
    Route::get('/create-roompages', [RoompagesController::class, 'create'])->name('create-roompages');
    Route::post('/store-roompages', [RoompagesController::class, 'store'])->name('store-roompages');
    Route::get('/edit-roompages/{id}', [RoompagesController::class, 'edit'])->name('edit-roompages');
    Route::put('/update-roompages/{id}', [RoompagesController::class, 'update'])->name('update-roompages');
    Route::delete('/delete-roompages/{id}',[RoompagesController::class, 'destroy'])->name('delete-roompages');
});

// ระบบโมดูลโรงแรม (เก็บไว้สำหรับความเข้ากันได้)
Route::prefix('hotel')->name('hotel.')->group(function () {
    require __DIR__.'/hotel/web.php';
});

// Authentication Routes (เพิ่มเข้ามาเพื่อความสมบูรณ์)
Route::middleware('guest')->group(function () {
    Route::get('login', function () {
        return view('auth.login');
    })->name('login');
    
    Route::get('register', function () {
        return view('auth.register');
    })->name('register');
});

Route::middleware('auth')->group(function () {
    Route::get('dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('logout', function () {
        // ทำการ logout แบบง่ายๆ
        session()->flush();
        return redirect('/')->with('success', 'ออกจากระบบสำเร็จแล้ว');
    })->name('logout');
});