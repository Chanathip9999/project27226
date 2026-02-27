@extends('admin.layouts.app')

@section('title', 'โรงแรมของเรา')

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-4"><i class="bi bi-building me-2"></i>โรงแรมของเรา</h1>
            <p class="lead">ยินดีต้อนรับสู่โรงแรมของเรา เรามีห้องพักหลากหลายประเภทให้คุณเลือก</p>
        </div>
    </div>

    <!-- ประเภทห้องพัก -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="mb-4"><i class="bi bi-door-open me-2"></i>ประเภทห้องพัก</h2>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-person-standing display-4 text-primary mb-3"></i>
                    <h5 class="card-title">ห้องเดี่ยว</h5>
                    <p class="card-text">ห้องพักสำหรับ 1 คน มีพื้นที่เหมาะสมสำหรับการพักผ่อน</p>
                    <a href="{{ route('hotel.rooms.type', 'เดี่ยว') }}" class="btn btn-primary">ดูห้องว่าง</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-people display-4 text-success mb-3"></i>
                    <h5 class="card-title">ห้องคู่</h5>
                    <p class="card-text">ห้องพักสำหรับ 2 คน เหมาะสำหรับคู่รักหรือเพื่อน</p>
                    <a href="{{ route('hotel.rooms.type', 'คู่') }}" class="btn btn-primary">ดูห้องว่าง</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-calendar-week display-4 text-warning mb-3"></i>
                    <h5 class="card-title">ปฏิทินความพร้อม</h5>
                    <p class="card-text">ตรวจสอบวันที่ว่างของห้องพักทั้งหมด</p>
                    <a href="{{ route('hotel.calendar.index') }}" class="btn btn-warning">ดูปฏิทิน</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ห้องพักแนะนำ -->
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4"><i class="bi bi-star me-2"></i>ห้องพักแนะนำ</h2>
        </div>
        
        @php
            $featuredRooms = \App\Models\Rooms::take(3)->get();
        @endphp
        
        @foreach($featuredRooms as $room)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0">{{ $room->name_room }}</h6>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            <strong>ประเภท:</strong> {{ $room->type }}<br>
                            <strong>ราคา:</strong> ฿{{ number_format($room->price, 2) }}/คืน<br>
                            <strong>สถานะ:</strong> 
                            <span class="badge bg-{{ $room->status == 'available' ? 'success' : 'danger' }}">
                                {{ $room->status == 'available' ? 'ว่าง' : 'ไม่ว่าง' }}
                            </span>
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
                        <a href="{{ route('hotel.rooms.show', $room) }}" class="btn btn-outline-primary btn-sm">ดูรายละเอียด</a>
                        @if($room->status == 'available')
                            <a href="{{ route('hotel.booking.create', $room) }}" class="btn btn-primary btn-sm">จองห้อง</a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
