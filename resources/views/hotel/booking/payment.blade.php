@extends('admin.layouts.app')

@section('title', 'ชำระเงิน')

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('hotel.home') }}">หน้าแรก</a></li>
                    <li class="breadcrumb-item active">ชำระเงิน</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-credit-card me-2"></i>ชำระเงิน</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        กรุณาชำระเงินภายใน 24 ชั่วโมง หลังจากนั้นการจองจะถูกยกเลิกโดยอัตโนมัติ
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6>ข้อมูลการโอนเงิน</h6>
                            <div class="bg-light p-3 rounded">
                                <p class="mb-2"><strong>ธนาคาร:</strong> ธนาคารกรุงไทย</p>
                                <p class="mb-2"><strong>ชื่อบัญชี:</strong> หอพักของเรา</p>
                                <p class="mb-2"><strong>เลขที่บัญชี:</strong> 123-4-56789-0</p>
                                <p class="mb-0"><strong>จำนวนเงิน:</strong> 
                                    <span class="text-danger fw-bold">{{ number_format($booking->total_price) }} บาท</span>
                                </p>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <h6>QR Code สำหรับชำระเงิน</h6>
                            <div class="text-center bg-light p-3 rounded">
                                <div class="mb-3">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode('amount=' . $booking->total_price . '&name=หอพัก') }}" 
                                         alt="QR Code" class="img-fluid">
                                </div>
                                <small class="text-muted">สแกน QR Code เพื่อชำระเงิน</small>
                            </div>
                        </div>
                    </div>

                    <!-- ฟอร์มอัปโหลดหลักฐานการชำระเงิน -->
                    <div class="mt-4">
                        <h6><i class="bi bi-upload me-2"></i>อัปโหลดหลักฐานการชำระเงิน</h6>
                        <form action="{{ route('hotel.booking.upload-payment', $booking) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="payment_qr" class="form-label">แนบรูปภาพหลักฐานการโอนเงิน</label>
                                <input type="file" class="form-control @error('payment_qr') is-invalid @enderror" 
                                       id="payment_qr" name="payment_qr" accept="image/*" required>
                                @error('payment_qr')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">ไฟล์ที่อนุญาต: jpg, jpeg, png, gif (ขนาดสูงสุด 2MB)</div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle me-2"></i>ยืนยันการชำระเงิน
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- ข้อมูลการจอง -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="bi bi-receipt me-2"></i>รายละเอียดการจอง</h6>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>เลขที่การจอง:</strong> #{{ $booking->id }}</p>
                    <p class="mb-2"><strong>ห้อง:</strong> {{ $booking->room->name_room }}</p>
                    <p class="mb-2"><strong>ประเภท:</strong> {{ $booking->room->type_label }}</p>
                    <p class="mb-2"><strong>ชื่อผู้จอง:</strong> {{ $booking->customer_name }}</p>
                    <p class="mb-2"><strong>เบอร์โทรศัพท์:</strong> {{ $booking->customer_phone }}</p>
                    <p class="mb-2"><strong>อีเมล:</strong> {{ $booking->customer_email }}</p>
                    <p class="mb-2"><strong>วันที่เช็คอิน:</strong> {{ $booking->check_in->format('d/m/Y') }}</p>
                    <p class="mb-2"><strong>วันที่เช็คเอาท์:</strong> {{ $booking->check_out->format('d/m/Y') }}</p>
                    <p class="mb-2"><strong>จำนวนคืน:</strong> {{ $booking->nights }} คืน</p>
                    <p class="mb-0"><strong>ราคาต่อคืน:</strong> ฿{{ number_format($booking->room->price, 2) }}</p>
                    
                    <hr>
                    
                    <p class="mb-0"><strong>รวมทั้งหมด:</strong> 
                        <span class="text-danger fw-bold fs-5">฿{{ number_format($booking->total_price, 2) }}</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
