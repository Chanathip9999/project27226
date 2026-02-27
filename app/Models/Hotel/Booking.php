<?php

namespace App\Models\Hotel;

use App\Models\Booking as MainBooking;
use App\Models\Rooms;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings'; // ใช้ตาราง bookings จากโปรเจคหลัก

    protected $fillable = [
        'room_id',
        'user_id',
        'check_in',
        'check_out',
        'total_price',
        'status',
        'customer_name',
        'customer_phone',
        'customer_email',
        'payment_proof',
        'payment_confirmed_at'
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'total_price' => 'decimal:2',
        'payment_confirmed_at' => 'datetime'
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Rooms::class, 'room_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    /**
     * แปลงสถานะเป็นภาษาไทย
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'รอการชำระเงิน',
            'confirmed' => 'ยืนยันแล้ว',
            'cancelled' => 'ยกเลิกแล้ว',
            'completed' => 'เสร็จสิ้น',
            default => 'ไม่ระบุ'
        };
    }

    /**
     * คำนวณจำนวนคืนที่พัก
     */
    public function getNightsAttribute(): int
    {
        return $this->check_in->diffInDays($this->check_out);
    }

    /**
     * ตรวจสอบว่าการจองนี้สามารถยกเลิกได้หรือไม่
     */
    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending']) && 
               $this->check_in->greaterThan(now());
    }

    /**
     * ตรวจสอบว่าชำระเงินแล้วหรือไม่
     */
    public function isPaid(): bool
    {
        return !is_null($this->payment_confirmed_at);
    }

    /**
     * ดึงข้อมูลการชำระเงิน (ถ้ามี)
     */
    public function payment()
    {
        return $this->hasOne(\App\Models\Payments::class, 'booking_id');
    }
}
