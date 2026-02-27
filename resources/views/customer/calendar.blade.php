@extends('customer.layouts.app')

@section('title', 'ปฏิทินความพร้อมห้องพัก')

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('customer.home') }}">หน้าแรก</a></li>
                    <li class="breadcrumb-item active">ปฏิทินความพร้อม</li>
                </ol>
            </nav>
            <h1 class="mb-4"><i class="bi bi-calendar-week me-2"></i>ปฏิทินความพร้อมห้องพัก</h1>
            <p class="lead">ตรวจสอบวันที่ว่างของห้องพักทั้งหมดในเดือนต่างๆ</p>
        </div>
    </div>

    <!-- ตัวกรอง -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>ตัวกรองปฏิทิน</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('customer.calendar') }}">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="month" class="form-label">เดือน</label>
                                <select class="form-select" name="month" id="month">
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ (request('month', date('n')) == $i) ? 'selected' : '' }}>
                                            {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="year" class="form-label">ปี</label>
                                <select class="form-select" name="year" id="year">
                                    @for($i = date('Y'); $i <= date('Y') + 2; $i++)
                                        <option value="{{ $i }}" {{ (request('year', date('Y')) == $i) ? 'selected' : '' }}>
                                            {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="type" class="form-label">ประเภทห้อง</label>
                                <select class="form-select" name="type" id="type">
                                    <option value="">ทุกประเภท</option>
                                    <option value="เดี่ยว" {{ request('type') == 'เดี่ยว' ? 'selected' : '' }}>ห้องเดี่ยว</option>
                                    <option value="คู่" {{ request('type') == 'คู่' ? 'selected' : '' }}>ห้องคู่</option>
                                    <option value="VIP" {{ request('type') == 'VIP' ? 'selected' : '' }}>ห้อง VIP</option>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search me-2"></i>แสดงปฏิทิน
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ปฏิทิน -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-calendar-month me-2"></i>
                ปฏิทินความพร้อม - {{ date('F Y', mktime(0, 0, 0, request('month', date('n')), 1, request('year', date('Y'))) }}
            </h5>
        </div>
        <div class="card-body">
            <?php
            $month = request('month', date('n'));
            $year = request('year', date('Y'));
            $type = request('type');
            
            $rooms = \App\Models\Rooms::when($type, function($query) use ($type) {
                return $query->where('type', $type);
            })->get();
            
            $firstDay = new DateTime("$year-$month-01");
            $lastDay = new DateTime("$year-$month-" . $firstDay->format('t'));
            $startDayOfWeek = $firstDay->format('N');
            
            $bookings = \App\Models\Booking::whereMonth('check_in', $month)
                ->whereYear('check_in', $year)
                ->orWhereMonth('check_out', $month)
                ->whereYear('check_out', $year)
                ->get();
            ?>
            
            <!-- สถิติ -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h6>ห้องทั้งหมด</h6>
                            <h4>{{ $rooms->count() }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <h6>ห้องว่างวันนี้</h6>
                            <h4>
                                <?php
                                $todayAvailable = 0;
                                foreach($rooms as $room) {
                                    $isAvailable = app(\App\Http\Controllers\Hotel\RoomController::class)
                                        ->isRoomAvailable($room, date('Y-m-d'), date('Y-m-d', strtotime('+1 day')));
                                    if($isAvailable) $todayAvailable++;
                                }
                                echo $todayAvailable;
                                ?>
                            </h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark">
                        <div class="card-body text-center">
                            <h6>การจองในเดือนนี้</h6>
                            <h4>{{ $bookings->count() }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h6>วันในเดือน</h6>
                            <h4>{{ $firstDay->format('t') }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ปฏิทินตาราง -->
            <div class="table-responsive">
                <table class="table table-bordered calendar-table">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">อา.</th>
                            <th class="text-center">จ.</th>
                            <th class="text-center">อ.</th>
                            <th class="text-center">พ.</th>
                            <th class="text-center">พฤ.</th>
                            <th class="text-center">ศ.</th>
                            <th class="text-center">ส.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $dayCount = 1;
                        $currentDay = new DateTime();
                        
                        // สร้างวันที่ว่างก่อนเริ่มเดือน
                        echo '<tr>';
                        for($i = 1; $i < $startDayOfWeek; $i++) {
                            echo '<td class="calendar-day-empty">&nbsp;</td>';
                        }
                        
                        // สร้างวันที่ในเดือน
                        for($day = 1; $day <= $firstDay->format('t'); $day++) {
                            $currentDate = new DateTime("$year-$month-$day");
                            $isToday = $currentDate->format('Y-m-d') == $currentDay->format('Y-m-d');
                            $isWeekend = in_array($currentDate->format('N'), [6, 7]);
                            
                            // ตรวจสอจำนวนห้องว่าง
                            $availableRooms = 0;
                            $totalRooms = $rooms->count();
                            
                            foreach($rooms as $room) {
                                $isAvailable = app(\App\Http\Controllers\Hotel\RoomController::class)
                                    ->isRoomAvailable($room, $currentDate->format('Y-m-d'), $currentDate->format('Y-m-d', strtotime('+1 day')));
                                if($isAvailable) $availableRooms++;
                            }
                            
                            $availabilityPercent = $totalRooms > 0 ? ($availableRooms / $totalRooms) * 100 : 0;
                            
                            // กำหนดสีตามความพร้อม
                            $bgClass = 'bg-light';
                            if($isToday) $bgClass = 'bg-warning';
                            elseif($availabilityPercent == 100) $bgClass = 'bg-success';
                            elseif($availabilityPercent >= 50) $bgClass = 'bg-info';
                            elseif($availabilityPercent > 0) $bgClass = 'bg-warning';
                            else $bgClass = 'bg-danger';
                            
                            echo '<td class="calendar-day ' . $bgClass . ' text-center" style="cursor: pointer;" 
                                     onclick="showDayDetails(\'' . $currentDate->format('Y-m-d') . '\')">';
                            echo '<div class="fw-bold">' . $day . '</div>';
                            echo '<div class="small">';
                            echo $availableRooms . '/' . $totalRooms . ' ห้อง';
                            echo '</div>';
                            echo '<div class="small text-muted">' . round($availabilityPercent) . '%</div>';
                            echo '</td>';
                            
                            // ขึ้นบรรทัดใหม่เมื่อสิ้นสุดสัปดาห์
                            if(($startDayOfWeek + $day - 1) % 7 == 0) {
                                echo '</tr><tr>';
                            }
                        }
                        
                        // วันที่ว่างหลังจบเดือน
                        $remainingDays = 7 - (($startDayOfWeek + $firstDay->format('t') - 1) % 7);
                        if($remainingDays < 7) {
                            for($i = 1; $i < $remainingDays; $i++) {
                                echo '<td class="calendar-day-empty">&nbsp;</td>';
                            }
                        }
                        
                        echo '</tr>';
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- คำอธิบายสี -->
            <div class="row mt-3">
                <div class="col-12">
                    <h6>คำอธิบาย:</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-success">100% ว่าง</span>
                        <span class="badge bg-info">50-99% ว่าง</span>
                        <span class="badge bg-warning">1-49% ว่าง</span>
                        <span class="badge bg-danger">0% ว่าง</span>
                        <span class="badge bg-warning text-dark">วันนี้</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal แสดงรายละเอียดวันที่ -->
<div class="modal fade" id="dayDetailsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">รายละเอียดห้องว่าง</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="dayDetailsContent">
                กำลังโหลด...
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
            </div>
        </div>
    </div>
</div>

<script>
function showDayDetails(date) {
    // สามารถเพิ่ม AJAX เพื่อโหลดข้อมูลรายละเอียดได้
    console.log('Show details for:', date);
}
</script>

<style>
.calendar-day {
    min-height: 80px;
    vertical-align: top;
    padding: 8px;
}

.calendar-day:hover {
    opacity: 0.8;
}

.calendar-day-empty {
    background-color: #f8f9fa;
}

.calendar-table th {
    width: 14.28%;
}
</style>
@endsection
