<?php

namespace App\Models\Hotel;

use App\Models\Rooms;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    protected $table = 'rooms'; // ใช้ตาราง rooms จากโปรเจคหลัก

    protected $fillable = [
        'name_room',
        'type',
        'facility',
        'price',
        'status'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'facility' => 'json'
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(\App\Models\Booking::class, 'room_id');
    }

    /**
     * แปลงประเภทห้องเป็นภาษาไทย
     */
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'เดี่ยว' => 'ห้องเดี่ยว',
            'คู่' => 'ห้องคู่',
            'VIP' => 'ห้อง VIP',
            'Family' => 'ห้องครอบครัว',
            default => $this->type
        };
    }

    /**
     * แปลงสถานะเป็นภาษาไทย
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'available' => 'ว่าง',
            'occupied' => 'ไม่ว่าง',
            'reserved' => 'จองแล้ว',
            default => 'ไม่ระบุ'
        };
    }

    /**
     * Query สำหรับห้องที่ว่าง
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    /**
     * Query สำหรับห้องตามประเภท
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * ตรวจสอบว่าห้องว่างในช่วงเวลาที่กำหนด
     */
    public function isAvailableForDates($checkIn, $checkOut): bool
    {
        return !$this->bookings()
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($q) use ($checkIn, $checkOut) {
                $q->whereBetween('check_in', [$checkIn, $checkOut])
                  ->orWhereBetween('check_out', [$checkIn, $checkOut])
                  ->orWhere(function ($q) use ($checkIn, $checkOut) {
                      $q->where('check_in', '<=', $checkIn)
                        ->where('check_out', '>=', $checkOut);
                  });
            })
            ->exists();
    }

    /**
     * ดึงข้อมูลสิ่งอำนวยความสะดวกเป็น array
     */
    public function getFacilitiesArrayAttribute(): array
    {
        return json_decode($this->facility, true) ?? [];
    }

    /**
     * ตรวจสอบว่ามีสิ่งอำนวยความสะดวกนี้หรือไม่
     */
    public function hasFacility($facility): bool
    {
        return in_array($facility, $this->facilities_array);
    }
}
