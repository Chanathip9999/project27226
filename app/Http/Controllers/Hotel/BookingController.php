<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Rooms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Http\Controllers\Hotel\CalendarController;

class BookingController extends Controller
{
    /**
     * แสดงฟอร์มจองห้องสำหรับลูกค้า
     */
    public function customerCreate(Rooms $room)
    {
        return view('customer.booking.create', compact('room'));
    }

    /**
     * บันทึกการจองจากลูกค้า
     */
    public function customerStore(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'required|email|max:255',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guest_count' => 'required|integer|min:1|max:4',
            'special_requests' => 'nullable|string|max:1000',
        ]);

        $room = Rooms::findOrFail($request->room_id);
        
        // ตรวจสอบว่าห้องว่างในช่วงเวลาที่กำหนด
        $roomController = new \App\Http\Controllers\Hotel\RoomController();
        if (!$roomController->isRoomAvailable($room, $request->check_in, $request->check_out)) {
            return back()->with('error', 'ห้องนี้ไม่ว่างในช่วงเวลาที่คุณเลือก กรุณาเลือกวันที่อื่น');
        }

        $nights = Carbon::parse($request->check_in)
            ->diffInDays(Carbon::parse($request->check_out));
        $totalPrice = $room->price * $nights;

        $booking = Booking::create([
            'room_id' => $request->room_id,
            'user_id' => auth()->id(),
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_email' => $request->customer_email,
            'special_requests' => $request->special_requests,
            'guest_count' => $request->guest_count,
        ]);

        return redirect()->route('customer.booking.payment', $booking)
            ->with('success', 'การจองสำเร็จ! กรุณาชำระเงินเพื่อยืนยันการจอง');
    }

    /**
     * แสดงการจองของฉัน
     */
    public function myBookings()
    {
        $bookings = Booking::where('customer_email', auth()->user()->email ?? '')
            ->orWhere('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('customer.booking.index', compact('bookings'));
    }

    /**
     * แสดงหน้าสร้างการจองห้อง
     */
    public function create(Request $request, Rooms $room)
    {
        $checkIn = $request->query('check_in');
        $checkOut = $request->query('check_out');
        
        // สร้างปฏิทินสำหรับห้องนี้
        $month = Carbon::now()->month;
        $year = Carbon::now()->year;
        
        $calendarController = new CalendarController();
        $calendar = $calendarController->generateCalendar($month, $year, collect([$room]));
        
        // เพิ่มข้อมูลสำหรับ navigation
        $currentDate = Carbon::create($year, $month, 1);
        $prevDate = $currentDate->copy()->subMonth();
        $nextDate = $currentDate->copy()->addMonth();
        
        $monthNames = ['มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน', 
                       'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'];
        
        return view('hotel.booking.create', compact('room', 'calendar', 'checkIn', 'checkOut'))
            ->with('month', $month)
            ->with('year', $year)
            ->with('monthName', $monthNames[$month - 1])
            ->with('prevMonth', $prevDate->month)
            ->with('prevYear', $prevDate->year)
            ->with('nextMonth', $nextDate->month)
            ->with('nextYear', $nextDate->year);
    }

    /**
     * บันทึกการจองห้อง
     */
    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'required|email|max:255',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
        ]);

        $room = Rooms::findOrFail($request->room_id);
        $nights = \Carbon\Carbon::parse($request->check_in_date)
            ->diffInDays(\Carbon\Carbon::parse($request->check_out_date));
        $totalPrice = $room->price * $nights;

        // ใช้โมเดล Booking จากโปรเจคหลัก
        $booking = Booking::create([
            'room_id' => $request->room_id,
            'user_id' => auth()->id(), // ถ้ามีผู้ใช้ล็อกอิน
            'check_in' => $request->check_in_date,
            'check_out' => $request->check_out_date,
            'total_price' => $totalPrice,
            'status' => 'pending',
            // เพิ่มฟิลด์อื่นๆ ตามตาราง bookings ของโปรเจคหลัก
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_email' => $request->customer_email,
        ]);

        return redirect()->route('hotel.booking.payment', $booking);
    }

    /**
     * แสดงหน้าชำระเงิน
     */
    public function payment(Booking $booking)
    {
        return view('hotel.booking.payment', compact('booking'));
    }

    /**
     * อัปโหลดหลักฐานการชำระเงิน
     */
    public function uploadPayment(Request $request, Booking $booking)
    {
        $request->validate([
            'payment_qr' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('payment_qr')) {
            $path = $request->file('payment_qr')->store('payments', 'public');
            
            // อัปเดตสถานะการจอง
            $booking->update([
                'payment_proof' => $path,
                'payment_confirmed_at' => now(),
                'status' => 'confirmed'
            ]);

            // บันทึกข้อมูลการชำระเงินในตาราง payments
            \App\Models\Payments::create([
                'booking_id' => $booking->id,
                'type' => 'rent',
                'description' => 'การชำระเงินสำหรับการจองห้อง #' . $booking->id,
                'amount' => $booking->total_price,
                'date' => now()->format('Y-m-d'),
                'status' => 'paid',
            ]);
        }

        return redirect()->route('hotel.booking.receipt', $booking);
    }

    /**
     * แสดงใบเสร็จ
     */
    public function receipt(Booking $booking)
    {
        return view('hotel.booking.receipt', compact('booking'));
    }
}
