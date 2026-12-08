<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Seat extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'row_label',
        'seat_number',
        'seat_type',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'seat_number' => 'integer',
        ];
    }

    // Ghế thuộc một phòng
    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    // Trạng thái ghế theo các suất chiếu
    public function showtimeSeats()
    {
        return $this->hasMany(ShowtimeSeat::class);
    }

    // Các vé liên quan đến ghế
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}