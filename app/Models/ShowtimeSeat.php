<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ShowtimeSeat extends Model
{
    use HasFactory;

    protected $fillable = [
        'showtime_id',
        'seat_id',
        'status',
        'held_by_user_id',
        'hold_expires_at',
    ];

    protected function casts(): array
    {
        return [
            'hold_expires_at' => 'datetime',
        ];
    }

    // Thuộc một suất chiếu
    public function showtime()
    {
        return $this->belongsTo(Showtime::class);
    }

    // Thuộc một ghế
    public function seat()
    {
        return $this->belongsTo(Seat::class);
    }

    // Người đang giữ ghế
    public function heldByUser()
    {
        return $this->belongsTo(User::class, 'held_by_user_id');
    }
}