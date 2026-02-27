<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\Rooms;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * แสดงหน้าแรกห้องพักสำหรับลูกค้า
     */
    public function customerIndex()
    {
        $rooms = \App\Models\Rooms::where('status', 'available')->get();
        return view('customer.rooms.index', compact('rooms'));
    }

    /**
     * แสดงห้องตามประเภทสำหรับลูกค้า
     */
    public function customerByType($type)
    {
        $rooms = \App\Models\Rooms::where('type', $type)->where('status', 'available')->get();
        return view('customer.rooms.type', compact('rooms', 'type'));
    }

    /**
     * ค้นหาห้องพักสำหรับลูกค้า
     */
    public function customerSearch(Request $request)
    {
        $query = \App\Models\Rooms::where('status', 'available');
        
        if ($request->type) {
            $query->where('type', $request->type);
        }
        
        $rooms = $query->get();
        
        // กรองห้องว่างตามวันที่
        if ($request->check_in && $request->check_out) {
            $rooms = $rooms->filter(function ($room) use ($request) {
                return $this->isRoomAvailable($room, $request->check_in, $request->check_out);
            });
        }
        
        return view('customer.rooms.index', compact('rooms'));
    }

    /**
     * แสดงหน้าแรกของโมดูลโรงแรม
     */
    public function index()
    {
        return view('hotel.rooms.index');
    }

    /**
     * แสดงห้องตามประเภท
     */
    public function byType(Request $request, $type)
    {
        $checkIn = $request->query('check_in');
        $checkOut = $request->query('check_out');
        
        // ใช้โมเดล Rooms จากโปรเจคหลัก
        $query = Rooms::where('type', $type);
        
        if ($checkIn && $checkOut) {
            // ตรวจสอบว่าห้องว่างในช่วงเวลาที่กำหนด
            $rooms = $query->get()->filter(function ($room) use ($checkIn, $checkOut) {
                return $this->isRoomAvailable($room, $checkIn, $checkOut);
            });
        } else {
            $rooms = $query->get();
        }
        
        return view('hotel.rooms.type', compact('rooms', 'type', 'checkIn', 'checkOut'));
    }

    /**
     * แสดงรายละเอียดห้อง
     */
    public function show(Rooms $room)
    {
        return view('hotel.rooms.show', compact('room'));
    }

    /**
     * ตรวจสอบว่าห้องว่างในช่วงเวลาที่กำหนด
     */
    public function isRoomAvailable($room, $checkIn, $checkOut)
    {
        // ตรวจสอบจากตาราง bookings
        $conflictingBookings = \App\Models\Booking::where('room_id', $room->id)
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->where('check_in', '<=', $checkOut)
                      ->where('check_out', '>=', $checkIn);
            })
            ->where('status', '!=', 'cancelled')
            ->count();
        
        return $conflictingBookings === 0;
    }
}
