@extends('customer.layouts.app')

@section('title', 'โรงแรมของเรา - จองห้องพักออนไลน์')

@section('hero')
<div class="hero-section text-white py-20">
    <div class="container text-center position-relative" style="z-index: 1;">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-5xl font-bold mb-4 animate-fade-in text-shadow">
                🏨 ยินดีต้อนรับสู่โรงแรมของเรา [อัปเดทล่าสุด]
            </h1>
            <p class="text-xl mb-8 animate-fade-in-up text-shadow">
                ✨ สัมผัสประสบการณ์การพักผ่อนที่ดีที่สุดยอดีดียว พร้อมบริการคุณภาพระดับ 5 ดาว ✨
            </p>
            
            <!-- ปุ่มเข้าสู่หน้าแอดมิน -->
            <div class="mb-8 animate-fade-in-up">
                <div class="bg-red-600 inline-block rounded-lg p-1 shadow-lg">
                    <a href="/admin" target="_blank" class="btn btn-light btn-lg px-6 py-3 text-danger fw-bold">
                        <i class="bi bi-shield-lock me-2"></i>🔥 เข้าสู่ระบบแอดมิน [อัปเดท]
                    </a>
                </div>
                <div class="mt-2">
                    <span class="text-yellow-300 text-sm">⚠️ สำหรับผู้ดูแลระบบเท่านั้น</span>
                </div>
            </div>
            
            <!-- ปุ่มดูปฏิทิน -->
            <div class="mb-3 animate-fade-in-up">
                <a href="/customer/calendar" class="btn btn-outline-light btn-lg">
                    <i class="bi bi-calendar-week me-2"></i>ดูปฏิทินห้องว่าง
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card room-card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-wind display-1 text-primary mb-3"></i>
                    <h5 class="card-title">แอร์เตียงเดี่ยว</h5>
                    <p class="card-text">ห้องพักปรับอากาศ พร้อมเตียงขนาดเดี่ยว</p>
                    <p class="text-primary fw-bold">600 บาท/คืน ✅ [อัปเดทล่าสุด]</p>
                    <a href="/customer/rooms/type/เดี่ยว" class="btn btn-primary w-100">
                        เลือกห้องนี้
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card room-card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-wind display-1 text-info mb-3"></i>
                    <h5 class="card-title">แอร์เตียงคู่</h5>
                    <p class="card-text">ห้องพักปรับอากาศ พร้อมเตียงขนาดคู่</p>
                    <p class="text-info fw-bold">600 บาท/คืน ✅ [อัปเดทล่าสุด]</p>
                    <a href="/customer/rooms/type/คู่" class="btn btn-info w-100">
                        เลือกห้องนี้
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card room-card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-star display-1 text-warning mb-3"></i>
                    <h5 class="card-title">ห้อง VIP</h5>
                    <p class="card-text">ห้องพักระดับ VIP พร้อมสิ่งอำนวยความสะดวกครบครัน</p>
                    <p class="text-warning fw-bold">1500 บาท/คืน</p>
                    <a href="/customer/rooms/type/VIP" class="btn btn-warning w-100">
                        เลือกห้องนี้
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card room-card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-people display-1 text-success mb-3"></i>
                    <h5 class="card-title">ห้องครอบครัว</h5>
                    <p class="card-text">ห้องพักขนาดใหญ่ พร้อมห้องครัวส่วนตัว</p>
                    <p class="text-success fw-bold">2000 บาท/คืน</p>
                    <a href="/customer/rooms/type/Family" class="btn btn-success w-100">
                        เลือกห้องนี้
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS สำหรับการ์ดห้องพัก -->
<style>
.room-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
    border-radius: 15px;
    overflow: hidden;
}

.room-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.room-card .card-body {
    padding: 2rem;
}

.display-1 {
    font-size: 4rem;
}
</style>
@endsection
