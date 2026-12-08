<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Genre;
use App\Models\Movie;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Showtime;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'movies' => Movie::count(),

            'genres' => Genre::count(),

            'rooms' => Room::count(),

            'showtimes' => Showtime::count(),

            'bookings' => Booking::count(),

            'revenue' => Payment::where('status', 'paid')
                ->sum('amount'),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
