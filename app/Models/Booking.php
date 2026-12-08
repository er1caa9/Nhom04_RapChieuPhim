<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'booking_code',
        'booked_at',
        'total_amount',
        'booking_status',
        'payment_status',
        'payment_method',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'booked_at' => 'datetime',
            'expires_at' => 'datetime',
            'total_amount' => 'decimal:2',
        ];
    }

    // Đơn đặt vé thuộc về một khách hàng
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Một đơn có nhiều vé
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    // Một đơn có nhiều giao dịch thanh toán
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}