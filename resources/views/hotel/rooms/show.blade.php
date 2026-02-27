@extends('admin.layouts.app')

@section('title', 'รายละเอียดห้อง ' . $room->name_room)

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('hotel.home') }}">หน้าแรก</a></li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('hotel.rooms.type', $room->type) }}">{{ $room->type }}</a>
                    </li>
                    <li class="breadcrumb-item active">{{ $room->name_room }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <!-- รายละเอียดห้อง -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-door-open me-2"></i>{{ $room->name_room }}</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>ประเภทห้อง:</strong> {{ $room->type }}</p>
                            <p><strong>ราคา:</strong> <span class="text-danger">฿{{ number_format($room->price, 2) }}</span>/คืน</p>
                            <p><strong>สถานะ:</strong> 
                                <span class="badge bg-{{ $room->status == 'available' ? 'success' : 'danger' }}">
                                    {{ $room->status == 'available' ? 'ว่าง' : 'ไม่ว่าง' }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            @if($room->facility)
                                <p><strong>สิ่งอำนวยความสะดวก:</strong></p>
                                <div>
                                    @foreach(json_decode($room->facility) as $facility)
                                        <span class="badge bg-info me-1 mb-1">{{ $facility }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h5><i class="bi bi-info-circle me-2"></i>รายละเอียดเพิ่มเติม</h5>
                    <p>ห้องพัก{{ $room->type }}ของเรามีความสะดวกสบายและเป็นส่วนตัว เหมาะสำหรับการพักผ่อนทั้งแบบสั้นและยาว</p>
                    
                    @if($room->facility)
                        <p><strong>สิ่งอำนวยความสะดวกที่มีให้:</strong></p>
                        <ul>
                            @foreach(json_decode($room->facility) as $facility)
                                <li>{{ $facility }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        <!-- การจองห้อง -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-calendar-plus me-2"></i>จองห้องนี้</h5>
                </div>
                <div class="card-body">
                    @if($room->status == 'available')
                        <p class="text-success"><i class="bi bi-check-circle me-2"></i>ห้องนี้ว่างสำหรับการจอง</p>
                        
                        <div class="mb-3">
                            <label class="form-label">วันที่เช็คอิน</label>
                            <input type="date" class="form-control" id="check_in" min="{{ date('Y-m-d') }}">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">วันที่เช็คเอาท์</label>
                            <input type="date" class="form-control" id="check_out" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                        </div>
                        
                        <div class="mb-3">
                            <p class="mb-1"><strong>ราคาประเมิน:</strong></p>
                            <p class="h4 text-danger mb-0" id="estimated_price">฿{{ number_format($room->price, 2) }}</p>
                            <small class="text-muted" id="price_info">ต่อคืน</small>
                        </div>
                        
                        <a href="{{ route('hotel.booking.create', $room) }}" 
                           class="btn btn-success btn-lg w-100" 
                           id="booking_btn">
                            <i class="bi bi-calendar-plus me-2"></i>จองห้องนี้
                        </a>
                    @else
                        <p class="text-danger"><i class="bi bi-x-circle me-2"></i>ห้องนี้ไม่ว่างในขณะนี้</p>
                        <a href="{{ route('hotel.calendar.index') }}" class="btn btn-info w-100">
                            <i class="bi bi-calendar me-2"></i>ดูปฏิทินความพร้อม
                        </a>
                    @endif
                </div>
            </div>
            
            <!-- ปฏิทินความพร้อยย่อ -->
            <div class="card mt-3">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0"><i class="bi bi-calendar me-2"></i>ปฏิทินความพร้อม</h6>
                </div>
                <div class="card-body p-2">
                    <div class="text-center mb-2">
                        <small class="text-muted">เดือน {{ date('F Y') }}</small>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="font-size: 12px;">อา</th>
                                    <th class="text-center" style="font-size: 12px;">จ</th>
                                    <th class="text-center" style="font-size: 12px;">อ</th>
                                    <th class="text-center" style="font-size: 12px;">พ</th>
                                    <th class="text-center" style="font-size: 12px;">พฤ</th>
                                    <th class="text-center" style="font-size: 12px;">ศ</th>
                                    <th class="text-center" style="font-size: 12px;">ส</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for($week = 0; $week < 6; $week++)
                                    <tr>
                                        @for($day = 1; $day <= 7; $day++)
                                            @php
                                                $currentDay = $week * 7 + $day - date('N', strtotime(date('Y-m-01'))) + 1;
                                                $isValidDay = $currentDay > 0 && $currentDay <= date('t');
                                                $isToday = $isValidDay && $currentDay == date('d');
                                                $isWeekend = in_array($day, [6, 7]);
                                            @endphp
                                            <td class="text-center @if(!$isValidDay) bg-light @elseif($isToday) bg-primary text-white @elseif($isWeekend) bg-warning @endif" style="font-size: 11px;">
                                                @if($isValidDay) {{ $currentDay }} @endif
                                            </td>
                                        @endfor
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center">
                        <a href="{{ route('hotel.calendar.index', ['room_id' => $room->id]) }}" class="btn btn-sm btn-outline-primary">
                            ดูปฏิทินเต็ม
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkIn = document.getElementById('check_in');
    const checkOut = document.getElementById('check_out');
    const bookingBtn = document.getElementById('booking_btn');
    const estimatedPrice = document.getElementById('estimated_price');
    const priceInfo = document.getElementById('price_info');
    const roomPrice = {{ $room->price }};
    
    function updatePrice() {
        if (checkIn.value && checkOut.value) {
            const startDate = new Date(checkIn.value);
            const endDate = new Date(checkOut.value);
            const nights = Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24));
            
            if (nights > 0) {
                const totalPrice = roomPrice * nights;
                estimatedPrice.textContent = '฿' + totalPrice.toLocaleString('th-TH', {minimumFractionDigits: 2});
                priceInfo.textContent = nights + ' คืน';
                
                // อัปเดตลิงก์การจอง
                const url = new URL(bookingBtn.href);
                url.searchParams.set('check_in', checkIn.value);
                url.searchParams.set('check_out', checkOut.value);
                bookingBtn.href = url.toString();
            }
        }
    }
    
    checkIn.addEventListener('change', function() {
        checkOut.min = checkIn.value;
        if (checkOut.value && checkOut.value <= checkIn.value) {
            const tomorrow = new Date(checkIn.value);
            tomorrow.setDate(tomorrow.getDate() + 1);
            checkOut.value = tomorrow.toISOString().split('T')[0];
        }
        updatePrice();
    });
    
    checkOut.addEventListener('change', updatePrice);
});
</script>
@endsection
