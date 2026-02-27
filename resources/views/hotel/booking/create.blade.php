@extends('admin.layouts.app')

@section('title', 'จองห้อง ' . $room->name_room)

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <!-- Breadcrumb navigation -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('hotel.home') }}">หน้าแรก</a></li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('hotel.rooms.type', $room->type) }}">{{ $room->type_label }}</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('hotel.rooms.show', $room) }}">ห้อง {{ $room->name_room }}</a>
                    </li>
                    <li class="breadcrumb-item active">จองห้อง</li>
                </ol>
            </nav>
            <h2 class="mb-4"><i class="bi bi-person-plus me-2"></i>จองห้อง {{ $room->name_room }}</h2>
        </div>
    </div>

    <div class="row">
        <!-- ฟอร์มการจองห้อง -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>ข้อมูลการจอง</h5>
                </div>
                <div class="card-body">
                    <!-- ฟอร์มแบบ POST ธรรมดา -->
                    <form action="{{ route('hotel.booking.store') }}" method="POST">
                        @csrf
                        
                        <!-- ซ่อน ID ของห้องที่กำลังจอง -->
                        <input type="hidden" name="room_id" value="{{ $room->id }}">
                        
                        <!-- ข้อมูลส่วนตัวลูกค้า -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="customer_name" class="form-label">ชื่อ-นามสกุล <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('customer_name') is-invalid @enderror" 
                                       id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required>
                                @error('customer_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="customer_phone" class="form-label">เบอร์โทรศัพท์ <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control @error('customer_phone') is-invalid @enderror" 
                                       id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" required>
                                @error('customer_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="customer_email" class="form-label">อีเมล <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('customer_email') is-invalid @enderror" 
                                       id="customer_email" name="customer_email" value="{{ old('customer_email') }}" required>
                                @error('customer_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- วันที่เช็คอินและเช็คเอาท์ -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="check_in_date" class="form-label">วันที่เช็คอิน <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('check_in_date') is-invalid @enderror" 
                                       id="check_in_date" name="check_in_date" value="{{ old('check_in_date', $checkIn ?? '') }}" required>
                                @error('check_in_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="check_out_date" class="form-label">วันที่เช็คเอาท์ <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('check_out_date') is-invalid @enderror" 
                                       id="check_out_date" name="check_out_date" value="{{ old('check_out_date', $checkOut ?? '') }}" required>
                                @error('check_out_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle me-2"></i>ดำเนินการจอง
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ข้อมูลห้องและปฏิทิน -->
        <div class="col-lg-4">
            <!-- ข้อมูลห้อง -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>ข้อมูลห้อง</h6>
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ $room->name_room }}</h5>
                    <p class="card-text">
                        <strong>ประเภท:</strong> {{ $room->type_label }}<br>
                        <strong>ราคา:</strong> ฿{{ number_format($room->price, 2) }}/คืน<br>
                        @if($room->facility)
                            <strong>สิ่งอำนวยความสะดวก:</strong><br>
                            @foreach(json_decode($room->facility) as $facility)
                                <span class="badge bg-secondary me-1">{{ $facility }}</span>
                            @endforeach
                        @endif
                    </p>
                </div>
            </div>

            <!-- ปฏิทินความพร้อม -->
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0"><i class="bi bi-calendar me-2"></i>ปฏิทินความพร้อม - {{ $monthName }} {{ $year }}</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center">อา</th>
                                    <th class="text-center">จ</th>
                                    <th class="text-center">อ</th>
                                    <th class="text-center">พ</th>
                                    <th class="text-center">พฤ</th>
                                    <th class="text-center">ศ</th>
                                    <th class="text-center">ส</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($calendar['weeks'] as $week)
                                    <tr>
                                        @foreach($week as $day)
                                            @if(isset($day['empty']) && $day['empty'])
                                                <td class="text-center bg-light"></td>
                                            @else
                                                <td class="text-center @if($day['weekend']) bg-warning @endif @if(!$day['available']) bg-danger text-white @endif @if($day['today']) border border-primary @endif">
                                                    {{ $day['day'] }}
                                                </td>
                                            @endif
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="p-2 bg-light">
                        <small class="text-muted">
                            <span class="badge bg-success me-1">ว่าง</span>
                            <span class="badge bg-danger me-1">ไม่ว่าง</span>
                            <span class="badge bg-warning">วันหยุด</span>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
