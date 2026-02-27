@extends('customer.layouts.app')

@section('title', 'จองห้อง ' . $room->name_room)

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('customer.home') }}">หน้าแรก</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customer.rooms.show', $room) }}">{{ $room->name_room }}</a></li>
                    <li class="breadcrumb-item active">จองห้อง</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-calendar-check me-2"></i>จองห้อง {{ $room->name_room }}
                    </h4>
                </div>
                <div class="card-body p-4">
                    <!-- ข้อมูลห้องพัก -->
                    <div class="row mb-4 bg-light p-3 rounded">
                        <div class="col-md-6">
                            <h6>ห้องพัก</h6>
                            <p class="mb-1"><strong>{{ $room->name_room }}</strong></p>
                            <p class="mb-1">ประเภท: {{ $room->type }}</p>
                            <p class="mb-0">ราคา: <span class="text-danger">฿{{ number_format($room->price, 2) }}</span>/คืน</p>
                        </div>
                        <div class="col-md-6">
                            <h6>วันที่เข้าพัก</h6>
                            <p class="mb-1">เช็คอิน: <strong>{{ request('check_in') }}</strong></p>
                            <p class="mb-0">เช็คเอาท์: <strong>{{ request('check_out') }}</strong></p>
                        </div>
                    </div>

                    <!-- ฟอร์มจองห้อง -->
                    <form method="POST" action="{{ route('customer.booking.store') }}">
                        @csrf
                        <input type="hidden" name="room_id" value="{{ $room->id }}">
                        <input type="hidden" name="check_in" value="{{ request('check_in') }}">
                        <input type="hidden" name="check_out" value="{{ request('check_out') }}">

                        <!-- ข้อมูลส่วนตัว -->
                        <h5 class="mb-3">
                            <i class="bi bi-person me-2"></i>ข้อมูลส่วนตัว
                        </h5>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="customer_name" class="form-label">ชื่อ-นามสกุล *</label>
                                <input type="text" class="form-control @error('customer_name') is-invalid @enderror" 
                                       name="customer_name" id="customer_name" required
                                       value="{{ old('customer_name') }}">
                                @error('customer_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="customer_phone" class="form-label">เบอร์โทรศัพท์ *</label>
                                <input type="tel" class="form-control @error('customer_phone') is-invalid @enderror" 
                                       name="customer_phone" id="customer_phone" required
                                       value="{{ old('customer_phone') }}">
                                @error('customer_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="customer_email" class="form-label">อีเมล *</label>
                                <input type="email" class="form-control @error('customer_email') is-invalid @enderror" 
                                       name="customer_email" id="customer_email" required
                                       value="{{ old('customer_email') }}">
                                @error('customer_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="guest_count" class="form-label">จำนวนผู้เข้าพัก *</label>
                                <select class="form-select @error('guest_count') is-invalid @enderror" 
                                        name="guest_count" id="guest_count" required>
                                    <option value="1" {{ old('guest_count', 1) == 1 ? 'selected' : '' }}>1 คน</option>
                                    <option value="2" {{ old('guest_count', 1) == 2 ? 'selected' : '' }}>2 คน</option>
                                    <option value="3" {{ old('guest_count', 1) == 3 ? 'selected' : '' }}>3 คน</option>
                                    <option value="4" {{ old('guest_count', 1) == 4 ? 'selected' : '' }}>4 คน</option>
                                </select>
                                @error('guest_count')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- ข้อมูลเพิ่มเติม -->
                        <h5 class="mb-3">
                            <i class="bi bi-chat-text me-2"></i>ข้อมูลเพิ่มเติม
                        </h5>
                        <div class="row mb-4">
                            <div class="col-12">
                                <label for="special_requests" class="form-label">คำขอพิเศษ (ถ้ามี)</label>
                                <textarea class="form-control" name="special_requests" id="special_requests" 
                                          rows="3" placeholder="เช่น ต้องการห้องชั้นล่าง, ต้องการเตียงเสริม เป็นต้น">{{ old('special_requests') }}</textarea>
                            </div>
                        </div>

                        <!-- สรุปการจอง -->
                        <h5 class="mb-3">
                            <i class="bi bi-receipt me-2"></i>สรุปการจอง
                        </h5>
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1">ห้อง: <strong>{{ $room->name_room }}</strong></p>
                                        <p class="mb-1">ประเภท: <strong>{{ $room->type }}</strong></p>
                                        <p class="mb-1">ราคาต่อคืน: <strong>฿{{ number_format($room->price, 2) }}</strong></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1">เช็คอิน: <strong>{{ request('check_in') }}</strong></p>
                                        <p class="mb-1">เช็คเอาท์: <strong>{{ request('check_out') }}</strong></p>
                                        <p class="mb-1">จำนวนคืน: <strong>
                                            <?php
                                            $checkIn = \Carbon\Carbon::parse(request('check_in'));
                                            $checkOut = \Carbon\Carbon::parse(request('check_out'));
                                            $nights = $checkIn->diffInDays($checkOut);
                                            echo $nights;
                                            ?>
                                        </strong> คืน</p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5>ราคารวม</h5>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <h4 class="text-danger">฿{{ number_format($room->price * $nights, 2) }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ปุ่มจอง -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle me-2"></i>ยืนยันการจอง
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
