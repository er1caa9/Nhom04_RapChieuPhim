<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Showtime extends Model
{
    use HasFactory;

    protected $fillable = [
        'movie_id',
        'room_id',
        'start_at',
        'end_at',
        'base_price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'base_price' => 'decimal:2',
        ];
    }

    // Suất chiếu thuộc một phim
    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

    // Suất chiếu thuộc một phòng
    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function showtimeSeats()
    {
        return $this->hasMany(ShowtimeSeat::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}