@extends('admin.layouts.app')

@section('title', 'ปฏิทินความพร้อมห้องพัก')

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-4"><i class="bi bi-calendar-week me-2"></i>ปฏิทินความพร้อมห้องพัก</h1>
            <p class="lead">ตรวจสอบวันที่ว่างของห้องพักทั้งหมดในเดือนต่างๆ</p>
        </div>
    </div>

    <!-- ตัวกรอง -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>ตัวกรอง</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('hotel.calendar.index') }}">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="month" class="form-label">เดือน</label>
                                <select name="month" id="month" class="form-select">
                                    @for($m = 1; $m <= 12; $m++)
                                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                            {{ $monthNames[$m - 1] }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="year" class="form-label">ปี</label>
                                <select name="year" id="year" class="form-select">
                                    @for($y = date('Y') - 2; $y <= date('Y') + 2; $y++)
                                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                                            {{ $y + 543 }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="type" class="form-label">ประเภทห้อง</label>
                                <select name="type" id="type" class="form-select">
                                    <option value="all" {{ $roomType == 'all' ? 'selected' : '' }}>ทุกประเภท</option>
                                    <option value="เดี่ยว" {{ $roomType == 'เดี่ยว' ? 'selected' : '' }}>ห้องเดี่ยว</option>
                                    <option value="คู่" {{ $roomType == 'คู่' ? 'selected' : '' }}>ห้องคู่</option>
                                    <option value="VIP" {{ $roomType == 'VIP' ? 'selected' : '' }}>ห้อง VIP</option>
                                    <option value="Family" {{ $roomType == 'Family' ? 'selected' : '' }}>ห้องครอบครัว</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="room_id" class="form-label">ห้องที่ต้องการ</label>
                                <select name="room_id" id="room_id" class="form-select">
                                    <option value="">ทุกห้อง</option>
                                    @foreach($rooms as $room)
                                        <option value="{{ $room->id }}" {{ $roomId == $room->id ? 'selected' : '' }}>
                                            {{ $room->name_room }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search me-2"></i>ค้นหา
                                </button>
                                <a href="{{ route('hotel.calendar.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-clockwise me-2"></i>รีเซ็ต
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ปฏิทิน -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-calendar me-2"></i>
                        {{ $monthName }} {{ $year + 543 }}
                    </h5>
                    <div>
                        <a href="{{ route('hotel.calendar.index', ['month' => $prevMonth, 'year' => $prevYear, 'type' => $roomType, 'room_id' => $roomId]) }}" 
                           class="btn btn-sm btn-light">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                        <a href="{{ route('hotel.calendar.index', ['month' => $nextMonth, 'year' => $nextYear, 'type' => $roomType, 'room_id' => $roomId]) }}" 
                           class="btn btn-sm btn-light">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-calendar mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 14.28%;">อาทิตย์</th>
                                    <th class="text-center" style="width: 14.28%;">จันทร์</th>
                                    <th class="text-center" style="width: 14.28%;">อังคาร</th>
                                    <th class="text-center" style="width: 14.28%;">พุธ</th>
                                    <th class="text-center" style="width: 14.28%;">พฤหัสบดี</th>
                                    <th class="text-center" style="width: 14.28%;">ศุกร์</th>
                                    <th class="text-center" style="width: 14.28%;">เสาร์</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($calendar['weeks'] as $week)
                                    <tr>
                                        @foreach($week as $day)
                                            @if(isset($day['empty']) && $day['empty'])
                                                <td class="calendar-day empty"></td>
                                            @else
                                                <td class="calendar-day 
                                                    @if($day['today']) today @endif
                                                    @if($day['weekend']) weekend @endif
                                                    @if(!$day['available']) not-available @endif
                                                    @if($day['available']) available @endif">
                                                    
                                                    <div class="day-number">{{ $day['day'] }}</div>
                                                    
                                                    @if(isset($day['rooms']) && count($day['rooms']) > 0)
                                                        <div class="room-status">
                                                            @foreach($day['rooms'] as $roomId => $roomData)
                                                                <div class="room-item">
                                                                    <small>{{ $roomData['room']->name_room }}</small>
                                                                    @if($roomData['available'])
                                                                        <i class="bi bi-check-circle text-success"></i>
                                                                    @else
                                                                        <i class="bi bi-x-circle text-danger"></i>
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                    
                                                    @if($day['available'])
                                                        <div class="text-center mt-1">
                                                            <small class="text-success">ว่าง</small>
                                                        </div>
                                                    @else
                                                        <div class="text-center mt-1">
                                                            <small class="text-danger">ไม่ว่าง</small>
                                                        </div>
                                                    @endif
                                                </td>
                                            @endif
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- สถิติ -->
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h5><i class="bi bi-check-circle me-2"></i>ห้องว่าง</h5>
                    <p class="h3 mb-0">
                        @php
                            $availableDays = 0;
                            foreach($calendar['weeks'] as $week) {
                                foreach($week as $day) {
                                    if(isset($day['available']) && $day['available']) {
                                        $availableDays++;
                                    }
                                }
                            }
                        @endphp
                        {{ $availableDays }} วัน
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h5><i class="bi bi-x-circle me-2"></i>ห้องไม่ว่าง</h5>
                    <p class="h3 mb-0">
                        @php
                            $notAvailableDays = 0;
                            foreach($calendar['weeks'] as $week) {
                                foreach($week as $day) {
                                    if(isset($day['available']) && !$day['available']) {
                                        $notAvailableDays++;
                                    }
                                }
                            }
                        @endphp
                        {{ $notAvailableDays }} วัน
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h5><i class="bi bi-house-door me-2"></i>ห้องทั้งหมด</h5>
                    <p class="h3 mb-0">{{ $rooms->count() }} ห้อง</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.calendar-day {
    height: 120px;
    vertical-align: top;
    position: relative;
}

.calendar-day.empty {
    background-color: #f8f9fa;
}

.calendar-day.today {
    background-color: #e3f2fd;
    border: 2px solid #2196f3;
}

.calendar-day.weekend {
    background-color: #fff3cd;
}

.calendar-day.available {
    background-color: #d4edda;
}

.calendar-day.not-available {
    background-color: #f8d7da;
}

.day-number {
    font-weight: bold;
    font-size: 1.1em;
    margin-bottom: 5px;
}

.room-status {
    font-size: 0.8em;
}

.room-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2px;
}

.table-calendar {
    table-layout: fixed;
}

.table-calendar th,
.table-calendar td {
    padding: 8px;
}
</style>
@endsection
