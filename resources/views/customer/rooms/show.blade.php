@extends('customer.layouts.app')

@section('title', 'รายละเอียดห้อง ' . $room->name_room)

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('customer.home') }}">หน้าแรก</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customer.rooms.index') }}">ห้องพัก</a></li>
                    <li class="breadcrumb-item active">{{ $room->name_room }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            @if($room->image)
                <img src="{{ asset('storage/' . $room->image) }}" 
                     class="img-fluid rounded shadow" alt="{{ $room->name_room }}">
            @else
                <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                     style="height: 400px;">
                    <i class="bi bi-image display-1 text-muted"></i>
                </div>
            @endif
        </div>
        <div class="col-md-6">
            <h1 class="mb-3">{{ $room->name_room }}</h1>
            <p class="badge bg-primary fs-6 mb-3">{{ $room->type }}</p>
            
            <div class="mb-4">
                <h4>ราคา</h4>
                <p class="text-danger fs-3 fw-bold">฿{{ number_format($room->price, 2) }}<span class="fs-6 text-muted">/คืน</span></p>
            </div>

            <div class="mb-4">
                <h4>สถานะ</h4>
                <span class="badge bg-{{ $room->status == 'available' ? 'success' : 'danger' }} fs-6">
                    {{ $room->status == 'available' ? 'ว่าง' : 'ไม่ว่าง' }}
                </span>
            </div>

            @if($room->facility)
                <div class="mb-4">
                    <h4>สิ่งอำนวยความสะดวก</h4>
                    <div class="row">
                        @foreach(json_decode($room->facility) as $facility)
                            <div class="col-6 mb-2">
                                <i class="bi bi-check-circle text-success me-2"></i>{{ $facility }}
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mb-4">
                <h4>จองห้องพัก</h4>
                <form method="GET" action="{{ route('customer.booking.create', $room) }}">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="check_in" class="form-label">วันที่เช็คอิน</label>
                            <input type="date" class="form-control" name="check_in" 
                                   value="{{ request('check_in') ?? date('Y-m-d') }}" 
                                   min="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="check_out" class="form-label">วันที่เช็คเอาท์</label>
                            <input type="date" class="form-control" name="check_out" 
                                   value="{{ request('check_out') ?? date('Y-m-d', strtotime('+1 day')) }}" 
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                        </div>
                        <div class="col-12">
                            @if($room->status == 'available')
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="bi bi-calendar-check me-2"></i>จองห้องนี้
                                </button>
                            @else
                                <button class="btn btn-secondary btn-lg w-100" disabled>
                                    <i class="bi bi-x-circle me-2"></i>ห้องไม่ว่าง
                                </button>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ปฏิทินความพร้อมย่อ -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-calendar-week me-2"></i>ปฏิทินความพร้อม</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <a href="{{ route('customer.calendar') }}" class="btn btn-outline-primary">
                            <i class="bi bi-calendar-full me-2"></i>ดูปฏิทินความพร้อมทั้งหมด
                        </a>
                    </div>
                    <p class="text-muted text-center">
                        ตรวจสอบวันที่ว่างของห้องพักทั้งหมดในเดือนต่างๆ
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- ห้องที่คล้ายกัน -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">ห้องที่คล้ายกัน</h3>
            <div class="row">
                <?php
                $similarRooms = \App\Models\Rooms::where('type', $room->type)
                    ->where('id', '!=', $room->id)
                    ->where('status', 'available')
                    ->take(3)
                    ->get();
                ?>
                @if($similarRooms->count() > 0)
                    @foreach($similarRooms as $similarRoom)
                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5>{{ $similarRoom->name_room }}</h5>
                                    <p class="text-danger">฿{{ number_format($similarRoom->price, 2) }}/คืน</p>
                                    <a href="{{ route('customer.rooms.show', $similarRoom) }}" 
                                       class="btn btn-outline-primary btn-sm">ดูรายละเอียด</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <p class="text-muted">ไม่มีห้องที่คล้ายกันในขณะนี้</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
