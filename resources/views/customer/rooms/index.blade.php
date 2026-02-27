@extends('customer.layouts.app')

@section('title', 'ห้องพักทั้งหมด - ' . $type)

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('customer.home') }}">หน้าแรก</a></li>
                    <li class="breadcrumb-item active">ห้อง{{ $type ?? 'ทั้งหมด' }}</li>
                </ol>
            </nav>
            <h2 class="mb-4"><i class="bi bi-door-open me-2"></i>ห้อง{{ $type ?? 'ทั้งหมด' }}</h2>
        </div>
    </div>

    <!-- ตัวกรอง -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>ค้นหาห้องพัก</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="/customer/rooms/search">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="check_in" class="form-label">วันที่เช็คอิน</label>
                                <input type="date" class="form-control" name="check_in" 
                                       value="{{ request('check_in') }}" min="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="check_out" class="form-label">วันที่เช็คเอาท์</label>
                                <input type="date" class="form-control" name="check_out" 
                                       value="{{ request('check_out') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                            </div>
                            <div class="col-md-3">
                                <label for="type" class="form-label">ประเภทห้อง</label>
                                <select class="form-select" name="type">
                                    <option value="">ทุกประเภท</option>
                                    <option value="เดี่ยว" {{ request('type') == 'เดี่ยว' ? 'selected' : '' }}>ห้องเดี่ยว</option>
                                    <option value="คู่" {{ request('type') == 'คู่' ? 'selected' : '' }}>ห้องคู่</option>
                                    <option value="VIP" {{ request('type') == 'VIP' ? 'selected' : '' }}>ห้อง VIP</option>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search me-2"></i>ค้นหา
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
                    <div class="card h-100 shadow-sm hotel-card">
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
                                <span class="badge bg-primary">{{ $room->type }}</span><br>
                                <strong>ราคา:</strong> 
                                <span class="text-danger fs-5">฿{{ number_format($room->price, 2) }}</span>/คืน<br>
                                <strong>สถานะ:</strong> 
                                @if(request('check_in') && request('check_out'))
                                    @php
                                        $isAvailable = app(\App\Http\Controllers\Hotel\RoomController::class)
                                            ->isRoomAvailable($room, request('check_in'), request('check_out'));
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
                                <a href="{{ route('customer.rooms.show', $room) }}" 
                                   class="btn btn-outline-primary">ดูรายละเอียด</a>
                                @if($room->status == 'available')
                                    <a href="{{ route('customer.booking.create', $room) }}" 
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
                <div class="alert alert-warning text-center">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    ไม่พบห้องพักที่ตรงกับเงื่อนไข
                </div>
            </div>
        @endif
    </div>

    <!-- สถิติ -->
    @if($rooms->count() > 0)
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h5><i class="bi bi-house-door me-2"></i>ห้องทั้งหมด</h5>
                        <p class="h3 mb-0">{{ $rooms->count() }} ห้อง</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <h5><i class="bi bi-cash me-2"></i>ราคาเฉลี่ย</h5>
                        <p class="h3 mb-0">฿{{ number_format($rooms->avg('price'), 2) }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-dark">
                    <div class="card-body text-center">
                        <h5><i class="bi bi-tag me-2"></i>ประเภทห้อง</h5>
                        <p class="h3 mb-0">{{ $type ?? 'ทั้งหมด' }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <h5><i class="bi bi-check-circle me-2"></i>ห้องว่าง</h5>
                        <p class="h3 mb-0">{{ $rooms->where('status', 'available')->count() }} ห้อง</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
