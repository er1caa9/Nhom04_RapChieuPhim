<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'showtime_id',
        'seat_id',
        'ticket_code',
        'price',
        'ticket_status',
        'checked_at',
        'checked_by',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'checked_at' => 'datetime',
        ];
    }

    // Vé thuộc một đơn đặt
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    // Vé thuộc một suất chiếu
    public function showtime()
    {
        return $this->belongsTo(Showtime::class);
    }

    // Vé tương ứng với một ghế
    public function seat()
    {
        return $this->belongsTo(Seat::class);
    }

    // Nhân viên kiểm tra vé
    public function checkedBy()
    {
        return $this->belongsTo(User::class, 'checked_by');
    }
}