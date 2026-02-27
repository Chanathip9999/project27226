@extends('admin.layouts.app')

@section('title', 'ห้อง' . $type)

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('hotel.home') }}">หน้าแรก</a></li>
                    <li class="breadcrumb-item active">ห้อง{{ $type }}</li>
                </ol>
            </nav>
            <h2 class="mb-4"><i class="bi bi-door-open me-2"></i>ห้อง{{ $type }}</h2>
        </div>
    </div>

    <!-- ตัวกรองวันที่ -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-calendar-range me-2"></i>ตรวจสอบวันที่ว่าง</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('hotel.rooms.type', $type) }}">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="check_in" class="form-label">วันที่เช็คอิน</label>
                                <input type="date" class="form-control" name="check_in" 
                                       value="{{ $checkIn ?? '' }}" min="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-4">
                                <label for="check_out" class="form-label">วันที่เช็คเอาท์</label>
                                <input type="date" class="form-control" name="check_out" 
                                       value="{{ $checkOut ?? '' }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search me-2"></i>ตรวจสอบห้องว่าง
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- รายการห้อง -->
    <div class="row">
        @if($rooms->count() > 0)
            @foreach($rooms as $room)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100">
                        @if($room->image)
                            <img src="{{ asset('storage/' . $room->image) }}" 
                                 class="card-img-top" alt="{{ $room->name_room }}" 
                                 style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                 style="height: 200px;">
                                <i class="bi bi-image display-4 text-muted"></i>
                            </div>
                        @endif
                        
                        <div class="card-body">
                            <h5 class="card-title">{{ $room->name_room }}</h5>
                            <p class="card-text">
                                <strong>ประเภท:</strong> {{ $room->type }}<br>
                                <strong>ราคา:</strong> 
                                <span class="text-danger">฿{{ number_format($room->price, 2) }}</span>/คืน<br>
                                <strong>สถานะ:</strong> 
                                @if($checkIn && $checkOut)
                                    @php
                                        $isAvailable = app(\App\Http\Controllers\Hotel\RoomController::class)
                                            ->isRoomAvailable($room, $checkIn, $checkOut);
                                    @endphp
                                    <span class="badge bg-{{ $isAvailable ? 'success' : 'danger' }}">
                                        {{ $isAvailable ? 'ว่างในช่วงเวลานี้' : 'ไม่ว่างในช่วงเวลานี้' }}
                                    </span>
                                @else
                                    <span class="badge bg-{{ $room->status == 'available' ? 'success' : 'danger' }}">
                                        {{ $room->status == 'available' ? 'ว่าง' : 'ไม่ว่าง' }}
                                    </span>
                                @endif
                            </p>
                            
                            @if($room->facility)
                                <div class="mb-2">
                                    <strong>สิ่งอำนวยความสะดวก:</strong><br>
                                    @foreach(json_decode($room->facility) as $facility)
                                        <span class="badge bg-secondary me-1">{{ $facility }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        
                        <div class="card-footer">
                            <div class="btn-group w-100" role="group">
                                <a href="{{ route('hotel.rooms.show', $room) }}" 
                                   class="btn btn-outline-primary">ดูรายละเอียด</a>
                                @if($room->status == 'available')
                                    <a href="{{ route('hotel.booking.create', $room) }}" 
                                       class="btn btn-primary">จองห้อง</a>
                                @else
                                    <button class="btn btn-secondary" disabled>ไม่ว่าง</button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-12">
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    ไม่พบห้อง{{ $type }}ที่ตรงกับเงื่อนไข
                </div>
            </div>
        @endif
    </div>

    <!-- สถิติ -->
    @if($rooms->count() > 0)
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h5><i class="bi bi-house-door me-2"></i>ห้องทั้งหมด</h5>
                        <p class="h3 mb-0">{{ $rooms->count() }} ห้อง</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <h5><i class="bi bi-cash me-2"></i>ราคาเฉลี่ย</h5>
                        <p class="h3 mb-0">฿{{ number_format($rooms->avg('price'), 2) }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-dark">
                    <div class="card-body text-center">
                        <h5><i class="bi bi-tag me-2"></i>ประเภทห้อง</h5>
                        <p class="h3 mb-0">{{ $type }}</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
