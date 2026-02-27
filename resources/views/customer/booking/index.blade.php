@extends('customer.layouts.app')

@section('title', 'การจองของฉัน')

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('customer.home') }}">หน้าแรก</a></li>
                    <li class="breadcrumb-item active">การจองของฉัน</li>
                </ol>
            </nav>
            <h2 class="mb-4"><i class="bi bi-calendar-check me-2"></i>การจองของฉัน</h2>
        </div>
    </div>

    @if($bookings->count() > 0)
        <div class="row">
            @foreach($bookings as $booking)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0">ห้อง {{ $booking->room->name_room }}</h6>
                        </div>
                        <div class="card-body">
                            <p class="mb-2">
                                <strong>วันที่เข้าพัก:</strong> {{ \Carbon\Carbon::parse($booking->check_in)->format('d/m/Y') }}
                            </p>
                            <p class="mb-2">
                                <strong>วันที่ออก:</strong> {{ \Carbon\Carbon::parse($booking->check_out)->format('d/m/Y') }}
                            </p>
                            <p class="mb-2">
                                <strong>ราคารวม:</strong> 
                                <span class="text-danger">฿{{ number_format($booking->total_price, 2) }}</span>
                            </p>
                            <p class="mb-2">
                                <strong>สถานะ:</strong>
                                <span class="badge bg-{{ 
                                    $booking->status == 'confirmed' ? 'success' : 
                                    ($booking->status == 'pending' ? 'warning' : 'danger') 
                                }}">
                                    {{ 
                                        $booking->status == 'confirmed' ? 'ยืนยันแล้ว' : 
                                        ($booking->status == 'pending' ? 'รอชำระเงิน' : 'ยกเลิก') 
                                    }}
                                </span>
                            </p>
                        </div>
                        <div class="card-footer">
                            <div class="btn-group w-100" role="group">
                                <a href="{{ route('customer.booking.receipt', $booking) }}" 
                                   class="btn btn-outline-primary btn-sm">ดูใบเสร็จ</a>
                                @if($booking->status == 'pending')
                                    <a href="{{ route('customer.booking.payment', $booking) }}" 
                                       class="btn btn-primary btn-sm">ชำระเงิน</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-calendar-x display-1 text-muted mb-3"></i>
            <h4 class="text-muted">ยังไม่มีการจอง</h4>
            <p class="text-muted">คุณยังไม่มีการจองห้องพักในระบบ</p>
            <a href="{{ route('customer.home') }}" class="btn btn-primary">
                <i class="bi bi-house-door me-2"></i>กลับไปหน้าแรก
            </a>
        </div>
    @endif
</div>
@endsection
