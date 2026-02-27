<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Debug Hotel Booking Controller ===\n";

try {
    // ทดสอบโมเดล Rooms จากโปรเจคหลัก
    $room = \App\Models\Rooms::find(1);
    if ($room) {
        echo "✅ Room: " . $room->name_room . "\n";
        echo "✅ Type: " . $room->type . "\n";
        echo "✅ Price: " . $room->price . "\n";
    } else {
        echo "❌ No rooms found. Please create some rooms first.\n";
        exit;
    }
    
    // ทดสอบ Calendar Controller
    $calendarController = new \App\Http\Controllers\Hotel\CalendarController();
    $calendar = $calendarController->generateCalendar(2, 2026, collect([$room]));
    
    echo "✅ Calendar structure:\n";
    echo "- Weeks: " . count($calendar['weeks']) . "\n";
    echo "- Month: " . $calendar['month'] . "\n";
    echo "- Year: " . $calendar['year'] . "\n";
    echo "- Month Name: " . $calendar['monthName'] . "\n";
    
    // ทดสอบ navigation data
    $currentDate = Carbon\Carbon::create(2026, 2, 1);
    $prevDate = $currentDate->copy()->subMonth();
    $nextDate = $currentDate->copy()->addMonth();
    
    $monthNames = ['มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน', 
                   'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'];
    
    echo "\n✅ Navigation data:\n";
    echo "- Month Name: " . $monthNames[1] . "\n";
    echo "- Prev Month: " . $prevDate->month . "\n";
    echo "- Prev Year: " . $prevDate->year . "\n";
    echo "- Next Month: " . $nextDate->month . "\n";
    echo "- Next Year: " . $nextDate->year . "\n";
    
    // ทดสอบ view data structure
    $viewData = [
        'room' => $room,
        'calendar' => $calendar,
        'month' => 2,
        'year' => 2026,
        'monthName' => $monthNames[1],
        'prevMonth' => $prevDate->month,
        'prevYear' => $prevDate->year,
        'nextMonth' => $nextDate->month,
        'nextYear' => $nextDate->year
    ];
    
    echo "\n✅ View data structure ready\n";
    echo "All required variables are present for the view.\n";
    
    // ทดสอบการตรวจสอบว่าห้องว่าง
    $checkIn = '2026-02-15';
    $checkOut = '2026-02-17';
    $isAvailable = $calendarController->isRoomAvailableForDates($room, $checkIn, $checkOut);
    echo "\n✅ Room availability test:\n";
    echo "- Check-in: " . $checkIn . "\n";
    echo "- Check-out: " . $checkOut . "\n";
    echo "- Available: " . ($isAvailable ? 'YES' : 'NO') . "\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "\nStack trace:\n" . $e->getTraceAsString() . "\n";
}
