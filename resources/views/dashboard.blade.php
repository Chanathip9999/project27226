@extends('customer.layouts.app')

@section('title', 'แผงควบคุม')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">
                <i class="bi bi-speedometer2 me-2"></i>แผงควบคุม
            </h1>
            <p class="lead">ยินดีต้อนรับสู่ระบบควบคุมของคุณ</p>
        </div>
    </div>

    <!-- สถิติการจอง -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h5><i class="bi bi-calendar-check me-2"></i>การจองทั้งหมด</h5>
                    <p class="h3 mb-0">{{ \App\Models\Booking::count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h5><i class="bi bi-check-circle me-2"></i>ยืนยันแล้ว</h5>
                    <p class="h3 mb-0">{{ \App\Models\Booking::where('status', 'confirmed')->count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body text-center">
                    <h5><i class="bi bi-clock me-2"></i>รอชำระเงิน</h5>
                    <p class="h3 mb-0">{{ \App\Models\Booking::where('status', 'pending')->count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h5><i class="bi bi-house-door me-2"></i>ห้องว่าง</h5>
                    <p class="h3 mb-0">{{ \App\Models\Rooms::where('status', 'available')->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- การจองล่าสุด -->
    <div class="row">
        <div class="col-12">
            <h3 class="mb-3">การจองล่าสุด</h3>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ห้อง</th>
                            <th>ลูกค้า</th>
                            <th>วันที่เข้าพัก</th>
                            <th>วันที่ออก</th>
                            <th>ราคา</th>
                            <th>สถานะ</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $recentBookings = \App\Models\Booking::orderBy('created_at', 'desc')->take(10)->get();
                        @endphp
                        @foreach($recentBookings as $booking)
                        <tr>
                            <td>{{ $booking->room->name_room ?? '-' }}</td>
                            <td>{{ $booking->customer_name }}</td>
                            <td>{{ \Carbon\Carbon::parse($booking->check_in)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($booking->check_out)->format('d/m/Y') }}</td>
                            <td>฿{{ number_format($booking->total_price, 2) }}</td>
                            <td>
                                <span class="badge bg-{{ 
                                    $booking->status == 'confirmed' ? 'success' : 
                                    ($booking->status == 'pending' ? 'warning' : 'danger') 
                                }}">
                                    {{ 
                                        $booking->status == 'confirmed' ? 'ยืนยันแล้ว' : 
                                        ($booking->status == 'pending' ? 'รอชำระเงิน' : 'ยกเลิก') 
                                    }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="/customer/booking/receipt/{{ $booking->id }}" class="btn btn-outline-primary btn-sm">ดูใบเสร็จ</a>
                                    @if($booking->status == 'pending')
                                        <a href="/customer/booking/payment/{{ $booking->id }}" class="btn btn-primary btn-sm">ชำระเงิน</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ลิงก์ด่วน -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-gear me-2"></i>จัดการระบบ
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="/admin" target="_blank" class="list-group-item list-group-item-action">
                            <i class="bi bi-shield-lock me-2"></i>เข้าสู่ระบบแอดมิน
                        </a>
                        <a href="/customer/rooms" class="list-group-item list-group-item-action">
                            <i class="bi bi-door-open me-2"></i>จัดการห้องพัก
                        </a>
                        <a href="/customer/calendar" class="list-group-item list-group-item-action">
                            <i class="bi bi-calendar-week me-2"></i>ปฏิทินความพร้อม
                        </a>
                        <a href="/customer/my-bookings" class="list-group-item list-group-item-action">
                            <i class="bi bi-calendar-check me-2"></i>การจองของฉัน
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-house me-2"></i>เมนูลอื่นๆ
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="/" class="list-group-item list-group-item-action">
                            <i class="bi bi-building me-2"></i>หน้าแรกโรงแรม
                        </a>
                        <a href="/logout" class="list-group-item list-group-item-action text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>ออกจากระบบ
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
