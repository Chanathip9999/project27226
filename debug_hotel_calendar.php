<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Debug Hotel Calendar View Rendering ===\n";

try {
    // ทดสอบ Calendar Controller
    $controller = new \App\Http\Controllers\Hotel\CalendarController();
    $request = new \Illuminate\Http\Request([
        'month' => 2,
        'year' => 2026,
        'type' => 'all'
    ]);
    
    $response = $controller->index($request);
    $data = $response->getData();
    
    echo "✅ Calendar data structure:\n";
    $calendar = $data['calendar'];
    
    if (isset($calendar['weeks'])) {
        echo "- Weeks count: " . count($calendar['weeks']) . "\n";
        
        foreach ($calendar['weeks'] as $weekIndex => $week) {
            echo "  Week " . ($weekIndex + 1) . ": " . count($week) . " days\n";
            
            foreach ($week as $dayIndex => $day) {
                if (isset($day['day'])) {
                    echo "    Day " . $day['day'] . " - Available: " . ($day['available'] ? 'YES' : 'NO');
                    echo " - Today: " . ($day['today'] ? 'YES' : 'NO');
                    echo " - Weekend: " . ($day['weekend'] ? 'YES' : 'NO') . "\n";
                } else {
                    echo "    Day " . ($dayIndex + 1) . ": EMPTY\n";
                }
            }
        }
    } else {
        echo "❌ No weeks data found\n";
        echo "Available keys: " . implode(', ', array_keys($calendar)) . "\n";
    }
    
    // ทดสอบ view rendering
    echo "\n✅ Testing view rendering...\n";
    $rendered = view('hotel.calendar.index', $data)->render();
    echo "✅ View rendered successfully (length: " . strlen($rendered) . ")\n";
    
    // ทดสอบ routes
    echo "\n✅ Testing routes...\n";
    $routes = [
        'hotel.home' => route('hotel.home'),
        'hotel.rooms.index' => route('hotel.rooms.index'),
        'hotel.calendar.index' => route('hotel.calendar.index'),
        'hotel.booking.create' => route('hotel.booking.create', 1)
    ];
    
    foreach ($routes as $name => $url) {
        echo "- {$name}: {$url}\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "\nStack trace:\n" . $e->getTraceAsString() . "\n";
}
